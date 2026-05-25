import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

import eventModal from './event-modal';
Alpine.data('eventModal', eventModal);
window.eventModal = eventModal;

import notificationBell from './notification-bell';
Alpine.data('notificationBell', notificationBell);

import categoryModal from './category-modal';
Alpine.data('categoryModal', categoryModal);

import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import listPlugin from '@fullcalendar/list';

document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    if (!calendarEl) return;

    const calendar = new Calendar(calendarEl, {
        plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin, listPlugin],
        initialView: 'timeGridWeek',
        headerToolbar: {
            left: 'title',
            center: 'dayGridMonth,timeGridWeek,timeGridDay',
            right: 'prev,today,next',
        },
        height: 'auto',
        contentHeight: 700,
        selectable: true,
        editable: true,
        dayHeaderContent: function(arg) {
            const date = arg.date;
            const today = new Date();
            const isToday = date.getFullYear() === today.getFullYear()
                         && date.getMonth()    === today.getMonth()
                         && date.getDate()     === today.getDate();
            const dayName = date.toLocaleDateString('en-US', { weekday: 'long' });
            const dayNum  = date.getDate();

            if (arg.view.type === 'dayGridMonth') {
                return { html: `<div class="fc-custom-month-header">${dayName.slice(0, 3)}</div>` };
            }

            const todayClass = isToday ? ' is-today' : '';
            return {
                html: `<div class="fc-custom-day-header${todayClass}">
                           <span class="day-name">${dayName}</span>
                           <span class="day-num">${dayNum}</span>
                       </div>`
             };
        },
        eventContent: function(arg) {

            const title = arg.event.title;
            const timeText = arg.timeText;
            
            if (arg.view.type === 'dayGridMonth') {
                return {
                    html: `<div class="fc-custom-event-month">
                              <span class="event-title">${title}</span>
                           </div>`
                };
            }
            
            return {
                html: `<div class="fc-custom-event-timegrid">
                          <div class="event-title">${title}</div>
                          ${timeText ? `<div class="event-time">${timeText}</div>` : ''}
                       </div>`
            };
        },
        dateClick: function (info) {
            window.dispatchEvent(new CustomEvent('open-event-modal', {
                detail: { mode: 'create', dateStr: info.dateStr, allDay: info.allDay },
            }));
        },
        select: function (info) {
            window.dispatchEvent(new CustomEvent('open-event-modal', {
                detail: { mode: 'create', startStr: info.startStr, endStr: info.endStr, allDay: info.allDay },
            }));
        },
        eventClick: function(info) {
            info.jsEvent.preventDefault();
            const event = info.event;

            const rootEl = document.querySelector('[x-data]');
            if (!rootEl) return;

            const a = Alpine.$data(rootEl);
            const ep = event.extendedProps || {};

            a.mode = 'edit';
            a.eventId = event.id;
            a.title = event.title || '';
            a.description = ep.description || '';
            a.location = ep.location || '';
            a.recurrence = ep.recurrence || 'none';
            a.color = event.backgroundColor || '#3B82F6';
            a.isAllDay = event.allDay || false;
            a.start = event.startStr ? event.startStr.slice(0, 16) : '';
            a.end = event.endStr ? event.endStr.slice(0, 16) : '';

            if (ep.categories && Array.isArray(ep.categories)) {
                a.selectedCategories = ep.categories.map(function(c) { return String(c.id || c); });
            } else {
                a.selectedCategories = [];
            }

            if (ep.reminders && Array.isArray(ep.reminders)) {
                a.reminders = ep.reminders.map(function(r) {
                    return { id: r.id, remind_at: r.remind_at ? r.remind_at.slice(0, 16) : '', method: r.method || 'email' };
                });
            } else {
                a.reminders = [];
            }

            a.errors = {};
            a.show = true;
        },
        eventDrop: function (info) {
            const event = info.event;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            fetch('/events/' + event.id, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    Accept: 'application/json',
                },
                body: JSON.stringify({
                    start_datetime: event.start.toISOString(),
                    end_datetime: event.end.toISOString(),
                    _method: 'PATCH',
                }),
            })
                .then(function (res) {
                    if (!res.ok) info.revert();
                })
                .catch(function () {
                    info.revert();
                });
        },
        eventResize: function (info) {
            const event = info.event;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            fetch('/events/' + event.id, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    Accept: 'application/json',
                },
                body: JSON.stringify({
                    start_datetime: event.start.toISOString(),
                    end_datetime: event.end.toISOString(),
                    _method: 'PATCH',
                }),
            })
                .then(function (res) {
                    if (!res.ok) info.revert();
                })
                .catch(function () {
                    info.revert();
                });
        },
        loading: function (isLoading) {
            if (!isLoading) {
                const currentEvents = calendar.getEvents();
                applyCategoryFilter(currentEvents);
            }
        },
        events: function(info, successCallback, failureCallback) {
            fetch('/events/data?start=' + info.startStr + '&end=' + info.endStr, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => successCallback(data))
            .catch(() => failureCallback());
        },
    });

    calendar.render();

    /* ── Inject override styles AFTER FullCalendar's own CSS ──────
       FC's bundled CSS is injected by the JS module at runtime, so it
       loads AFTER app.css and wins equal-specificity battles.
       Appending a <style> tag here guarantees our rules come last and
       always win — no !important arms race needed.
    ─────────────────────────────────────────────────────────────── */
    (function injectCalendarOverrides() {
        var style = document.createElement('style');
        style.id = 'chrono-fc-overrides';
        style.textContent = [
            /* ── Kill every possible border/outline/shadow on FC buttons ── */
            '#calendar .fc .fc-button,',
            '#calendar .fc .fc-button:hover,',
            '#calendar .fc .fc-button:focus,',
            '#calendar .fc .fc-button:active,',
            '#calendar .fc .fc-button:focus-visible,',
            '#calendar .fc .fc-button-primary,',
            '#calendar .fc .fc-button-primary:hover,',
            '#calendar .fc .fc-button-primary:focus,',
            '#calendar .fc .fc-button-primary:active,',
            '#calendar .fc .fc-button-primary:focus-visible,',
            '#calendar .fc .fc-button-primary:not(:disabled),',
            '#calendar .fc .fc-button-primary:not(:disabled):hover,',
            '#calendar .fc .fc-button-primary:not(:disabled):focus,',
            '#calendar .fc .fc-button-primary:not(:disabled):active,',
            '#calendar .fc .fc-button-primary:not(:disabled):focus-visible,',
            '#calendar .fc .fc-button-primary:not(:disabled).fc-button-active,',
            '#calendar .fc .fc-button-group > .fc-button,',
            '#calendar .fc .fc-button-group > .fc-button:hover,',
            '#calendar .fc .fc-button-group > .fc-button:focus,',
            '#calendar .fc .fc-button-group > .fc-button:active,',
            '#calendar .fc .fc-button-group > .fc-button:focus-visible,',
            '#calendar .fc .fc-button-group > .fc-button:not(:first-child),',
            '#calendar .fc .fc-button-group > .fc-button:not(:last-child),',
            '#calendar .fc .fc-button-group > .fc-button-primary:not(:disabled):active',
            '{',
            '  border: none !important;',
            '  outline: none !important;',
            '  box-shadow: none !important;',
            '  border-radius: 999px !important;',
            '  margin-left: 0 !important;',
            '  background-image: none !important;',
            '}',
            /* ── Button group wrapper ── */
            '#calendar .fc .fc-button-group {',
            '  border: none !important;',
            '  box-shadow: none !important;',
            '}',
            /* ── CENTER: inactive toggle buttons ── */
            '#calendar .fc .fc-toolbar-chunk:nth-child(2) .fc-button-primary {',
            '  background-color: transparent !important;',
            '  color: #6b7280 !important;',
            '  font-weight: 600;',
            '  font-size: 0.78rem;',
            '  padding: 0.45rem 1.1rem;',
            '  text-transform: capitalize;',
            '  transition: color 0.15s, background-color 0.15s;',
            '}',
            '#calendar .fc .fc-toolbar-chunk:nth-child(2) .fc-button-primary:hover {',
            '  background-color: transparent !important;',
            '  color: #262626 !important;',
            '}',
            /* ── CENTER: active toggle = purple pill ── */
            '#calendar .fc .fc-toolbar-chunk:nth-child(2) .fc-button-primary.fc-button-active {',
            '  background-color: #b591ef !important;',
            '  color: #ffffff !important;',
            '  box-shadow: 0 3px 12px rgba(181,145,239,0.45) !important;',
            '}',
            /* ── CENTER: pill container ── */
            '#calendar .fc .fc-toolbar-chunk:nth-child(2) .fc-button-group {',
            '  background-color: #f0f0f3 !important;',
            '  border-radius: 999px !important;',
            '  padding: 4px !important;',
            '  display: inline-flex !important;',
            '  align-items: center !important;',
            '  gap: 2px !important;',
            '}',
            /* ── RIGHT: prev / today / next nav buttons ── */
            '#calendar .fc .fc-toolbar-chunk:nth-child(3) .fc-button-primary {',
            '  background-color: #f0f0f3 !important;',
            '  color: #374151 !important;',
            '  font-weight: 600;',
            '  font-size: 0.8rem;',
            '  padding: 0.5rem 1.05rem;',
            '  transition: background-color 0.15s, color 0.15s;',
            '}',
            '#calendar .fc .fc-toolbar-chunk:nth-child(3) .fc-button-primary:hover {',
            '  background-color: #e2e4e9 !important;',
            '  color: #111827 !important;',
            '}',
            '#calendar .fc .fc-toolbar-chunk:nth-child(3) .fc-button-primary.fc-prev-button,',
            '#calendar .fc .fc-toolbar-chunk:nth-child(3) .fc-button-primary.fc-next-button {',
            '  padding: 0.45rem 0.85rem !important;',
            '}',
            '#calendar .fc .fc-toolbar-chunk:nth-child(3) .fc-button-primary.fc-today-button {',
            '  background-color: #262626 !important;',
            '  color: #ffffff !important;',
            '  box-shadow: 0 2px 8px rgba(0,0,0,0.18) !important;',
            '}',
            '#calendar .fc .fc-toolbar-chunk:nth-child(3) .fc-button-primary.fc-today-button:hover {',
            '  background-color: #3f3f3f !important;',
            '  color: #ffffff !important;',
            '}',
            '#calendar .fc .fc-toolbar-chunk:nth-child(3) .fc-button-primary.fc-today-button:disabled {',
            '  background-color: #262626 !important;',
            '  color: rgba(255,255,255,0.45) !important;',
            '  opacity: 0.7 !important;',
            '}',
        ].join('\n');
        document.head.appendChild(style);
    })();

    window.chronoCalendar = calendar;

    window.addEventListener('category-filter-changed', function () {
        calendar.refetchEvents();
    });

    function applyCategoryFilter(events) {
        const checked = document.querySelectorAll('.category-filter:checked');
        const ids = Array.from(checked).map(function (cb) {
            return parseInt(cb.value);
        });
        events.forEach(function (event) {
            if (ids.length === 0) {
                event.setProp('display', 'auto');
                return;
            }
            const cats = event.extendedProps.categories || [];
            const match = cats.some(function (c) {
                return ids.includes(c.id);
            });
            event.setProp('display', match ? 'auto' : 'none');
        });
    }
});

Alpine.start();

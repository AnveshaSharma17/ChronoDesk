const COLOR_SWATCHES = [
    '#3B82F6', '#EF4444', '#F59E0B', '#10B981', '#8B5CF6', '#EC4899',
];

export default function eventModal() {
    return {
        show: false,
        mode: 'create',
        eventId: null,
        title: '',
        description: '',
        start: '',
        end: '',
        isAllDay: false,
        color: '#3B82F6',
        location: '',
        recurrence: '',
        selectedCategories: [],
        reminders: [],
        categories: [],
        saving: false,
        errors: {},

        get isEditing() {
            return this.mode === 'edit';
        },

        get modalTitle() {
            return this.isEditing ? 'Edit Event' : 'New Event';
        },

        get swatches() {
            return COLOR_SWATCHES;
        },

        init() {
            fetch('/categories', {
                headers: { Accept: 'application/json' },
            })
                .then(r => r.json())
                .then(data => {
                    if (Array.isArray(data)) {
                        this.categories = data;
                    }
                })
                .catch(() => {});

            this.$watch('isAllDay', val => {
                if (val && this.start) {
                    this.start = this.start.slice(0, 10);
                }
                if (val && this.end) {
                    this.end = this.end.slice(0, 10);
                }
            });

            window.addEventListener('open-event-modal', e => {
                const detail = e.detail;
                if (detail.mode === 'create') {
                    const event = {
                        startStr: detail.startStr || detail.dateStr || '',
                        endStr: detail.endStr || detail.dateStr || '',
                        allDay: detail.allDay || false,
                    };
                    this.openModal('create', event);
                } else if (detail.mode === 'edit' && detail.event) {
                    this.openModal('edit', detail.event);
                }
            });
        },

        openModal(mode, event) {
            this.mode = mode;
            this.errors = {};
            this.reminders = [];

            if (mode === 'create') {
                this.eventId = null;
                this.title = '';
                this.description = '';
                this.start = '';
                this.end = '';
                this.isAllDay = false;
                this.color = '#3B82F6';
                this.location = '';
                this.recurrence = 'none';
                this.selectedCategories = [];

                if (event && event.startStr) {
                    const s = event.startStr;
                    const e = event.endStr || event.startStr;
                    if (event.allDay) {
                        this.isAllDay = true;
                        this.start = s.slice(0, 10);
                        this.end = e.slice(0, 10);
                    } else {
                        this.start = s.slice(0, 16);
                        this.end = e.slice(0, 16);
                    }
                }
            } else {
                this.eventId = event.id;
                this.title = event.title || '';
                this.description = event.extendedProps?.description || '';
                this.location = event.extendedProps?.location || '';
                this.recurrence = event.extendedProps?.recurrence || 'none';
                this.color = event.backgroundColor || '#3B82F6';
                this.isAllDay = event.allDay || false;

                const s = event.start ? new Date(event.start) : new Date();
                const e = event.end ? new Date(event.end) : new Date();

                if (this.isAllDay) {
                    this.start = s.toISOString().slice(0, 10);
                    this.end = e.toISOString().slice(0, 10);
                } else {
                    const offset = s.getTimezoneOffset();
                    const localS = new Date(s.getTime() - offset * 60000);
                    const localE = new Date(e.getTime() - offset * 60000);
                    this.start = localS.toISOString().slice(0, 16);
                    this.end = localE.toISOString().slice(0, 16);
                }

                const cats = event.extendedProps?.categories || [];
                this.selectedCategories = cats.map(c => String(c.id));

                const rems = event.extendedProps?.reminders || [];
                this.reminders = rems.map(r => ({
                    id: r.id,
                    remind_at: r.remind_at ? r.remind_at.slice(0, 16) : '',
                    method: r.method || 'email',
                }));
            }

            this.show = true;
        },

        closeModal() {
            this.show = false;
            this.reset();
        },

        openCreate() {
            this.mode = 'create';
            this.eventId = null;
            this.title = '';
            this.description = '';
            this.start = '';
            this.end = '';
            this.isAllDay = false;
            this.color = '#3B82F6';
            this.location = '';
            this.recurrence = 'none';
            this.selectedCategories = [];
            this.reminders = [];
            this.errors = {};
            this.show = true;
        },

        openEdit(id) {
            fetch('/events/' + id, {
                headers: { Accept: 'application/json' },
            })
                .then(r => r.json())
                .then(event => {
                    this.mode = 'edit';
                    this.eventId = event.id;
                    this.title = event.title || '';
                    this.description = event.description || '';
                    this.location = event.location || '';
                    this.recurrence = event.recurrence || 'none';
                    this.color = event.color || '#3B82F6';
                    this.isAllDay = event.is_all_day || false;

                    const s = new Date(event.start_datetime);
                    const e = new Date(event.end_datetime);

                    if (this.isAllDay) {
                        this.start = s.toISOString().slice(0, 10);
                        this.end = e.toISOString().slice(0, 10);
                    } else {
                        const offset = s.getTimezoneOffset();
                        this.start = new Date(s.getTime() - offset * 60000).toISOString().slice(0, 16);
                        this.end = new Date(e.getTime() - offset * 60000).toISOString().slice(0, 16);
                    }

                    this.selectedCategories = (event.categories || []).map(c => String(c.id));
                    this.reminders = (event.reminders || []).map(r => ({
                        id: r.id,
                        remind_at: r.remind_at ? r.remind_at.slice(0, 16) : '',
                        method: r.method || 'email',
                    }));
                    this.errors = {};
                    this.show = true;
                });
        },

        save() {
            this.errors = {};
            this.saving = true;

            const payload = {
                title: this.title,
                description: this.description,
                start_datetime: this.isAllDay ? this.start + ' 00:00:00' : this.start + ':00',
                end_datetime: this.isAllDay ? this.end + ' 23:59:00' : this.end + ':00',
                is_all_day: this.isAllDay ? '1' : '0',
                color: this.color,
                location: this.location,
                recurrence: this.recurrence,
            };

            if (this.selectedCategories.length > 0) {
                this.selectedCategories.forEach((id, i) => {
                    payload['categories[' + i + ']'] = id;
                });
            }

            this.reminders.forEach((rem, i) => {
                payload['reminders[' + i + '][remind_at]'] = rem.remind_at;
                payload['reminders[' + i + '][method]'] = rem.method;
            });

            const method = this.isEditing ? 'PATCH' : 'POST';
            const url = this.isEditing ? '/events/' + this.eventId : '/events';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            const formData = new FormData();
            Object.entries(payload).forEach(([key, val]) => {
                formData.append(key, val);
            });
            if (this.isEditing) {
                formData.append('_method', 'PATCH');
            }

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    Accept: 'application/json',
                },
                body: formData,
            })
                .then(r => {
                    this.saving = false;
                    if (r.ok) {
                        this.closeModal();
                        if (window.chronoCalendar) {
                            window.chronoCalendar.refetchEvents();
                        } else {
                            window.location.href = '/calendar';
                        }
                    } else {
                        return r.json().then(err => {
                            this.errors = err.errors || { message: [err.message || 'Save failed'] };
                        });
                    }
                })
                .catch(() => {
                    this.saving = false;
                    this.errors = { message: ['Network error'] };
                });
        },

        remove() {
            if (!confirm('Delete this event?')) return;

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

            fetch('/events/' + this.eventId, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    Accept: 'application/json',
                },
            })
                .then(r => {
                    if (r.ok) {
                        this.closeModal();
                        if (window.chronoCalendar) {
                            window.chronoCalendar.refetchEvents();
                        }
                    }
                });
        },

        addReminder() {
            this.reminders.push({
                id: null,
                remind_at: '',
                method: 'email',
            });
        },

        removeReminder(idx) {
            this.reminders.splice(idx, 1);
        },

        toggleCategory(catId) {
            const idx = this.selectedCategories.indexOf(String(catId));
            if (idx === -1) {
                this.selectedCategories.push(String(catId));
            } else {
                this.selectedCategories.splice(idx, 1);
            }
        },

        reset() {
            this.mode = 'create';
            this.eventId = null;
            this.title = '';
            this.description = '';
            this.start = '';
            this.end = '';
            this.isAllDay = false;
            this.color = '#3B82F6';
            this.location = '';
            this.recurrence = '';
            this.selectedCategories = [];
            this.reminders = [];
            this.errors = {};
            this.saving = false;
        },
    };
}

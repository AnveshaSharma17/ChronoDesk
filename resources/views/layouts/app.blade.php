<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ChronoDesk') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body x-data="eventModal()" class="font-sans antialiased overflow-hidden" style="background:#e5e7eb;">
        
        {{-- MAIN LAYOUT WRAPPER --}}
        <div class="flex h-screen overflow-hidden p-4 lg:p-5 gap-4 lg:gap-5">

            {{-- ═══════════════════════════════════════════════════
                 CARD 1: DARK SIDEBAR
            ════════════════════════════════════════════════════════ --}}
            <aside class="hidden lg:flex lg:flex-col w-[260px] shrink-0 relative overflow-hidden rounded-[2rem] shadow-[0_10px_40px_rgba(0,0,0,0.15)]" x-data="sidebar()"
                   style="background: #2d1e69; border: 1px solid rgba(0,0,0,0.05);">

                {{-- Glowing orb blobs --}}
                <div class="sidebar-orb sidebar-orb-1"></div>
                <div class="sidebar-orb sidebar-orb-2"></div>
                <div class="sidebar-orb sidebar-orb-3"></div>

                {{-- Logo --}}
                <div class="relative z-10 flex items-center gap-3 px-5 pt-6 pb-4 shrink-0">
                    <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0"
                         style="background: rgba(181,145,239,0.3); border: 1px solid rgba(181,145,239,0.5);">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="font-bold text-lg text-white tracking-tight">ChronoDesk</span>
                </div>

                {{-- Scrollable content --}}
                <div class="relative z-10 flex-1 overflow-y-auto sidebar-scroll px-4 pb-5 space-y-6 pt-2">

                    {{-- Mini Calendar --}}
                    <div x-data="miniCalendar()" class="rounded-2xl p-3" style="background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.08);">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-sm font-semibold text-white" x-text="monthLabel"></span>
                            <div class="flex gap-0.5">
                                <button @click="prev" class="p-1.5 rounded-lg hover:bg-white/10 text-white/60 hover:text-white transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                                </button>
                                <button @click="next" class="p-1.5 rounded-lg hover:bg-white/10 text-white/60 hover:text-white transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>
                        </div>

                        {{-- Day headers --}}
                        <div class="grid grid-cols-7 gap-0 text-center mb-1">
                            <template x-for="d in ['Mo','Tu','We','Th','Fr','Sa','Su']" :key="d">
                                <span class="text-[10px] font-medium py-1" style="color: rgba(255,255,255,0.4);" x-text="d"></span>
                            </template>
                        </div>

                        {{-- Day cells --}}
                        <div class="grid grid-cols-7 gap-0 text-center">
                            <template x-for="(day, i) in days" :key="i">
                                <button @click="goTo(day.date)"
                                    class="w-full aspect-square flex items-center justify-center rounded-full text-xs font-medium transition-all duration-150"
                                    :class="{
                                        'text-white/25 cursor-default': !day.isCurrentMonth,
                                        'text-white/70 hover:bg-white/10': day.isCurrentMonth && !day.isToday,
                                        'font-bold': day.isToday
                                    }"
                                    :style="day.isToday ? 'background:#b591ef;color:#fff;' : ''"
                                    x-text="day.day">
                                </button>
                            </template>
                        </div>
                    </div>


                    {{-- Categories --}}
                    <div id="category-filters">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-xs font-semibold uppercase tracking-widest" style="color: rgba(255,255,255,0.4);">Categories</h3>
                            <button @click="$dispatch('open-category-modal', { mode: 'create' })" 
                                    class="text-xs font-bold transition-colors hover:text-white"
                                    style="color: rgba(255,255,255,0.6);">+ Add</button>
                        </div>
                        <div class="space-y-2.5">
                            <template x-for="cat in categories" :key="cat.id">
                                <div class="flex items-center gap-2 px-2 py-1 group">
                                    <label class="flex-1 flex items-center gap-2.5 cursor-pointer" @change="filterChanged">
                                        <input type="checkbox" :value="cat.id" class="category-filter sr-only" checked>
                                        <span class="w-2.5 h-2.5 rounded-full shrink-0" :style="'background-color:'+cat.color"></span>
                                        <span class="flex-1 text-sm font-medium text-white/70 group-hover:text-white/90 transition-colors truncate" x-text="cat.name"></span>
                                        <div class="cat-progress-track w-16">
                                            <div class="cat-progress-fill" :style="'background-color:'+cat.color+';width:'+Math.floor(Math.random()*60+30)+'%'"></div>
                                        </div>
                                    </label>
                                    <button @click="$dispatch('open-category-modal', { mode: 'edit', category: cat })"
                                            class="opacity-0 group-hover:opacity-100 p-1 rounded-md hover:bg-white/10 text-white/40 hover:text-white/80 transition-all shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>
                                </div>
                            </template>

                            <p x-show="categories.length === 0" class="text-xs px-2" style="color: rgba(255,255,255,0.3);">No categories yet</p>
                        </div>
                    </div>
                </div>

            </aside>

            {{-- ═══════════════════════════════════════════════════
                 RIGHT COLUMN
            ════════════════════════════════════════════════════════ --}}
            <div class="flex-1 flex flex-col min-w-0 overflow-hidden gap-4 lg:gap-5">

                {{-- CARD 2: BLACK GLASSMORPHIC NAVBAR --}}
                <nav class="shrink-0 px-4 lg:px-6 h-16 flex items-center justify-between gap-4 rounded-[2rem] shadow-[0_10px_40px_rgba(0,0,0,0.15)] relative z-30" 
                     style="background: rgba(24, 24, 27, 0.85); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(255,255,255,0.08);">
                    
                    {{-- Mobile menu + Logo (if sidebar hidden) --}}
                    <div class="flex items-center gap-3 lg:hidden">
                        <button @click="$el.closest('body').querySelector('aside').classList.toggle('hidden')"
                                class="p-2 rounded-xl hover:bg-white/10 text-gray-300 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                    </div>

                    {{-- Left side of Navbar: Search and Links --}}
                    <div class="flex flex-1 items-center gap-4 lg:gap-8">
                        {{-- Search bar --}}
                        <div x-data="globalSearch()" class="relative flex-1 max-w-[240px] lg:max-w-xs" @click.outside="results = []">
                            <div class="relative">
                                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <input type="text" x-model="query" @input.debounce.300ms="search"
                                       placeholder="Search..."
                                       class="w-full pl-10 pr-4 py-2 rounded-full text-sm font-medium focus:outline-none transition-all"
                                       style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.05); color: #fff;">
                            </div>
                            <div x-show="results.length > 0" x-cloak
                                 class="absolute top-full mt-2 left-0 right-0 bg-white rounded-2xl shadow-modal z-50 overflow-hidden border border-gray-100">
                                <template x-for="event in results" :key="event.id">
                                    <a @click.prevent="openEvent(event.id)" href="#"
                                       class="flex items-center gap-3 px-4 py-3 hover:bg-brand-bg border-b border-gray-50 last:border-b-0 transition-colors">
                                        <span class="w-2.5 h-2.5 rounded-full shrink-0" :style="'background-color:' + (event.color || '#b591ef')"></span>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-semibold text-gray-900 truncate" x-text="event.title"></p>
                                            <p class="text-xs text-gray-400 mt-0.5" x-text="new Date(event.start_datetime).toLocaleDateString('en-US', { month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit' })"></p>
                                        </div>
                                    </a>
                                </template>
                            </div>
                        </div>

                        {{-- Navigation Links --}}
                        <div class="hidden lg:flex items-center gap-1.5">
                            <a href="{{ route('dashboard') }}"
                               class="px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-white/15 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                                Dashboard
                            </a>
                            <a href="{{ route('calendar') }}"
                               class="px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 {{ request()->routeIs('calendar') ? 'bg-white/15 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                                Calendar
                            </a>
                            <a href="{{ route('events.list') }}"
                               class="px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 {{ request()->routeIs('events.*') ? 'bg-white/15 text-white' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                                Events
                            </a>
                        </div>
                    </div>

                    {{-- Right side: New Event + Notifications --}}
                    <div class="flex items-center gap-3">
                        {{-- New Event --}}
                        <button @click="openCreate()"
                                class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold text-white transition-all hover:opacity-90 active:scale-95"
                                style="background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.1);">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            New Event
                        </button>

                        {{-- Notification Bell --}}
                        <div x-data="notificationBell()" class="relative" @click.outside="clickOutside()">
                            <button @click="toggle"
                                    class="relative w-9 h-9 flex items-center justify-center rounded-full transition-colors hover:bg-white/10 text-gray-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                                <span x-show="unreadCount > 0" x-text="unreadCount"
                                      class="absolute -top-0.5 -right-0.5 text-white text-[10px] font-bold rounded-full min-w-[17px] h-[17px] flex items-center justify-center px-1 border border-black"
                                      style="background:#b591ef;"></span>
                            </button>

                            <div x-show="open" x-cloak x-transition
                                 class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-modal border border-gray-100 z-50 overflow-hidden">
                                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-50">
                                    <span class="text-sm font-bold text-gray-900">Notifications</span>
                                    <button x-show="unreadCount > 0" @click="markAllAsRead"
                                            class="text-xs font-semibold transition-colors"
                                            style="color:#b591ef;">Mark all read</button>
                                </div>
                                <div class="max-h-80 overflow-y-auto">
                                    <template x-for="notif in notifications" :key="notif.id">
                                        <a @click.prevent="markAsRead(notif.id)" :href="'/calendar'"
                                           class="flex items-start gap-3 px-4 py-3 hover:bg-brand-bg border-b border-gray-50 transition-colors cursor-pointer"
                                           :class="{ 'bg-purple-50/30': !notif.read_at }">
                                            <div class="w-2 h-2 rounded-full mt-1.5 shrink-0"
                                                 :style="notif.read_at ? 'background:#e5e7eb' : 'background:#b591ef'"></div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-semibold text-gray-900 truncate" x-text="notif.data.event_title || notif.data.title"></p>
                                                <p class="text-xs text-gray-400 mt-0.5" x-text="notif.data.message"></p>
                                                <p class="text-xs text-gray-300 mt-0.5" x-text="notif.created_at"></p>
                                            </div>
                                        </a>
                                    </template>
                                    <p x-show="notifications.length === 0" class="text-sm text-gray-400 text-center py-8">No notifications</p>
                                </div>
                            </div>
                        </div>

                        {{-- User Profile Dropdown --}}
                        <div class="relative ml-1">
                            <x-dropdown align="right" width="52">
                                <x-slot name="trigger">
                                    <button class="flex items-center gap-2.5 rounded-full pl-1.5 pr-3 py-1.5 hover:bg-white/10 transition-colors text-left border border-white/10">
                                        <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold shrink-0"
                                             style="background: rgba(181,145,239,0.35); color: #b591ef; border: 1.5px solid rgba(181,145,239,0.4);">
                                            {{ substr(Auth::user()->name, 0, 1) }}
                                        </div>
                                        <div class="hidden sm:block">
                                            <p class="text-sm font-semibold text-white leading-tight truncate max-w-[100px]">{{ Auth::user()->name }}</p>
                                        </div>
                                        <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    <div class="px-4 py-3 border-b border-gray-100">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ Auth::user()->name }}</p>
                                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                                    </div>
                                    <x-dropdown-link :href="route('profile.edit')" class="!py-2">{{ __('Profile') }}</x-dropdown-link>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="!py-2 text-red-600 hover:bg-red-50">
                                            {{ __('Log Out') }}
                                        </x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        </div>

                    </div>
                </nav>

                {{-- CARD 3: MAIN PAGE CONTENT --}}
                <main class="flex-1 bg-white rounded-[2rem] shadow-[0_10px_40px_rgba(0,0,0,0.1)] relative z-10 overflow-y-auto calendar-card-scroll" style="border: 1px solid rgba(255,255,255,0.4);">
                    {{ $slot }}
                </main>
            </div>
        </div>

        @include('calendar.partials.event-modal')
        @include('calendar.partials.category-modal')

        @stack('scripts')

        <script>
            document.addEventListener('alpine:init', function () {
                Alpine.data('globalSearch', function () {
                    return {
                        query: '',
                        results: [],
                        search() {
                            if (this.query.length < 2) { this.results = []; return; }
                            fetch('/events/search?q=' + encodeURIComponent(this.query), { headers: { Accept: 'application/json' } })
                                .then(function (r) { return r.json(); })
                                .then(function (data) { this.results = data; }.bind(this))
                                .catch(function () { this.results = []; }.bind(this));
                        },
                        openEvent(id) {
                            this.results = [];
                            fetch('/events/' + id, { headers: { Accept: 'application/json' } })
                                .then(function (r) { return r.json(); })
                                .then(function (event) {
                                    var fakeFullCalEvent = {
                                        id: event.id,
                                        title: event.title,
                                        start: event.start_datetime,
                                        end: event.end_datetime,
                                        allDay: event.is_all_day || false,
                                        backgroundColor: event.color || '#b591ef',
                                        extendedProps: {
                                            description: event.description || '',
                                            location: event.location || '',
                                            recurrence: event.recurrence || 'none',
                                            categories: event.categories || [],
                                            reminders: event.reminders || [],
                                        },
                                    };
                                    window.dispatchEvent(new CustomEvent('open-event-modal', {
                                        detail: { mode: 'edit', event: fakeFullCalEvent },
                                    }));
                                }.bind(this));
                        },
                    };
                });

                Alpine.data('sidebar', function () {
                    return {
                        categories: [],
                        init() {
                            this.loadCategories();
                            window.addEventListener('reload-categories', this.loadCategories.bind(this));
                        },
                        loadCategories() {
                            fetch('/categories', { headers: { Accept: 'application/json' } })
                                .then(function (r) { return r.json(); })
                                .then(function (data) {
                                    if (Array.isArray(data)) {
                                        this.categories = data;
                                        this.$nextTick(function () {
                                            window.dispatchEvent(new CustomEvent('categories-loaded'));
                                            this.filterChanged();
                                        }.bind(this));
                                    }
                                }.bind(this))
                                .catch(function () {});
                        },
                        openNewEvent() {
                            window.dispatchEvent(new CustomEvent('open-new-event'));
                        },
                        filterChanged() {
                            window.dispatchEvent(new CustomEvent('category-filter-changed'));
                        },
                    };
                });

                Alpine.data('miniCalendar', function () {
                    return {
                        currentDate: new Date(),
                        get monthLabel() {
                            return this.currentDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
                        },
                        get days() {
                            const year = this.currentDate.getFullYear();
                            const month = this.currentDate.getMonth();
                            const firstDay = new Date(year, month, 1);
                            const lastDay = new Date(year, month + 1, 0);
                            // Start week on Monday (1 = Mon)
                            let startPad = firstDay.getDay() - 1;
                            if (startPad < 0) startPad = 6;
                            const daysInMonth = lastDay.getDate();
                            const prevMonthLast = new Date(year, month, 0).getDate();
                            const today = new Date();
                            const cells = [];
                            for (let i = startPad - 1; i >= 0; i--) {
                                cells.push({ day: prevMonthLast - i, date: new Date(year, month - 1, prevMonthLast - i), isCurrentMonth: false, isToday: false });
                            }
                            for (let d = 1; d <= daysInMonth; d++) {
                                const date = new Date(year, month, d);
                                cells.push({ day: d, date: date, isCurrentMonth: true, isToday: today.getFullYear() === year && today.getMonth() === month && today.getDate() === d });
                            }
                            const remaining = 42 - cells.length;
                            for (let d = 1; d <= remaining; d++) {
                                cells.push({ day: d, date: new Date(year, month + 1, d), isCurrentMonth: false, isToday: false });
                            }
                            return cells;
                        },
                        prev() { this.currentDate = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth() - 1, 1); },
                        next() { this.currentDate = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth() + 1, 1); },
                        goTo(date) { if (window.chronoCalendar) { window.chronoCalendar.gotoDate(date); } },
                    };
                });
            });
        </script>
    </body>
</html>

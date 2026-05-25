<x-app-layout>
    <div class="p-5 lg:p-7 space-y-6">

        {{-- Page header --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold" style="color:#262626;">Dashboard</h1>
                <p class="text-sm mt-0.5" style="color:#9ca3af;">{{ now()->format('l, F j, Y') }}</p>
            </div>
            <button @click="openCreate"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-semibold text-white transition-all hover:opacity-90 active:scale-95"
                    style="background:#262626;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                Quick Add
            </button>
        </div>

        {{-- Stat cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

            {{-- Today's Events --}}
            <div class="rounded-3xl p-5 shadow-[0_8px_30px_rgba(181,145,239,0.3)] text-white" style="background-color: #b591ef;">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-white/80">Today</p>
                        <p class="text-4xl font-bold mt-1.5 text-white">{{ $todayEvents->count() }}</p>
                        <p class="text-sm font-medium mt-1 text-white/80">Events</p>
                    </div>
                    <div class="w-11 h-11 rounded-2xl flex items-center justify-center shrink-0" style="background:rgba(255,255,255,0.25);">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- This Week --}}
            <div class="rounded-3xl p-5 shadow-[0_8px_30px_rgba(52,200,122,0.3)] text-white" style="background-color: #34c87a;">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-white/80">This Week</p>
                        <p class="text-4xl font-bold mt-1.5 text-white">{{ $upcomingWeek->count() }}</p>
                        <p class="text-sm font-medium mt-1 text-white/80">Events</p>
                    </div>
                    <div class="w-11 h-11 rounded-2xl flex items-center justify-center shrink-0" style="background:rgba(255,255,255,0.25);">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- This Month --}}
            <div class="rounded-3xl p-5 shadow-[0_8px_30px_rgba(59,130,246,0.3)] text-white" style="background-color: #3b82f6;">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-white/80">This Month</p>
                        <p class="text-4xl font-bold mt-1.5 text-white">{{ $monthCount }}</p>
                        <p class="text-sm font-medium mt-1 text-white/80">Events</p>
                    </div>
                    <div class="w-11 h-11 rounded-2xl flex items-center justify-center shrink-0" style="background:rgba(255,255,255,0.25);">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Pending Reminders --}}
            <div class="rounded-3xl p-5 shadow-[0_8px_30px_rgba(249,115,22,0.3)] text-white" style="background-color: #f97316;">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-white/80">Reminders</p>
                        <p class="text-4xl font-bold mt-1.5 text-white">{{ $pendingReminders }}</p>
                        <p class="text-sm font-medium mt-1 text-white/80">Pending</p>
                    </div>
                    <div class="w-11 h-11 rounded-2xl flex items-center justify-center shrink-0" style="background:rgba(255,255,255,0.25);">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main panels --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

            {{-- Today's Schedule --}}
            <div class="lg:col-span-2 bg-white rounded-3xl shadow-soft overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-50">
                    <h2 class="text-base font-bold" style="color:#262626;">Today's Schedule</h2>
                    <a href="{{ route('calendar') }}" class="text-xs font-semibold transition-colors" style="color:#b591ef;">View calendar →</a>
                </div>
                <div class="p-6 space-y-1">
                    @forelse($todayEvents as $event)
                        <div class="flex gap-4 p-3.5 rounded-2xl hover:bg-brand-bg transition-colors cursor-pointer group" @click="openEdit({{ $event->id }})">
                            {{-- Color pill --}}
                            <div class="w-1 self-stretch rounded-full shrink-0" style="background-color: {{ $event->color ?? '#b591ef' }};"></div>

                            {{-- Time --}}
                            <div class="text-xs font-semibold w-20 shrink-0 pt-0.5" style="color:#9ca3af;">
                                {{ \Carbon\Carbon::parse($event->start_datetime)->format('g:i A') }}
                            </div>

                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold" style="color:#262626;">{{ $event->title }}</p>
                                @if($event->location)
                                    <p class="text-xs mt-0.5 flex items-center gap-1" style="color:#9ca3af;">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        {{ $event->location }}
                                    </p>
                                @endif
                                @if($event->categories->isNotEmpty())
                                    <div class="flex gap-1.5 mt-1.5 flex-wrap">
                                        @foreach($event->categories as $cat)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold"
                                                  style="background-color: {{ $cat->color }}18; color: {{ $cat->color }};">
                                                {{ $cat->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center py-14 text-center">
                            <div class="w-16 h-16 rounded-3xl flex items-center justify-center mb-4" style="background:#f5f6f7;">
                                <svg class="w-7 h-7" style="color:#d1d5db;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="text-sm font-semibold" style="color:#9ca3af;">No events today</p>
                            <p class="text-xs mt-1" style="color:#c9ccd1;">Enjoy the free time!</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Upcoming Events --}}
            <div class="bg-white rounded-3xl shadow-soft overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-50">
                    <h2 class="text-base font-bold" style="color:#262626;">Upcoming</h2>
                    <a href="{{ route('events.list') }}" class="text-xs font-semibold" style="color:#b591ef;">See all →</a>
                </div>
                <div class="p-4 space-y-1">
                    @php $upcomingFive = $upcomingWeek->where('start_datetime', '>', now())->take(5); @endphp
                    @forelse($upcomingFive as $event)
                        <div class="flex items-center gap-3 p-2.5 rounded-2xl hover:bg-brand-bg transition-colors cursor-pointer" @click="openEdit({{ $event->id }})">
                            <div class="w-10 h-10 rounded-2xl flex flex-col items-center justify-center text-white shrink-0"
                                 style="background-color: {{ $event->color ?? '#b591ef' }};">
                                <span class="text-xs font-bold leading-none">{{ \Carbon\Carbon::parse($event->start_datetime)->format('d') }}</span>
                                <span class="text-[9px] font-medium leading-none mt-0.5 opacity-80">{{ \Carbon\Carbon::parse($event->start_datetime)->format('M') }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold truncate" style="color:#262626;">{{ $event->title }}</p>
                                <p class="text-xs mt-0.5" style="color:#9ca3af;">{{ \Carbon\Carbon::parse($event->start_datetime)->format('D, g:i A') }}</p>
                                @if($event->location)
                                    <p class="text-xs mt-0.5 truncate" style="color:#c9ccd1;">{{ $event->location }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center py-10 text-center">
                            <div class="w-14 h-14 rounded-3xl flex items-center justify-center mb-3" style="background:#f5f6f7;">
                                <svg class="w-6 h-6" style="color:#d1d5db;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="text-xs font-semibold" style="color:#9ca3af;">Nothing coming up</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

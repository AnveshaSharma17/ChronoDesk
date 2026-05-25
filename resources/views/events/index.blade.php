<x-app-layout>
    <div class="p-5 lg:p-7 space-y-5">

        {{-- Page header --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold" style="color:#262626;">Events</h1>
                <p class="text-sm mt-0.5" style="color:#9ca3af;">All your scheduled events</p>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('events.export') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-sm font-semibold transition-all hover:bg-gray-200"
                   style="background:#ebebec; color:#262626;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Export iCal
                </a>
                <button @click="openCreate"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full text-sm font-semibold text-white transition-all hover:opacity-90 active:scale-95"
                        style="background:#262626;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    New Event
                </button>
            </div>
        </div>

        {{-- Filter bar --}}
        <div class="bg-white rounded-3xl shadow-soft p-5">
            <form method="GET" action="{{ route('events.list') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1.5" style="color:#262626;">Search</label>
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4" style="color:#9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search events…"
                               class="w-full pl-9 pr-4 py-2.5 rounded-xl text-sm font-medium focus:ring-2 focus:ring-[#b591ef] focus:outline-none transition-all"
                               style="background:#f5f6f7; border:none; color:#262626;">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5" style="color:#262626;">Category</label>
                    <select name="category"
                            class="w-full px-4 py-2.5 rounded-xl text-sm font-medium focus:ring-2 focus:ring-[#b591ef] focus:outline-none transition-all appearance-none"
                            style="background:#f5f6f7; border:none; color:#262626;">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5" style="color:#262626;">From Date</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                           class="w-full px-4 py-2.5 rounded-xl text-sm font-medium focus:ring-2 focus:ring-[#b591ef] focus:outline-none transition-all"
                           style="background:#f5f6f7; border:none; color:#262626;">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5" style="color:#262626;">To Date</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                           class="w-full px-4 py-2.5 rounded-xl text-sm font-medium focus:ring-2 focus:ring-[#b591ef] focus:outline-none transition-all"
                           style="background:#f5f6f7; border:none; color:#262626;">
                </div>
                <div class="md:col-span-4 flex items-center gap-2.5 pt-1">
                    <button type="submit"
                            class="px-6 py-2 rounded-full text-sm font-bold text-white transition-all hover:opacity-90"
                            style="background:#262626;">
                        Apply Filters
                    </button>
                    <a href="{{ route('events.list') }}"
                       class="px-5 py-2 rounded-full text-sm font-semibold transition-colors hover:bg-gray-100"
                       style="color:#6b7280;">
                        Clear
                    </a>
                </div>
            </form>
        </div>

        {{-- Events table --}}
        <div class="bg-white rounded-3xl shadow-soft overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <th class="text-left px-6 py-3.5 text-[10px] font-bold uppercase tracking-widest w-8" style="color:#c9ccd1;"></th>
                            <th class="text-left px-6 py-3.5 text-[10px] font-bold uppercase tracking-widest" style="color:#c9ccd1;">Title</th>
                            <th class="text-left px-6 py-3.5 text-[10px] font-bold uppercase tracking-widest" style="color:#c9ccd1;">Start</th>
                            <th class="text-left px-6 py-3.5 text-[10px] font-bold uppercase tracking-widest" style="color:#c9ccd1;">End</th>
                            <th class="text-left px-6 py-3.5 text-[10px] font-bold uppercase tracking-widest" style="color:#c9ccd1;">Categories</th>
                            <th class="text-center px-6 py-3.5 text-[10px] font-bold uppercase tracking-widest" style="color:#c9ccd1;">Reminders</th>
                            <th class="text-right px-6 py-3.5 text-[10px] font-bold uppercase tracking-widest" style="color:#c9ccd1;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $event)
                            <tr class="hover:bg-brand-bg/60 transition-colors" style="border-bottom: 1px solid #f9fafb;">
                                <td class="px-6 py-4">
                                    <span class="block w-3 h-3 rounded-full" style="background-color: {{ $event->color ?? '#b591ef' }};"></span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold" style="color:#262626;">{{ $event->title }}</p>
                                    @if($event->location)
                                        <p class="text-xs mt-0.5 flex items-center gap-1" style="color:#9ca3af;">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                            {{ $event->location }}
                                        </p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm" style="color:#6b7280;">{{ \Carbon\Carbon::parse($event->start_datetime)->format('M j, Y · g:i A') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm" style="color:#6b7280;">{{ \Carbon\Carbon::parse($event->end_datetime)->format('M j, Y · g:i A') }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-1.5 flex-wrap">
                                        @forelse($event->categories as $cat)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold"
                                                  style="background-color: {{ $cat->color }}18; color: {{ $cat->color }};">
                                                {{ $cat->name }}
                                            </span>
                                        @empty
                                            <span class="text-xs" style="color:#d1d5db;">—</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-bold {{ $event->reminders->count() > 0 ? '' : '' }}"
                                          style="{{ $event->reminders->count() > 0 ? 'background:rgba(181,145,239,0.15);color:#b591ef;' : 'background:#f5f6f7;color:#d1d5db;' }}">
                                        {{ $event->reminders->count() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <button @click="openEdit({{ $event->id }})"
                                                class="w-8 h-8 flex items-center justify-center rounded-xl hover:bg-brand-bg transition-colors"
                                                style="color:#9ca3af;" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <button @click="if(confirm('Delete this event?')){ fetch('/events/{{ $event->id }}', { method:'DELETE', headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content} }).then(r=>{ if(r.ok) window.location.reload() }) }"
                                                class="w-8 h-8 flex items-center justify-center rounded-xl hover:bg-red-50 transition-colors"
                                                style="color:#9ca3af;" title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-16 h-16 rounded-3xl flex items-center justify-center mb-4" style="background:#f5f6f7;">
                                            <svg class="w-7 h-7" style="color:#d1d5db;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                        <p class="text-sm font-semibold" style="color:#9ca3af;">No events found</p>
                                        <p class="text-xs mt-1" style="color:#c9ccd1;">Try adjusting your filters</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($events->hasPages())
                <div class="px-6 py-4 border-t border-gray-50">
                    {{ $events->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

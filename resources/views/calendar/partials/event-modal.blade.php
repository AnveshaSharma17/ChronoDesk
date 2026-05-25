{{-- Event Modal (create / edit) --}}
<div x-show="show" x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center px-4 py-8"
     style="display: none;">

    {{-- Backdrop --}}
    <div class="absolute inset-0 backdrop-blur-sm"
         style="background:rgba(38,38,38,0.45);"
         x-show="show"
         x-transition:enter="ease-out duration-250"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="closeModal">
    </div>

    {{-- Modal card --}}
    <div x-show="show"
         class="relative w-full max-w-lg bg-white rounded-3xl overflow-hidden z-10"
         style="box-shadow: 0 20px 60px rgba(0,0,0,0.12);"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95 translate-y-2"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-2"
         @keydown.escape.window="closeModal">

        {{-- Header --}}
        <div class="flex items-center justify-between px-7 pt-6 pb-4 border-b border-gray-50">
            <h3 class="text-lg font-bold" style="color:#262626;" x-text="modalTitle"></h3>
            <button @click="closeModal"
                    class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100 transition-colors text-gray-400 hover:text-gray-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Scrollable body --}}
        <div class="px-7 py-5 overflow-y-auto space-y-4" style="max-height: calc(90vh - 130px);">

            {{-- Title --}}
            <div>
                <x-input-label value="Event Title" />
                <input type="text" x-model="title" required placeholder="Add a title…"
                       class="w-full rounded-xl text-sm font-medium px-4 py-2.5 focus:ring-2 focus:ring-[#b591ef] focus:outline-none transition-all mt-1"
                       style="background:#f5f6f7; border:none; color:#262626;">
            </div>

            {{-- Description --}}
            <div>
                <x-input-label value="Description" />
                <textarea x-model="description" rows="2" placeholder="Add a description…"
                          class="w-full rounded-xl text-sm font-medium px-4 py-2.5 focus:ring-2 focus:ring-[#b591ef] focus:outline-none transition-all mt-1 resize-none"
                          style="background:#f5f6f7; border:none; color:#262626;"></textarea>
            </div>

            {{-- Start / End --}}
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <x-input-label value="Start" />
                    <input type="datetime-local" x-model="start" x-show="!isAllDay"
                           class="w-full rounded-xl text-sm font-medium px-4 py-2.5 focus:ring-2 focus:ring-[#b591ef] focus:outline-none transition-all mt-1"
                           style="background:#f5f6f7; border:none; color:#262626;">
                    <input type="date" x-model="start" x-show="isAllDay"
                           class="w-full rounded-xl text-sm font-medium px-4 py-2.5 focus:ring-2 focus:ring-[#b591ef] focus:outline-none transition-all mt-1"
                           style="background:#f5f6f7; border:none; color:#262626;">
                </div>
                <div>
                    <x-input-label value="End" />
                    <input type="datetime-local" x-model="end" x-show="!isAllDay"
                           class="w-full rounded-xl text-sm font-medium px-4 py-2.5 focus:ring-2 focus:ring-[#b591ef] focus:outline-none transition-all mt-1"
                           style="background:#f5f6f7; border:none; color:#262626;">
                    <input type="date" x-model="end" x-show="isAllDay"
                           class="w-full rounded-xl text-sm font-medium px-4 py-2.5 focus:ring-2 focus:ring-[#b591ef] focus:outline-none transition-all mt-1"
                           style="background:#f5f6f7; border:none; color:#262626;">
                </div>
            </div>

            {{-- All day --}}
            <label class="flex items-center gap-2.5 cursor-pointer w-fit">
                <input type="checkbox" x-model="isAllDay" id="modal-all-day"
                       class="w-4 h-4 rounded" style="accent-color:#b591ef;">
                <span class="text-xs font-semibold" style="color:#6b7280;">All day event</span>
            </label>

            {{-- Location --}}
            <div>
                <x-input-label value="Location" />
                <input type="text" x-model="location" placeholder="Add a location…"
                       class="w-full rounded-xl text-sm font-medium px-4 py-2.5 focus:ring-2 focus:ring-[#b591ef] focus:outline-none transition-all mt-1"
                       style="background:#f5f6f7; border:none; color:#262626;">
            </div>

            {{-- Color swatches --}}
            <div>
                <x-input-label value="Event Color" />
                <div class="flex items-center gap-2.5 mt-2 flex-wrap">
                    <template x-for="swatch in swatches" :key="swatch">
                        <button type="button" @click="color = swatch"
                                class="w-8 h-8 rounded-full transition-all duration-150 hover:scale-110 focus:outline-none"
                                :class="color === swatch ? 'ring-2 ring-offset-2 ring-gray-400 scale-110' : ''"
                                :style="'background-color:' + swatch">
                        </button>
                    </template>
                    <input type="color" x-model="color"
                           class="w-8 h-8 rounded-full cursor-pointer border-0 p-0 overflow-hidden"
                           style="outline:none;">
                </div>
            </div>

            {{-- Categories --}}
            <div>
                <x-input-label value="Categories" />
                <div class="flex flex-wrap gap-2 mt-2">
                    <template x-for="cat in categories" :key="cat.id">
                        <label class="cursor-pointer">
                            <input type="checkbox"
                                   :checked="selectedCategories.includes(String(cat.id))"
                                   @change="toggleCategory(cat.id)"
                                   class="sr-only">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold transition-all"
                                  :style="selectedCategories.includes(String(cat.id))
                                    ? 'background-color:' + cat.color + ';color:#fff;'
                                    : 'background-color:' + cat.color + '20;color:' + cat.color + ';'"
                                  x-text="cat.name">
                            </span>
                        </label>
                    </template>
                    <p x-show="categories.length === 0" class="text-xs" style="color:#9ca3af;">No categories available</p>
                </div>
            </div>

            {{-- Recurrence --}}
            <div>
                <x-input-label value="Recurrence" />
                <select x-model="recurrence"
                        class="w-full rounded-xl text-sm font-medium px-4 py-2.5 focus:ring-2 focus:ring-[#b591ef] focus:outline-none transition-all mt-1 appearance-none"
                        style="background:#f5f6f7; border:none; color:#262626;">
                    <option value="">None</option>
                    <option value="daily">Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="monthly">Monthly</option>
                </select>
            </div>

            {{-- Reminders --}}
            <div>
                <div class="flex items-center justify-between mb-2">
                    <x-input-label value="Reminders" />
                    <button type="button" @click="addReminder"
                            class="text-xs font-bold transition-colors"
                            style="color:#b591ef;">+ Add Reminder</button>
                </div>
                <div class="space-y-2">
                    <template x-for="(rem, idx) in reminders" :key="idx">
                        <div class="flex items-center gap-2 p-2.5 rounded-xl" style="background:#f5f6f7;">
                            <input type="datetime-local" x-model="rem.remind_at"
                                   class="flex-1 bg-transparent text-sm focus:outline-none" style="border:none; color:#262626;">
                            <select x-model="rem.method"
                                    class="bg-transparent text-xs font-semibold focus:outline-none" style="border:none; color:#6b7280;">
                                <option value="email">Email</option>
                                <option value="in_app">In-App</option>
                            </select>
                            <button type="button" @click="removeReminder(idx)" class="text-gray-300 hover:text-red-400 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Errors --}}
            <template x-if="Object.keys(errors).length > 0">
                <div class="rounded-2xl p-4 text-sm space-y-1" style="background:#fff1f2; color:#e11d48;">
                    <template x-for="(msgs, field) in errors" :key="field">
                        <p x-text="msgs.join(', ')"></p>
                    </template>
                </div>
            </template>
        </div>

        {{-- Footer actions --}}
        <div class="flex items-center justify-between px-7 py-4 border-t border-gray-50">
            <div>
                <button type="button" x-show="isEditing" @click="remove"
                        class="px-4 py-2 rounded-full text-sm font-bold transition-all hover:opacity-90"
                        style="background:#fff1f2; color:#e11d48;">
                    Delete
                </button>
            </div>
            <div class="flex items-center gap-2.5">
                <button type="button" @click="closeModal"
                        class="px-5 py-2 rounded-full text-sm font-semibold transition-colors hover:bg-gray-100"
                        style="color:#6b7280;">
                    Cancel
                </button>
                <button type="button" @click="save" :disabled="saving"
                        class="px-6 py-2 rounded-full text-sm font-bold text-white transition-all hover:opacity-90 active:scale-95 disabled:opacity-50"
                        style="background:#262626;"
                        x-text="saving ? 'Saving…' : (isEditing ? 'Update Event' : 'Add Event')">
                </button>
            </div>
        </div>
    </div>
</div>

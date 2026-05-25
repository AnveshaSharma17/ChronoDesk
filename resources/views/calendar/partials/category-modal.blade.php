<div x-data="categoryModal()"
     @open-category-modal.window="open($event.detail)"
     @categories-loaded.window="categories = $event.detail || []"
     x-show="show" x-cloak
     class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-0"
     aria-labelledby="modal-title" role="dialog" aria-modal="true">

    {{-- Backdrop --}}
    <div x-show="show"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black/40 backdrop-blur-sm transition-opacity"
         @click="closeModal"></div>

    {{-- Modal Panel --}}
    <div x-show="show"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         class="relative bg-white rounded-3xl shadow-2xl overflow-hidden sm:max-w-md w-full"
         @click.stop>

        {{-- Header --}}
        <div class="px-7 py-5 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-xl font-bold text-gray-900" id="modal-title" x-text="mode === 'edit' ? 'Edit Category' : 'New Category'"></h3>
            <button type="button" @click="closeModal" class="text-gray-400 hover:text-gray-500 hover:bg-gray-100 p-2 rounded-full transition-colors">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Body --}}
        <div class="px-7 py-6 space-y-5">
            {{-- Category Name --}}
            <div>
                <x-input-label value="Category Name" />
                <input type="text" x-model="name"
                       class="w-full rounded-xl text-lg font-semibold px-4 py-3 focus:ring-2 focus:ring-[#b591ef] focus:outline-none transition-all mt-1"
                       style="background:#f5f6f7; border:none; color:#262626;"
                       placeholder="e.g. Work, Personal, Fitness">
            </div>

            {{-- Color --}}
            <div>
                <x-input-label value="Color" />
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
                <button type="button" x-show="mode === 'edit'" @click="remove"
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
                <button type="button" @click="save"
                        class="px-6 py-2 rounded-full text-sm font-bold text-white shadow-lg transition-all hover:opacity-90"
                        style="background:#b591ef; box-shadow: 0 4px 12px rgba(181,145,239,0.3);">
                    Save
                </button>
            </div>
        </div>
    </div>
</div>

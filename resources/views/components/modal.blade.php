@props(['name', 'title' => null, 'show' => false, 'maxWidth' => 'lg'])
@php
    $widths = ['sm' => 'sm:max-w-sm', 'md' => 'sm:max-w-md', 'lg' => 'sm:max-w-lg', 'xl' => 'sm:max-w-xl', '2xl' => 'sm:max-w-2xl'];
@endphp

{{-- Buka: $dispatch('open-modal', 'nama')  |  Tutup: $dispatch('close-modal', 'nama') --}}
<div x-data="{ show: @js($show) }"
     x-on:open-modal.window="if ($event.detail === '{{ $name }}') { show = true; $nextTick(() => window.refreshIcons && window.refreshIcons()) }"
     x-on:close-modal.window="if ($event.detail === '{{ $name }}') show = false"
     x-on:keydown.escape.window="show = false"
     x-show="show" x-cloak
     class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center"
     role="dialog" aria-modal="true" aria-labelledby="modal-{{ $name }}-title">

    <div x-show="show" x-transition.opacity.duration.200ms @click="show = false" class="absolute inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

    <div x-show="show"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 translate-y-3"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-2"
         class="relative w-full {{ $widths[$maxWidth] ?? $widths['lg'] }} overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-2xl dark:border-slate-800 dark:bg-slate-900">
        @if ($title)
            <header class="flex items-center justify-between border-b border-slate-100 px-6 py-4 dark:border-slate-800">
                <h3 id="modal-{{ $name }}-title" class="font-display text-lg font-bold text-slate-900 dark:text-white">{{ $title }}</h3>
                <button type="button" @click="show = false" class="rounded-xl p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800 dark:hover:text-white" aria-label="Tutup">
                    <i data-lucide="x" class="size-5"></i>
                </button>
            </header>
        @endif

        <div class="p-6">{{ $slot }}</div>

        @isset($footer)
            <footer class="flex justify-end gap-2 border-t border-slate-100 bg-slate-50 px-6 py-4 dark:border-slate-800 dark:bg-slate-900/60">
                {{ $footer }}
            </footer>
        @endisset
    </div>
</div>

@props(['name', 'title' => null, 'show' => false, 'maxWidth' => 'lg'])
@php
    $widths = ['sm' => 'sm:max-w-sm', 'md' => 'sm:max-w-md', 'lg' => 'sm:max-w-lg', 'xl' => 'sm:max-w-xl', '2xl' => 'sm:max-w-2xl'];
@endphp

<div x-data="{ show: @js($show) }"
     x-on:open-modal.window="if ($event.detail === '{{ $name }}') { show = true; $nextTick(() => window.refreshIcons && window.refreshIcons()) }"
     x-on:close-modal.window="if ($event.detail === '{{ $name }}') show = false"
     x-on:keydown.escape.window="show = false"
     x-show="show" x-cloak
     class="fixed inset-0 z-50 flex items-end justify-center p-4 sm:items-center"
     role="dialog" aria-modal="true" aria-labelledby="modal-{{ $name }}-title">

    <div x-show="show" x-transition.opacity @click="show = false" class="absolute inset-0 bg-slate-900/50"></div>

    <div x-show="show" x-transition.opacity
         class="relative w-full {{ $widths[$maxWidth] ?? $widths['lg'] }} overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        @if ($title)
            <header class="flex items-center justify-between border-b border-slate-200 px-5 py-3.5 dark:border-slate-800">
                <h3 id="modal-{{ $name }}-title" class="text-base font-semibold text-slate-900 dark:text-white">{{ $title }}</h3>
                <button type="button" @click="show = false" class="rounded-md p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800" aria-label="Tutup">
                    <i data-lucide="x" class="size-4"></i>
                </button>
            </header>
        @endif

        <div class="p-5">{{ $slot }}</div>

        @isset($footer)
            <footer class="flex justify-end gap-2 border-t border-slate-200 bg-slate-50 px-5 py-3.5 dark:border-slate-800 dark:bg-slate-900/60">
                {{ $footer }}
            </footer>
        @endisset
    </div>
</div>

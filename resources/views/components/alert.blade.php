@props(['variant' => 'info', 'title' => null, 'dismissible' => true])
@php
    $map = [
        'success' => ['bg-green-50 border-green-200 text-green-800 dark:bg-green-950/40 dark:border-green-900 dark:text-green-300', 'circle-check'],
        'danger' => ['bg-red-50 border-red-200 text-red-800 dark:bg-red-950/40 dark:border-red-900 dark:text-red-300', 'circle-alert'],
        'warning' => ['bg-amber-50 border-amber-200 text-amber-800 dark:bg-amber-950/40 dark:border-amber-900 dark:text-amber-300', 'triangle-alert'],
        'info' => ['bg-sky-50 border-sky-200 text-sky-800 dark:bg-sky-950/40 dark:border-sky-900 dark:text-sky-300', 'info'],
    ];
    [$classes, $icon] = $map[$variant] ?? $map['info'];
@endphp
<div x-data="{ open: true }" x-show="open" x-transition role="alert"
     {{ $attributes->class('flex items-start gap-3 rounded-xl border px-4 py-3 text-sm '.$classes) }}>
    <i data-lucide="{{ $icon }}" class="mt-0.5 size-5 shrink-0"></i>
    <div class="flex-1">
        @if ($title)<p class="font-bold">{{ $title }}</p>@endif
        <div>{{ $slot }}</div>
    </div>
    @if ($dismissible)
        <button type="button" @click="open = false" class="opacity-60 hover:opacity-100" aria-label="Tutup">
            <i data-lucide="x" class="size-4"></i>
        </button>
    @endif
</div>

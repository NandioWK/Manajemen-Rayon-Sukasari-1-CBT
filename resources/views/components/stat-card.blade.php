@props(['label', 'value', 'icon' => 'activity', 'tone' => 'brand', 'hint' => null])
@php
    $tones = [
        'brand'   => 'bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300',
        'primary' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300',
        'success' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300',
        'danger'  => 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300',
        'warning' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300',
        'purple'  => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
        'neutral' => 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400',
    ];
@endphp
<div {{ $attributes->class('flex items-center gap-3.5 rounded-lg border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900') }}>
    <div class="grid size-10 shrink-0 place-items-center rounded-md {{ $tones[$tone] ?? $tones['brand'] }}">
        <i data-lucide="{{ $icon }}" class="size-5"></i>
    </div>
    <div class="min-w-0">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ $label }}</p>
        <p class="mt-0.5 text-xl font-bold text-slate-900 dark:text-white leading-tight">{{ $value }}</p>
        @if ($hint)
            <p class="mt-0.5 text-xs text-slate-400 truncate">{{ $hint }}</p>
        @endif
    </div>
</div>

@props(['label', 'value', 'icon' => 'activity', 'tone' => 'brand', 'hint' => null])
@php
    $tones = [
        'brand'   => 'bg-indigo-50 text-[#4C5DF1] dark:bg-indigo-950/60 dark:text-indigo-300 ring-4 ring-indigo-50/50 dark:ring-indigo-950/20',
        'primary' => 'bg-blue-50 text-blue-600 dark:bg-blue-950/60 dark:text-blue-300 ring-4 ring-blue-50/50 dark:ring-blue-950/20',
        'success' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-300 ring-4 ring-emerald-50/50 dark:ring-emerald-950/20',
        'danger'  => 'bg-rose-50 text-rose-600 dark:bg-rose-950/60 dark:text-rose-300 ring-4 ring-rose-50/50 dark:ring-rose-950/20',
        'warning' => 'bg-amber-50 text-amber-600 dark:bg-amber-950/60 dark:text-amber-300 ring-4 ring-amber-50/50 dark:ring-amber-950/20',
        'purple'  => 'bg-purple-50 text-purple-600 dark:bg-purple-950/60 dark:text-purple-300 ring-4 ring-purple-50/50 dark:ring-purple-950/20',
        'neutral' => 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400 ring-4 ring-slate-100/50 dark:ring-slate-800/20',
    ];
    $isPureNumeric = is_int($value) || (is_string($value) && ctype_digit($value));
@endphp
<div {{ $attributes->class('group card-interactive flex items-center gap-4 rounded-3xl border border-slate-100/90 bg-white p-5 shadow-[0_4px_24px_rgba(76,93,241,0.03)] dark:border-slate-800/90 dark:bg-slate-900') }}>
    <div class="grid size-13 shrink-0 place-items-center rounded-2xl {{ $tones[$tone] ?? $tones['brand'] }} transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-3">
        <i data-lucide="{{ $icon }}" class="size-6"></i>
    </div>
    <div class="min-w-0">
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">{{ $label }}</p>
        @if ($isPureNumeric)
            <p class="mt-0.5 font-display text-2xl font-black text-slate-900 dark:text-white leading-tight tracking-tight"
               x-data="countUp({{ (int) $value }})" x-text="display">{{ $value }}</p>
        @else
            <p class="mt-0.5 font-display text-2xl font-black text-slate-900 dark:text-white leading-tight tracking-tight">{{ $value }}</p>
        @endif
        @if ($hint)
            <p class="mt-0.5 text-xs text-slate-400 font-medium truncate">{{ $hint }}</p>
        @endif
    </div>
</div>

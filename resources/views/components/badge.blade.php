@props(['variant' => 'neutral'])
@php
    $variants = [
        'success' => 'bg-emerald-50 text-emerald-700 border border-emerald-200/50 dark:bg-emerald-950/50 dark:text-emerald-300 dark:border-emerald-900/40',
        'danger'  => 'bg-rose-50 text-rose-700 border border-rose-200/50 dark:bg-rose-950/50 dark:text-rose-300 dark:border-rose-900/40',
        'warning' => 'bg-amber-50 text-amber-700 border border-amber-200/50 dark:bg-amber-950/50 dark:text-amber-300 dark:border-amber-900/40',
        'info'    => 'bg-sky-50 text-sky-700 border border-sky-200/50 dark:bg-sky-950/50 dark:text-sky-300 dark:border-sky-900/40',
        'primary' => 'bg-indigo-50 text-[#4C5DF1] border border-indigo-200/60 dark:bg-indigo-950/60 dark:text-indigo-300 dark:border-indigo-900/50',
        'neutral' => 'bg-slate-100 text-slate-600 border border-slate-200/60 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700',
    ];
@endphp
<span {{ $attributes->class('inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold '.($variants[$variant] ?? $variants['neutral'])) }}>
    <span class="size-1.5 rounded-full bg-current opacity-80"></span>
    {{ $slot }}
</span>

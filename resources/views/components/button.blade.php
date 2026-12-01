@props(['variant' => 'primary', 'size' => 'md', 'type' => 'button', 'href' => null, 'icon' => null])
@php
    $variants = [
        'primary'   => 'bg-[#4C5DF1] text-white hover:bg-indigo-600 shadow-md shadow-indigo-500/20',
        'secondary' => 'bg-indigo-50 text-[#4C5DF1] hover:bg-indigo-100 dark:bg-slate-800 dark:text-white dark:hover:bg-slate-700',
        'accent'    => 'bg-accent text-white hover:bg-accent-600 font-bold shadow-md shadow-accent/20',
        'danger'    => 'bg-rose-600 text-white hover:bg-rose-700 shadow-md shadow-rose-500/20',
        'success'   => 'bg-emerald-600 text-white hover:bg-emerald-700 shadow-md shadow-emerald-500/20',
        'outline'   => 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 hover:border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700',
        'ghost'     => 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800',
    ];
    $sizes = [
        'sm' => 'px-3 py-1.5 text-xs gap-1.5 rounded-xl',
        'md' => 'px-4 py-2.5 text-sm gap-2 rounded-2xl',
        'lg' => 'px-6 py-3 text-base gap-2 rounded-2xl',
    ];
    $classes = 'group inline-flex items-center justify-center font-bold transition-all duration-150 active:scale-[0.97] focus-visible:outline-2 disabled:cursor-not-allowed disabled:opacity-60 '
        .($variants[$variant] ?? $variants['primary']).' '.($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<i data-lucide="{{ $icon }}" class="size-4 transition-transform duration-150 group-hover:scale-110"></i>@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<i data-lucide="{{ $icon }}" class="size-4 transition-transform duration-150 group-hover:scale-110"></i>@endif
        {{ $slot }}
    </button>
@endif

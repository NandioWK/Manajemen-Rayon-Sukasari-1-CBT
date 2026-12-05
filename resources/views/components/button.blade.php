@props(['variant' => 'primary', 'size' => 'md', 'type' => 'button', 'href' => null, 'icon' => null])
@php
    $variants = [
        'primary'   => 'bg-[#0070E0] text-white shadow-xs hover:bg-[#005CC0]',
        'secondary' => 'bg-sky-50 text-slate-800 hover:bg-sky-100 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700',
        'accent'    => 'bg-[#0A84FF] text-white shadow-xs hover:bg-[#0070E0]',
        'danger'    => 'bg-rose-600 text-white hover:bg-rose-700',
        'success'   => 'bg-emerald-600 text-white hover:bg-emerald-700',
        'outline'   => 'border border-sky-200/90 bg-white text-slate-700 hover:border-sky-300 hover:bg-sky-50/60 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700',
        'ghost'     => 'text-slate-600 hover:bg-sky-50 hover:text-[#0070E0] dark:text-slate-300 dark:hover:bg-slate-800',
    ];
    $sizes = [
        'sm' => 'px-3.5 py-1.5 text-xs gap-1.5 rounded-full',
        'md' => 'px-4 py-2 text-sm gap-2 rounded-xl',
        'lg' => 'px-5 py-2.5 text-sm gap-2 rounded-full',
    ];
    $classes = 'inline-flex items-center justify-center font-medium transition-colors focus-visible:outline-2 disabled:cursor-not-allowed disabled:opacity-60 '
        .($variants[$variant] ?? $variants['primary']).' '.($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<i data-lucide="{{ $icon }}" class="size-4" aria-hidden="true"></i>@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<i data-lucide="{{ $icon }}" class="size-4" aria-hidden="true"></i>@endif
        {{ $slot }}
    </button>
@endif

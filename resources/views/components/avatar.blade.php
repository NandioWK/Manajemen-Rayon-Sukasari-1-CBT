@props(['user' => null, 'name' => null, 'src' => null, 'size' => 'md'])
@php
    $sizes = ['sm' => 'size-8 text-xs', 'md' => 'size-10 text-sm', 'lg' => 'size-14 text-base', 'xl' => 'size-20 text-xl'];
    $label = $user?->name ?? $name ?? '?';
    $photo = $src ?? $user?->photo_url;
    $parts = preg_split('/\s+/', trim($label));
    $initials = mb_strtoupper(mb_substr($parts[0] ?? '', 0, 1).mb_substr($parts[1] ?? '', 0, 1));
@endphp
@if ($photo)
    <img src="{{ $photo }}" alt="Foto {{ $label }}" {{ $attributes->class('shrink-0 rounded-full object-cover '.($sizes[$size] ?? $sizes['md'])) }}>
@else
    <span aria-label="{{ $label }}" {{ $attributes->class('grid shrink-0 place-items-center rounded-full bg-slate-200 font-semibold text-slate-700 dark:bg-slate-700 dark:text-slate-200 '.($sizes[$size] ?? $sizes['md'])) }}>{{ $initials }}</span>
@endif

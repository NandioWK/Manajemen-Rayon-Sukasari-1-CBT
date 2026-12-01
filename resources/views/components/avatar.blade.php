@props(['user' => null, 'name' => null, 'src' => null, 'size' => 'md'])
@php
    $sizes = ['sm' => 'size-9 text-xs', 'md' => 'size-11 text-sm', 'lg' => 'size-16 text-lg', 'xl' => 'size-24 text-2xl'];
    $label = $user?->name ?? $name ?? '?';
    $photo = $src ?? $user?->photo_url;
    $parts = preg_split('/\s+/', trim($label));
    $initials = mb_strtoupper(mb_substr($parts[0] ?? '', 0, 1).mb_substr($parts[1] ?? '', 0, 1));
@endphp
@if ($photo)
    <img src="{{ $photo }}" alt="Foto {{ $label }}" {{ $attributes->class('shrink-0 rounded-full object-cover '.($sizes[$size] ?? $sizes['md'])) }}>
@else
    <span aria-label="{{ $label }}" {{ $attributes->class('grid shrink-0 place-items-center rounded-full bg-brand font-bold text-accent '.($sizes[$size] ?? $sizes['md'])) }}>{{ $initials }}</span>
@endif

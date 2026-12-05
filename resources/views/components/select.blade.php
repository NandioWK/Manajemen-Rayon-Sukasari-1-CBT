@props([
    'name',
    'label' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => null,
    'required' => false,
    'hint' => null,
    'bag' => 'default',
])
@php
    $id = $attributes->get('id', 'f-'.str_replace(['[', ']', '.'], '-', $name));
    $error = $errors->getBag($bag)->first($name);
    $current = (string) old($name, $selected);
@endphp

<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $id }}" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-200">
            {{ $label }} @if($required)<span class="text-danger" aria-hidden="true">*</span>@endif
        </label>
    @endif

    <select id="{{ $id }}" name="{{ $name }}" @required($required)
            aria-invalid="{{ $error ? 'true' : 'false' }}"
            {{ $attributes->except(['class', 'id'])->class([
                'block w-full rounded-md border bg-white px-3 py-2 text-sm transition focus:outline-none focus:ring-2 dark:bg-slate-800 dark:text-white',
                'border-slate-300 focus:border-blue-600 focus:ring-blue-600/20 dark:border-slate-700' => ! $error,
                'border-danger focus:border-danger focus:ring-danger/20' => $error,
            ]) }}>
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $val => $text)
            <option value="{{ $val }}" @selected((string) $val === $current)>{{ $text }}</option>
        @endforeach
        {{ $slot }}
    </select>

    @if ($hint && ! $error)
        <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
    @endif
    @if ($error)
        <p class="mt-1 text-xs font-medium text-danger" role="alert">{{ $error }}</p>
    @endif
</div>

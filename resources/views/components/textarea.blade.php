@props(['name', 'label' => null, 'value' => null, 'required' => false, 'hint' => null, 'rows' => 4, 'bag' => 'default'])
@php
    $id = $attributes->get('id', 'f-'.str_replace(['[', ']', '.'], '-', $name));
    $error = $errors->getBag($bag)->first($name);
@endphp

<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $id }}" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">
            {{ $label }} @if($required)<span class="text-danger" aria-hidden="true">*</span>@endif
        </label>
    @endif

    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" @required($required)
              aria-invalid="{{ $error ? 'true' : 'false' }}"
              {{ $attributes->except(['class', 'id'])->class([
                  'block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-4 dark:bg-slate-800 dark:text-white',
                  'border-slate-300 focus:border-brand-500 focus:ring-brand-500/15 dark:border-slate-600' => ! $error,
                  'border-danger focus:border-danger focus:ring-danger/15' => $error,
              ]) }}>{{ old($name, $value) }}</textarea>

    @if ($hint && ! $error)
        <p class="mt-1.5 text-xs text-slate-500">{{ $hint }}</p>
    @endif
    @if ($error)
        <p class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ $error }}</p>
    @endif
</div>

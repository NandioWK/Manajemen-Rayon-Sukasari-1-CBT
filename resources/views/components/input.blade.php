@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'required' => false,
    'hint' => null,
    'icon' => null,
    'bag' => 'default',
])
@php
    $id = $attributes->get('id', 'f-'.str_replace(['[', ']', '.'], '-', $name));
    $error = $errors->getBag($bag)->first($name);
    $isPassword = $type === 'password';
    $current = $isPassword || $type === 'file' ? null : old($name, $value);
@endphp

<div {{ $attributes->only('class') }} @if($isPassword) x-data="{ show: false }" @endif>
    @if ($label)
        <label for="{{ $id }}" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">
            {{ $label }} @if($required)<span class="text-danger" aria-hidden="true">*</span>@endif
        </label>
    @endif

    <div class="relative">
        @if ($icon)
            <i data-lucide="{{ $icon }}" class="pointer-events-none absolute left-3.5 top-1/2 size-[18px] -translate-y-1/2 text-slate-400"></i>
        @endif

        <input id="{{ $id }}" name="{{ $name }}"
               @if($isPassword) :type="show ? 'text' : 'password'" @else type="{{ $type }}" @endif
               @if(! is_null($current)) value="{{ $current }}" @endif
               @required($required)
               aria-invalid="{{ $error ? 'true' : 'false' }}"
               @if($error) aria-describedby="{{ $id }}-error" @endif
               {{ $attributes->except(['class', 'id'])->class([
                   'block w-full rounded-xl border bg-white py-2.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-4 disabled:bg-slate-100 dark:bg-slate-800 dark:text-white dark:disabled:bg-slate-800/60',
                   'pl-10' => $icon,
                   'pl-3.5' => ! $icon,
                   'pr-11' => $isPassword,
                   'pr-3.5' => ! $isPassword,
                   'border-slate-300 focus:border-brand-500 focus:ring-brand-500/15 dark:border-slate-600' => ! $error,
                   'border-danger focus:border-danger focus:ring-danger/15' => $error,
               ]) }}>

        @if ($isPassword)
            <button type="button" @click="show = !show" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" aria-label="Tampilkan/sembunyikan password">
                <span x-show="!show"><i data-lucide="eye" class="size-[18px]"></i></span>
                <span x-show="show" x-cloak><i data-lucide="eye-off" class="size-[18px]"></i></span>
            </button>
        @endif
    </div>

    @if ($hint && ! $error)
        <p class="mt-1.5 text-xs text-slate-500">{{ $hint }}</p>
    @endif

    {{-- Pesan error berwarna merah di bawah input --}}
    @if ($error)
        <p id="{{ $id }}-error" class="mt-1.5 text-xs font-medium text-danger" role="alert">{{ $error }}</p>
    @endif
</div>

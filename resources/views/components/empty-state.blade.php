@props(['icon' => 'inbox', 'title' => 'Belum ada data', 'description' => null])
<div {{ $attributes->class('flex flex-col items-center justify-center px-6 py-12 text-center') }}>
    <div class="mb-4 grid size-16 place-items-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-slate-800">
        <i data-lucide="{{ $icon }}" class="size-8"></i>
    </div>
    <h3 class="font-display text-base font-bold text-slate-800 dark:text-white">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1 max-w-sm text-sm text-slate-500">{{ $description }}</p>
    @endif
    @if (trim($slot))
        <div class="mt-4">{{ $slot }}</div>
    @endif
</div>

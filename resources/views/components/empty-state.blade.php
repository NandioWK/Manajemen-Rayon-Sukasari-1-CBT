@props(['icon' => 'inbox', 'title' => 'Belum ada data', 'description' => null])
<div {{ $attributes->class('flex flex-col items-center justify-center px-6 py-10 text-center') }}>
    <div class="mb-3 grid size-11 place-items-center rounded-lg bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
        <i data-lucide="{{ $icon }}" class="size-5"></i>
    </div>
    <h3 class="text-sm font-semibold text-slate-800 dark:text-white">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1 max-w-sm text-xs text-slate-500">{{ $description }}</p>
    @endif
    @if (trim($slot))
        <div class="mt-3">{{ $slot }}</div>
    @endif
</div>

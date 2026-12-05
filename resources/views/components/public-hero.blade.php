@props([
    'badge' => null,
    'icon' => null,
    'title',
    'description' => null,
    'tone' => 'brand',
    'backRoute' => null,
    'backLabel' => 'Kembali',
])

<section class="border-b border-slate-200 bg-white py-8 sm:py-10 dark:border-slate-800 dark:bg-slate-900">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        @if ($backRoute)
            <div class="mb-3">
                <a href="{{ $backRoute }}" class="inline-flex items-center gap-1 text-xs font-medium text-slate-500 hover:text-blue-700 dark:text-slate-400">
                    <i data-lucide="arrow-left" class="size-3.5"></i>
                    <span>{{ $backLabel }}</span>
                </a>
            </div>
        @endif

        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                @if ($badge)
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-700 dark:text-blue-400">{{ $badge }}</p>
                @endif
                <h1 class="mt-1 text-2xl font-bold text-slate-900 sm:text-3xl dark:text-white">
                    {{ $title }}
                </h1>
                @if ($description)
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                        {{ $description }}
                    </p>
                @endif
            </div>

            @isset($actions)
                <div class="shrink-0">
                    {{ $actions }}
                </div>
            @endisset
        </div>

        @isset($stats)
            <div class="mt-6">
                {{ $stats }}
            </div>
        @endisset
    </div>
</section>

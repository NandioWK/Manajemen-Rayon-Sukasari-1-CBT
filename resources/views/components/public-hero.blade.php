@props([
    'badge' => null,
    'icon' => 'sparkles',
    'title',
    'description' => null,
    'tone' => 'brand',
    'backRoute' => null,
    'backLabel' => 'Kembali',
])

@php
    $badgeTones = [
        'brand'   => 'bg-indigo-50 text-[#4C5DF1] border-indigo-200/70 dark:bg-indigo-950/60 dark:text-indigo-300 dark:border-indigo-900/60',
        'orange'  => 'bg-orange-50 text-[#FF5500] border-orange-200/70 dark:bg-orange-950/60 dark:text-orange-300 dark:border-orange-900/60',
        'amber'   => 'bg-amber-50 text-amber-700 border-amber-200/70 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-900/60',
        'emerald' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-900/60',
    ];
    $badgeCls = $badgeTones[$tone] ?? $badgeTones['brand'];
@endphp

<section class="relative overflow-hidden border-b border-slate-200/80 bg-white/90 py-11 sm:py-14 dark:border-slate-800 dark:bg-slate-900/90">
    {{-- Latar titik halus + pendar warna ringan GPU-friendly --}}
    <div class="pointer-events-none absolute inset-0 radial-grid-pattern opacity-60"></div>
    <div class="pointer-events-none absolute -top-24 right-0 size-80 rounded-full bg-gradient-to-br from-[#FF5500]/10 via-[#4C5DF1]/10 to-transparent opacity-80"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($backRoute)
            <div class="mb-4 animate-slide-up-1">
                <a href="{{ $backRoute }}" class="group inline-flex items-center gap-1.5 rounded-full border border-slate-200/90 bg-white/90 px-3.5 py-1.5 text-xs font-bold text-slate-600 shadow-2xs transition hover:border-[#FF5500] hover:text-[#FF5500] dark:border-slate-800 dark:bg-slate-950 dark:text-slate-300">
                    <i data-lucide="arrow-left" class="size-3.5 transition-transform group-hover:-translate-x-0.5"></i>
                    <span>{{ $backLabel }}</span>
                </a>
            </div>
        @endif

        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                @if ($badge)
                    <span class="animate-slide-up-1 inline-flex items-center gap-2 rounded-full border px-3 py-1 text-xs font-bold {{ $badgeCls }}">
                        <i data-lucide="{{ $icon }}" class="size-3.5"></i>
                        <span>{{ $badge }}</span>
                    </span>
                @endif
                <h1 class="animate-slide-up-2 font-display mt-3 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl dark:text-white">
                    {{ $title }}
                </h1>
                @if ($description)
                    <p class="animate-slide-up-3 mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                        {{ $description }}
                    </p>
                @endif
            </div>

            @isset($actions)
                <div class="animate-slide-up-2 shrink-0">
                    {{ $actions }}
                </div>
            @endisset
        </div>

        @isset($stats)
            <div class="mt-8 animate-slide-up-3">
                {{ $stats }}
            </div>
        @endisset
    </div>
</section>

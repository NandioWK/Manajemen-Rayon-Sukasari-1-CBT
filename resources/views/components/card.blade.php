@props(['title' => null, 'subtitle' => null, 'padding' => true])
<section {{ $attributes->class('rounded-2xl border border-sky-200/70 bg-white/90 shadow-[0_10px_28px_-18px_rgba(18,52,88,0.16)] backdrop-blur-sm dark:border-slate-800 dark:bg-slate-900/90') }}>
    @if ($title || isset($actions))
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200/75 px-5 py-3.5 dark:border-slate-800">
            <div>
                @if ($title)
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-white">{{ $title }}</h2>
                @endif
                @if ($subtitle)
                    <p class="mt-0.5 text-xs text-slate-500">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="flex items-center gap-2">{{ $actions }}</div>
            @endisset
        </header>
    @endif

    <div @class(['p-5' => $padding])>
        {{ $slot }}
    </div>
</section>

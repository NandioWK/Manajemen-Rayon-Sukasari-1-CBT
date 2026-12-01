@props(['title' => null, 'subtitle' => null, 'padding' => true])
<section {{ $attributes->class('rounded-3xl border border-slate-100/90 bg-white shadow-[0_4px_24px_rgba(76,93,241,0.03)] transition-all duration-300 hover:shadow-[0_12px_32px_rgba(76,93,241,0.06)] dark:border-slate-800/90 dark:bg-slate-900') }}>
    @if ($title || isset($actions))
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100/80 px-6 py-4.5 dark:border-slate-800/70">
            <div>
                @if ($title)
                    <h2 class="font-display text-base font-extrabold text-slate-900 dark:text-white">{{ $title }}</h2>
                @endif
                @if ($subtitle)
                    <p class="mt-0.5 text-xs text-slate-400 font-medium">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="flex items-center gap-2">{{ $actions }}</div>
            @endisset
        </header>
    @endif

    <div @class(['p-6' => $padding])>
        {{ $slot }}
    </div>
</section>

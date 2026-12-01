{{-- Pemakaian: <x-table><x-slot:head><tr><th>..</th></tr></x-slot:head> <tr>..</tr></x-table> --}}
<div {{ $attributes->class('overflow-x-auto rounded-2xl') }}>
    <table class="min-w-full text-left text-sm">
        @isset($head)
            <thead class="border-b border-slate-100/80 bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:border-slate-800/80 dark:bg-slate-800/40 dark:text-slate-500 [&_th]:px-5 [&_th]:py-3.5">
                {{ $head }}
            </thead>
        @endisset
        <tbody class="divide-y divide-slate-100/80 dark:divide-slate-800/80 [&_td]:px-5 [&_td]:py-3.5 text-slate-700 dark:text-slate-200">
            {{ $slot }}
        </tbody>
    </table>
</div>

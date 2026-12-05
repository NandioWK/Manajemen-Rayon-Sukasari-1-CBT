{{-- Pemakaian: <x-table><x-slot:head><tr><th>..</th></tr></x-slot:head> <tr>..</tr></x-table> --}}
<div {{ $attributes->class('overflow-x-auto') }}>
    <table class="min-w-full text-left text-sm">
        @isset($head)
            <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600 dark:border-slate-800 dark:bg-slate-800/50 dark:text-slate-400 [&_th]:px-4 [&_th]:py-3">
                {{ $head }}
            </thead>
        @endisset
        <tbody class="divide-y divide-slate-200 dark:divide-slate-800 [&_td]:px-4 [&_td]:py-3 text-slate-700 dark:text-slate-200">
            {{ $slot }}
        </tbody>
    </table>
</div>

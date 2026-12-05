@props(['title' => null])
<x-layouts.base :title="$title">
    <div class="sky-atmosphere relative flex min-h-screen flex-col overflow-hidden">
        {{-- Giant subtle editorial watermark behind auth card (Bluebird signature) --}}
        <div aria-hidden="true" class="pointer-events-none fixed inset-x-0 top-1/2 -translate-y-1/2 select-none overflow-hidden text-center">
            <span class="font-editorial block whitespace-nowrap text-[clamp(5.5rem,17vw,16rem)] font-light leading-none tracking-[0.06em] text-white/35 dark:text-sky-200/[0.06]" translate="no">
                SUKASARI 1
            </span>
        </div>

        {{-- Top utility bar --}}
        <header class="relative z-10 mx-auto flex w-full max-w-6xl items-center justify-between px-4 py-5 sm:px-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-full border border-white/55 bg-white/35 px-3.5 py-1.5 text-xs font-medium text-slate-800 backdrop-blur-md transition-colors hover:bg-white/60 dark:border-white/15 dark:bg-slate-900/40 dark:text-slate-200 dark:hover:bg-slate-900/70">
                <i data-lucide="arrow-left" class="size-3.5" aria-hidden="true"></i>
                <span>Portal Publik</span>
            </a>

            <div x-data="themeToggle">
                <button type="button" @click="toggle()"
                        class="grid size-9 place-items-center rounded-full border border-white/55 bg-white/40 text-slate-700 backdrop-blur-md transition-colors hover:bg-white/70 dark:border-white/15 dark:bg-slate-900/50 dark:text-slate-200"
                        aria-label="Ganti tema gelap atau terang">
                    <span x-show="!dark"><i data-lucide="moon" class="size-4" aria-hidden="true"></i></span>
                    <span x-show="dark" x-cloak><i data-lucide="sun" class="size-4 text-amber-400" aria-hidden="true"></i></span>
                </button>
            </div>
        </header>

        {{-- Centered Frosted Glass Card --}}
        <main class="relative z-10 flex flex-1 items-center justify-center px-4 pb-12 pt-2 sm:px-6">
            <div class="w-full max-w-md">
                <div class="mb-5 flex items-center justify-center gap-3">
                    <div class="grid size-11 place-items-center rounded-2xl border border-white/70 bg-white/85 p-1.5 shadow-sm backdrop-blur-md dark:border-slate-700 dark:bg-slate-900/85">
                        <img src="{{ asset('images/logo-wikrama.png') }}" alt="Logo SMK Wikrama Bogor" width="32" height="32" class="size-full object-contain">
                    </div>
                    <div>
                        <p class="text-base font-semibold text-slate-900 dark:text-white leading-tight" translate="no">Rayon Sukasari 1</p>
                        <p class="text-xs text-slate-700/80 dark:text-sky-200/70">SMK Wikrama Bogor</p>
                    </div>
                </div>

                <div class="sky-glass-solid rounded-3xl p-6 sm:p-8">
                    {{ $slot }}
                </div>

                <p class="mt-6 text-center text-[11px] text-slate-700/75 dark:text-sky-200/60">
                    &copy; {{ date('Y') }} SMK Wikrama Bogor · Sistem Informasi Rayon Sukasari 1
                </p>
            </div>
        </main>
    </div>
</x-layouts.base>

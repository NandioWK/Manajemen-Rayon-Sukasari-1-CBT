@props([
    'title' => null,
    'description' => 'Portal Resmi Rayon Sukasari 1 SMK Wikrama Bogor · Satu Tujuan, Raih Masa Depan',
    'rayon' => null,
    'bkkUrl' => null,
])

@php
    $navItems = [
        ['label' => 'Beranda',   'route' => 'home',                  'match' => 'home',             'icon' => 'home'],
        ['label' => 'Struktur',  'route' => 'public.struktur',       'match' => 'public.struktur',  'icon' => 'network'],
        ['label' => 'Piket',     'route' => 'public.piket',          'match' => 'public.piket',     'icon' => 'spray-can'],
        ['label' => 'Kegiatan',  'route' => 'public.kegiatan.index', 'match' => 'public.kegiatan.*', 'icon' => 'calendar-days'],
        ['label' => 'Galeri',    'route' => 'public.galeri',         'match' => 'public.galeri',    'icon' => 'images'],
        ['label' => 'Prestasi',  'route' => 'public.prestasi',       'match' => 'public.prestasi',  'icon' => 'trophy'],
        ['label' => 'Talenta',   'route' => 'public.talenta.index',  'match' => 'public.talenta.*', 'icon' => 'sparkles'],
        ['label' => 'Alumni',    'route' => 'alumni.index',          'match' => 'alumni.index',     'icon' => 'graduation-cap'],
    ];

    $bkkHref = $bkkUrl ?? ('https://wa.me/' . preg_replace('/[^0-9]/', '', (string) config('sukasari.bkk_whatsapp', '6281998964210')) . '?text=' . rawurlencode('Halo BKK SMK Wikrama Bogor, saya tertarik menjalin kemitraan PKL / rekrutmen lulusan Rayon Sukasari 1.'));
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $description }}">
    <title>{{ $title ? $title . ' · ' : '' }}Rayon Sukasari 1 | SMK Wikrama Bogor</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-wikrama.png') }}">

    {{-- Terapkan tema gelap lebih awal agar tidak berkedip --}}
    <script>
        (function() {
            try {
                var theme = localStorage.getItem('theme');
                if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=Sora:wght@600;700;800;900&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=Sora:wght@600;700;800;900&display=swap" rel="stylesheet"></noscript>

    <style>[x-cloak] { display: none !important; }</style>

    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#FAF8F5] text-slate-900 antialiased dark:bg-[#0E0F12] dark:text-slate-100 selection:bg-[#FF5500] selection:text-white"
      x-data="{
        dark: document.documentElement.classList.contains('dark'),
        mobileMenu: false,
        scrolled: false
      }"
      x-init="
        $watch('dark', val => {
            document.documentElement.classList.toggle('dark', val);
            try { localStorage.setItem('theme', val ? 'dark' : 'light'); } catch (e) {}
            window.dispatchEvent(new CustomEvent('theme-changed', { detail: { dark: val } }));
            $nextTick(() => window.refreshIcons && window.refreshIcons());
        });
        let tick = false;
        window.addEventListener('scroll', () => {
            if (tick) return;
            tick = true;
            requestAnimationFrame(() => {
                scrolled = window.scrollY > 20;
                tick = false;
            });
        }, { passive: true });
      ">

    {{-- Top Reading Progress Bar --}}
    <div id="scroll-progress-bar" class="scroll-progress-bar" aria-hidden="true"></div>

    {{-- Navbar Minimalist Editorial --}}
    <header :class="scrolled ? 'bg-[#FAF8F5]/92 dark:bg-[#0E0F12]/92 shadow-sm backdrop-blur-md border-slate-200/80 dark:border-slate-800/80' : 'bg-[#FAF8F5]/75 dark:bg-[#0E0F12]/75 backdrop-blur-xs border-slate-200/50 dark:border-slate-800/50'"
            class="sticky top-0 z-50 border-b transition-all duration-300">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            {{-- Brand Official Wikrama Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
                <div class="relative grid size-10 place-items-center rounded-xl bg-white p-1 shadow-xs ring-1 ring-slate-200/80 transition-all duration-300 group-hover:scale-105 group-hover:-rotate-3 group-hover:shadow-md dark:bg-slate-900 dark:ring-slate-700">
                    <img src="{{ asset('images/logo-wikrama.png') }}" alt="Logo SMK Wikrama Bogor" class="size-full object-contain">
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5">
                        <span class="font-display text-base font-black tracking-tight text-slate-950 transition-colors group-hover:text-[#FF5500] dark:text-white">SUKASARI 1</span>
                        <span class="size-1.5 rounded-full bg-[#FF5500] animate-pulse"></span>
                    </div>
                    <span class="block text-[11px] text-slate-500 dark:text-slate-400 font-medium truncate max-w-[170px] sm:max-w-none">{{ $rayon?->slogan ?? 'Satu Tujuan, Raih Masa Depan' }}</span>
                </div>
            </a>

            {{-- Desktop Minimalist Nav Links with Animated Underline --}}
            <nav class="hidden lg:flex items-center gap-6 text-xs" aria-label="Navigasi Portal Publik">
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route']) }}"
                       @if($active) aria-current="page" @endif
                       @class([
                           'editorial-link py-1.5 transition-colors',
                           'text-slate-950 font-bold dark:text-white' => $active,
                           'text-slate-600 hover:text-slate-950 dark:text-slate-400 dark:hover:text-white font-semibold' => ! $active,
                       ])>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            {{-- Right Actions (Dark Mode + Masuk Portal) --}}
            <div class="flex items-center gap-2.5 sm:gap-3">
                <button type="button"
                        @click="dark = !dark"
                        class="group grid size-9 place-items-center rounded-full border border-slate-300/80 bg-white/80 text-slate-600 shadow-2xs transition-all hover:border-[#FF5500] hover:text-[#FF5500] hover:scale-105 active:scale-95 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300"
                        title="Beralih Tema"
                        aria-label="Toggle tema">
                    <i x-show="!dark" data-lucide="moon" class="size-4 transition-transform duration-300 group-hover:-rotate-12"></i>
                    <i x-show="dark" x-cloak data-lucide="sun" class="size-4 text-amber-400 transition-transform duration-300 group-hover:rotate-45"></i>
                </button>

                @auth
                    <a href="{{ route('dashboard') }}"
                       class="btn-shimmer group inline-flex items-center gap-2 rounded-full border border-slate-950 bg-slate-950 px-4 py-2 text-xs font-bold text-white shadow-xs transition-all hover:bg-[#FF5500] hover:border-[#FF5500] active:scale-95 dark:bg-white dark:text-slate-950 dark:border-white dark:hover:bg-[#FF5500] dark:hover:border-[#FF5500] dark:hover:text-white">
                        <span>Dashboard</span>
                        <i data-lucide="arrow-right" class="size-3.5 transition-transform group-hover:translate-x-0.5"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="btn-shimmer group inline-flex items-center gap-2 rounded-full border border-slate-950 bg-slate-950 px-4.5 py-2 text-xs font-bold text-white shadow-xs transition-all hover:bg-[#FF5500] hover:border-[#FF5500] active:scale-95 dark:bg-white dark:text-slate-950 dark:border-white dark:hover:bg-[#FF5500] dark:hover:border-[#FF5500] dark:hover:text-white">
                        <span>Masuk Portal</span>
                        <i data-lucide="arrow-right" class="size-3.5 transition-transform group-hover:translate-x-0.5"></i>
                    </a>
                @endauth

                {{-- Mobile Hamburger --}}
                <button type="button"
                        @click="mobileMenu = !mobileMenu"
                        class="grid size-9 place-items-center rounded-full border border-slate-300 text-slate-700 transition hover:border-[#FF5500] active:scale-95 lg:hidden dark:border-slate-800 dark:text-slate-300"
                        aria-label="Buka menu navigasi">
                    <i x-show="!mobileMenu" data-lucide="menu" class="size-4.5"></i>
                    <i x-show="mobileMenu" x-cloak data-lucide="x" class="size-4.5"></i>
                </button>
            </div>
        </div>

        {{-- Mobile Nav Drawer --}}
        <div x-show="mobileMenu" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="border-t border-slate-200/80 bg-[#FAF8F5]/95 px-4 py-4 backdrop-blur-md lg:hidden dark:border-slate-800 dark:bg-[#0E0F12]/95">
            <div class="grid grid-cols-2 gap-2">
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route']) }}"
                       @click="mobileMenu = false"
                       @class([
                           'flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-xs font-semibold transition active:scale-95',
                           'bg-[#FF5500] text-white font-bold shadow-xs' => $active,
                           'text-slate-700 hover:bg-slate-200/60 dark:text-slate-300 dark:hover:bg-slate-800' => ! $active,
                       ])>
                        <i data-lucide="{{ $item['icon'] }}" class="size-4"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>

            <div class="mt-3.5 pt-3.5 border-t border-slate-200/80 dark:border-slate-800 flex items-center gap-2">
                <a href="{{ $bkkHref }}" target="_blank" rel="noopener noreferrer"
                   class="flex-1 flex items-center justify-center gap-1.5 rounded-full border border-slate-300 py-2.5 text-xs font-bold text-slate-800 transition hover:border-[#FF5500] dark:border-slate-700 dark:text-slate-200">
                    <i data-lucide="message-circle" class="size-3.5"></i>
                    <span>Kemitraan BKK</span>
                </a>
                @guest
                    <a href="{{ route('login') }}"
                       class="flex-1 flex items-center justify-center gap-1.5 rounded-full bg-[#FF5500] py-2.5 text-xs font-bold text-white shadow-xs">
                        <i data-lucide="lock" class="size-3.5"></i>
                        <span>Masuk Portal</span>
                    </a>
                @else
                    <a href="{{ route('dashboard') }}"
                       class="flex-1 flex items-center justify-center gap-1.5 rounded-full bg-[#FF5500] py-2.5 text-xs font-bold text-white">
                        <i data-lucide="layout-dashboard" class="size-3.5"></i>
                        <span>Dashboard</span>
                    </a>
                @endguest
            </div>
        </div>
    </header>

    {{-- Konten Utama --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Footer Minimalist Editorial --}}
    <footer class="border-t border-slate-200/80 bg-[#FAF8F5] py-14 text-xs text-slate-500 dark:border-slate-800/80 dark:bg-[#0E0F12]">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 pb-10 border-b border-slate-200/60 dark:border-slate-800/60">
                <div class="flex items-center gap-3">
                    <div class="grid size-9 place-items-center rounded-xl bg-white p-1 ring-1 ring-slate-200/80 dark:bg-slate-900 dark:ring-slate-700">
                        <img src="{{ asset('images/logo-wikrama.png') }}" alt="Logo SMK Wikrama Bogor" class="size-full object-contain">
                    </div>
                    <div>
                        <span class="font-display font-black text-sm tracking-tight text-slate-950 dark:text-white">Rayon Sukasari 1</span>
                        <span class="block text-[11px] text-slate-400">SMK Wikrama Bogor</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-6 text-xs font-medium text-slate-600 dark:text-slate-400">
                    <a href="{{ route('home') }}" class="hover:text-[#FF5500] transition-colors">Beranda</a>
                    <a href="{{ route('public.struktur') }}" class="hover:text-[#FF5500] transition-colors">Struktur</a>
                    <a href="{{ route('public.piket') }}" class="hover:text-[#FF5500] transition-colors">Piket 5R</a>
                    <a href="{{ route('public.kegiatan.index') }}" class="hover:text-[#FF5500] transition-colors">Kegiatan</a>
                    <a href="{{ route('public.prestasi') }}" class="hover:text-[#FF5500] transition-colors">Prestasi</a>
                    <a href="{{ route('public.talenta.index') }}" class="hover:text-[#FF5500] transition-colors">Talenta</a>
                    <a href="{{ route('alumni.index') }}" class="hover:text-[#FF5500] transition-colors">Alumni</a>
                </div>

                <div class="flex items-center gap-2">
                    <a href="https://smkwikrama.sch.id" target="_blank" rel="noopener noreferrer"
                       class="grid size-8 place-items-center rounded-full border border-slate-300 text-slate-600 transition-all hover:-translate-y-0.5 hover:border-[#FF5500] hover:text-[#FF5500] dark:border-slate-800 dark:text-slate-300"
                       title="Website Wikrama">
                        <i data-lucide="globe" class="size-3.5"></i>
                    </a>
                    <a href="{{ $bkkHref }}" target="_blank" rel="noopener noreferrer"
                       class="grid size-8 place-items-center rounded-full border border-slate-300 text-slate-600 transition-all hover:-translate-y-0.5 hover:border-[#FF5500] hover:text-[#FF5500] dark:border-slate-800 dark:text-slate-300"
                       title="WhatsApp BKK">
                        <i data-lucide="message-circle" class="size-3.5"></i>
                    </a>
                    <a href="{{ route('login') }}"
                       class="grid size-8 place-items-center rounded-full border border-slate-300 text-slate-600 transition-all hover:-translate-y-0.5 hover:border-[#FF5500] hover:text-[#FF5500] dark:border-slate-800 dark:text-slate-300"
                       title="Portal Internal">
                        <i data-lucide="lock" class="size-3.5"></i>
                    </a>
                </div>
            </div>

            <div class="mt-8 flex flex-col items-center justify-between gap-3 sm:flex-row text-[11px] text-slate-400">
                <span>&copy; {{ date('Y') }} Rayon Sukasari 1 · SMK Wikrama Bogor. All rights reserved.</span>
                <span class="font-medium italic text-slate-500 dark:text-slate-400">
                    Ilmu yang Amaliah · Amal yang Ilmiah · Akhlaqul Karimah
                </span>
            </div>
        </div>
    </footer>

    {{-- Global Floating Back-to-Top Button with Scroll Progress Ring --}}
    <div x-data="{
             showTop: false,
             scrollProgress: 0,
             init() {
                 let ticking = false;
                 const update = () => {
                     const winScroll = window.scrollY || document.documentElement.scrollTop;
                     const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                     this.scrollProgress = height > 0 ? (winScroll / height) * 100 : 0;
                     this.showTop = winScroll > 320;
                     ticking = false;
                 };
                 window.addEventListener('scroll', () => {
                     if (ticking) return;
                     ticking = true;
                     requestAnimationFrame(update);
                 }, { passive: true });
             },
             scrollToTop() {
                 window.scrollTo({ top: 0, behavior: 'smooth' });
             }
         }"
         x-show="showTop" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 scale-90"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 scale-90"
         class="fixed bottom-6 right-6 z-40">
        <button type="button" @click="scrollToTop()"
                class="group relative grid size-11 place-items-center rounded-full bg-slate-950 text-white shadow-xl border border-slate-800 transition-all duration-300 hover:bg-[#FF5500] hover:scale-110 active:scale-95 dark:bg-white dark:text-slate-950 dark:hover:bg-[#FF5500] dark:hover:text-white"
                title="Kembali ke atas" aria-label="Kembali ke atas">
            <svg class="absolute inset-0 size-full -rotate-90" viewBox="0 0 36 36" aria-hidden="true">
                <path class="text-slate-800 dark:text-slate-300" stroke-width="2.5" stroke="currentColor" fill="none"
                      d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                <path class="text-[#FF5500]" stroke-width="2.5" stroke-dasharray="100, 100" :stroke-dashoffset="100 - scrollProgress" stroke-linecap="round" stroke="currentColor" fill="none"
                      d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
            </svg>
            <i data-lucide="arrow-up" class="size-4 relative z-10 transition-transform group-hover:-translate-y-0.5"></i>
        </button>
    </div>

    @stack('scripts')
</body>
</html>

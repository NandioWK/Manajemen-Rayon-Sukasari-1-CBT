@props([
    'title' => null,
    'description' => 'Portal Resmi Rayon Sukasari 1 SMK Wikrama Bogor · Satu Tujuan, Raih Masa Depan',
    'rayon' => null,
    'bkkUrl' => null,
    'transparentNav' => false,
])

@php
    $navItems = [
        ['label' => 'Beranda',   'route' => 'home',                  'match' => 'home'],
        ['label' => 'Struktur',  'route' => 'public.struktur',       'match' => 'public.struktur'],
        ['label' => 'Piket',     'route' => 'public.piket',          'match' => 'public.piket'],
        ['label' => 'Kegiatan',  'route' => 'public.kegiatan.index', 'match' => 'public.kegiatan.*'],
        ['label' => 'Galeri',    'route' => 'public.galeri',         'match' => 'public.galeri'],
        ['label' => 'Prestasi',  'route' => 'public.prestasi',       'match' => 'public.prestasi'],
        ['label' => 'Talenta',   'route' => 'public.talenta.index',  'match' => 'public.talenta.*'],
        ['label' => 'Alumni',    'route' => 'alumni.index',          'match' => 'alumni.index'],
    ];

    $bkkHref = $bkkUrl ?? ('https://wa.me/' . preg_replace('/[^0-9]/', '', (string) config('sukasari.bkk_whatsapp', '6281998964210')) . '?text=' . rawurlencode('Halo BKK SMK Wikrama Bogor, saya tertarik menjalin kemitraan PKL / rekrutmen lulusan Rayon Sukasari 1.'));
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="#D7EBF4" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#09111B" media="(prefers-color-scheme: dark)">
    <title>{{ $title ? $title . ' · ' : '' }}Rayon Sukasari 1 | SMK Wikrama Bogor</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-wikrama.png') }}">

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
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>[x-cloak] { display: none !important; }</style>

    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#EEF4F9] text-slate-800 antialiased dark:bg-[#09111B] dark:text-slate-100"
      x-data="{
        dark: document.documentElement.classList.contains('dark'),
        mobileMenu: false
      }"
      x-on:keydown.escape.window="mobileMenu = false"
      x-init="
        $watch('dark', val => {
            document.documentElement.classList.toggle('dark', val);
            try { localStorage.setItem('theme', val ? 'dark' : 'light'); } catch (e) {}
            window.dispatchEvent(new CustomEvent('theme-changed', { detail: { dark: val } }));
            $nextTick(() => window.refreshIcons && window.refreshIcons());
        });
      ">

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:rounded-full focus:bg-[#0070E0] focus:px-4 focus:py-2 focus:text-xs focus:font-semibold focus:text-white">
        Lewati ke konten utama
    </a>

    {{-- Navbar hanya dirender di atas bila bukan halaman landing yang sudah menyatukan nav ke hero stage --}}
    @if (! $transparentNav)
        <header class="sticky top-0 z-50 border-b border-sky-200/70 bg-white/85 backdrop-blur-md dark:border-slate-800 dark:bg-slate-900/85">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                    <img src="{{ asset('images/logo-wikrama.png') }}" alt="Logo SMK Wikrama Bogor" width="32" height="32" class="size-8 object-contain">
                    <div class="min-w-0">
                        <span class="block text-sm font-semibold text-slate-900 dark:text-white leading-tight" translate="no">Rayon Sukasari 1</span>
                        <span class="block text-[11px] text-slate-500 dark:text-slate-400">SMK Wikrama Bogor</span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center gap-1 text-xs" aria-label="Navigasi Portal Publik">
                    @foreach ($navItems as $item)
                        @php $active = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}"
                           @if($active) aria-current="page" @endif
                           @class([
                               'rounded-full px-3.5 py-1.5 transition-colors',
                               'border border-sky-200 bg-sky-50 font-semibold text-[#0070E0] dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-300' => $active,
                               'font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' => ! $active,
                           ])>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-2">
                    <button type="button" @click="dark = !dark"
                            class="grid size-9 place-items-center rounded-full border border-slate-200/90 bg-white text-slate-600 transition-colors hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300"
                            aria-label="Ganti tema gelap atau terang">
                        <i x-show="!dark" data-lucide="moon" class="size-4" aria-hidden="true"></i>
                        <i x-show="dark" x-cloak data-lucide="sun" class="size-4 text-amber-400" aria-hidden="true"></i>
                    </button>

                    @auth
                        <a href="{{ route('dashboard') }}" class="sky-pill-primary inline-flex h-9 items-center gap-1.5 rounded-full px-4 text-xs font-semibold text-white transition-colors">
                            <span>Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="sky-pill-primary inline-flex h-9 items-center gap-1.5 rounded-full px-4 text-xs font-semibold text-white transition-colors">
                            <span>Masuk</span>
                        </a>
                    @endauth

                    <button type="button" @click="mobileMenu = !mobileMenu" :aria-expanded="mobileMenu.toString()"
                            class="grid size-9 place-items-center rounded-full border border-slate-200 text-slate-700 lg:hidden dark:border-slate-700 dark:text-slate-300"
                            aria-label="Buka menu navigasi">
                        <i x-show="!mobileMenu" data-lucide="menu" class="size-4" aria-hidden="true"></i>
                        <i x-show="mobileMenu" x-cloak data-lucide="x" class="size-4" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div x-show="mobileMenu" x-cloak x-transition.opacity
                 class="border-t border-slate-200 bg-white px-4 py-3 overscroll-contain lg:hidden dark:border-slate-800 dark:bg-slate-900">
                <div class="grid grid-cols-2 gap-1.5">
                    @foreach ($navItems as $item)
                        @php $active = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}" @click="mobileMenu = false"
                           @class([
                               'flex min-h-[40px] items-center rounded-xl px-3 py-2 text-xs font-medium transition-colors',
                               'bg-sky-50 font-semibold text-[#0070E0] dark:bg-sky-950/60 dark:text-sky-300' => $active,
                               'text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => ! $active,
                           ])>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </header>
    @endif

    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    {{-- Footer Ringkas & Serasi --}}
    <footer class="border-t border-sky-200/60 bg-white/80 py-10 text-xs text-slate-500 backdrop-blur-sm dark:border-slate-800 dark:bg-slate-900/90">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-wikrama.png') }}" alt="" width="30" height="30" class="size-7.5 object-contain" aria-hidden="true">
                    <div>
                        <p class="font-semibold text-slate-900 dark:text-white" translate="no">Rayon Sukasari 1 · SMK Wikrama Bogor</p>
                        <p class="mt-0.5 text-slate-500">{{ $rayon?->slogan ?? 'Satu Tujuan, Raih Masa Depan' }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-5 text-slate-600 dark:text-slate-400">
                    <a href="https://smkwikrama.sch.id" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-[#0070E0] dark:hover:text-sky-400">SMK Wikrama</a>
                    <a href="{{ $bkkHref }}" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-[#0070E0] dark:hover:text-sky-400">Kemitraan BKK</a>
                    <a href="{{ route('login') }}" class="transition-colors hover:text-[#0070E0] dark:hover:text-sky-400">Portal Internal</a>
                </div>
            </div>
            <p class="mt-5 border-t border-slate-200/70 pt-4 text-[11px] text-slate-400 dark:border-slate-800">
                &copy; {{ date('Y') }} Rayon Sukasari 1 · SMK Wikrama Bogor.
            </p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

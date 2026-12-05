@php
    $heroNavItems = [
        ['label' => 'Beranda',  'route' => 'home',                  'match' => 'home'],
        ['label' => 'Struktur', 'route' => 'public.struktur',       'match' => 'public.struktur'],
        ['label' => 'Piket',    'route' => 'public.piket',          'match' => 'public.piket'],
        ['label' => 'Kegiatan', 'route' => 'public.kegiatan.index', 'match' => 'public.kegiatan.*'],
        ['label' => 'Galeri',   'route' => 'public.galeri',         'match' => 'public.galeri'],
        ['label' => 'Prestasi', 'route' => 'public.prestasi',       'match' => 'public.prestasi'],
        ['label' => 'Talenta',  'route' => 'public.talenta.index',  'match' => 'public.talenta.*'],
        ['label' => 'Alumni',   'route' => 'alumni.index',          'match' => 'alumni.index'],
    ];
    $tingkatList = $prestasis->pluck('tingkat')->filter()->map(fn ($v) => strtolower((string) $v))->unique()->values();
    $avatarInitials = $talentas->take(4)->map(fn ($t) => strtoupper(mb_substr($t->user->name ?? 'S', 0, 1)))->values();
    if ($avatarInitials->count() < 4) {
        $avatarInitials = collect(['S', 'R', 'A', 'N']);
    }
    $avatarPalette = [
        'from-sky-400 to-blue-600',
        'from-cyan-400 to-sky-600',
        'from-blue-500 to-indigo-600',
        'from-slate-600 to-slate-800',
    ];
@endphp

<x-layouts.public :rayon="$rayon" :bkkUrl="$bkkUrl" :transparentNav="true">
    {{-- ═══ HERO STAGE: BLUEBIRD SKY-GLASS EDITORIAL ═══ --}}
    <section class="sky-outer-frame px-3 pt-3 pb-10 sm:px-6 sm:pt-5 sm:pb-14 lg:px-8">
        <div class="sky-atmosphere relative mx-auto max-w-[1260px] overflow-hidden rounded-[26px] border border-white/60 shadow-[0_32px_70px_-24px_rgba(18,54,90,0.28)] sm:rounded-[34px] dark:border-sky-300/15 dark:shadow-[0_32px_70px_-24px_rgba(0,0,0,0.7)]">

            {{-- Soft atmospheric sky glow & mist highlights --}}
            <div class="pointer-events-none absolute inset-0" aria-hidden="true">
                <div class="absolute -top-24 left-1/2 h-[380px] w-[720px] -translate-x-1/2 rounded-full bg-white/35 blur-3xl dark:bg-sky-400/10"></div>
                <div class="absolute inset-x-0 bottom-0 h-56 bg-gradient-to-t from-[#759FBE]/45 via-transparent to-transparent dark:from-[#071525]/70"></div>
            </div>

            {{-- Integrated Floating Top Navigation --}}
            <header class="relative z-40 flex items-center justify-between gap-3 px-4 pt-4 sm:px-7 sm:pt-6 lg:px-10">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group">
                    <span class="grid size-9 place-items-center rounded-full bg-white/80 shadow-sm ring-1 ring-white/80 backdrop-blur-md transition-transform group-hover:scale-105 dark:bg-slate-900/70 dark:ring-sky-300/20">
                        <img src="{{ asset('images/logo-wikrama.png') }}" alt="Logo SMK Wikrama Bogor" width="24" height="24" class="size-6 object-contain">
                    </span>
                    <span class="hidden text-xs font-semibold tracking-tight text-slate-800 sm:inline dark:text-white" translate="no">
                        Sukasari 1
                    </span>
                </a>

                {{-- Centered Quiet Editorial Nav --}}
                <nav class="hidden lg:flex items-center gap-1 text-[12px]" aria-label="Navigasi Portal Publik">
                    @foreach ($heroNavItems as $item)
                        @php $active = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}"
                           @if($active) aria-current="page" @endif
                           @class([
                               'rounded-full px-3.5 py-1.5 transition-colors',
                               'border border-white/65 bg-white/25 font-medium text-slate-800 backdrop-blur-md dark:border-sky-300/30 dark:bg-white/10 dark:text-white' => $active,
                               'font-normal text-slate-700/85 hover:bg-white/20 hover:text-slate-900 dark:text-sky-100/80 dark:hover:bg-white/10 dark:hover:text-white' => ! $active,
                           ])>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                {{-- Right Controls: Theme Toggle + Crisp White Pill CTA --}}
                <div class="flex items-center gap-2">
                    <button type="button" @click="dark = !dark"
                            class="grid size-9 place-items-center rounded-full border border-white/60 bg-white/30 text-slate-700 backdrop-blur-md transition-colors hover:bg-white/60 dark:border-sky-300/25 dark:bg-slate-900/50 dark:text-sky-200 dark:hover:bg-slate-800"
                            aria-label="Ganti tema gelap atau terang">
                        <i x-show="!dark" data-lucide="moon" class="size-4" aria-hidden="true"></i>
                        <i x-show="dark" x-cloak data-lucide="sun" class="size-4 text-amber-300" aria-hidden="true"></i>
                    </button>

                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex h-9 items-center rounded-full bg-white px-4 text-xs font-semibold text-slate-800 shadow-[0_6px_18px_-6px_rgba(15,45,78,0.28)] transition-colors hover:bg-sky-50 dark:bg-sky-500 dark:text-white dark:hover:bg-sky-400">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex h-9 items-center rounded-full bg-white px-4 text-xs font-semibold text-slate-800 shadow-[0_6px_18px_-6px_rgba(15,45,78,0.28)] transition-colors hover:bg-sky-50 dark:bg-sky-500 dark:text-white dark:hover:bg-sky-400">
                            Masuk Portal
                        </a>
                    @endauth

                    <button type="button" @click="mobileMenu = !mobileMenu" :aria-expanded="mobileMenu.toString()"
                            class="grid size-9 place-items-center rounded-full border border-white/60 bg-white/35 text-slate-800 backdrop-blur-md lg:hidden dark:border-sky-300/25 dark:bg-slate-900/50 dark:text-white"
                            aria-label="Buka menu navigasi">
                        <i x-show="!mobileMenu" data-lucide="menu" class="size-4" aria-hidden="true"></i>
                        <i x-show="mobileMenu" x-cloak data-lucide="x" class="size-4" aria-hidden="true"></i>
                    </button>
                </div>
            </header>

            {{-- Mobile Frosted Nav Drawer --}}
            <div x-show="mobileMenu" x-cloak x-transition.opacity
                 class="relative z-40 mx-4 mt-3 rounded-2xl border border-white/70 bg-white/90 p-3 shadow-lg backdrop-blur-xl lg:hidden dark:border-sky-300/20 dark:bg-slate-900/95">
                <div class="grid grid-cols-2 gap-1.5">
                    @foreach ($heroNavItems as $item)
                        @php $active = request()->routeIs($item['match']); @endphp
                        <a href="{{ route($item['route']) }}" @click="mobileMenu = false"
                           @class([
                               'flex min-h-[40px] items-center rounded-xl px-3 py-2 text-xs font-medium transition-colors',
                               'bg-sky-50 font-semibold text-[#0070E0] dark:bg-sky-950/70 dark:text-sky-300' => $active,
                               'text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => ! $active,
                           ])>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- ═══ CENTERPIECE STAGE: EDITORIAL WATERMARK + BLUEBIRD SUBJECT ═══ --}}
            <div class="relative z-10 flex min-h-[600px] flex-col justify-between px-5 pt-6 pb-6 sm:min-h-[660px] sm:px-8 sm:pt-8 sm:pb-8 lg:min-h-[700px] lg:px-11 lg:pb-9">

                {{-- Giant Translucent Editorial Serif Watermark (Behind Subject) --}}
                <div class="pointer-events-none select-none absolute inset-x-0 top-[4%] sm:top-[6%] lg:top-[8%] z-10 flex justify-center overflow-hidden" aria-hidden="true">
                    <span class="font-editorial whitespace-nowrap text-center font-light uppercase leading-[0.86] tracking-[0.04em] text-white/50 dark:text-sky-100/15"
                          style="font-size: clamp(3.3rem, 13vw, 11rem); -webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,0.92) 45%, rgba(0,0,0,0.18) 100%); mask-image: linear-gradient(180deg, rgba(0,0,0,0.92) 45%, rgba(0,0,0,0.18) 100%);"
                          translate="no">
                        SUKASARI 1
                    </span>
                </div>

                {{-- Centered Foreground Logo SMK Wikrama Bogor (Overlaps Watermark) --}}
                <div class="pointer-events-none select-none relative z-20 mx-auto my-4 flex items-center justify-center sm:my-6 lg:absolute lg:inset-x-0 lg:top-[8%] lg:my-0" aria-hidden="true">
                    <div class="relative flex items-center justify-center rounded-full border border-white/55 bg-white/25 p-5 shadow-[0_28px_60px_-16px_rgba(14,48,86,0.28),inset_0_1px_0_rgba(255,255,255,0.65)] backdrop-blur-md sm:p-6 lg:p-7 dark:border-sky-300/25 dark:bg-slate-900/35">
                        <div class="pointer-events-none absolute -inset-6 rounded-full bg-white/30 blur-2xl dark:bg-sky-400/15"></div>
                        <img src="{{ asset('images/logo-wikrama.png') }}"
                             alt="Logo SMK Wikrama Bogor"
                             width="320"
                             height="320"
                             fetchpriority="high"
                             class="relative size-40 object-contain drop-shadow-[0_14px_26px_rgba(12,48,86,0.24)] sm:size-52 lg:size-64">
                    </div>
                </div>

                {{-- Spacer on desktop so bottom bar sits anchored neatly below centerpiece --}}
                <div class="hidden lg:block lg:h-[310px]" aria-hidden="true"></div>

                {{-- ═══ BOTTOM EDITORIAL DECK: LEFT HEADLINE & CTAS + RIGHT 3-CARD GLASS BENTO ═══ --}}
                <div class="relative z-30 mt-2 grid items-end gap-6 lg:mt-0 lg:grid-cols-12 lg:gap-5">

                    {{-- Bottom-Left: Airy Editorial Headline + Signature Dual Pill CTAs --}}
                    <div class="lg:col-span-4 lg:pb-1">
                        <h1 class="text-[2rem] font-light leading-[1.08] tracking-tight text-white drop-shadow-[0_2px_14px_rgba(18,52,88,0.22)] sm:text-[2.5rem] lg:text-[2.65rem]">
                            Pembinaan<br>
                            <span class="font-extralight text-white/65">&amp;</span>
                            <span class="font-normal">karakter</span>
                        </h1>
                        <p class="mt-3 max-w-xs text-[12.5px] leading-relaxed text-white/90 drop-shadow-[0_1px_6px_rgba(15,48,82,0.25)]">
                            Portal resmi <strong class="font-semibold text-white" translate="no">Rayon Sukasari 1</strong> SMK Wikrama Bogor bersama {{ $guru?->name ?? 'Didik Suryabuana, S.Kh, M.Kom' }}.
                        </p>

                        <div class="mt-5 flex flex-wrap items-center gap-2.5">
                            @auth
                                <a href="{{ route('dashboard') }}" class="sky-pill-primary inline-flex items-center gap-2.5 rounded-full py-1.5 pr-1.5 pl-4 text-xs font-medium text-white transition-transform hover:-translate-y-0.5">
                                    <span>Buka Dashboard</span>
                                    <span class="grid size-7 place-items-center rounded-full bg-white text-[#0070E0]">
                                        <i data-lucide="chevron-right" class="size-3.5" aria-hidden="true"></i>
                                    </span>
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="sky-pill-primary inline-flex items-center gap-2.5 rounded-full py-1.5 pr-1.5 pl-4 text-xs font-medium text-white transition-transform hover:-translate-y-0.5">
                                    <span>Masuk Portal</span>
                                    <span class="grid size-7 place-items-center rounded-full bg-white text-[#0070E0]">
                                        <i data-lucide="chevron-right" class="size-3.5" aria-hidden="true"></i>
                                    </span>
                                </a>
                            @endauth

                            <a href="{{ route('public.piket') }}" class="inline-flex h-10 items-center rounded-full bg-white px-5 text-xs font-medium text-slate-800 shadow-[0_8px_20px_-8px_rgba(15,45,78,0.25)] transition-colors hover:bg-sky-50 dark:bg-slate-900/90 dark:text-white dark:hover:bg-slate-800">
                                Jadwal Piket
                            </a>
                        </div>
                    </div>

                    {{-- Bottom-Right: Active Student Avatars + 3-Card Frosted Bento Strip --}}
                    <div class="lg:col-span-8">
                        {{-- Overlapping Avatars + Active Students Glass Pill --}}
                        <div class="mb-4 flex items-center justify-start gap-2.5 lg:justify-end">
                            <div class="flex -space-x-2" aria-hidden="true">
                                @foreach ($avatarInitials as $idx => $initial)
                                    <span class="grid size-7 place-items-center rounded-full border-2 border-white/85 bg-gradient-to-br {{ $avatarPalette[$idx % 4] }} text-[10px] font-semibold text-white shadow-sm">
                                        {{ $initial }}
                                    </span>
                                @endforeach
                            </div>
                            <a href="{{ route('public.struktur') }}" class="inline-flex items-center gap-1.5 rounded-full border border-white/55 bg-white/22 px-3.5 py-1.5 text-[11px] font-medium text-white backdrop-blur-md transition-colors hover:bg-white/35 dark:border-sky-300/25 dark:bg-slate-900/45">
                                <span class="text-white/85">Siswa Aktif</span>
                                <span class="font-semibold tabular-nums">+{{ (int) $stats['siswa'] }}</span>
                            </a>
                        </div>

                        {{-- 3-Card Asymmetric Frosted Glass Bento --}}
                        <div class="grid items-stretch gap-3.5 md:grid-cols-3">
                            {{-- Card 1: Translucent Glass (5R & Disiplin) --}}
                            <a href="{{ route('public.piket') }}" class="sky-glass-card group relative flex flex-col justify-between rounded-[22px] p-4 text-white transition-transform hover:-translate-y-0.5">
                                <span class="absolute top-3.5 right-3.5 grid size-7 place-items-center rounded-full border border-white/40 bg-white/15 text-white transition-colors group-hover:bg-white group-hover:text-[#0070E0]" aria-hidden="true">
                                    <i data-lucide="arrow-up-right" class="size-3.5"></i>
                                </span>
                                <div class="flex items-start gap-3 pr-7">
                                    <div class="grid size-11 shrink-0 place-items-center rounded-2xl border border-white/50 bg-white/20 shadow-inner backdrop-blur-md">
                                        <i data-lucide="shield-check" class="size-5 text-white" aria-hidden="true"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <span class="inline-block rounded-full border border-white/40 bg-white/15 px-2 py-0.5 text-[10px] font-medium tracking-wide text-white/95">
                                            Budaya 5R
                                        </span>
                                        <p class="mt-2 text-[13px] font-medium leading-snug text-white">
                                            Piket &amp; kehadiran terpantau tertib setiap hari
                                        </p>
                                    </div>
                                </div>
                            </a>

                            {{-- Card 2: Signature Elevated Solid White Card with 3D Crystal Orb --}}
                            <a href="{{ route('public.struktur') }}" class="sky-glass-solid group relative flex flex-col justify-between rounded-[24px] p-4 text-slate-800 transition-transform hover:-translate-y-1 md:-mt-6 dark:text-slate-100">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="-mt-1 -ml-1 flex items-center gap-2">
                                        <img src="{{ asset('images/orb-glass.png') }}"
                                             alt=""
                                             width="48"
                                             height="48"
                                             class="size-12 object-contain drop-shadow-[0_8px_14px_rgba(10,132,255,0.28)] transition-transform duration-300 group-hover:scale-105"
                                             aria-hidden="true">
                                    </div>
                                    <span class="grid size-7 place-items-center rounded-full border border-sky-200/80 bg-sky-50 text-[#0070E0] transition-colors group-hover:bg-[#0070E0] group-hover:text-white dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-300" aria-hidden="true">
                                        <i data-lucide="arrow-up-right" class="size-3.5"></i>
                                    </span>
                                </div>
                                <div class="mt-2">
                                    <p class="text-[14px] font-semibold leading-snug text-slate-900 dark:text-white">
                                        7 Program Keahlian
                                    </p>
                                    <p class="mt-1 text-[11px] leading-relaxed text-slate-500 dark:text-slate-400" translate="no">
                                        PPLG · TJKT · DKV · PMN · MPLB · HTL · KLN
                                    </p>
                                </div>
                            </a>

                            {{-- Card 3: Translucent Glass Metric Card (Prestasi & Talenta) --}}
                            <a href="{{ route('public.prestasi') }}" class="sky-glass-card group relative flex flex-col justify-between rounded-[22px] p-4 text-white transition-transform hover:-translate-y-0.5">
                                <span class="absolute top-3.5 right-3.5 grid size-7 place-items-center rounded-full border border-white/40 bg-white/15 text-white transition-colors group-hover:bg-white group-hover:text-[#0070E0]" aria-hidden="true">
                                    <i data-lucide="arrow-up-right" class="size-3.5"></i>
                                </span>
                                <div>
                                    <p class="text-[2.25rem] font-light leading-none tracking-tight text-white tabular-nums">
                                        {{ (int) $stats['prestasi'] }}<span class="text-xl text-white/75">+</span>
                                    </p>
                                    <p class="mt-2 text-[11px] leading-relaxed text-white/85">
                                        Prestasi terverifikasi, {{ (int) $stats['talenta'] }} talenta &amp; {{ (int) $stats['alumni'] }} alumni rayon.
                                    </p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══ BELOW-THE-FOLD EDITORIAL CONTENT (CLEAN, SPACIOUS, ZERO CLUTTER) ═══ --}}
    <div class="mx-auto max-w-[1220px] space-y-12 px-4 pb-16 sm:px-6 lg:px-8">

        {{-- 1. Pengumuman & Agenda Kegiatan --}}
        <div class="grid gap-6 lg:grid-cols-2">
            <section aria-labelledby="heading-pengumuman" class="rounded-[24px] border border-sky-200/70 bg-white/85 p-6 shadow-[0_10px_30px_-18px_rgba(18,52,88,0.16)] backdrop-blur-sm dark:border-slate-800 dark:bg-slate-900/90">
                <div class="mb-4 flex items-center justify-between border-b border-slate-200/80 pb-3 dark:border-slate-800">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#0070E0] dark:text-sky-400">Informasi</p>
                        <h2 id="heading-pengumuman" class="mt-0.5 text-lg font-semibold text-slate-900 dark:text-white">Pengumuman Terbaru</h2>
                    </div>
                </div>
                @if ($pengumumans->isEmpty())
                    <p class="py-6 text-sm text-slate-500">Belum ada pengumuman aktif saat ini.</p>
                @else
                    <ul class="divide-y divide-slate-200/75 dark:divide-slate-800">
                        @foreach ($pengumumans as $p)
                            <li class="py-3.5 first:pt-1 last:pb-0">
                                <div class="flex items-center gap-2 text-xs text-slate-500">
                                    <time datetime="{{ $p->published_at?->toDateString() }}" class="tabular-nums">{{ $p->published_at?->translatedFormat('d M Y') }}</time>
                                    @if ($p->is_pinned)
                                        <span class="rounded-full bg-sky-50 px-2 py-0.5 text-[10px] font-semibold text-[#0070E0] dark:bg-sky-950/70 dark:text-sky-300">Disematkan</span>
                                    @endif
                                </div>
                                <p class="mt-1 text-sm font-semibold text-slate-900 dark:text-white">{{ $p->title }}</p>
                                <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-slate-600 dark:text-slate-400">{{ $p->content }}</p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section aria-labelledby="heading-kegiatan" class="rounded-[24px] border border-sky-200/70 bg-white/85 p-6 shadow-[0_10px_30px_-18px_rgba(18,52,88,0.16)] backdrop-blur-sm dark:border-slate-800 dark:bg-slate-900/90">
                <div class="mb-4 flex items-center justify-between border-b border-slate-200/80 pb-3 dark:border-slate-800">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#0070E0] dark:text-sky-400">Kalender</p>
                        <h2 id="heading-kegiatan" class="mt-0.5 text-lg font-semibold text-slate-900 dark:text-white">Agenda Kegiatan</h2>
                    </div>
                    <a href="{{ route('public.kegiatan.index') }}" class="inline-flex items-center gap-1 rounded-full border border-sky-200/80 bg-sky-50/70 px-3 py-1 text-xs font-medium text-[#0070E0] transition-colors hover:bg-sky-100 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-300">
                        <span>Lihat semua</span>
                        <i data-lucide="arrow-up-right" class="size-3.5" aria-hidden="true"></i>
                    </a>
                </div>
                @if ($kegiatans->isEmpty())
                    <p class="py-6 text-sm text-slate-500">Belum ada agenda kegiatan tercatat.</p>
                @else
                    <ul class="divide-y divide-slate-200/75 dark:divide-slate-800">
                        @foreach ($kegiatans as $k)
                            <li class="py-3.5 first:pt-1 last:pb-0">
                                <p class="text-xs text-slate-500 tabular-nums">
                                    {{ $k->tanggal_mulai?->translatedFormat('d M Y') }}
                                    @if($k->lokasi) · {{ $k->lokasi }} @endif
                                </p>
                                <a href="{{ route('public.kegiatan.show', $k->slug) }}" class="mt-1 block text-sm font-semibold text-slate-900 transition-colors hover:text-[#0070E0] dark:text-white dark:hover:text-sky-400">
                                    {{ $k->judul }}
                                </a>
                                @if ($k->deskripsi)
                                    <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-slate-600 dark:text-slate-400">{{ $k->deskripsi }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>

        {{-- 2. Prestasi Siswa dengan Filter Instan --}}
        <section aria-labelledby="heading-prestasi" x-data="{ tingkat: 'semua' }" class="rounded-[24px] border border-sky-200/70 bg-white/85 p-6 shadow-[0_10px_30px_-18px_rgba(18,52,88,0.16)] backdrop-blur-sm dark:border-slate-800 dark:bg-slate-900/90">
            <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-[#0070E0] dark:text-sky-400">Capaian Rayon</p>
                    <h2 id="heading-prestasi" class="mt-0.5 text-lg font-semibold text-slate-900 dark:text-white">Prestasi Siswa</h2>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if ($tingkatList->count() > 1)
                        <div class="inline-flex flex-wrap items-center gap-1 rounded-full border border-sky-200/80 bg-[#EEF4F9] p-1 text-xs dark:border-slate-700 dark:bg-slate-800" role="tablist" aria-label="Filter tingkat prestasi">
                            <button type="button" role="tab" @click="tingkat = 'semua'" :aria-selected="(tingkat === 'semua').toString()"
                                    :class="tingkat === 'semua' ? 'bg-[#0070E0] text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white'"
                                    class="rounded-full px-3 py-1 transition-colors">Semua</button>
                            @foreach ($tingkatList as $t)
                                <button type="button" role="tab" @click="tingkat = '{{ $t }}'" :aria-selected="(tingkat === '{{ $t }}').toString()"
                                        :class="tingkat === '{{ $t }}' ? 'bg-[#0070E0] text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white'"
                                        class="rounded-full px-3 py-1 capitalize transition-colors">{{ $t }}</button>
                            @endforeach
                        </div>
                    @endif
                    <a href="{{ route('public.prestasi') }}" class="inline-flex items-center gap-1 rounded-full border border-sky-200/80 bg-sky-50/70 px-3 py-1.5 text-xs font-medium text-[#0070E0] transition-colors hover:bg-sky-100 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-300">
                        <span>Lihat semua</span>
                        <i data-lucide="arrow-up-right" class="size-3.5" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200/80 dark:border-slate-800">
                @if ($prestasis->isEmpty())
                    <p class="p-6 text-center text-sm text-slate-500">Belum ada prestasi terverifikasi.</p>
                @else
                    <x-table>
                        <x-slot:head>
                            <tr>
                                <th>Prestasi</th>
                                <th>Siswa</th>
                                <th>Tingkat</th>
                                <th class="whitespace-nowrap">Tanggal</th>
                            </tr>
                        </x-slot:head>
                        @foreach ($prestasis as $pr)
                            <tr x-show="tingkat === 'semua' || tingkat === '{{ strtolower((string) $pr->tingkat) }}'" class="transition-colors hover:bg-sky-50/50 dark:hover:bg-slate-800/40">
                                <td class="min-w-[200px]">
                                    <p class="font-medium text-slate-900 dark:text-white">{{ $pr->judul }}</p>
                                    @if ($pr->peringkat)
                                        <p class="text-xs text-slate-500">{{ $pr->peringkat }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap text-xs text-slate-700 dark:text-slate-300">
                                    {{ $pr->user?->name ?? '-' }}
                                    @if ($pr->user?->rombel)
                                        <span class="block text-slate-400">{{ $pr->user->rombel->nama }}</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap"><x-badge variant="primary">{{ ucfirst((string) $pr->tingkat) }}</x-badge></td>
                                <td class="whitespace-nowrap text-xs text-slate-500 tabular-nums">{{ $pr->tanggal?->translatedFormat('d M Y') ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </x-table>
                @endif
            </div>
        </section>

        {{-- 3. Talenta Siswa & Jejak Alumni --}}
        <div class="grid gap-6 lg:grid-cols-2">
            <section aria-labelledby="heading-talenta" class="rounded-[24px] border border-sky-200/70 bg-white/85 p-6 shadow-[0_10px_30px_-18px_rgba(18,52,88,0.16)] backdrop-blur-sm dark:border-slate-800 dark:bg-slate-900/90">
                <div class="mb-4 flex items-center justify-between border-b border-slate-200/80 pb-3 dark:border-slate-800">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#0070E0] dark:text-sky-400">Portofolio</p>
                        <h2 id="heading-talenta" class="mt-0.5 text-lg font-semibold text-slate-900 dark:text-white">Talenta Siswa</h2>
                    </div>
                    <a href="{{ route('public.talenta.index') }}" class="inline-flex items-center gap-1 rounded-full border border-sky-200/80 bg-sky-50/70 px-3 py-1 text-xs font-medium text-[#0070E0] transition-colors hover:bg-sky-100 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-300">
                        <span>Lihat semua</span>
                        <i data-lucide="arrow-up-right" class="size-3.5" aria-hidden="true"></i>
                    </a>
                </div>
                @if ($talentas->isEmpty())
                    <p class="py-6 text-sm text-slate-500">Belum ada profil talenta dipublikasikan.</p>
                @else
                    <ul class="divide-y divide-slate-200/75 dark:divide-slate-800">
                        @foreach ($talentas as $t)
                            <li class="flex items-center justify-between gap-3 py-3 first:pt-1 last:pb-0">
                                <div class="min-w-0">
                                    <a href="{{ route('public.talenta.show', $t->user->username) }}" class="block truncate text-sm font-semibold text-slate-900 transition-colors hover:text-[#0070E0] dark:text-white dark:hover:text-sky-400">
                                        {{ $t->user->name }}
                                    </a>
                                    <p class="truncate text-xs text-slate-500">{{ $t->headline ?? $t->user->rombel?->nama }}</p>
                                </div>
                                <a href="{{ route('public.talenta.show', $t->user->username) }}"
                                   class="grid size-8 shrink-0 place-items-center rounded-full border border-sky-200/80 bg-sky-50/70 text-[#0070E0] transition-colors hover:bg-[#0070E0] hover:text-white dark:border-slate-700 dark:bg-slate-800 dark:text-sky-300"
                                   aria-label="Lihat profil {{ $t->user->name }}">
                                    <i data-lucide="arrow-up-right" class="size-3.5" aria-hidden="true"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section aria-labelledby="heading-alumni" class="rounded-[24px] border border-sky-200/70 bg-white/85 p-6 shadow-[0_10px_30px_-18px_rgba(18,52,88,0.16)] backdrop-blur-sm dark:border-slate-800 dark:bg-slate-900/90">
                <div class="mb-4 flex items-center justify-between border-b border-slate-200/80 pb-3 dark:border-slate-800">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#0070E0] dark:text-sky-400">Lulusan</p>
                        <h2 id="heading-alumni" class="mt-0.5 text-lg font-semibold text-slate-900 dark:text-white">Jejak Alumni</h2>
                    </div>
                    <a href="{{ route('alumni.index') }}" class="inline-flex items-center gap-1 rounded-full border border-sky-200/80 bg-sky-50/70 px-3 py-1 text-xs font-medium text-[#0070E0] transition-colors hover:bg-sky-100 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-300">
                        <span>Direktori</span>
                        <i data-lucide="arrow-up-right" class="size-3.5" aria-hidden="true"></i>
                    </a>
                </div>
                @if ($alumnis->isEmpty())
                    <p class="py-6 text-sm text-slate-500">Belum ada data alumni terdaftar.</p>
                @else
                    <ul class="divide-y divide-slate-200/75 dark:divide-slate-800">
                        @foreach ($alumnis as $al)
                            <li class="py-3 first:pt-1 last:pb-0">
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $al->nama }}</p>
                                <p class="text-xs text-slate-500 tabular-nums">
                                    Angkatan {{ $al->angkatan_lulus }} · {{ $al->instansi ?: ($al->status_enum?->label() ?? 'Alumni') }}
                                </p>
                                @if ($al->testimoni)
                                    <p class="mt-1 line-clamp-2 text-xs italic text-slate-600 dark:text-slate-400">“{{ $al->testimoni }}”</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>

        {{-- 4. Galeri Dokumentasi dengan Lightbox Interaktif --}}
        @if ($galeris->isNotEmpty())
            <section aria-labelledby="heading-galeri" x-data="{ preview: null }" x-on:keydown.escape.window="preview = null" class="rounded-[24px] border border-sky-200/70 bg-white/85 p-6 shadow-[0_10px_30px_-18px_rgba(18,52,88,0.16)] backdrop-blur-sm dark:border-slate-800 dark:bg-slate-900/90">
                <div class="mb-5 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#0070E0] dark:text-sky-400">Dokumentasi</p>
                        <h2 id="heading-galeri" class="mt-0.5 text-lg font-semibold text-slate-900 dark:text-white">Galeri Rayon</h2>
                    </div>
                    <a href="{{ route('public.galeri') }}" class="inline-flex items-center gap-1 rounded-full border border-sky-200/80 bg-sky-50/70 px-3 py-1 text-xs font-medium text-[#0070E0] transition-colors hover:bg-sky-100 dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-300">
                        <span>Lihat semua</span>
                        <i data-lucide="arrow-up-right" class="size-3.5" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                    @foreach ($galeris as $g)
                        <button type="button"
                                @click="preview = { url: @js($g->url), judul: @js($g->judul) }"
                                class="group overflow-hidden rounded-2xl border border-slate-200/80 bg-white text-left transition-all hover:-translate-y-0.5 hover:border-[#0A84FF] dark:border-slate-800 dark:bg-slate-900 dark:hover:border-sky-500">
                            <img src="{{ $g->url }}" alt="{{ $g->judul }}" width="400" height="300" class="aspect-[4/3] w-full object-cover" loading="lazy">
                            <span class="block truncate px-3 py-2.5 text-xs font-medium text-slate-700 group-hover:text-[#0070E0] dark:text-slate-300 dark:group-hover:text-sky-400">{{ $g->judul }}</span>
                        </button>
                    @endforeach
                </div>

                {{-- Lightbox Modal --}}
                <div x-show="preview" x-cloak x-transition.opacity
                     role="dialog" aria-modal="true" aria-label="Pratinjau foto galeri"
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 overscroll-contain">
                    <div @click="preview = null" class="absolute inset-0 bg-slate-950/75 backdrop-blur-sm"></div>
                    <div class="relative z-10 w-full max-w-3xl overflow-hidden rounded-2xl border border-slate-700 bg-slate-900 shadow-2xl">
                        <div class="flex items-center justify-between border-b border-slate-800 px-4 py-3 text-white">
                            <p class="truncate text-sm font-medium" x-text="preview?.judul"></p>
                            <button type="button" @click="preview = null" class="grid size-8 place-items-center rounded-full text-slate-400 transition-colors hover:bg-slate-800 hover:text-white" aria-label="Tutup pratinjau">
                                <i data-lucide="x" class="size-4" aria-hidden="true"></i>
                            </button>
                        </div>
                        <div class="flex max-h-[75vh] items-center justify-center bg-black p-2">
                            <img :src="preview?.url" :alt="preview?.judul || ''" class="max-h-[70vh] w-auto object-contain">
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- 5. Kemitraan BKK Banner (Serasi dengan Sky-Glass) --}}
        <section class="sky-dashboard-banner flex flex-col items-start justify-between gap-4 rounded-[24px] px-6 py-6 sm:flex-row sm:items-center sm:px-8">
            <div class="max-w-xl">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-[#0070E0] dark:text-sky-300">Kemitraan Industri</p>
                <h2 class="mt-1 text-lg font-semibold text-slate-900 dark:text-white">Rekrutmen &amp; PKL Lulusan Rayon Sukasari 1</h2>
                <p class="mt-1 text-xs leading-relaxed text-slate-600 dark:text-slate-300">
                    Terhubung langsung dengan Bursa Kerja Khusus (BKK) SMK Wikrama Bogor untuk kebutuhan talenta industri.
                </p>
            </div>
            <a href="{{ $bkkUrl }}" target="_blank" rel="noopener noreferrer"
               class="sky-pill-primary inline-flex shrink-0 items-center gap-2.5 rounded-full py-1.5 pr-1.5 pl-4 text-xs font-medium text-white transition-transform hover:-translate-y-0.5">
                <span>Hubungi BKK</span>
                <span class="grid size-7 place-items-center rounded-full bg-white text-[#0070E0]">
                    <i data-lucide="chevron-right" class="size-3.5" aria-hidden="true"></i>
                </span>
            </a>
        </section>
    </div>
</x-layouts.public>

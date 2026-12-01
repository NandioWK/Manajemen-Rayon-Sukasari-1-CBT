@props(['title' => null])
<x-layouts.base :title="$title">
    <div id="scroll-progress-bar" class="scroll-progress-bar" aria-hidden="true"></div>

    <div class="relative min-h-screen grid lg:grid-cols-12 bg-[#F0F3FC] dark:bg-[#0B0F19]">

        {{-- ══════════════════════════════════════════════════════
             PANEL KIRI (DESKTOP): INTERACTIVE EDITORIAL SHOWCASE
        ══════════════════════════════════════════════════════ --}}
        <aside class="relative hidden overflow-hidden bg-slate-950 p-10 xl:p-14 text-white lg:col-span-5 xl:col-span-6 lg:flex lg:flex-col lg:justify-between shadow-2xl"
               x-data="{
                   slide: 0,
                   slides: [
                       {
                           badge: 'Budaya Kerja 5R',
                           title: 'Disiplin Harian Sebelum 07:00 WIB',
                           desc: 'Penjadwalan piket mingguan Senin–Jumat, pelaporan aktivitas 5R praktis, dan rekap kedisiplinan real-time.',
                           statLabel: 'Kepatuhan Rayon',
                           statValue: '5 Area 5R',
                           icon: 'spray-can'
                       },
                       {
                           badge: 'Etalase Karya & Prestasi',
                           title: 'Hall of Fame & Portofolio Talenta',
                           desc: 'Ajukan piagam lomba dengan apresiasi Poin SOP otomatis, bangun profil portofolio karya, dan pamerkan sertifikasi BNSP.',
                           statLabel: 'Jalur Kompetensi',
                           statValue: '7 Kejuruan',
                           icon: 'trophy'
                       },
                       {
                           badge: 'Jejaring Alumni & BKK',
                           title: 'Tracer Study Mandiri & Alumni Mentor',
                           desc: 'Terhubung bersama lulusan Sukasari 1 yang berkarya di industri maupun perguruan tinggi untuk bimbingan karier dan PKL.',
                           statLabel: 'Kolaborasi',
                           statValue: 'Mentorship',
                           icon: 'graduation-cap'
                       }
                   ],
                   timer: null,
                   init() {
                       this.start();
                   },
                   start() {
                       this.stop();
                       this.timer = setInterval(() => {
                           this.slide = (this.slide + 1) % this.slides.length;
                       }, 5500);
                   },
                   stop() {
                       if (this.timer) clearInterval(this.timer);
                   },
                   pick(idx) {
                       this.slide = idx;
                       this.start();
                       this.$nextTick(() => window.refreshIcons && window.refreshIcons());
                   }
               }"
               @mouseenter="stop()"
               @mouseleave="start()">

            {{-- Subtle Radial Grid + Gradient Pendar GPU-friendly --}}
            <div class="pointer-events-none absolute inset-0 opacity-20" style="background-image: radial-gradient(rgba(165,180,252,0.35) 1px, transparent 1px); background-size: 26px 26px;"></div>
            <div class="pointer-events-none absolute -right-28 -top-28 size-[28rem] rounded-full bg-gradient-to-br from-[#4C5DF1]/35 via-[#4C5DF1]/10 to-transparent"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-24 size-[26rem] rounded-full bg-gradient-to-tr from-[#FF5500]/25 via-[#FF5500]/5 to-transparent"></div>

            {{-- Top Brand Row --}}
            <div class="relative z-10 flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="group flex items-center gap-3.5">
                    <div class="grid size-12 place-items-center rounded-2xl bg-white p-1.5 shadow-xl transition-transform duration-300 group-hover:scale-105 group-hover:-rotate-3">
                        <img src="{{ asset('images/logo-wikrama.png') }}" alt="Logo SMK Wikrama Bogor" class="size-full object-contain">
                    </div>
                    <div>
                        <p class="font-display text-base font-black leading-tight tracking-tight text-white">SUKASARI 1</p>
                        <p class="text-[11px] uppercase tracking-widest text-indigo-200/80 font-semibold">SMK Wikrama Bogor</p>
                    </div>
                </a>

                <a href="{{ route('home') }}"
                   class="group inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-bold text-white backdrop-blur-xs transition hover:border-[#FF5500]/60 hover:bg-[#FF5500]">
                    <i data-lucide="arrow-left" class="size-3.5 transition-transform group-hover:-translate-x-0.5"></i>
                    <span>Portal Publik</span>
                </a>
            </div>

            {{-- Middle Headline & Interactive Feature Carousel --}}
            <div class="relative z-10 my-auto space-y-7 max-w-xl py-8">
                <div class="space-y-4">
                    <span class="animate-slide-up-1 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-[11px] font-bold tracking-wider uppercase text-indigo-100 backdrop-blur-xs">
                        <span class="size-2 rounded-full bg-[#FF5500] animate-pulse"></span>
                        Portal Manajemen Terpadu
                    </span>
                    <h1 class="animate-slide-up-2 font-display text-4xl xl:text-5xl font-black leading-[1.08] tracking-tight text-white">
                        Satu Tujuan.<br>
                        <span class="bg-gradient-to-r from-[#818CF8] via-white to-[#FF7A45] bg-clip-text text-transparent">Raih Masa Depan.</span>
                    </h1>
                    <p class="animate-slide-up-3 text-sm leading-relaxed text-slate-300 max-w-md">
                        Platform pembinaan karakter, pelaporan piket 5R, pencatatan prestasi &amp; sertifikasi, portofolio talenta, hingga jejak alumni Rayon Sukasari 1.
                    </p>
                </div>

                {{-- Interactive Showcase Card --}}
                <div class="animate-float-gentle rounded-3xl border border-white/15 bg-white/[0.07] p-6 backdrop-blur-md shadow-2xl">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <div class="flex items-center gap-2.5">
                            <div class="grid size-9 place-items-center rounded-xl bg-[#FF5500] text-white shadow-md shadow-orange-500/25">
                                <i :data-lucide="slides[slide].icon" class="size-4.5"></i>
                            </div>
                            <span class="text-xs font-extrabold uppercase tracking-wider text-orange-300" x-text="slides[slide].badge"></span>
                        </div>
                        <span class="rounded-full bg-white/10 px-2.5 py-1 font-mono text-[10px] font-bold text-indigo-200" x-text="slides[slide].statValue"></span>
                    </div>

                    <div class="min-h-[82px]">
                        <h2 class="font-display text-lg font-extrabold text-white" x-text="slides[slide].title"></h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-300" x-text="slides[slide].desc"></p>
                    </div>

                    {{-- Slide Switcher Pills --}}
                    <div class="mt-5 flex items-center justify-between gap-4 border-t border-white/10 pt-4">
                        <div class="flex items-center gap-1.5">
                            <template x-for="(s, idx) in slides" :key="idx">
                                <button type="button"
                                        @click="pick(idx)"
                                        :aria-label="'Slide ' + (idx + 1)"
                                        :class="slide === idx ? 'w-7 bg-[#FF5500]' : 'w-2 bg-white/25 hover:bg-white/45'"
                                        class="h-2 rounded-full transition-all duration-300"></button>
                            </template>
                        </div>
                        <span class="text-[11px] font-medium italic text-slate-400">“Ilmu yang Amaliah, Amal yang Ilmiah”</span>
                    </div>
                </div>
            </div>

            {{-- Bottom Quick Trust Strip --}}
            <div class="relative z-10 flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-5 text-xs text-slate-400">
                <span>&copy; {{ date('Y') }} Rayon Sukasari 1 · SMK Wikrama Bogor</span>
                <div class="flex items-center gap-3 font-semibold text-slate-300">
                    <span class="inline-flex items-center gap-1"><span class="size-1.5 rounded-full bg-emerald-400"></span> Poin SOP</span>
                    <span class="inline-flex items-center gap-1"><span class="size-1.5 rounded-full bg-[#4C5DF1]"></span> Piket 5R</span>
                    <span class="inline-flex items-center gap-1"><span class="size-1.5 rounded-full bg-[#FF5500]"></span> Showcase</span>
                </div>
            </div>
        </aside>

        {{-- ══════════════════════════════════════════════════════
             PANEL KANAN (FORM LOGIN / REGISTER - RESPONSIF PENUH)
        ══════════════════════════════════════════════════════ --}}
        <main class="relative flex flex-col justify-center px-4 py-8 sm:px-8 md:px-12 lg:col-span-7 xl:col-span-6 lg:py-12 overflow-hidden">
            {{-- Ambient latar halus untuk panel kanan --}}
            <div class="pointer-events-none absolute inset-0 radial-grid-pattern opacity-60"></div>
            <div class="pointer-events-none absolute -top-28 -right-28 size-72 rounded-full bg-[#4C5DF1]/10 dark:bg-[#4C5DF1]/15"></div>
            <div class="pointer-events-none absolute -bottom-28 -left-24 size-64 rounded-full bg-[#FF5500]/8 dark:bg-[#FF5500]/10"></div>

            <div class="relative z-10 mx-auto w-full max-w-lg animate-page-enter">
                {{-- Top Bar Responsive (Mobile Hero Header + Desktop Theme Toggle) --}}
                <div class="mb-5 flex items-center justify-between gap-3">
                    <a href="{{ route('home') }}" class="group flex items-center gap-2.5 lg:hidden">
                        <div class="grid size-10 place-items-center rounded-xl bg-white p-1 shadow-sm ring-1 ring-slate-200/80 dark:bg-slate-900 dark:ring-slate-700">
                            <img src="{{ asset('images/logo-wikrama.png') }}" alt="Logo SMK Wikrama Bogor" class="size-full object-contain">
                        </div>
                        <div>
                            <span class="block font-display text-sm font-black tracking-tight text-slate-900 dark:text-white">RAYON SUKASARI 1</span>
                            <span class="block text-[10px] font-semibold text-slate-500 dark:text-slate-400">SMK Wikrama Bogor</span>
                        </div>
                    </a>

                    <a href="{{ route('home') }}" class="hidden lg:inline-flex items-center gap-1.5 rounded-full border border-slate-200/80 bg-white/80 px-3.5 py-1.5 text-xs font-bold text-slate-600 shadow-2xs transition hover:border-[#4C5DF1] hover:text-[#4C5DF1] dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">
                        <i data-lucide="globe" class="size-3.5"></i>
                        <span>Beranda Portal</span>
                    </a>

                    <div class="flex items-center gap-2" x-data="themeToggle">
                        <a href="{{ route('home') }}" class="inline-flex lg:hidden items-center gap-1 rounded-full border border-slate-200/90 bg-white/90 px-3 py-1.5 text-[11px] font-bold text-slate-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">
                            <i data-lucide="arrow-left" class="size-3"></i>
                            <span>Beranda</span>
                        </a>
                        <button type="button" @click="toggle()"
                                class="group grid size-9.5 place-items-center rounded-full border border-slate-200/90 bg-white/90 text-slate-500 shadow-2xs transition hover:border-[#4C5DF1] hover:text-[#4C5DF1] active:scale-95 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300"
                                aria-label="Ganti tema">
                            <span x-show="!dark"><i data-lucide="moon" class="size-4.5 transition-transform duration-300 group-hover:-rotate-12"></i></span>
                            <span x-show="dark" x-cloak><i data-lucide="sun" class="size-4.5 text-amber-400 transition-transform duration-300 group-hover:rotate-45"></i></span>
                        </button>
                    </div>
                </div>

                {{-- Kartu Utama Form Auth --}}
                <div class="rounded-[28px] border border-slate-200/80 bg-white/95 p-6 sm:p-8 shadow-[0_20px_50px_-15px_rgba(76,93,241,0.12)] backdrop-blur-sm dark:border-slate-800 dark:bg-slate-900/95">
                    {{ $slot }}
                </div>

                <p class="mt-5 text-center text-[11px] font-medium text-slate-400 lg:hidden">
                    &copy; {{ date('Y') }} Rayon Sukasari 1 · SMK Wikrama Bogor
                </p>
            </div>
        </main>
    </div>
</x-layouts.base>

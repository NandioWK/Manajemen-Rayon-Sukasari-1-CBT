<x-layouts.public :rayon="$rayon" :bkkUrl="$bkkUrl">
    {{-- ══════════════════════════════════════════════════════════
         HERO SECTION: EDITORIAL CREATIVE STUDIO AESTHETIC & ANIMATIONS
    ══════════════════════════════════════════════════════════ --}}
    <section class="relative overflow-hidden pt-12 pb-16 lg:pt-16 lg:pb-24">
        {{-- Subtle radial background ambiance --}}
        <div class="pointer-events-none absolute -top-40 left-1/2 -translate-x-1/2 size-[680px] rounded-full bg-gradient-to-b from-[#FF5500]/12 via-[#FF5500]/5 to-transparent blur-3xl -z-10 animate-pulse-glow"></div>

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-12 lg:items-center">
                {{-- Left Column: Big Bold Typography & Staggered Kinetic Entrance --}}
                <div class="lg:col-span-7">
                    {{-- Eyebrow Label with Pulsing Live Dot --}}
                    <div class="flex items-center gap-2.5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-6">
                        <span class="relative flex size-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#FF5500] opacity-75"></span>
                            <span class="relative inline-flex rounded-full size-2.5 bg-[#FF5500]"></span>
                        </span>
                        <span class="h-0.5 w-6 bg-[#FF5500]"></span>
                        <span>Portal Resmi Rayon Sukasari 1 · SMK Wikrama Bogor</span>
                    </div>

                    {{-- Giant Display Title with Staggered Kinetic Slide-Up --}}
                    <h1 class="font-display text-5xl sm:text-7xl lg:text-8xl font-black uppercase tracking-tight text-slate-950 dark:text-white leading-[0.92]">
                        <span class="block animate-slide-up-1">SATU</span>
                        <span class="block animate-slide-up-2">TUJUAN.</span>
                        <span class="block animate-slide-up-3 text-[#FF5500] drop-shadow-[0_4px_35px_rgba(255,85,0,0.3)]">MASA DEPAN.</span>
                    </h1>

                    {{-- Focused Description --}}
                    <p class="mt-6 max-w-xl text-sm sm:text-base leading-relaxed text-slate-600 dark:text-slate-400 font-medium animate-slide-up-3">
                        Pusat informasi dan pembinaan karakter holistik bagi <strong class="text-slate-950 dark:text-white">{{ (int) $stats['siswa'] }} Siswa Aktif</strong> Rayon Sukasari 1 SMK Wikrama Bogor bersama Guru Pembimbing <strong class="text-slate-950 dark:text-white">{{ $guru?->name ?? 'Didik Suryabuana, S.Kh, M.Kom' }}</strong>.
                    </p>

                    {{-- Action Buttons with Shimmer & Micro-Interactions --}}
                    <div class="mt-8 flex flex-wrap items-center gap-3.5 animate-slide-up-3">
                        @auth
                            <a href="{{ route('dashboard') }}"
                               class="btn-shimmer inline-flex items-center gap-2 rounded-full bg-[#FF5500] px-7 py-3.5 text-xs sm:text-sm font-bold text-white shadow-lg shadow-orange-500/25 transition-all duration-300 hover:bg-[#E04B00] hover:scale-105 active:scale-95 hover:shadow-orange-500/40">
                                <span>Buka Dashboard Saya</span>
                                <i data-lucide="arrow-right" class="size-4 transition-transform group-hover:translate-x-1"></i>
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="btn-shimmer inline-flex items-center gap-2 rounded-full bg-[#FF5500] px-7 py-3.5 text-xs sm:text-sm font-bold text-white shadow-lg shadow-orange-500/25 transition-all duration-300 hover:bg-[#E04B00] hover:scale-105 active:scale-95 hover:shadow-orange-500/40">
                                <span>Masuk Portal Internal</span>
                                <i data-lucide="arrow-right" class="size-4 transition-transform group-hover:translate-x-1"></i>
                            </a>
                        @endauth

                        <a href="{{ route('public.piket') }}"
                           class="group inline-flex items-center gap-2.5 rounded-full border border-slate-300 bg-white/90 px-6 py-3.5 text-xs sm:text-sm font-bold text-slate-800 shadow-2xs backdrop-blur-xs transition-all duration-300 hover:border-[#FF5500] hover:text-[#FF5500] hover:-translate-y-0.5 hover:shadow-md active:scale-95 dark:border-slate-800 dark:bg-slate-900/90 dark:text-slate-200">
                            <span class="grid size-6 place-items-center rounded-full bg-slate-100 text-slate-700 transition-all duration-300 group-hover:bg-orange-50 group-hover:text-[#FF5500] group-hover:scale-110 dark:bg-slate-800 dark:text-slate-300 dark:group-hover:bg-orange-950/60">
                                <i data-lucide="play" class="size-3 fill-current transition-transform group-hover:scale-110"></i>
                            </span>
                            <span>Jadwal Piket 5R</span>
                        </a>
                    </div>
                </div>

                {{-- Right Column: Interactive Multi-Slide Card with 3D Tilt & Energy Graphic --}}
                <div class="lg:col-span-5 relative perspective-1000"
                     x-data="{
                         slide: 0,
                         total: 3,
                         timer: null,
                         rotX: 0,
                         rotY: 0,
                         isHover: false,
                         init() {
                             this.startTimer();
                         },
                         startTimer() {
                             this.timer = setInterval(() => {
                                 this.slide = (this.slide + 1) % this.total;
                             }, 5000);
                         },
                         stopTimer() {
                             clearInterval(this.timer);
                         },
                         setSlide(idx) {
                             this.slide = idx;
                             this.stopTimer();
                             this.startTimer();
                         },
                         onMouseMove(e) {
                             const rect = $el.getBoundingClientRect();
                             const x = e.clientX - rect.left - (rect.width / 2);
                             const y = e.clientY - rect.top - (rect.height / 2);
                             this.rotX = -(y / rect.height) * 10;
                             this.rotY = (x / rect.width) * 10;
                             this.isHover = true;
                         },
                         onMouseLeave() {
                             this.rotX = 0;
                             this.rotY = 0;
                             this.isHover = false;
                             this.startTimer();
                         }
                     }"
                     @mousemove="onMouseMove($event)"
                     @mouseenter="stopTimer()"
                     @mouseleave="onMouseLeave()">
                    <div class="relative mx-auto max-w-md lg:max-w-none transition-transform duration-200 ease-out"
                         :style="isHover ? `transform: rotateX(${rotX}deg) rotateY(${rotY}deg) scale3d(1.02, 1.02, 1.02)` : 'transform: rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)'">
                        {{-- SMK Wikrama Bogor Official Crest Showcase Card --}}
                        <div class="relative overflow-hidden rounded-[36px] bg-gradient-to-br from-[#0B1E4A] via-[#102963] to-[#081533] p-7 sm:p-10 text-white shadow-2xl border border-blue-900/60 aspect-[4/5] flex flex-col justify-between transition-all duration-500 hover:border-amber-400/60 hover:shadow-blue-900/40">
                            {{-- Subtle Wikrama Navy & Gold Ambiance + Architectural Grid --}}
                            <div class="pointer-events-none absolute inset-0 opacity-15" style="background-image: radial-gradient(rgba(255,255,255,0.45) 1px, transparent 1px); background-size: 24px 24px;"></div>
                            <div class="pointer-events-none absolute -right-20 -top-20 size-72 rounded-full bg-amber-400/20 blur-3xl animate-pulse-glow"></div>
                            <div class="pointer-events-none absolute -left-20 -bottom-20 size-72 rounded-full bg-blue-500/25 blur-3xl animate-pulse-glow" style="animation-delay: 2s;"></div>

                            {{-- Top Header Pill & Interactive Pagination --}}
                            <div class="relative z-10 flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1 text-xs font-bold text-white backdrop-blur-md border border-white/15">
                                    <span class="size-2 rounded-full bg-amber-400 animate-pulse"></span>
                                    <span>Rayon Sukasari 1</span>
                                </span>

                                {{-- Interactive Slide Indicator Pills --}}
                                <div class="flex items-center gap-1.5 font-mono text-xs text-blue-200/70 bg-black/30 px-3 py-1 rounded-full backdrop-blur-md border border-white/10">
                                    <button type="button" @click="setSlide(0)" class="transition-colors hover:text-white" :class="slide === 0 ? 'text-amber-400 font-black' : ''">01</button>
                                    <span>/</span>
                                    <button type="button" @click="setSlide(1)" class="transition-colors hover:text-white" :class="slide === 1 ? 'text-amber-400 font-black' : ''">02</button>
                                    <span>/</span>
                                    <button type="button" @click="setSlide(2)" class="transition-colors hover:text-white" :class="slide === 2 ? 'text-amber-400 font-black' : ''">03</button>
                                </div>
                            </div>

                            {{-- Centerpiece: Official Logo SMK Wikrama Bogor & School Motto --}}
                            <div class="relative z-10 my-auto flex flex-col items-center justify-center py-4 text-center">
                                <div class="relative flex items-center justify-center">
                                    {{-- Soft Golden Halo Behind Crest --}}
                                    <div class="pointer-events-none absolute size-48 sm:size-56 rounded-full bg-gradient-to-tr from-amber-400/25 via-white/10 to-blue-400/25 blur-2xl animate-pulse-glow"></div>
                                    {{-- Concentric Crest Frame --}}
                                    <div class="relative rounded-full p-2.5 sm:p-3 bg-white/10 ring-1 ring-amber-300/40 backdrop-blur-md shadow-2xl transition-transform duration-500 hover:scale-105">
                                        <div class="rounded-full bg-white p-2 sm:p-2.5 shadow-inner">
                                            <img src="{{ asset('images/logo-wikrama.png') }}"
                                                 alt="Logo Resmi SMK Wikrama Bogor"
                                                 class="size-32 sm:size-40 object-contain drop-shadow-sm">
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-5 space-y-1">
                                    <p class="text-[10px] sm:text-[11px] font-extrabold uppercase tracking-[0.22em] text-amber-300">
                                        Yayasan Prawitama · SMK Wikrama Bogor
                                    </p>
                                    <p class="text-[11px] italic text-blue-100/80 font-medium">
                                        “Ilmu yang Amaliah, Amal yang Ilmiah, Akhlaqul Karimah”
                                    </p>
                                </div>
                            </div>

                            {{-- Bottom Dynamic Content Slides (Fade Animation) --}}
                            <div class="relative z-10 min-h-[140px] flex flex-col justify-end">
                                {{-- Slide 0 --}}
                                <div x-show="slide === 0"
                                     x-transition:enter="transition ease-out duration-300"
                                     x-transition:enter-start="opacity-0 translate-y-3"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     x-transition:leave="transition ease-in duration-200 absolute"
                                     x-transition:leave-start="opacity-100 translate-y-0"
                                     x-transition:leave-end="opacity-0 -translate-y-3">
                                    <span class="text-xs uppercase tracking-wider text-slate-400 font-bold">Budaya Kerja &amp; Karakter</span>
                                    <h3 class="font-display text-2xl font-black mt-1 text-white">
                                        Disiplin 5R. Berprestasi Unggul.
                                    </h3>
                                    <p class="text-xs text-slate-300 mt-2 font-medium">
                                        Menghubungkan 7 program keahlian (PPLG, TJKT, DKV, PMN, MPLB, HTL, KLN) dalam satu tekad.
                                    </p>
                                </div>

                                {{-- Slide 1 --}}
                                <div x-show="slide === 1" x-cloak
                                     x-transition:enter="transition ease-out duration-300"
                                     x-transition:enter-start="opacity-0 translate-y-3"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     x-transition:leave="transition ease-in duration-200 absolute"
                                     x-transition:leave-start="opacity-100 translate-y-0"
                                     x-transition:leave-end="opacity-0 -translate-y-3">
                                    <span class="text-xs uppercase tracking-wider text-[#FF5500] font-bold">7 Program Keahlian</span>
                                    <h3 class="font-display text-2xl font-black mt-1 text-white">
                                        Eksplorasi Talenta &amp; Industri.
                                    </h3>
                                    <p class="text-xs text-slate-300 mt-2 font-medium">
                                        PPLG, TJKT, DKV, PMN, MPLB, HTL, KLN siap terjun magang PKL dan sertifikasi keahlian berstandar nasional.
                                    </p>
                                </div>

                                {{-- Slide 2 --}}
                                <div x-show="slide === 2" x-cloak
                                     x-transition:enter="transition ease-out duration-300"
                                     x-transition:enter-start="opacity-0 translate-y-3"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     x-transition:leave="transition ease-in duration-200 absolute"
                                     x-transition:leave-start="opacity-100 translate-y-0"
                                     x-transition:leave-end="opacity-0 -translate-y-3">
                                    <span class="text-xs uppercase tracking-wider text-amber-400 font-bold">Pembinaan Holistik</span>
                                    <h3 class="font-display text-2xl font-black mt-1 text-white">
                                        Keluarga Berkarakter Wikrama.
                                    </h3>
                                    <p class="text-xs text-slate-300 mt-2 font-medium">
                                        Kekompakan 43 Siswa Aktif dipandu keteladanan moral, shalat berjamaah, dan pendampingan akademik intensif.
                                    </p>
                                </div>

                                {{-- Bottom Active Slide Progress Bar --}}
                                <div class="mt-4 flex gap-1.5 h-1 w-full bg-white/10 rounded-full overflow-hidden">
                                    <div class="h-full bg-[#FF5500] transition-all duration-500 rounded-full"
                                         :style="`width: ${((slide + 1) / total) * 100}%`"></div>
                                </div>
                            </div>
                        </div>

                        {{-- Vertical indicator line on right edge with bounce --}}
                        <div class="hidden xl:flex absolute -right-12 top-1/2 -translate-y-1/2 flex-col items-center gap-3 text-[11px] font-mono text-slate-400">
                            <span x-text="'0' + (slide + 1)">01</span>
                            <span class="h-16 w-px bg-slate-300 dark:bg-slate-700"></span>
                            <i data-lucide="arrow-down" class="size-3 text-[#FF5500] animate-bounce"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════
         INFINITE MARQUEE TICKER (CREATIVE STUDIO SIGNATURE)
    ══════════════════════════════════════════════════════════ --}}
    <div class="relative overflow-hidden py-3.5 bg-[#121316] text-white border-y border-white/10 select-none reveal-on-scroll">
        <div class="animate-marquee flex items-center gap-10 font-display text-xs sm:text-sm font-black tracking-widest uppercase">
            <span class="flex items-center gap-3"><span>RAYON SUKASARI 1</span><span class="text-[#FF5500]">✶</span></span>
            <span class="flex items-center gap-3"><span>DISIPLIN BUDAYA KERJA 5R</span><span class="text-[#FF5500]">✦</span></span>
            <span class="flex items-center gap-3"><span>7 PROGRAM KEAHLIAN</span><span class="text-[#FF5500]">✶</span></span>
            <span class="flex items-center gap-3"><span>PPLG · TJKT · DKV · PMN · MPLB · HTL · KLN</span><span class="text-[#FF5500]">✦</span></span>
            <span class="flex items-center gap-3"><span>AKHLAQUL KARIMAH</span><span class="text-[#FF5500]">✶</span></span>
            <span class="flex items-center gap-3"><span>SATU TUJUAN MASA DEPAN</span><span class="text-[#FF5500]">✦</span></span>

            {{-- Seamless repetition for infinite marquee --}}
            <span class="flex items-center gap-3"><span>RAYON SUKASARI 1</span><span class="text-[#FF5500]">✶</span></span>
            <span class="flex items-center gap-3"><span>DISIPLIN BUDAYA KERJA 5R</span><span class="text-[#FF5500]">✦</span></span>
            <span class="flex items-center gap-3"><span>7 PROGRAM KEAHLIAN</span><span class="text-[#FF5500]">✶</span></span>
            <span class="flex items-center gap-3"><span>PPLG · TJKT · DKV · PMN · MPLB · HTL · KLN</span><span class="text-[#FF5500]">✦</span></span>
            <span class="flex items-center gap-3"><span>AKHLAQUL KARIMAH</span><span class="text-[#FF5500]">✶</span></span>
            <span class="flex items-center gap-3"><span>SATU TUJUAN MASA DEPAN</span><span class="text-[#FF5500]">✦</span></span>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         ABOUT SECTION ("We believe in the power of imagination.")
         WITH 3D TILT EFFECT & INTERACTIVE METRICS COUNTER
    ══════════════════════════════════════════════════════════ --}}
    <section class="py-16 lg:py-24 border-t border-slate-200/60 dark:border-slate-800/80">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-12 lg:items-center">
                {{-- Left: Architectural Photographic Card with 3D Mouse Tilt & Sun Orb --}}
                <div class="lg:col-span-5 perspective-1000 reveal-on-scroll"
                     x-data="{
                         rotX: 0,
                         rotY: 0,
                         isHover: false,
                         onMouseMove(e) {
                             const rect = $el.getBoundingClientRect();
                             const x = e.clientX - rect.left - (rect.width / 2);
                             const y = e.clientY - rect.top - (rect.height / 2);
                             this.rotX = -(y / rect.height) * 12;
                             this.rotY = (x / rect.width) * 12;
                             this.isHover = true;
                         },
                         onMouseLeave() {
                             this.rotX = 0;
                             this.rotY = 0;
                             this.isHover = false;
                         }
                     }"
                     @mousemove="onMouseMove($event)"
                     @mouseleave="onMouseLeave()">
                    <div class="relative overflow-hidden rounded-[32px] bg-slate-900 text-white shadow-2xl aspect-[4/3] sm:aspect-square flex flex-col justify-between p-6 sm:p-8 border border-slate-800 transition-transform duration-200 ease-out"
                         :style="isHover ? `transform: rotateX(${rotX}deg) rotateY(${rotY}deg) scale3d(1.02, 1.02, 1.02)` : 'transform: rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)'">
                        {{-- Sun Orb Background Vector with Glowing Pulse --}}
                        <div class="pointer-events-none absolute inset-0 flex items-center justify-center">
                            <div class="size-56 sm:size-72 rounded-full bg-gradient-to-t from-[#FF5500] to-amber-500 opacity-90 shadow-[0_0_95px_rgba(255,85,0,0.6)] animate-pulse-glow"></div>
                        </div>

                        {{-- Floating pill tag --}}
                        <div class="relative z-10 flex items-center justify-between">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-black/60 px-3.5 py-1 text-xs font-bold text-white backdrop-blur-md border border-white/10">
                                <span class="size-1.5 rounded-full bg-[#FF5500]"></span>
                                <span>Tentang Sukasari 1</span>
                            </span>
                            <span class="font-mono text-xs text-white/70">SMK Wikrama</span>
                        </div>

                        {{-- Bottom Ground Label & Interactive Arrow --}}
                        <div class="relative z-10 flex items-end justify-between pt-24">
                            <div>
                                <p class="text-xs uppercase tracking-wider text-white/70 font-bold">Keluarga Pembinaan</p>
                                <h4 class="font-display text-lg font-black text-white mt-0.5">Karakter &amp; Etos Industri</h4>
                            </div>
                            <a href="{{ route('public.struktur') }}"
                               class="grid size-9 place-items-center rounded-full bg-white/20 text-white backdrop-blur-md transition-all duration-300 hover:bg-[#FF5500] hover:scale-110 active:scale-95"
                               title="Lihat Struktur Pengurus">
                                <i data-lucide="arrow-up-right" class="size-4"></i>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Right: Editorial Text & Interactive Animated Metrics Strip --}}
                <div class="lg:col-span-7 reveal-on-scroll">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-center gap-2.5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            <span class="h-0.5 w-6 bg-[#FF5500]"></span>
                            <span>Tentang Rayon Sukasari 1</span>
                        </div>
                        {{-- Geometric Orange Spark Asterisk (✶) with Slow Continuous Spin --}}
                        <span class="text-[#FF5500] text-3xl font-black select-none leading-none animate-spin-slow">✶</span>
                    </div>

                    <h2 class="font-display mt-4 text-3xl sm:text-4xl lg:text-5xl font-black text-slate-950 dark:text-white leading-[1.1]">
                        Keluarga pembinaan karakter yang berakar pada nilai <span class="text-[#FF5500]">akhlaqul karimah.</span>
                    </h2>

                    <p class="mt-6 text-sm sm:text-base leading-relaxed text-slate-600 dark:text-slate-400 font-medium">
                        Kami membimbing kedisiplinan budaya kerja industri 5R, pendampingan konseling akademik, serta memupuk solidaritas 43 Siswa Aktif agar siap unggul di industri teknologi dan perguruan tinggi.
                    </p>

                    {{-- Metrics Strip with Lightweight Viewport Count-Up Animation --}}
                    <div class="mt-10 grid grid-cols-3 gap-6 pt-8 border-t border-slate-200/80 dark:border-slate-800">
                        {{-- Metric 1: Siswa Aktif --}}
                        <div class="group cursor-default p-2 rounded-xl transition hover:bg-orange-50/50 dark:hover:bg-slate-800/40">
                            <span class="font-display text-3xl sm:text-4xl font-black text-slate-950 dark:text-white transition-colors group-hover:text-[#FF5500]"
                                  x-data="countUp({{ (int) $stats['siswa'] }}, '+')" x-text="display">
                                {{ (int) $stats['siswa'] }}+
                            </span>
                            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 mt-1 uppercase tracking-wider">Siswa Aktif</p>
                        </div>

                        {{-- Metric 2: Program Keahlian --}}
                        <div class="border-l border-slate-200/80 dark:border-slate-800 pl-6 group cursor-default p-2 rounded-xl transition hover:bg-orange-50/50 dark:hover:bg-slate-800/40">
                            <span class="font-display text-3xl sm:text-4xl font-black text-slate-950 dark:text-white transition-colors group-hover:text-[#FF5500]"
                                  x-data="countUp(7)" x-text="display">
                                7
                            </span>
                            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 mt-1 uppercase tracking-wider">Program Keahlian</p>
                        </div>

                        {{-- Metric 3: Komitmen 5R --}}
                        <div class="border-l border-slate-200/80 dark:border-slate-800 pl-6 group cursor-default p-2 rounded-xl transition hover:bg-orange-50/50 dark:hover:bg-slate-800/40">
                            <span class="font-display text-3xl sm:text-4xl font-black text-slate-950 dark:text-white transition-colors group-hover:text-[#FF5500]"
                                  x-data="countUp(100, '%')" x-text="display">
                                100%
                            </span>
                            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 mt-1 uppercase tracking-wider">Komitmen 5R</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════
         OUR SERVICES ("From concept to creation — we do it all.")
         WITH MAGNETIC HOVER LIFTS & CHIP HIGHLIGHTS
    ══════════════════════════════════════════════════════════ --}}
    <section class="py-16 lg:py-24 border-t border-slate-200/60 dark:border-slate-800/80">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-12 lg:items-start">
                {{-- Left: Headline & Button --}}
                <div class="lg:col-span-4 lg:sticky lg:top-28 reveal-on-scroll">
                    <div class="flex items-center gap-2.5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-4">
                        <span class="h-0.5 w-6 bg-[#FF5500]"></span>
                        <span>Program &amp; Pembinaan</span>
                    </div>

                    <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-black text-slate-950 dark:text-white leading-[1.05]">
                        Dari kebiasaan hingga prestasi — <br>
                        <span class="text-[#FF5500]">kami bina bersama.</span>
                    </h2>

                    <div class="mt-8">
                        <a href="{{ route('public.kegiatan.index') }}"
                           class="btn-shimmer inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white/90 px-6 py-3.5 text-xs font-bold text-slate-900 shadow-2xs backdrop-blur-xs transition-all duration-300 hover:border-[#FF5500] hover:text-[#FF5500] hover:-translate-y-0.5 hover:shadow-md active:scale-95 dark:border-slate-800 dark:bg-slate-900/90 dark:text-slate-200">
                            <span>Lihat Agenda Kegiatan</span>
                            <i data-lucide="arrow-right" class="size-3.5 transition-transform group-hover:translate-x-1"></i>
                        </a>
                    </div>
                </div>

                {{-- Right: 3 Staggered / Floating Service Cards with Circular Arrow Button --}}
                <div class="lg:col-span-8 grid gap-5 sm:grid-cols-3">
                    {{-- Card 1: Budaya 5R --}}
                    <div class="group hover-glow-card reveal-on-scroll relative flex flex-col justify-between rounded-[28px] border border-slate-200/90 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900 min-h-[350px] overflow-hidden">
                        {{-- Ambient hover glow --}}
                        <div class="pointer-events-none absolute -top-12 -right-12 size-36 rounded-full bg-[#FF5500]/15 blur-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                        <div class="relative z-10">
                            <div class="grid size-12 place-items-center rounded-2xl bg-orange-50 text-[#FF5500] transition-all duration-300 group-hover:bg-[#FF5500] group-hover:text-white group-hover:scale-110 group-hover:rotate-6 dark:bg-orange-950/60 dark:text-orange-400 mb-5">
                                <i data-lucide="spray-can" class="size-5.5"></i>
                            </div>
                            <h3 class="font-display text-lg font-black text-slate-950 dark:text-white group-hover:text-[#FF5500] transition-colors">
                                Budaya 5R &amp; Piket
                            </h3>
                            <p class="mt-2 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                                Ringkas, Rapi, Resik, Rawat, Rajin. Pelaksanaan piket area harian sebelum jam belajar 07:00 WIB terverifikasi.
                            </p>

                            {{-- Micro Tag Chips --}}
                            <div class="mt-4 flex flex-wrap gap-1.5">
                                <span class="rounded-md bg-orange-50 px-2 py-0.5 text-[10px] font-bold text-[#FF5500] dark:bg-orange-950/50">Ringkas</span>
                                <span class="rounded-md bg-orange-50 px-2 py-0.5 text-[10px] font-bold text-[#FF5500] dark:bg-orange-950/50">Rapi</span>
                                <span class="rounded-md bg-orange-50 px-2 py-0.5 text-[10px] font-bold text-[#FF5500] dark:bg-orange-950/50">Resik</span>
                                <span class="rounded-md bg-orange-50 px-2 py-0.5 text-[10px] font-bold text-[#FF5500] dark:bg-orange-950/50">Rawat</span>
                                <span class="rounded-md bg-orange-50 px-2 py-0.5 text-[10px] font-bold text-[#FF5500] dark:bg-orange-950/50">Rajin</span>
                            </div>
                        </div>
                        <div class="relative z-10 mt-6 flex items-center justify-between border-t border-slate-100 dark:border-slate-800 pt-4">
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Regu Harian</span>
                            <a href="{{ route('public.piket') }}" class="circle-arrow-dark group-hover:bg-[#FF5500] group-hover:translate-x-1" title="Buka Jadwal Piket">
                                <i data-lucide="arrow-right" class="size-3.5"></i>
                            </a>
                        </div>
                    </div>

                    {{-- Card 2: Presensi & SOP --}}
                    <div class="group hover-glow-card reveal-on-scroll relative flex flex-col justify-between rounded-[28px] border border-slate-200/90 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900 min-h-[350px] overflow-hidden" style="transition-delay: 100ms;">
                        {{-- Ambient hover glow --}}
                        <div class="pointer-events-none absolute -top-12 -right-12 size-36 rounded-full bg-blue-500/15 blur-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                        <div class="relative z-10">
                            <div class="grid size-12 place-items-center rounded-2xl bg-blue-50 text-blue-600 transition-all duration-300 group-hover:bg-blue-600 group-hover:text-white group-hover:scale-110 group-hover:rotate-6 dark:bg-blue-950/60 dark:text-blue-400 mb-5">
                                <i data-lucide="shield-check" class="size-5.5"></i>
                            </div>
                            <h3 class="font-display text-lg font-black text-slate-950 dark:text-white group-hover:text-blue-600 transition-colors">
                                Disiplin &amp; Poin SOP
                            </h3>
                            <p class="mt-2 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                                Rekap kepatuhan piket 5R harian, sistem 100 poin SOP karakter, konseling bimbingan intensif, dan aspirasi rayon.
                            </p>

                            {{-- Micro Tag Chips --}}
                            <div class="mt-4 flex flex-wrap gap-1.5">
                                <span class="rounded-md bg-blue-50 px-2 py-0.5 text-[10px] font-bold text-blue-600 dark:bg-blue-950/50">100 Poin Penuh</span>
                                <span class="rounded-md bg-blue-50 px-2 py-0.5 text-[10px] font-bold text-blue-600 dark:bg-blue-950/50">Piket 5R</span>
                                <span class="rounded-md bg-blue-50 px-2 py-0.5 text-[10px] font-bold text-blue-600 dark:bg-blue-950/50">Konseling</span>
                            </div>
                        </div>
                        <div class="relative z-10 mt-6 flex items-center justify-between border-t border-slate-100 dark:border-slate-800 pt-4">
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Kedisiplinan</span>
                            <a href="{{ route('public.struktur') }}" class="circle-arrow-dark group-hover:bg-[#FF5500] group-hover:translate-x-1" title="Buka Struktur">
                                <i data-lucide="arrow-right" class="size-3.5"></i>
                            </a>
                        </div>
                    </div>

                    {{-- Card 3: Kompetensi & PKL --}}
                    <div class="group hover-glow-card reveal-on-scroll relative flex flex-col justify-between rounded-[28px] border border-slate-200/90 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900 min-h-[350px] overflow-hidden" style="transition-delay: 200ms;">
                        {{-- Ambient hover glow --}}
                        <div class="pointer-events-none absolute -top-12 -right-12 size-36 rounded-full bg-cyan-500/15 blur-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                        <div class="relative z-10">
                            <div class="grid size-12 place-items-center rounded-2xl bg-cyan-50 text-cyan-600 transition-all duration-300 group-hover:bg-cyan-600 group-hover:text-white group-hover:scale-110 group-hover:rotate-6 dark:bg-cyan-950/60 dark:text-cyan-400 mb-5">
                                <i data-lucide="code" class="size-5.5"></i>
                            </div>
                            <h3 class="font-display text-lg font-black text-slate-950 dark:text-white group-hover:text-cyan-600 transition-colors">
                                Kompetensi &amp; Karir
                            </h3>
                            <p class="mt-2 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                                Asah keahlian di 7 kejuruan (PPLG, TJKT, DKV, PMN, MPLB, HTL, KLN) siap terjun magang PKL dan sertifikasi LSP.
                            </p>

                            {{-- Micro Tag Chips --}}
                            <div class="mt-4 flex flex-wrap gap-1.5">
                                <span class="rounded-md bg-cyan-50 px-2 py-0.5 text-[10px] font-bold text-cyan-600 dark:bg-cyan-950/50">PPLG</span>
                                <span class="rounded-md bg-cyan-50 px-2 py-0.5 text-[10px] font-bold text-cyan-600 dark:bg-cyan-950/50">TJKT</span>
                                <span class="rounded-md bg-cyan-50 px-2 py-0.5 text-[10px] font-bold text-cyan-600 dark:bg-cyan-950/50">DKV</span>
                                <span class="rounded-md bg-cyan-50 px-2 py-0.5 text-[10px] font-bold text-cyan-600 dark:bg-cyan-950/50">+4 Lainnya</span>
                            </div>
                        </div>
                        <div class="relative z-10 mt-6 flex items-center justify-between border-t border-slate-100 dark:border-slate-800 pt-4">
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Talenta Siap Kerja</span>
                            <a href="{{ route('public.talenta.index') }}" class="circle-arrow-dark group-hover:bg-[#FF5500] group-hover:translate-x-1" title="Buka Direktori Talenta">
                                <i data-lucide="arrow-right" class="size-3.5"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════
         SELECTED PROJECTS / PRESTASI & TALENTA ("Pencapaian Nyata Siswa.")
         DINAMIS DARI DATABASE PRESTASI & TALENTA + FILTER + DETAIL MODAL
    ══════════════════════════════════════════════════════════ --}}
    <section class="py-16 lg:py-24 border-t border-slate-200/60 dark:border-slate-800/80"
             x-data="{
                 filter: 'all',
                 activeProjectModal: null,
                 matches(tab) {
                     return this.filter === 'all' || this.filter === tab;
                 }
             }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6 mb-10 reveal-on-scroll">
                <div>
                    <div class="flex items-center gap-2.5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">
                        <span class="h-0.5 w-6 bg-[#FF5500]"></span>
                        <span>Capaian, Prestasi &amp; Talenta</span>
                    </div>
                    <h2 class="font-display text-3xl sm:text-4xl font-black text-slate-950 dark:text-white">
                        Pencapaian Nyata Siswa.
                    </h2>
                    <p class="mt-2 text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                        {{ $stats['prestasi'] ?? 0 }} Prestasi Terverifikasi · {{ $stats['talenta'] ?? 0 }} Talenta Kreatif · {{ $stats['sertifikat'] ?? 0 }} Lisensi BNSP/Industri
                    </p>
                </div>

                {{-- Interactive Filter Buttons --}}
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="filter = 'all'"
                            :class="filter === 'all' ? 'bg-[#FF5500] text-white border-[#FF5500] shadow-md shadow-orange-500/20' : 'border-slate-300 bg-white text-slate-700 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300'"
                            class="rounded-full border px-4 py-1.5 text-xs font-bold transition-all hover:border-[#FF5500] active:scale-95">
                        Semua
                    </button>
                    <button type="button" @click="filter = 'prestasi'"
                            :class="filter === 'prestasi' ? 'bg-[#FF5500] text-white border-[#FF5500] shadow-md shadow-orange-500/20' : 'border-slate-300 bg-white text-slate-700 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300'"
                            class="rounded-full border px-4 py-1.5 text-xs font-bold transition-all hover:border-[#FF5500] active:scale-95">
                        Prestasi
                    </button>
                    <button type="button" @click="filter = 'talenta'"
                            :class="filter === 'talenta' ? 'bg-[#FF5500] text-white border-[#FF5500] shadow-md shadow-orange-500/20' : 'border-slate-300 bg-white text-slate-700 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300'"
                            class="rounded-full border px-4 py-1.5 text-xs font-bold transition-all hover:border-[#FF5500] active:scale-95">
                        Talenta Unggulan
                    </button>
                    <a href="{{ route('public.prestasi') }}"
                       class="inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-white px-3.5 py-1.5 text-xs font-bold text-slate-700 transition hover:border-[#FF5500] hover:text-[#FF5500] dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300"
                       title="Lihat Semua Prestasi">
                        <span>Semua Prestasi</span>
                        <i data-lucide="arrow-right" class="size-3.5"></i>
                    </a>
                </div>
            </div>

            @if (($prestasis ?? collect())->isNotEmpty() || ($talentas ?? collect())->isNotEmpty())
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    {{-- Dynamic Prestasi Cards --}}
                    @foreach (($prestasis ?? collect())->take(3) as $pIdx => $pItem)
                        @php
                            $pJurusan = $pItem->user?->rombel?->jurusan?->kode ?? 'Rayon';
                            $pModal = [
                                'title' => $pItem->judul,
                                'cat' => ($pItem->peringkat ?: 'Prestasi') . ' · ' . $pItem->tingkat_label,
                                'desc' => "Diraih oleh {$pItem->user?->name} ({$pItem->user?->rombel?->nama}) pada ajang {$pItem->penyelenggara} (" . ($pItem->tanggal?->translatedFormat('d M Y') ?? '') . ').',
                                'route' => $pItem->user?->talenta?->is_verified ? route('public.talenta.show', $pItem->user->username) : route('public.prestasi'),
                                'cta' => $pItem->user?->talenta?->is_verified ? 'Lihat Portofolio Siswa' : 'Buka Galeri Prestasi',
                            ];
                        @endphp
                        <div x-show="matches('prestasi')"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             @click="activeProjectModal = {{ Js::from($pModal) }}"
                             class="group hover-glow-card reveal-on-scroll relative overflow-hidden rounded-[28px] bg-slate-950 text-white p-7 shadow-xl border border-slate-800 min-h-[260px] flex flex-col justify-between cursor-pointer"
                             style="transition-delay: {{ $pIdx * 80 }}ms;">
                            <div class="pointer-events-none absolute -right-10 -top-10 size-44 rounded-full bg-[#FF5500]/25 blur-3xl group-hover:scale-125 transition-transform duration-500"></div>

                            <div class="relative z-10 flex items-center justify-between gap-2">
                                <span class="rounded-full bg-white/10 px-3.5 py-1 text-[10px] font-bold uppercase tracking-wider text-white backdrop-blur-md border border-white/10">
                                    {{ $pItem->peringkat ?: 'Juara' }} · {{ $pItem->tingkat_label }}
                                </span>
                                <span class="text-xs font-mono font-bold text-[#FF5500]">{{ $pJurusan }}</span>
                            </div>

                            <div class="relative z-10 mt-6">
                                <div class="flex items-start justify-between gap-2">
                                    <h4 class="font-display text-base font-black text-white group-hover:text-[#FF5500] transition-colors leading-snug">
                                        {{ $pItem->judul }}
                                    </h4>
                                    <span class="grid size-7 shrink-0 place-items-center rounded-full bg-white/10 text-white opacity-0 group-hover:opacity-100 transition-all duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5">
                                        <i data-lucide="arrow-up-right" class="size-3.5"></i>
                                    </span>
                                </div>
                                <p class="text-xs text-slate-400 mt-2 leading-relaxed">
                                    {{ $pItem->user?->name ?? 'Siswa Sukasari 1' }} · {{ $pItem->penyelenggara }}
                                </p>
                            </div>
                        </div>
                    @endforeach

                    {{-- Dynamic Featured Talenta Cards --}}
                    @foreach (($talentas ?? collect())->take(3) as $tIdx => $tItem)
                        @php
                            $tJurusan = $tItem->user?->rombel?->jurusan?->kode ?? 'Talenta';
                            $tModal = [
                                'title' => $tItem->user?->name . ' — ' . ($tItem->headline ?: 'Talenta Sukasari 1'),
                                'cat' => ($tItem->user?->rombel?->nama ?? 'Sukasari 1') . ' · ' . $tItem->karyas_count . ' Karya',
                                'desc' => \Illuminate\Support\Str::limit($tItem->bio ?: 'Talenta aktif Rayon Sukasari 1 yang siap berkolaborasi dalam PKL dan proyek industri.', 220),
                                'route' => route('public.talenta.show', $tItem->user->username),
                                'cta' => 'Buka Portofolio Lengkap',
                            ];
                        @endphp
                        <div x-show="matches('talenta')"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             @click="activeProjectModal = {{ Js::from($tModal) }}"
                             class="group hover-glow-card reveal-on-scroll relative overflow-hidden rounded-[28px] bg-white dark:bg-slate-900 p-7 shadow-sm border border-slate-200/90 dark:border-slate-800 min-h-[260px] flex flex-col justify-between cursor-pointer"
                             style="transition-delay: {{ $tIdx * 80 }}ms;">
                            <div class="pointer-events-none absolute -right-10 -bottom-10 size-40 rounded-full bg-indigo-500/15 blur-2xl group-hover:scale-125 transition-transform duration-500"></div>

                            <div class="relative z-10 flex items-center justify-between gap-2">
                                <span class="rounded-full bg-indigo-50 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#4C5DF1] dark:bg-indigo-950/60 dark:text-indigo-300">
                                    ★ Talenta · {{ $tItem->karyas_count }} Proyek
                                </span>
                                <span class="text-xs font-mono font-bold text-[#FF5500]">{{ $tJurusan }}</span>
                            </div>

                            <div class="relative z-10 mt-5">
                                <h4 class="font-display text-base font-black text-slate-950 dark:text-white group-hover:text-[#FF5500] transition-colors">
                                    {{ $tItem->user?->name }}
                                </h4>
                                <p class="text-xs font-semibold text-[#4C5DF1] dark:text-indigo-400 mt-0.5 line-clamp-1">
                                    {{ $tItem->headline ?: 'Talenta Sukasari 1' }}
                                </p>
                                <div class="mt-3 flex flex-wrap gap-1">
                                    @foreach (array_slice($tItem->keahlian ?? [], 0, 3) as $skill)
                                        <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ $skill }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                {{-- Fallback Cards apabila database prestasi & talenta belum terisi --}}
                <div class="grid gap-6 sm:grid-cols-3">
                    <div @click="activeProjectModal = { title: 'Juara 1 Web Technologies LKS', cat: 'PPLG · LKS Kejuruan', desc: 'Pencapaian siswa keahlian PPLG dalam perancangan fullstack application modern berstandar industri.', route: '{{ route('public.prestasi') }}', cta: 'Buka Galeri Prestasi' }"
                         class="group hover-glow-card relative overflow-hidden rounded-[28px] bg-slate-950 text-white p-7 shadow-xl border border-slate-800 min-h-[240px] flex flex-col justify-between cursor-pointer">
                        <div class="relative z-10 flex items-center justify-between">
                            <span class="rounded-full bg-white/10 px-3.5 py-1 text-[10px] font-bold uppercase text-white">LKS Kejuruan</span>
                            <span class="text-xs font-mono font-bold text-[#FF5500]">PPLG</span>
                        </div>
                        <div class="relative z-10">
                            <h4 class="font-display text-base font-black text-white">Juara 1 Web Technologies LKS</h4>
                            <p class="text-xs text-slate-400 mt-1">Pengembangan aplikasi modern &amp; arsitektur cloud tingkat kota/provinsi.</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- Project Detail Interactive Modal --}}
        <div x-show="activeProjectModal" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div @click.away="activeProjectModal = null"
                 class="relative w-full max-w-md rounded-3xl bg-slate-950 p-6 sm:p-8 text-white shadow-2xl border border-slate-800">
                <div class="pointer-events-none absolute -top-12 -right-12 size-44 rounded-full bg-[#FF5500]/30 blur-3xl"></div>

                <div class="relative z-10 flex items-start justify-between">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#FF5500]" x-text="activeProjectModal?.cat"></span>
                        <h3 class="font-display text-xl font-black mt-1 text-white" x-text="activeProjectModal?.title"></h3>
                    </div>
                    <button type="button" @click="activeProjectModal = null"
                            class="grid size-8 shrink-0 place-items-center rounded-full bg-white/10 text-slate-400 hover:text-white transition">
                        <i data-lucide="x" class="size-4"></i>
                    </button>
                </div>

                <p class="relative z-10 mt-4 text-xs sm:text-sm text-slate-300 leading-relaxed font-medium" x-text="activeProjectModal?.desc"></p>

                <div class="relative z-10 mt-6 pt-4 border-t border-slate-800/80 flex items-center justify-between">
                    <span class="text-xs text-slate-400">Rayon Sukasari 1</span>
                    <a :href="activeProjectModal?.route"
                       class="btn-shimmer inline-flex items-center gap-2 rounded-full bg-[#FF5500] px-5 py-2 text-xs font-bold text-white shadow-md hover:bg-[#E04B00] transition active:scale-95">
                        <span x-text="activeProjectModal?.cta || 'Buka Galeri Prestasi'">Buka Galeri Prestasi</span>
                        <i data-lucide="arrow-right" class="size-3"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════
         ALUMNI SPOTLIGHT & TESTIMONI ("Jejak Alumni Sukasari 1")
    ══════════════════════════════════════════════════════════ --}}
    @if (($alumnis ?? collect())->isNotEmpty())
        <section class="py-16 lg:py-20 border-t border-slate-200/60 dark:border-slate-800/80 reveal-on-scroll">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-10">
                    <div>
                        <div class="flex items-center gap-2.5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">
                            <span class="h-0.5 w-6 bg-[#FF5500]"></span>
                            <span>Jejak Lulusan · {{ $stats['alumni'] ?? $alumnis->count() }} Alumni Terdata</span>
                        </div>
                        <h2 class="font-display text-3xl sm:text-4xl font-black text-slate-950 dark:text-white">
                            Alumni Berkarya &amp; Berbagi.
                        </h2>
                    </div>

                    <a href="{{ route('alumni.index') }}"
                       class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-5 py-2.5 text-xs font-bold text-slate-800 shadow-2xs transition hover:border-[#FF5500] hover:text-[#FF5500] dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                        <span>Jelajahi Direktori Alumni</span>
                        <i data-lucide="arrow-right" class="size-3.5"></i>
                    </a>
                </div>

                <div class="grid gap-6 md:grid-cols-3" data-stagger>
                    @foreach ($alumnis as $al)
                        @php $stEnum = $al->status_enum; @endphp
                        <div class="hover-glow-card flex flex-col justify-between rounded-[26px] border border-slate-200/90 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                            <div>
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="grid size-11 shrink-0 place-items-center rounded-2xl bg-slate-950 font-display text-sm font-black text-white dark:bg-white dark:text-slate-950">
                                            {{ $al->initials }}
                                        </div>
                                        <div class="min-w-0">
                                            <h3 class="font-display truncate text-sm font-black text-slate-950 dark:text-white">{{ $al->nama }}</h3>
                                            <p class="text-[11px] text-slate-500">Lulus {{ $al->angkatan_lulus }} · {{ $al->jurusan?->kode ?? 'Wikrama' }}</p>
                                        </div>
                                    </div>
                                    @if ($al->is_mentor)
                                        <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">Mentor</span>
                                    @endif
                                </div>

                                <div class="mt-4 rounded-xl bg-[#FAF8F5] p-3 text-xs dark:bg-slate-800/60">
                                    <span class="inline-block rounded-md px-2 py-0.5 text-[10px] font-bold {{ $stEnum?->badgeClass() ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ $stEnum?->shortLabel() ?? 'Alumni' }}
                                    </span>
                                    <p class="mt-1.5 font-bold text-slate-900 dark:text-white">{{ $al->instansi ?? 'Profesional Mandiri' }}</p>
                                    @if ($al->posisi || $al->kota)
                                        <p class="text-[11px] text-slate-500">{{ collect([$al->posisi, $al->kota])->filter()->implode(' · ') }}</p>
                                    @endif
                                </div>

                                @if ($al->testimoni)
                                    <p class="mt-4 text-xs italic leading-relaxed text-slate-600 dark:text-slate-300 line-clamp-3">
                                        &ldquo;{{ $al->testimoni }}&rdquo;
                                    </p>
                                @endif
                            </div>

                            <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3.5 text-[11px] dark:border-slate-800">
                                <span class="text-slate-400">{{ $al->is_mentor && $al->topik_mentoring ? $al->topik_mentoring : 'Keluarga Besar S1' }}</span>
                                <a href="{{ route('alumni.index') }}" class="font-bold text-[#FF5500] hover:underline">Profil &rarr;</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ══════════════════════════════════════════════════════════
         GALERI DOKUMENTASI & AGENDA TERBARU
    ══════════════════════════════════════════════════════════ --}}
    @if (($galeris ?? collect())->isNotEmpty())
        <section class="py-14 border-t border-slate-200/60 dark:border-slate-800/80 reveal-on-scroll">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
                    <div>
                        <div class="flex items-center gap-2.5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">
                            <span class="h-0.5 w-6 bg-[#FF5500]"></span>
                            <span>Dokumentasi Visual</span>
                        </div>
                        <h2 class="font-display text-2xl sm:text-3xl font-black text-slate-950 dark:text-white">
                            Momen &amp; Kegiatan Terbaru.
                        </h2>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('public.kegiatan.index') }}" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-slate-700 hover:border-[#FF5500] hover:text-[#FF5500] dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                            Agenda Kegiatan
                        </a>
                        <a href="{{ route('public.galeri') }}" class="rounded-full bg-slate-950 px-4 py-2 text-xs font-bold text-white hover:bg-[#FF5500] dark:bg-white dark:text-slate-950">
                            Semua Galeri
                        </a>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4" data-stagger>
                    @foreach ($galeris as $foto)
                        <a href="{{ route('public.galeri') }}"
                           class="group overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-2xs transition hover:-translate-y-1 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900">
                            <div class="aspect-[4/3] overflow-hidden bg-slate-100 dark:bg-slate-800">
                                <img src="{{ $foto->url }}" alt="{{ $foto->judul }}" loading="lazy"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            </div>
                            <div class="p-4">
                                <p class="truncate font-display text-xs font-extrabold text-slate-900 group-hover:text-[#FF5500] transition dark:text-white">{{ $foto->judul }}</p>
                                <p class="mt-1 truncate text-[11px] text-slate-400">{{ $foto->kegiatan?->judul ?? 'Dokumentasi Rayon' }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ══════════════════════════════════════════════════════════
         OUR PROCESS / 3 PILAR ("A Simple Process. A Big Impact.")
         WITH DUAL ORBITAL RINGS & INTERACTIVE STEP ACCORDION
    ══════════════════════════════════════════════════════════ --}}
    <section class="py-16 lg:py-24 border-t border-slate-200/60 dark:border-slate-800/80"
             x-data="{ activeStep: 1 }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-12 lg:items-center">
                {{-- Left: Official SMK Wikrama Bogor Crest & Active Pilar Visual --}}
                <div class="lg:col-span-5 text-center reveal-on-scroll">
                    <div class="relative mx-auto max-w-xs sm:max-w-sm rounded-[32px] bg-gradient-to-br from-[#0B1E4A] via-[#102963] to-[#081533] p-8 sm:p-10 text-white shadow-2xl border border-blue-900/60 overflow-hidden">
                        <div class="pointer-events-none absolute inset-0 opacity-15" style="background-image: radial-gradient(rgba(255,255,255,0.45) 1px, transparent 1px); background-size: 20px 20px;"></div>
                        <div class="pointer-events-none absolute -right-14 -top-14 size-44 rounded-full bg-amber-400/20 blur-3xl animate-pulse-glow"></div>
                        <div class="pointer-events-none absolute -left-14 -bottom-14 size-44 rounded-full bg-blue-400/20 blur-3xl"></div>

                        <div class="relative z-10 flex flex-col items-center">
                            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-amber-300 border border-white/15">
                                <span>Pilar</span>
                                <span class="font-mono font-black text-white" x-text="'0' + activeStep">01</span>
                                <span>/ 03</span>
                            </span>

                            <div class="mt-6 rounded-full p-2.5 bg-white/10 ring-1 ring-amber-300/40 backdrop-blur-md shadow-xl transition-transform duration-500 hover:scale-105">
                                <div class="rounded-full bg-white p-2.5 shadow-inner">
                                    <img src="{{ asset('images/logo-wikrama.png') }}"
                                         alt="Logo SMK Wikrama Bogor"
                                         class="size-28 sm:size-36 object-contain">
                                </div>
                            </div>

                            <p class="mt-5 font-display text-sm font-black tracking-tight text-white">SMK WIKRAMA BOGOR</p>
                            <p class="mt-1 text-[11px] font-medium text-blue-100/80"
                               x-text="activeStep === 1 ? 'Akhlaqul Karimah & Keteladanan' : (activeStep === 2 ? 'Disiplin Budaya Kerja 5R' : 'Kompetensi & Portofolio Industri')">
                                Akhlaqul Karimah &amp; Keteladanan
                            </p>

                            <div class="mt-5 flex items-center gap-2">
                                <button type="button" @click="activeStep = 1" :class="activeStep === 1 ? 'w-7 bg-amber-400' : 'w-2 bg-white/30'" class="h-1.5 rounded-full transition-all duration-300" aria-label="Pilar 1"></button>
                                <button type="button" @click="activeStep = 2" :class="activeStep === 2 ? 'w-7 bg-amber-400' : 'w-2 bg-white/30'" class="h-1.5 rounded-full transition-all duration-300" aria-label="Pilar 2"></button>
                                <button type="button" @click="activeStep = 3" :class="activeStep === 3 ? 'w-7 bg-amber-400' : 'w-2 bg-white/30'" class="h-1.5 rounded-full transition-all duration-300" aria-label="Pilar 3"></button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right: Interactive 3 Numbered Steps with Accordion --}}
                <div class="lg:col-span-7 reveal-on-scroll">
                    <div class="flex items-center gap-2.5 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-4">
                        <span class="h-0.5 w-6 bg-[#FF5500]"></span>
                        <span>3 Pilar Pembinaan Sukasari 1</span>
                    </div>

                    <h2 class="font-display text-3xl sm:text-4xl lg:text-5xl font-black text-slate-950 dark:text-white leading-[1.05]">
                        Langkah Terarah. <br>
                        <span class="text-[#FF5500]">Dampak Nyata.</span>
                    </h2>

                    <div class="mt-8 space-y-4">
                        {{-- Step 01 --}}
                        <div @click="activeStep = 1"
                             :class="activeStep === 1 ? 'border-[#FF5500] bg-orange-50/50 dark:bg-orange-950/20 shadow-md shadow-orange-500/10' : 'border-slate-200/80 dark:border-slate-800 bg-white/60 dark:bg-slate-900/60'"
                             class="flex items-start gap-4 p-5 rounded-2xl border transition-all duration-300 cursor-pointer hover:border-[#FF5500]">
                            <span :class="activeStep === 1 ? 'bg-[#FF5500] text-white border-[#FF5500]' : 'text-slate-500 border-slate-300 dark:border-slate-800'"
                                  class="font-mono text-xs font-black rounded-lg border px-2.5 py-1 shrink-0 transition-colors">01</span>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-display text-base font-black text-slate-950 dark:text-white">Shalat Berjamaah &amp; Doa</h3>
                                    <i data-lucide="chevron-right" class="size-4 text-[#FF5500] transition-transform duration-300" :class="activeStep === 1 ? 'rotate-90' : ''"></i>
                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">
                                    Penanaman akidah akhlaqul karimah, ketenangan batin, dan kepedulian sosial harian sebelum dan sesudah kegiatan belajar.
                                </p>
                            </div>
                        </div>

                        {{-- Step 02 --}}
                        <div @click="activeStep = 2"
                             :class="activeStep === 2 ? 'border-[#FF5500] bg-orange-50/50 dark:bg-orange-950/20 shadow-md shadow-orange-500/10' : 'border-slate-200/80 dark:border-slate-800 bg-white/60 dark:bg-slate-900/60'"
                             class="flex items-start gap-4 p-5 rounded-2xl border transition-all duration-300 cursor-pointer hover:border-[#FF5500]">
                            <span :class="activeStep === 2 ? 'bg-[#FF5500] text-white border-[#FF5500]' : 'text-slate-500 border-slate-300 dark:border-slate-800'"
                                  class="font-mono text-xs font-black rounded-lg border px-2.5 py-1 shrink-0 transition-colors">02</span>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-display text-base font-black text-slate-950 dark:text-white">Pelaksanaan Budaya Kerja 5R</h3>
                                    <i data-lucide="chevron-right" class="size-4 text-[#FF5500] transition-transform duration-300" :class="activeStep === 2 ? 'rotate-90' : ''"></i>
                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">
                                    Tanggung jawab piket harian sebelum jam 07:00 WIB demi keteraturan lingkungan belajar serta pembentukan etos kerja industri.
                                </p>
                            </div>
                        </div>

                        {{-- Step 03 --}}
                        <div @click="activeStep = 3"
                             :class="activeStep === 3 ? 'border-[#FF5500] bg-orange-50/50 dark:bg-orange-950/20 shadow-md shadow-orange-500/10' : 'border-slate-200/80 dark:border-slate-800 bg-white/60 dark:bg-slate-900/60'"
                             class="flex items-start gap-4 p-5 rounded-2xl border transition-all duration-300 cursor-pointer hover:border-[#FF5500]">
                            <span :class="activeStep === 3 ? 'bg-[#FF5500] text-white border-[#FF5500]' : 'text-slate-500 border-slate-300 dark:border-slate-800'"
                                  class="font-mono text-xs font-black rounded-lg border px-2.5 py-1 shrink-0 transition-colors">03</span>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-display text-base font-black text-slate-950 dark:text-white">Kompetensi &amp; Portofolio Industri</h3>
                                    <i data-lucide="chevron-right" class="size-4 text-[#FF5500] transition-transform duration-300" :class="activeStep === 3 ? 'rotate-90' : ''"></i>
                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">
                                    Kesiapan magang PKL di 7 kejuruan keahlian (PPLG, TJKT, DKV, PMN, MPLB, HTL, KLN) dengan karya nyata dan sertifikasi keahlian.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════════════════════════════════════════════
         WARTA & PENGUMUMAN PENTING (BILA ADA)
    ══════════════════════════════════════════════════════════ --}}
    @if ($pengumumans->isNotEmpty())
        <section class="py-12 border-t border-slate-200/60 dark:border-slate-800/80 reveal-on-scroll" x-data="{ openModal: null }">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <span class="size-2 rounded-full bg-[#FF5500]"></span>
                        <h2 class="font-display text-xs font-black uppercase tracking-wider text-slate-900 dark:text-white">Warta &amp; Pengumuman Rayon</h2>
                    </div>
                    <a href="{{ route('login') }}" class="text-xs font-bold text-[#FF5500] hover:underline">Masuk Portal Internal &rarr;</a>
                </div>

                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3" data-stagger>
                    @foreach ($pengumumans as $item)
                        <button type="button"
                                @click="openModal = {{ Js::from(['title' => $item->title, 'content' => $item->content, 'author' => $item->author?->name ?? 'Pembimbing', 'date' => ($item->published_at ?? $item->created_at)?->translatedFormat('d M Y')]) }}"
                                class="hover-glow-card text-left rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-slate-900">
                            <span class="inline-block rounded-full bg-orange-50 px-2.5 py-0.5 text-[10px] font-bold text-[#FF5500] dark:bg-orange-950 dark:text-orange-300">
                                {{ ucfirst($item->priority?->value ?? 'Info') }}
                            </span>
                            <h3 class="font-display mt-2 text-sm font-black text-slate-950 truncate dark:text-white">{{ $item->title }}</h3>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 line-clamp-2">{{ $item->content }}</p>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Modal Pengumuman --}}
            <div x-show="openModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 backdrop-blur-xs"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100">
                <div @click.away="openModal = null" class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-2xl dark:bg-slate-900 border border-slate-200 dark:border-slate-800">
                    <div class="flex items-start justify-between">
                        <h3 class="font-display text-lg font-black text-slate-950 dark:text-white" x-text="openModal?.title"></h3>
                        <button type="button" @click="openModal = null" class="text-slate-400 hover:text-slate-900 dark:hover:text-white"><i data-lucide="x" class="size-4"></i></button>
                    </div>
                    <p class="mt-4 text-xs sm:text-sm text-slate-600 dark:text-slate-300 whitespace-pre-line leading-relaxed" x-text="openModal?.content"></p>
                </div>
            </div>
        </section>
    @endif

    {{-- ══════════════════════════════════════════════════════════
         DARK OBSIDIAN CTA CAPSULE ("Let's Create Something Extraordinary Together.")
    ══════════════════════════════════════════════════════════ --}}
    <section class="py-16 lg:py-20 reveal-scale">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-[32px] bg-[#121316] p-8 sm:p-12 text-white shadow-2xl border border-white/10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 transition-all duration-300 hover:border-[#FF5500]/50 hover:shadow-orange-500/15">
                {{-- Ambient orange glow inside capsule --}}
                <div class="pointer-events-none absolute -left-10 -bottom-10 size-60 rounded-full bg-[#FF5500]/25 blur-3xl animate-pulse-glow"></div>
                <div class="pointer-events-none absolute -right-10 -top-10 size-60 rounded-full bg-amber-500/20 blur-3xl animate-pulse-glow" style="animation-delay: 2s;"></div>

                {{-- Left Text --}}
                <div class="relative z-10 max-w-lg">
                    <h2 class="font-display text-2xl sm:text-3xl font-black text-white leading-tight">
                        Maju Bersama <span class="text-[#FF5500]">Rayon Sukasari 1.</span>
                    </h2>
                    <p class="mt-2 text-xs sm:text-sm text-slate-300 font-medium leading-relaxed">
                        Bermitra magang industri PKL, rekrutmen alumni, atau bimbingan karakter bersama Didik Suryabuana, S.Kh, M.Kom.
                    </p>
                </div>

                {{-- Center Glowing Star Spark (✦) with slow spin --}}
                <div class="hidden lg:block relative z-10 text-[#FF5500] text-3xl font-black select-none animate-spin-slow">
                    ✦
                </div>

                {{-- Right Orange Pill Button with Shimmer Sweep --}}
                <div class="relative z-10 shrink-0">
                    <a href="{{ $bkkUrl }}" target="_blank" rel="noopener noreferrer"
                       class="btn-shimmer inline-flex items-center gap-2 rounded-full bg-[#FF5500] px-7 py-3.5 text-xs sm:text-sm font-bold text-white shadow-lg shadow-orange-500/30 transition-all duration-300 hover:bg-[#E04B00] hover:scale-105 active:scale-95 hover:shadow-orange-500/40">
                        <span>Hubungi BKK Sekarang</span>
                        <i data-lucide="arrow-right" class="size-4"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>

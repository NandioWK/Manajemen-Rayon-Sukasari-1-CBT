@pushOnce('head')
    @vite('resources/js/charts.js')
@endPushOnce

<x-layouts.app title="Dashboard Admin" :breadcrumbs="['Dashboard']">
    {{-- LAYOUT HIREISM: 2 KOLOM (KOLOM UTAMA TENGAH & PANEL WIDGET KANAN) --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

        {{-- KOLOM TENGAH / UTAMA (8-9 KOLOM) --}}
        <div class="space-y-6 lg:col-span-8 xl:col-span-9">

            {{-- 1. HERO GREETING BANNER HIREISM STYLE --}}
            <div class="relative overflow-hidden rounded-[28px] hire-banner-gradient p-6 sm:p-8 text-white shadow-xl shadow-indigo-500/15">
                {{-- Decorative light orbs --}}
                <div class="pointer-events-none absolute -right-10 -top-10 size-72 rounded-full bg-white/10"></div>
                <div class="pointer-events-none absolute right-48 -bottom-16 size-56 rounded-full bg-indigo-300/15"></div>

                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="max-w-xl">
                        <div class="inline-flex items-center gap-2 rounded-full bg-white/20 px-3.5 py-1 text-[11px] font-bold tracking-wide backdrop-blur-xs mb-3 text-white border border-white/20">
                            <span class="size-2 rounded-full bg-emerald-300 animate-pulse"></span>
                            Dashboard Rayon Sukasari 1 · SMK Wikrama Bogor
                        </div>
                        <h1 class="font-display text-2xl sm:text-3xl font-black tracking-tight leading-snug">
                            Selamat {{ now()->hour < 12 ? 'Pagi' : (now()->hour < 15 ? 'Siang' : (now()->hour < 18 ? 'Sore' : 'Malam')) }}, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}! 👋
                        </h1>
                        <p class="mt-2 text-xs sm:text-sm text-indigo-100 font-medium leading-relaxed">
                            Ada {{ $stats['siswa_aktif'] ?? 43 }} siswa aktif terdaftar di Rayon Sukasari 1. Pantau rekap piket 5R, arus kas, prestasi siswa, dan kedisiplinan karakter hari ini.
                        </p>
                        <div class="mt-5 flex flex-wrap items-center gap-3">
                            <a href="{{ route('admin.laporan.index') }}" class="btn-shimmer inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-black text-[#4C5DF1] shadow-lg shadow-indigo-950/10 transition-all hover:bg-indigo-50 hover:scale-105 active:scale-95">
                                <i data-lucide="file-text" class="size-4"></i> Pusat Laporan
                            </a>
                            <a href="{{ route('admin.siswa.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/15 px-4 py-2.5 text-xs font-bold text-white backdrop-blur-xs transition hover:bg-white/25 active:scale-95">
                                <i data-lucide="user-plus" class="size-4"></i> Tambah Siswa
                            </a>
                        </div>
                    </div>

                    {{-- Modern Character Vector Illustration Matching Hireism Reference Exactly --}}
                    <div class="hidden md:flex shrink-0 items-center justify-center relative pr-4">
                        <div class="animate-float-gentle relative size-44 lg:size-48 flex items-center justify-center">
                            {{-- Large Blooming Petals Layered Backdrop --}}
                            <svg class="absolute inset-0 w-full h-full" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M100 140C140 120 175 75 160 30C145 -15 100 20 90 65C80 100 90 130 100 140Z" fill="#A5B4FC" fill-opacity="0.32"/>
                                <path d="M115 150C155 145 175 105 170 65C165 25 125 50 110 90C100 120 105 145 115 150Z" fill="#818CF8" fill-opacity="0.45"/>
                                <path d="M98 155C140 170 165 135 155 105C148 75 115 90 98 120C88 135 92 150 98 155Z" fill="#6366F1" fill-opacity="0.4"/>
                                <circle cx="100" cy="100" r="85" fill="white" fill-opacity="0.05"/>
                            </svg>

                            {{-- Female Character Standing: Left Hand Pointing Upward, Right Hand Holding White Laptop --}}
                            <svg class="relative z-10 w-36 h-44 drop-shadow-2xl" viewBox="0 0 140 160" fill="none" xmlns="http://www.w3.org/2000/svg">
                                {{-- Hair Bun & Head --}}
                                <circle cx="78" cy="22" r="13" fill="#1E293B"/>
                                <circle cx="78" cy="11" r="8" fill="#0F172A"/>
                                <path d="M70 38V48H84V38H70Z" fill="#F8CBA6"/>
                                <circle cx="77" cy="33" r="12" fill="#FBD5BD"/>
                                {{-- Hair Bangs --}}
                                <path d="M66 26C66 19 72 17 79 17C86 17 92 19 92 26C92 30 87 31 84 28C81 25 76 25 74 28C71 31 66 30 66 26Z" fill="#1E293B"/>
                                {{-- Smiling Face Details --}}
                                <circle cx="73" cy="32" r="1.5" fill="#1E293B"/>
                                <circle cx="81" cy="32" r="1.5" fill="#1E293B"/>
                                <path d="M74 37C76 39 78 39 80 37" stroke="#1E293B" stroke-width="1.2" stroke-linecap="round"/>

                                {{-- Turtleneck Body --}}
                                <path d="M56 52C56 46 64 42 77 42C90 42 98 46 98 52L106 98C106 106 100 112 92 112H62C54 112 48 106 48 98L56 52Z" fill="#FFFFFF"/>
                                <path d="M69 43H85V51H69V43Z" fill="#E2E8F0"/>

                                {{-- Left Arm Pointing Upward to Greeting Text --}}
                                <path d="M56 56L42 72L46 82L58 68L56 56Z" fill="#FFFFFF"/>
                                <path d="M42 72L38 54L44 52L48 68L42 72Z" fill="#FFFFFF"/>
                                <circle cx="40" cy="50" r="5" fill="#FBD5BD"/>
                                <path d="M40 48L38 38H41L42 48H40Z" fill="#FBD5BD"/>

                                {{-- Right Arm Holding White Laptop Under Waist --}}
                                <path d="M98 56L108 78L100 88L90 70L98 56Z" fill="#FFFFFF"/>
                                <path d="M100 88L84 92L82 86L96 82L100 88Z" fill="#FFFFFF"/>
                                {{-- White Slim Laptop --}}
                                <rect x="72" y="80" width="36" height="24" rx="3" transform="rotate(-6 72 80)" fill="#F8FAFC" stroke="#CBD5E1" stroke-width="1.5"/>
                                <rect x="76" y="83" width="28" height="15" rx="1.5" transform="rotate(-6 76 83)" fill="#4C5DF1"/>
                                <circle cx="90" cy="90" r="2.5" fill="#FFFFFF" fill-opacity="0.9"/>

                                {{-- Lower Body Pants --}}
                                <path d="M62 112L58 160H74L77 125L80 160H96L92 112H62Z" fill="#3E4ED8"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. "AKSES CEPAT RAYON" (EXACTLY 5 SQUIRCLE CARDS MATCHING "YOU NEED TO HIRE" IN HIREISM MOCK) --}}
            <div>
                <div class="flex items-center justify-between mb-3.5 px-1">
                    <h2 class="font-display text-sm font-extrabold text-slate-900 dark:text-white">Akses Cepat Rayon Sukasari 1</h2>
                    <a href="{{ route('admin.master.index') }}" class="rounded-xl bg-indigo-50 px-3 py-1 text-xs font-bold text-[#4C5DF1] hover:bg-indigo-100 dark:bg-indigo-950/60 dark:text-indigo-300">
                        Kelola Data
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3.5" data-stagger>
                    {{-- 1. Prestasi Siswa (Blue Squircle) --}}
                    <a href="{{ route('admin.prestasi.index') }}" class="group flex flex-col items-center justify-center p-4 rounded-[22px] bg-white dark:bg-slate-900 border border-slate-100/90 dark:border-slate-800 shadow-[0_4px_20px_rgba(76,93,241,0.03)] hover:-translate-y-1 hover:shadow-lg transition-all duration-200 text-center">
                        <div class="grid size-12 place-items-center rounded-2xl squircle-blue group-hover:scale-110 transition-transform">
                            <i data-lucide="trophy" class="size-6"></i>
                        </div>
                        <p class="mt-3 font-display text-xs font-extrabold text-slate-800 dark:text-white group-hover:text-[#4C5DF1] transition-colors">Prestasi Siswa</p>
                        <p class="text-[11px] text-slate-400 mt-0.5 font-medium">({{ $stats['prestasi'] ?? 0 }} Terverifikasi)</p>
                    </a>

                    {{-- 2. Piket 5R (Orange Squircle) --}}
                    <a href="{{ route('admin.piket.index') }}" class="group flex flex-col items-center justify-center p-4 rounded-[22px] bg-white dark:bg-slate-900 border border-slate-100/90 dark:border-slate-800 shadow-[0_4px_20px_rgba(76,93,241,0.03)] hover:-translate-y-1 hover:shadow-lg transition-all duration-200 text-center">
                        <div class="grid size-12 place-items-center rounded-2xl squircle-orange group-hover:scale-110 transition-transform">
                            <i data-lucide="spray-can" class="size-6"></i>
                        </div>
                        <p class="mt-3 font-display text-xs font-extrabold text-slate-800 dark:text-white group-hover:text-[#FF7A45] transition-colors">Piket 5R</p>
                        <p class="text-[11px] text-slate-400 mt-0.5 font-medium">({{ $stats['piket_belum_hari_ini'] ?? 0 }} Belum Hari Ini)</p>
                    </a>

                    {{-- 3. Kas Rayon (Pink Squircle) --}}
                    <a href="{{ route('admin.kas.index') }}" class="group flex flex-col items-center justify-center p-4 rounded-[22px] bg-white dark:bg-slate-900 border border-slate-100/90 dark:border-slate-800 shadow-[0_4px_20px_rgba(76,93,241,0.03)] hover:-translate-y-1 hover:shadow-lg transition-all duration-200 text-center">
                        <div class="grid size-12 place-items-center rounded-2xl squircle-pink group-hover:scale-110 transition-transform">
                            <i data-lucide="wallet" class="size-6"></i>
                        </div>
                        <p class="mt-3 font-display text-xs font-extrabold text-slate-800 dark:text-white group-hover:text-[#F759AB] transition-colors">Kas Rayon</p>
                        <p class="text-[11px] text-slate-400 mt-0.5 font-medium">(Rp {{ number_format($stats['saldo_kas'] ?? 0, 0, ',', '.') }})</p>
                    </a>

                    {{-- 4. Kedisiplinan Poin (Cyan Squircle) --}}
                    <a href="{{ route('admin.poin.index') }}" class="group flex flex-col items-center justify-center p-4 rounded-[22px] bg-white dark:bg-slate-900 border border-slate-100/90 dark:border-slate-800 shadow-[0_4px_20px_rgba(76,93,241,0.03)] hover:-translate-y-1 hover:shadow-lg transition-all duration-200 text-center">
                        <div class="grid size-12 place-items-center rounded-2xl squircle-cyan group-hover:scale-110 transition-transform">
                            <i data-lucide="shield-check" class="size-6"></i>
                        </div>
                        <p class="mt-3 font-display text-xs font-extrabold text-slate-800 dark:text-white group-hover:text-[#13C2C2] transition-colors">Poin Karakter</p>
                        <p class="text-[11px] text-slate-400 mt-0.5 font-medium">(100 Pts SOP)</p>
                    </a>

                    {{-- 5. Bimbingan & Jurnal (Purple Squircle) --}}
                    <a href="{{ route('admin.jurnal.index') }}" class="group flex flex-col items-center justify-center p-4 rounded-[22px] bg-white dark:bg-slate-900 border border-slate-100/90 dark:border-slate-800 shadow-[0_4px_20px_rgba(76,93,241,0.03)] hover:-translate-y-1 hover:shadow-lg transition-all duration-200 text-center col-span-2 sm:col-span-1">
                        <div class="grid size-12 place-items-center rounded-2xl squircle-purple group-hover:scale-110 transition-transform">
                            <i data-lucide="book-open" class="size-6"></i>
                        </div>
                        <p class="mt-3 font-display text-xs font-extrabold text-slate-800 dark:text-white group-hover:text-[#722ED1] transition-colors">Konseling Rayon</p>
                        <p class="text-[11px] text-slate-400 mt-0.5 font-medium">({{ $stats['guru'] ?? 1 }} Guru Pembimbing)</p>
                    </a>
                </div>
            </div>

            {{-- 3. "AKTIVITAS & ANTREAN RAYON" TABLE (MIRRORS "RECRUITMENT PROGRESS" IN HIREISM MOCK) --}}
            <section class="rounded-[28px] border border-slate-100/90 bg-white p-6 shadow-[0_4px_24px_rgba(76,93,241,0.03)] dark:border-slate-800/90 dark:bg-slate-900">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="font-display text-base font-extrabold text-slate-900 dark:text-white">Progres & Kedisiplinan Siswa Sukasari 1</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Pemantauan kepatuhan tata tertib, status akun, dan apresiasi anggota.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.users.index') }}" class="rounded-xl bg-indigo-50 px-3 py-1.5 text-xs font-bold text-[#4C5DF1] hover:bg-indigo-100 dark:bg-indigo-950/60 dark:text-indigo-300">
                            Lihat Semua
                        </a>
                        <a href="{{ route('admin.siswa.index') }}" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800" title="Filter Siswa">
                            <i data-lucide="sliders-horizontal" class="size-4"></i>
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm border-separate border-spacing-y-1">
                        <thead>
                            <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:border-slate-800 [&_th]:pb-3 [&_th]:px-4">
                                <th>Nama Lengkap</th>
                                <th>Rombel / Jurusan</th>
                                <th>Status Kedisiplinan</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-0">
                            @php
                                // Gabungkan siswa pending dan top siswa untuk membuat 6 baris table persis mockup Hireism
                                $tableRows = collect();
                                if ($pending->isNotEmpty()) {
                                    $tableRows = $tableRows->merge($pending);
                                }
                                if ($tableRows->count() < 6) {
                                    $tableRows = $tableRows->merge($topSiswa->take(6 - $tableRows->count()));
                                }
                            @endphp

                            @foreach ($tableRows->take(6) as $idx => $row)
                                @php
                                    $isHighlighted = ($idx === 2); // Baris ke-3 di-highlight biru royal persis referensi Hireism
                                    $isPendingUser = ! $row->is_active;
                                @endphp
                                <tr @class([
                                    'transition-all duration-150 [&_td]:py-3.5 [&_td]:px-4',
                                    'hire-row-selected' => $isHighlighted,
                                    'hover:bg-slate-50/70 dark:hover:bg-slate-800/40 rounded-xl' => ! $isHighlighted,
                                ])>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <x-avatar :user="$row" size="sm" class="{{ $isHighlighted ? 'ring-2 ring-white/60' : 'ring-1 ring-slate-200 dark:ring-slate-700' }}" />
                                            <div class="min-w-0">
                                                <p class="font-bold truncate {{ $isHighlighted ? 'text-white' : 'text-slate-900 dark:text-white' }}">{{ $row->name }}</p>
                                                <p class="text-xs truncate {{ $isHighlighted ? 'text-indigo-100' : 'text-slate-400' }}">{{ $row->username }} · {{ $row->nis ?? 'Siswa S1' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="text-xs font-semibold {{ $isHighlighted ? 'text-white' : 'text-slate-700 dark:text-slate-300' }}">
                                            {{ $row->rombel?->nama ?? 'Sukasari 1' }}
                                        </p>
                                        <p class="text-[10px] {{ $isHighlighted ? 'text-indigo-100' : 'text-slate-400' }}">
                                            {{ $row->rombel?->jurusan?->nama ?? 'Rayon Siswa' }}
                                        </p>
                                    </td>
                                    <td>
                                        @if ($isPendingUser)
                                            <span class="inline-flex items-center gap-1.5 text-xs font-bold {{ $isHighlighted ? 'text-white' : 'text-amber-600 dark:text-amber-400' }}">
                                                <span class="size-2 rounded-full {{ $isHighlighted ? 'bg-amber-300' : 'bg-amber-500' }} animate-pulse"></span>
                                                Menunggu Aktivasi
                                            </span>
                                        @elseif ($row->total_poin >= 95)
                                            <span class="inline-flex items-center gap-1.5 text-xs font-bold {{ $isHighlighted ? 'text-white' : 'text-emerald-600 dark:text-emerald-400' }}">
                                                <span class="size-2 rounded-full {{ $isHighlighted ? 'bg-white' : 'bg-emerald-500' }}"></span>
                                                Disiplin Teladan ({{ $row->total_poin }} Pts)
                                            </span>
                                        @elseif ($row->total_poin >= 80)
                                            <span class="inline-flex items-center gap-1.5 text-xs font-bold {{ $isHighlighted ? 'text-white' : 'text-[#4C5DF1] dark:text-indigo-400' }}">
                                                <span class="size-2 rounded-full {{ $isHighlighted ? 'bg-white' : 'bg-[#4C5DF1]' }}"></span>
                                                Tertib & Patuh ({{ $row->total_poin }} Pts)
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 text-xs font-bold {{ $isHighlighted ? 'text-white' : 'text-rose-600 dark:text-rose-400' }}">
                                                <span class="size-2 rounded-full {{ $isHighlighted ? 'bg-rose-200' : 'bg-rose-500' }}"></span>
                                                Perhatian Pembimbing ({{ $row->total_poin }} Pts)
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            @if ($isPendingUser)
                                                <form method="POST" action="{{ route('admin.users.activate', $row) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="rayon_id" value="{{ $row->rayon_id ?? $rayon?->id ?? 1 }}">
                                                    <button type="submit" class="rounded-xl px-2.5 py-1 text-xs font-bold {{ $isHighlighted ? 'bg-white text-[#4C5DF1]' : 'bg-[#4C5DF1] text-white hover:bg-indigo-600' }}">
                                                        Aktifkan
                                                    </button>
                                                </form>
                                            @else
                                                <a href="{{ $row->getWaLink() }}" target="_blank" title="Kirim WA" class="p-1 rounded-lg {{ $isHighlighted ? 'text-white hover:bg-white/20' : 'text-slate-400 hover:text-emerald-600 hover:bg-emerald-50' }}">
                                                    <i data-lucide="message-square" class="size-4"></i>
                                                </a>
                                                <a href="{{ route('admin.siswa.show', $row) }}" title="Lihat Profil" class="p-1 rounded-lg {{ $isHighlighted ? 'text-white hover:bg-white/20' : 'text-slate-400 hover:text-[#4C5DF1] hover:bg-indigo-50' }}">
                                                    <i data-lucide="more-vertical" class="size-4"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- 4. ANALYTICS TABS (COMPACT & BALANCED WITH RIGHT WIDGETS) --}}
            <div class="grid gap-6 lg:grid-cols-2">
                {{-- Chart 1: Kepatuhan Piket 5R & Kas Rayon (Dengan Switcher Tab) --}}
                <div x-data="{ tab: 'absensi' }" class="rounded-[28px] border border-slate-100/90 bg-white p-5 shadow-[0_4px_24px_rgba(76,93,241,0.03)] dark:border-slate-800/90 dark:bg-slate-900">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="font-display text-sm font-extrabold text-slate-900 dark:text-white" x-text="tab === 'absensi' ? 'Kepatuhan Piket 5R Rayon' : 'Arus Kas Rayon'"></h3>
                            <p class="text-[11px] text-slate-400 mt-0.5" x-text="tab === 'absensi' ? 'Status tugas piket kebersihan minggu ini' : 'Pemasukan & pengeluaran 6 bulan'"></p>
                        </div>
                        <div class="inline-flex rounded-xl bg-slate-100 p-1 dark:bg-slate-800">
                            <button type="button" @click="tab = 'absensi'" :class="tab === 'absensi' ? 'bg-white dark:bg-slate-700 text-[#4C5DF1] shadow-2xs font-bold' : 'text-slate-500 font-medium'" class="rounded-lg px-2.5 py-1 text-xs transition">
                                Piket 5R
                            </button>
                            <button type="button" @click="tab = 'kas'" :class="tab === 'kas' ? 'bg-white dark:bg-slate-700 text-[#4C5DF1] shadow-2xs font-bold' : 'text-slate-500 font-medium'" class="rounded-lg px-2.5 py-1 text-xs transition">
                                Kas Rayon
                            </button>
                        </div>
                    </div>

                    <div x-show="tab === 'absensi'" class="h-56 w-full">
                        <canvas id="adminAbsensiChart"></canvas>
                    </div>
                    <div x-show="tab === 'kas'" x-cloak class="h-56 w-full">
                        <canvas id="adminKasChart"></canvas>
                    </div>
                </div>

                {{-- Chart 2: Sebaran Jurusan & Status Karakter --}}
                <div x-data="{ tab: 'jurusan' }" class="rounded-[28px] border border-slate-100/90 bg-white p-5 shadow-[0_4px_24px_rgba(76,93,241,0.03)] dark:border-slate-800/90 dark:bg-slate-900">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="font-display text-sm font-extrabold text-slate-900 dark:text-white" x-text="tab === 'jurusan' ? 'Sebaran Siswa Jurusan' : 'Status Kedisiplinan Rayon'"></h3>
                            <p class="text-[11px] text-slate-400 mt-0.5" x-text="tab === 'jurusan' ? 'Kompetensi keahlian Sukasari 1' : 'Distribusi poin karakter SOP'"></p>
                        </div>
                        <div class="inline-flex rounded-xl bg-slate-100 p-1 dark:bg-slate-800">
                            <button type="button" @click="tab = 'jurusan'" :class="tab === 'jurusan' ? 'bg-white dark:bg-slate-700 text-[#4C5DF1] shadow-2xs font-bold' : 'text-slate-500 font-medium'" class="rounded-lg px-2.5 py-1 text-xs transition">
                                Jurusan
                            </button>
                            <button type="button" @click="tab = 'poin'" :class="tab === 'poin' ? 'bg-white dark:bg-slate-700 text-[#4C5DF1] shadow-2xs font-bold' : 'text-slate-500 font-medium'" class="rounded-lg px-2.5 py-1 text-xs transition">
                                Poin SOP
                            </button>
                        </div>
                    </div>

                    <div x-show="tab === 'jurusan'" class="relative h-56 w-full">
                        <canvas id="adminJurusanChart"></canvas>
                    </div>
                    <div x-show="tab === 'poin'" x-cloak class="grid h-56 items-center sm:grid-cols-2 gap-3">
                        <div class="relative h-48 w-full">
                            <canvas id="adminPoinChart"></canvas>
                        </div>
                        <div class="space-y-2 text-xs">
                            <div class="flex items-center justify-between rounded-xl bg-emerald-50/70 p-2.5 border border-emerald-100/60 dark:bg-emerald-950/30">
                                <span class="flex items-center gap-1.5 font-bold text-emerald-800 dark:text-emerald-300 text-[11px]">
                                    <span class="size-2 rounded-full bg-emerald-500"></span> Aman (≥ 80)
                                </span>
                                <strong class="text-emerald-900 dark:text-emerald-200 font-black text-xs">{{ $poinChart['counts'][0] ?? 0 }}</strong>
                            </div>
                            <div class="flex items-center justify-between rounded-xl bg-amber-50/70 p-2.5 border border-amber-100/60 dark:bg-amber-950/30">
                                <span class="flex items-center gap-1.5 font-bold text-amber-800 dark:text-amber-300 text-[11px]">
                                    <span class="size-2 rounded-full bg-amber-500"></span> Perhatian (50-79)
                                </span>
                                <strong class="text-amber-900 dark:text-amber-200 font-black text-xs">{{ $poinChart['counts'][1] ?? 0 }}</strong>
                            </div>
                            <div class="flex items-center justify-between rounded-xl bg-rose-50/70 p-2.5 border border-rose-100/60 dark:bg-rose-950/30">
                                <span class="flex items-center gap-1.5 font-bold text-rose-800 dark:text-rose-300 text-[11px]">
                                    <span class="size-2 rounded-full bg-rose-500"></span> Kritis (&lt; 50)
                                </span>
                                <strong class="text-rose-900 dark:text-rose-200 font-black text-xs">{{ $poinChart['counts'][2] ?? 0 }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- KOLOM KANAN (RIGHT PANEL WIDGETS SEPERTI MOCKUP HIREISM) (3-4 KOLOM) --}}
        <div class="space-y-6 lg:col-span-4 xl:col-span-3">

            {{-- 1. SCHEDULE CALENDAR WIDGET --}}
            <div class="rounded-[28px] border border-slate-100/90 bg-white p-5 shadow-[0_4px_24px_rgba(76,93,241,0.03)] dark:border-slate-800/90 dark:bg-slate-900">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-1.5">
                        <h3 class="font-display text-sm font-extrabold text-slate-900 dark:text-white">Jadwal Rayon</h3>
                        <div class="flex items-center text-slate-400">
                            <i data-lucide="chevron-left" class="size-3.5 cursor-pointer hover:text-slate-600"></i>
                            <i data-lucide="chevron-right" class="size-3.5 cursor-pointer hover:text-slate-600"></i>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1 rounded-xl bg-indigo-50 px-2.5 py-1 text-[11px] font-bold text-[#4C5DF1] dark:bg-indigo-950/60 dark:text-indigo-300">
                        <i data-lucide="calendar" class="size-3"></i> {{ now()->translatedFormat('M Y') }}
                    </span>
                </div>

                {{-- Horizontal 5-Day Week Strip --}}
                @php
                    $startWeek = now()->startOfWeek();
                    $weekDays = [];
                    for ($i = 0; $i < 5; $i++) {
                        $weekDays[] = $startWeek->copy()->addDays($i);
                    }
                @endphp
                <div class="grid grid-cols-5 gap-1.5 text-center">
                    @foreach ($weekDays as $day)
                        @php $isToday = $day->isToday(); @endphp
                        <div @class([
                            'flex flex-col items-center justify-center rounded-2xl py-3 px-1 transition-all',
                            'bg-[#4C5DF1] text-white font-bold shadow-md shadow-indigo-500/25' => $isToday,
                            'bg-slate-50 text-slate-600 dark:bg-slate-800 dark:text-slate-300 hover:bg-indigo-50' => ! $isToday,
                        ])>
                            <span class="text-[10px] font-semibold uppercase {{ $isToday ? 'text-indigo-100' : 'text-slate-400' }}">{{ $day->translatedFormat('D') }}</span>
                            <span class="mt-1 font-display text-base font-extrabold leading-none">{{ $day->format('d') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- 2. "ANGGOTA RAYON TERKINI" (MIRRORS "NEW APPLICANTS" WITH DUAL ACTION CIRCLE BUTTONS IN HIREISM MOCK) --}}
            <div class="rounded-[28px] border border-slate-100/90 bg-white p-5 shadow-[0_4px_24px_rgba(76,93,241,0.03)] dark:border-slate-800/90 dark:bg-slate-900">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-display text-sm font-extrabold text-slate-900 dark:text-white">Anggota Rayon Terkini</h3>
                    <a href="{{ route('admin.siswa.index') }}" class="text-[11px] font-bold text-[#4C5DF1] hover:underline">Semua</a>
                </div>

                <div class="space-y-3">
                    @foreach ($recentSiswa ?? $topSiswa->take(6) as $s)
                        <div class="flex items-center justify-between gap-2 p-1.5 rounded-2xl transition hover:bg-slate-50 dark:hover:bg-slate-800/60">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <x-avatar :user="$s" size="sm" class="rounded-xl ring-2 ring-indigo-50 dark:ring-indigo-950 shrink-0" />
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-extrabold text-slate-900 dark:text-white">{{ $s->name }}</p>
                                    <p class="truncate text-[10px] text-slate-400">{{ $s->rombel?->nama ?? 'Sukasari 1' }} · {{ $s->total_poin }} Pts</p>
                                </div>
                            </div>
                            {{-- TWO HIREISM CIRCULAR ACTION BUTTONS: CHAT (WHATSAPP) & CALL (DETAIL) --}}
                            <div class="flex items-center gap-1.5 shrink-0">
                                <a href="{{ $s->getWaLink() }}" target="_blank" title="Kirim WhatsApp" class="hire-action-circle">
                                    <i data-lucide="message-square" class="size-3.5"></i>
                                </a>
                                <a href="{{ route('admin.siswa.show', $s) }}" title="Lihat Profil Siswa" class="hire-action-circle">
                                    <i data-lucide="phone" class="size-3.5"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- 3. "SISWA TELADAN & BERPRESTASI" (MIRRORS "READY FOR TRAINING" IN HIREISM MOCK) --}}
            <div class="rounded-[28px] border border-slate-100/90 bg-white p-5 shadow-[0_4px_24px_rgba(76,93,241,0.03)] dark:border-slate-800/90 dark:bg-slate-900">
                <div class="flex items-center justify-between mb-3.5">
                    <h3 class="font-display text-sm font-extrabold text-slate-900 dark:text-white">Siswa Berkarakter</h3>
                    <a href="{{ route('admin.poin.index') }}" class="text-[11px] font-bold text-[#4C5DF1] hover:underline">Lihat</a>
                </div>

                <div class="grid grid-cols-3 gap-2 text-center">
                    @foreach ($topSiswa->take(3) as $ts)
                        <div class="flex flex-col items-center p-3 rounded-2xl bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700/80 shadow-xs hover:-translate-y-1 transition-all">
                            <x-avatar :user="$ts" size="sm" class="rounded-xl ring-2 ring-indigo-50 dark:ring-indigo-950" />
                            <p class="mt-2 text-xs font-black text-slate-800 dark:text-white truncate w-full">{{ \Illuminate\Support\Str::before($ts->name, ' ') }}</p>
                            <p class="text-[10px] text-slate-400 font-medium truncate w-full">{{ $ts->rombel?->nama ?? 'Sukasari 1' }}</p>
                            <a href="{{ route('admin.siswa.show', $ts) }}" class="mt-2.5 w-full rounded-xl bg-[#4C5DF1] py-1.5 text-[10px] font-bold text-white shadow-xs hover:bg-indigo-600 transition">
                                Detail
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (!window.Chart) return;

                const isDark = document.documentElement.classList.contains('dark');
                const textColor = isDark ? '#94a3b8' : '#64748b';
                const gridColor = isDark ? 'rgba(148, 163, 184, 0.08)' : 'rgba(76, 93, 241, 0.06)';

                // 1. Chart Kepatuhan Piket 5R (Bar)
                const absensiCtx = document.getElementById('adminAbsensiChart');
                if (absensiCtx) {
                    new window.Chart(absensiCtx, {
                        type: 'bar',
                        data: {
                            labels: ['Sudah Piket', 'Belum Piket', 'Tidak Piket'],
                            datasets: [{
                                label: 'Jumlah Siswa',
                                data: @json($piketChart['counts'] ?? [0, 0, 0]),
                                backgroundColor: ['#10B981', '#F59E0B', '#EF4444'],
                                borderRadius: 8,
                                maxBarThickness: 48
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                x: { grid: { display: false }, ticks: { color: textColor, font: { size: 10, weight: 'bold' } } },
                                y: { beginAtZero: true, ticks: { stepSize: 1, color: textColor, font: { size: 10 } }, grid: { color: gridColor } }
                            },
                            plugins: {
                                legend: { display: false }
                            }
                        }
                    });
                }

                // 2. Chart Jurusan (Doughnut)
                const jurusanCtx = document.getElementById('adminJurusanChart');
                if (jurusanCtx) {
                    new window.Chart(jurusanCtx, {
                        type: 'doughnut',
                        data: {
                            labels: @json($jurusanChart['labels']),
                            datasets: [{
                                data: @json($jurusanChart['counts']),
                                backgroundColor: ['#4C5DF1', '#FF7A45', '#F759AB', '#13C2C2', '#722ED1', '#10B981', '#F59E0B'],
                                borderWidth: 3,
                                borderColor: isDark ? '#0f172a' : '#ffffff',
                                hoverOffset: 4,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '68%',
                            plugins: {
                                legend: { position: 'bottom', labels: { color: textColor, boxWidth: 10, font: { size: 10 } } }
                            }
                        }
                    });
                }

                // 3. Chart Kas (Grouped Bar)
                const kasCtx = document.getElementById('adminKasChart');
                if (kasCtx) {
                    new window.Chart(kasCtx, {
                        type: 'bar',
                        data: {
                            labels: @json($kasChart['labels']),
                            datasets: [
                                { label: 'Pemasukan (Rp)', data: @json($kasChart['masuk']), backgroundColor: '#4C5DF1', borderRadius: 6 },
                                { label: 'Pengeluaran (Rp)', data: @json($kasChart['keluar']), backgroundColor: '#F759AB', borderRadius: 6 }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                x: { grid: { display: false }, ticks: { color: textColor, font: { size: 10, weight: 'bold' } } },
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        color: textColor,
                                        font: { size: 10 },
                                        callback: (v) => 'Rp ' + (v >= 1000000 ? (v / 1000000).toFixed(1) + 'M' : (v / 1000).toFixed(0) + 'k')
                                    },
                                    grid: { color: gridColor }
                                }
                            },
                            plugins: {
                                legend: { position: 'bottom', labels: { color: textColor, boxWidth: 10, font: { size: 10 } } }
                            }
                        }
                    });
                }

                // 4. Chart Poin (Doughnut)
                const poinCtx = document.getElementById('adminPoinChart');
                if (poinCtx) {
                    new window.Chart(poinCtx, {
                        type: 'doughnut',
                        data: {
                            labels: @json($poinChart['labels']),
                            datasets: [{
                                data: @json($poinChart['counts']),
                                backgroundColor: ['#10b981', '#f59e0b', '#f43f5e'],
                                borderWidth: 3,
                                borderColor: isDark ? '#0f172a' : '#ffffff',
                                hoverOffset: 4,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '65%',
                            plugins: { legend: { display: false } }
                        }
                    });
                }
            });
        </script>
    @endpush
</x-layouts.app>
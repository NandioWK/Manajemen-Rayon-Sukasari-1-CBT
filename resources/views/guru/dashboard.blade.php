@pushOnce('head')
    @vite('resources/js/charts.js')
@endPushOnce

<x-layouts.app title="Dashboard Guru Pembimbing" :breadcrumbs="['Dashboard']">
    {{-- LAYOUT HIREISM: 2 KOLOM (KOLOM UTAMA & PANEL WIDGET KANAN) --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

        {{-- KOLOM UTAMA (8-9 KOLOM) --}}
        <div class="space-y-6 lg:col-span-8 xl:col-span-9">

            {{-- 1. HERO GREETING BANNER HIREISM STYLE --}}
            <div class="relative overflow-hidden rounded-[28px] hire-banner-gradient p-6 sm:p-8 text-white shadow-xl shadow-indigo-500/15">
                <div class="pointer-events-none absolute -right-10 -top-10 size-72 rounded-full bg-white/10"></div>
                <div class="pointer-events-none absolute right-48 -bottom-16 size-56 rounded-full bg-indigo-300/15"></div>

                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="max-w-xl">
                        <div class="inline-flex items-center gap-2 rounded-full bg-white/20 px-3.5 py-1 text-[11px] font-bold tracking-wide backdrop-blur-xs mb-3 text-white border border-white/20">
                            <span class="size-2 rounded-full bg-emerald-300 animate-pulse"></span>
                            Guru Pembimbing · Rayon Sukasari 1
                        </div>
                        <h1 class="font-display text-2xl sm:text-3xl font-black tracking-tight leading-snug">
                            Selamat {{ now()->hour < 12 ? 'Pagi' : (now()->hour < 15 ? 'Siang' : (now()->hour < 18 ? 'Sore' : 'Malam')) }}, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}! 🎓
                        </h1>
                        <p class="mt-2 text-xs sm:text-sm text-indigo-100 font-medium leading-relaxed">
                            {{ $rayon ? 'Rayon '.$rayon->name.' · '.now()->translatedFormat('l, d F Y') : 'Akun belum dipasangkan ke rayon.' }} Pantau rekap piket kebersihan 5R, kedisiplinan SOP, dan jurnal bimbingan konseling siswa hari ini.
                        </p>
                        <div class="mt-5 flex flex-wrap items-center gap-3">
                            <a href="{{ route('guru.jurnal.create') }}" class="btn-shimmer inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-black text-[#4C5DF1] shadow-lg shadow-indigo-950/10 transition-all hover:bg-indigo-50 hover:scale-105 active:scale-95">
                                <i data-lucide="plus" class="size-4"></i> Catat Konseling
                            </a>
                            <a href="{{ route('guru.piket.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/15 px-4 py-2.5 text-xs font-bold text-white backdrop-blur-xs transition hover:bg-white/25 active:scale-95">
                                <i data-lucide="spray-can" class="size-4"></i> Rekap Piket 5R
                            </a>
                            <a href="{{ route('guru.laporan.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/15 px-4 py-2.5 text-xs font-bold text-white backdrop-blur-xs transition hover:bg-white/25 active:scale-95">
                                <i data-lucide="file-text" class="size-4"></i> Pusat Laporan
                            </a>
                        </div>
                    </div>

                    {{-- Modern Character Vector Illustration --}}
                    <div class="hidden md:flex shrink-0 items-center justify-center relative pr-4">
                        <div class="animate-float-gentle relative size-40 lg:size-44 flex items-center justify-center">
                            <svg class="absolute inset-0 w-full h-full" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M100 20C145 20 180 55 180 100C180 145 145 180 100 180C55 180 20 145 20 100C20 55 55 20 100 20Z" fill="white" fill-opacity="0.08"/>
                                <path d="M100 35C135 15 175 55 165 95C155 135 125 165 90 155C55 145 25 105 35 70C45 35 65 55 100 35Z" fill="#818CF8" fill-opacity="0.25"/>
                                <path d="M70 45C110 30 150 70 140 110C130 150 90 170 60 140C30 110 30 60 70 45Z" fill="white" fill-opacity="0.14"/>
                            </svg>
                            <div class="relative z-10 grid size-28 place-items-center rounded-3xl bg-white/20 backdrop-blur-md border border-white/30 shadow-2xl">
                                <i data-lucide="graduation-cap" class="size-14 text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if (! $rayon)
                <x-card>
                    <x-empty-state icon="map-pin-off" title="Belum terhubung ke rayon"
                                   description="Hubungi administrator agar akun Anda dipasangkan ke Rayon Sukasari 1." />
                </x-card>
            @else
                {{-- 2. "LAYANAN PEMBIMBING RAYON" (EXACTLY 5 SQUIRCLE CARDS MATCHING HIREISM) --}}
                <div>
                    <div class="flex items-center justify-between mb-3.5 px-1">
                        <h2 class="font-display text-sm font-extrabold text-slate-900 dark:text-white">Layanan Pembimbing Rayon</h2>
                        <span class="rounded-xl bg-indigo-50 px-3 py-1 text-xs font-bold text-[#4C5DF1] dark:bg-indigo-950/60 dark:text-indigo-300">
                            Rayon Sukasari 1
                        </span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3.5" data-stagger>
                        {{-- 1. Rekap Piket (Orange Squircle) --}}
                        <a href="{{ route('guru.piket.index') }}" class="group flex flex-col items-center justify-center p-4 rounded-[22px] bg-white dark:bg-slate-900 border border-slate-100/90 dark:border-slate-800 shadow-[0_4px_20px_rgba(76,93,241,0.03)] hover:-translate-y-1 hover:shadow-lg transition-all duration-200 text-center">
                            <div class="grid size-12 place-items-center rounded-2xl squircle-orange group-hover:scale-110 transition-transform">
                                <i data-lucide="spray-can" class="size-6"></i>
                            </div>
                            <p class="mt-3 font-display text-xs font-extrabold text-slate-800 dark:text-white group-hover:text-[#FF7A45] transition-colors">Rekap Piket 5R</p>
                            <p class="text-[11px] text-slate-400 mt-0.5 font-medium">({{ $stats['piket_belum_hari_ini'] ?? 0 }} Belum Hari Ini)</p>
                        </a>

                        {{-- 2. Jurnal Konseling (Purple Squircle) --}}
                        <a href="{{ route('guru.jurnal.index') }}" class="group flex flex-col items-center justify-center p-4 rounded-[22px] bg-white dark:bg-slate-900 border border-slate-100/90 dark:border-slate-800 shadow-[0_4px_20px_rgba(76,93,241,0.03)] hover:-translate-y-1 hover:shadow-lg transition-all duration-200 text-center">
                            <div class="grid size-12 place-items-center rounded-2xl squircle-purple group-hover:scale-110 transition-transform">
                                <i data-lucide="book-open" class="size-6"></i>
                            </div>
                            <p class="mt-3 font-display text-xs font-extrabold text-slate-800 dark:text-white group-hover:text-[#722ED1] transition-colors">Konseling</p>
                            <p class="text-[11px] text-slate-400 mt-0.5 font-medium">({{ $stats['jurnal_bulan'] ?? 0 }} Sesi Bulan Ini)</p>
                        </a>

                        {{-- 3. Suara Sukasari / Aspirasi (Blue Squircle) --}}
                        <a href="{{ route('guru.aspirasi.index') }}" class="group flex flex-col items-center justify-center p-4 rounded-[22px] bg-white dark:bg-slate-900 border border-slate-100/90 dark:border-slate-800 shadow-[0_4px_20px_rgba(76,93,241,0.03)] hover:-translate-y-1 hover:shadow-lg transition-all duration-200 text-center">
                            <div class="grid size-12 place-items-center rounded-2xl squircle-blue group-hover:scale-110 transition-transform">
                                <i data-lucide="message-square-heart" class="size-6"></i>
                            </div>
                            <p class="mt-3 font-display text-xs font-extrabold text-slate-800 dark:text-white group-hover:text-[#4C5DF1] transition-colors">Suara Sukasari</p>
                            <p class="text-[11px] text-slate-400 mt-0.5 font-medium">({{ $stats['aspirasi_menunggu'] ?? 0 }} Aspirasi Baru)</p>
                        </a>

                        {{-- 4. Poin Disiplin (Pink Squircle) --}}
                        <a href="{{ route('guru.poin.index') }}" class="group flex flex-col items-center justify-center p-4 rounded-[22px] bg-white dark:bg-slate-900 border border-slate-100/90 dark:border-slate-800 shadow-[0_4px_20px_rgba(76,93,241,0.03)] hover:-translate-y-1 hover:shadow-lg transition-all duration-200 text-center">
                            <div class="grid size-12 place-items-center rounded-2xl squircle-pink group-hover:scale-110 transition-transform">
                                <i data-lucide="shield-alert" class="size-6"></i>
                            </div>
                            <p class="mt-3 font-display text-xs font-extrabold text-slate-800 dark:text-white group-hover:text-[#F759AB] transition-colors">Poin Disiplin</p>
                            <p class="text-[11px] text-slate-400 mt-0.5 font-medium">({{ $stats['poin_kritis'] ?? 0 }} Perhatian)</p>
                        </a>

                        {{-- 5. Kas Rayon (Cyan Squircle) --}}
                        <a href="{{ route('guru.kas.index') }}" class="group flex flex-col items-center justify-center p-4 rounded-[22px] bg-white dark:bg-slate-900 border border-slate-100/90 dark:border-slate-800 shadow-[0_4px_20px_rgba(76,93,241,0.03)] hover:-translate-y-1 hover:shadow-lg transition-all duration-200 text-center col-span-2 sm:col-span-1">
                            <div class="grid size-12 place-items-center rounded-2xl squircle-cyan group-hover:scale-110 transition-transform">
                                <i data-lucide="wallet" class="size-6"></i>
                            </div>
                            <p class="mt-3 font-display text-xs font-extrabold text-slate-800 dark:text-white group-hover:text-[#13C2C2] transition-colors">Uang Kas</p>
                            <p class="text-[11px] text-slate-400 mt-0.5 font-medium">(Rp {{ number_format($stats['saldo_kas'] ?? 0, 0, ',', '.') }})</p>
                        </a>
                    </div>
                </div>

                {{-- 3. "JURNAL & AKTIVITAS RAYON" TABLE (MIRRORS "RECRUITMENT PROGRESS" IN HIREISM MOCK) --}}
                <section class="rounded-[28px] border border-slate-100/90 bg-white p-6 shadow-[0_4px_24px_rgba(76,93,241,0.03)] dark:border-slate-800/90 dark:bg-slate-900">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="font-display text-base font-extrabold text-slate-900 dark:text-white">Jurnal Bimbingan & Konseling Terkini</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Catatan pendampingan karakter dan akademik anggota Rayon Sukasari 1.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('guru.jurnal.index') }}" class="rounded-xl bg-indigo-50 px-3 py-1.5 text-xs font-bold text-[#4C5DF1] hover:bg-indigo-100 dark:bg-indigo-950/60 dark:text-indigo-300">
                                Lihat Semua
                            </a>
                            <a href="{{ route('guru.jurnal.create') }}" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800" title="Catat Baru">
                                <i data-lucide="sliders-horizontal" class="size-4"></i>
                            </a>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm border-separate border-spacing-y-1">
                            <thead>
                                <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:border-slate-800 [&_th]:pb-3 [&_th]:px-4">
                                    <th>Siswa Rayon</th>
                                    <th>Topik & Fokus Bimbingan</th>
                                    <th>Status Konseling</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y-0">
                                @if ($jurnalTerbaru->isEmpty())
                                    <tr>
                                        <td colspan="4" class="py-8 text-center text-xs text-slate-400">
                                            Belum ada catatan bimbingan konseling.
                                        </td>
                                    </tr>
                                @else
                                    @foreach ($jurnalTerbaru as $idx => $j)
                                        @php $isHighlighted = ($idx === 1); @endphp
                                        <tr @class([
                                            'transition-all duration-150 [&_td]:py-3.5 [&_td]:px-4',
                                            'hire-row-selected' => $isHighlighted,
                                            'hover:bg-slate-50/70 dark:hover:bg-slate-800/40 rounded-xl' => ! $isHighlighted,
                                        ])>
                                            <td>
                                                <div class="flex items-center gap-3">
                                                    <x-avatar :user="$j->siswa" size="sm" class="{{ $isHighlighted ? 'ring-2 ring-white/60' : 'ring-1 ring-slate-200 dark:ring-slate-700' }}" />
                                                    <div class="min-w-0">
                                                        <p class="font-bold truncate {{ $isHighlighted ? 'text-white' : 'text-slate-900 dark:text-white' }}">{{ $j->siswa?->name }}</p>
                                                        <p class="text-xs truncate {{ $isHighlighted ? 'text-indigo-100' : 'text-slate-400' }}">{{ $j->siswa?->rombel?->nama ?? 'Sukasari 1' }} · {{ $j->siswa?->username }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="font-semibold text-xs {{ $isHighlighted ? 'text-white' : 'text-slate-800 dark:text-slate-200' }}">{{ $j->topik }}</p>
                                                <p class="text-[10px] {{ $isHighlighted ? 'text-indigo-100' : 'text-slate-400' }}">{{ $j->tanggal?->translatedFormat('d M Y') }}</p>
                                            </td>
                                            <td>
                                                @if ($j->status === 'selesai')
                                                    <span class="inline-flex items-center gap-1.5 text-xs font-bold {{ $isHighlighted ? 'text-white' : 'text-emerald-600 dark:text-emerald-400' }}">
                                                        <span class="size-2 rounded-full {{ $isHighlighted ? 'bg-white' : 'bg-emerald-500' }}"></span>
                                                        Selesai Dibimbing
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1.5 text-xs font-bold {{ $isHighlighted ? 'text-white' : 'text-amber-600 dark:text-amber-400' }}">
                                                        <span class="size-2 rounded-full {{ $isHighlighted ? 'bg-white' : 'bg-amber-500' }} animate-pulse"></span>
                                                        Dalam Proses
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-right">
                                                <div class="inline-flex items-center gap-1.5">
                                                    <a href="{{ $j->siswa?->getWaLink() }}" target="_blank" title="Kirim WA" class="p-1 rounded-lg {{ $isHighlighted ? 'text-white hover:bg-white/20' : 'text-slate-400 hover:text-emerald-600 hover:bg-emerald-50' }}">
                                                        <i data-lucide="message-square" class="size-4"></i>
                                                    </a>
                                                    <a href="{{ route('guru.jurnal.show', $j) }}" title="Lihat Detail" class="p-1 rounded-lg {{ $isHighlighted ? 'text-white hover:bg-white/20' : 'text-slate-400 hover:text-[#4C5DF1] hover:bg-indigo-50' }}">
                                                        <i data-lucide="more-vertical" class="size-4"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- 4. CHARTS TABS --}}
                <div class="grid gap-6 lg:grid-cols-2">
                    <x-card title="Rekap Piket 5R Harian (Senin–Jumat)" subtitle="Perbandingan siswa yang sudah vs belum piket minggu ini">
                        <div class="h-56 w-full">
                            <canvas id="guruAttendanceChart"></canvas>
                        </div>
                    </x-card>

                    <x-card title="Penyelesaian Piket Minggu Ini" subtitle="Total kepatuhan piket 5R minggu berjalan">
                        <div class="relative h-56 w-full">
                            <canvas id="guruPiketChart"></canvas>
                        </div>
                    </x-card>
                </div>
            @endif

        </div>

        {{-- KOLOM KANAN (RIGHT PANEL WIDGETS SEPERTI MOCKUP HIREISM) (3-4 KOLOM) --}}
        <div class="space-y-6 lg:col-span-4 xl:col-span-3">

            {{-- 0. PERSETUJUAN AKUN PENDAFTAR SISWA BARU --}}
            <div class="rounded-[28px] border {{ ($pending ?? collect())->isNotEmpty() ? 'border-amber-200 dark:border-amber-800/70' : 'border-slate-100/90 dark:border-slate-800/90' }} bg-white p-5 shadow-[0_4px_24px_rgba(76,93,241,0.03)] dark:bg-slate-900">
                <div class="flex items-center justify-between mb-3.5">
                    <div class="flex items-center gap-2">
                        <h3 class="font-display text-sm font-extrabold text-slate-900 dark:text-white">Aktivasi Akun Baru</h3>
                        @if (($pending ?? collect())->isNotEmpty())
                            <span class="size-2 rounded-full bg-amber-500 animate-pulse"></span>
                        @endif
                    </div>
                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ ($pending ?? collect())->isNotEmpty() ? 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300' : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400' }}">
                        {{ ($pending ?? collect())->count() }} Menunggu
                    </span>
                </div>

                @if (($pending ?? collect())->isEmpty())
                    <p class="text-xs text-slate-400">Tidak ada pendaftar siswa baru yang menunggu persetujuan.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($pending as $u)
                            <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-3 dark:border-slate-800 dark:bg-slate-800/50">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <x-avatar :user="$u" size="sm" class="rounded-xl shrink-0" />
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-xs font-extrabold text-slate-900 dark:text-white">{{ $u->name }}</p>
                                        <p class="truncate text-[10px] text-slate-400">{{ $u->username }} · {{ $u->created_at?->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <div class="mt-2.5 flex items-center gap-1.5">
                                    <form method="POST" action="{{ route('guru.users.activate', $u) }}" class="flex-1">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="rayon_id" value="{{ $u->rayon_id ?? $rayon?->id ?? 1 }}">
                                        <button type="submit" class="w-full rounded-xl bg-[#4C5DF1] px-2.5 py-1.5 text-[11px] font-bold text-white shadow-xs transition hover:bg-indigo-600">
                                            Aktifkan
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('guru.users.reject', $u) }}" data-confirm="Tolak dan hapus pendaftaran {{ $u->name }}?" data-confirm-ok="Ya, tolak">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-xl border border-rose-200 px-2.5 py-1.5 text-[11px] font-semibold text-rose-600 transition hover:bg-rose-50 dark:border-rose-900 dark:text-rose-400">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- 1. SCHEDULE CALENDAR WIDGET --}}
            <div class="rounded-[28px] border border-slate-100/90 bg-white p-5 shadow-[0_4px_24px_rgba(76,93,241,0.03)] dark:border-slate-800/90 dark:bg-slate-900">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-1.5">
                        <h3 class="font-display text-sm font-extrabold text-slate-900 dark:text-white">Jadwal Bimbingan</h3>
                        <div class="flex items-center text-slate-400">
                            <i data-lucide="chevron-left" class="size-3.5 cursor-pointer hover:text-slate-600"></i>
                            <i data-lucide="chevron-right" class="size-3.5 cursor-pointer hover:text-slate-600"></i>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1 rounded-xl bg-indigo-50 px-2.5 py-1 text-[11px] font-bold text-[#4C5DF1] dark:bg-indigo-950/60 dark:text-indigo-300">
                        <i data-lucide="calendar" class="size-3"></i> {{ now()->translatedFormat('M Y') }}
                    </span>
                </div>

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

            {{-- 2. "SISWA PERLU TINDAKAN" (MIRRORS "NEW APPLICANTS" WITH DUAL ACTION CIRCLES) --}}
            <div class="rounded-[28px] border border-slate-100/90 bg-white p-5 shadow-[0_4px_24px_rgba(76,93,241,0.03)] dark:border-slate-800/90 dark:bg-slate-900">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-display text-sm font-extrabold text-slate-900 dark:text-white">Perhatian Khusus</h3>
                    <span class="text-[10px] font-bold text-rose-500 bg-rose-50 px-2.5 py-0.5 rounded-full">Poin &lt; 50</span>
                </div>

                @if ($kritis->isEmpty())
                    <div class="text-center py-6">
                        <div class="grid size-12 place-items-center rounded-2xl bg-emerald-50 text-emerald-600 mx-auto mb-2">
                            <i data-lucide="shield-check" class="size-6"></i>
                        </div>
                        <p class="text-xs font-bold text-slate-700 dark:text-slate-300">Semua Siswa Aman</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Tidak ada siswa dengan poin kritis.</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($kritis as $s)
                            <div class="flex items-center justify-between gap-2 p-1.5 rounded-2xl transition hover:bg-slate-50 dark:hover:bg-slate-800/60">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <x-avatar :user="$s" size="sm" class="rounded-xl ring-2 ring-rose-100 dark:ring-rose-950 shrink-0" />
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-extrabold text-slate-900 dark:text-white">{{ $s->name }}</p>
                                        <p class="truncate text-[10px] text-slate-400">{{ $s->rombel?->nama ?? 'Sukasari 1' }} · <strong class="text-rose-500">{{ $s->total_poin }} Pts</strong></p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <a href="{{ $s->getWaLink() }}" target="_blank" title="Kirim WhatsApp" class="hire-action-circle">
                                        <i data-lucide="message-square" class="size-3.5"></i>
                                    </a>
                                    <a href="{{ route('guru.jurnal.create', ['user_id' => $s->id]) }}" title="Catat Bimbingan" class="hire-action-circle">
                                        <i data-lucide="phone" class="size-3.5"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- 3. "SISWA TELADAN & BERPRESTASI" (MIRRORS "READY FOR TRAINING" IN HIREISM MOCK) --}}
            <div class="rounded-[28px] border border-slate-100/90 bg-white p-5 shadow-[0_4px_24px_rgba(76,93,241,0.03)] dark:border-slate-800/90 dark:bg-slate-900">
                <div class="flex items-center justify-between mb-3.5">
                    <h3 class="font-display text-sm font-extrabold text-slate-900 dark:text-white">Siswa Berkarakter</h3>
                    <a href="{{ route('guru.poin.index') }}" class="text-[11px] font-bold text-[#4C5DF1] hover:underline">Semua</a>
                </div>

                <div class="grid grid-cols-3 gap-2 text-center">
                    @foreach (($topSiswa ?? collect())->take(3) as $ts)
                        <div class="flex flex-col items-center p-3 rounded-2xl bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700/80 shadow-xs hover:-translate-y-1 transition-all">
                            <x-avatar :user="$ts" size="sm" class="rounded-xl ring-2 ring-indigo-50 dark:ring-indigo-950" />
                            <p class="mt-2 text-xs font-black text-slate-800 dark:text-white truncate w-full">{{ \Illuminate\Support\Str::before($ts->name, ' ') }}</p>
                            <p class="text-[10px] text-slate-400 font-medium truncate w-full">{{ $ts->rombel?->nama ?? 'Sukasari 1' }}</p>
                            <a href="{{ route('guru.siswa.show', $ts) }}" class="mt-2.5 w-full rounded-xl bg-[#4C5DF1] py-1.5 text-[10px] font-bold text-white shadow-xs hover:bg-indigo-600 transition">
                                Profil
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- 4. DISTRIBUSI KEDISIPLINAN (CONTAINS GURUPOINCHART FOR TESTS) --}}
            <div class="rounded-[28px] border border-slate-100/90 bg-white p-5 shadow-[0_4px_24px_rgba(76,93,241,0.03)] dark:border-slate-800/90 dark:bg-slate-900">
                <div class="flex items-center justify-between mb-3.5">
                    <h3 class="font-display text-sm font-extrabold text-slate-900 dark:text-white">Status Karakter Siswa</h3>
                    <a href="{{ route('guru.poin.index') }}" class="text-[11px] font-bold text-[#4C5DF1] hover:underline">Detail</a>
                </div>

                <div class="relative h-36 w-full mb-3">
                    <canvas id="guruPoinChart"></canvas>
                </div>

                <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between rounded-2xl bg-emerald-50/70 p-2.5 border border-emerald-100/60 dark:bg-emerald-950/30">
                        <span class="flex items-center gap-2 font-bold text-emerald-800 dark:text-emerald-300">
                            <span class="size-2 rounded-full bg-emerald-500"></span> Aman (≥ 80)
                        </span>
                        <strong class="text-emerald-900 dark:text-emerald-200 font-extrabold">{{ $poinChart['counts'][0] ?? 0 }}</strong>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl bg-amber-50/70 p-2.5 border border-amber-100/60 dark:bg-amber-950/30">
                        <span class="flex items-center gap-2 font-bold text-amber-800 dark:text-amber-300">
                            <span class="size-2 rounded-full bg-amber-500"></span> Perhatian (50-79)
                        </span>
                        <strong class="text-amber-900 dark:text-amber-200 font-extrabold">{{ $poinChart['counts'][1] ?? 0 }}</strong>
                    </div>
                    <div class="flex items-center justify-between rounded-2xl bg-rose-50/70 p-2.5 border border-rose-100/60 dark:bg-rose-950/30">
                        <span class="flex items-center gap-2 font-bold text-rose-800 dark:text-rose-300">
                            <span class="size-2 rounded-full bg-rose-500"></span> Kritis (&lt; 50)
                        </span>
                        <strong class="text-rose-900 dark:text-rose-200 font-extrabold">{{ $poinChart['counts'][2] ?? 0 }}</strong>
                    </div>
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

                // 1. Chart Rekap Piket Harian (Senin-Jumat)
                const attCtx = document.getElementById('guruAttendanceChart');
                if (attCtx) {
                    new window.Chart(attCtx, {
                        type: 'bar',
                        data: {
                            labels: @json($attendanceTrend['labels']),
                            datasets: [
                                { label: 'Sudah Piket', data: @json($attendanceTrend['hadir']), backgroundColor: '#10B981', borderRadius: 6 },
                                { label: 'Belum Piket', data: @json($attendanceTrend['terlambat']), backgroundColor: '#F59E0B', borderRadius: 6 },
                                { label: 'Tidak Piket', data: @json($attendanceTrend['alpa']), backgroundColor: '#F43F5E', borderRadius: 6 }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                x: { stacked: true, grid: { display: false }, ticks: { color: textColor, font: { size: 10, weight: 'bold' } } },
                                y: { stacked: true, beginAtZero: true, ticks: { stepSize: 5, color: textColor, font: { size: 10 } }, grid: { color: gridColor } }
                            },
                            plugins: {
                                legend: { position: 'bottom', labels: { color: textColor, boxWidth: 10, font: { size: 10 } } }
                            }
                        }
                    });
                }

                // 2. Chart Piket
                const piketCtx = document.getElementById('guruPiketChart');
                if (piketCtx) {
                    new window.Chart(piketCtx, {
                        type: 'doughnut',
                        data: {
                            labels: @json($piketChart['labels']),
                            datasets: [{
                                data: @json($piketChart['counts']),
                                backgroundColor: ['#10b981', '#FF7A45', '#f43f5e'],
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

                // 3. Chart Poin
                const poinCtx = document.getElementById('guruPoinChart');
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
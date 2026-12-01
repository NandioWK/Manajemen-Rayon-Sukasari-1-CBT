@pushOnce('head')
    @vite('resources/js/charts.js')
@endPushOnce

@php
    use SimpleSoftwareIO\QrCode\Facades\QrCode;

    $poinTone = match (true) {
        $user->total_poin >= config('sukasari.poin.baik') => 'success',
        $user->total_poin >= config('sukasari.poin.perhatian') => 'warning',
        default => 'danger',
    };
    $pct = max(0, min(100, $user->total_poin));
@endphp

<x-layouts.app title="Dashboard Siswa" :breadcrumbs="['Dashboard']">
    {{-- LAYOUT HIREISM: 2 KOLOM (CENTER MAIN & RIGHT WIDGETS) --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

        {{-- KOLOM UTAMA (8 / 9 KOLOM) --}}
        <div class="space-y-6 lg:col-span-8 xl:col-span-9">

            {{-- 1. HERO GREETING BANNER HIREISM STYLE --}}
            <div class="relative overflow-hidden rounded-3xl hire-banner-gradient p-6 sm:p-8 text-white shadow-lg shadow-indigo-500/15">
                <div class="pointer-events-none absolute -right-12 -top-12 size-64 rounded-full bg-white/10"></div>
                <div class="pointer-events-none absolute right-40 -bottom-16 size-48 rounded-full bg-indigo-300/15"></div>

                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="max-w-xl">
                        <div class="inline-flex items-center gap-2 rounded-full bg-white/20 px-3 py-1 text-[11px] font-bold tracking-wide backdrop-blur-xs mb-3 text-white border border-white/20">
                            <span class="size-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            {{ $user->rayon?->name ?? 'Rayon Sukasari 1' }} · {{ $user->rombel?->nama ?? 'Siswa Aktif' }}
                        </div>
                        <h1 class="font-display text-2xl sm:text-3xl font-black tracking-tight leading-snug">
                            Selamat {{ now()->hour < 12 ? 'Pagi' : (now()->hour < 15 ? 'Siang' : (now()->hour < 18 ? 'Sore' : 'Malam')) }}, {{ \Illuminate\Support\Str::before($user->name, ' ') }}! 👋
                        </h1>
                        <p class="mt-2 text-xs sm:text-sm text-indigo-100 font-medium leading-relaxed">
                            NIS: <span class="font-mono font-bold">{{ $user->username }}</span> · Poin Karakter: <strong class="text-white">{{ $user->total_poin }} Pts</strong> ({{ $user->status_poin }}). Semangat berprestasi dan jaga kedisiplinan hari ini.
                        </p>
                        <div class="mt-5 flex flex-wrap items-center gap-3">
                            <a href="{{ route('siswa.piket.index') }}" class="btn-shimmer inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-[#4C5DF1] shadow-md transition hover:bg-indigo-50 hover:scale-105 active:scale-95">
                                <i data-lucide="spray-can" class="size-4"></i> Lapor Piket 5R
                            </a>
                            <a href="{{ route('siswa.kartu') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/15 px-4 py-2.5 text-xs font-bold text-white backdrop-blur-xs transition hover:bg-white/25 active:scale-95">
                                <i data-lucide="download" class="size-4"></i> Unduh Kartu Digital
                            </a>
                        </div>
                    </div>

                    {{-- Stylized Digital Graphic / Illustration --}}
                    <div class="hidden md:flex shrink-0 items-center justify-center relative pr-4">
                        <div class="animate-float-gentle relative size-36 lg:size-40 flex items-center justify-center">
                            <div class="absolute inset-0 bg-white/10 rounded-full transform scale-90"></div>
                            <div class="grid size-28 place-items-center rounded-3xl bg-white/20 backdrop-blur-xs border border-white/30 shadow-2xl">
                                <i data-lucide="award" class="size-14 text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- BANNER PENGURUS RAYON JIKA USER PENGURUS --}}
            @if ($user->isPengurus())
                @php
                    $user->loadMissing('latestStrukturPengurus');
                    $jabatanLabel = $user->jabatanPengurus()?->label() ?? 'Pengurus Rayon';
                @endphp
                <div class="flex flex-wrap items-center justify-between gap-4 rounded-3xl border border-amber-200 bg-gradient-to-r from-amber-500/10 via-amber-500/5 to-transparent p-5 dark:border-amber-900/50 shadow-2xs">
                    <div class="flex items-center gap-3.5">
                        <div class="grid size-11 place-items-center rounded-2xl bg-amber-500 text-white font-bold shadow-md shadow-amber-500/20">
                            <i data-lucide="crown" class="size-6"></i>
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-display text-sm font-bold text-slate-900 dark:text-white">Akses Pengurus Rayon Sukasari 1</h3>
                                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[10px] font-bold text-amber-800 dark:bg-amber-950 dark:text-amber-300">{{ $jabatanLabel }}</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">Otoritas manajemen sesuai jabatan aktif Anda di kepengurusan Rayon Sukasari 1.</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @if ($user->canPengurus('pengumuman'))
                            <a href="{{ route('pengurus.pengumuman.index') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-slate-50 dark:bg-slate-800 dark:text-slate-200 transition">
                                <i data-lucide="megaphone" class="size-3.5 text-amber-600"></i> Pengumuman
                            </a>
                        @endif
                        @if ($user->canPengurus('piket.view') || $user->canPengurus('piket.manage'))
                            <a href="{{ route('pengurus.piket.index') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-slate-50 dark:bg-slate-800 dark:text-slate-200 transition">
                                <i data-lucide="clipboard-check" class="size-3.5 text-amber-600"></i> Rekap Piket
                            </a>
                        @endif
                        @if ($user->canPengurus('kas.view') || $user->canPengurus('kas.manage'))
                            <a href="{{ route('pengurus.kas.index') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-slate-50 dark:bg-slate-800 dark:text-slate-200 transition">
                                <i data-lucide="wallet" class="size-3.5 text-amber-600"></i> Kas Rayon
                            </a>
                        @endif
                        @if ($user->canPengurus('siswa.view'))
                            <a href="{{ route('pengurus.siswa.index') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-slate-50 dark:bg-slate-800 dark:text-slate-200 transition">
                                <i data-lucide="users" class="size-3.5 text-amber-600"></i> Anggota Rayon
                            </a>
                        @endif
                        @if ($user->canPengurus('kegiatan'))
                            <a href="{{ route('pengurus.kegiatan.index') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-slate-50 dark:bg-slate-800 dark:text-slate-200 transition">
                                <i data-lucide="calendar" class="size-3.5 text-amber-600"></i> Kegiatan
                            </a>
                        @endif
                        @if ($user->canPengurus('galeri'))
                            <a href="{{ route('pengurus.galeri.index') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-slate-50 dark:bg-slate-800 dark:text-slate-200 transition">
                                <i data-lucide="images" class="size-3.5 text-amber-600"></i> Galeri
                            </a>
                        @endif
                        @if ($user->canPengurus('laporan'))
                            <a href="{{ route('pengurus.laporan.index') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-amber-500 px-3.5 py-2 text-xs font-bold text-white shadow-2xs hover:bg-amber-600 transition">
                                <i data-lucide="file-text" class="size-3.5"></i> Pusat Laporan
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            {{-- 2. "AKSES CEPAT SISWA" (MIRRORS "YOU NEED TO HIRE" IN HIREISM MOCK) --}}
            <div>
                <div class="flex items-center justify-between mb-3 px-1">
                    <h2 class="font-display text-sm font-extrabold text-slate-900 dark:text-white">Layanan & Menu Siswa</h2>
                    <span class="text-xs text-slate-400 font-medium">Rayon Sukasari 1</span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3.5" data-stagger>
                    {{-- 1. Prestasi Saya (Blue Squircle) --}}
                    <a href="{{ route('siswa.prestasi.index') }}" class="group flex flex-col items-center justify-center p-4 rounded-[22px] bg-white dark:bg-slate-900 border border-slate-100/90 dark:border-slate-800 shadow-[0_4px_20px_rgba(76,93,241,0.03)] hover:-translate-y-1 hover:shadow-lg transition-all duration-200 text-center">
                        <div class="grid size-12 place-items-center rounded-2xl squircle-blue group-hover:scale-110 transition-transform">
                            <i data-lucide="trophy" class="size-6"></i>
                        </div>
                        <p class="mt-3 font-display text-xs font-extrabold text-slate-800 dark:text-white group-hover:text-[#4C5DF1] transition-colors">Prestasi Saya</p>
                        <p class="text-[11px] text-slate-400 mt-0.5 font-medium">(Portofolio)</p>
                    </a>

                    {{-- 2. Piket 5R (Orange Squircle) --}}
                    <a href="{{ route('siswa.piket.index') }}" class="group flex flex-col items-center justify-center p-4 rounded-[22px] bg-white dark:bg-slate-900 border border-slate-100/90 dark:border-slate-800 shadow-[0_4px_20px_rgba(76,93,241,0.03)] hover:-translate-y-1 hover:shadow-lg transition-all duration-200 text-center">
                        <div class="grid size-12 place-items-center rounded-2xl squircle-orange group-hover:scale-110 transition-transform">
                            <i data-lucide="spray-can" class="size-6"></i>
                        </div>
                        <p class="mt-3 font-display text-xs font-extrabold text-slate-800 dark:text-white group-hover:text-[#FF7A45] transition-colors">Piket 5R</p>
                        <p class="text-[11px] text-slate-400 mt-0.5 font-medium">({{ $piketSaya ? $piketSaya->day->value : 'Jadwal' }})</p>
                    </a>

                    {{-- 3. Kas Rayon (Pink Squircle) --}}
                    <a href="{{ route('siswa.kas.index') }}" class="group flex flex-col items-center justify-center p-4 rounded-[22px] bg-white dark:bg-slate-900 border border-slate-100/90 dark:border-slate-800 shadow-[0_4px_20px_rgba(76,93,241,0.03)] hover:-translate-y-1 hover:shadow-lg transition-all duration-200 text-center">
                        <div class="grid size-12 place-items-center rounded-2xl squircle-pink group-hover:scale-110 transition-transform">
                            <i data-lucide="wallet" class="size-6"></i>
                        </div>
                        <p class="mt-3 font-display text-xs font-extrabold text-slate-800 dark:text-white group-hover:text-[#F759AB] transition-colors">Uang Kas</p>
                        <p class="text-[11px] text-slate-400 mt-0.5 font-medium">(Rp {{ number_format($iuranSaya, 0, ',', '.') }})</p>
                    </a>

                    {{-- 4. Poin Karakter (Cyan Squircle) --}}
                    <a href="{{ route('siswa.poin.index') }}" class="group flex flex-col items-center justify-center p-4 rounded-[22px] bg-white dark:bg-slate-900 border border-slate-100/90 dark:border-slate-800 shadow-[0_4px_20px_rgba(76,93,241,0.03)] hover:-translate-y-1 hover:shadow-lg transition-all duration-200 text-center">
                        <div class="grid size-12 place-items-center rounded-2xl squircle-cyan group-hover:scale-110 transition-transform">
                            <i data-lucide="shield-check" class="size-6"></i>
                        </div>
                        <p class="mt-3 font-display text-xs font-extrabold text-slate-800 dark:text-white group-hover:text-[#13C2C2] transition-colors">Poin Karakter</p>
                        <p class="text-[11px] text-slate-400 mt-0.5 font-medium">({{ $user->total_poin }} Pts)</p>
                    </a>

                    {{-- 5. Bimbingan Konseling (Purple Squircle) --}}
                    <a href="{{ route('siswa.jurnal.index') }}" class="group flex flex-col items-center justify-center p-4 rounded-[22px] bg-white dark:bg-slate-900 border border-slate-100/90 dark:border-slate-800 shadow-[0_4px_20px_rgba(76,93,241,0.03)] hover:-translate-y-1 hover:shadow-lg transition-all duration-200 text-center col-span-2 sm:col-span-1">
                        <div class="grid size-12 place-items-center rounded-2xl squircle-purple group-hover:scale-110 transition-transform">
                            <i data-lucide="book-open" class="size-6"></i>
                        </div>
                        <p class="mt-3 font-display text-xs font-extrabold text-slate-800 dark:text-white group-hover:text-[#722ED1] transition-colors">Bimbingan</p>
                        <p class="text-[11px] text-slate-400 mt-0.5 font-medium">(Konseling)</p>
                    </a>
                </div>
            </div>

            {{-- 3. ROW: KARTU DIGITAL & POIN DISIPLIN --}}
            <div class="grid gap-6 lg:grid-cols-2">
                {{-- Kartu Anggota Digital --}}
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#4C5DF1] via-indigo-600 to-indigo-800 p-6 text-white shadow-xl shadow-indigo-500/20">
                    <div class="pointer-events-none absolute -right-10 -top-10 size-44 rounded-full bg-white/10 blur-xl"></div>
                    <div class="pointer-events-none absolute -left-10 -bottom-10 size-36 rounded-full bg-indigo-300/15 blur-lg"></div>

                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-indigo-200">Kartu Anggota Rayon</span>
                            <p class="font-display text-lg font-extrabold">{{ $user->rayon?->name ?? 'Sukasari 1' }}</p>
                        </div>
                        <span class="rounded-xl bg-white/15 px-2.5 py-1 text-[10px] font-bold backdrop-blur-md">SMK WIKRAMA</span>
                    </div>

                    <div class="mt-5 flex items-center gap-4">
                        <div class="rounded-2xl bg-white p-2.5 shadow-md shrink-0">
                            {!! QrCode::size(88)->margin(0)->generate($user->username) !!}
                        </div>
                        <div class="min-w-0">
                            <p class="truncate font-display font-black text-base leading-tight">{{ $user->name }}</p>
                            <p class="font-mono text-xs text-indigo-100 mt-0.5">{{ $user->username }}</p>
                            <p class="mt-2 text-xs text-indigo-200 truncate font-semibold">{{ $user->rombel?->jurusan?->nama ?? '—' }}</p>
                            <span class="inline-block mt-0.5 rounded-lg bg-white/20 px-2 py-0.5 text-[10px] font-bold">{{ $user->rombel?->nama ?? '—' }}</span>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap gap-2 pt-4 border-t border-white/15">
                        <a href="{{ route('siswa.kartu') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-white px-3 py-1.5 text-xs font-bold text-[#4C5DF1] hover:bg-indigo-50 transition shadow-xs">
                            <i data-lucide="download" class="size-3.5"></i> Unduh PDF
                        </a>
                        <a href="{{ route('siswa.piket.index') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-white/15 px-3 py-1.5 text-xs font-semibold text-white hover:bg-white/25 transition">
                            <i data-lucide="spray-can" class="size-3.5"></i> Lapor Piket 5R
                        </a>
                    </div>
                </div>

                {{-- Status Poin Disiplin --}}
                <x-card title="Poin Karakter & Ketertiban" subtitle="Akumulasi apresiasi dan kepatuhan aturan">
                    <div class="flex items-end justify-between">
                        <div>
                            <p class="text-xs text-slate-400 font-medium">Total Poin Saat Ini</p>
                            <p class="font-display text-4xl sm:text-5xl font-black text-[#4C5DF1] dark:text-white mt-1">{{ $user->total_poin }}<span class="text-base font-semibold text-slate-400"> / 100</span></p>
                        </div>
                        <x-badge :variant="$poinTone">{{ $user->status_poin }}</x-badge>
                    </div>

                    <div class="mt-5 h-3 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800" role="progressbar" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="h-full rounded-full transition-all duration-500 {{ ['success' => 'bg-emerald-500', 'warning' => 'bg-amber-500', 'danger' => 'bg-rose-500'][$poinTone] }}" style="width: {{ $pct }}%"></div>
                    </div>

                    <div class="mt-3 flex items-center justify-between text-[11px] text-slate-400 font-medium">
                        <span>Kritis &lt; 50</span>
                        <span>Perhatian 50-79</span>
                        <span class="font-bold text-emerald-600 dark:text-emerald-400">Baik ≥ 80</span>
                    </div>

                    <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 flex justify-between items-center text-xs">
                        <span class="text-slate-400">Status Kedisiplinan Terpantau</span>
                        <a href="{{ route('siswa.poin.index') }}" class="text-[#4C5DF1] font-bold hover:underline flex items-center gap-1">
                            <span>Riwayat lengkap</span>
                            <i data-lucide="chevron-right" class="size-3.5"></i>
                        </a>
                    </div>
                </x-card>
            </div>

            {{-- 4. "CATATAN POIN TERKINI" TABLE (MIRRORS "RECRUITMENT PROGRESS" IN HIREISM MOCK) --}}
            <section class="rounded-3xl border border-slate-100/90 bg-white p-6 shadow-[0_4px_24px_rgba(76,93,241,0.03)] dark:border-slate-800/90 dark:bg-slate-900">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="font-display text-base font-extrabold text-slate-900 dark:text-white">Riwayat Poin & Karakter Terakhir</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Catatan apresiasi sikap atau pelanggaran kedisiplinan terbaru.</p>
                    </div>
                    <a href="{{ route('siswa.poin.index') }}" class="rounded-xl bg-indigo-50 px-3 py-1.5 text-xs font-bold text-[#4C5DF1] hover:bg-indigo-100 dark:bg-indigo-950/60 dark:text-indigo-300">
                        Lihat Semua
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:border-slate-800 [&_th]:pb-3 [&_th]:px-4">
                                <th>Keterangan / Aktivitas</th>
                                <th>Kategori</th>
                                <th>Tanggal</th>
                                <th class="text-right">Perubahan Poin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100/80 dark:divide-slate-800/80">
                            @if ($poinHistory->isEmpty())
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-xs text-slate-400">
                                        Belum ada riwayat perubahan poin kedisiplinan.
                                    </td>
                                </tr>
                            @else
                                @foreach ($poinHistory as $idx => $ph)
                                    <tr @class([
                                        'transition-all duration-150 [&_td]:py-3.5 [&_td]:px-4',
                                        'hire-row-selected' => $idx === 0, {{-- Highlight row pertama seperti mockup Hireism --}}
                                        'hover:bg-slate-50/70 dark:hover:bg-slate-800/40' => $idx !== 0,
                                    ])>
                                        <td>
                                            <p class="font-bold {{ $idx === 0 ? 'text-white' : 'text-slate-900 dark:text-white' }}">
                                                {{ $ph->title ?? $ph->kategori?->nama ?? 'Aktivitas Kedisiplinan' }}
                                            </p>
                                        </td>
                                        <td>
                                            <span class="text-xs {{ $idx === 0 ? 'text-indigo-100' : 'text-slate-500' }}">
                                                {{ $ph->kategori?->nama ?? ($ph->type->value === 'prestasi' ? 'Apresiasi' : 'Pelanggaran') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-xs {{ $idx === 0 ? 'text-indigo-100' : 'text-slate-400' }}">
                                                {{ $ph->created_at->translatedFormat('d M Y') }}
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            @if ($idx === 0)
                                                <span class="inline-flex items-center gap-1 rounded-full bg-white/20 px-3 py-1 text-xs font-bold text-white">
                                                    {{ $ph->point_value >= 0 ? '+' : '' }}{{ $ph->point_value }} Pts
                                                </span>
                                            @else
                                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-bold {{ $ph->point_value >= 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                                                    {{ $ph->point_value >= 0 ? '+' : '' }}{{ $ph->point_value }} Pts
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- 5. KEPATUHAN PIKET & KAS RAYON --}}
            <div class="grid gap-6 lg:grid-cols-2">
                <x-card :title="'Kepatuhan Piket '.now()->translatedFormat('F Y')" subtitle="Statistik tugas piket kebersihan 5R pribadi">
                    <div class="grid grid-cols-2 gap-4 items-center">
                        <div class="relative h-40 w-full">
                            <canvas id="siswaAbsensiChart"></canvas>
                        </div>
                        <div class="space-y-2 text-xs">
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 p-2 dark:bg-slate-800">
                                <span class="text-slate-600 dark:text-slate-300 font-medium">Jadwal Minggu Ini</span>
                                <strong class="font-bold text-[#4C5DF1]">{{ $piketSaya ? $piketSaya->day->value : 'Belum Ada' }}</strong>
                            </div>
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 p-2 dark:bg-slate-800">
                                <span class="text-slate-600 dark:text-slate-300 font-medium">Status Piket</span>
                                <strong class="font-bold text-amber-500">{{ $piketSaya ? $piketSaya->status->label() : '—' }}</strong>
                            </div>
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 p-2 dark:bg-slate-800">
                                <span class="text-slate-600 dark:text-slate-300 font-medium">Poin Karakter</span>
                                <strong class="font-bold text-emerald-500">{{ $user->total_poin }} Pts</strong>
                            </div>
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 p-2 dark:bg-slate-800">
                                <span class="text-slate-600 dark:text-slate-300 font-medium">Status Akun</span>
                                <strong class="font-bold text-sky-500">Aktif</strong>
                            </div>
                        </div>
                    </div>
                </x-card>

                <x-card title="Transparansi Kas Rayon" subtitle="Keterbukaan informasi keuangan Sukasari 1">
                    <div class="space-y-3.5">
                        <div class="rounded-2xl border border-indigo-100 bg-indigo-50/50 p-4 dark:border-indigo-950 dark:bg-indigo-950/30">
                            <span class="text-xs text-[#4C5DF1] dark:text-indigo-300 font-semibold">Total Saldo Kas Rayon</span>
                            <p class="text-2xl font-black text-slate-900 dark:text-white mt-0.5">Rp {{ number_format($saldoKasRayon, 0, ',', '.') }}</p>
                        </div>
                        <div class="flex items-center justify-between text-xs px-1">
                            <span class="text-slate-400">Total Iuran Tercatat Saya</span>
                            <strong class="text-slate-900 dark:text-white font-extrabold">Rp {{ number_format($iuranSaya, 0, ',', '.') }}</strong>
                        </div>
                        <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
                            <a href="{{ route('siswa.kas.index') }}" class="text-[#4C5DF1] font-bold hover:underline text-xs flex items-center gap-1">
                                <span>Lihat pembukuan kas lengkap</span>
                                <i data-lucide="chevron-right" class="size-3.5"></i>
                            </a>
                        </div>
                    </div>
                </x-card>
            </div>

        </div>

        {{-- KOLOM KANAN (RIGHT PANEL WIDGETS SEPERTI MOCKUP HIREISM) (4 KOLOM) --}}
        <div class="space-y-6 lg:col-span-4 xl:col-span-3">

            {{-- 1. SCHEDULE CALENDAR WIDGET --}}
            <div class="rounded-3xl border border-slate-100/90 bg-white p-5 shadow-[0_4px_24px_rgba(76,93,241,0.03)] dark:border-slate-800/90 dark:bg-slate-900">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-1.5">
                        <h3 class="font-display text-sm font-extrabold text-slate-900 dark:text-white">Jadwal Minggu Ini</h3>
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

            {{-- 2. TUGAS PIKET MINGGU INI --}}
            <div class="rounded-3xl border border-slate-100/90 bg-white p-5 shadow-[0_4px_24px_rgba(76,93,241,0.03)] dark:border-slate-800/90 dark:bg-slate-900">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-display text-sm font-extrabold text-slate-900 dark:text-white">Piket Kebersihan 5R</h3>
                    <a href="{{ route('siswa.piket.index') }}" class="text-[11px] font-bold text-[#4C5DF1] hover:underline">Detail</a>
                </div>

                @if ($piketSaya)
                    <div class="rounded-2xl bg-amber-50/70 p-4 border border-amber-100/60 dark:bg-amber-950/30 dark:border-amber-900/40">
                        <div class="flex items-center gap-3">
                            <div class="grid size-10 place-items-center rounded-xl bg-amber-500 text-white font-bold">
                                <i data-lucide="spray-can" class="size-5"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-amber-900 dark:text-amber-200">Hari {{ $piketSaya->day->value }}</p>
                                <p class="text-[11px] text-amber-700 dark:text-amber-300 font-medium">{{ $piketSaya->area?->nama ?? 'Area Piket Rayon' }}</p>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center justify-between pt-2.5 border-t border-amber-200/50 text-xs">
                            <x-badge :variant="$piketSaya->status->badge()">{{ $piketSaya->status->label() }}</x-badge>
                            <a href="{{ route('siswa.piket.index') }}" class="font-bold text-amber-800 hover:underline">Unggah Bukti &rarr;</a>
                        </div>
                    </div>
                @else
                    <div class="text-center py-6">
                        <div class="grid size-12 place-items-center rounded-2xl bg-slate-50 text-slate-400 mx-auto mb-2">
                            <i data-lucide="calendar-check-2" class="size-6"></i>
                        </div>
                        <p class="text-xs font-bold text-slate-700 dark:text-slate-300">Tidak Ada Jadwal</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Anda belum memiliki jadwal piket minggu ini.</p>
                    </div>
                @endif
            </div>

            {{-- 3. PENGUMUMAN RAYON --}}
            <div class="rounded-3xl border border-slate-100/90 bg-white p-5 shadow-[0_4px_24px_rgba(76,93,241,0.03)] dark:border-slate-800/90 dark:bg-slate-900">
                <div class="flex items-center justify-between mb-3.5">
                    <h3 class="font-display text-sm font-extrabold text-slate-900 dark:text-white">Pengumuman Terkini</h3>
                    <a href="{{ route('siswa.pengumuman.index') }}" class="text-[11px] font-bold text-[#4C5DF1] hover:underline">Semua</a>
                </div>

                <div class="space-y-3">
                    @forelse ($pengumuman as $p)
                        <article class="p-3 rounded-2xl bg-slate-50/80 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-700/60">
                            <div class="flex items-center gap-2">
                                <x-badge :variant="$p->priority->badge()">{{ ucfirst($p->priority->value) }}</x-badge>
                                @if ($p->is_pinned)<i data-lucide="pin" class="size-3 text-[#4C5DF1]"></i>@endif
                                <span class="text-[10px] text-slate-400">{{ $p->published_at?->diffForHumans() }}</span>
                            </div>
                            <h4 class="mt-1.5 text-xs font-bold text-slate-900 dark:text-white line-clamp-1">{{ $p->title }}</h4>
                            <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-2">{{ $p->content }}</p>
                        </article>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">Belum ada pengumuman baru.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (!window.Chart) return;
                const canvas = document.getElementById('siswaAbsensiChart');
                if (canvas) {
                    const isDark = document.documentElement.classList.contains('dark');
                    new window.Chart(canvas, {
                        type: 'doughnut',
                        data: {
                            labels: @json($absensiChart['labels']),
                            datasets: [{
                                data: @json($absensiChart['counts']),
                                backgroundColor: ['#4C5DF1', '#f59e0b', '#38bdf8', '#818cf8', '#f43f5e'],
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
                                legend: { display: false }
                            }
                        }
                    });
                }
            });
        </script>
    @endpush
</x-layouts.app>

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
    {{-- Atmospheric Sky-Glass Workspace Header --}}
    <section class="sky-dashboard-banner relative overflow-hidden rounded-[24px] px-5 py-5 sm:px-7 sm:py-6">
        <span class="font-editorial pointer-events-none select-none absolute -right-4 -bottom-6 hidden text-[5.5rem] font-light uppercase leading-none tracking-wider text-white/45 sm:block dark:text-sky-200/10" aria-hidden="true" translate="no">
            SUKASARI 1
        </span>
        <div class="relative z-10 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-[#0070E0] dark:text-sky-300">Portal Siswa</p>
                <h1 class="mt-0.5 text-xl font-semibold text-slate-900 sm:text-2xl dark:text-white">{{ $user->name }}</h1>
                <p class="mt-1 text-xs text-slate-600 sm:text-sm dark:text-slate-300">
                    NIS <span class="font-mono tabular-nums">{{ $user->username }}</span> · {{ $user->rombel?->nama ?? 'Siswa Aktif' }} · {{ $user->rayon?->name ?? 'Rayon Sukasari 1' }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('siswa.piket.index') }}" class="sky-pill-primary inline-flex items-center gap-2 rounded-full py-1.5 pr-1.5 pl-4 text-xs font-medium text-white transition-transform hover:-translate-y-0.5">
                    <span>Lapor Piket</span>
                    <span class="grid size-6 place-items-center rounded-full bg-white text-[#0070E0]">
                        <i data-lucide="chevron-right" class="size-3.5" aria-hidden="true"></i>
                    </span>
                </a>
                <a href="{{ route('siswa.kartu') }}" class="inline-flex h-9 items-center gap-1.5 rounded-full bg-white/95 px-4 text-xs font-medium text-slate-700 shadow-xs transition-colors hover:bg-white dark:bg-slate-900/90 dark:text-slate-200 dark:hover:bg-slate-800">
                    <i data-lucide="download" class="size-3.5 text-[#0070E0] dark:text-sky-400" aria-hidden="true"></i>
                    <span>Unduh Kartu</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Banner Akses Pengurus (hanya muncul bila siswa punya role pengurus) --}}
    @if ($user->isPengurus())
        @php
            $user->loadMissing('latestStrukturPengurus');
            $jabatanLabel = $user->jabatanPengurus()?->label() ?? 'Pengurus Rayon';
        @endphp
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-sky-200/80 bg-white/90 px-5 py-4 shadow-[0_8px_24px_-16px_rgba(18,52,88,0.16)] backdrop-blur-sm dark:border-sky-900/70 dark:bg-slate-900/90">
            <div>
                <p class="text-sm font-semibold text-slate-900 dark:text-white">
                    Akses Pengurus Rayon Sukasari 1
                    <span class="ml-1.5 inline-block rounded-full border border-sky-200 bg-sky-50 px-2.5 py-0.5 text-xs font-medium text-[#0070E0] dark:border-sky-800 dark:bg-sky-950/60 dark:text-sky-300">{{ $jabatanLabel }}</span>
                </p>
                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Menu pengelolaan sesuai jabatan kepengurusan Anda.</p>
            </div>
            <div class="flex flex-wrap gap-1.5">
                @if ($user->canPengurus('absensi'))
                    <x-button :href="route('pengurus.absensi.index')" variant="outline" size="sm">Input Absensi</x-button>
                @endif
                @if ($user->canPengurus('pengumuman'))
                    <x-button :href="route('pengurus.pengumuman.index')" variant="outline" size="sm">Pengumuman</x-button>
                @endif
                @if ($user->canPengurus('piket.view') || $user->canPengurus('piket.manage'))
                    <x-button :href="route('pengurus.piket.index')" variant="outline" size="sm">Rekap Piket</x-button>
                @endif
                @if ($user->canPengurus('kas.view') || $user->canPengurus('kas.manage'))
                    <x-button :href="route('pengurus.kas.index')" variant="outline" size="sm">Kas Rayon</x-button>
                @endif
                @if ($user->canPengurus('siswa.view'))
                    <x-button :href="route('pengurus.siswa.index')" variant="outline" size="sm">Anggota</x-button>
                @endif
                @if ($user->canPengurus('kegiatan'))
                    <x-button :href="route('pengurus.kegiatan.index')" variant="outline" size="sm">Kegiatan</x-button>
                @endif
                @if ($user->canPengurus('galeri'))
                    <x-button :href="route('pengurus.galeri.index')" variant="outline" size="sm">Galeri</x-button>
                @endif
                @if ($user->canPengurus('laporan'))
                    <x-button :href="route('pengurus.laporan.index')" variant="primary" size="sm">Pusat Laporan</x-button>
                @endif
            </div>
        </div>
    @endif

    {{-- Ringkasan Pribadi (1 strip menyatu, responsif 1 -> 2 -> 4 kolom) --}}
    <div class="grid grid-cols-1 divide-y divide-sky-100 overflow-hidden rounded-2xl border border-sky-200/70 bg-white/90 shadow-[0_10px_28px_-18px_rgba(18,52,88,0.16)] backdrop-blur-sm sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 lg:divide-x dark:divide-slate-800 dark:border-slate-800 dark:bg-slate-900/90">
        <a href="{{ route('siswa.poin.index') }}" class="group block p-4.5 transition-colors hover:bg-sky-50/55 sm:border-b sm:border-r sm:border-sky-100 lg:border-b-0 lg:border-r-0 dark:hover:bg-slate-800/50 dark:sm:border-slate-800">
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-medium text-slate-500">Poin Karakter</p>
                <x-badge :variant="$poinTone">{{ $user->status_poin }}</x-badge>
            </div>
            <p class="mt-1.5 text-2xl font-semibold text-slate-900 dark:text-white tabular-nums">{{ $user->total_poin }}<span class="text-xs font-normal text-slate-400"> / 100</span></p>
            <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800" role="progressbar" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progress poin karakter">
                <div class="h-full rounded-full {{ ['success' => 'bg-emerald-500', 'warning' => 'bg-amber-500', 'danger' => 'bg-rose-500'][$poinTone] }}" style="width: {{ $pct }}%"></div>
            </div>
        </a>
        <a href="{{ route('siswa.piket.index') }}" class="group block p-4.5 transition-colors hover:bg-sky-50/55 sm:border-b sm:border-sky-100 lg:border-b-0 dark:hover:bg-slate-800/50 dark:sm:border-slate-800">
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-medium text-slate-500">Jadwal Piket</p>
                <i data-lucide="arrow-up-right" class="size-3.5 text-slate-300 transition-colors group-hover:text-[#0070E0] dark:text-slate-600 dark:group-hover:text-sky-400" aria-hidden="true"></i>
            </div>
            <p class="mt-1.5 text-lg font-semibold text-slate-900 dark:text-white">{{ $piketSaya ? $piketSaya->day->value : 'Belum Ada' }}</p>
            <p class="mt-0.5 text-xs text-slate-400">{{ $piketSaya ? ($piketSaya->area?->nama ?? $piketSaya->status->label()) : 'Tidak terjadwal' }}</p>
        </a>
        <a href="{{ route('siswa.kas.index') }}" class="group block p-4.5 transition-colors hover:bg-sky-50/55 sm:border-r sm:border-sky-100 lg:border-r-0 dark:hover:bg-slate-800/50 dark:sm:border-slate-800">
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-medium text-slate-500">Iuran Tercatat</p>
                <i data-lucide="arrow-up-right" class="size-3.5 text-slate-300 transition-colors group-hover:text-[#0070E0] dark:text-slate-600 dark:group-hover:text-sky-400" aria-hidden="true"></i>
            </div>
            <p class="mt-1.5 text-lg font-semibold text-slate-900 dark:text-white tabular-nums">Rp {{ number_format($iuranSaya, 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-slate-400 tabular-nums">Kas rayon: Rp {{ number_format($saldoKasRayon, 0, ',', '.') }}</p>
        </a>
        <div class="flex flex-col justify-center gap-2 p-4.5 text-xs">
            <p class="font-medium text-slate-500">Akses Cepat</p>
            <div class="flex flex-wrap gap-1.5">
                <a href="{{ route('siswa.absensi.index') }}" class="rounded-full bg-sky-50 px-2.5 py-1 font-medium text-[#0070E0] transition-colors hover:bg-sky-100 dark:bg-sky-950/60 dark:text-sky-300">Absensi</a>
                <a href="{{ route('siswa.jurnal.index') }}" class="rounded-full bg-sky-50 px-2.5 py-1 font-medium text-[#0070E0] transition-colors hover:bg-sky-100 dark:bg-sky-950/60 dark:text-sky-300">Bimbingan</a>
                <a href="{{ route('siswa.aspirasi.index') }}" class="rounded-full bg-sky-50 px-2.5 py-1 font-medium text-[#0070E0] transition-colors hover:bg-sky-100 dark:bg-sky-950/60 dark:text-sky-300">Aspirasi</a>
                <a href="{{ route('siswa.prestasi.index') }}" class="rounded-full bg-sky-50 px-2.5 py-1 font-medium text-[#0070E0] transition-colors hover:bg-sky-100 dark:bg-sky-950/60 dark:text-sky-300">Prestasi</a>
            </div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Kolom Kiri (2/3) --}}
        <div class="space-y-6 lg:col-span-2">
            {{-- Riwayat Poin dengan Filter Interaktif --}}
            <section x-data="{ tipe: 'semua' }" class="rounded-2xl border border-sky-200/70 bg-white/90 shadow-[0_10px_28px_-18px_rgba(18,52,88,0.16)] backdrop-blur-sm dark:border-slate-800 dark:bg-slate-900/90">
                <header class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200/75 px-5 py-4 dark:border-slate-800">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Riwayat Poin Terakhir</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Catatan apresiasi dan kedisiplinan Anda.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <div class="inline-flex rounded-full border border-sky-200/80 bg-[#EEF4F9] p-0.5 text-xs dark:border-slate-700 dark:bg-slate-800" role="tablist" aria-label="Filter tipe poin">
                            <button type="button" role="tab" @click="tipe = 'semua'" :aria-selected="(tipe === 'semua').toString()" :class="tipe === 'semua' ? 'bg-white text-[#0070E0] font-semibold shadow-2xs dark:bg-slate-700 dark:text-sky-300' : 'text-slate-500'" class="rounded-full px-2.5 py-1 transition-colors">Semua</button>
                            <button type="button" role="tab" @click="tipe = 'plus'" :aria-selected="(tipe === 'plus').toString()" :class="tipe === 'plus' ? 'bg-white text-[#0070E0] font-semibold shadow-2xs dark:bg-slate-700 dark:text-sky-300' : 'text-slate-500'" class="rounded-full px-2.5 py-1 transition-colors">Plus</button>
                            <button type="button" role="tab" @click="tipe = 'minus'" :aria-selected="(tipe === 'minus').toString()" :class="tipe === 'minus' ? 'bg-white text-[#0070E0] font-semibold shadow-2xs dark:bg-slate-700 dark:text-sky-300' : 'text-slate-500'" class="rounded-full px-2.5 py-1 transition-colors">Minus</button>
                        </div>
                        <x-button :href="route('siswa.poin.index')" variant="outline" size="sm">Semua</x-button>
                    </div>
                </header>

                <x-table>
                    <x-slot:head>
                        <tr>
                            <th>Keterangan</th>
                            <th class="whitespace-nowrap">Tanggal</th>
                            <th class="text-right">Poin</th>
                        </tr>
                    </x-slot:head>
                    @forelse ($poinHistory as $ph)
                        @php $sign = $ph->point_value >= 0 ? 'plus' : 'minus'; @endphp
                        <tr x-show="tipe === 'semua' || tipe === '{{ $sign }}'" class="transition-colors hover:bg-sky-50/50 dark:hover:bg-slate-800/40">
                            <td class="min-w-[180px]">
                                <p class="font-medium text-slate-900 dark:text-white">{{ $ph->title ?? $ph->kategori?->nama ?? 'Aktivitas Kedisiplinan' }}</p>
                                <p class="text-xs text-slate-500">{{ $ph->kategori?->nama ?? ($ph->type->value === 'prestasi' ? 'Apresiasi' : 'Pelanggaran') }}</p>
                            </td>
                            <td class="whitespace-nowrap text-xs text-slate-500 tabular-nums">{{ $ph->created_at->translatedFormat('d M Y') }}</td>
                            <td class="whitespace-nowrap text-right">
                                <x-badge :variant="$ph->point_value >= 0 ? 'success' : 'danger'" class="tabular-nums">
                                    {{ $ph->point_value >= 0 ? '+' : '' }}{{ $ph->point_value }}
                                </x-badge>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-xs text-slate-400">Belum ada riwayat perubahan poin.</td>
                        </tr>
                    @endforelse
                </x-table>
            </section>

            {{-- Transparansi Kas & Statistik Piket --}}
            <div class="grid gap-6 md:grid-cols-2">
                <x-card title="Transparansi Kas Rayon">
                    <p class="text-xs text-slate-500">Total Saldo Kas Rayon</p>
                    <p class="mt-1 text-2xl font-semibold text-slate-900 dark:text-white tabular-nums">Rp {{ number_format($saldoKasRayon, 0, ',', '.') }}</p>
                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs dark:border-slate-800">
                        <span class="text-slate-500">Iuran Tercatat Saya</span>
                        <strong class="text-slate-900 dark:text-white tabular-nums">Rp {{ number_format($iuranSaya, 0, ',', '.') }}</strong>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('siswa.kas.index') }}" class="text-xs font-medium text-[#0070E0] hover:underline dark:text-sky-400">Lihat rincian kas &rarr;</a>
                    </div>
                </x-card>

                <x-card :title="'Statistik Piket '.now()->translatedFormat('F Y')">
                    <div class="relative h-40 w-full">
                        <canvas id="siswaAbsensiChart"></canvas>
                    </div>
                </x-card>
            </div>
        </div>

        {{-- Kolom Kanan (1/3) --}}
        <div class="space-y-6">
            {{-- Kartu Anggota Digital dengan Modal Perbesar QR --}}
            <div x-data="{ qrOpen: false }" x-on:keydown.escape.window="qrOpen = false">
                <x-card title="Kartu Anggota">
                    <div class="flex items-center gap-4">
                        <button type="button" @click="qrOpen = true"
                                class="shrink-0 rounded-xl border border-sky-200/90 bg-white p-2 shadow-2xs transition-colors hover:border-[#0A84FF]"
                                title="Klik untuk memperbesar QR" aria-label="Perbesar kode QR kartu anggota">
                            {!! QrCode::size(72)->margin(0)->generate($user->username) !!}
                        </button>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $user->name }}</p>
                            <p class="font-mono text-xs text-slate-500 tabular-nums">{{ $user->username }}</p>
                            <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">{{ $user->rombel?->nama ?? '—' }}</p>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs dark:border-slate-800">
                        <button type="button" @click="qrOpen = true" class="font-medium text-slate-600 hover:text-[#0070E0] dark:text-slate-400 dark:hover:text-sky-400">Perbesar QR</button>
                        <a href="{{ route('siswa.kartu') }}" class="font-medium text-[#0070E0] hover:underline dark:text-sky-400">Unduh PDF &rarr;</a>
                    </div>
                </x-card>

                {{-- Modal QR Besar --}}
                <div x-show="qrOpen" x-cloak x-transition.opacity
                     role="dialog" aria-modal="true" aria-label="Kode QR Kartu Anggota"
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 overscroll-contain">
                    <div @click="qrOpen = false" class="absolute inset-0 bg-slate-950/60 backdrop-blur-xs"></div>
                    <div class="relative z-10 w-full max-w-xs rounded-3xl border border-sky-200/80 bg-white p-6 text-center shadow-2xl dark:border-slate-800 dark:bg-slate-900">
                        <div class="mb-3 flex items-center justify-between">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">Kartu Anggota Rayon</p>
                            <button type="button" @click="qrOpen = false" class="grid size-8 place-items-center rounded-full text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800" aria-label="Tutup QR">
                                <i data-lucide="x" class="size-4" aria-hidden="true"></i>
                            </button>
                        </div>
                        <div class="mx-auto inline-block rounded-2xl border border-sky-200/80 bg-white p-3">
                            {!! QrCode::size(180)->margin(0)->generate($user->username) !!}
                        </div>
                        <p class="mt-3 text-sm font-semibold text-slate-900 dark:text-white">{{ $user->name }}</p>
                        <p class="font-mono text-xs text-slate-500 tabular-nums">{{ $user->username }} · {{ $user->rombel?->nama ?? '-' }}</p>
                    </div>
                </div>
            </div>

            {{-- Pengumuman Terbaru --}}
            <x-card title="Pengumuman Terbaru">
                <x-slot:actions>
                    <a href="{{ route('siswa.pengumuman.index') }}" class="text-xs font-medium text-[#0070E0] hover:underline dark:text-sky-400">Semua</a>
                </x-slot:actions>

                @forelse ($pengumuman as $p)
                    <article class="border-b border-slate-100 py-3 first:pt-0 last:border-b-0 last:pb-0 dark:border-slate-800">
                        <div class="flex items-center gap-2">
                            <x-badge :variant="$p->priority->badge()">{{ ucfirst($p->priority->value) }}</x-badge>
                            <span class="text-[11px] text-slate-400">{{ $p->published_at?->diffForHumans() }}</span>
                        </div>
                        <a href="{{ route('pengumuman.show', $p) }}" class="mt-1 block text-sm font-medium text-slate-900 transition-colors hover:text-[#0070E0] dark:text-white dark:hover:text-sky-400">{{ $p->title }}</a>
                        <p class="mt-0.5 line-clamp-2 text-xs text-slate-500">{{ $p->content }}</p>
                    </article>
                @empty
                    <p class="py-4 text-center text-xs text-slate-400">Belum ada pengumuman baru.</p>
                @endforelse
            </x-card>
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
                                backgroundColor: ['#0A84FF', '#f59e0b', '#38BDF8', '#64748b', '#e11d48'],
                                borderWidth: 2,
                                borderColor: isDark ? '#0f172a' : '#ffffff'
                            }]
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false, cutout: '66%',
                            plugins: { legend: { position: 'bottom', labels: { color: isDark ? '#94a3b8' : '#64748b', boxWidth: 10, font: { size: 11 } } } }
                        }
                    });
                }
            });
        </script>
    @endpush
</x-layouts.app>

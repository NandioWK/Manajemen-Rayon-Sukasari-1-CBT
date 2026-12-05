@pushOnce('head')
    @vite('resources/js/charts.js')
@endPushOnce

<x-layouts.app title="Dashboard Admin" :breadcrumbs="['Dashboard']">
    {{-- Atmospheric Sky-Glass Workspace Header --}}
    <section class="sky-dashboard-banner relative overflow-hidden rounded-[24px] px-5 py-5 sm:px-7 sm:py-6">
        <span class="font-editorial pointer-events-none select-none absolute -right-4 -bottom-6 hidden text-[5.5rem] font-light uppercase leading-none tracking-wider text-white/45 sm:block dark:text-sky-200/10" aria-hidden="true" translate="no">
            SUKASARI 1
        </span>
        <div class="relative z-10 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-[#0070E0] dark:text-sky-300">Panel Administrator</p>
                <h1 class="mt-0.5 text-xl font-semibold text-slate-900 sm:text-2xl dark:text-white">Dashboard Rayon Sukasari 1</h1>
                <p class="mt-1 text-xs text-slate-600 sm:text-sm dark:text-slate-300">
                    Ringkasan data siswa, piket 5R, kas, dan kedisiplinan · {{ now()->translatedFormat('l, d F Y') }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('admin.siswa.create') }}" class="sky-pill-primary inline-flex items-center gap-2 rounded-full py-1.5 pr-1.5 pl-4 text-xs font-medium text-white transition-transform hover:-translate-y-0.5">
                    <span>Tambah Siswa</span>
                    <span class="grid size-6 place-items-center rounded-full bg-white text-[#0070E0]">
                        <i data-lucide="chevron-right" class="size-3.5" aria-hidden="true"></i>
                    </span>
                </a>
                <a href="{{ route('admin.laporan.index') }}" class="inline-flex h-9 items-center gap-1.5 rounded-full bg-white/95 px-4 text-xs font-medium text-slate-700 shadow-xs transition-colors hover:bg-white dark:bg-slate-900/90 dark:text-slate-200 dark:hover:bg-slate-800">
                    <i data-lucide="file-text" class="size-3.5 text-[#0070E0] dark:text-sky-400" aria-hidden="true"></i>
                    <span>Pusat Laporan</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Ringkasan Angka Utama (1 strip menyatu, responsif 1 -> 2 -> 4 kolom) --}}
    <div class="grid grid-cols-1 divide-y divide-sky-100 overflow-hidden rounded-2xl border border-sky-200/70 bg-white/90 shadow-[0_10px_28px_-18px_rgba(18,52,88,0.16)] backdrop-blur-sm sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 lg:divide-x dark:divide-slate-800 dark:border-slate-800 dark:bg-slate-900/90">
        <a href="{{ route('admin.siswa.index') }}" class="group block p-4.5 transition-colors hover:bg-sky-50/55 sm:border-b sm:border-r sm:border-sky-100 lg:border-b-0 lg:border-r-0 dark:hover:bg-slate-800/50 dark:sm:border-slate-800">
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-medium text-slate-500">Siswa Aktif</p>
                <i data-lucide="arrow-up-right" class="size-3.5 text-slate-300 transition-colors group-hover:text-[#0070E0] dark:text-slate-600 dark:group-hover:text-sky-400" aria-hidden="true"></i>
            </div>
            <p class="mt-1.5 text-2xl font-semibold text-slate-900 dark:text-white tabular-nums">{{ $stats['siswa_aktif'] ?? 0 }}</p>
            <p class="mt-0.5 text-xs text-slate-400 tabular-nums">{{ $stats['guru'] ?? 1 }} guru pembimbing</p>
        </a>
        <a href="{{ route('admin.kas.index') }}" class="group block p-4.5 transition-colors hover:bg-sky-50/55 sm:border-b sm:border-sky-100 lg:border-b-0 dark:hover:bg-slate-800/50 dark:sm:border-slate-800">
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-medium text-slate-500">Saldo Kas Rayon</p>
                <i data-lucide="arrow-up-right" class="size-3.5 text-slate-300 transition-colors group-hover:text-[#0070E0] dark:text-slate-600 dark:group-hover:text-sky-400" aria-hidden="true"></i>
            </div>
            <p class="mt-1.5 text-2xl font-semibold text-slate-900 dark:text-white tabular-nums">Rp {{ number_format($stats['saldo_kas'] ?? 0, 0, ',', '.') }}</p>
            <p class="mt-0.5 text-xs text-slate-400">Lihat pembukuan kas</p>
        </a>
        <a href="{{ route('admin.piket.index') }}" class="group block p-4.5 transition-colors hover:bg-sky-50/55 sm:border-r sm:border-sky-100 lg:border-r-0 dark:hover:bg-slate-800/50 dark:sm:border-slate-800">
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-medium text-slate-500">Piket Belum Hari Ini</p>
                <i data-lucide="arrow-up-right" class="size-3.5 text-slate-300 transition-colors group-hover:text-[#0070E0] dark:text-slate-600 dark:group-hover:text-sky-400" aria-hidden="true"></i>
            </div>
            <p class="mt-1.5 text-2xl font-semibold text-slate-900 dark:text-white tabular-nums">{{ $stats['piket_belum_hari_ini'] ?? 0 }}</p>
            <p class="mt-0.5 text-xs text-slate-400">Pantau validasi 5R</p>
        </a>
        <a href="{{ route('admin.prestasi.index') }}" class="group block p-4.5 transition-colors hover:bg-sky-50/55 dark:hover:bg-slate-800/50">
            <div class="flex items-center justify-between gap-2">
                <p class="text-xs font-medium text-slate-500">Prestasi Terverifikasi</p>
                <i data-lucide="arrow-up-right" class="size-3.5 text-slate-300 transition-colors group-hover:text-[#0070E0] dark:text-slate-600 dark:group-hover:text-sky-400" aria-hidden="true"></i>
            </div>
            <p class="mt-1.5 text-2xl font-semibold text-slate-900 dark:text-white tabular-nums">{{ $stats['prestasi'] ?? 0 }}</p>
            <p class="mt-0.5 text-xs text-slate-400">Tampil di portal publik</p>
        </a>
    </div>

    {{-- Antrean Aktivasi Akun (hanya muncul bila ada pendaftar baru) --}}
    @if ($pending->isNotEmpty())
        <x-card title="Pendaftar Menunggu Aktivasi ({{ $pending->count() }})" :padding="false">
            <x-table>
                <x-slot:head>
                    <tr>
                        <th>Nama</th>
                        <th>Username / Email</th>
                        <th>Role</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </x-slot:head>
                @foreach ($pending as $u)
                    <tr>
                        <td class="whitespace-nowrap font-medium text-slate-900 dark:text-white">{{ $u->name }}</td>
                        <td class="text-xs text-slate-500"><span class="font-mono tabular-nums">{{ $u->username }}</span> · {{ $u->email }}</td>
                        <td class="whitespace-nowrap"><x-badge variant="warning">{{ $u->role->label() }}</x-badge></td>
                        <td class="whitespace-nowrap text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <form method="POST" action="{{ route('admin.users.activate', $u) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="rayon_id" value="{{ $u->rayon_id ?? $rayon?->id ?? 1 }}">
                                    <x-button type="submit" size="sm" variant="primary">Aktifkan</x-button>
                                </form>
                                <form method="POST" action="{{ route('admin.users.reject', $u) }}" data-confirm="Tolak pendaftaran {{ $u->name }}?" data-confirm-ok="Ya, tolak">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" size="sm" variant="outline">Tolak</x-button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-table>
        </x-card>
    @endif

    {{-- Grafik Ringkas Interaktif (2 kolom) --}}
    <div class="grid gap-6 lg:grid-cols-2">
        <div x-data="{ tab: 'absensi', pick(v) { this.tab = v; this.$nextTick(() => window.dispatchEvent(new Event('resize'))); } }"
             class="rounded-2xl border border-sky-200/70 bg-white/90 p-5 shadow-[0_10px_28px_-18px_rgba(18,52,88,0.16)] backdrop-blur-sm dark:border-slate-800 dark:bg-slate-900/90">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <div class="min-w-0">
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-white" x-text="tab === 'absensi' ? 'Kepatuhan Piket Mingguan' : 'Arus Kas 6 Bulan'"></h2>
                    <p class="text-xs text-slate-500" x-text="tab === 'absensi' ? 'Status piket minggu ini' : 'Pemasukan dan pengeluaran kas'"></p>
                </div>
                <div class="inline-flex rounded-full border border-sky-200/80 bg-[#EEF4F9] p-0.5 text-xs dark:border-slate-700 dark:bg-slate-800" role="tablist" aria-label="Pilih grafik operasional">
                    <button type="button" role="tab" @click="pick('absensi')" :aria-selected="(tab === 'absensi').toString()" :class="tab === 'absensi' ? 'bg-white text-[#0070E0] font-semibold shadow-2xs dark:bg-slate-700 dark:text-sky-300' : 'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'" class="rounded-full px-3 py-1 transition-colors">Piket</button>
                    <button type="button" role="tab" @click="pick('kas')" :aria-selected="(tab === 'kas').toString()" :class="tab === 'kas' ? 'bg-white text-[#0070E0] font-semibold shadow-2xs dark:bg-slate-700 dark:text-sky-300' : 'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'" class="rounded-full px-3 py-1 transition-colors">Kas</button>
                </div>
            </div>
            <div x-show="tab === 'absensi'" class="h-56 w-full"><canvas id="adminAbsensiChart"></canvas></div>
            <div x-show="tab === 'kas'" x-cloak class="h-56 w-full"><canvas id="adminKasChart"></canvas></div>
        </div>

        <div x-data="{ tab: 'jurusan', pick(v) { this.tab = v; this.$nextTick(() => window.dispatchEvent(new Event('resize'))); } }"
             class="rounded-2xl border border-sky-200/70 bg-white/90 p-5 shadow-[0_10px_28px_-18px_rgba(18,52,88,0.16)] backdrop-blur-sm dark:border-slate-800 dark:bg-slate-900/90">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <div class="min-w-0">
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-white" x-text="tab === 'jurusan' ? 'Sebaran Jurusan' : 'Distribusi Poin Siswa'"></h2>
                    <p class="text-xs text-slate-500" x-text="tab === 'jurusan' ? 'Jumlah siswa per kompetensi keahlian' : 'Kategori kedisiplinan rayon'"></p>
                </div>
                <div class="inline-flex rounded-full border border-sky-200/80 bg-[#EEF4F9] p-0.5 text-xs dark:border-slate-700 dark:bg-slate-800" role="tablist" aria-label="Pilih grafik siswa">
                    <button type="button" role="tab" @click="pick('jurusan')" :aria-selected="(tab === 'jurusan').toString()" :class="tab === 'jurusan' ? 'bg-white text-[#0070E0] font-semibold shadow-2xs dark:bg-slate-700 dark:text-sky-300' : 'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'" class="rounded-full px-3 py-1 transition-colors">Jurusan</button>
                    <button type="button" role="tab" @click="pick('poin')" :aria-selected="(tab === 'poin').toString()" :class="tab === 'poin' ? 'bg-white text-[#0070E0] font-semibold shadow-2xs dark:bg-slate-700 dark:text-sky-300' : 'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'" class="rounded-full px-3 py-1 transition-colors">Poin</button>
                </div>
            </div>
            <div x-show="tab === 'jurusan'" class="relative h-56 w-full"><canvas id="adminJurusanChart"></canvas></div>
            <div x-show="tab === 'poin'" x-cloak class="grid h-56 items-center gap-4 sm:grid-cols-2">
                <div class="relative h-48 w-full"><canvas id="adminPoinChart"></canvas></div>
                <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between rounded-xl border border-sky-100 bg-sky-50/40 px-3 py-2 dark:border-slate-800 dark:bg-slate-800/50">
                        <span class="text-slate-600 dark:text-slate-300">Baik (≥ 80)</span>
                        <strong class="text-emerald-700 dark:text-emerald-400 tabular-nums">{{ $poinChart['counts'][0] ?? 0 }}</strong>
                    </div>
                    <div class="flex items-center justify-between rounded-xl border border-sky-100 bg-sky-50/40 px-3 py-2 dark:border-slate-800 dark:bg-slate-800/50">
                        <span class="text-slate-600 dark:text-slate-300">Perhatian (50–79)</span>
                        <strong class="text-amber-700 dark:text-amber-400 tabular-nums">{{ $poinChart['counts'][1] ?? 0 }}</strong>
                    </div>
                    <div class="flex items-center justify-between rounded-xl border border-sky-100 bg-sky-50/40 px-3 py-2 dark:border-slate-800 dark:bg-slate-800/50">
                        <span class="text-slate-600 dark:text-slate-300">Kritis (&lt; 50)</span>
                        <strong class="text-rose-700 dark:text-rose-400 tabular-nums">{{ $poinChart['counts'][2] ?? 0 }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Daftar Siswa dengan Pencarian Cepat Instan --}}
    <section x-data="{ q: '' }" class="rounded-2xl border border-sky-200/70 bg-white/90 shadow-[0_10px_28px_-18px_rgba(18,52,88,0.16)] backdrop-blur-sm dark:border-slate-800 dark:bg-slate-900/90">
        <header class="flex flex-col gap-3 border-b border-slate-200/75 px-5 py-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-800">
            <div>
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Ringkasan Siswa Rayon</h2>
                <p class="mt-0.5 text-xs text-slate-500">Siswa dengan poin kedisiplinan tertinggi di rayon.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <div class="relative w-full sm:w-56">
                    <label for="admin-siswa-search" class="sr-only">Cari siswa di tabel</label>
                    <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-slate-400" aria-hidden="true"></i>
                    <input id="admin-siswa-search" type="search" x-model="q" autocomplete="off" placeholder="Cari nama atau NIS…"
                           class="block w-full rounded-full border border-sky-200/90 bg-white py-1.5 pl-8 pr-3.5 text-xs text-slate-900 placeholder:text-slate-400 focus:border-[#0A84FF] focus:outline-none focus:ring-2 focus:ring-[#0A84FF]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                </div>
                <x-button :href="route('admin.siswa.index')" variant="outline" size="sm">Lihat Semua</x-button>
            </div>
        </header>

        <x-table>
            <x-slot:head>
                <tr>
                    <th>Nama</th>
                    <th class="whitespace-nowrap">NIS</th>
                    <th class="whitespace-nowrap">Rombel</th>
                    <th class="whitespace-nowrap">Poin</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </x-slot:head>
            @forelse ($topSiswa->take(8) as $row)
                @php
                    $searchHaystack = strtolower($row->name.' '.$row->username.' '.($row->rombel?->nama ?? ''));
                @endphp
                <tr x-show="!q.trim() || @js($searchHaystack).includes(q.trim().toLowerCase())" class="transition-colors hover:bg-sky-50/50 dark:hover:bg-slate-800/40">
                    <td class="whitespace-nowrap font-medium text-slate-900 dark:text-white">{{ $row->name }}</td>
                    <td class="whitespace-nowrap font-mono text-xs text-slate-500 tabular-nums">{{ $row->username }}</td>
                    <td class="whitespace-nowrap text-xs text-slate-600 dark:text-slate-300">{{ $row->rombel?->nama ?? '-' }}</td>
                    <td class="whitespace-nowrap">
                        <x-badge :variant="$row->total_poin >= 80 ? 'success' : ($row->total_poin >= 50 ? 'warning' : 'danger')" class="tabular-nums">
                            {{ $row->total_poin }} poin
                        </x-badge>
                    </td>
                    <td class="whitespace-nowrap text-right">
                        <a href="{{ route('admin.siswa.show', $row) }}" class="text-xs font-medium text-[#0070E0] hover:underline dark:text-sky-400">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-8 text-center text-xs text-slate-400">Belum ada data siswa.</td>
                </tr>
            @endforelse
        </x-table>
    </section>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (!window.Chart) return;
                const isDark = document.documentElement.classList.contains('dark');
                const textColor = isDark ? '#94a3b8' : '#64748b';
                const gridColor = isDark ? 'rgba(148, 163, 184, 0.1)' : '#edf3f8';

                const absensiCtx = document.getElementById('adminAbsensiChart');
                if (absensiCtx) {
                    new window.Chart(absensiCtx, {
                        type: 'bar',
                        data: {
                            labels: ['Sudah Piket', 'Belum Piket', 'Tidak Piket'],
                            datasets: [{
                                label: 'Jumlah Siswa',
                                data: @json($piketChart['counts'] ?? [0, 0, 0]),
                                backgroundColor: ['#0A84FF', '#f59e0b', '#e11d48'],
                                borderRadius: 8,
                                maxBarThickness: 42
                            }]
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            scales: {
                                x: { grid: { display: false }, ticks: { color: textColor, font: { size: 11 } } },
                                y: { beginAtZero: true, ticks: { stepSize: 1, color: textColor, font: { size: 11 } }, grid: { color: gridColor } }
                            },
                            plugins: { legend: { display: false } }
                        }
                    });
                }

                const jurusanCtx = document.getElementById('adminJurusanChart');
                if (jurusanCtx) {
                    new window.Chart(jurusanCtx, {
                        type: 'doughnut',
                        data: {
                            labels: @json($jurusanChart['labels']),
                            datasets: [{
                                data: @json($jurusanChart['counts']),
                                backgroundColor: ['#0A84FF', '#38BDF8', '#0284C7', '#0D9488', '#16A34A', '#64748B', '#94A3B8'],
                                borderWidth: 2,
                                borderColor: isDark ? '#0f172a' : '#ffffff'
                            }]
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false, cutout: '66%',
                            plugins: { legend: { position: 'bottom', labels: { color: textColor, boxWidth: 10, font: { size: 11 } } } }
                        }
                    });
                }

                const kasCtx = document.getElementById('adminKasChart');
                if (kasCtx) {
                    new window.Chart(kasCtx, {
                        type: 'bar',
                        data: {
                            labels: @json($kasChart['labels']),
                            datasets: [
                                { label: 'Masuk (Rp)', data: @json($kasChart['masuk']), backgroundColor: '#0A84FF', borderRadius: 6 },
                                { label: 'Keluar (Rp)', data: @json($kasChart['keluar']), backgroundColor: '#94a3b8', borderRadius: 6 }
                            ]
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            scales: {
                                x: { grid: { display: false }, ticks: { color: textColor, font: { size: 11 } } },
                                y: {
                                    beginAtZero: true,
                                    ticks: { color: textColor, font: { size: 11 }, callback: (v) => 'Rp ' + (v >= 1000000 ? (v / 1000000).toFixed(1) + 'jt' : (v / 1000).toFixed(0) + 'rb') },
                                    grid: { color: gridColor }
                                }
                            },
                            plugins: { legend: { position: 'bottom', labels: { color: textColor, boxWidth: 10, font: { size: 11 } } } }
                        }
                    });
                }

                const poinCtx = document.getElementById('adminPoinChart');
                if (poinCtx) {
                    new window.Chart(poinCtx, {
                        type: 'doughnut',
                        data: {
                            labels: @json($poinChart['labels']),
                            datasets: [{
                                data: @json($poinChart['counts']),
                                backgroundColor: ['#16a34a', '#f59e0b', '#e11d48'],
                                borderWidth: 2,
                                borderColor: isDark ? '#0f172a' : '#ffffff'
                            }]
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false, cutout: '66%',
                            plugins: { legend: { display: false } }
                        }
                    });
                }
            });
        </script>
    @endpush
</x-layouts.app>

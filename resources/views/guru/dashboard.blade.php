@pushOnce('head')
    @vite('resources/js/charts.js')
@endPushOnce

<x-layouts.app title="Dashboard Guru Pembimbing" :breadcrumbs="['Dashboard']">
    {{-- Atmospheric Sky-Glass Workspace Header --}}
    <section class="sky-dashboard-banner relative overflow-hidden rounded-[24px] px-5 py-5 sm:px-7 sm:py-6">
        <span class="font-editorial pointer-events-none select-none absolute -right-4 -bottom-6 hidden text-[5.5rem] font-light uppercase leading-none tracking-wider text-white/45 sm:block dark:text-sky-200/10" aria-hidden="true" translate="no">
            SUKASARI 1
        </span>
        <div class="relative z-10 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-[#0070E0] dark:text-sky-300">Pembimbing Rayon</p>
                <h1 class="mt-0.5 text-xl font-semibold text-slate-900 sm:text-2xl dark:text-white">Dashboard Guru Pembimbing</h1>
                <p class="mt-1 text-xs text-slate-600 sm:text-sm dark:text-slate-300">
                    {{ $rayon ? 'Rayon '.$rayon->name.' · '.now()->translatedFormat('l, d F Y') : 'Akun belum dipasangkan ke rayon.' }}
                </p>
            </div>
            @if ($rayon)
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('guru.absensi.index') }}" class="sky-pill-primary inline-flex items-center gap-2 rounded-full py-1.5 pr-1.5 pl-4 text-xs font-medium text-white transition-transform hover:-translate-y-0.5">
                        <span>Input Absensi</span>
                        <span class="grid size-6 place-items-center rounded-full bg-white text-[#0070E0]">
                            <i data-lucide="chevron-right" class="size-3.5" aria-hidden="true"></i>
                        </span>
                    </a>
                    <a href="{{ route('guru.jurnal.create') }}" class="inline-flex h-9 items-center gap-1.5 rounded-full bg-white/95 px-4 text-xs font-medium text-slate-700 shadow-xs transition-colors hover:bg-white dark:bg-slate-900/90 dark:text-slate-200 dark:hover:bg-slate-800">
                        <i data-lucide="plus" class="size-3.5 text-[#0070E0] dark:text-sky-400" aria-hidden="true"></i>
                        <span>Catat Bimbingan</span>
                    </a>
                </div>
            @endif
        </div>
    </section>

    @if (! $rayon)
        <x-card>
            <x-empty-state icon="map-pin-off" title="Belum terhubung ke rayon"
                           description="Hubungi administrator agar akun Anda dipasangkan ke Rayon Sukasari 1." />
        </x-card>
    @else
        {{-- Ringkasan Angka Utama (1 strip menyatu, responsif 1 -> 2 -> 4 kolom) --}}
        <div class="grid grid-cols-1 divide-y divide-sky-100 overflow-hidden rounded-2xl border border-sky-200/70 bg-white/90 shadow-[0_10px_28px_-18px_rgba(18,52,88,0.16)] backdrop-blur-sm sm:grid-cols-2 sm:divide-y-0 lg:grid-cols-4 lg:divide-x dark:divide-slate-800 dark:border-slate-800 dark:bg-slate-900/90">
            <a href="{{ route('guru.piket.index') }}" class="group block p-4.5 transition-colors hover:bg-sky-50/55 sm:border-b sm:border-r sm:border-sky-100 lg:border-b-0 lg:border-r-0 dark:hover:bg-slate-800/50 dark:sm:border-slate-800">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-medium text-slate-500">Piket Belum Hari Ini</p>
                    <i data-lucide="arrow-up-right" class="size-3.5 text-slate-300 transition-colors group-hover:text-[#0070E0] dark:text-slate-600 dark:group-hover:text-sky-400" aria-hidden="true"></i>
                </div>
                <p class="mt-1.5 text-2xl font-semibold text-slate-900 dark:text-white tabular-nums">{{ $stats['piket_belum_hari_ini'] ?? 0 }}</p>
                <p class="mt-0.5 text-xs text-slate-400">Lihat rekap piket</p>
            </a>
            <a href="{{ route('guru.jurnal.index') }}" class="group block p-4.5 transition-colors hover:bg-sky-50/55 sm:border-b sm:border-sky-100 lg:border-b-0 dark:hover:bg-slate-800/50 dark:sm:border-slate-800">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-medium text-slate-500">Jurnal Bulan Ini</p>
                    <i data-lucide="arrow-up-right" class="size-3.5 text-slate-300 transition-colors group-hover:text-[#0070E0] dark:text-slate-600 dark:group-hover:text-sky-400" aria-hidden="true"></i>
                </div>
                <p class="mt-1.5 text-2xl font-semibold text-slate-900 dark:text-white tabular-nums">{{ $stats['jurnal_bulan'] ?? 0 }}</p>
                <p class="mt-0.5 text-xs text-slate-400">Sesi bimbingan</p>
            </a>
            <a href="{{ route('guru.aspirasi.index') }}" class="group block p-4.5 transition-colors hover:bg-sky-50/55 sm:border-r sm:border-sky-100 lg:border-r-0 dark:hover:bg-slate-800/50 dark:sm:border-slate-800">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-medium text-slate-500">Aspirasi Menunggu</p>
                    <i data-lucide="arrow-up-right" class="size-3.5 text-slate-300 transition-colors group-hover:text-[#0070E0] dark:text-slate-600 dark:group-hover:text-sky-400" aria-hidden="true"></i>
                </div>
                <p class="mt-1.5 text-2xl font-semibold text-slate-900 dark:text-white tabular-nums">{{ $stats['aspirasi_menunggu'] ?? 0 }}</p>
                <p class="mt-0.5 text-xs text-slate-400">Suara Sukasari</p>
            </a>
            <a href="{{ route('guru.kas.index') }}" class="group block p-4.5 transition-colors hover:bg-sky-50/55 dark:hover:bg-slate-800/50">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-medium text-slate-500">Saldo Kas Rayon</p>
                    <i data-lucide="arrow-up-right" class="size-3.5 text-slate-300 transition-colors group-hover:text-[#0070E0] dark:text-slate-600 dark:group-hover:text-sky-400" aria-hidden="true"></i>
                </div>
                <p class="mt-1.5 text-2xl font-semibold text-slate-900 dark:text-white tabular-nums">Rp {{ number_format($stats['saldo_kas'] ?? 0, 0, ',', '.') }}</p>
                <p class="mt-0.5 text-xs text-slate-400 tabular-nums">Poin kritis: {{ $stats['poin_kritis'] ?? 0 }} siswa</p>
            </a>
        </div>

        {{-- Pendaftar Siswa Menunggu Aktivasi --}}
        @if (($pending ?? collect())->isNotEmpty())
            <x-card title="Aktivasi Akun Siswa Baru ({{ $pending->count() }} Menunggu)" :padding="false">
                <x-table>
                    <x-slot:head>
                        <tr>
                            <th>Nama Siswa</th>
                            <th class="whitespace-nowrap">NIS / Username</th>
                            <th class="whitespace-nowrap">Waktu Daftar</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </x-slot:head>
                    @foreach ($pending as $u)
                        <tr>
                            <td class="whitespace-nowrap font-medium text-slate-900 dark:text-white">{{ $u->name }}</td>
                            <td class="whitespace-nowrap font-mono text-xs text-slate-500 tabular-nums">{{ $u->username }}</td>
                            <td class="whitespace-nowrap text-xs text-slate-500">{{ $u->created_at?->diffForHumans() }}</td>
                            <td class="whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <form method="POST" action="{{ route('guru.users.activate', $u) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="rayon_id" value="{{ $u->rayon_id ?? $rayon?->id ?? 1 }}">
                                        <x-button type="submit" size="sm" variant="primary">Aktifkan</x-button>
                                    </form>
                                    <form method="POST" action="{{ route('guru.users.reject', $u) }}" data-confirm="Tolak dan hapus pendaftaran {{ $u->name }}?" data-confirm-ok="Ya, tolak">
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

        <div class="grid gap-6 lg:grid-cols-3">
            {{-- Kolom Kiri (2/3): Jurnal Terbaru dengan Filter Status + Grafik Piket --}}
            <div class="space-y-6 lg:col-span-2">
                <section x-data="{ filter: 'semua' }" class="rounded-2xl border border-sky-200/70 bg-white/90 shadow-[0_10px_28px_-18px_rgba(18,52,88,0.16)] backdrop-blur-sm dark:border-slate-800 dark:bg-slate-900/90">
                    <header class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200/75 px-5 py-4 dark:border-slate-800">
                        <div>
                            <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Jurnal Bimbingan Terbaru</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Pantau sesi pendampingan siswa rayon.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <div class="inline-flex rounded-full border border-sky-200/80 bg-[#EEF4F9] p-0.5 text-xs dark:border-slate-700 dark:bg-slate-800" role="tablist" aria-label="Filter status jurnal">
                                <button type="button" role="tab" @click="filter = 'semua'" :aria-selected="(filter === 'semua').toString()" :class="filter === 'semua' ? 'bg-white text-[#0070E0] font-semibold shadow-2xs dark:bg-slate-700 dark:text-sky-300' : 'text-slate-500'" class="rounded-full px-2.5 py-1 transition-colors">Semua</button>
                                <button type="button" role="tab" @click="filter = 'proses'" :aria-selected="(filter === 'proses').toString()" :class="filter === 'proses' ? 'bg-white text-[#0070E0] font-semibold shadow-2xs dark:bg-slate-700 dark:text-sky-300' : 'text-slate-500'" class="rounded-full px-2.5 py-1 transition-colors">Proses</button>
                                <button type="button" role="tab" @click="filter = 'selesai'" :aria-selected="(filter === 'selesai').toString()" :class="filter === 'selesai' ? 'bg-white text-[#0070E0] font-semibold shadow-2xs dark:bg-slate-700 dark:text-sky-300' : 'text-slate-500'" class="rounded-full px-2.5 py-1 transition-colors">Selesai</button>
                            </div>
                            <x-button :href="route('guru.jurnal.index')" variant="outline" size="sm">Semua</x-button>
                        </div>
                    </header>

                    <x-table>
                        <x-slot:head>
                            <tr>
                                <th>Siswa</th>
                                <th>Topik</th>
                                <th class="whitespace-nowrap">Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </x-slot:head>
                        @forelse ($jurnalTerbaru as $j)
                            @php $statusKey = $j->status === 'selesai' ? 'selesai' : 'proses'; @endphp
                            <tr x-show="filter === 'semua' || filter === '{{ $statusKey }}'" class="transition-colors hover:bg-sky-50/50 dark:hover:bg-slate-800/40">
                                <td class="whitespace-nowrap">
                                    <p class="font-medium text-slate-900 dark:text-white">{{ $j->siswa?->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $j->siswa?->rombel?->nama ?? '-' }}</p>
                                </td>
                                <td class="min-w-[180px]">
                                    <p class="text-sm text-slate-800 dark:text-slate-200">{{ $j->topik }}</p>
                                    <p class="text-xs text-slate-400 tabular-nums">{{ $j->tanggal?->translatedFormat('d M Y') }}</p>
                                </td>
                                <td class="whitespace-nowrap">
                                    <x-badge :variant="$j->status === 'selesai' ? 'success' : 'warning'">
                                        {{ $j->status === 'selesai' ? 'Selesai' : 'Proses' }}
                                    </x-badge>
                                </td>
                                <td class="whitespace-nowrap text-right">
                                    <a href="{{ route('guru.jurnal.show', $j) }}" class="text-xs font-medium text-[#0070E0] hover:underline dark:text-sky-400">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-xs text-slate-400">Belum ada catatan bimbingan.</td>
                            </tr>
                        @endforelse
                    </x-table>
                </section>

                <div class="grid gap-6 md:grid-cols-2">
                    <x-card title="Rekap Piket Mingguan (Senin–Jumat)">
                        <div class="h-52 w-full">
                            <canvas id="guruAttendanceChart"></canvas>
                        </div>
                    </x-card>

                    <x-card title="Penyelesaian Piket">
                        <div class="relative h-52 w-full">
                            <canvas id="guruPiketChart"></canvas>
                        </div>
                    </x-card>
                </div>
            </div>

            {{-- Kolom Kanan (1/3): Siswa Perhatian Khusus + Status Poin --}}
            <div class="space-y-6">
                <x-card title="Siswa Perlu Perhatian" subtitle="Poin kedisiplinan di bawah 50">
                    @if ($kritis->isEmpty())
                        <p class="py-4 text-center text-xs text-slate-500">Tidak ada siswa dengan poin kritis.</p>
                    @else
                        <ul class="divide-y divide-slate-200/75 dark:divide-slate-800">
                            @foreach ($kritis as $s)
                                <li class="flex items-center justify-between gap-2 py-2.5 first:pt-0 last:pb-0">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-medium text-slate-900 dark:text-white">{{ $s->name }}</p>
                                        <p class="text-xs text-slate-500 tabular-nums">{{ $s->rombel?->nama ?? '-' }} · <span class="font-semibold text-rose-600">{{ $s->total_poin }} poin</span></p>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <a href="{{ $s->getWaLink() }}" target="_blank" rel="noopener noreferrer" class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-950/60 dark:text-emerald-400" aria-label="Hubungi {{ $s->name }} lewat WhatsApp">WA</a>
                                        <a href="{{ route('guru.jurnal.create', ['user_id' => $s->id]) }}" class="rounded-full bg-sky-50 px-2.5 py-1 text-xs font-medium text-[#0070E0] hover:bg-sky-100 dark:bg-sky-950/60 dark:text-sky-300">Bimbing</a>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </x-card>

                <x-card title="Distribusi Poin Siswa">
                    <div class="relative mb-4 h-36 w-full">
                        <canvas id="guruPoinChart"></canvas>
                    </div>
                    <div class="space-y-1.5 text-xs">
                        <div class="flex items-center justify-between py-1">
                            <span class="text-slate-600 dark:text-slate-400">Baik (≥ 80)</span>
                            <strong class="text-emerald-700 dark:text-emerald-400 tabular-nums">{{ $poinChart['counts'][0] ?? 0 }}</strong>
                        </div>
                        <div class="flex items-center justify-between border-t border-slate-100 py-1 dark:border-slate-800">
                            <span class="text-slate-600 dark:text-slate-400">Perhatian (50–79)</span>
                            <strong class="text-amber-700 dark:text-amber-400 tabular-nums">{{ $poinChart['counts'][1] ?? 0 }}</strong>
                        </div>
                        <div class="flex items-center justify-between border-t border-slate-100 py-1 dark:border-slate-800">
                            <span class="text-slate-600 dark:text-slate-400">Kritis (&lt; 50)</span>
                            <strong class="text-rose-700 dark:text-rose-400 tabular-nums">{{ $poinChart['counts'][2] ?? 0 }}</strong>
                        </div>
                    </div>
                </x-card>
            </div>
        </div>
    @endif

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (!window.Chart) return;
                const isDark = document.documentElement.classList.contains('dark');
                const textColor = isDark ? '#94a3b8' : '#64748b';
                const gridColor = isDark ? 'rgba(148, 163, 184, 0.1)' : '#edf3f8';

                const attCtx = document.getElementById('guruAttendanceChart');
                if (attCtx) {
                    new window.Chart(attCtx, {
                        type: 'bar',
                        data: {
                            labels: @json($attendanceTrend['labels']),
                            datasets: [
                                { label: 'Sudah Piket', data: @json($attendanceTrend['hadir']), backgroundColor: '#0A84FF', borderRadius: 6 },
                                { label: 'Belum Piket', data: @json($attendanceTrend['terlambat']), backgroundColor: '#f59e0b', borderRadius: 6 },
                                { label: 'Tidak Piket', data: @json($attendanceTrend['alpa']), backgroundColor: '#e11d48', borderRadius: 6 }
                            ]
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            scales: {
                                x: { stacked: true, grid: { display: false }, ticks: { color: textColor, font: { size: 11 } } },
                                y: { stacked: true, beginAtZero: true, ticks: { stepSize: 5, color: textColor, font: { size: 11 } }, grid: { color: gridColor } }
                            },
                            plugins: { legend: { position: 'bottom', labels: { color: textColor, boxWidth: 10, font: { size: 11 } } } }
                        }
                    });
                }

                const piketCtx = document.getElementById('guruPiketChart');
                if (piketCtx) {
                    new window.Chart(piketCtx, {
                        type: 'doughnut',
                        data: {
                            labels: @json($piketChart['labels']),
                            datasets: [{
                                data: @json($piketChart['counts']),
                                backgroundColor: ['#0A84FF', '#f59e0b', '#e11d48'],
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

                const poinCtx = document.getElementById('guruPoinChart');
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

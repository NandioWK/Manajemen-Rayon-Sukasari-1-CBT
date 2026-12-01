@props([
    'jurusanDistribution' => null,
    'bkkUrl' => null,
])

@php
    $chartId = 'sidebarJurusanChart_' . uniqid();
    $items = $jurusanDistribution['items'] ?? collect();
    $totalSiswa = $jurusanDistribution['total_siswa'] ?? 0;
    $chart = $jurusanDistribution['chart'] ?? ['labels' => [], 'counts' => [], 'colors' => []];
    $bkkHref = $bkkUrl ?? ('https://wa.me/' . preg_replace('/[^0-9]/', '', (string) config('sukasari.bkk_whatsapp', '6281998964210')) . '?text=' . rawurlencode('Halo BKK SMK Wikrama Bogor, saya tertarik menjalin kemitraan PKL / rekrutmen lulusan Rayon Sukasari 1.'));
@endphp

@if ($jurusanDistribution && $totalSiswa > 0)
    @pushOnce('head')
        @vite('resources/js/charts.js')
    @endPushOnce
@endif

<aside class="space-y-6">
    {{-- Sebaran Jurusan Card --}}
    @if ($jurusanDistribution)
        <div class="card-interactive reveal-on-scroll rounded-3xl border border-slate-200/80 bg-white p-6 shadow-xs dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#4C5DF1] dark:text-indigo-400">Statistik Keahlian</span>
                    <h3 class="font-display text-base font-extrabold text-slate-900 dark:text-white">Sebaran Jurusan</h3>
                </div>
                <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-[11px] font-bold text-[#4C5DF1] dark:bg-indigo-950 dark:text-indigo-300"
                      x-data="countUp({{ (int) $totalSiswa }}, ' Siswa')" x-text="display">
                    {{ $totalSiswa }} Siswa
                </span>
            </div>

            @if ($totalSiswa > 0)
                <div class="relative mx-auto mb-5 h-44 w-44">
                    <canvas id="{{ $chartId }}"></canvas>
                </div>
            @endif

            <div class="space-y-3">
                @foreach ($items as $j)
                    <div class="group">
                        <div class="flex items-center justify-between text-xs mb-1">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="size-2.5 shrink-0 rounded-full transition-transform group-hover:scale-125" style="background-color: {{ $j['warna'] }}"></span>
                                <span class="font-bold text-slate-800 dark:text-slate-200">{{ $j['kode'] }}</span>
                                <span class="truncate text-slate-400">{{ $j['nama'] }}</span>
                            </div>
                            <span class="shrink-0 font-semibold text-slate-600 dark:text-slate-300">
                                {{ $j['siswa_count'] }} <span class="text-slate-400">({{ $j['persentase'] }}%)</span>
                            </span>
                        </div>
                        <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                            <div class="h-full rounded-full transition-all duration-700"
                                 style="width: {{ $j['siswa_count'] > 0 ? max($j['persentase'], 4) : 0 }}%; background-color: {{ $j['warna'] }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Kemitraan BKK Card --}}
    <div class="reveal-on-scroll relative overflow-hidden rounded-3xl hire-banner-gradient p-6 text-white shadow-lg shadow-indigo-500/20 transition-transform duration-300 hover:-translate-y-1">
        <div class="pointer-events-none absolute -right-10 -top-10 size-36 rounded-full bg-white/10"></div>
        <div class="pointer-events-none absolute -bottom-10 -left-10 size-28 rounded-full bg-indigo-300/15"></div>
        <div class="relative">
            <div class="inline-flex items-center gap-1.5 rounded-full bg-white/20 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-white backdrop-blur-xs">
                <i data-lucide="handshake" class="size-3.5"></i>
                <span>Kemitraan BKK</span>
            </div>
            <h3 class="font-display mt-3 text-lg font-extrabold leading-snug text-white">
                PKL &amp; Rekrutmen Industri
            </h3>
            <p class="mt-2 text-xs leading-relaxed text-indigo-100">
                Perusahaan atau instansi dapat mengajukan kerja sama Praktik Kerja Lapangan (PKL) maupun rekrutmen alumni Sukasari 1 langsung melalui BKK SMK Wikrama.
            </p>
            <a href="{{ $bkkHref }}"
               target="_blank"
               rel="noopener noreferrer"
               class="btn-shimmer mt-5 inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-white px-4 py-2.5 text-xs font-black text-[#4C5DF1] shadow-sm transition hover:bg-indigo-50 active:scale-[0.98]">
                <i data-lucide="message-circle" class="size-4"></i>
                <span>Hubungi BKK via WhatsApp</span>
            </a>
        </div>
    </div>
</aside>

@if ($jurusanDistribution && $totalSiswa > 0)
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const canvas = document.getElementById(@json($chartId));
                if (!canvas || !window.Chart) return;

                new window.Chart(canvas, {
                    type: 'doughnut',
                    data: {
                        labels: @json($chart['labels']),
                        datasets: [{
                            data: @json($chart['counts']),
                            backgroundColor: @json($chart['colors']),
                            borderWidth: 2,
                            borderColor: document.documentElement.classList.contains('dark') ? '#0f172a' : '#ffffff',
                            hoverOffset: 4,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '66%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => `${ctx.label}: ${ctx.raw} siswa`
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endpush
@endif

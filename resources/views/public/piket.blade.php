<x-layouts.public title="Jadwal Piket 5R" :rayon="$rayon" :bkkUrl="$bkkUrl">
    <x-public-hero
        badge="Kebersihan & Budaya 5R"
        icon="spray-can"
        title="Jadwal Piket Rayon Sukasari 1"
        :description="'Pembagian tugas piket harian Senin–Jumat berdasarkan area tanggung jawab 5R (Ringkas, Rapi, Resik, Rawat, Rajin). Laporkan kegiatan piket paling lambat pukul ' . config('sukasari.batas_jam', '07:00') . ' WIB.'">
        <x-slot:stats>
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4" data-stagger>
                <div class="card-interactive rounded-2xl border border-slate-200 bg-[#F8FAFE] p-4 dark:border-slate-800 dark:bg-slate-950/60">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Petugas</span>
                    <p class="font-display mt-1 text-2xl font-extrabold text-slate-900 dark:text-white"
                       x-data="countUp({{ (int) $stats['total'] }})" x-text="display">{{ $stats['total'] }}</p>
                </div>
                <div class="card-interactive rounded-2xl border border-emerald-200/80 bg-emerald-50/50 p-4 dark:border-emerald-950 dark:bg-emerald-950/20">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-300">Sudah Piket</span>
                    <p class="font-display mt-1 text-2xl font-extrabold text-emerald-700 dark:text-emerald-300"
                       x-data="countUp({{ (int) $stats['approved'] }})" x-text="display">{{ $stats['approved'] }}</p>
                </div>
                <div class="card-interactive rounded-2xl border border-rose-200/80 bg-rose-50/50 p-4 dark:border-rose-950 dark:bg-rose-950/20">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-rose-700 dark:text-rose-300">Belum / Tidak Piket</span>
                    <p class="font-display mt-1 text-2xl font-extrabold text-rose-700 dark:text-rose-300"
                       x-data="countUp({{ (int) $stats['belum'] }})" x-text="display">{{ $stats['belum'] }}</p>
                </div>
                <div class="card-interactive rounded-2xl border border-slate-200 bg-[#F8FAFE] p-4 dark:border-slate-800 dark:bg-slate-950/60">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Area Piket 5R</span>
                    <p class="font-display mt-1 text-2xl font-extrabold text-slate-900 dark:text-white"
                       x-data="countUp({{ (int) $stats['areaCount'] }})" x-text="display">{{ $stats['areaCount'] }}</p>
                </div>
            </div>
        </x-slot:stats>
    </x-public-hero>

    <section class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
            {{-- Rekap Hari Ini: Siapa yang Belum / Tidak Piket --}}
            @if ($hariIniName && $tidakPiketHariIni->isNotEmpty())
                <div class="reveal-on-scroll rounded-[24px] border border-rose-200/80 bg-rose-50/60 p-5 dark:border-rose-900/50 dark:bg-rose-950/20">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <div class="flex items-center gap-2.5">
                            <span class="grid size-8 place-items-center rounded-xl bg-rose-600 text-white shadow-sm shadow-rose-500/30">
                                <i data-lucide="alert-circle" class="size-4"></i>
                            </span>
                            <div>
                                <h2 class="font-display text-sm font-extrabold text-rose-900 dark:text-rose-200">
                                    Rekap Hari Ini ({{ $hariIniName }}): Belum / Tidak Piket
                                </h2>
                                <p class="text-xs text-rose-700/80 dark:text-rose-300/80">Daftar petugas piket hari ini yang belum melaporkan aktivitas 5R.</p>
                            </div>
                        </div>
                        <span class="rounded-full bg-rose-600 px-3 py-1 text-xs font-bold text-white">{{ $tidakPiketHariIni->count() }} Siswa</span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($tidakPiketHariIni as $tp)
                            <div class="inline-flex items-center gap-2 rounded-xl border border-rose-200 bg-white px-3 py-1.5 text-xs shadow-2xs transition hover:-translate-y-0.5 dark:border-rose-900 dark:bg-slate-900">
                                <span class="font-bold text-slate-900 dark:text-white">{{ $tp->user?->name ?? '—' }}</span>
                                <span class="text-slate-400">·</span>
                                <span class="text-rose-600 dark:text-rose-400 font-medium">{{ $tp->area?->nama ?? 'Area Rayon' }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Filter Bar --}}
            <div class="reveal-on-scroll rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs dark:border-slate-800 dark:bg-slate-900">
                <form method="GET" action="{{ route('public.piket') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <label for="week" class="sr-only">Minggu</label>
                        <select id="week" name="week" onchange="this.form.submit()"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-800 transition focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            @forelse ($weeks as $w)
                                <option value="{{ $w }}" @selected($selectedWeek === $w)>
                                    Minggu {{ \Carbon\Carbon::parse($w)->translatedFormat('d M Y') }}
                                </option>
                            @empty
                                <option value="">Belum ada jadwal mingguan</option>
                            @endforelse
                        </select>
                    </div>

                    <div>
                        <label for="day" class="sr-only">Hari</label>
                        <select id="day" name="day" onchange="this.form.submit()"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-800 transition focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">Semua Hari (Senin–Jumat)</option>
                            @foreach ($allDays as $h)
                                <option value="{{ $h->value }}" @selected($selectedDay === $h->value)>{{ $h->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="area_id" class="sr-only">Area Piket</label>
                        <select id="area_id" name="area_id" onchange="this.form.submit()"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-800 transition focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">Semua Area Piket</option>
                            @foreach ($areas as $area)
                                <option value="{{ $area->id }}" @selected((int) $selectedAreaId === $area->id)>{{ $area->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        @if ($selectedDay || $selectedAreaId)
                            <a href="{{ route('public.piket', ['week' => $selectedWeek]) }}"
                               class="inline-flex w-full sm:w-auto items-center justify-center gap-1.5 rounded-xl border border-slate-300 px-4 py-2.5 text-xs font-bold text-slate-600 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300">
                                <i data-lucide="rotate-ccw" class="size-3.5"></i>
                                <span>Reset Filter</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="btn-shimmer inline-flex w-full sm:w-auto items-center justify-center gap-1.5 rounded-xl bg-[#4C5DF1] px-4 py-2.5 text-xs font-bold text-white shadow-sm shadow-indigo-500/25 transition hover:bg-indigo-600 active:scale-95">
                                <i data-lucide="clipboard-check" class="size-3.5"></i>
                                <span>Lapor Kegiatan Piket</span>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Grid Kartu Senin–Jumat --}}
            @if (collect($jadwalByDay)->flatten()->isEmpty())
                <div class="reveal-scale rounded-3xl border border-slate-200 bg-white p-12 text-center dark:border-slate-800 dark:bg-slate-900">
                    <div class="mx-auto grid size-12 place-items-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800">
                        <i data-lucide="calendar-x" class="size-6"></i>
                    </div>
                    <h3 class="font-display mt-4 text-base font-bold text-slate-900 dark:text-white">Belum ada jadwal piket yang ditampilkan</h3>
                    <p class="mt-1 text-xs text-slate-500">Jadwal piket mingguan belum dibuat oleh Pembimbing atau tidak cocok dengan filter yang dipilih.</p>
                </div>
            @else
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3" data-stagger>
                    @foreach ($jadwalByDay as $dayName => $items)
                        @php $isTodayCard = $hariIniName && strcasecmp($hariIniName, $dayName) === 0; @endphp
                        <div @class([
                            'card-interactive flex flex-col rounded-[26px] border bg-white shadow-2xs dark:bg-slate-900 overflow-hidden',
                            'border-[#FF5500]/70 ring-2 ring-[#FF5500]/15 dark:border-[#FF5500]/60' => $isTodayCard,
                            'border-slate-200/90 dark:border-slate-800' => ! $isTodayCard,
                        ])>
                            <div @class([
                                'flex items-center justify-between border-b px-5 py-4',
                                'border-orange-100 bg-orange-50/50 dark:border-orange-950/50 dark:bg-orange-950/20' => $isTodayCard,
                                'border-slate-100 bg-[#F8FAFE] dark:border-slate-800 dark:bg-slate-950/60' => ! $isTodayCard,
                            ])>
                                <div class="flex items-center gap-2.5">
                                    <span @class([
                                        'grid size-8 place-items-center rounded-xl font-display text-xs font-extrabold text-white shadow-sm',
                                        'bg-[#FF5500] shadow-orange-500/25' => $isTodayCard,
                                        'bg-[#4C5DF1] shadow-indigo-500/25' => ! $isTodayCard,
                                    ])>
                                        {{ strtoupper(substr($dayName, 0, 2)) }}
                                    </span>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h2 class="font-display text-base font-extrabold text-slate-900 dark:text-white">{{ $dayName }}</h2>
                                            @if ($isTodayCard)
                                                <span class="inline-flex items-center gap-1 rounded-full bg-[#FF5500] px-2 py-0.5 text-[9px] font-black uppercase text-white">
                                                    <span class="size-1.5 rounded-full bg-white animate-pulse"></span> Hari Ini
                                                </span>
                                            @endif
                                        </div>
                                        @if ($selectedWeek)
                                            @php
                                                $dayIdx = array_search($dayName, array_map(fn($c) => $c->value, $allDays), true);
                                                $tgl = \Carbon\Carbon::parse($selectedWeek)->addDays($dayIdx === false ? 0 : $dayIdx);
                                            @endphp
                                            <span class="block text-[11px] text-slate-400">{{ $tgl->translatedFormat('d M Y') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <span class="rounded-full bg-white px-2.5 py-0.5 text-[11px] font-bold text-[#4C5DF1] shadow-2xs dark:bg-slate-800 dark:text-indigo-300">
                                    {{ $items->count() }} Petugas
                                </span>
                            </div>

                            <div class="flex-1 divide-y divide-slate-100 p-4 dark:divide-slate-800">
                                @forelse ($items as $piket)
                                    @php
                                        $stVal = $piket->status?->value ?? (int) $piket->status;
                                        if ($stVal === 1) {
                                            $badge = ['Sudah Piket', 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300'];
                                        } elseif ($stVal === 2) {
                                            $badge = ['Tidak Piket', 'bg-rose-50 text-rose-700 dark:bg-rose-950 dark:text-rose-300'];
                                        } else {
                                            $badge = ['Belum Piket', 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400'];
                                        }
                                    @endphp
                                    <div class="flex items-center justify-between gap-3 py-3 first:pt-1 last:pb-1 transition-colors hover:bg-slate-50/70 dark:hover:bg-slate-800/40 rounded-xl px-1.5">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="grid size-9 shrink-0 place-items-center rounded-xl bg-indigo-50 text-xs font-bold text-[#4C5DF1] dark:bg-indigo-950 dark:text-indigo-300">
                                                {{ $piket->user?->initials ?? strtoupper(substr($piket->user?->name ?? '?', 0, 1)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="truncate text-xs font-bold text-slate-900 dark:text-white">{{ $piket->user?->name ?? '—' }}</p>
                                                <div class="mt-0.5 flex items-center gap-1.5 text-[11px] text-slate-500">
                                                    <span class="truncate">{{ $piket->area?->nama ?? 'Area Rayon' }}</span>
                                                    @if ($piket->user?->rombel)
                                                        <span>·</span>
                                                        <span class="shrink-0 font-medium text-[#4C5DF1]">{{ $piket->user->rombel->nama }}</span>
                                                    @endif
                                                </div>
                                                @if ($stVal === 1 && $piket->ringkasan_kegiatan !== '—')
                                                    <p class="mt-0.5 truncate text-[10px] text-emerald-600 dark:text-emerald-400">{{ $piket->ringkasan_kegiatan }}</p>
                                                @endif
                                            </div>
                                        </div>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $badge[1] }}">
                                            {{ $badge[0] }}
                                        </span>
                                    </div>
                                @empty
                                    <div class="py-6 text-center text-xs text-slate-400">Tidak ada petugas pada hari ini.</div>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Daftar Area Piket 5R --}}
            @if ($areas->isNotEmpty())
                <div class="reveal-on-scroll rounded-[28px] border border-slate-200/90 bg-white p-6 sm:p-8 dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="font-display text-lg font-extrabold text-slate-900 dark:text-white mb-4">Zona Area Kebersihan 5R</h2>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3" data-stagger>
                        @foreach ($areas as $area)
                            <div class="group rounded-2xl border border-slate-100 bg-[#F8FAFE] p-4 transition-all duration-200 hover:-translate-y-0.5 hover:border-indigo-300 dark:border-slate-800 dark:bg-slate-950/60">
                                <div class="flex items-center gap-2">
                                    <span class="grid size-7 place-items-center rounded-lg bg-indigo-100 text-[#4C5DF1] transition-transform group-hover:scale-110 dark:bg-indigo-950 dark:text-indigo-300">
                                        <i data-lucide="map-pin" class="size-3.5"></i>
                                    </span>
                                    <h3 class="font-display text-sm font-bold text-slate-900 dark:text-white">{{ $area->nama }}</h3>
                                </div>
                                <p class="mt-2 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                                    {{ $area->deskripsi ?? 'Menjaga kebersihan, kerapian, dan kenyamanan area rayon sebelum jam belajar dimulai.' }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>

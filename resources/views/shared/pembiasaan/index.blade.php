@php
    $isAdmin = auth()->user()->isAdmin();
    $prefix = $isAdmin ? 'admin' : 'guru';
@endphp

<x-layouts.app title="Monitoring Pembiasaan Karakter & Ibadah Rayon" :breadcrumbs="['Kegiatan Harian' => null, 'Monitoring Amaliah']">
    <x-slot:header>
        <div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-bold text-teal-700 dark:bg-teal-950/60 dark:text-teal-300">
                <i data-lucide="sparkles" class="size-3.5"></i>
                <span>Pembinaan Karakter &amp; Akhlaqul Karimah Sukasari 1</span>
            </span>
            <h1 class="font-display mt-2 text-2xl font-extrabold text-brand dark:text-white">Monitoring Pembiasaan Karakter &amp; Ibadah</h1>
            <p class="text-sm text-slate-500">Pantau konsistensi sholat fardhu, tadarus/literasi, dan pola hidup sehat olahraga seluruh siswa Rayon Sukasari 1.</p>
        </div>
    </x-slot:header>

    {{-- Filter Tanggal & Ringkasan Metrik --}}
    <div class="grid gap-6 lg:grid-cols-4 mb-6">
        <x-card class="lg:col-span-1">
            <form method="GET" action="{{ route($prefix . '.pembiasaan.index') }}" class="space-y-3">
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Pilih Tanggal</label>
                <input type="date" name="tanggal" value="{{ $selectedDate->toDateString() }}" max="{{ date('Y-m-d') }}"
                       class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-800 focus:border-teal-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <x-button type="submit" size="sm" class="w-full" icon="calendar">Muat Data</x-button>
            </form>
        </x-card>

        <div class="lg:col-span-3 grid gap-4 sm:grid-cols-4">
            <x-stat-card label="Pengisian Hari Ini" :value="$stats['total_mengisi'] . ' / ' . $stats['total_siswa']" icon="users" tone="brand" :hint="$stats['persen_isi'] . '% siswa mengisi'" />
            <x-stat-card label="Rata-rata Skor Rayon" :value="$stats['rata_skor'] . '%'" icon="award" tone="primary" hint="Kepatuhan karakter" />
            <x-stat-card label="Olahraga Sehat (Keyakinan 02)" :value="$stats['olahraga_pct'] . '%'" icon="activity" tone="success" hint="Pola hidup bugar" />
            <x-stat-card label="Tadarus / Literasi" :value="$stats['tadarus_pct'] . '%'" icon="book-open" tone="accent" hint="Amaliah membaca" />
        </div>
    </div>

    {{-- Tabel Monitoring Pembiasaan Siswa --}}
    <x-card>
        <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="font-bold text-slate-900 dark:text-white">Data Pembiasaan Siswa Rayon Sukasari 1</h3>
                <p class="text-xs text-slate-500">Tanggal: {{ $selectedDate->translatedFormat('l, d F Y') }}</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-400 dark:border-slate-800">
                        <th class="pb-3 font-bold">Nama Siswa</th>
                        <th class="pb-3 font-bold">Rombel</th>
                        <th class="pb-3 font-bold text-center">Status</th>
                        <th class="pb-3 font-bold text-center">Skor</th>
                        <th class="pb-3 font-bold">Rincian Ibadah &amp; Karakter</th>
                        <th class="pb-3 font-bold">Kebaikan Hari Ini</th>
                        <th class="pb-3 font-bold text-right">Apresiasi Pembimbing</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach ($siswaRayon as $siswa)
                        @php
                            $log = $logs->get($siswa->id);
                        @endphp
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40" x-data="{ openCatatan: false }">
                            <td class="py-3.5 font-bold text-slate-900 dark:text-white">
                                {{ $siswa->name }}
                            </td>
                            <td class="py-3.5 text-slate-500">
                                {{ $siswa->rombel?->nama ?? 'Sukasari 1' }}
                            </td>
                            <td class="py-3.5 text-center">
                                @if ($log)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">
                                        <i data-lucide="check" class="size-3"></i> Mengisi
                                    </span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-400 dark:bg-slate-800">
                                        Belum
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 text-center">
                                @if ($log)
                                    <span class="rounded-lg px-2 py-0.5 font-extrabold border {{ $log->skorBadgeClass() }}">
                                        {{ $log->skor_kepatuhan }}%
                                    </span>
                                @else
                                    <span class="text-slate-300 dark:text-slate-600">—</span>
                                @endif
                            </td>
                            <td class="py-3.5">
                                @if ($log)
                                    <div class="flex flex-wrap items-center gap-1">
                                        <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                            {{ count($log->sholat_fardhu ?? []) }}/5 Sholat
                                        </span>
                                        @if ($log->sholat_dhuha)
                                            <span class="rounded bg-amber-50 px-1.5 py-0.5 text-[10px] font-bold text-amber-700 dark:bg-amber-950 dark:text-amber-300">Dhuha</span>
                                        @endif
                                        @if ($log->tadarus_literasi)
                                            <span class="rounded bg-blue-50 px-1.5 py-0.5 text-[10px] font-bold text-blue-700 dark:bg-blue-950 dark:text-blue-300">Literasi</span>
                                        @endif
                                        @if ($log->olahraga_sehat)
                                            <span class="rounded bg-emerald-50 px-1.5 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">Olahraga</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-slate-400 text-[11px]">Belum input</span>
                                @endif
                            </td>
                            <td class="py-3.5 text-slate-600 dark:text-slate-400 max-w-xs truncate">
                                {{ $log?->kebaikan_harian ?: '—' }}
                            </td>
                            <td class="py-3.5 text-right">
                                @if ($log)
                                    <div class="inline-block text-right">
                                        @if ($log->catatan_guru)
                                            <span class="block text-[11px] text-teal-600 font-semibold truncate max-w-[150px]" title="{{ $log->catatan_guru }}">
                                                "{{ $log->catatan_guru }}"
                                            </span>
                                        @endif
                                        <button type="button" @click="openCatatan = !openCatatan"
                                                class="mt-1 text-[11px] font-bold text-teal-600 hover:underline">
                                            <span x-text="openCatatan ? 'Batal' : '{{ $log->catatan_guru ? 'Ubah Catatan' : '+ Catatan Pembina' }}'"></span>
                                        </button>

                                        <div x-show="openCatatan" x-cloak class="mt-2 text-left">
                                            <form method="POST" action="{{ route($prefix . '.pembiasaan.catatan', $log) }}" class="flex gap-1.5">
                                                @csrf
                                                @method('PATCH')
                                                <input type="text" name="catatan_guru" value="{{ $log->catatan_guru }}" placeholder="Beri apresiasi / evaluasi..."
                                                       class="w-48 rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs dark:border-slate-700 dark:bg-slate-800">
                                                <x-button type="submit" size="sm">Kirim</x-button>
                                            </form>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-slate-300 dark:text-slate-600">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>
</x-layouts.app>


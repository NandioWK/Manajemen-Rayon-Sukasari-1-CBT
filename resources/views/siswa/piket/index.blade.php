<x-layouts.app title="Piket Saya" :breadcrumbs="['Piket 5R']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Piket 5R Saya</h1>
            <p class="text-sm text-slate-500">Catat kegiatan kebersihan 5R yang sudah dilakukan pada hari jadwal piket Anda (sebelum pukul {{ config('sukasari.batas_jam') }} WIB).</p>
        </div>
    </x-slot:header>

    @forelse ($minggu as $j)
        @php
            $sudahDilaporkan = $j->status->value === 1;
            $ditolak = $j->status->value === 2;
            $bolehInput = ! $ditolak && ! $j->tanggal->isFuture() && ! ($sudahDilaporkan && $j->verified_by !== null);
            $isTerlambat = $j->is_terlambat;
            $selectedTugas = old('tugas_selesai', $j->tugas_selesai ?? []);
        @endphp
        <x-card :title="'Piket '.$j->day->value.', '.$j->tanggal->translatedFormat('d F Y')" :subtitle="'Area Tugas: '.($j->area?->nama ?? '—')">
            <x-slot:actions>
                <x-badge :variant="$j->status->badge()">{{ $j->status->label() }}</x-badge>
            </x-slot:actions>

            <div class="grid gap-6 md:grid-cols-2">
                {{-- Ringkasan status & apa yang sudah dilakukan --}}
                <div class="flex flex-col justify-between rounded-2xl border border-slate-100 bg-slate-50/70 p-4 dark:border-slate-800 dark:bg-slate-800/40">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Status &amp; Aktivitas Tercatat</p>

                        @if ($sudahDilaporkan)
                            <div class="mb-3 inline-flex items-center gap-2 rounded-xl bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                <i data-lucide="circle-check" class="size-4"></i>
                                <span>Sudah Piket {{ $j->upload_time ? '· Dilaporkan '.$j->upload_time->format('d/m/Y H:i') : '' }}</span>
                            </div>

                            @if ($isTerlambat)
                                <p class="mb-2 text-xs font-semibold text-amber-600">Dilaporkan lewat pukul {{ config('sukasari.batas_jam') }} WIB</p>
                            @endif

                            @if (! empty($j->tugas_selesai))
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    @foreach ($j->tugas_selesai as $item)
                                        <span class="inline-flex items-center gap-1 rounded-lg bg-white px-2.5 py-1 text-xs font-medium text-slate-700 shadow-2xs dark:bg-slate-900 dark:text-slate-200">
                                            <i data-lucide="check" class="size-3.5 text-emerald-500"></i>
                                            {{ $item }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            @if ($j->catatan_kegiatan)
                                <div class="mt-3 rounded-xl bg-white p-3 text-xs text-slate-600 dark:bg-slate-900 dark:text-slate-300">
                                    <span class="block font-semibold text-slate-400 mb-0.5">Catatan tambahan:</span>
                                    {{ $j->catatan_kegiatan }}
                                </div>
                            @endif
                        @elseif ($ditolak)
                            <x-alert variant="danger" :dismissible="false">
                                Tercatat Tidak Piket{{ $j->reject_reason ? ': '.$j->reject_reason : '.' }}
                            </x-alert>
                        @else
                            <div class="py-6 text-center text-slate-400">
                                <i data-lucide="clipboard-list" class="mx-auto mb-2 size-8 text-slate-300"></i>
                                <p class="text-sm font-semibold text-slate-600 dark:text-slate-300">Belum ada catatan piket</p>
                                <p class="mt-1 text-xs">Pilih checklist tugas atau tulis apa saja yang sudah kamu kerjakan di samping.</p>
                            </div>
                        @endif
                    </div>

                    @if ($j->area?->deskripsi)
                        <p class="mt-4 border-t border-slate-200/70 pt-3 text-xs text-slate-500 dark:border-slate-700/70">
                            <strong class="text-slate-600 dark:text-slate-300">Panduan Area:</strong> {{ $j->area->deskripsi }}
                        </p>
                    @endif
                </div>

                {{-- Form Input "Sudah Melakukan Apa" (tanpa foto) --}}
                <div class="flex flex-col justify-center">
                    @if ($bolehInput)
                        <form method="POST" action="{{ route('siswa.piket.upload', $j) }}" class="space-y-4" novalidate>
                            @csrf
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                                    Apa yang sudah kamu lakukan hari ini?
                                </label>
                                <div class="space-y-2">
                                    @foreach ($daftarTugas5R as $tugas)
                                        <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 transition hover:border-indigo-300 hover:bg-indigo-50/40 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                                            <input type="checkbox" name="tugas_selesai[]" value="{{ $tugas }}"
                                                   @checked(in_array($tugas, $selectedTugas, true))
                                                   class="size-4 rounded border-slate-300 text-[#4C5DF1] focus:ring-[#4C5DF1]">
                                            <span>{{ $tugas }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <x-textarea name="catatan_kegiatan" label="Keterangan tambahan (opsional jika sudah pilih checklist)" rows="2"
                                        :value="old('catatan_kegiatan', $j->catatan_kegiatan)"
                                        placeholder="Contoh: Sudah menyapu area piket dan merapikan rak galon..." />

                            <x-button type="submit" icon="check-circle-2">
                                {{ $sudahDilaporkan ? 'Perbarui Catatan Piket' : 'Simpan — Tandai Sudah Piket' }}
                            </x-button>
                        </form>
                    @elseif ($sudahDilaporkan)
                        <p class="flex items-center gap-2 font-semibold text-success">
                            <i data-lucide="circle-check" class="size-5"></i> Piket Anda sudah tercatat selesai. Terima kasih!
                        </p>
                    @elseif (! $ditolak)
                        <div class="rounded-2xl border border-dashed border-slate-200 p-5 text-center text-sm text-slate-500 dark:border-slate-700">
                            <i data-lucide="clock" class="mx-auto mb-2 size-6 text-slate-400"></i>
                            <p class="font-medium">Input kegiatan piket dibuka pada hari <strong>{{ $j->day->value }}</strong> ({{ $j->tanggal->translatedFormat('d M Y') }}).</p>
                        </div>
                    @endif
                </div>
            </div>
        </x-card>
    @empty
        <x-card><x-empty-state icon="calendar-x" title="Belum ada jadwal piket minggu ini" description="Pembimbing akan membuat jadwal piket mingguan." /></x-card>
    @endforelse

    <x-card title="Riwayat Piket 5R" :padding="false">
        @if ($riwayat->isEmpty())
            <x-empty-state icon="spray-can" title="Belum ada riwayat piket" />
        @else
            <x-table>
                <x-slot:head><tr><th>Minggu</th><th>Hari</th><th>Area</th><th>Kegiatan Dilakukan</th><th>Status</th></tr></x-slot:head>
                @foreach ($riwayat as $r)
                    <tr>
                        <td>{{ $r->week_start->translatedFormat('d M Y') }}</td>
                        <td>{{ $r->day->value }}</td>
                        <td>{{ $r->area?->nama ?? '—' }}</td>
                        <td class="max-w-xs truncate text-xs text-slate-600 dark:text-slate-300">{{ $r->ringkasan_kegiatan }}</td>
                        <td><x-badge :variant="$r->status->badge()">{{ $r->status->label() }}</x-badge></td>
                    </tr>
                @endforeach
            </x-table>
        @endif
    </x-card>
</x-layouts.app>

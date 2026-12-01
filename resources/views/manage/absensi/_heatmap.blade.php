{{-- Heatmap kalender absensi satu bulan. Variabel: $bulan (Carbon), $records (koleksi Absensi dikunci tanggal Y-m-d) --}}
@php
    $warna = [
        'hadir' => 'bg-green-500 text-white',
        'terlambat' => 'bg-amber-400 text-slate-900',
        'sakit' => 'bg-sky-400 text-white',
        'izin' => 'bg-indigo-400 text-white',
        'alpa' => 'bg-red-500 text-white',
    ];
    $awal = $bulan->copy()->startOfMonth();
    $offset = $awal->dayOfWeekIso - 1;
@endphp

<div>
    <div class="mb-2 grid grid-cols-7 gap-1.5 text-center text-[11px] font-semibold uppercase text-slate-400">
        @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $h)<span>{{ $h }}</span>@endforeach
    </div>

    <div class="grid grid-cols-7 gap-1.5">
        @for ($i = 0; $i < $offset; $i++)<span></span>@endfor

        @for ($d = 1; $d <= $bulan->daysInMonth; $d++)
            @php
                $tgl = $awal->copy()->day($d);
                $rec = $records->get($tgl->toDateString());
                $kelas = $rec ? ($warna[$rec->status->value] ?? 'bg-slate-200') : ($tgl->isWeekend() ? 'bg-slate-50 text-slate-300 dark:bg-slate-800/40' : 'bg-slate-100 text-slate-400 dark:bg-slate-800');
            @endphp
            <span class="grid aspect-square place-items-center rounded-lg text-xs font-semibold {{ $kelas }}"
                  title="{{ $tgl->translatedFormat('d F Y') }}: {{ $rec ? ucfirst($rec->status->value) : ($tgl->isWeekend() ? 'Libur' : 'Belum ada data') }}">{{ $d }}</span>
        @endfor
    </div>

    <div class="mt-3 flex flex-wrap gap-3 text-xs text-slate-500">
        @foreach (['hadir' => 'Hadir', 'terlambat' => 'Terlambat', 'sakit' => 'Sakit', 'izin' => 'Izin', 'alpa' => 'Alpa'] as $k => $l)
            <span class="flex items-center gap-1.5"><span class="size-3 rounded {{ explode(' ', $warna[$k])[0] }}"></span>{{ $l }}</span>
        @endforeach
    </div>
</div>

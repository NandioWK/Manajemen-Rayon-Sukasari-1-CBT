<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Absensi</title>
    <style>
        @page { margin: 28px 32px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        .kop { border-bottom: 3px double #0B2E59; padding-bottom: 8px; margin-bottom: 14px; }
        .kop h1 { margin: 0; font-size: 15px; color: #0B2E59; }
        .kop p { margin: 2px 0 0; color: #475569; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #0B2E59; color: #fff; padding: 6px; font-size: 9px; text-align: left; }
        td { padding: 5px 6px; border-bottom: 1px solid #e2e8f0; }
        .c { text-align: center; }
        .rendah { color: #DC2626; font-weight: bold; }
        .foot { margin-top: 12px; font-size: 9px; color: #64748b; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>SMK WIKRAMA BOGOR — RAYON {{ strtoupper($rayon?->name ?? '') }}</h1>
        <p>Rekap Absensi Bulan {{ $judul }} · Guru Pembimbing: {{ $rayon?->guru?->name ?? '—' }} · Target kehadiran {{ $target }}%</p>
    </div>

    <table>
        <thead>
            <tr><th>No</th><th>NIS</th><th>Nama</th><th>Rombel</th><th class="c">Hadir</th><th class="c">Terlambat</th><th class="c">Sakit</th><th class="c">Izin</th><th class="c">Alpa</th><th class="c">Kehadiran</th></tr>
        </thead>
        <tbody>
            @foreach ($rekap as $i => $r)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $r['user']->username }}</td>
                    <td>{{ $r['user']->name }}</td>
                    <td>{{ $r['user']->rombel?->nama }}</td>
                    <td class="c">{{ $r['hadir'] }}</td>
                    <td class="c">{{ $r['terlambat'] }}</td>
                    <td class="c">{{ $r['sakit'] }}</td>
                    <td class="c">{{ $r['izin'] }}</td>
                    <td class="c">{{ $r['alpa'] }}</td>
                    <td class="c {{ $r['persen'] < $target ? 'rendah' : '' }}">{{ $r['persen'] }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="foot">Dicetak: {{ $dicetak->translatedFormat('d F Y H:i') }} WIB · Sukasari 1 Management</p>
</body>
</html>

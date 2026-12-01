<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Data Tracer Study Alumni Rayon Sukasari 1</title>
    <style>
        @page { margin: 26px 28px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #1e293b; }
        .kop { border-bottom: 3px double #0B2E59; padding-bottom: 8px; margin-bottom: 12px; }
        .kop h1 { margin: 0; font-size: 14px; color: #0B2E59; }
        .kop p { margin: 2px 0 0; color: #475569; font-size: 9px; }
        .stats { width: 100%; border-collapse: separate; border-spacing: 6px; margin-bottom: 10px; }
        .stats td { background: #f8fafc; border: 1px solid #e2e8f0; padding: 6px 8px; border-radius: 4px; width: 20%; }
        .stats .lbl { font-size: 7.5px; text-transform: uppercase; color: #64748b; }
        .stats .val { font-size: 13px; font-weight: bold; color: #0B2E59; margin-top: 2px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #0B2E59; color: #fff; padding: 6px 5px; font-size: 8.5px; text-align: left; }
        table.data td { padding: 5px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        .badge { display: inline-block; padding: 2px 5px; border-radius: 3px; font-size: 7.5px; font-weight: bold; background: #e0e7ff; color: #3730a3; }
        .mentor { color: #047857; font-weight: bold; }
        .foot { margin-top: 12px; font-size: 8px; color: #64748b; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>SMK WIKRAMA BOGOR — RAYON {{ strtoupper($rayon?->name ?? 'SUKASARI 1') }}</h1>
        <p>Laporan Tracer Study &amp; Direktori Alumni · Guru Pembimbing: {{ $rayon?->guru?->name ?? 'Didik Suryabuana, S.Kh, M.Kom' }}</p>
    </div>

    <table class="stats">
        <tr>
            <td><div class="lbl">Total Alumni</div><div class="val">{{ $stats['total'] }}</div></td>
            <td><div class="lbl">Bekerja</div><div class="val">{{ $stats['kerja'] }}</div></td>
            <td><div class="lbl">Kuliah</div><div class="val">{{ $stats['kuliah'] }}</div></td>
            <td><div class="lbl">Wirausaha</div><div class="val">{{ $stats['wirausaha'] }}</div></td>
            <td><div class="lbl">Alumni Mentor</div><div class="val">{{ $stats['mentor'] }}</div></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 24px;">No</th>
                <th>Nama Alumni</th>
                <th style="width: 48px;">Lulus</th>
                <th style="width: 50px;">Jurusan</th>
                <th style="width: 72px;">Status</th>
                <th>Instansi / Kampus &amp; Posisi</th>
                <th style="width: 65px;">Kota</th>
                <th style="width: 55px;">Mentor</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($alumnis as $i => $a)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $a->nama }}</strong>@if($a->kontak)<br><span style="color:#64748b;">{{ $a->kontak }}</span>@endif</td>
                    <td>{{ $a->angkatan_lulus }}</td>
                    <td>{{ $a->jurusan?->kode ?? '—' }}</td>
                    <td><span class="badge">{{ $a->status_enum?->shortLabel() ?? ucfirst((string) $a->status) }}</span></td>
                    <td>{{ $a->instansi ?? '—' }}@if($a->posisi)<br><span style="color:#64748b;">{{ $a->posisi }}</span>@endif</td>
                    <td>{{ $a->kota ?? '—' }}</td>
                    <td>@if($a->is_mentor)<span class="mentor">Ya</span>@else — @endif</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="foot">Dicetak: {{ now()->translatedFormat('d F Y H:i') }} WIB · SIDATA Rayon Sukasari 1</p>
</body>
</html>

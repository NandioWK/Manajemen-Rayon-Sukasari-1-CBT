<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Data Siswa</title>
    <style>
        @page { margin: 28px 32px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        .kop { border-bottom: 3px double #0B2E59; padding-bottom: 8px; margin-bottom: 14px; }
        .kop h1 { margin: 0; font-size: 15px; color: #0B2E59; }
        .kop p { margin: 2px 0 0; font-size: 10px; color: #475569; }
        h2 { font-size: 12px; margin: 0 0 6px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #0B2E59; color: #fff; padding: 6px; text-align: left; font-size: 9px; }
        td { padding: 5px 6px; border-bottom: 1px solid #e2e8f0; }
        tr:nth-child(even) td { background: #f8fafc; }
        .foot { margin-top: 12px; font-size: 9px; color: #64748b; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>SMK WIKRAMA BOGOR — {{ $rayon ? 'RAYON '.strtoupper($rayon->name) : 'RAYON SUKASARI 1' }}</h1>
        <p>Daftar Anggota Rayon · Guru Pembimbing: {{ $rayon?->guru?->name ?? '—' }}</p>
    </div>

    <h2>Data Siswa ({{ $siswas->count() }} orang)</h2>
    <table>
        <thead>
            <tr><th>No</th><th>NIS</th><th>Nama</th><th>Rombel</th><th>Jurusan</th><th>Angkatan</th><th>L/P</th><th>No. HP Ortu</th><th>Poin</th><th>Akun</th></tr>
        </thead>
        <tbody>
            @foreach ($siswas as $i => $s)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $s->username }}</td>
                    <td>{{ $s->name }}</td>
                    <td>{{ $s->rombel?->nama }}</td>
                    <td>{{ $s->rombel?->jurusan?->nama }}</td>
                    <td>{{ $s->angkatan }}</td>
                    <td>{{ $s->gender?->value }}</td>
                    <td>{{ $s->parent_phone }}</td>
                    <td>{{ $s->total_poin }}</td>
                    <td>{{ $s->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="foot">Dicetak: {{ $dicetak->translatedFormat('d F Y H:i') }} WIB · Sukasari 1 Management</p>
</body>
</html>

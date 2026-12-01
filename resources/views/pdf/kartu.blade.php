<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kartu Anggota</title>
    <style>
        @page { margin: 30px; }
        body { font-family: DejaVu Sans, sans-serif; color: #fff; }
        .kartu { width: 330px; height: 205px; background: #0B2E59; border-radius: 14px; padding: 16px 18px; position: relative; border-bottom: 6px solid #F5B800; }
        .judul { font-size: 8px; letter-spacing: 2px; color: #F5B800; font-weight: bold; }
        .rayon { font-size: 15px; font-weight: bold; margin-top: 2px; }
        .sekolah { font-size: 8px; color: #cbd5e1; }
        .qr { position: absolute; right: 18px; top: 58px; background: #fff; padding: 6px; border-radius: 8px; }
        .qr img { width: 82px; height: 82px; }
        .data { position: absolute; left: 18px; top: 62px; width: 190px; }
        .nama { font-size: 12px; font-weight: bold; }
        .meta { font-size: 8.5px; color: #cbd5e1; margin-top: 3px; line-height: 1.5; }
        .nis { font-size: 10px; color: #F5B800; font-weight: bold; margin-top: 4px; }
        .foot { position: absolute; left: 18px; bottom: 10px; font-size: 7px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="kartu">
        <div class="judul">KARTU ANGGOTA RAYON</div>
        <div class="rayon">{{ $user->rayon?->name ?? 'Sukasari 1' }}</div>
        <div class="sekolah">SMK Wikrama Bogor</div>

        <div class="data">
            <div class="nama">{{ $user->name }}</div>
            <div class="nis">NIS {{ $user->username }}</div>
            <div class="meta">
                {{ $user->rombel?->nama ?? '—' }}<br>
                {{ $user->rombel?->jurusan?->nama ?? '—' }}<br>
                Angkatan {{ $user->angkatan ?? '—' }}
            </div>
        </div>

        <div class="qr"><img src="data:image/svg+xml;base64,{{ $qr }}" alt="QR"></div>
        <div class="foot">Berlaku selama terdaftar sebagai anggota rayon aktif.</div>
    </div>
</body>
</html>

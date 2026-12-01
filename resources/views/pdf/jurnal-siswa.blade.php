<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Jurnal Bimbingan Siswa - {{ $siswa->name }}</title>
    <style>
        @page { margin: 26px 32px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; line-height: 1.45; }
        .kop { border-bottom: 3px double #0B2E59; padding-bottom: 8px; margin-bottom: 14px; }
        .kop h1 { margin: 0; font-size: 15px; color: #0B2E59; text-transform: uppercase; }
        .kop p { margin: 2px 0 0; font-size: 9.5px; color: #475569; }
        .meta { width: 100%; border-collapse: collapse; margin-bottom: 14px; background: #f8fafc; border: 1px solid #e2e8f0; }
        .meta td { padding: 5px 8px; font-size: 9.5px; }
        .meta td.label { color: #64748b; width: 18%; }
        .meta td.val { font-weight: bold; width: 32%; }
        .session { border: 1px solid #cbd5e1; border-radius: 6px; padding: 10px 12px; margin-bottom: 10px; page-break-inside: avoid; }
        .session-head { border-bottom: 1px solid #e2e8f0; padding-bottom: 5px; margin-bottom: 6px; }
        .session-title { font-size: 11px; font-weight: bold; color: #0B2E59; margin: 0; }
        .session-sub { font-size: 8.5px; color: #64748b; margin-top: 2px; }
        .badge { display: inline-block; padding: 1px 6px; border-radius: 4px; font-size: 8px; font-weight: bold; }
        .badge-open { background: #fef3c7; color: #92400e; }
        .badge-done { background: #d1fae5; color: #065f46; }
        .badge-priv { background: #fee2e2; color: #991b1b; }
        .sec-lbl { font-size: 8.5px; font-weight: bold; text-transform: uppercase; color: #475569; margin: 5px 0 2px; }
        .sec-txt { margin: 0; white-space: pre-line; }
        .foot { margin-top: 14px; font-size: 8.5px; color: #64748b; border-top: 1px solid #e2e8f0; padding-top: 6px; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>SMK WIKRAMA BOGOR — {{ $rayon ? 'RAYON '.strtoupper($rayon->name) : 'RAYON SUKASARI 1' }}</h1>
        <p>Rekap Jurnal Bimbingan &amp; Konseling Siswa · Pembimbing: {{ $rayon?->guru?->name ?? '—' }}</p>
    </div>

    <table class="meta">
        <tr>
            <td class="label">Nama Siswa</td>
            <td class="val">{{ $siswa->name }}</td>
            <td class="label">NIS</td>
            <td class="val">{{ $siswa->username }}</td>
        </tr>
        <tr>
            <td class="label">Rombel</td>
            <td class="val">{{ $siswa->rombel?->nama ?? '—' }}</td>
            <td class="label">Jurusan</td>
            <td class="val">{{ $siswa->rombel?->jurusan?->nama ?? '—' }}</td>
        </tr>
        <tr>
            <td class="label">Poin Saat Ini</td>
            <td class="val">{{ $siswa->total_poin }} poin ({{ $siswa->status_poin }})</td>
            <td class="label">Total Sesi</td>
            <td class="val">{{ $jurnals->count() }} sesi bimbingan</td>
        </tr>
    </table>

    @forelse ($jurnals as $j)
        <div class="session">
            <div class="session-head">
                <p class="session-title">
                    {{ $j->topik }}
                    <span class="badge {{ $j->status === 'selesai' ? 'badge-done' : 'badge-open' }}">
                        {{ $j->status === 'selesai' ? 'Selesai' : 'Dalam Pembinaan' }}
                    </span>
                    @if ($j->is_private)
                        <span class="badge badge-priv">Privat</span>
                    @endif
                </p>
                <div class="session-sub">
                    Tanggal: {{ $j->tanggal->translatedFormat('d F Y') }} · Pembimbing: {{ $j->guru?->name ?? '—' }}
                </div>
            </div>

            <div class="sec-lbl">Uraian Masalah / Kondisi</div>
            <p class="sec-txt">{{ $j->masalah }}</p>

            @if ($j->solusi)
                <div class="sec-lbl">Solusi / Kesepakatan</div>
                <p class="sec-txt">{{ $j->solusi }}</p>
            @endif

            @if ($j->tindak_lanjut)
                <div class="sec-lbl">Rencana Tindak Lanjut</div>
                <p class="sec-txt">{{ $j->tindak_lanjut }}</p>
            @endif
        </div>
    @empty
        <p style="text-align: center; color: #64748b; padding: 20px;">Belum ada catatan jurnal bimbingan untuk siswa ini.</p>
    @endforelse

    <p class="foot">Dicetak: {{ $dicetak->translatedFormat('d F Y H:i') }} WIB · Dokumen Internal Bimbingan Konseling Sukasari 1</p>
</body>
</html>

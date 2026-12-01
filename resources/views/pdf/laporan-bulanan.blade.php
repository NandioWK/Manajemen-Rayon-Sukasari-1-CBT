<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Bulanan Rayon Sukasari 1 - {{ $namaBulan }}</title>
    <style>
        @page {
            margin: 24px 30px;
        }
        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 9px;
            color: #1e293b;
            line-height: 1.4;
        }
        .kop-table {
            width: 100%;
            border-bottom: 3px double #0B2E59;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .kop-logo {
            width: 50px;
            text-align: center;
            vertical-align: middle;
        }
        .kop-emblem {
            display: inline-block;
            background-color: #0B2E59;
            color: #F5B800;
            font-weight: bold;
            font-size: 16px;
            width: 44px;
            height: 44px;
            line-height: 44px;
            text-align: center;
            border-radius: 8px;
        }
        .kop-text {
            vertical-align: middle;
            padding-left: 10px;
        }
        .kop-text h1 {
            margin: 0;
            font-size: 15px;
            color: #0B2E59;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .kop-text h2 {
            margin: 2px 0 0;
            font-size: 11px;
            color: #0d9488;
            font-weight: bold;
        }
        .kop-text p {
            margin: 1px 0 0;
            font-size: 8px;
            color: #64748b;
        }
        .kop-meta {
            text-align: right;
            vertical-align: middle;
            font-size: 8.5px;
            color: #475569;
        }
        .period-badge {
            background-color: #f1f5f9;
            border: 1px solid #cbd5e1;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: bold;
            color: #0B2E59;
            display: inline-block;
        }

        .section-title {
            font-size: 10px;
            font-weight: bold;
            color: #0B2E59;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 10px 0 4px;
            border-left: 3px solid #0d9488;
            padding-left: 6px;
        }

        .grid-summary {
            width: 100%;
            margin-bottom: 8px;
        }
        .grid-summary td {
            padding: 5px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            vertical-align: top;
            width: 25%;
        }
        .summary-label {
            font-size: 7.5px;
            color: #64748b;
            text-transform: uppercase;
            font-weight: bold;
        }
        .summary-value {
            font-size: 11px;
            font-weight: bold;
            margin-top: 2px;
        }
        .val-kas-masuk { color: #16a34a; }
        .val-kas-keluar { color: #dc2626; }
        .val-kas-saldo { color: #0B2E59; }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            margin-bottom: 8px;
        }
        table.data-table th {
            background-color: #0B2E59;
            color: #ffffff;
            font-weight: bold;
            font-size: 8px;
            text-align: left;
            padding: 4px 6px;
            border: 1px solid #0B2E59;
        }
        table.data-table td {
            padding: 3.5px 6px;
            border: 1px solid #e2e8f0;
            font-size: 8px;
        }
        table.data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .c { text-align: center; }
        .r { text-align: right; }
        .badge {
            display: inline-block;
            padding: 1px 4px;
            border-radius: 3px;
            font-size: 7.5px;
            font-weight: bold;
        }
        .badge-success { background: #dcfce7; color: #15803d; }
        .badge-danger { background: #fee2e2; color: #b91c1c; }
        .badge-warning { background: #fef3c7; color: #b45309; }
        .badge-info { background: #e0f2fe; color: #0369a1; }

        .signature-table {
            width: 100%;
            margin-top: 20px;
            page-break-inside: avoid;
        }
        .signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 8.5px;
        }
        .sig-space {
            height: 50px;
        }
        .sig-name {
            font-weight: bold;
            text-decoration: underline;
            color: #0f172a;
        }
        .footer {
            margin-top: 14px;
            font-size: 7.5px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 4px;
            text-align: right;
        }
    </style>
</head>
<body>

    {{-- KOP SURAT RESMI --}}
    <table class="kop-table" cellpadding="0" cellspacing="0">
        <tr>
            <td class="kop-logo">
                @if (file_exists(public_path('images/logo-wikrama.png')))
                    <img src="{{ public_path('images/logo-wikrama.png') }}" alt="SMK Wikrama Bogor" style="width: 46px; height: 46px; object-fit: contain;">
                @else
                    <div class="kop-emblem">S1</div>
                @endif
            </td>
            <td class="kop-text">
                <h1>SMK WIKRAMA BOGOR</h1>
                <h2>RAYON SUKASARI 1 · KELAS 10, 11, 12 & ALUMNI</h2>
                <p>Jl. Raya Wangun Kel. Sindangsari, Kec. Bogor Timur, Kota Bogor, Jawa Barat 16146</p>
                <p>Website: smkwikrama.sch.id · Email: sukasari1@smkwikrama.sch.id</p>
            </td>
            <td class="kop-meta">
                <div class="period-badge">LAPORAN RESMI BULANAN</div>
                <div style="margin-top: 4px; font-weight: bold; font-size: 10px; color: #0B2E59;">{{ $namaBulan }}</div>
                <div style="font-size: 7.5px; color: #64748b;">Dicetak: {{ now()->translatedFormat('d M Y H:i') }} WIB</div>
            </td>
        </tr>
    </table>

    {{-- 1. RINGKASAN KEUANGAN KAS --}}
    <div class="section-title">1. Ringkasan Keuangan Kas Rayon</div>
    <table class="grid-summary" cellpadding="0" cellspacing="4">
        <tr>
            <td>
                <div class="summary-label">Total Pemasukan</div>
                <div class="summary-value val-kas-masuk">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Total Pengeluaran</div>
                <div class="summary-value val-kas-keluar">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Arus Kas Periode</div>
                <div class="summary-value {{ $saldoPeriode >= 0 ? 'val-kas-masuk' : 'val-kas-keluar' }}">
                    {{ $saldoPeriode >= 0 ? '+' : '' }}Rp {{ number_format($saldoPeriode, 0, ',', '.') }}
                </div>
            </td>
            <td>
                <div class="summary-label">Saldo Kas Terkini</div>
                <div class="summary-value val-kas-saldo">Rp {{ number_format($saldoTotal, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    {{-- 2. REKAPITULASI PRESENSI & KEHADIRAN SISWA --}}
    <div class="section-title">2. Rekapitulasi Presensi & Kehadiran Siswa (Total: {{ count($siswaRekap) }} Siswa)</div>
    <table class="grid-summary" cellpadding="0" cellspacing="4" style="margin-bottom: 4px;">
        <tr>
            <td>
                <div class="summary-label">Hadir</div>
                <div class="summary-value val-kas-masuk">{{ $absensiHadir }} sesi</div>
            </td>
            <td>
                <div class="summary-label">Terlambat</div>
                <div class="summary-value" style="color: #f59e0b;">{{ $absensiTerlambat ?? 0 }} sesi</div>
            </td>
            <td>
                <div class="summary-label">Sakit & Izin</div>
                <div class="summary-value" style="color: #0284c7;">{{ $absensiSakit + $absensiIzin }} sesi</div>
            </td>
            <td>
                <div class="summary-label">Alpa</div>
                <div class="summary-value val-kas-keluar">{{ $absensiAlpa }} sesi</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 25px;" class="c">No</th>
                <th style="width: 65px;">NIS</th>
                <th>Nama Siswa</th>
                <th style="width: 75px;">Rombel</th>
                <th style="width: 35px;" class="c">Hadir</th>
                <th style="width: 35px;" class="c">Telat</th>
                <th style="width: 30px;" class="c">Sakit</th>
                <th style="width: 30px;" class="c">Izin</th>
                <th style="width: 30px;" class="c">Alpa</th>
                <th style="width: 45px;" class="c">% Hadir</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($siswaRekap as $i => $r)
                <tr>
                    <td class="c">{{ $i + 1 }}</td>
                    <td>{{ $r['user']->username }}</td>
                    <td><strong>{{ $r['user']->name }}</strong></td>
                    <td>{{ $r['user']->rombel?->nama ?? '-' }}</td>
                    <td class="c">{{ $r['hadir'] }}</td>
                    <td class="c">{{ $r['terlambat'] }}</td>
                    <td class="c">{{ $r['sakit'] }}</td>
                    <td class="c">{{ $r['izin'] }}</td>
                    <td class="c {{ $r['alpa'] > 0 ? 'badge-danger' : '' }}">{{ $r['alpa'] }}</td>
                    <td class="c">
                        <span class="badge {{ $r['persen'] >= 90 ? 'badge-success' : ($r['persen'] >= 75 ? 'badge-warning' : 'badge-danger') }}">
                            {{ $r['persen'] }}%
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="c" style="padding: 10px; color: #94a3b8;">Belum ada data presensi tercatat pada bulan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- 3. KEDISIPLINAN, APRESIASI & BIMBINGAN --}}
    <div class="section-title">3. Kedisiplinan & Bimbingan Konseling</div>
    <table class="grid-summary" cellpadding="0" cellspacing="4">
        <tr>
            <td>
                <div class="summary-label">Apresiasi Karakter (+Poin)</div>
                <div class="summary-value val-kas-masuk">+{{ $totalApresiasi }} catatan</div>
            </td>
            <td>
                <div class="summary-label">Pelanggaran Tata Tertib</div>
                <div class="summary-value val-kas-keluar">{{ $totalPelanggaran }} kasus</div>
            </td>
            <td colspan="2">
                <div class="summary-label">Sesi Konseling Jurnal Bimbingan</div>
                <div class="summary-value val-kas-saldo">{{ $jurnalCount }} sesi terlaksana</div>
            </td>
        </tr>
    </table>

    {{-- 4. PRESTASI SISWA BULAN INI --}}
    <div class="section-title">4. Prestasi Siswa yang Diraih Bulan Ini ({{ $prestasiBulan->count() }} Prestasi)</div>
    @if ($prestasiBulan->isNotEmpty())
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 25px;" class="c">No</th>
                    <th>Nama Siswa & Rombel</th>
                    <th>Judul Prestasi / Kejuaraan</th>
                    <th style="width: 70px;">Peringkat</th>
                    <th style="width: 70px;">Tingkat</th>
                    <th>Penyelenggara</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($prestasiBulan as $idx => $pres)
                    <tr>
                        <td class="c">{{ $idx + 1 }}</td>
                        <td><strong>{{ $pres->user?->name }}</strong> ({{ $pres->user?->rombel?->nama ?? '-' }})</td>
                        <td>{{ $pres->judul }}</td>
                        <td><span class="badge badge-warning">{{ $pres->peringkat ?: 'Juara' }}</span></td>
                        <td><span class="badge badge-info">{{ ucfirst($pres->tingkat) }}</span></td>
                        <td>{{ $pres->penyelenggara ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="font-size: 8px; color: #94a3b8; font-style: italic; margin-bottom: 8px;">Tidak ada perolehan prestasi terverifikasi pada periode ini.</p>
    @endif

    {{-- LEMBAR PENGESAHAN --}}
    <table class="signature-table" cellpadding="0" cellspacing="0">
        <tr>
            <td>
                <p>Mengetahui,</p>
                <p><strong>Ketua Rayon Sukasari 1</strong></p>
                <div class="sig-space"></div>
                <p class="sig-name">Ketua Rayon Sukasari 1</p>
                <p style="color: #64748b;">Pengurus Rayon Sukasari 1</p>
            </td>
            <td>
                <p>Bogor, {{ now()->translatedFormat('d F Y') }}</p>
                <p><strong>Guru Pembimbing Rayon</strong></p>
                <div class="sig-space"></div>
                <p class="sig-name">{{ $rayon?->guru?->name ?? 'Guru Pembimbing Sukasari 1' }}</p>
                <p style="color: #64748b;">NIP. {{ $rayon?->guru?->username ?? '-' }}</p>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dicetak dari Sistem Informasi Manajemen Rayon Sukasari 1 · SMK Wikrama Bogor · Halaman Dokumen Resmi
    </div>

</body>
</html>


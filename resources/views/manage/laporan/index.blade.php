@php
    $bulanList = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $tahunList = range(now()->year, now()->year - 4);
@endphp

<x-layouts.app title="Pusat Laporan Bulanan" :breadcrumbs="['Laporan' => null, 'Pusat Laporan']">
    <x-slot:header>
        <div>
            <h1 class="font-display text-2xl font-extrabold text-brand dark:text-white">Pusat Laporan Rayon Sukasari 1</h1>
            <p class="text-sm text-slate-500">Agregasi menyeluruh absensi, keuangan kas, disiplin, bimbingan, dan prestasi siswa.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 print:hidden">
            <a href="{{ route($panel . '.laporan.pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
               class="inline-flex items-center gap-2 rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700">
                <i data-lucide="file-text" class="size-4"></i> Unduh PDF Resmi
            </a>
            <a href="{{ route($panel . '.laporan.export', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
               class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                <i data-lucide="file-spreadsheet" class="size-4"></i> Ekspor Excel (.xlsx)
            </a>
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                <i data-lucide="printer" class="size-4"></i> Cetak
            </button>
        </div>
    </x-slot:header>

    {{-- Filter Bulan & Tahun --}}
    <x-card class="print:hidden">
        <form method="GET" class="flex flex-wrap items-center gap-4">
            <div class="flex items-center gap-2">
                <label for="bulan" class="text-xs font-semibold text-slate-600 dark:text-slate-400">Pilih Bulan:</label>
                <select name="bulan" id="bulan" class="rounded-xl border border-slate-200 bg-white py-1.5 pl-3 pr-8 text-xs font-semibold text-slate-700 focus:border-teal-500 focus:outline-none dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                    @foreach ($bulanList as $num => $nama)
                        <option value="{{ $num }}" {{ $bulan == $num ? 'selected' : '' }}>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <label for="tahun" class="text-xs font-semibold text-slate-600 dark:text-slate-400">Pilih Tahun:</label>
                <select name="tahun" id="tahun" class="rounded-xl border border-slate-200 bg-white py-1.5 pl-3 pr-8 text-xs font-semibold text-slate-700 focus:border-teal-500 focus:outline-none dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200">
                    @foreach ($tahunList as $thn)
                        <option value="{{ $thn }}" {{ $tahun == $thn ? 'selected' : '' }}>{{ $thn }}</option>
                    @endforeach
                </select>
            </div>

            <x-button type="submit" size="sm" icon="filter">Tampilkan Rekap</x-button>
        </form>
    </x-card>

    {{-- Report Paper Container --}}
    <div class="space-y-6">
        {{-- Kop Surat / Header Laporan --}}
        <x-card class="border-b-2 border-brand">
            <div class="flex flex-wrap items-center justify-between border-b pb-4 dark:border-slate-800 gap-4">
                <div class="flex items-center gap-3">
                    <div class="grid size-12 place-items-center rounded-xl bg-teal-600 text-white font-extrabold text-xl shadow-md">
                        S1
                    </div>
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900 dark:text-white uppercase tracking-wider">SMK WIKRAMA BOGOR</h2>
                        <p class="text-xs font-bold text-teal-600 dark:text-teal-400">RAYON SUKASARI 1 · KELAS 10, 11, 12 & ALUMNI</p>
                        <p class="text-[11px] text-slate-400">Jl. Raya Wangun Kel. Sindangsari, Kota Bogor · Website: smkwikrama.sch.id</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="inline-flex rounded-lg bg-teal-50 px-3 py-1 font-mono text-xs font-bold text-teal-800 dark:bg-teal-950 dark:text-teal-300">
                        Periode: {{ $namaBulan }}
                    </span>
                    <p class="mt-1 text-[11px] text-slate-400">Guru Pembimbing: <strong class="text-slate-700 dark:text-slate-200">{{ $rayon?->guru?->name ?? 'Guru Sukasari 1' }}</strong></p>
                </div>
            </div>

            {{-- 1. Rekap Keuangan Kas --}}
            <div class="mt-6">
                <h3 class="mb-3 text-sm font-bold uppercase tracking-wider text-teal-700 dark:text-teal-400 flex items-center gap-2">
                    <i data-lucide="wallet" class="size-4"></i> 1. Ringkasan Keuangan Kas Rayon
                </h3>
                <div class="grid gap-3 sm:grid-cols-4">
                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-3 dark:border-slate-800 dark:bg-slate-900/50">
                        <span class="text-xs text-slate-500">Pemasukan Bulan Ini</span>
                        <p class="text-base font-bold text-emerald-600 dark:text-emerald-400">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-3 dark:border-slate-800 dark:bg-slate-900/50">
                        <span class="text-xs text-slate-500">Pengeluaran Bulan Ini</span>
                        <p class="text-base font-bold text-rose-600 dark:text-rose-400">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-3 dark:border-slate-800 dark:bg-slate-900/50">
                        <span class="text-xs text-slate-500">Surplus / Arus Kas Periode</span>
                        <p class="text-base font-bold {{ $saldoPeriode >= 0 ? 'text-teal-600 dark:text-teal-400' : 'text-rose-600' }}">
                            {{ $saldoPeriode >= 0 ? '+' : '' }}Rp {{ number_format($saldoPeriode, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-teal-100 bg-teal-50/50 p-3 dark:border-teal-900 dark:bg-teal-950/40">
                        <span class="text-xs text-teal-700 dark:text-teal-300">Total Kas Terkini</span>
                        <p class="text-base font-extrabold text-teal-800 dark:text-teal-200">Rp {{ number_format($saldoTotal, 0, ',', '.') }}</p>
                    </div>
                </div>

                {{-- Tabel 5 Transaksi Kas Terakhir --}}
                @if ($kasTransactions->isNotEmpty())
                    <div class="mt-4 overflow-x-auto rounded-xl border border-slate-100 dark:border-slate-800">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 dark:bg-slate-800/60 dark:text-slate-400">
                                <tr>
                                    <th class="px-3 py-2">Tanggal</th>
                                    <th class="px-3 py-2">Tipe</th>
                                    <th class="px-3 py-2">Kategori</th>
                                    <th class="px-3 py-2">Keterangan</th>
                                    <th class="px-3 py-2 text-right">Nominal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                @foreach ($kasTransactions->take(5) as $trx)
                                    <tr>
                                        <td class="px-3 py-2 text-slate-500">{{ $trx->date?->format('d M Y') }}</td>
                                        <td class="px-3 py-2">
                                            <span class="inline-flex rounded px-1.5 py-0.5 text-[10px] font-bold {{ $trx->type->value === 'masuk' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300' }}">
                                                {{ ucfirst($trx->type->value) }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-2 font-medium">{{ $trx->kategori?->nama ?? 'Umum' }}</td>
                                        <td class="px-3 py-2 text-slate-500">{{ $trx->description ?? '—' }}</td>
                                        <td class="px-3 py-2 text-right font-semibold {{ $trx->type->value === 'masuk' ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                            Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- 2. Rekap Anggota & Kepatuhan --}}
            <div class="mt-6 border-t border-slate-100 pt-6 dark:border-slate-800">
                <h3 class="mb-3 text-sm font-bold uppercase tracking-wider text-teal-700 dark:text-teal-400 flex items-center justify-between">
                    <span class="flex items-center gap-2"><i data-lucide="users" class="size-4"></i> 2. Anggota Rayon Sukasari 1 & Kepatuhan Karakter</span>
                    <span class="text-xs font-normal text-slate-500">Total: {{ count($siswaRekap) }} Siswa · Presensi KBM Resmi via Kejar.id</span>
                </h3>
                <div class="grid gap-3 sm:grid-cols-4">
                    <div class="rounded-xl border border-emerald-100 bg-emerald-50/50 p-3 dark:border-emerald-900 dark:bg-emerald-950/40">
                        <span class="text-xs text-emerald-700 dark:text-emerald-300">Total Hadir</span>
                        <p class="text-xl font-bold text-emerald-800 dark:text-emerald-200">{{ $absensiHadir }} sesi</p>
                    </div>
                    <div class="rounded-xl border border-amber-100 bg-amber-50/50 p-3 dark:border-amber-900 dark:bg-amber-950/40">
                        <span class="text-xs text-amber-700 dark:text-amber-300">Terlambat</span>
                        <p class="text-xl font-bold text-amber-800 dark:text-amber-200">{{ $absensiTerlambat ?? 0 }} kali</p>
                    </div>
                    <div class="rounded-xl border border-blue-100 bg-blue-50/50 p-3 dark:border-blue-900 dark:bg-blue-950/40">
                        <span class="text-xs text-blue-700 dark:text-blue-300">Sakit & Izin</span>
                        <p class="text-xl font-bold text-blue-800 dark:text-blue-200">{{ $absensiSakit + $absensiIzin }} kali</p>
                    </div>
                    <div class="rounded-xl border border-rose-100 bg-rose-50/50 p-3 dark:border-rose-900 dark:bg-rose-950/40">
                        <span class="text-xs text-rose-700 dark:text-rose-300">Alpa / Tanpa Keterangan</span>
                        <p class="text-xl font-bold text-rose-800 dark:text-rose-200">{{ $absensiAlpa }} kali</p>
                    </div>
                </div>

                {{-- Tabel Rekap Kehadiran Siswa --}}
                <div class="mt-4 max-h-80 overflow-y-auto rounded-xl border border-slate-100 dark:border-slate-800">
                    <table class="w-full text-left text-xs">
                        <thead class="sticky top-0 bg-slate-50 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                            <tr>
                                <th class="px-3 py-2">No</th>
                                <th class="px-3 py-2">NIS</th>
                                <th class="px-3 py-2">Nama Siswa</th>
                                <th class="px-3 py-2">Rombel</th>
                                <th class="px-3 py-2 text-center">H</th>
                                <th class="px-3 py-2 text-center">T</th>
                                <th class="px-3 py-2 text-center">S</th>
                                <th class="px-3 py-2 text-center">I</th>
                                <th class="px-3 py-2 text-center">A</th>
                                <th class="px-3 py-2 text-center">% Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse ($siswaRekap as $idx => $r)
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40">
                                    <td class="px-3 py-2 text-slate-400">{{ $idx + 1 }}</td>
                                    <td class="px-3 py-2 font-mono text-[11px]">{{ $r['user']->username }}</td>
                                    <td class="px-3 py-2 font-medium text-slate-900 dark:text-white">{{ $r['user']->name }}</td>
                                    <td class="px-3 py-2 text-slate-500">{{ $r['user']->rombel?->nama ?? '-' }}</td>
                                    <td class="px-3 py-2 text-center font-semibold text-emerald-600">{{ $r['hadir'] }}</td>
                                    <td class="px-3 py-2 text-center font-semibold text-amber-600">{{ $r['terlambat'] }}</td>
                                    <td class="px-3 py-2 text-center text-blue-600">{{ $r['sakit'] }}</td>
                                    <td class="px-3 py-2 text-center text-sky-600">{{ $r['izin'] }}</td>
                                    <td class="px-3 py-2 text-center font-bold {{ $r['alpa'] > 0 ? 'text-rose-600' : 'text-slate-400' }}">{{ $r['alpa'] }}</td>
                                    <td class="px-3 py-2 text-center">
                                        <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-bold {{ $r['persen'] >= 90 ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : ($r['persen'] >= 75 ? 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300') }}">
                                            {{ $r['persen'] }}%
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-3 py-4 text-center text-slate-400">Belum ada siswa terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- 3. Rekap Disiplin & Bimbingan --}}
            <div class="mt-6 border-t border-slate-100 pt-6 dark:border-slate-800">
                <h3 class="mb-3 text-sm font-bold uppercase tracking-wider text-teal-700 dark:text-teal-400 flex items-center gap-2">
                    <i data-lucide="scale" class="size-4"></i> 3. Kedisiplinan & Bimbingan Konseling
                </h3>
                <div class="grid gap-3 sm:grid-cols-3">
                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-3 dark:border-slate-800 dark:bg-slate-900/50">
                        <span class="text-xs text-slate-500">Poin Apresiasi Karakter</span>
                        <p class="text-xl font-bold text-emerald-600 dark:text-emerald-400">+{{ $totalApresiasi }} catatan</p>
                    </div>
                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-3 dark:border-slate-800 dark:bg-slate-900/50">
                        <span class="text-xs text-slate-500">Pelanggaran Tata Tertib</span>
                        <p class="text-xl font-bold text-rose-600 dark:text-rose-400">{{ $totalPelanggaran }} kasus</p>
                    </div>
                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-3 dark:border-slate-800 dark:bg-slate-900/50">
                        <span class="text-xs text-slate-500">Sesi Jurnal Bimbingan</span>
                        <p class="text-xl font-bold text-teal-600 dark:text-teal-400">{{ $jurnalCount }} sesi</p>
                    </div>
                </div>
            </div>

            {{-- 4. Prestasi Siswa Bulan Ini --}}
            <div class="mt-6 border-t border-slate-100 pt-6 dark:border-slate-800">
                <h3 class="mb-3 text-sm font-bold uppercase tracking-wider text-teal-700 dark:text-teal-400 flex items-center gap-2">
                    <i data-lucide="trophy" class="size-4"></i> 4. Prestasi yang Diraih Periode Ini ({{ $prestasiBulan->count() }})
                </h3>
                @if ($prestasiBulan->isNotEmpty())
                    <ul class="divide-y divide-slate-100 dark:divide-slate-800 text-sm">
                        @foreach ($prestasiBulan as $prestasi)
                            <li class="py-2.5 flex items-center justify-between">
                                <div>
                                    <strong class="text-slate-900 dark:text-white">{{ $prestasi->user?->name }}</strong>
                                    <span class="text-xs text-slate-500">({{ $prestasi->user?->rombel?->nama ?? '-' }}) — {{ $prestasi->judul }} ({{ $prestasi->peringkat }})</span>
                                </div>
                                <span class="rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-semibold text-teal-700 dark:bg-teal-950 dark:text-teal-300">{{ ucfirst($prestasi->tingkat) }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-xs text-slate-400">Tidak ada catatan perolehan prestasi di bulan ini.</p>
                @endif
            </div>

            {{-- Kolom Tanda Tangan --}}
            <div class="mt-12 grid grid-cols-2 text-center text-sm border-t border-slate-100 pt-8 dark:border-slate-800">
                <div>
                    <p class="text-slate-500">Mengetahui,</p>
                    <p class="font-bold text-slate-800 dark:text-slate-200">Ketua Rayon Sukasari 1</p>
                    <div class="h-16"></div>
                    <p class="font-semibold text-slate-900 dark:text-white underline">Ketua Rayon Sukasari 1</p>
                    <p class="text-xs text-slate-500">Pengurus Rayon Sukasari 1</p>
                </div>
                <div>
                    <p class="text-slate-500">Bogor, {{ now()->translatedFormat('d F Y') }}</p>
                    <p class="font-bold text-slate-800 dark:text-slate-200">Guru Pembimbing Rayon</p>
                    <div class="h-16"></div>
                    <p class="font-semibold text-slate-900 dark:text-white underline">{{ $rayon?->guru?->name ?? 'Guru Pembimbing Sukasari 1' }}</p>
                    <p class="text-xs text-slate-500">NIP. {{ $rayon?->guru?->username ?? '-' }}</p>
                </div>
            </div>
        </x-card>
    </div>
</x-layouts.app>

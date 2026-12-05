<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Hari;
use App\Enums\KasType;
use App\Enums\PiketStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\JadwalPiket;
use App\Models\Jurusan;
use App\Models\Kegiatan;
use App\Models\Prestasi;
use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\UangKas;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;

// Controller dashboard Admin: menghitung statistik utama, grafik piket, sebaran jurusan, arus kas 6 bulan, dan poin siswa
class DashboardController extends Controller
{
    public function index(): View
    {
        $rayon = Rayon::with('guru')->where('name', 'Sukasari 1')->first() ?? Rayon::with('guru')->first();
        $rayonId = $rayon?->id;

        // Kartu statistik ringkas di bagian atas dashboard admin
        $stats = [
            'siswa_aktif' => User::siswa()->active()->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId))->count(),
            'guru' => User::where('role', UserRole::Guru->value)->count(),
            'saldo_kas' => $rayon?->saldo_kas ?? 0,
            'rombel' => Rombel::count(),
            'menunggu' => User::where('is_active', false)->count(),
            'jurusan' => Jurusan::count(),
            'prestasi' => Prestasi::verified()->count(),
            'kegiatan' => Kegiatan::count(),
        ];

        // 1. Kepatuhan Piket 5R Rayon Minggu Ini & Rekap Hari Ini
        $piketsMingguIni = JadwalPiket::whereDate('week_start', now()->startOfWeek())->get();
        $iso = now()->dayOfWeekIso;
        $hariValues = array_map(fn (Hari $h) => $h->value, Hari::cases());
        $hariIniName = ($iso >= 1 && $iso <= 5) ? $hariValues[$iso - 1] : null;
        $stats['piket_belum_hari_ini'] = $hariIniName
            ? $piketsMingguIni->filter(fn ($j) => ($j->day->value ?? $j->day) === $hariIniName && $j->status !== PiketStatus::Approved)->count()
            : 0;

        $piketChart = [
            'labels' => ['Sudah Piket', 'Belum Piket', 'Tidak Piket'],
            'counts' => [
                $piketsMingguIni->where('status', PiketStatus::Approved)->count(),
                $piketsMingguIni->where('status', PiketStatus::Pending)->count(),
                $piketsMingguIni->where('status', PiketStatus::Rejected)->count(),
            ],
        ];

        // Fallback aman untuk absensiChart
        $absensiChart = [
            'labels' => ['Sudah Piket', 'Belum Piket', 'Tidak Piket'],
            'hadir' => [$piketChart['counts'][0]],
            'terlambat' => [$piketChart['counts'][1]],
            'sakit_izin' => [0],
            'alpa' => [$piketChart['counts'][2]],
            'counts' => $piketChart['counts'],
        ];

        // 2. Sebaran Siswa per Jurusan (1 single aggregate query)
        $jurusans = Jurusan::all();
        $countsByJurusan = User::siswa()->active()
            ->when($rayonId, fn ($q) => $q->where('users.rayon_id', $rayonId))
            ->join('rombels', 'users.rombel_id', '=', 'rombels.id')
            ->selectRaw('rombels.jurusan_id, COUNT(*) as total')
            ->groupBy('rombels.jurusan_id')
            ->pluck('total', 'jurusan_id');

        $jurusanLabels = [];
        $jurusanCounts = [];
        foreach ($jurusans as $j) {
            $jurusanLabels[] = $j->kode ?: $j->nama;
            $jurusanCounts[] = (int) ($countsByJurusan[$j->id] ?? 0);
        }
        $jurusanChart = [
            'labels' => $jurusanLabels,
            'counts' => $jurusanCounts,
        ];

        // 3. Arus Kas 6 Bulan Terakhir (1 single window query)
        $kasMonths = [];
        for ($i = 5; $i >= 0; $i--) {
            $kasMonths[] = today()->copy()->subMonths($i);
        }

        $earliestKas = end($kasMonths)->copy()->startOfMonth();
        $latestKas = $kasMonths[0]->copy()->endOfMonth();

        $allKas = UangKas::whereBetween('date', [$earliestKas, $latestKas])
            ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId))
            ->get();

        $kasChart = [
            'labels' => array_map(fn ($m) => $m->translatedFormat('M Y'), $kasMonths),
            'masuk' => [],
            'keluar' => [],
        ];

        foreach ($kasMonths as $m) {
            $mYearMonth = $m->format('Y-m');
            $mKas = $allKas->filter(fn ($k) => Carbon::parse($k->date)->format('Y-m') === $mYearMonth);
            $kasChart['masuk'][] = (int) $mKas->where('type', KasType::Masuk)->sum('amount');
            $kasChart['keluar'][] = (int) $mKas->where('type', KasType::Keluar)->sum('amount');
        }

        // 4. Distribusi Poin Kedisiplinan Siswa (Eager load rombel to avoid N+1 in view)
        $siswaActive = User::siswa()->active()
            ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId))
            ->with(['rombel.jurusan'])
            ->get();

        $poinBaik = $siswaActive->where('total_poin', '>=', config('sukasari.poin.baik', 80))->count();
        $poinPerhatian = $siswaActive->whereBetween('total_poin', [config('sukasari.poin.perhatian', 50), (config('sukasari.poin.baik', 80) - 1)])->count();
        $poinKritis = $siswaActive->where('total_poin', '<', config('sukasari.poin.perhatian', 50))->count();

        $poinChart = [
            'labels' => ['Aman (≥80)', 'Perhatian (50-79)', 'Kritis (<50)'],
            'counts' => [$poinBaik, $poinPerhatian, $poinKritis],
        ];

        // Top Siswa Berprestasi & Anggota Aktif Rayon
        $topSiswa = $siswaActive->sortByDesc('total_poin')->take(8);
        $recentSiswa = $siswaActive->take(6);

        // Akun Menunggu Aktivasi
        $pending = User::with('rayon')
            ->where('is_active', false)
            ->latest()
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'pending' => $pending,
            'rayon' => $rayon,
            'rayons' => Rayon::orderBy('name')->get(),
            'piketChart' => $piketChart,
            'absensiChart' => $absensiChart,
            'jurusanChart' => $jurusanChart,
            'kasChart' => $kasChart,
            'poinChart' => $poinChart,
            'topSiswa' => $topSiswa,
            'recentSiswa' => $recentSiswa,
        ]);
    }
}

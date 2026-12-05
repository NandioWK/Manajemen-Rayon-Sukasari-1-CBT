<?php

namespace App\Http\Controllers\Guru;

use App\Enums\Hari;
use App\Enums\PiketStatus;
use App\Http\Controllers\Controller;
use App\Models\Aspirasi;
use App\Models\JadwalPiket;
use App\Models\JurnalBimbingan;
use App\Models\Rayon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller dashboard Guru Pembimbing: menampilkan ringkasan siswa binaan, progres piket, grafik poin, dan jurnal terbaru
class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $guru = $request->user();
        // Ambil rayon binaan guru, fallback ke Sukasari 1 jika belum ter-assign
        $rayon = $guru->rayon ?? Rayon::where('name', 'Sukasari 1')->first() ?? Rayon::first();

        $stats = null;
        $kritis = collect();
        $attendanceTrend = ['labels' => [], 'hadir' => [], 'terlambat' => [], 'sakit_izin' => [], 'alpa' => []];
        $piketChart = ['labels' => ['Sudah Piket', 'Belum Piket', 'Tidak Piket'], 'counts' => [0, 0, 0]];
        $poinChart = ['labels' => ['Aman (≥80)', 'Perhatian (50-79)', 'Kritis (<50)'], 'counts' => [0, 0, 0]];
        $jurnalTerbaru = collect();
        $topSiswa = collect();
        $recentSiswa = collect();
        $pending = User::with('rayon')
            ->siswa()
            ->where('is_active', false)
            ->when($rayon, fn ($q) => $q->where(fn ($w) => $w->where('rayon_id', $rayon->id)->orWhereNull('rayon_id')))
            ->latest()
            ->limit(8)
            ->get();

        if ($rayon) {
            $siswaQuery = User::siswa()->active()->where('rayon_id', $rayon->id);
            $siswaList = $siswaQuery->with('rombel')->get();
            $siswaIds = $siswaList->pluck('id');

            $piketsMingguIni = JadwalPiket::whereIn('user_id', $siswaIds)
                ->whereDate('week_start', now()->startOfWeek())
                ->get();

            $hariCases = Hari::cases();
            $hariValues = array_map(fn (Hari $h) => $h->value, $hariCases);
            $iso = now()->dayOfWeekIso;
            $hariIniName = ($iso >= 1 && $iso <= 5) ? $hariValues[$iso - 1] : null;
            $belumHariIni = $hariIniName
                ? $piketsMingguIni->filter(fn ($j) => ($j->day->value ?? $j->day) === $hariIniName && $j->status !== PiketStatus::Approved)->count()
                : 0;

            $stats = [
                'siswa' => $siswaIds->count(),
                'piket_belum_hari_ini' => $belumHariIni,
                'piket_pending' => $piketsMingguIni->where('status', PiketStatus::Pending)->count(),
                'aspirasi_menunggu' => Aspirasi::where('rayon_id', $rayon->id)->where('status', 'menunggu')->count(),
                'saldo_kas' => $rayon->saldo_kas,
                'poin_kritis' => $siswaList->where('total_poin', '<', config('sukasari.poin.perhatian', 50))->count(),
                'jurnal_bulan' => JurnalBimbingan::whereIn('user_id', $siswaIds)
                    ->whereMonth('tanggal', now()->month)
                    ->whereYear('tanggal', now()->year)
                    ->count(),
                'menunggu_aktivasi' => $pending->count(),
            ];

            // 1. Progres Piket 5R per Hari (Senin-Jumat minggu ini)
            $attendanceTrend['labels'] = $hariValues;
            foreach ($hariValues as $dayName) {
                $dayRows = $piketsMingguIni->filter(fn ($j) => ($j->day->value ?? $j->day) === $dayName);
                $attendanceTrend['hadir'][] = $dayRows->where('status', PiketStatus::Approved)->count();
                $attendanceTrend['terlambat'][] = $dayRows->where('status', PiketStatus::Pending)->count();
                $attendanceTrend['sakit_izin'][] = 0;
                $attendanceTrend['alpa'][] = $dayRows->where('status', PiketStatus::Rejected)->count();
            }

            // 2. Tingkat Penyelesaian Piket Minggu Ini
            $piketChart['counts'] = [
                $piketsMingguIni->where('status', PiketStatus::Approved)->count(),
                $piketsMingguIni->where('status', PiketStatus::Pending)->count(),
                $piketsMingguIni->where('status', PiketStatus::Rejected)->count(),
            ];

            // 3. Status Poin Rayon
            $poinAman = $siswaList->where('total_poin', '>=', config('sukasari.poin.baik', 80))->count();
            $poinPerhatian = $siswaList->whereBetween('total_poin', [config('sukasari.poin.perhatian', 50), config('sukasari.poin.baik', 80) - 1])->count();
            $poinKritisCount = $siswaList->where('total_poin', '<', config('sukasari.poin.perhatian', 50))->count();
            $poinChart['counts'] = [$poinAman, $poinPerhatian, $poinKritisCount];

            // 4. Siswa Kritis
            $kritis = $siswaList->where('total_poin', '<', config('sukasari.poin.perhatian', 50))->sortBy('total_poin')->take(5);

            // 5. Jurnal Bimbingan Terbaru
            $jurnalTerbaru = JurnalBimbingan::with(['siswa.rombel', 'guru'])
                ->whereIn('user_id', $siswaIds)
                ->latest('tanggal')
                ->limit(6)
                ->get();

            $topSiswa = $siswaList->sortByDesc('total_poin')->take(8);
            $recentSiswa = $siswaList->take(6);
        }

        return view('guru.dashboard', compact(
            'rayon', 'stats', 'kritis', 'attendanceTrend', 'piketChart', 'poinChart', 'jurnalTerbaru', 'topSiswa', 'recentSiswa', 'pending'
        ));
    }
}

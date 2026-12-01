<?php

namespace App\Http\Controllers\Shared;

use App\Enums\AbsensiStatus;
use App\Enums\KasType;
use App\Enums\PoinType;
use App\Exports\LaporanBulananExport;
use App\Http\Controllers\Concerns\ResolvesPanel;
use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\JurnalBimbingan;
use App\Models\PoinKedisiplinan;
use App\Models\Prestasi;
use App\Models\Rayon;
use App\Models\UangKas;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LaporanController extends Controller
{
    use ResolvesPanel;

    public function index(Request $request): View
    {
        $this->authorizeLaporan($request);

        $bulan = $request->integer('bulan', now()->month);
        $tahun = $request->integer('tahun', now()->year);

        $data = $this->getLaporanData($bulan, $tahun);
        $data['panel'] = $this->panel();

        return view('manage.laporan.index', $data);
    }

    public function pdf(Request $request)
    {
        $this->authorizeLaporan($request);

        $bulan = $request->integer('bulan', now()->month);
        $tahun = $request->integer('tahun', now()->year);

        $data = $this->getLaporanData($bulan, $tahun);
        $fileName = 'laporan-bulanan-sukasari1-'.$tahun.'-'.str_pad($bulan, 2, '0', STR_PAD_LEFT).'.pdf';

        return Pdf::loadView('pdf.laporan-bulanan', $data)
            ->setPaper('a4', 'portrait')
            ->download($fileName);
    }

    public function export(Request $request): BinaryFileResponse
    {
        $this->authorizeLaporan($request);

        $bulan = $request->integer('bulan', now()->month);
        $tahun = $request->integer('tahun', now()->year);

        $data = $this->getLaporanData($bulan, $tahun);
        $fileName = 'laporan-bulanan-sukasari1-'.$tahun.'-'.str_pad($bulan, 2, '0', STR_PAD_LEFT).'.xlsx';

        return Excel::download(new LaporanBulananExport($data), $fileName);
    }

    private function authorizeLaporan(Request $request): void
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $user->isGuru() || $user->canPengurus('laporan'), 403);
    }

    protected function getLaporanData(int $bulan, int $tahun): array
    {
        $startDate = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
        $endDate   = (clone $startDate)->endOfMonth();

        $rayon = Rayon::with('guru')->where('name', 'Sukasari 1')->first() ?? Rayon::with('guru')->first();
        $rayonId = $rayon?->id;

        // 1. Rekap Kas & Transaksi Kas Bulan Ini
        $kasQuery = UangKas::with(['kategori', 'creator'])
            ->whereBetween('date', [$startDate, $endDate])
            ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId));

        $kasTransactions = (clone $kasQuery)->orderBy('date')->get();
        $totalMasuk      = (int) $kasTransactions->where('type', KasType::Masuk)->sum('amount');
        $totalKeluar     = (int) $kasTransactions->where('type', KasType::Keluar)->sum('amount');
        $saldoPeriode    = $totalMasuk - $totalKeluar;

        $saldoSums = UangKas::when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId))
            ->selectRaw("
                COALESCE(SUM(CASE WHEN type = 'masuk' THEN amount ELSE 0 END), 0) -
                COALESCE(SUM(CASE WHEN type = 'keluar' THEN amount ELSE 0 END), 0) as saldo_total
            ")->first();
        $saldoTotal = (int) ($saldoSums->saldo_total ?? 0);

        // 2. Rekap Anggota & Kepatuhan Siswa (Presensi sekolah resmi dikelola via Kejar.id)
        $siswaList = User::siswa()->active()
            ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId))
            ->with('rombel')
            ->orderBy('name')
            ->get();

        $siswaIds = $siswaList->pluck('id');

        $absensiHadir     = 0;
        $absensiTerlambat = 0;
        $absensiSakit     = 0;
        $absensiIzin      = 0;
        $absensiAlpa      = 0;

        // Rekap per siswa
        $siswaRekap = $siswaList->map(function ($siswa) {
            return [
                'user' => $siswa,
                'hadir' => 0,
                'terlambat' => 0,
                'sakit' => 0,
                'izin' => 0,
                'alpa' => 0,
                'total' => 0,
                'persen' => 100,
            ];
        });

        // 3. Rekap Disiplin & Bimbingan
        $poinQuery = PoinKedisiplinan::with(['user.rombel', 'kategori'])
            ->whereIn('user_id', $siswaIds)
            ->whereBetween('created_at', [$startDate, $endDate]);

        $poinLogs         = (clone $poinQuery)->latest()->get();
        $totalApresiasi   = $poinLogs->where('type', PoinType::Prestasi)->count();
        $totalPelanggaran = $poinLogs->where('type', PoinType::Pelanggaran)->count();

        // 4. Rekap Prestasi Bulan Ini
        $prestasiBulan = Prestasi::with('user.rombel')
            ->whereIn('user_id', $siswaIds)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->get();

        // 5. Rekap Jurnal Bimbingan
        $jurnalQuery = JurnalBimbingan::with(['siswa.rombel', 'guru'])
            ->whereIn('user_id', $siswaIds)
            ->whereBetween('tanggal', [$startDate, $endDate]);

        $jurnalLogs  = (clone $jurnalQuery)->latest('tanggal')->get();
        $jurnalCount = $jurnalLogs->count();

        // 6. Top Siswa Teladan
        $topSiswa = $siswaList->sortByDesc('total_poin')->take(5);

        return [
            'rayon'            => $rayon,
            'bulan'            => $bulan,
            'tahun'            => $tahun,
            'namaBulan'        => $startDate->translatedFormat('F Y'),
            'totalMasuk'       => $totalMasuk,
            'totalKeluar'      => $totalKeluar,
            'saldoPeriode'     => $saldoPeriode,
            'saldoTotal'       => $saldoTotal,
            'kasTransactions'  => $kasTransactions,
            'absensiHadir'     => $absensiHadir,
            'absensiTerlambat' => $absensiTerlambat,
            'absensiSakit'     => $absensiSakit,
            'absensiIzin'      => $absensiIzin,
            'absensiAlpa'      => $absensiAlpa,
            'siswaRekap'       => $siswaRekap,
            'totalApresiasi'   => $totalApresiasi,
            'totalPelanggaran' => $totalPelanggaran,
            'poinLogs'         => $poinLogs,
            'prestasiBulan'    => $prestasiBulan,
            'jurnalCount'      => $jurnalCount,
            'jurnalLogs'       => $jurnalLogs,
            'topSiswa'         => $topSiswa,
        ];
    }
}

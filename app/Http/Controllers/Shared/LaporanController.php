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
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    use ResolvesPanel;

    public function index(Request $request)
    {
        $this->authorizeLaporan($request);

        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $data = $this->getLaporanData($bulan, $tahun);
        $data['panel'] = $this->panel();

        return view('manage.laporan.index', $data);
    }

    public function pdf(Request $request)
    {
        $this->authorizeLaporan($request);

        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $data = $this->getLaporanData($bulan, $tahun);
        $fileName = 'laporan-bulanan-sukasari1-' . $tahun . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) . '.pdf';

        return Pdf::loadView('pdf.laporan-bulanan', $data)
            ->setPaper('a4', 'portrait')
            ->download($fileName);
    }

    public function export(Request $request)
    {
        $this->authorizeLaporan($request);

        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        $data = $this->getLaporanData($bulan, $tahun);
        $fileName = 'laporan-bulanan-sukasari1-' . $tahun . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) . '.xlsx';

        return Excel::download(new LaporanBulananExport($data), $fileName);
    }

    private function authorizeLaporan(Request $request)
    {
        $user = $request->user();

        if (! $user->isAdmin() && ! $user->isGuru() && ! $user->canPengurus('laporan')) {
            abort(403);
        }
    }

    protected function getLaporanData($bulan, $tahun)
    {
        $bulan = (int) $bulan;
        $tahun = (int) $tahun;
        $namaBulan = Carbon::create($tahun, $bulan, 1)->translatedFormat('F Y');

        $rayon = Rayon::with('guru')->where('name', 'Sukasari 1')->first();
        if (! $rayon) {
            $rayon = Rayon::with('guru')->first();
        }
        $rayonId = $rayon ? $rayon->id : null;

        // Rekap uang kas bulan ini
        $kasQuery = UangKas::with(['kategori', 'creator'])
            ->whereMonth('date', $bulan)
            ->whereYear('date', $tahun);

        if ($rayonId) {
            $kasQuery->where('rayon_id', $rayonId);
        }

        $kasTransactions = $kasQuery->orderBy('date', 'asc')->get();
        $totalMasuk      = (int) $kasTransactions->where('type', KasType::Masuk)->sum('amount');
        $totalKeluar     = (int) $kasTransactions->where('type', KasType::Keluar)->sum('amount');
        $saldoPeriode    = $totalMasuk - $totalKeluar;

        // Total saldo kas keseluruhan
        $queryMasuk  = UangKas::where('type', KasType::Masuk);
        $queryKeluar = UangKas::where('type', KasType::Keluar);

        if ($rayonId) {
            $queryMasuk->where('rayon_id', $rayonId);
            $queryKeluar->where('rayon_id', $rayonId);
        }

        $saldoTotal = (int) $queryMasuk->sum('amount') - (int) $queryKeluar->sum('amount');

        // Daftar siswa & rekap absensi
        $siswaQuery = User::siswa()->active()->with('rombel')->orderBy('name', 'asc');
        if ($rayonId) {
            $siswaQuery->where('rayon_id', $rayonId);
        }

        $siswaList = $siswaQuery->get();
        $siswaIds  = $siswaList->pluck('id');

        $absensiBulan = Absensi::whereIn('user_id', $siswaIds)
            ->whereMonth('date', $bulan)
            ->whereYear('date', $tahun)
            ->get();

        $absensiHadir     = $absensiBulan->where('status', AbsensiStatus::Hadir)->count();
        $absensiTerlambat = $absensiBulan->where('status', AbsensiStatus::Terlambat)->count();
        $absensiSakit     = $absensiBulan->where('status', AbsensiStatus::Sakit)->count();
        $absensiIzin      = $absensiBulan->where('status', AbsensiStatus::Izin)->count();
        $absensiAlpa      = $absensiBulan->where('status', AbsensiStatus::Alpa)->count();

        $siswaRekap = [];
        foreach ($siswaList as $siswa) {
            $absenSiswa = $absensiBulan->where('user_id', $siswa->id);

            $hadir     = $absenSiswa->where('status', AbsensiStatus::Hadir)->count();
            $terlambat = $absenSiswa->where('status', AbsensiStatus::Terlambat)->count();
            $sakit     = $absenSiswa->where('status', AbsensiStatus::Sakit)->count();
            $izin      = $absenSiswa->where('status', AbsensiStatus::Izin)->count();
            $alpa      = $absenSiswa->where('status', AbsensiStatus::Alpa)->count();
            $total     = $absenSiswa->count();
            $persen    = $total > 0 ? round((($hadir + $terlambat) / $total) * 100, 1) : 0;

            $siswaRekap[] = [
                'user'      => $siswa,
                'hadir'     => $hadir,
                'terlambat' => $terlambat,
                'sakit'     => $sakit,
                'izin'      => $izin,
                'alpa'      => $alpa,
                'total'     => $total,
                'persen'    => $persen,
            ];
        }

        // Rekap poin kedisiplinan bulan ini
        $poinLogs = PoinKedisiplinan::with(['user.rombel', 'kategori'])
            ->whereIn('user_id', $siswaIds)
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalApresiasi   = $poinLogs->where('type', PoinType::Prestasi)->count();
        $totalPelanggaran = $poinLogs->where('type', PoinType::Pelanggaran)->count();

        // Rekap prestasi bulan ini
        $prestasiBulan = Prestasi::with('user.rombel')
            ->whereIn('user_id', $siswaIds)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->get();

        // Rekap jurnal bimbingan bulan ini
        $jurnalLogs = JurnalBimbingan::with(['siswa.rombel', 'guru'])
            ->whereIn('user_id', $siswaIds)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'desc')
            ->get();

        $jurnalCount = $jurnalLogs->count();

        // Top 5 siswa teladan
        $topSiswa = $siswaList->sortByDesc('total_poin')->take(5);

        return [
            'rayon'            => $rayon,
            'bulan'            => $bulan,
            'tahun'            => $tahun,
            'namaBulan'        => $namaBulan,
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

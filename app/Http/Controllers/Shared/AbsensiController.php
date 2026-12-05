<?php

namespace App\Http\Controllers\Shared;

use App\Exports\AbsensiRekapExport;
use App\Http\Controllers\Concerns\ResolvesPanel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\AbsensiStoreRequest;
use App\Models\Absensi;
use App\Models\ActivityLog;
use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\User;
use App\Services\AbsensiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

// Controller absensi harian massal dan rekap bulanan (input oleh Admin/Guru/Pengurus, rekap & ekspor oleh Admin/Guru)
class AbsensiController extends Controller
{
    use ResolvesPanel;

    public function __construct(private readonly AbsensiService $service) {}

    // Halaman form input absensi massal per tanggal (otomatis memuat status yang sudah tersimpan sebelumnya)
    public function index(Request $request): View
    {
        $this->authorizeInput($request);

        $rayonId = $this->activeRayonId($request);
        $tanggal = $request->input('date', today()->toDateString());
        $rombelId = $request->integer('rombel_id') ?: null;

        $siswas = User::with('rombel')->siswa()->active()
            ->where('rayon_id', $rayonId)
            ->when($rombelId, fn ($q) => $q->where('rombel_id', $rombelId))
            ->orderBy('name')->get();

        $existing = Absensi::whereDate('date', $tanggal)->whereIn('user_id', $siswas->pluck('id'))->get()->keyBy('user_id');

        return view('manage.absensi.index', [
            'panel' => $this->panel(),
            'rayonId' => $rayonId,
            'rayons' => $request->user()->isAdmin() ? Rayon::orderBy('name')->get() : collect(),
            'rombels' => Rombel::whereIn('id', User::siswa()->where('rayon_id', $rayonId)->pluck('rombel_id')->unique())->orderBy('nama')->get(),
            'tanggal' => $tanggal,
            'rombelId' => $rombelId,
            'siswas' => $siswas,
            'existing' => $existing,
        ]);
    }

    // Simpan absensi massal lewat AbsensiService::saveBulk (sekaligus cek penalti alpa 3x sebulan)
    public function store(AbsensiStoreRequest $request): RedirectResponse
    {
        $hasil = $this->service->saveBulk(
            $this->activeRayonId($request),
            $request->input('date'),
            $request->input('status'),
            $request->input('note', []),
            $request->file('proof', []),
            $request->user(),
        );

        ActivityLog::record('input_absensi', null, ['tanggal' => $request->input('date')] + $hasil);

        $pesan = "Absensi {$hasil['tersimpan']} siswa untuk ".Carbon::parse($request->input('date'))->translatedFormat('d F Y').' berhasil disimpan.';
        if ($hasil['alpa_otomatis'] > 0) {
            $pesan .= " {$hasil['alpa_otomatis']} siswa terkena poin otomatis karena alpa 3x bulan ini.";
        }

        return redirect()->route($this->panel().'.absensi.index', $request->only('date', 'rayon_id', 'rombel_id'))->with('success', $pesan);
    }

    // Tampilkan rekap kehadiran bulanan seluruh siswa dan kalender detail bila satu siswa dipilih
    public function rekap(Request $request): View
    {
        $this->authorizeRekap($request);

        [$rayonId, $bulan, $rombelId] = $this->rekapParams($request);
        $rekap = $this->service->rekapBulanan($rayonId, $bulan, $rombelId);

        $selected = $request->integer('user_id') ?: null;
        $records = $selected
            ? Absensi::where('user_id', $selected)->whereYear('date', $bulan->year)->whereMonth('date', $bulan->month)->get()->keyBy(fn ($a) => $a->date->toDateString())
            : collect();

        return view('manage.absensi.rekap', [
            'panel' => $this->panel(),
            'rayonId' => $rayonId,
            'rayons' => $request->user()->isAdmin() ? Rayon::orderBy('name')->get() : collect(),
            'rombels' => Rombel::whereIn('id', User::siswa()->where('rayon_id', $rayonId)->pluck('rombel_id')->unique())->orderBy('nama')->get(),
            'bulan' => $bulan,
            'rombelId' => $rombelId,
            'rekap' => $rekap,
            'target' => config('sukasari.target_kehadiran'),
            'selected' => $selected ? $rekap->first(fn ($r) => $r['user']->id === $selected)['user'] ?? null : null,
            'records' => $records,
        ]);
    }

    // Unduh rekap absensi bulanan dalam format PDF atau Excel (.xlsx) sesuai parameter ?format
    public function export(Request $request)
    {
        $this->authorizeRekap($request);

        [$rayonId, $bulan, $rombelId] = $this->rekapParams($request);
        $rekap = $this->service->rekapBulanan($rayonId, $bulan, $rombelId);
        $judul = $bulan->translatedFormat('F Y');

        if ($request->input('format') === 'pdf') {
            return Pdf::loadView('pdf.absensi-rekap', [
                'rekap' => $rekap,
                'judul' => $judul,
                'rayon' => Rayon::with('guru')->find($rayonId),
                'target' => config('sukasari.target_kehadiran'),
                'dicetak' => now(),
            ])->setPaper('a4', 'landscape')->download('rekap-absensi-'.$bulan->format('Y-m').'.pdf');
        }

        return Excel::download(new AbsensiRekapExport($rekap, $judul), 'rekap-absensi-'.$bulan->format('Y-m').'.xlsx');
    }

    // ------------------------------------------------------------------
    private function rekapParams(Request $request): array
    {
        return [
            $this->activeRayonId($request),
            Carbon::parse(($request->input('bulan') ?: now()->format('Y-m')).'-01'),
            $request->integer('rombel_id') ?: null,
        ];
    }

    // Cek hak akses input absensi: Admin, Guru, atau Pengurus yang punya kapabilitas 'absensi'
    private function authorizeInput(Request $request): void
    {
        $u = $request->user();
        abort_unless($u->isAdmin() || $u->isGuru() || $u->canPengurus('absensi'), 403);
    }

    // Cek hak akses rekap & ekspor bulanan: khusus Admin dan Guru Pembimbing
    private function authorizeRekap(Request $request): void
    {
        $u = $request->user();
        abort_unless($u->isAdmin() || $u->isGuru(), 403);
    }
}

<?php

namespace App\Http\Controllers\Shared;

use App\Enums\Hari;
use App\Http\Controllers\Concerns\ResolvesPanel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\RejectPiketRequest;
use App\Models\ActivityLog;
use App\Models\JadwalPiket;
use App\Models\Rayon;
use App\Services\PiketService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller jadwal & validasi piket 5R (dipakai oleh Admin, Guru Pembimbing, dan Koordinator Piket)
// Alur utama: lihat rekap per hari/tab -> generate jadwal otomatis -> setujui/tolak piket -> pindah hari (drag-and-drop)
class PiketController extends Controller
{
    use ResolvesPanel;

    public function __construct(private readonly PiketService $service) {}

    // Tampilkan dashboard manajemen piket mingguan beserta hitungan badge tiap tab (hari ini, selesai, belum, ditolak)
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless(
            $user->isAdmin()
                || $user->isGuru()
                || $user->canPengurus('piket.manage')
                || $user->canPengurus('piket.view'),
            403
        );

        $rayonId = $this->activeRayonId($request);
        $minggu = $this->mingguMulai($request);
        $tab = in_array($request->input('tab'), ['hari_ini', 'selesai', 'belum', 'ditolak', 'jadwal'], true)
            ? $request->input('tab')
            : 'hari_ini';

        $hariCases = Hari::cases();
        $hariValues = array_map(fn (Hari $h) => $h->value, $hariCases);
        $iso = now()->dayOfWeekIso;
        $hariIniName = ($iso >= 1 && $iso <= 5) ? $hariValues[$iso - 1] : null;
        $selectedHari = in_array($request->input('hari'), $hariValues, true)
            ? $request->input('hari')
            : ($hariIniName ?? Hari::Senin->value);

        $base = fn (): Builder => JadwalPiket::with('user.rombel', 'area')
            ->whereDate('week_start', $minggu)
            ->whereHas('user', fn ($q) => $q->where('rayon_id', $rayonId));

        // Rekap harian pada hari terpilih (default: hari ini)
        $rekapHarian = $base()->where('day', $selectedHari)->get()->sortBy(fn ($j) => $j->user?->name ?? '')->values();
        $tidakPiketHari = $rekapHarian->filter(fn ($j) => $j->status->value !== 1)->values();
        $sudahPiketHari = $rekapHarian->filter(fn ($j) => $j->status->value === 1)->values();

        $counts = [
            'hari_ini' => $tidakPiketHari->count(),
            'selesai' => $base()->where('status', 1)->count(),
            'belum' => $base()->where('status', 0)->count(),
            'ditolak' => $base()->where('status', 2)->count(),
            'jadwal' => $base()->count(),
        ];

        $query = $base();
        match ($tab) {
            'selesai' => $query->where('status', 1)->orderByDesc('upload_time')->orderByDesc('verified_time'),
            'ditolak' => $query->where('status', 2)->orderByDesc('verified_time'),
            'belum' => $query->where('status', 0)->orderBy('day'),
            default => $query,
        };

        $items = match ($tab) {
            'jadwal' => $query->get()->groupBy(fn ($j) => $j->day->value),
            'hari_ini' => $rekapHarian,
            default => $query->paginate(12)->withQueryString(),
        };

        return view('manage.piket.index', [
            'panel' => $this->panel(),
            'rayonId' => $rayonId,
            'rayons' => $user->isAdmin() ? Rayon::orderBy('name')->get() : collect(),
            'minggu' => $minggu,
            'tab' => $tab,
            'counts' => $counts,
            'items' => $items,
            'hari' => $hariCases,
            'hariIniName' => $hariIniName,
            'selectedHari' => $selectedHari,
            'rekapHarian' => $rekapHarian,
            'tidakPiketHari' => $tidakPiketHari,
            'sudahPiketHari' => $sudahPiketHari,
        ]);
    }

    // Setujui / tandai siswa Sudah Piket lewat PiketService lalu catat di log aktivitas
    public function approve(JadwalPiket $jadwal, Request $request): RedirectResponse
    {
        $this->authorize('validate', $jadwal);
        abort_if($jadwal->status->value === 1, 422, 'Siswa ini sudah tercatat piket.');

        $this->service->setujui($jadwal->load('user'), $request->user());
        ActivityLog::record('setujui_piket', $jadwal);

        return back()->with('success', "{$jadwal->user->name} berhasil ditandai Sudah Piket.");
    }

    // Tandai siswa Tidak Piket dengan alasan: PiketService otomatis kurangi poin dan kirim notifikasi
    public function reject(RejectPiketRequest $request, JadwalPiket $jadwal): RedirectResponse
    {
        $this->authorize('validate', $jadwal);
        abort_if($jadwal->status->value === 2, 422, 'Siswa ini sudah tercatat Tidak Piket.');

        $this->service->tolak($jadwal->load('user'), $request->user(), $request->validated('reason'));
        ActivityLog::record('tolak_piket', $jadwal, ['alasan' => $request->validated('reason')]);

        return back()->with('success', "{$jadwal->user->name} dicatat Tidak Piket dan poin kedisiplinan dikurangi otomatis.");
    }

    // Generate jadwal piket mingguan secara otomatis untuk semua siswa aktif yang belum terjadwal
    public function generate(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $user->isGuru(), 403);

        $rayonId = $this->activeRayonId($request);
        abort_if(! $rayonId, 422, 'Rayon belum dipilih.');

        $minggu = $this->mingguMulai($request);
        $dibuat = $this->service->generateMinggu($rayonId, $minggu);
        ActivityLog::record('generate_piket', null, ['minggu' => $minggu->toDateString(), 'dibuat' => $dibuat]);

        return redirect()->route($this->panel().'.piket.index', ['tab' => 'jadwal', 'week' => $minggu->toDateString(), 'rayon_id' => $rayonId])
            ->with($dibuat > 0 ? 'success' : 'error', $dibuat > 0
                ? "{$dibuat} jadwal piket dibuat dengan rotasi adil."
                : 'Tidak ada jadwal baru: semua siswa sudah terjadwal atau area piket belum diatur.');
    }

    // Endpoint AJAX drag-and-drop: pindahkan jadwal piket yang masih pending ke hari lain (Senin-Jumat)
    public function move(Request $request, JadwalPiket $jadwal): JsonResponse
    {
        abort_unless($request->user()->isAdmin() || $request->user()->isGuru(), 403);
        $this->authorize('validate', $jadwal);

        $data = $request->validate(['day' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat']], [], ['day' => 'Hari']);

        if ($jadwal->sudah_dilaporkan || $jadwal->status->value !== 0) {
            return response()->json(['message' => 'Jadwal yang sudah dikerjakan atau ditandai tidak bisa dipindah.'], 422);
        }

        $jadwal->update(['day' => $data['day']]);

        return response()->json(['message' => 'Dipindah ke hari '.$data['day'].'.']);
    }

    private function mingguMulai(Request $request): Carbon
    {
        return Carbon::parse($request->input('week', now()->toDateString()))->startOfWeek();
    }
}

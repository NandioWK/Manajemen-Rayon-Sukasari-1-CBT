<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\PembiasaanHarian;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller jurnal pembiasaan harian siswa: isi checklist ibadah, literasi, olahraga, dan hitung skor kepatuhan otomatis
class PembiasaanController extends Controller
{
    // Tampilkan form pembiasaan tanggal terpilih (maksimal hari ini) dan riwayat 14 hari terakhir
    public function index(Request $request): View
    {
        $user = $request->user();
        $tanggalInput = $request->input('tanggal', Carbon::today()->toDateString());

        try {
            $selectedDate = Carbon::parse($tanggalInput)->startOfDay();
            if ($selectedDate->isFuture()) {
                $selectedDate = Carbon::today();
            }
        } catch (\Throwable) {
            $selectedDate = Carbon::today();
        }

        $pembiasaanHariIni = PembiasaanHarian::firstOrNew([
            'user_id' => $user->id,
            'tanggal' => $selectedDate->toDateString(),
        ], [
            'rayon_id'         => $user->rayon_id ?? 1,
            'sholat_fardhu'    => [],
            'sholat_dhuha'     => false,
            'tadarus_literasi' => false,
            'olahraga_sehat'   => false,
            'kebaikan_harian'  => '',
            'skor_kepatuhan'   => 0,
        ]);

        // Riwayat 14 hari terakhir
        $riwayat = PembiasaanHarian::where('user_id', $user->id)
            ->where('tanggal', '>=', Carbon::today()->subDays(14)->toDateString())
            ->orderByDesc('tanggal')
            ->get();

        $rataSkor = $riwayat->isNotEmpty() ? (int) round($riwayat->avg('skor_kepatuhan')) : 0;

        return view('siswa.pembiasaan.index', [
            'pembiasaan'   => $pembiasaanHariIni,
            'selectedDate' => $selectedDate,
            'riwayat'      => $riwayat,
            'rataSkor'     => $rataSkor,
            'user'         => $user,
        ]);
    }

    // Simpan atau perbarui pembiasaan harian tanggal terpilih (firstOrNew) dan hitung skor kepatuhan 0-100%
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'tanggal'          => ['required', 'date', 'before_or_equal:today'],
            'sholat_fardhu'    => ['nullable', 'array'],
            'sholat_fardhu.*'  => ['string', 'in:subuh,dzuhur,ashar,maghrib,isya'],
            'sholat_dhuha'     => ['nullable', 'boolean'],
            'tadarus_literasi' => ['nullable', 'boolean'],
            'olahraga_sehat'   => ['nullable', 'boolean'],
            'kebaikan_harian'  => ['nullable', 'string', 'max:255'],
        ]);

        $pembiasaan = PembiasaanHarian::firstOrNew([
            'user_id' => $user->id,
            'tanggal' => $validated['tanggal'],
        ]);

        $pembiasaan->rayon_id         = $user->rayon_id ?? 1;
        $pembiasaan->sholat_fardhu    = array_values((array) ($validated['sholat_fardhu'] ?? []));
        $pembiasaan->sholat_dhuha     = $request->boolean('sholat_dhuha');
        $pembiasaan->tadarus_literasi = $request->boolean('tadarus_literasi');
        $pembiasaan->olahraga_sehat   = $request->boolean('olahraga_sehat');
        $pembiasaan->kebaikan_harian  = trim((string) ($validated['kebaikan_harian'] ?? ''));
        $pembiasaan->skor_kepatuhan   = $pembiasaan->hitungSkor();

        $pembiasaan->save();

        ActivityLog::record('isi_pembiasaan_karakter', $pembiasaan, [
            'tanggal' => $validated['tanggal'],
            'skor'    => $pembiasaan->skor_kepatuhan,
        ]);

        return back()->with('success', "Jurnal pembiasaan tanggal {$validated['tanggal']} berhasil disimpan dengan Skor Kepatuhan: {$pembiasaan->skor_kepatuhan}%.");
    }
}


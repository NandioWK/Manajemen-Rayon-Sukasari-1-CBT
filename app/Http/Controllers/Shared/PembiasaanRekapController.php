<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\PembiasaanHarian;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller rekap pembiasaan harian siswa: Guru/Admin memantau kepatuhan ibadah, olahraga, literasi, dan memberi catatan
class PembiasaanRekapController extends Controller
{
    // Tampilkan rekap pengisian pembiasaan harian seluruh siswa rayon pada tanggal yang dipilih
    public function index(Request $request): View
    {
        $user = $request->user();
        $rayonId = $user->rayon_id ?? 1;

        $tanggalInput = $request->input('tanggal', Carbon::today()->toDateString());
        try {
            $selectedDate = Carbon::parse($tanggalInput)->startOfDay();
        } catch (\Throwable) {
            $selectedDate = Carbon::today();
        }

        // Ambil semua siswa aktif Rayon Sukasari 1
        $siswaRayon = User::siswa()
            ->where('rayon_id', $rayonId)
            ->where('is_active', true)
            ->with(['rombel'])
            ->orderBy('name')
            ->get();

        // Log pembiasaan pada tanggal terpilih
        $logs = PembiasaanHarian::withoutGlobalScopes()
            ->where('rayon_id', $rayonId)
            ->where('tanggal', $selectedDate->toDateString())
            ->get()
            ->keyBy('user_id');

        $totalSiswa = $siswaRayon->count();
        $totalMengisi = $logs->count();
        $rataSkor = $totalMengisi > 0 ? (int) round($logs->avg('skor_kepatuhan')) : 0;
        $olahragaCount = $logs->where('olahraga_sehat', true)->count();
        $tadarusCount = $logs->where('tadarus_literasi', true)->count();

        $stats = [
            'total_siswa'   => $totalSiswa,
            'total_mengisi' => $totalMengisi,
            'persen_isi'    => $totalSiswa > 0 ? round(($totalMengisi / $totalSiswa) * 100, 1) : 0,
            'rata_skor'     => $rataSkor,
            'olahraga_pct'  => $totalMengisi > 0 ? round(($olahragaCount / $totalMengisi) * 100, 1) : 0,
            'tadarus_pct'   => $totalMengisi > 0 ? round(($tadarusCount / $totalMengisi) * 100, 1) : 0,
        ];

        return view('shared.pembiasaan.index', [
            'siswaRayon'   => $siswaRayon,
            'logs'         => $logs,
            'selectedDate' => $selectedDate,
            'stats'        => $stats,
        ]);
    }

    // Simpan catatan/umpan balik dari guru pembimbing pada entri pembiasaan harian siswa
    public function beriCatatan(Request $request, PembiasaanHarian $pembiasaan): RedirectResponse
    {
        $validated = $request->validate([
            'catatan_guru' => ['nullable', 'string', 'max:255'],
        ]);

        $pembiasaan->update($validated);

        return back()->with('success', 'Catatan pembiasaan siswa berhasil disimpan.');
    }
}


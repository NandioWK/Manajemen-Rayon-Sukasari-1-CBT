<?php

namespace App\Http\Controllers\Siswa;

use App\Enums\PiketStatus;
use App\Http\Controllers\Controller;
use App\Models\JadwalPiket;
use App\Models\Pengumuman;
use App\Models\PoinKedisiplinan;
use App\Models\UangKas;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller dashboard siswa: menampilkan jadwal piket minggu ini, grafik piket, pengumuman, riwayat poin, dan saldo kas rayon
class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load('rayon', 'rombel.jurusan');

        $piketBulan = JadwalPiket::where('user_id', $user->id)
            ->whereMonth('week_start', now()->month)
            ->whereYear('week_start', now()->year)
            ->get();

        $absensiChart = [
            'labels' => ['Sudah Piket', 'Belum Piket', 'Tidak Piket'],
            'counts' => [
                $piketBulan->where('status', PiketStatus::Approved)->count(),
                $piketBulan->where('status', PiketStatus::Pending)->count(),
                $piketBulan->where('status', PiketStatus::Rejected)->count(),
            ],
        ];

        $piketSaya = JadwalPiket::with('area')
            ->where('user_id', $user->id)
            ->whereDate('week_start', now()->startOfWeek())
            ->first();

        $pengumuman = Pengumuman::with('author')
            ->aktif()
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->limit(3)
            ->get();

        $notifikasi = $user->notifikasis()->latest()->limit(5)->get();

        // 5 Riwayat Poin Terakhir Siswa Ini
        $poinHistory = PoinKedisiplinan::with('kategori')
            ->where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        // Transparansi Kas Rayon
        $saldoKasRayon = $user->rayon?->saldo_kas ?? 0;
        $iuranSaya = UangKas::where('user_id', $user->id)->sum('amount');

        return view('siswa.dashboard', compact(
            'user', 'absensiChart', 'piketSaya',
            'pengumuman', 'notifikasi', 'poinHistory', 'saldoKasRayon', 'iuranSaya'
        ));
    }
}

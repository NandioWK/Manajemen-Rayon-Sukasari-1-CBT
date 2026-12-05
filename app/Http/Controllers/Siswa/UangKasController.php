<?php

namespace App\Http\Controllers\Siswa;

use App\Enums\KasType;
use App\Http\Controllers\Controller;
use App\Models\Rayon;
use App\Models\UangKas;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller transparansi kas rayon untuk siswa (hanya lihat total masuk, keluar, saldo, dan riwayat transaksi)
class UangKasController extends Controller
{
    public function index(Request $request): View
    {
        $totalMasuk  = UangKas::where('type', KasType::Masuk)->sum('amount');
        $totalKeluar = UangKas::where('type', KasType::Keluar)->sum('amount');
        $saldo       = $totalMasuk - $totalKeluar;

        $riwayat = UangKas::with(['kategori', 'creator'])
            ->orderByDesc('date')
            ->paginate(15);

        return view('siswa.kas.index', [
            'saldo'        => $saldo,
            'totalMasuk'   => $totalMasuk,
            'totalKeluar'  => $totalKeluar,
            'riwayat'      => $riwayat,
            'rayon'        => Rayon::first(),
        ]);
    }
}


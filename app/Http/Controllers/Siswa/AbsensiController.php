<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Siswa: riwayat & kalender absensi. */
class AbsensiController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $bulan = now()->startOfMonth();

        $records = $user->absensis()
            ->whereYear('date', $bulan->year)->whereMonth('date', $bulan->month)
            ->get()->keyBy(fn ($a) => $a->date->toDateString());

        return view('siswa.absensi.index', [
            'hariIni' => $records->get(today()->toDateString()),
            'bulan' => $bulan,
            'records' => $records,
            'riwayat' => $user->absensis()->latest('date')->limit(10)->get(),
        ]);
    }
}

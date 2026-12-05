<?php

namespace App\Http\Controllers\Siswa;

use App\Models\JurnalBimbingan;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller riwayat jurnal bimbingan siswa (hanya menampilkan catatan yang is_private = false)
class JurnalController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $baseQuery = JurnalBimbingan::where('user_id', $user->id)
            ->where('is_private', false);

        $riwayat = (clone $baseQuery)
            ->with(['guru'])
            ->orderByDesc('tanggal')
            ->paginate(15);

        $stats = [
            'total'   => (clone $baseQuery)->count(),
            'terbuka' => (clone $baseQuery)->where('status', 'open')->count(),
            'selesai' => (clone $baseQuery)->where('status', 'selesai')->count(),
        ];

        return view('siswa.jurnal.index', [
            'riwayat' => $riwayat,
            'stats'   => $stats,
        ]);
    }
}


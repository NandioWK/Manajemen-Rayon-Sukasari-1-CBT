<?php

namespace App\Http\Controllers\Siswa;

use App\Enums\PoinType;
use App\Http\Controllers\Controller;
use App\Models\PoinKedisiplinan;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller riwayat poin siswa: tampilkan daftar apresiasi dan pelanggaran serta total poin saat ini
class PoinController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $riwayat = PoinKedisiplinan::with(['kategori', 'creator'])
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->paginate(15);

        $totalApresiasi  = PoinKedisiplinan::where('user_id', $user->id)->where('type', PoinType::Prestasi)->sum('point_value');
        $totalPelanggaran = PoinKedisiplinan::where('user_id', $user->id)->where('type', PoinType::Pelanggaran)->sum('point_value');
        $netPoin          = $totalApresiasi - $totalPelanggaran;

        return view('siswa.poin.index', [
            'riwayat'          => $riwayat,
            'totalApresiasi'   => $totalApresiasi,
            'totalPelanggaran' => $totalPelanggaran,
            'netPoin'          => $netPoin,
            'user'             => $user,
        ]);
    }
}


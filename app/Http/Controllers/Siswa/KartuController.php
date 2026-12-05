<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

// Controller cetak kartu anggota rayon siswa dalam format PDF dilengkapi QR Code dari NIS/username
class KartuController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user()->load('rayon', 'rombel.jurusan');
        $qr = base64_encode((string) QrCode::format('svg')->size(200)->margin(0)->generate($user->username));

        return Pdf::loadView('pdf.kartu', compact('user', 'qr'))
            ->setPaper([0, 0, 420, 300])
            ->download('kartu-anggota-'.$user->username.'.pdf');
    }
}

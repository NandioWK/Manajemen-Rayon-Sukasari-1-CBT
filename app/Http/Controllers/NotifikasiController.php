<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// Controller AJAX untuk ikon lonceng notifikasi di navbar
class NotifikasiController extends Controller
{
    // Ambil jumlah dan 8 notifikasi terbaru yang belum dibaca (dipanggil berkala setiap 30 detik)
    public function unread(Request $request): JsonResponse
    {
        $query = $request->user()->notifikasis()->unread();

        return response()->json([
            'count' => (clone $query)->count(),
            'items' => $query->latest()->limit(8)->get()->map(fn (Notifikasi $n) => [
                'id' => $n->id,
                'judul' => $n->judul,
                'pesan' => $n->pesan,
                'link' => $n->link,
                'waktu' => $n->created_at->diffForHumans(),
            ]),
        ]);
    }

    // Tandai satu notifikasi milik user sendiri sebagai sudah dibaca
    public function read(Request $request, Notifikasi $notifikasi): JsonResponse
    {
        abort_unless($notifikasi->user_id === $request->user()->id, 403);

        $notifikasi->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }

    // Tandai semua notifikasi belum dibaca milik user sebagai sudah dibaca
    public function readAll(Request $request): JsonResponse
    {
        $request->user()->notifikasis()->unread()->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }
}

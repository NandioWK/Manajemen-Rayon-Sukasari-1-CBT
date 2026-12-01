<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    /** Dipanggil polling 30 detik oleh lonceng di navbar. */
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

    public function read(Request $request, Notifikasi $notifikasi): JsonResponse
    {
        abort_unless($notifikasi->user_id === $request->user()->id, 403);

        $notifikasi->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }

    public function readAll(Request $request): JsonResponse
    {
        $request->user()->notifikasis()->unread()->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }
}

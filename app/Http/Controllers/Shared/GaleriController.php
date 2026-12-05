<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Concerns\ResolvesPanel;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Galeri;
use App\Models\Kegiatan;
use App\Models\Rayon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

// Controller galeri dokumentasi foto rayon: lihat koleksi foto, multi-upload per kegiatan, dan hapus foto
class GaleriController extends Controller
{
    use ResolvesPanel;

    // Tampilkan grid foto galeri dengan filter berdasarkan kegiatan rayon
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $user->isGuru() || $user->canPengurus('galeri'), 403);
        $this->authorize('viewAny', Galeri::class);

        $kegiatanId = $request->integer('kegiatan_id');

        $query = Galeri::with(['kegiatan', 'uploader'])
            ->when($kegiatanId, fn ($q) => $q->where('kegiatan_id', $kegiatanId))
            ->latest();

        $fotos     = $query->paginate(18)->withQueryString();
        $kegiatans = Kegiatan::orderByDesc('tanggal_mulai')->get(['id', 'judul']);

        $stats = [
            'total'          => Galeri::count(),
            'total_kegiatan' => Kegiatan::has('galeris')->count(),
        ];

        return view('manage.galeri.index', [
            'panel'      => $this->panel(),
            'fotos'      => $fotos,
            'kegiatans'  => $kegiatans,
            'stats'      => $stats,
            'kegiatanId' => $kegiatanId,
        ]);
    }

    // Simpan multi-upload foto ke storage/app/public/galeri dan catat masing-masing ke tabel galeris
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Galeri::class);

        $validated = $request->validate([
            'judul'       => ['required', 'string', 'max:200'],
            'kegiatan_id' => ['nullable', 'exists:kegiatans,id'],
            'fotos'       => ['required', 'array', 'min:1'],
            'fotos.*'     => ['file', 'image', 'max:5120'], // max 5MB per image
        ]);

        $rayonId = Rayon::first()?->id ?? 1;
        $count   = 0;

        foreach ($validated['fotos'] as $file) {
            $path = $file->store('galeri', 'public');

            $galeri = Galeri::create([
                'rayon_id'    => $rayonId,
                'kegiatan_id' => $validated['kegiatan_id'] ?? null,
                'judul'       => $validated['judul'],
                'file_path'   => $path,
                'tipe'        => 'foto',
                'uploaded_by' => $request->user()->id,
            ]);

            $count++;
        }

        ActivityLog::record('upload_galeri', null, [
            'judul'  => $validated['judul'],
            'jumlah' => $count,
        ]);

        return redirect()->route($this->panel() . '.galeri.index')
            ->with('success', "{$count} foto berhasil diunggah ke Galeri Rayon Sukasari 1.");
    }

    // Hapus file fisik foto dari storage public lalu hapus record-nya di database
    public function destroy(Galeri $galeri): RedirectResponse
    {
        $this->authorize('delete', $galeri);

        if ($galeri->file_path && Storage::disk('public')->exists($galeri->file_path)) {
            Storage::disk('public')->delete($galeri->file_path);
        }

        $judul = $galeri->judul;
        $galeri->delete();
        ActivityLog::record('hapus_foto_galeri', null, ['judul' => $judul]);

        return redirect()->route($this->panel() . '.galeri.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}


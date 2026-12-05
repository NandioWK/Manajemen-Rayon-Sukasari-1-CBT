<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Sertifikat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller verifikasi sertifikat keahlian & lisensi yang diajukan siswa (Admin & Guru Pembimbing)
class SertifikatVerifikasiController extends Controller
{
    // Tampilkan daftar sertifikat siswa di rayon beserta filter status, jenis, dan pencarian
    public function index(Request $request): View
    {
        $user = auth()->user();
        $rayonId = $user->rayon_id;

        $query = Sertifikat::query()
            ->with(['user.rombel.jurusan'])
            ->when($rayonId, fn ($q) => $q->whereHas('user', fn ($u) => $u->where('rayon_id', $rayonId)))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('jenis'), fn ($q) => $q->where('jenis', $request->jenis))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = "%{$request->search}%";
                $q->where(function ($w) use ($term) {
                    $w->where('nama', 'like', $term)
                        ->orWhere('penerbit', 'like', $term)
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term)->orWhere('username', 'like', $term));
                });
            });

        $sertifikats = $query->latest()->paginate(15)->withQueryString();

        $baseCount = Sertifikat::query()
            ->when($rayonId, fn ($q) => $q->whereHas('user', fn ($u) => $u->where('rayon_id', $rayonId)));

        $stats = [
            'total'    => (clone $baseCount)->count(),
            'pending'  => (clone $baseCount)->where('status', 'pending')->count(),
            'verified' => (clone $baseCount)->where('status', 'verified')->count(),
            'rejected' => (clone $baseCount)->where('status', 'rejected')->count(),
        ];

        return view('shared.sertifikat.index', compact('sertifikats', 'stats'));
    }

    // Setujui sertifikat siswa (ubah status ke verified agar tampil di Portal Publik)
    public function verify(Request $request, Sertifikat $sertifikat): RedirectResponse
    {
        $this->authorizeRayon($sertifikat);

        $sertifikat->update([
            'status'  => 'verified',
            'catatan' => $request->input('catatan', 'Disetujui dan diverifikasi oleh guru pembimbing.'),
        ]);

        return back()->with('success', "Sertifikat '{$sertifikat->nama}' berhasil diverifikasi.");
    }

    // Tolak sertifikat siswa dengan wajib menyertakan alasan penolakan di kolom catatan
    public function reject(Request $request, Sertifikat $sertifikat): RedirectResponse
    {
        $this->authorizeRayon($sertifikat);

        $request->validate([
            'catatan' => ['required', 'string', 'max:500'],
        ]);

        $sertifikat->update([
            'status'  => 'rejected',
            'catatan' => $request->catatan,
        ]);

        return back()->with('warning', "Sertifikat '{$sertifikat->nama}' ditolak.");
    }

    // Pastikan guru hanya bisa memverifikasi sertifikat siswa dari rayon binaannya sendiri
    private function authorizeRayon(Sertifikat $sertifikat): void
    {
        $user = auth()->user();
        if ($user->isAdmin()) {
            return;
        }

        if ($user->rayon_id && $sertifikat->user?->rayon_id !== $user->rayon_id) {
            abort(403, 'Anda tidak berwenang memverifikasi sertifikat siswa di luar rayon Anda.');
        }
    }
}


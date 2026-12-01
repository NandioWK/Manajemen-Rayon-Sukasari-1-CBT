<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Sertifikat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SertifikatController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $sertifikats = $user->sertifikats()
            ->latest('tanggal_terbit')
            ->paginate(10);

        $stats = [
            'total'    => $user->sertifikats()->count(),
            'verified' => $user->sertifikats()->where('status', 'verified')->count(),
            'pending'  => $user->sertifikats()->where('status', 'pending')->count(),
            'rejected' => $user->sertifikats()->where('status', 'rejected')->count(),
        ];

        return view('siswa.sertifikat.index', compact('sertifikats', 'stats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'             => ['required', 'string', 'max:255'],
            'penerbit'         => ['required', 'string', 'max:255'],
            'nomor_sertifikat' => ['nullable', 'string', 'max:100'],
            'jenis'            => ['required', 'string', 'in:kompetensi,pelatihan,bahasa,organisasi,magang,kejuaraan,lainnya'],
            'tanggal_terbit'   => ['required', 'date'],
            'berlaku_sampai'   => ['nullable', 'date', 'after_or_equal:tanggal_terbit'],
            'file'             => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'], // 5MB max
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('sertifikats', 'public');
        }

        Sertifikat::create([
            'user_id'          => auth()->id(),
            'nama'             => $validated['nama'],
            'penerbit'         => $validated['penerbit'],
            'nomor_sertifikat' => $validated['nomor_sertifikat'] ?? null,
            'jenis'            => $validated['jenis'],
            'tanggal_terbit'   => $validated['tanggal_terbit'],
            'berlaku_sampai'   => $validated['berlaku_sampai'] ?? null,
            'file_url'         => $filePath,
            'status'           => 'pending',
        ]);

        return redirect()->route('siswa.sertifikat.index')->with('success', 'Sertifikat berhasil diunggah dan menunggu verifikasi guru pembimbing.');
    }

    public function destroy(Sertifikat $sertifikat): RedirectResponse
    {
        abort_unless($sertifikat->user_id === auth()->id(), 403);

        if ($sertifikat->file_url && Storage::disk('public')->exists($sertifikat->file_url)) {
            Storage::disk('public')->delete($sertifikat->file_url);
        }

        $sertifikat->delete();

        return redirect()->route('siswa.sertifikat.index')->with('success', 'Sertifikat berhasil dihapus.');
    }
}


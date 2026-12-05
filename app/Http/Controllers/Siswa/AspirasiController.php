<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Aspirasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller kotak aspirasi & konseling sebaya untuk siswa: kirim laporan (bisa anonim) dan pantau status tanggapannya
class AspirasiController extends Controller
{
    // Tampilkan daftar aspirasi milik siswa yang login beserta ringkasan statusnya
    public function index(Request $request): View
    {
        $user = $request->user();

        $aspirasis = Aspirasi::where('user_id', $user->id)
            ->with('penanggap')
            ->latest()
            ->paginate(10);

        $stats = [
            'total'    => Aspirasi::where('user_id', $user->id)->count(),
            'menunggu' => Aspirasi::where('user_id', $user->id)->menunggu()->count(),
            'diproses' => Aspirasi::where('user_id', $user->id)->diproses()->count(),
            'selesai'  => Aspirasi::where('user_id', $user->id)->selesai()->count(),
        ];

        return view('siswa.aspirasi.index', [
            'aspirasis' => $aspirasis,
            'stats'     => $stats,
            'user'      => $user,
        ]);
    }

    // Simpan aspirasi/konseling baru dari siswa (status awal menunggu, opsi is_anonim menyembunyikan nama di tampilan)
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'kategori'  => ['required', 'string', 'in:peer_counseling,anti_bullying,aspirasi_rayon,keluhan_fasilitas'],
            'judul'     => ['required', 'string', 'max:200'],
            'isi'       => ['required', 'string', 'max:3000'],
            'is_anonim' => ['nullable', 'boolean'],
        ]);

        $validated['rayon_id']  = $user->rayon_id ?? 1;
        $validated['user_id']   = $user->id;
        $validated['is_anonim'] = $request->boolean('is_anonim');
        $validated['status']    = 'menunggu';

        $aspirasi = Aspirasi::create($validated);

        ActivityLog::record('kirim_aspirasi', $aspirasi, [
            'kategori'  => $validated['kategori'],
            'is_anonim' => $validated['is_anonim'],
        ]);

        return back()->with('success', 'Suara & aspirasi Anda berhasil dikirim ke Guru Pembimbing dan Admin Rayon Sukasari 1. Kerahasiaan Anda terjamin.');
    }
}


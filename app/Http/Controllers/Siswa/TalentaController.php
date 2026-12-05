<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Talenta;
use App\Models\TalentaKarya;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

// Controller profil talenta & portofolio karya siswa (otomatis dibuat saat pertama kali dibuka)
class TalentaController extends Controller
{
    // Tampilkan halaman edit profil talenta, daftar karya portofolio, dan sertifikat siswa
    public function index(Request $request): View
    {
        $user    = $request->user();
        $talenta = Talenta::firstOrCreate(
            ['user_id' => $user->id],
            [
                'headline'       => 'Siswa SMK Wikrama Bogor - Rayon Sukasari 1',
                'bio'            => '',
                'keahlian'       => [],
                'minat'          => '',
                'is_verified'    => true,
                'is_featured'    => false,
            ]
        );

        $talenta->load('karyas');
        $user->load(['sertifikats' => fn ($q) => $q->orderByDesc('tanggal_terbit')]);

        return view('siswa.talenta.index', [
            'talenta'     => $talenta,
            'user'        => $user,
            'sertifikats' => $user->sertifikats,
        ]);
    }

    // Perbarui profil talenta: pecah input keahlian dipisah koma menjadi array JSON, simpan bio dan tautan portofolio
    public function update(Request $request): RedirectResponse
    {
        $user    = $request->user();
        $talenta = Talenta::firstOrCreate(['user_id' => $user->id]);

        $validated = $request->validate([
            'headline'            => ['required', 'string', 'max:200'],
            'bio'                 => ['nullable', 'string', 'max:1000'],
            'keahlian_raw'        => ['nullable', 'string'],
            'minat'               => ['nullable', 'string', 'max:255'],
            'status_ketersediaan' => ['nullable', 'string', 'in:tersedia,sedang_pkl,tidak_tersedia'],
            'peluang_dicari'      => ['nullable', 'array'],
            'peluang_dicari.*'    => ['string', 'max:50'],
            'portofolio_url'      => ['nullable', 'url', 'max:255'],
            'github'              => ['nullable', 'string', 'max:255'],
            'linkedin'            => ['nullable', 'string', 'max:255'],
        ]);

        $skills = [];
        if (!empty($validated['keahlian_raw'])) {
            $skills = array_values(array_filter(array_map('trim', explode(',', $validated['keahlian_raw']))));
        }
        $validated['keahlian'] = $skills;
        unset($validated['keahlian_raw']);

        $validated['status_ketersediaan'] = $request->input('status_ketersediaan', 'tersedia');
        $validated['peluang_dicari'] = array_values(array_filter((array) $request->input('peluang_dicari', [])));

        $talenta->update($validated);
        ActivityLog::record('update_talenta', $talenta, ['user' => $user->name]);

        return back()->with('success', 'Profil talenta & ketersediaan Anda berhasil disimpan.');
    }

    // Tambah item karya portofolio baru (beserta gambar thumbnail opsional) ke profil talenta siswa
    public function storeKarya(Request $request): RedirectResponse
    {
        $user    = $request->user();
        $talenta = Talenta::where('user_id', $user->id)->firstOrFail();

        $validated = $request->validate([
            'judul'     => ['required', 'string', 'max:200'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'link'      => ['nullable', 'url', 'max:255'],
            'gambar'    => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('talenta', 'public');
        }

        $validated['talenta_id'] = $talenta->id;
        TalentaKarya::create($validated);

        ActivityLog::record('tambah_karya_talenta', $talenta, ['judul' => $validated['judul']]);

        return back()->with('success', 'Karya portofolio berhasil ditambahkan.');
    }

    // Hapus karya portofolio milik siswa (hanya pemilik atau admin yang boleh menghapus)
    public function destroyKarya(TalentaKarya $karya): RedirectResponse
    {
        $user    = request()->user();
        $talenta = $karya->talenta;

        if ($talenta->user_id !== $user->id && !$user->isAdmin()) {
            abort(403);
        }

        if ($karya->gambar && Storage::disk('public')->exists($karya->gambar)) {
            Storage::disk('public')->delete($karya->gambar);
        }

        $karya->delete();

        return back()->with('success', 'Karya portofolio berhasil dihapus.');
    }
}


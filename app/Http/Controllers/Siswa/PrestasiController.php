<?php

namespace App\Http\Controllers\Siswa;

use App\Enums\StatusVerifikasi;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Prestasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller pengajuan prestasi mandiri oleh siswa (status awal pending sampai diverifikasi guru pembimbing)
class PrestasiController extends Controller
{
    // Tampilkan daftar prestasi milik siswa yang login dan ringkasan status verifikasinya
    public function index(Request $request): View
    {
        $user = $request->user();

        $prestasis = Prestasi::where('user_id', $user->id)
            ->latest('tanggal')
            ->paginate(12);

        $stats = [
            'total'    => Prestasi::where('user_id', $user->id)->count(),
            'verified' => Prestasi::where('user_id', $user->id)->where('status_verifikasi', StatusVerifikasi::Verified)->count(),
            'pending'  => Prestasi::where('user_id', $user->id)->where('status_verifikasi', StatusVerifikasi::Pending)->count(),
        ];

        return view('siswa.prestasi.index', [
            'prestasis' => $prestasis,
            'stats'     => $stats,
        ]);
    }

    // Tampilkan form pengajuan prestasi mandiri oleh siswa
    public function create(): View
    {
        return view('siswa.prestasi.form', [
            'prestasi'  => new Prestasi(['tanggal' => now()->toDateString()]),
            'tingkats'  => [
                'sekolah'       => 'Tingkat Sekolah',
                'kota'          => 'Kota / Kabupaten',
                'provinsi'      => 'Provinsi',
                'nasional'      => 'Nasional',
                'internasional' => 'Internasional',
            ],
            'kategoris' => [
                'akademik'     => 'Akademik',
                'non_akademik' => 'Non-Akademik / Olahraga / Seni',
            ],
        ]);
    }

    // Simpan pengajuan prestasi siswa (status otomatis Pending agar dicek guru sebelum tampil di Portal Publik)
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul'         => ['required', 'string', 'max:200'],
            'tingkat'       => ['required', 'in:sekolah,kota,provinsi,nasional,internasional'],
            'kategori'      => ['required', 'in:akademik,non_akademik'],
            'peringkat'     => ['required', 'string', 'max:50'],
            'tanggal'       => ['required', 'date'],
            'penyelenggara' => ['required', 'string', 'max:150'],
            'sertifikat'    => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ]);

        $validated['user_id']           = $request->user()->id;
        $validated['status_verifikasi'] = StatusVerifikasi::Pending;

        if ($request->hasFile('sertifikat')) {
            $validated['sertifikat'] = $request->file('sertifikat')->store('prestasi', 'public');
        }

        $prestasi = Prestasi::create($validated);
        ActivityLog::record('ajukan_prestasi', $prestasi, ['judul' => $prestasi->judul]);

        return redirect()->route('siswa.prestasi.index')
            ->with('success', 'Pengajuan prestasi berhasil dikirim! Menunggu verifikasi dari pembimbing.');
    }
}


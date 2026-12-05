<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\UploadPiketRequest;
use App\Models\ActivityLog;
use App\Models\JadwalPiket;
use App\Services\PiketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller piket 5R siswa: lihat jadwal piket minggu ini dan kirim laporan checklist tugas 5R
class PiketController extends Controller
{
    // Tampilkan jadwal piket minggu berjalan, riwayat 12 piket terakhir, dan daftar checklist 5R
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('siswa.piket.index', [
            'minggu' => JadwalPiket::with('area')->where('user_id', $user->id)
                ->whereDate('week_start', now()->startOfWeek())->get(),
            'riwayat' => JadwalPiket::with('area')->where('user_id', $user->id)
                ->latest('week_start')->limit(12)->get(),
            'daftarTugas5R' => JadwalPiket::DAFTAR_TUGAS_5R,
        ]);
    }

    // Kirim laporan checklist 5R siswa: validasi kepemilikan jadwal & tanggal tidak boleh masa depan, lalu proses lewat PiketService
    public function upload(UploadPiketRequest $request, JadwalPiket $jadwal, PiketService $service): RedirectResponse
    {
        $this->authorize('upload', $jadwal);

        abort_if($jadwal->status->value === 1 && $jadwal->verified_by !== null, 422, 'Piket ini sudah dicatat pembimbing.');
        abort_if($jadwal->status->value === 2, 422, 'Jadwal piket ini sudah berstatus Tidak Piket.');
        abort_if($jadwal->tanggal->isFuture(), 422, 'Belum waktunya piket. Laporkan piket pada hari jadwal Anda.');

        $service->laporkanKegiatan(
            $jadwal,
            $request->validated('tugas_selesai', []),
            $request->validated('catatan_kegiatan')
        );
        ActivityLog::record('lapor_piket', $jadwal);

        return back()->with('success', 'Kegiatan piket berhasil disimpan. Status Anda kini Sudah Piket!');
    }
}

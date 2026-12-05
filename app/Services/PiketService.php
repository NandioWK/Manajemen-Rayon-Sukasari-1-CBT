<?php

namespace App\Services;

use App\Enums\Hari;
use App\Models\AreaPiket;
use App\Models\JadwalPiket;
use App\Models\Notifikasi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

// Service untuk generate jadwal piket mingguan, pelaporan kegiatan siswa, dan validasi oleh guru/koordinator
class PiketService
{
    public const KATEGORI_TIDAK_PIKET = 'Tidak piket';

    public function __construct(
        private readonly ImageService $images,
        private readonly PoinService $poin,
    ) {}

    // Generate jadwal piket mingguan secara adil:
    // urutkan siswa yang paling sedikit riwayat piketnya, lalu bagi merata ke Senin-Jumat dan tiap area piket
    public function generateMinggu(int $rayonId, Carbon $mingguMulai): int
    {
        $areas = AreaPiket::withoutGlobalScopes()->where('rayon_id', $rayonId)->pluck('id')->values();

        if ($areas->isEmpty()) {
            return 0;
        }

        // Ambil siswa yang sudah punya jadwal di minggu ini supaya tidak dobel
        $sudah = JadwalPiket::whereDate('week_start', $mingguMulai)->pluck('user_id');

        // Urutkan berdasarkan jumlah piket paling sedikit, lalu acak jika jumlahnya sama
        $siswas = User::siswa()->active()->where('rayon_id', $rayonId)
            ->whereNotIn('id', $sudah)
            ->withCount('jadwalPikets')
            ->orderBy('jadwal_pikets_count')
            ->inRandomOrder()
            ->get();

        $hari = Hari::cases();
        $dibuat = 0;

        // Simpan semua jadwal baru sekaligus dalam satu transaksi
        DB::transaction(function () use ($siswas, $areas, $hari, $mingguMulai, &$dibuat) {
            foreach ($siswas->values() as $i => $siswa) {
                JadwalPiket::create([
                    'user_id' => $siswa->id,
                    'area_piket_id' => $areas[($i + intdiv($i, 5)) % $areas->count()],
                    'day' => $hari[$i % 5]->value,
                    'week_start' => $mingguMulai->toDateString(),
                    'status' => 0,
                ]);
                $dibuat++;
            }
        });

        return $dibuat;
    }

    // Siswa melaporkan kegiatan piket yang sudah dikerjakan (checklist tugas 5R + catatan)
    // Status langsung diubah menjadi 1 (Sudah Piket)
    public function laporkanKegiatan(JadwalPiket $jadwal, array $tugasSelesai = [], ?string $catatanKegiatan = null): JadwalPiket
    {
        if ($jadwal->proof_file) {
            $this->images->delete($jadwal->proof_file);
        }

        $tugas = array_values(array_filter(array_map('trim', $tugasSelesai)));
        $catatan = $catatanKegiatan !== null ? trim($catatanKegiatan) : null;

        $jadwal->update([
            'proof_file' => null,
            'tugas_selesai' => $tugas ?: null,
            'catatan_kegiatan' => $catatan !== '' ? $catatan : null,
            'upload_time' => now(),
            'status' => 1,
            'reject_reason' => null,
            'verified_by' => null,
            'verified_time' => now(),
        ]);

        return $jadwal;
    }

    // Alias lama kalau masih ada pemanggilan upload dengan file
    public function upload(JadwalPiket $jadwal, UploadedFile $foto): JadwalPiket
    {
        return $this->laporkanKegiatan($jadwal, ['Piket area selesai'], 'Dilaporkan');
    }

    // Guru/Koordinator menandai jadwal piket sudah selesai (status = 1) dan kirim notifikasi ke siswa
    public function setujui(JadwalPiket $jadwal, User $guru): JadwalPiket
    {
        $jadwal->update([
            'status' => 1,
            'verified_time' => now(),
            'verified_by' => $guru->id,
            'reject_reason' => null,
        ]);

        Notifikasi::create([
            'user_id' => $jadwal->user_id,
            'judul' => 'Piket dicatat selesai',
            'pesan' => 'Jadwal piket Anda hari '.$jadwal->day->value.' telah dicatat sudah dilaksanakan.',
            'link' => route('siswa.piket.index'),
        ]);

        return $jadwal;
    }

    // Guru/Koordinator menandai siswa tidak piket:
    // status diubah jadi 2 (Ditolak/Tidak Piket) dan otomatis potong poin kedisiplinan dalam 1 transaksi
    public function tolak(JadwalPiket $jadwal, User $guru, string $alasan): JadwalPiket
    {
        return DB::transaction(function () use ($jadwal, $guru, $alasan) {
            $jadwal->update([
                'status' => 2,
                'verified_time' => now(),
                'verified_by' => $guru->id,
                'reject_reason' => $alasan,
            ]);

            $kategori = $this->poin->kategori(self::KATEGORI_TIDAK_PIKET);

            // Potong poin default -10 (atau sesuai kategori di master data) dan kirim notifikasi
            $this->poin->record(
                $jadwal->user,
                'Tidak melaksanakan piket',
                'Jadwal piket hari '.$jadwal->day->value.' tercatat tidak dilaksanakan. Keterangan: '.$alasan,
                $kategori?->poin_default ?? -10,
                $kategori,
                $guru,
            );

            return $jadwal;
        });
    }
}

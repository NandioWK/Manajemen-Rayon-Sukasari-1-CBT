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

class PiketService
{
    public const KATEGORI_TIDAK_PIKET = 'Tidak piket';

    public function __construct(
        private readonly ImageService $images,
        private readonly PoinService $poin,
    ) {}

    /**
     * Generator jadwal otomatis dengan rotasi adil:
     * siswa yang paling jarang piket (riwayat terbanyak sedikit) diprioritaskan, lalu dibagi rata ke Senin-Jumat.
     *
     * @return int jumlah jadwal baru
     */
    public function generateMinggu(int $rayonId, Carbon $mingguMulai): int
    {
        $areas = AreaPiket::withoutGlobalScopes()->where('rayon_id', $rayonId)->pluck('id')->values();

        if ($areas->isEmpty()) {
            return 0;
        }

        $sudah = JadwalPiket::whereDate('week_start', $mingguMulai)->pluck('user_id');

        $siswas = User::siswa()->active()->where('rayon_id', $rayonId)
            ->whereNotIn('id', $sudah)
            ->withCount('jadwalPikets')
            ->orderBy('jadwal_pikets_count')
            ->inRandomOrder()
            ->get();

        $hari = Hari::cases();
        $dibuat = 0;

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

    /**
     * Siswa melaporkan kegiatan piket yang sudah dilakukan (tanpa foto/validasi foto).
     * Status langsung ditandai Sudah Piket (1).
     */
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

    /** Alias kompatibilitas bila masih dipanggil dengan file. */
    public function upload(JadwalPiket $jadwal, UploadedFile $foto): JadwalPiket
    {
        return $this->laporkanKegiatan($jadwal, ['Piket area selesai'], 'Dilaporkan');
    }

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

    /**
     * Transaksi (c): tandai siswa tidak melaksanakan piket -> status 2 + poin otomatis berkurang + notifikasi.
     */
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

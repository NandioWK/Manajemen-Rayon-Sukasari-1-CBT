<?php

namespace App\Services;

use App\Enums\PoinType;
use App\Models\KategoriPelanggaran;
use App\Models\Notifikasi;
use App\Models\PoinKedisiplinan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

// Service pengelolaan poin kedisiplinan dan apresiasi siswa
// Semua aksi tambah/ubah/hapus dibungkus DB::transaction supaya kolom users.total_poin selalu akurat
class PoinService
{
    // Catat poin baru ($point negatif untuk pelanggaran, positif untuk apresiasi), update total_poin siswa, dan buat notifikasi
    public function record(
        User $siswa,
        string $title,
        string $description,
        int $point,
        ?KategoriPelanggaran $kategori = null,
        ?User $by = null,
        bool $sendWa = false,
    ): PoinKedisiplinan {
        return DB::transaction(function () use ($siswa, $title, $description, $point, $kategori, $by, $sendWa) {
            $poin = PoinKedisiplinan::create([
                'user_id' => $siswa->id,
                'kategori_pelanggaran_id' => $kategori?->id,
                'type' => $point < 0 ? PoinType::Pelanggaran->value : PoinType::Prestasi->value,
                'title' => $title,
                'description' => $description,
                'point_value' => $point,
                'send_wa' => $sendWa,
                'created_by' => $by?->id,
            ]);

            // Update total_poin siswa secara langsung di DB (atomic increment)
            User::whereKey($siswa->id)->increment('total_poin', $point);

            // Kirim notifikasi ke akun siswa yang bersangkutan
            Notifikasi::create([
                'user_id' => $siswa->id,
                'judul' => $point < 0 ? 'Poin kedisiplinan berkurang' : 'Apresiasi diterima',
                'pesan' => ($point > 0 ? '+' : '').$point.' poin: '.$title,
                'link' => route('dashboard'),
            ]);

            return $poin;
        });
    }

    // Cari data kategori pelanggaran berdasarkan namanya
    public function kategori(string $nama): ?KategoriPelanggaran
    {
        return KategoriPelanggaran::where('nama', $nama)->first();
    }

    // Ubah catatan poin dan hitung selisihnya (delta) agar total_poin siswa tetap cocok
    public function update(PoinKedisiplinan $poin, array $data): PoinKedisiplinan
    {
        return DB::transaction(function () use ($poin, $data) {
            $oldUserId = (int) $poin->user_id;
            $oldValue = (int) $poin->point_value;

            // Pastikan tanda minus/plus sesuai jenisnya (pelanggaran = negatif, prestasi = positif)
            $type = $data['type'] ?? $poin->type->value;
            $newValue = (int) ($data['point_value'] ?? abs($oldValue));
            if ($type === PoinType::Pelanggaran->value && $newValue > 0) {
                $newValue = -$newValue;
            } elseif ($type === PoinType::Prestasi->value && $newValue < 0) {
                $newValue = abs($newValue);
            }
            $data['point_value'] = $newValue;

            $poin->update($data);
            $newUserId = (int) $poin->user_id;

            // Jika siswanya sama, cukup tambahkan selisihnya; kalau ganti siswa, kembalikan poin siswa lama lalu terapkan ke siswa baru
            if ($oldUserId === $newUserId) {
                $delta = $newValue - $oldValue;
                if ($delta !== 0) {
                    User::whereKey($newUserId)->increment('total_poin', $delta);
                }
            } else {
                User::whereKey($oldUserId)->decrement('total_poin', $oldValue);
                User::whereKey($newUserId)->increment('total_poin', $newValue);
            }

            return $poin;
        });
    }

    // Hapus catatan poin dan kembalikan nilai total_poin siswa seperti semula
    public function delete(PoinKedisiplinan $poin): void
    {
        DB::transaction(function () use ($poin) {
            $userId = (int) $poin->user_id;
            $value = (int) $poin->point_value;

            $poin->delete();
            User::whereKey($userId)->decrement('total_poin', $value);
        });
    }
}

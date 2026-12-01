<?php

namespace App\Services;

use App\Enums\PoinType;
use App\Models\KategoriPelanggaran;
use App\Models\Notifikasi;
use App\Models\PoinKedisiplinan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Transaksi (b): insert poin_kedisiplinans + update users.total_poin + insert notifikasis.
 * Dipakai oleh penolakan piket, aturan alpa 3x (Phase 2) dan form rekod poin (Phase 3).
 */
class PoinService
{
    /**
     * @param  int  $point  nilai bertanda: negatif untuk pelanggaran, positif untuk apresiasi
     */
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

            // total_poin terakumulasi otomatis (atomic increment)
            User::whereKey($siswa->id)->increment('total_poin', $point);

            Notifikasi::create([
                'user_id' => $siswa->id,
                'judul' => $point < 0 ? 'Poin kedisiplinan berkurang' : 'Apresiasi diterima',
                'pesan' => ($point > 0 ? '+' : '').$point.' poin: '.$title,
                'link' => route('dashboard'),
            ]);

            return $poin;
        });
    }

    public function kategori(string $nama): ?KategoriPelanggaran
    {
        return KategoriPelanggaran::where('nama', $nama)->first();
    }

    public function update(PoinKedisiplinan $poin, array $data): PoinKedisiplinan
    {
        return DB::transaction(function () use ($poin, $data) {
            $oldUserId = (int) $poin->user_id;
            $oldValue = (int) $poin->point_value;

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

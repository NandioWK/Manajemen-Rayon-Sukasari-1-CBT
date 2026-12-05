<?php

namespace App\Services;

use App\Enums\KasType;
use App\Models\Rayon;
use App\Models\UangKas;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

// Service pencatatan keuangan kas rayon (tambah, ubah, hapus)
// Setiap operasi dibungkus DB::transaction agar saldo_kas di tabel rayons selalu sinkron dengan tabel uang_kas
class KasService
{
    // Catat transaksi kas baru (masuk/keluar), simpan bukti struk jika ada, lalu hitung ulang saldo rayon
    public function record(array $data, ?UploadedFile $proof, User $creator): UangKas
    {
        return DB::transaction(function () use ($data, $proof, $creator) {
            if ($proof) {
                $data['proof_file'] = $proof->store('kas', 'public');
            }

            // Default diarahkan ke Rayon Sukasari 1 jika rayon_id belum terisi
            $data['rayon_id'] = $data['rayon_id'] ?? (Rayon::where('name', 'Sukasari 1')->value('id') ?? Rayon::value('id') ?? 1);
            $data['created_by'] = $creator->id;

            $kas = UangKas::create($data);
            $this->syncSaldoRayon((int) $kas->rayon_id);

            return $kas;
        });
    }

    // Ubah data transaksi kas, ganti file bukti bila diupload ulang, lalu sinkronkan ulang saldo rayon
    public function update(UangKas $kas, array $data, ?UploadedFile $proof): UangKas
    {
        return DB::transaction(function () use ($kas, $data, $proof) {
            if ($proof) {
                if ($kas->proof_file && Storage::disk('public')->exists($kas->proof_file)) {
                    Storage::disk('public')->delete($kas->proof_file);
                }
                $data['proof_file'] = $proof->store('kas', 'public');
            }

            $oldRayonId = (int) $kas->rayon_id;
            $kas->update($data);

            $this->syncSaldoRayon((int) $kas->rayon_id);
            if ($oldRayonId !== (int) $kas->rayon_id) {
                $this->syncSaldoRayon($oldRayonId);
            }

            return $kas;
        });
    }

    // Hapus transaksi kas beserta file struknya, lalu hitung ulang saldo rayon
    public function delete(UangKas $kas): void
    {
        DB::transaction(function () use ($kas) {
            $rayonId = (int) $kas->rayon_id;

            if ($kas->proof_file && Storage::disk('public')->exists($kas->proof_file)) {
                Storage::disk('public')->delete($kas->proof_file);
            }

            $kas->delete();
            $this->syncSaldoRayon($rayonId);
        });
    }

    // Hitung ulang saldo kas rayon = total masuk dikurangi total keluar, lalu simpan ke kolom rayons.saldo_kas
    public function syncSaldoRayon(int $rayonId): int
    {
        $totals = UangKas::withoutGlobalScopes()
            ->where('rayon_id', $rayonId)
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN type = ? THEN amount ELSE 0 END), 0) as total_masuk, '
                .'COALESCE(SUM(CASE WHEN type = ? THEN amount ELSE 0 END), 0) as total_keluar',
                [KasType::Masuk->value, KasType::Keluar->value]
            )
            ->first();

        $saldo = (int) ($totals->total_masuk ?? 0) - (int) ($totals->total_keluar ?? 0);
        Rayon::whereKey($rayonId)->update(['saldo_kas' => $saldo]);

        return $saldo;
    }
}

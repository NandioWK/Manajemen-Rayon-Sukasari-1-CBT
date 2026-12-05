<?php

namespace App\Models;

use App\Models\Concerns\BelongsToRayon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model jurnal pembiasaan ibadah & karakter harian siswa, lengkap dengan rumus hitungSkor() 0-100%
class PembiasaanHarian extends Model
{
    use HasFactory, BelongsToRayon;

    protected $table = 'pembiasaan_harians';

    protected $fillable = [
        'rayon_id',
        'user_id',
        'tanggal',
        'sholat_fardhu',
        'sholat_dhuha',
        'tadarus_literasi',
        'olahraga_sehat',
        'kebaikan_harian',
        'skor_kepatuhan',
        'catatan_guru',
    ];

    protected function casts(): array
    {
        return [
            'tanggal'          => 'date',
            'sholat_fardhu'    => 'array',
            'sholat_dhuha'     => 'boolean',
            'tadarus_literasi' => 'boolean',
            'olahraga_sehat'   => 'boolean',
            'skor_kepatuhan'   => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Hitung skor pembiasaan harian (0-100%):
     * - Sholat Fardhu: max 50 poin (10 poin per waktu)
     * - Sholat Dhuha: 10 poin
     * - Tadarus / Literasi Membaca: 15 poin
     * - Olahraga Sehat (Keyakinan 02): 15 poin
     * - Kebaikan Harian / 5S: 10 poin
     */
    public function hitungSkor(): int
    {
        $skor = 0;

        $fardhu = $this->sholat_fardhu ?? [];
        $skor += min(count($fardhu) * 10, 50);

        if ($this->sholat_dhuha) {
            $skor += 10;
        }

        if ($this->tadarus_literasi) {
            $skor += 15;
        }

        if ($this->olahraga_sehat) {
            $skor += 15;
        }

        if (! empty(trim((string) $this->kebaikan_harian))) {
            $skor += 10;
        }

        return min($skor, 100);
    }

    public function skorBadgeClass(): string
    {
        return match (true) {
            $this->skor_kepatuhan >= 85 => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800',
            $this->skor_kepatuhan >= 60 => 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-800',
            $this->skor_kepatuhan >= 40 => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800',
            default                     => 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800',
        };
    }
}


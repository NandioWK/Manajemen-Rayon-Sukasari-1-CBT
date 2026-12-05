<?php

namespace App\Models;

use App\Enums\KasType;
use App\Models\Concerns\BelongsToRayon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model transaksi kas masuk/keluar rayon (terhubung ke rayon, siswa pembayar jika masuk, kategori kas, dan pembuat)
class UangKas extends Model
{
    use BelongsToRayon;

    protected $table = 'uang_kas';

    protected $fillable = [
        'rayon_id', 'user_id', 'kategori_kas_id', 'type', 'amount', 'description',
        'date', 'proof_file', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'type' => KasType::class,
            'date' => 'date',
            'amount' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriKas::class, 'kategori_kas_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeFilter(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['type'] ?? null, fn ($q, $v) => $q->where('type', $v))
            ->when($f['kategori_kas_id'] ?? null, fn ($q, $v) => $q->where('kategori_kas_id', $v))
            ->when($f['from'] ?? null, fn ($q, $v) => $q->whereDate('date', '>=', $v))
            ->when($f['to'] ?? null, fn ($q, $v) => $q->whereDate('date', '<=', $v));
    }

    public function scopeSort(Builder $q, ?string $by = 'date', ?string $dir = 'desc'): Builder
    {
        $by = in_array($by, ['date', 'amount', 'created_at'], true) ? $by : 'date';

        return $q->orderBy($by, strtolower((string) $dir) === 'asc' ? 'asc' : 'desc');
    }
}

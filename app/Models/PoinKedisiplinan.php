<?php

namespace App\Models;

use App\Enums\PoinType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model catatan poin pelanggaran (negatif) dan apresiasi (positif) yang terhubung ke siswa, kategori, dan pencatat
class PoinKedisiplinan extends Model
{
    protected $table = 'poin_kedisiplinans';

    protected $fillable = [
        'user_id', 'kategori_pelanggaran_id', 'type', 'title', 'description',
        'point_value', 'send_wa', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'type' => PoinType::class,
            'point_value' => 'integer',
            'send_wa' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriPelanggaran::class, 'kategori_pelanggaran_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeFilter(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['type'] ?? null, fn ($q, $v) => $q->where('type', $v))
            ->when($f['user_id'] ?? null, fn ($q, $v) => $q->where('user_id', $v))
            ->when($f['from'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($f['to'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '<=', $v));
    }

    public function scopeSort(Builder $q, ?string $by = 'created_at', ?string $dir = 'desc'): Builder
    {
        $by = in_array($by, ['created_at', 'point_value', 'title'], true) ? $by : 'created_at';

        return $q->orderBy($by, strtolower((string) $dir) === 'asc' ? 'asc' : 'desc');
    }
}

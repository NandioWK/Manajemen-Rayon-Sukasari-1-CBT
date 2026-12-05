<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model jurnal konseling/bimbingan antara siswa (user_id) dan guru pembimbing (guru_id); mendukung flag is_private
class JurnalBimbingan extends Model
{
    protected $table = 'jurnal_bimbingans';

    protected $fillable = [
        'user_id', 'guru_id', 'tanggal', 'topik', 'masalah', 'solusi',
        'tindak_lanjut', 'status', 'is_private',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'is_private' => 'boolean',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function scopeFilter(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($f['user_id'] ?? null, fn ($q, $v) => $q->where('user_id', $v))
            ->when($f['search'] ?? null, fn ($q, $s) => $q->where('topik', 'like', "%{$s}%"));
    }

    public function scopeSort(Builder $q, ?string $by = 'tanggal', ?string $dir = 'desc'): Builder
    {
        $by = in_array($by, ['tanggal', 'topik', 'status'], true) ? $by : 'tanggal';

        return $q->orderBy($by, strtolower((string) $dir) === 'asc' ? 'asc' : 'desc');
    }
}

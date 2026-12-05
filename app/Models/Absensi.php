<?php

namespace App\Models;

use App\Enums\AbsensiMethod;
use App\Enums\AbsensiStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model absensi harian siswa (unik per user_id + date), menyimpan relasi ke siswa dan pencatat (recorded_by)
class Absensi extends Model
{
    protected $table = 'absensis';

    protected $fillable = [
        'user_id', 'date', 'status', 'check_in_time', 'method', 'proof_file', 'note', 'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'status' => AbsensiStatus::class,
            'method' => AbsensiMethod::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function scopeFilter(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['date'] ?? null, fn ($q, $v) => $q->whereDate('date', $v))
            ->when($f['from'] ?? null, fn ($q, $v) => $q->whereDate('date', '>=', $v))
            ->when($f['to'] ?? null, fn ($q, $v) => $q->whereDate('date', '<=', $v))
            ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($f['rombel_id'] ?? null, fn ($q, $v) => $q->whereHas('user', fn ($u) => $u->where('rombel_id', $v)));
    }

    public function scopeSort(Builder $q, ?string $by = 'date', ?string $dir = 'desc'): Builder
    {
        $by = in_array($by, ['date', 'status', 'created_at'], true) ? $by : 'date';

        return $q->orderBy($by, strtolower((string) $dir) === 'asc' ? 'asc' : 'desc');
    }
}

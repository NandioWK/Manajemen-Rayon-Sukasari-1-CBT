<?php

namespace App\Models;

use App\Enums\Prioritas;
use App\Models\Concerns\BelongsToRayon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model pengumuman rayon (terikat ke rayon via trait BelongsToRayon dan penulis user_id), mendukung pin dan jadwal tayang
class Pengumuman extends Model
{
    use BelongsToRayon;

    protected $table = 'pengumumans';

    protected $fillable = [
        'rayon_id', 'user_id', 'title', 'content', 'priority', 'is_pinned',
        'published_at', 'expired_at', 'attachment',
    ];

    protected function casts(): array
    {
        return [
            'priority' => Prioritas::class,
            'is_pinned' => 'boolean',
            'published_at' => 'datetime',
            'expired_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user(): BelongsTo
    {
        return $this->author();
    }

    /** Pengumuman yang sedang tayang. */
    public function scopeAktif(Builder $q): Builder
    {
        return $q->where(fn ($w) => $w->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->where(fn ($w) => $w->whereNull('expired_at')->orWhere('expired_at', '>', now()));
    }

    public function scopeFilter(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['search'] ?? null, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->when($f['priority'] ?? null, fn ($q, $v) => $q->where('priority', $v));
    }

    public function scopeSort(Builder $q, ?string $by = 'published_at', ?string $dir = 'desc'): Builder
    {
        $by = in_array($by, ['published_at', 'title', 'priority', 'created_at'], true) ? $by : 'published_at';

        return $q->orderByDesc('is_pinned')->orderBy($by, strtolower((string) $dir) === 'asc' ? 'asc' : 'desc');
    }
}

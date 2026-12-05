<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model profil talenta siswa (1-to-1 dengan User): menyimpan keahlian & peluang dalam JSON serta daftar karya portofolio
class Talenta extends Model
{
    protected $table = 'talentas';

    protected $fillable = [
        'user_id', 'headline', 'bio', 'keahlian', 'minat', 'portofolio_url',
        'github', 'linkedin', 'is_verified', 'is_featured',
        'status_ketersediaan', 'peluang_dicari',
    ];

    protected function casts(): array
    {
        return [
            'keahlian' => 'array',
            'peluang_dicari' => 'array',
            'is_verified' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function karyas(): HasMany
    {
        return $this->hasMany(TalentaKarya::class);
    }

    public function statusKetersediaanLabel(): string
    {
        return match ($this->status_ketersediaan) {
            'sedang_pkl' => 'Sedang Menjalani PKL',
            'tidak_tersedia' => 'Belum Tersedia',
            default => 'Terbuka untuk Peluang',
        };
    }

    public function statusKetersediaanBadgeClass(): string
    {
        return match ($this->status_ketersediaan) {
            'sedang_pkl' => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800',
            'tidak_tersedia' => 'bg-slate-100 text-slate-600 border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700',
            default => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800',
        };
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_verified', true);
    }
}

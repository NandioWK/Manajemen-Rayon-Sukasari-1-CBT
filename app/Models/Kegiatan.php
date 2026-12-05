<?php

namespace App\Models;

use App\Enums\KegiatanKategori;
use App\Enums\KegiatanStatus;
use App\Models\Concerns\BelongsToRayon;
use App\Models\Concerns\HasActivityLogs;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model agenda kegiatan rayon: memakai slug sebagai route key, punya relasi Many-to-Many peserta dan HasMany galeri
class Kegiatan extends Model
{
    use BelongsToRayon, HasActivityLogs;

    protected $table = 'kegiatans';

    protected $fillable = [
        'rayon_id', 'judul', 'slug', 'deskripsi', 'tujuan', 'lokasi',
        'tanggal_mulai', 'tanggal_selesai', 'kategori', 'status', 'cover',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'kategori' => KegiatanKategori::class,
            'status' => KegiatanStatus::class,
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** belongsToMany: kegiatan <-> siswa (peserta) */
    public function peserta(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'kegiatan_peserta')
            ->withPivot('hadir')
            ->withTimestamps();
    }

    public function galeris(): HasMany
    {
        return $this->hasMany(Galeri::class);
    }

    public function scopeFilter(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['kategori'] ?? null, fn ($q, $v) => $q->where('kategori', $v))
            ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($f['search'] ?? null, fn ($q, $s) => $q->where('judul', 'like', "%{$s}%"));
    }

    public function scopeSort(Builder $q, ?string $by = 'tanggal_mulai', ?string $dir = 'desc'): Builder
    {
        $by = in_array($by, ['tanggal_mulai', 'judul', 'created_at'], true) ? $by : 'tanggal_mulai';

        return $q->orderBy($by, strtolower((string) $dir) === 'asc' ? 'asc' : 'desc');
    }
}

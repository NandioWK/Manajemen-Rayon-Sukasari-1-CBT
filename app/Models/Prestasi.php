<?php

namespace App\Models;

use App\Enums\StatusVerifikasi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

// Model prestasi lomba siswa: hanya status_verifikasi = verified yang tampil di Portal Publik, punya mapping poin per tingkat
class Prestasi extends Model
{
    public const TINGKATS = [
        'sekolah'       => 'Tingkat Sekolah',
        'kota'          => 'Kota / Kabupaten',
        'provinsi'      => 'Provinsi',
        'nasional'      => 'Nasional',
        'internasional' => 'Internasional',
    ];

    public const KATEGORIS = [
        'akademik'     => 'Akademik',
        'non_akademik' => 'Non-Akademik / Olahraga / Seni',
    ];

    public const POIN_BY_TINGKAT = [
        'sekolah'       => 5,
        'kota'          => 10,
        'provinsi'      => 15,
        'nasional'      => 20,
        'internasional' => 25,
    ];

    protected $table = 'prestasis';

    protected $fillable = [
        'user_id', 'judul', 'tingkat', 'kategori', 'peringkat', 'tanggal',
        'penyelenggara', 'sertifikat', 'status_verifikasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'status_verifikasi' => StatusVerifikasi::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTingkatLabelAttribute(): string
    {
        return self::TINGKATS[$this->tingkat] ?? ucfirst((string) $this->tingkat);
    }

    public function getKategoriLabelAttribute(): string
    {
        return self::KATEGORIS[$this->kategori] ?? ucfirst(str_replace('_', ' ', (string) $this->kategori));
    }

    public function getSertifikatUrlAttribute(): ?string
    {
        if (! $this->sertifikat) {
            return null;
        }

        if (str_starts_with($this->sertifikat, 'http://') || str_starts_with($this->sertifikat, 'https://')) {
            return $this->sertifikat;
        }

        return Storage::disk('public')->url($this->sertifikat);
    }

    public function getIsSertifikatPdfAttribute(): bool
    {
        return $this->sertifikat && str_ends_with(strtolower($this->sertifikat), '.pdf');
    }

    public function defaultPoinApresiasi(): int
    {
        return self::POIN_BY_TINGKAT[$this->tingkat] ?? 10;
    }

    public function scopeVerified(Builder $q): Builder
    {
        return $q->where('status_verifikasi', StatusVerifikasi::Verified->value);
    }

    public function scopeFilter(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['tingkat'] ?? null, fn ($q, $v) => $q->where('tingkat', $v))
            ->when($f['kategori'] ?? null, fn ($q, $v) => $q->where('kategori', $v))
            ->when($f['status_verifikasi'] ?? null, fn ($q, $v) => $q->where('status_verifikasi', $v))
            ->when($f['tahun'] ?? null, fn ($q, $v) => $q->whereYear('tanggal', $v));
    }

    public function scopeSort(Builder $q, ?string $by = 'tanggal', ?string $dir = 'desc'): Builder
    {
        $by = in_array($by, ['tanggal', 'judul', 'tingkat'], true) ? $by : 'tanggal';

        return $q->orderBy($by, strtolower((string) $dir) === 'asc' ? 'asc' : 'desc');
    }
}

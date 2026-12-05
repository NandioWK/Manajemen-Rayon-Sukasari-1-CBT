<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

// Model sertifikat keahlian/lisensi siswa (status pending/verified/rejected) yang diverifikasi oleh guru pembimbing
class Sertifikat extends Model
{
    use HasFactory;

    protected $table = 'sertifikats';

    protected $fillable = [
        'user_id',
        'nama',
        'penerbit',
        'nomor_sertifikat',
        'jenis',
        'tanggal_terbit',
        'berlaku_sampai',
        'file_url',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'date',
            'berlaku_sampai' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeVerified(Builder $q): Builder
    {
        return $q->where('status', 'verified');
    }

    public function scopePending(Builder $q): Builder
    {
        return $q->where('status', 'pending');
    }

    public function isVerified(): bool
    {
        return $this->status === 'verified';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function getFileDownloadUrlAttribute(): ?string
    {
        if (! $this->file_url) {
            return null;
        }

        if (str_starts_with($this->file_url, 'http://') || str_starts_with($this->file_url, 'https://')) {
            return $this->file_url;
        }

        return Storage::disk('public')->url($this->file_url);
    }

    public function jenisLabel(): string
    {
        return match ($this->jenis) {
            'kompetensi' => 'Kompetensi (LSP / BNSP)',
            'pelatihan'  => 'Pelatihan Industri',
            'bahasa'     => 'Bahasa (TOEIC / Asing)',
            'organisasi' => 'Organisasi & Kepemimpinan',
            'magang'     => 'Magang / PKL',
            'kejuaraan'  => 'Kejuaraan / LKS',
            default      => ucfirst($this->jenis),
        };
    }

    public function badgeClass(): string
    {
        return match ($this->status) {
            'verified' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300',
            'rejected' => 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300',
            default    => 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300',
        };
    }
}


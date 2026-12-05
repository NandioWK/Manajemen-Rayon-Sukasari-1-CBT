<?php

namespace App\Models;

use App\Models\Concerns\BelongsToRayon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model kotak aspirasi & konseling sebaya siswa: mendukung pengiriman anonim serta tanggapan dari guru/admin
class Aspirasi extends Model
{
    use HasFactory, BelongsToRayon;

    protected $table = 'aspirasis';

    protected $fillable = [
        'rayon_id',
        'user_id',
        'kategori',
        'judul',
        'isi',
        'is_anonim',
        'status',
        'tanggapan',
        'ditanggapi_oleh',
        'ditanggapi_pada',
    ];

    protected function casts(): array
    {
        return [
            'is_anonim'       => 'boolean',
            'ditanggapi_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function penanggap(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditanggapi_oleh');
    }

    public function scopeMenunggu(Builder $q): Builder
    {
        return $q->where('status', 'menunggu');
    }

    public function scopeDiproses(Builder $q): Builder
    {
        return $q->where('status', 'diproses');
    }

    public function scopeSelesai(Builder $q): Builder
    {
        return $q->where('status', 'selesai');
    }

    public function kategoriLabel(): string
    {
        return match ($this->kategori) {
            'peer_counseling'   => 'Konseling Sebaya (Peer Counseling)',
            'anti_bullying'     => 'Laporan Anti-Bullying (Perundungan)',
            'aspirasi_rayon'    => 'Aspirasi & Ide Rayon',
            'keluhan_fasilitas' => 'Fasilitas & Lingkungan Rayon',
            default             => ucfirst(str_replace('_', ' ', $this->kategori)),
        };
    }

    public function kategoriBadgeClass(): string
    {
        return match ($this->kategori) {
            'peer_counseling'   => 'bg-purple-50 text-purple-700 border-purple-200 dark:bg-purple-950/60 dark:text-purple-300 dark:border-purple-800',
            'anti_bullying'     => 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800',
            'aspirasi_rayon'    => 'bg-teal-50 text-teal-700 border-teal-200 dark:bg-teal-950/60 dark:text-teal-300 dark:border-teal-800',
            'keluhan_fasilitas' => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800',
            default             => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'menunggu' => 'Menunggu Tindak Lanjut',
            'diproses' => 'Sedang Diproses',
            'selesai'  => 'Selesai & Ditanggapi',
            default    => ucfirst($this->status),
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'menunggu' => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800',
            'diproses' => 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-800',
            'selesai'  => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800',
            default    => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700',
        };
    }
}


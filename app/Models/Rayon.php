<?php

namespace App\Models;

use App\Models\Concerns\HasActivityLogs;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model identitas Rayon Sukasari 1: menyimpan guru pembimbing (guru_id), profil rayon, dan saldo_kas berjalan
class Rayon extends Model
{
    use HasActivityLogs;

    protected $table = 'rayons';

    protected $fillable = [
        'guru_id', 'name', 'slogan', 'logo', 'banner', 'deskripsi', 'keyakinan', 'saldo_kas',
    ];

    protected function casts(): array
    {
        return [
            'keyakinan' => 'array',
            'saldo_kas' => 'integer',
        ];
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function siswas(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'siswa');
    }

    public function areaPikets(): HasMany
    {
        return $this->hasMany(AreaPiket::class);
    }

    public function uangKas(): HasMany
    {
        return $this->hasMany(UangKas::class);
    }

    public function pengumumans(): HasMany
    {
        return $this->hasMany(Pengumuman::class);
    }

    public function kegiatans(): HasMany
    {
        return $this->hasMany(Kegiatan::class);
    }

    public function strukturPengurus(): HasMany
    {
        return $this->hasMany(StrukturPengurus::class);
    }

    public function alumnis(): HasMany
    {
        return $this->hasMany(Alumni::class);
    }
}

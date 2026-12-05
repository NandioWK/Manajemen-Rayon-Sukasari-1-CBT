<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model item karya portofolio milik profil Talenta siswa (judul, deskripsi, gambar, link proyek)
class TalentaKarya extends Model
{
    protected $table = 'talenta_karyas';

    protected $fillable = ['talenta_id', 'judul', 'deskripsi', 'gambar', 'link'];

    public function talenta(): BelongsTo
    {
        return $this->belongsTo(Talenta::class);
    }
}

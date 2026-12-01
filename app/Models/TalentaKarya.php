<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TalentaKarya extends Model
{
    protected $table = 'talenta_karyas';

    protected $fillable = ['talenta_id', 'judul', 'deskripsi', 'gambar', 'link'];

    public function talenta(): BelongsTo
    {
        return $this->belongsTo(Talenta::class);
    }
}

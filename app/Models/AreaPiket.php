<?php

namespace App\Models;

use App\Models\Concerns\BelongsToRayon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model titik/area kebersihan milik rayon (dipakai oleh jadwal_pikets)
class AreaPiket extends Model
{
    use BelongsToRayon;

    protected $table = 'area_pikets';

    protected $fillable = ['rayon_id', 'nama', 'deskripsi'];

    public function jadwalPikets(): HasMany
    {
        return $this->hasMany(JadwalPiket::class);
    }
}

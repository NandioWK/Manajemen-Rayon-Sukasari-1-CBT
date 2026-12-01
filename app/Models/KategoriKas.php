<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriKas extends Model
{
    protected $table = 'kategori_kas';

    protected $fillable = ['nama'];

    public function uangKas(): HasMany
    {
        return $this->hasMany(UangKas::class);
    }
}

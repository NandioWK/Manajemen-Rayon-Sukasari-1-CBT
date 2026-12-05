<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

// Model master jurusan (PPLG, TJKT, DKV, dll): punya banyak rombel, siswa (hasManyThrough via rombel), dan alumni
class Jurusan extends Model
{
    protected $table = 'jurusans';

    protected $fillable = ['kode', 'nama', 'warna'];

    public function rombels(): HasMany
    {
        return $this->hasMany(Rombel::class);
    }

    /** Siswa lewat rombel. */
    public function users(): HasManyThrough
    {
        return $this->hasManyThrough(User::class, Rombel::class);
    }

    public function alumnis(): HasMany
    {
        return $this->hasMany(Alumni::class);
    }
}

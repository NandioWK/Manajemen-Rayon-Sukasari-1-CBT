<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model rombongan belajar (kelas), terhubung ke satu Jurusan (belongsTo) dan menaungi banyak siswa (hasMany)
class Rombel extends Model
{
    protected $table = 'rombels';

    protected $fillable = ['jurusan_id', 'nama', 'tingkat'];

    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}

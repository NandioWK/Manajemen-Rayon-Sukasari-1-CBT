<?php

namespace App\Models;

use App\Enums\JabatanPengurus;
use App\Models\Concerns\BelongsToRayon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Model struktur pengurus rayon per periode: menghubungkan siswa (user_id) dengan jabatannya (ketua, bendahara, dll)
class StrukturPengurus extends Model
{
    use BelongsToRayon;

    protected $table = 'struktur_pengurus';

    protected $fillable = ['rayon_id', 'user_id', 'jabatan', 'periode'];

    protected function casts(): array
    {
        return ['jabatan' => JabatanPengurus::class];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

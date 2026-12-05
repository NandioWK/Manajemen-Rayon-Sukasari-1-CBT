<?php

namespace App\Models;

use App\Enums\JenisPelanggaran;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model master kategori poin pelanggaran/apresiasi beserta bobot poin default-nya
class KategoriPelanggaran extends Model
{
    protected $table = 'kategori_pelanggarans';

    protected $fillable = ['nama', 'jenis', 'poin_default'];

    protected function casts(): array
    {
        return [
            'jenis' => JenisPelanggaran::class,
            'poin_default' => 'integer',
        ];
    }

    public function poinKedisiplinans(): HasMany
    {
        return $this->hasMany(PoinKedisiplinan::class);
    }
}

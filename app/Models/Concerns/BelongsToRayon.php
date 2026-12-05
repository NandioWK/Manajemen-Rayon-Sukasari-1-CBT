<?php

namespace App\Models\Concerns;

use App\Models\Rayon;
use App\Models\Scopes\RayonScope;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Trait untuk model yang terikat ke rayon: otomatis memasang global scope RayonScope dan relasi belongsTo(Rayon)
trait BelongsToRayon
{
    public static function bootBelongsToRayon(): void
    {
        static::addGlobalScope(new RayonScope);
    }

    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }
}

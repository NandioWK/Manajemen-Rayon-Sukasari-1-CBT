<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Rayon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Controller bersama (admin/guru/pengurus) membaca "panel" dari nama route: admin.* | guru.* | pengurus.*
 */
trait ResolvesPanel
{
    protected function panel(): string
    {
        return Str::before((string) request()->route()?->getName(), '.');
    }

    /** Rayon aktif: admin memilih lewat ?rayon_id (default rayon pertama), lainnya rayon sendiri. */
    protected function activeRayonId(Request $request): ?int
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return $request->integer('rayon_id') ?: Rayon::orderBy('id')->value('id');
        }

        return $user->rayon_id;
    }
}

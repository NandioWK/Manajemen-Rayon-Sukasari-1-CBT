<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Rayon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

// Trait pembantu untuk controller Shared agar tahu sedang diakses dari panel mana (admin, guru, atau pengurus)
trait ResolvesPanel
{
    // Ambil prefix nama route (contoh: 'admin.siswa.index' -> 'admin') untuk membangun link dan redirect
    protected function panel(): string
    {
        return Str::before((string) request()->route()?->getName(), '.');
    }

    // Tentukan ID rayon yang aktif: admin bisa pilih via query ?rayon_id, sedangkan guru/pengurus pakai rayon sendiri
    protected function activeRayonId(Request $request): ?int
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return $request->integer('rayon_id') ?: Rayon::orderBy('id')->value('id');
        }

        return $user->rayon_id;
    }
}

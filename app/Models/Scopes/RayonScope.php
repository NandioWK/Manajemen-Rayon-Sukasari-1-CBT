<?php

namespace App\Models\Scopes;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

// Global scope otomatis: membatasi query agar user non-admin hanya melihat data milik rayonnya sendiri
// Memakai Auth::hasUser() supaya tidak memicu query user berulang saat proses login
class RayonScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (! Auth::hasUser()) {
            return;
        }

        $user = Auth::user();

        if ($user->role === UserRole::Admin || $user->rayon_id === null) {
            return;
        }

        $builder->where($model->getTable().'.rayon_id', $user->rayon_id);
    }
}

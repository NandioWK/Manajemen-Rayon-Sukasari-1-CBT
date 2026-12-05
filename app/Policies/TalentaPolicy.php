<?php

namespace App\Policies;

use App\Models\Talenta;
use App\Models\User;

// Aturan hak akses Profil Talenta: bisa diubah/dihapus oleh Admin, Guru, atau siswa pemilik profilnya
class TalentaPolicy
{
    public function viewAny(User $auth): bool
    {
        return true;
    }

    public function view(User $auth, Talenta $talenta): bool
    {
        return true;
    }

    public function create(User $auth): bool
    {
        return true;
    }

    public function update(User $auth, Talenta $talenta): bool
    {
        if ($auth->isAdmin() || $auth->isGuru()) {
            return true;
        }

        return $auth->id === $talenta->user_id;
    }

    public function delete(User $auth, Talenta $talenta): bool
    {
        return $auth->isAdmin() || $auth->isGuru() || $auth->id === $talenta->user_id;
    }
}


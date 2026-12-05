<?php

namespace App\Policies;

use App\Models\Rayon;
use App\Models\User;

// Aturan hak akses Rayon: buat/hapus khusus Admin, sedangkan Guru Pembimbing boleh mengubah profil rayon binaannya sendiri
class RayonPolicy
{
    public function viewAny(User $auth): bool
    {
        return $auth->isAdmin();
    }

    public function view(User $auth, Rayon $rayon): bool
    {
        return $auth->isAdmin() || $auth->rayon_id === $rayon->id;
    }

    public function create(User $auth): bool
    {
        return $auth->isAdmin();
    }

    public function update(User $auth, Rayon $rayon): bool
    {
        return $auth->isAdmin() || ($auth->isGuru() && $rayon->guru_id === $auth->id);
    }

    public function delete(User $auth, Rayon $rayon): bool
    {
        return $auth->isAdmin();
    }
}

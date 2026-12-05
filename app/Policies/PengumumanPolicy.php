<?php

namespace App\Policies;

use App\Models\Pengumuman;
use App\Models\User;

// Aturan hak akses Pengumuman: bisa dilihat sesama rayon; Pengurus hanya bisa edit/hapus pengumuman buatannya sendiri
class PengumumanPolicy
{
    public function viewAny(User $auth): bool
    {
        return true;
    }

    public function view(User $auth, Pengumuman $p): bool
    {
        return $auth->isAdmin() || $auth->rayon_id === $p->rayon_id;
    }

    public function create(User $auth): bool
    {
        return $auth->isAdmin() || $auth->isGuru() || $auth->canPengurus('pengumuman');
    }

    public function update(User $auth, Pengumuman $p): bool
    {
        if ($auth->isAdmin()) {
            return true;
        }

        if ($auth->isGuru()) {
            return $auth->rayon_id === $p->rayon_id;
        }

        // Pengurus hanya mengubah pengumuman buatannya sendiri
        return $auth->canPengurus('pengumuman') && $p->user_id === $auth->id;
    }

    public function delete(User $auth, Pengumuman $p): bool
    {
        return $this->update($auth, $p);
    }
}

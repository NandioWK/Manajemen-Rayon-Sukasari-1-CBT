<?php

namespace App\Policies;

use App\Models\JurnalBimbingan;
use App\Models\User;

// Aturan hak akses Jurnal Bimbingan: siswa hanya boleh melihat jurnal miliknya sendiri yang is_private = false; edit/hapus hanya Admin atau guru pembuatnya
class JurnalBimbinganPolicy
{
    public function viewAny(User $auth): bool
    {
        return true;
    }

    public function view(User $auth, JurnalBimbingan $jurnal): bool
    {
        if ($auth->isAdmin()) {
            return true;
        }

        if ($auth->isGuru()) {
            return $auth->rayon_id === $jurnal->siswa?->rayon_id || $jurnal->guru_id === $auth->id;
        }

        if ($auth->isSiswa()) {
            return $jurnal->user_id === $auth->id && !$jurnal->is_private;
        }

        return false;
    }

    public function create(User $auth): bool
    {
        return $auth->isAdmin() || $auth->isGuru();
    }

    public function update(User $auth, JurnalBimbingan $jurnal): bool
    {
        if ($auth->isAdmin()) {
            return true;
        }

        return $auth->isGuru() && $jurnal->guru_id === $auth->id;
    }

    public function delete(User $auth, JurnalBimbingan $jurnal): bool
    {
        if ($auth->isAdmin()) {
            return true;
        }

        return $auth->isGuru() && $jurnal->guru_id === $auth->id;
    }
}


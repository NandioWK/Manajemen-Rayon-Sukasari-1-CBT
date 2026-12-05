<?php

namespace App\Policies;

use App\Models\Prestasi;
use App\Models\User;

// Aturan hak akses Prestasi: semua role bisa mengajukan, tapi ubah/hapus hanya Admin, Guru, atau siswa pemilik prestasi
class PrestasiPolicy
{
    public function viewAny(User $auth): bool
    {
        return true;
    }

    public function view(User $auth, Prestasi $prestasi): bool
    {
        return true;
    }

    public function create(User $auth): bool
    {
        return true; // admin, guru, siswa all can create/submit
    }

    public function update(User $auth, Prestasi $prestasi): bool
    {
        if ($auth->isAdmin() || $auth->isGuru()) {
            return true;
        }

        return $auth->id === $prestasi->user_id;
    }

    public function delete(User $auth, Prestasi $prestasi): bool
    {
        if ($auth->isAdmin() || $auth->isGuru()) {
            return true;
        }

        return $auth->id === $prestasi->user_id;
    }
}


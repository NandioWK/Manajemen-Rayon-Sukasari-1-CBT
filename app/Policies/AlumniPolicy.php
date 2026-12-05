<?php

namespace App\Policies;

use App\Models\Alumni;
use App\Models\User;

// Aturan hak akses Alumni: semua user bisa lihat, tapi tambah/ubah/hapus hanya Admin dan Guru
class AlumniPolicy
{
    public function viewAny(User $auth): bool
    {
        return true;
    }

    public function view(User $auth, Alumni $alumni): bool
    {
        return true;
    }

    public function create(User $auth): bool
    {
        return $auth->isAdmin() || $auth->isGuru();
    }

    public function update(User $auth, Alumni $alumni): bool
    {
        return $auth->isAdmin() || $auth->isGuru();
    }

    public function delete(User $auth, Alumni $alumni): bool
    {
        return $auth->isAdmin() || $auth->isGuru();
    }
}


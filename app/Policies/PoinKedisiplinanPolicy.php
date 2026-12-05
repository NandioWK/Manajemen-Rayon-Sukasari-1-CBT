<?php

namespace App\Policies;

use App\Models\PoinKedisiplinan;
use App\Models\User;

// Aturan hak akses Poin Kedisiplinan: siswa hanya melihat poinnya sendiri, sedangkan input/ubah/hapus khusus Admin dan Guru
class PoinKedisiplinanPolicy
{
    public function viewAny(User $auth): bool
    {
        return true;
    }

    public function view(User $auth, PoinKedisiplinan $poin): bool
    {
        return $auth->isAdmin() || $auth->isGuru() || $poin->user_id === $auth->id;
    }

    public function create(User $auth): bool
    {
        return $auth->isAdmin() || $auth->isGuru();
    }

    public function update(User $auth, PoinKedisiplinan $poin): bool
    {
        return $auth->isAdmin() || $auth->isGuru();
    }

    public function delete(User $auth, PoinKedisiplinan $poin): bool
    {
        return $auth->isAdmin() || $auth->isGuru();
    }
}


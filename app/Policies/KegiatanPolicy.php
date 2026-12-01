<?php

namespace App\Policies;

use App\Models\Kegiatan;
use App\Models\User;

class KegiatanPolicy
{
    public function viewAny(User $auth): bool
    {
        return true;
    }

    public function view(User $auth, Kegiatan $kegiatan): bool
    {
        return true;
    }

    public function create(User $auth): bool
    {
        return $auth->isAdmin() || $auth->isGuru() || $auth->canPengurus('kegiatan');
    }

    public function update(User $auth, Kegiatan $kegiatan): bool
    {
        return $auth->isAdmin() || $auth->isGuru() || $auth->canPengurus('kegiatan');
    }

    public function delete(User $auth, Kegiatan $kegiatan): bool
    {
        return $auth->isAdmin() || $auth->isGuru();
    }
}


<?php

namespace App\Policies;

use App\Models\Alumni;
use App\Models\User;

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


<?php

namespace App\Policies;

use App\Models\PoinKedisiplinan;
use App\Models\User;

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


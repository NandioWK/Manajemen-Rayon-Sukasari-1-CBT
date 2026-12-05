<?php

namespace App\Policies;

use App\Models\Galeri;
use App\Models\User;

// Aturan hak akses Galeri: Admin, Guru, dan Pengurus (kapabilitas galeri) bisa upload; Pengurus hanya bisa hapus foto unggahannya sendiri
class GaleriPolicy
{
    public function viewAny(User $auth): bool
    {
        return true;
    }

    public function view(User $auth, Galeri $galeri): bool
    {
        return true;
    }

    public function create(User $auth): bool
    {
        return $auth->isAdmin() || $auth->isGuru() || $auth->canPengurus('galeri');
    }

    public function delete(User $auth, Galeri $galeri): bool
    {
        if ($auth->isAdmin() || $auth->isGuru()) {
            return true;
        }

        return $auth->canPengurus('galeri') && $galeri->uploaded_by === $auth->id;
    }
}


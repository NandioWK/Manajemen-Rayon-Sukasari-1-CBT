<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

// Aturan hak akses User/Anggota: Guru hanya boleh kelola & aktivasi siswa di rayonnya, Pengurus hanya boleh lihat, dan user tidak bisa hapus akun sendiri
class UserPolicy
{
    public function viewAny(User $auth): bool
    {
        return in_array($auth->role, [UserRole::Admin, UserRole::Guru], true)
            || $auth->canPengurus('siswa.view');
    }

    public function view(User $auth, User $target): bool
    {
        return $auth->id === $target->id
            || $auth->isAdmin()
            || $this->sameRayonAsGuru($auth, $target)
            || (
                $auth->canPengurus('siswa.view')
                && $auth->rayon_id !== null
                && $auth->rayon_id === $target->rayon_id
                && $target->isSiswa()
            );
    }

    public function create(User $auth): bool
    {
        return in_array($auth->role, [UserRole::Admin, UserRole::Guru], true);
    }

    public function update(User $auth, User $target): bool
    {
        return $auth->id === $target->id
            || $auth->isAdmin()
            || $this->sameRayonAsGuru($auth, $target);
    }

    public function delete(User $auth, User $target): bool
    {
        if ($auth->id === $target->id) {
            return false;
        }

        return $auth->isAdmin() || $this->sameRayonAsGuru($auth, $target);
    }

    /** Aktivasi / penolakan akun baru: admin atau guru pembimbing untuk akun pendaftar siswa. */
    public function activate(User $auth, User $target): bool
    {
        if ($auth->isAdmin()) {
            return true;
        }

        if ($auth->isGuru() && $target->isSiswa()) {
            return $target->rayon_id === null
                || ($auth->rayon_id !== null && $auth->rayon_id === $target->rayon_id);
        }

        return false;
    }

    /** Guru hanya mengelola SISWA di rayonnya sendiri. */
    private function sameRayonAsGuru(User $auth, User $target): bool
    {
        return $auth->isGuru()
            && $auth->rayon_id !== null
            && $auth->rayon_id === $target->rayon_id
            && $target->isSiswa();
    }
}

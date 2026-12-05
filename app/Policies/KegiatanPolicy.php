<?php

namespace App\Policies;

use App\Models\Kegiatan;
use App\Models\User;

// Aturan hak akses Kegiatan: Pengurus berhak buat/edit kegiatan, tapi hapus kegiatan hanya boleh oleh Admin dan Guru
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


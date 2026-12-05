<?php

namespace App\Policies;

use App\Models\UangKas;
use App\Models\User;

// Aturan hak akses Uang Kas: Bendahara/Pengurus bisa tambah dan edit transaksi buatannya sendiri, sedangkan hapus khusus Admin dan Guru
class UangKasPolicy
{
    public function viewAny(User $auth): bool
    {
        return true;
    }

    public function view(User $auth, UangKas $kas): bool
    {
        return true;
    }

    public function create(User $auth): bool
    {
        return $auth->isAdmin() || $auth->isGuru() || $auth->canPengurus('kas.manage');
    }

    public function update(User $auth, UangKas $kas): bool
    {
        if ($auth->isAdmin() || $auth->isGuru()) {
            return true;
        }

        return $auth->canPengurus('kas.manage') && $kas->created_by === $auth->id;
    }

    public function delete(User $auth, UangKas $kas): bool
    {
        return $auth->isAdmin() || $auth->isGuru();
    }
}


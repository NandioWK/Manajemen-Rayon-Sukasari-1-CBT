<?php

namespace App\Policies;

use App\Models\JadwalPiket;
use App\Models\User;

// Aturan hak akses Jadwal Piket: validasi oleh Admin, Guru rayonnya, atau Koordinator Piket; lapor/upload hanya oleh siswa pemilik jadwal
class JadwalPiketPolicy
{
    /** Validasi (setujui/tolak) & atur jadwal: admin, guru pada rayonnya, atau pengurus piket pada rayonnya. */
    public function validate(User $auth, JadwalPiket $jadwal): bool
    {
        if ($auth->isAdmin()) {
            return true;
        }

        if ($auth->isGuru()) {
            return $auth->rayon_id !== null && $auth->rayon_id === $jadwal->user->rayon_id;
        }

        return $auth->canPengurus('piket.manage')
            && $auth->rayon_id !== null
            && $auth->rayon_id === $jadwal->user->rayon_id;
    }

    /** Siswa hanya mengunggah bukti untuk jadwalnya sendiri. */
    public function upload(User $auth, JadwalPiket $jadwal): bool
    {
        return $auth->id === $jadwal->user_id;
    }
}

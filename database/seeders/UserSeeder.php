<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Rayon;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $rayon = Rayon::where('name', 'Sukasari 1')->firstOrFail();

        // ---- Akun Admin & Guru Pembimbing Rayon Sukasari 1 ----
        User::updateOrCreate(['username' => 'admin'], [
            'role'      => UserRole::Admin->value,
            'name'      => 'Administrator Sukasari 1',
            'email'     => 'admin@sukasari1.test',
            'password'  => 'admin12345',
            'is_active' => true,
        ]);

        $guru = User::updateOrCreate(['username' => 'guru01'], [
            'rayon_id'  => $rayon->id,
            'role'      => UserRole::Guru->value,
            'name'      => 'Didik Suryabuana, S.Kh, M.Kom',
            'email'     => 'guru@sukasari1.test',
            'password'  => 'guru12345',
            'phone'     => '081289001122',
            'gender'    => 'L',
            'is_active' => true,
        ]);

        $rayon->update(['guru_id' => $guru->id]);
    }
}


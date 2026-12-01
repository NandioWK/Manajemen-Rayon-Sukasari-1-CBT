<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // admin, guru, siswa (dari kolom users.role) + pengurus (siswa yang menjabat Ketua/Bendahara)
        foreach (['admin', 'guru', 'siswa', 'pengurus'] as $name) {
            Role::findOrCreate($name, 'web');
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            JurusanRombelSeeder::class,
            RayonSeeder::class,
            UserSeeder::class,
            SidataSukasari1Seeder::class,
            MasterSeeder::class,
            StrukturSeeder::class,
            DemoDataSeeder::class,
        ]);
    }
}

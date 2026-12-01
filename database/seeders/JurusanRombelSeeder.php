<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use App\Models\Rombel;
use Illuminate\Database\Seeder;

class JurusanRombelSeeder extends Seeder
{
    public function run(): void
    {
        $jurusans = [
            ['kode' => 'DKV', 'nama' => 'Desain Komunikasi Visual', 'warna' => '#2563eb'],
            ['kode' => 'PPLG', 'nama' => 'Pengembangan Perangkat Lunak dan Gim', 'warna' => '#16a34a'],
            ['kode' => 'KLN', 'nama' => 'Kuliner', 'warna' => '#f59e0b'],
            ['kode' => 'TJKT', 'nama' => 'Teknik Jaringan Komputer dan Telekomunikasi', 'warna' => '#db2777'],
            ['kode' => 'HTL', 'nama' => 'Perhotelan', 'warna' => '#7c3aed'],
            ['kode' => 'PMN', 'nama' => 'Bisnis Daring dan Pemasaran', 'warna' => '#0891b2'],
            ['kode' => 'MPLB', 'nama' => 'Manajemen Perkantoran dan Layanan Bisnis', 'warna' => '#ea580c'],
        ];

        $romawi = ['10' => 'X', '11' => 'XI', '12' => 'XII'];

        foreach ($jurusans as $data) {
            $jurusan = Jurusan::updateOrCreate(['kode' => $data['kode']], $data);

            foreach ($romawi as $tingkat => $angka) {
                foreach (range(1, 5) as $no) {
                    Rombel::updateOrCreate(
                        ['nama' => "{$jurusan->kode} {$angka}-{$no}"],
                        ['jurusan_id' => $jurusan->id, 'tingkat' => (string) $tingkat],
                    );
                }
            }
        }
    }
}

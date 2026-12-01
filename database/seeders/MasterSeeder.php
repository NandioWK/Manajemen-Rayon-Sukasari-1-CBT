<?php

namespace Database\Seeders;

use App\Models\AreaPiket;
use App\Models\KategoriKas;
use App\Models\KategoriPelanggaran;
use App\Models\Rayon;
use Illuminate\Database\Seeder;

class MasterSeeder extends Seeder
{
    public function run(): void
    {
        $rayon = Rayon::where('name', 'Sukasari 1')->firstOrFail();

        // Kategori SOP poin (negatif = pelanggaran, positif = apresiasi)
        $sop = [
            ['Terlambat hadir (gerbang)', 'ringan', -5],
            ['Atribut seragam tidak lengkap', 'ringan', -5],
            ['Tidak piket', 'sedang', -10],
            ['Alpa 3x dalam sebulan', 'sedang', -15],
            ['Tidak mengikuti kegiatan rayon', 'sedang', -10],
            ['Membolos', 'berat', -25],
            ['Merokok', 'berat', -50],
            ['Perundungan (bullying)', 'berat', -50],
            ['Juara lomba tingkat kota', 'apresiasi', 20],
            ['Juara lomba tingkat provinsi', 'apresiasi', 30],
            ['Ketua piket teladan', 'apresiasi', 15],
            ['Aktif kegiatan bakti sosial', 'apresiasi', 10],
            ['Peduli kebersihan lingkungan', 'apresiasi', 5],
        ];

        foreach ($sop as [$nama, $jenis, $poin]) {
            KategoriPelanggaran::updateOrCreate(['nama' => $nama], ['jenis' => $jenis, 'poin_default' => $poin]);
        }

        foreach (['Iuran mingguan', 'Bakti sosial', 'Konsumsi kegiatan', 'Peralatan kebersihan', 'Donasi', 'Lain-lain'] as $nama) {
            KategoriKas::updateOrCreate(['nama' => $nama]);
        }

        $areas = [
            ['Halaman Depan', 'Menyapu dan merapikan halaman depan rayon'],
            ['Ruang Kelas', 'Membersihkan papan tulis, meja, dan lantai kelas'],
            ['Mushola', 'Merapikan sajadah dan membersihkan lantai mushola'],
            ['Koridor Lantai 2', 'Menyapu dan mengepel koridor'],
            ['Lab Komputer', 'Merapikan kursi dan membersihkan meja lab'],
            ['Taman', 'Menyiram tanaman dan memungut sampah'],
        ];

        foreach ($areas as [$nama, $deskripsi]) {
            AreaPiket::updateOrCreate(['rayon_id' => $rayon->id, 'nama' => $nama], ['deskripsi' => $deskripsi]);
        }
    }
}

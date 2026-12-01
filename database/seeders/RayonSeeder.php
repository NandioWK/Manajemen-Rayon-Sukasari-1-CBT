<?php

namespace Database\Seeders;

use App\Models\Rayon;
use Illuminate\Database\Seeder;

class RayonSeeder extends Seeder
{
    public function run(): void
    {
        // guru_id diisi di UserSeeder setelah akun guru dibuat
        Rayon::updateOrCreate(['name' => 'Sukasari 1'], [
            'slogan' => 'Satu Tujuan, Raih Masa Depan',
            'deskripsi' => 'Rayon Sukasari 1 SMK Wikrama Bogor: kelompok siswa kelas 10, 11, dan 12 yang tinggal di wilayah Sukasari.',
            'keyakinan' => [
                ['judul' => 'Tidak Merokok', 'isi' => 'Kami yakin bahwa berhenti merokok bisa mengurangi pencemaran udara, terhindar dari penyakit serta bermanfaat bagi diri sendiri dan orang lain.'],
                ['judul' => 'Kesehatan', 'isi' => 'Kami yakin bahwa menjaga kesehatan membuat aktivitas sehari-hari lebih mudah, dengan olahraga teratur dan pola makan gizi seimbang.'],
                ['judul' => 'Tidak Membully', 'isi' => 'Kami yakin bahwa berhenti membully akan mengurangi korban perundungan dan terhindar dari kekerasan.'],
                ['judul' => 'Kehadiran', 'isi' => 'Kami yakin bahwa memenuhi kehadiran mempermudah kita untuk daftar kenaikan kelas.'],
            ],
            'saldo_kas' => 0,
        ]);
    }
}

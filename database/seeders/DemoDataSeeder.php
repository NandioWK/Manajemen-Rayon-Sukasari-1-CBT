<?php

namespace Database\Seeders;

use App\Enums\Hari;
use App\Models\AreaPiket;
use App\Models\Absensi;
use App\Models\Alumni;
use App\Models\Galeri;
use App\Models\JadwalPiket;
use App\Models\Jurusan;
use App\Models\JurnalBimbingan;
use App\Models\Kegiatan;
use App\Models\KategoriKas;
use App\Models\KategoriPelanggaran;
use App\Models\PoinKedisiplinan;
use App\Models\Pengumuman;
use App\Models\Prestasi;
use App\Models\Rayon;
use App\Models\Talenta;
use App\Models\TalentaKarya;
use App\Models\UangKas;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Data contoh realistis: absensi, piket, kas, poin, pengumuman, jurnal,
 * kegiatan, prestasi, talenta, dan alumni (agar semua fitur terlihat saat presentasi).
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(2026); // hasil acak konsisten

        $rayon = Rayon::where('name', 'Sukasari 1')->firstOrFail();
        $guru = User::where('username', 'guru01')->firstOrFail();
        $siswaIds = User::siswa()->where('rayon_id', $rayon->id)->pluck('id')->all();

        $this->absensi($siswaIds, $guru);
        // Piket mingguan otentik Senin-Jumat disinkronkan secara presisi oleh SidataSukasari1Seeder
        $this->kas($rayon, $siswaIds, $guru);
        $this->pengumuman($rayon, $guru);
        $this->poin($siswaIds, $guru);
        $this->jurnal($siswaIds, $guru);
        $this->kegiatan($rayon, $siswaIds);
        $this->galeri($rayon, $guru);
        $this->prestasi($siswaIds);
        $this->talenta($siswaIds);
        $this->alumni($rayon);
    }

    private function absensi(array $siswaIds, User $guru): void
    {
        $hari = [];
        $d = Carbon::today();
        while (count($hari) < 10) {
            if ($d->isWeekday()) {
                $hari[] = $d->copy();
            }
            $d->subDay();
        }

        $status = array_merge(
            array_fill(0, 80, 'hadir'),
            array_fill(0, 8, 'terlambat'),
            array_fill(0, 4, 'sakit'),
            array_fill(0, 4, 'izin'),
            array_fill(0, 4, 'alpa'),
        );

        $rows = [];
        foreach ($hari as $tanggal) {
            foreach ($siswaIds as $uid) {
                $s = $status[mt_rand(0, count($status) - 1)];
                $masuk = in_array($s, ['hadir', 'terlambat'], true);

                $rows[] = [
                    'user_id' => $uid,
                    'date' => $tanggal->toDateString(),
                    'status' => $s,
                    'check_in_time' => $masuk
                        ? ($s === 'hadir' ? sprintf('06:%02d:00', mt_rand(30, 59)) : sprintf('07:%02d:00', mt_rand(5, 40)))
                        : null,
                    'method' => $masuk && mt_rand(0, 1) ? 'qr' : 'manual',
                    'proof_file' => null,
                    'note' => null,
                    'recorded_by' => $guru->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        foreach (array_chunk($rows, 300) as $chunk) {
            Absensi::insert($chunk);
        }
    }

    private function piket(Rayon $rayon, array $siswaIds, User $guru): void
    {
        $areas = AreaPiket::withoutGlobalScopes()->where('rayon_id', $rayon->id)->pluck('id')->all();
        $senin = now()->startOfWeek();
        $hariIni = min(now()->dayOfWeekIso, 6) - 1; // Senin = 0 ... Sabtu/Minggu >= 5
        $hariList = Hari::cases();

        foreach ($siswaIds as $i => $uid) {
            $idx = $i % 5;
            $tanggal = $senin->copy()->addDays($idx);

            $data = [
                'area_piket_id' => $areas[$i % count($areas)],
                'status' => 0,
                'proof_file' => null,
                'upload_time' => null,
                'verified_time' => null,
                'verified_by' => null,
            ];

            if ($idx < $hariIni) {          // hari yang sudah lewat: sudah piket
                $upload = $tanggal->copy()->setTime(6, mt_rand(20, 59));
                $data = array_merge($data, [
                    'status' => 1,
                    'proof_file' => null,
                    'tugas_selesai' => ['Menyapu & membersihkan lantai', 'Membuang sampah ke tempatnya'],
                    'catatan_kegiatan' => 'Area sudah disapu bersih dan dirapikan sesuai 5R.',
                    'upload_time' => $upload,
                    'verified_time' => $upload,
                    'verified_by' => null,
                ]);
            } elseif ($idx === $hariIni) {  // hari ini: sebagian belum input, sebagian sudah input
                if ($i % 2 === 0) {
                    $upload = $tanggal->copy()->setTime(6, mt_rand(15, 55));
                    $data = array_merge($data, [
                        'status' => 1,
                        'proof_file' => null,
                        'tugas_selesai' => ['Menyapu & membersihkan lantai', 'Merapikan kursi, meja & barang (5R)'],
                        'catatan_kegiatan' => 'Sudah disapu dan dirapikan sebelum jam apel.',
                        'upload_time' => $upload,
                        'verified_time' => $upload,
                    ]);
                }
            }

            JadwalPiket::updateOrCreate(
                ['user_id' => $uid, 'week_start' => $senin->toDateString()],
                array_merge($data, ['day' => $hariList[$idx]->value]),
            );
        }
    }

    private function kas(Rayon $rayon, array $siswaIds, User $guru): void
    {
        $iuran = KategoriKas::where('nama', 'Iuran mingguan')->first();
        $alat = KategoriKas::where('nama', 'Peralatan kebersihan')->first();
        $konsumsi = KategoriKas::where('nama', 'Konsumsi kegiatan')->first();

        $rows = [];
        foreach (range(3, 0) as $mingguLalu) {
            $tanggal = now()->startOfWeek()->subWeeks($mingguLalu)->toDateString();
            foreach ($siswaIds as $uid) {
                if (mt_rand(1, 100) > 85) {
                    continue; // belum bayar
                }
                $rows[] = [
                    'rayon_id' => $rayon->id,
                    'user_id' => $uid,
                    'kategori_kas_id' => $iuran?->id,
                    'type' => 'masuk',
                    'amount' => 2000,
                    'description' => 'Iuran kas mingguan rayon '.$tanggal,
                    'date' => $tanggal,
                    'proof_file' => null,
                    'created_by' => $guru->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        foreach (array_chunk($rows, 300) as $chunk) {
            UangKas::withoutGlobalScopes()->insert($chunk);
        }

        UangKas::withoutGlobalScopes()->create([
            'rayon_id' => $rayon->id, 'user_id' => null, 'kategori_kas_id' => $alat?->id,
            'type' => 'keluar', 'amount' => 35000, 'description' => 'Pembelian sapu, pel, dan kantong sampah rayon',
            'date' => now()->subDays(10)->toDateString(), 'created_by' => $guru->id,
        ]);

        UangKas::withoutGlobalScopes()->create([
            'rayon_id' => $rayon->id, 'user_id' => null, 'kategori_kas_id' => $konsumsi?->id,
            'type' => 'keluar', 'amount' => 50000, 'description' => 'Konsumsi kegiatan rutin rayon bulan ini',
            'date' => now()->subDays(5)->toDateString(), 'created_by' => $guru->id,
        ]);

        // Saldo = total masuk - total keluar
        $masuk = UangKas::withoutGlobalScopes()->where('rayon_id', $rayon->id)->where('type', 'masuk')->sum('amount');
        $keluar = UangKas::withoutGlobalScopes()->where('rayon_id', $rayon->id)->where('type', 'keluar')->sum('amount');
        $rayon->update(['saldo_kas' => $masuk - $keluar]);
    }

    private function pengumuman(Rayon $rayon, User $guru): void
    {
        $items = [
            ['Piket 5R wajib lapor kegiatan sebelum 07.00', 'Seluruh siswa yang bertugas piket wajib mencatat kegiatan piket 5R yang telah dilakukan sebelum pukul 07.00 WIB. Petugas yang belum piket akan tercatat pada rekap harian.', 'penting', true],
            ['Iuran kas mingguan', 'Iuran kas rayon sebesar Rp2.000 per minggu dikumpulkan kepada bendahara setiap hari Senin.', 'biasa', false],
            ['Kegiatan Jumat Bersih', 'Jumat ini seluruh anggota rayon berkumpul pukul 06.30 di halaman depan untuk kegiatan bersih lingkungan bersama.', 'darurat', false],
        ];

        foreach ($items as [$title, $content, $priority, $pinned]) {
            Pengumuman::withoutGlobalScopes()->updateOrCreate(
                ['rayon_id' => $rayon->id, 'title' => $title],
                [
                    'user_id' => $guru->id,
                    'content' => $content,
                    'priority' => $priority,
                    'is_pinned' => $pinned,
                    'published_at' => now()->subHours(mt_rand(1, 48)),
                ],
            );
        }
    }

    private function poin(array $siswaIds, User $guru): void
    {
        $kategori = KategoriPelanggaran::all();
        $contoh = array_slice($siswaIds, 5, 8);

        DB::transaction(function () use ($contoh, $kategori, $guru) {
            foreach ($contoh as $uid) {
                $k = $kategori->random();

                PoinKedisiplinan::create([
                    'user_id' => $uid,
                    'kategori_pelanggaran_id' => $k->id,
                    'type' => $k->poin_default < 0 ? 'pelanggaran' : 'prestasi',
                    'title' => $k->nama,
                    'description' => 'Data contoh seeder: '.$k->nama.' pada minggu ini.',
                    'point_value' => $k->poin_default,
                    'send_wa' => false,
                    'created_by' => $guru->id,
                ]);

                User::whereKey($uid)->increment('total_poin', $k->poin_default);
            }
        });

        // Satu siswa sengaja diberi poin kritis (< 50) agar terlihat di dashboard guru
        $kritis = $siswaIds[2] ?? null;
        if ($kritis) {
            User::whereKey($kritis)->update(['total_poin' => 42]);
        }
    }

    private function jurnal(array $siswaIds, User $guru): void
    {
        $topik = [
            ['Sering terlambat hadir', 'Siswa tiba di sekolah melewati jam 07.00 selama 3 hari berturut-turut.', 'Diberi arahan mengatur waktu berangkat dan berangkat 15 menit lebih awal.', 'open'],
            ['Konsultasi jurusan', 'Siswa bingung memilih peminatan untuk PKL.', 'Diarahkan berdiskusi dengan guru produktif dan melihat portofolio.', 'selesai'],
            ['Kendala di rumah', 'Siswa kesulitan belajar karena kondisi rumah kurang kondusif.', 'Dijadwalkan belajar bersama di rayon setelah jam sekolah.', 'open'],
        ];

        foreach ($topik as $i => [$judul, $masalah, $solusi, $status]) {
            JurnalBimbingan::create([
                'user_id' => $siswaIds[$i + 10],
                'guru_id' => $guru->id,
                'tanggal' => now()->subDays($i * 3 + 1)->toDateString(),
                'topik' => $judul,
                'masalah' => $masalah,
                'solusi' => $solusi,
                'tindak_lanjut' => $status === 'open' ? 'Pantau perkembangan minggu depan.' : null,
                'status' => $status,
                'is_private' => $i === 2,
            ]);
        }
    }

    private function kegiatan(Rayon $rayon, array $siswaIds): void
    {
        $data = [
            ['Jumat Bersih Rayon', 'rutin', 'selesai', -20, 'Halaman Rayon'],
            ['Kajian Rutin Keagamaan', 'keagamaan', 'selesai', -12, 'Mushola'],
            ['Bakti Sosial Lingkungan', 'baksos', 'selesai', -6, 'Warga sekitar Sukasari'],
            ['Lomba Kebersihan Antar Rayon', 'lomba', 'berjalan', 0, 'Lapangan Sekolah'],
            ['Pelatihan Public Speaking', 'lainnya', 'direncanakan', 14, 'Aula Wikrama'],
        ];

        foreach ($data as [$judul, $kategori, $status, $offset, $lokasi]) {
            $kegiatan = Kegiatan::withoutGlobalScopes()->updateOrCreate(
                ['slug' => Str::slug($judul)],
                [
                    'rayon_id' => $rayon->id,
                    'judul' => $judul,
                    'deskripsi' => "Kegiatan {$judul} untuk seluruh anggota Rayon Sukasari 1.",
                    'tujuan' => 'Mempererat kebersamaan dan membangun karakter anggota rayon.',
                    'lokasi' => $lokasi,
                    'tanggal_mulai' => now()->addDays($offset)->toDateString(),
                    'tanggal_selesai' => now()->addDays($offset)->toDateString(),
                    'kategori' => $kategori,
                    'status' => $status,
                ],
            );

            $peserta = collect($siswaIds)->shuffle()->take(mt_rand(12, 22))
                ->mapWithKeys(fn ($id) => [$id => ['hadir' => $status === 'selesai' ? (bool) mt_rand(0, 1) : false]])
                ->all();

            $kegiatan->peserta()->syncWithoutDetaching($peserta);
        }
    }

    private function prestasi(array $siswaIds): void
    {
        $data = [
            ['Juara 1 Lomba Desain Poster', 'kota', 'non_akademik', 'Juara 1', 'Dinas Pendidikan Kota Bogor'],
            ['Juara 2 Web Design Competition', 'provinsi', 'non_akademik', 'Juara 2', 'Dinas Pendidikan Jawa Barat'],
            ['Juara 3 Olimpiade Informatika', 'kota', 'akademik', 'Juara 3', 'Universitas Pakuan'],
            ['Peserta Terbaik Lomba Memasak', 'sekolah', 'non_akademik', 'Terbaik', 'SMK Wikrama Bogor'],
            ['Finalis Kompetisi UI/UX Nasional', 'nasional', 'non_akademik', 'Finalis', 'Kemendikbudristek'],
        ];

        foreach ($data as $i => [$judul, $tingkat, $kategori, $peringkat, $penyelenggara]) {
            Prestasi::updateOrCreate(
                ['user_id' => $siswaIds[$i + 15], 'judul' => $judul],
                [
                    'tingkat' => $tingkat,
                    'kategori' => $kategori,
                    'peringkat' => $peringkat,
                    'tanggal' => now()->subMonths($i + 1)->toDateString(),
                    'penyelenggara' => $penyelenggara,
                    'status_verifikasi' => 'verified',
                ],
            );
        }
    }

    private function talenta(array $siswaIds): void
    {
        $data = [
            ['UI/UX Designer Muda', ['Figma', 'Desain UI', 'Prototyping'], 'Desain antarmuka', true],
            ['Web Developer Laravel', ['Laravel', 'PHP', 'MySQL', 'Tailwind CSS'], 'Pengembangan web', true],
            ['Content Creator & Videografer', ['Video Editing', 'Fotografi'], 'Konten kreatif', false],
            ['Calon Chef Profesional', ['Pastry', 'Plating', 'Manajemen Dapur'], 'Kuliner', false],
        ];

        foreach ($data as $i => [$headline, $keahlian, $minat, $featured]) {
            $uid = $siswaIds[$i + 20];

            $talenta = Talenta::updateOrCreate(['user_id' => $uid], [
                'headline' => $headline,
                'bio' => 'Siswa Rayon Sukasari 1 yang antusias belajar dan berkarya sesuai bidang keahliannya.',
                'keahlian' => $keahlian,
                'minat' => $minat,
                'is_verified' => true,
                'is_featured' => $featured,
            ]);

            TalentaKarya::updateOrCreate(['talenta_id' => $talenta->id, 'judul' => 'Proyek Portofolio '.($i + 1)], [
                'deskripsi' => 'Karya contoh untuk ditampilkan pada halaman profil talenta.',
            ]);
        }
    }

    private function alumni(Rayon $rayon): void
    {
        $nama = [
            'Alya Rahmadani', 'Bagus Setiawan', 'Cindy Maharani', 'Deni Kurniawan', 'Eka Putri Wulandari', 'Faisal Hidayat',
            'Gita Permata', 'Hendra Saputra', 'Indah Lestari', 'Joko Prasetyo', 'Kirana Dewi', 'Lukman Hakim',
            'Maya Anggraini', 'Nanda Firmansyah', 'Olivia Rahma', 'Panji Nugroho', 'Qori Amalia',
        ];
        $status = ['kuliah', 'kerja', 'wirausaha', 'belum'];
        $kota = ['Bogor', 'Jakarta', 'Bandung', 'Depok', 'Tangerang'];
        $instansi = ['Institut Pertanian Bogor', 'PT Teknologi Nusantara', 'Usaha Mandiri', 'Universitas Pakuan'];
        $jurusanIds = Jurusan::pluck('id')->all();

        foreach ($nama as $i => $n) {
            $s = $status[$i % 4];
            $isMentor = $s !== 'belum' && ($i % 3 === 0);

            Alumni::updateOrCreate(['rayon_id' => $rayon->id, 'nama' => $n], [
                'angkatan_lulus' => 2023 + ($i % 3),
                'jurusan_id' => $jurusanIds[$i % count($jurusanIds)],
                'status' => $s,
                'instansi' => $s === 'belum' ? null : $instansi[$i % 4],
                'posisi' => $s === 'kerja' ? 'Staf Profesional' : null,
                'kota' => $kota[$i % 5],
                'is_mentor' => $isMentor,
                'topik_mentoring' => $isMentor ? 'Persiapan PKL, Portofolio Industri & Karier Lulusan' : null,
                'tracer_token' => Str::random(32),
                'testimoni' => $i % 4 === 0 ? 'Rayon mengajarkan disiplin dan kebersamaan yang berguna sampai sekarang.' : null,
            ]);
        }
    }

    private function galeri(Rayon $rayon, User $guru): void
    {
        $items = [
            ['jumat-bersih-rayon', 'Aksi Bersih Halaman Rayon Sukasari 1', '#0d9488', '#14b8a6', 'Gotong Royong 5R', '640', '440'],
            ['jumat-bersih-rayon', 'Penataan Area Taman & Rak Sepatu', '#0f766e', '#2dd4bf', 'Kerapian 5R', '640', '380'],
            ['kajian-rutin-keagamaan', 'Kajian Pagi & Pembinaan Karakter', '#1e5aa8', '#38bdf8', 'Akhlaqul Karimah', '640', '460'],
            ['bakti-sosial-lingkungan', 'Penyaluran Paket Sembako Warga Sukasari', '#059669', '#34d399', 'Bakti Sosial', '640', '420'],
            ['lomba-kebersihan-antar-rayon', 'Penilaian Lomba Kebersihan Antar Rayon', '#d97706', '#fbbf24', 'Kompetisi 5R', '640', '390'],
            ['pelatihan-public-speaking', 'Workshop Komunikasi & Kepercayaan Diri', '#7c3aed', '#a78bfa', 'Pengembangan Diri', '640', '450'],
        ];

        $kegiatans = Kegiatan::withoutGlobalScopes()
            ->where('rayon_id', $rayon->id)
            ->pluck('id', 'slug');

        foreach ($items as $idx => [$slug, $judul, $c1, $c2, $tag, $w, $h]) {
            $path = 'galeri/demo-'.($idx + 1).'.svg';
            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {$w} {$h}" width="{$w}" height="{$h}">
  <defs>
    <linearGradient id="g{$idx}" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$c1}"/>
      <stop offset="100%" stop-color="{$c2}"/>
    </linearGradient>
  </defs>
  <rect width="{$w}" height="{$h}" fill="url(#g{$idx})"/>
  <circle cx="540" cy="70" r="140" fill="#ffffff" fill-opacity="0.1"/>
  <circle cx="100" cy="360" r="120" fill="#ffffff" fill-opacity="0.08"/>
  <rect x="44" y="44" rx="14" ry="14" width="170" height="32" fill="#ffffff" fill-opacity="0.2"/>
  <text x="60" y="65" fill="#ffffff" font-family="sans-serif" font-size="13" font-weight="700">{$tag}</text>
  <text x="44" y="235" fill="#ffffff" font-family="sans-serif" font-size="24" font-weight="800">{$judul}</text>
  <text x="44" y="272" fill="#ffffff" fill-opacity="0.85" font-family="sans-serif" font-size="15" font-weight="500">Rayon Sukasari 1 · SMK Wikrama Bogor</text>
</svg>
SVG;
            Storage::disk('public')->put($path, $svg);

            Galeri::updateOrCreate(
                ['rayon_id' => $rayon->id, 'file_path' => $path],
                [
                    'kegiatan_id' => $kegiatans[$slug] ?? null,
                    'judul'       => $judul,
                    'tipe'        => 'foto',
                    'uploaded_by' => $guru->id,
                ]
            );
        }
    }
}

<?php

namespace Tests\Feature;

use App\Enums\KegiatanKategori;
use App\Enums\KegiatanStatus;
use App\Enums\StatusAlumni;
use App\Enums\StatusVerifikasi;
use App\Models\Alumni;
use App\Models\AreaPiket;
use App\Models\Galeri;
use App\Models\JadwalPiket;
use App\Models\Jurusan;
use App\Models\Kegiatan;
use App\Models\Pengumuman;
use App\Models\Prestasi;
use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\StrukturPengurus;
use App\Models\Talenta;
use App\Models\TalentaKarya;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase4Test extends TestCase
{
    use RefreshDatabase;

    private Rayon $rayon;
    private Rayon $rayonLain;
    private User $guru;
    private User $siswa;
    private Jurusan $jurusanPplg;
    private Rombel $rombelPplg;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(RoleSeeder::class);

        $this->guru = User::factory()->guru()->create(['name' => 'Didik Suryabuana, S.Kh, M.Kom']);
        $this->rayon = Rayon::create([
            'name'    => 'Sukasari 1',
            'guru_id' => $this->guru->id,
            'slogan'  => 'Satu Tujuan, Raih Masa Depan',
        ]);
        $this->guru->update(['rayon_id' => $this->rayon->id]);

        $this->rayonLain = Rayon::create(['name' => 'Sukasari 2']);

        $this->jurusanPplg = Jurusan::create([
            'kode'  => 'PPLG',
            'nama'  => 'Pengembangan Perangkat Lunak dan Gim',
            'warna' => '#1E5AA8',
        ]);
        $this->rombelPplg = Rombel::create([
            'jurusan_id' => $this->jurusanPplg->id,
            'nama'       => 'PPLG XI-3',
            'tingkat'    => '11',
        ]);

        $this->siswa = User::factory()->create([
            'rayon_id'  => $this->rayon->id,
            'rombel_id' => $this->rombelPplg->id,
            'username'  => '12200001',
            'name'      => 'Nandio Siswa',
        ]);
    }

    public function test_beranda_menampilkan_statistik_jurusan_pengumuman_dan_link_bkk(): void
    {
        Pengumuman::create([
            'rayon_id'     => $this->rayon->id,
            'user_id'      => $this->guru->id,
            'title'        => 'Apel Pagi Rayon Sukasari 1',
            'content'      => 'Seluruh anggota hadir tepat waktu pukul 06.30.',
            'priority'     => 'penting',
            'is_pinned'    => true,
            'published_at' => now()->subHour(),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Rayon Sukasari 1')
            ->assertSee('Apel Pagi Rayon Sukasari 1')
            ->assertSee('PPLG')
            ->assertSee('https://wa.me/6281998964210', false);
    }

    public function test_halaman_publik_struktur_menampilkan_pembimbing_dan_pengurus(): void
    {
        StrukturPengurus::create([
            'rayon_id' => $this->rayon->id,
            'user_id'  => $this->siswa->id,
            'jabatan'  => 'ketua',
            'periode'  => '2026/2027',
        ]);

        $this->get('/struktur')
            ->assertOk()
            ->assertSee('Didik Suryabuana')
            ->assertSee('Nandio Siswa')
            ->assertSee('PPLG XI-3')
            ->assertSee('2026/2027');
    }

    public function test_halaman_publik_piket_menampilkan_jadwal_senin_sampai_jumat_dan_filter(): void
    {
        $areaHalaman = AreaPiket::withoutGlobalScopes()->create(['rayon_id' => $this->rayon->id, 'nama' => 'Halaman Depan']);
        $areaMushola = AreaPiket::withoutGlobalScopes()->create(['rayon_id' => $this->rayon->id, 'nama' => 'Mushola']);

        $siswa2 = User::factory()->create([
            'rayon_id'  => $this->rayon->id,
            'rombel_id' => $this->rombelPplg->id,
            'name'      => 'Rani Selasa',
        ]);

        $week = now()->startOfWeek()->toDateString();

        JadwalPiket::create([
            'user_id'       => $this->siswa->id,
            'area_piket_id' => $areaHalaman->id,
            'day'           => 'Senin',
            'week_start'    => $week,
            'status'        => 1,
        ]);

        JadwalPiket::create([
            'user_id'       => $siswa2->id,
            'area_piket_id' => $areaMushola->id,
            'day'           => 'Selasa',
            'week_start'    => $week,
            'status'        => 0,
        ]);

        $this->get('/piket')
            ->assertOk()
            ->assertSee('Nandio Siswa')
            ->assertSee('Rani Selasa')
            ->assertSee('Halaman Depan')
            ->assertSee('Mushola');

        // Filter hari Senin harus menampilkan Nandio dan menyembunyikan Rani
        $this->get('/piket?day=Senin')
            ->assertOk()
            ->assertSee('Nandio Siswa')
            ->assertDontSee('Rani Selasa');
    }

    public function test_halaman_publik_kegiatan_dan_detail_slug(): void
    {
        $kegiatan = Kegiatan::withoutGlobalScopes()->create([
            'rayon_id'      => $this->rayon->id,
            'judul'         => 'Bakti Sosial Sukasari Berbagi',
            'slug'          => 'bakti-sosial-sukasari-berbagi',
            'deskripsi'     => 'Penyaluran paket sembako untuk warga sekitar.',
            'tujuan'        => 'Menumbuhkan empati sosial siswa.',
            'lokasi'        => 'Kelurahan Sukasari',
            'tanggal_mulai' => now()->toDateString(),
            'kategori'      => KegiatanKategori::Baksos->value,
            'status'        => KegiatanStatus::Berjalan->value,
        ]);

        $kegiatan->peserta()->attach($this->siswa->id, ['hadir' => true]);

        Galeri::create([
            'rayon_id'    => $this->rayon->id,
            'kegiatan_id' => $kegiatan->id,
            'judul'       => 'Penyerahan Sembako',
            'file_path'   => 'galeri/sample.jpg',
            'tipe'        => 'foto',
            'uploaded_by' => $this->guru->id,
        ]);

        $this->get('/kegiatan')
            ->assertOk()
            ->assertSee('Bakti Sosial Sukasari Berbagi')
            ->assertSee('Kelurahan Sukasari');

        $this->get('/kegiatan?kategori=lomba')
            ->assertOk()
            ->assertDontSee('Bakti Sosial Sukasari Berbagi');

        $this->get('/kegiatan/bakti-sosial-sukasari-berbagi')
            ->assertOk()
            ->assertSee('Penyaluran paket sembako untuk warga sekitar.')
            ->assertSee('Nandio Siswa')
            ->assertSee('Penyerahan Sembako');

        $this->get('/kegiatan/tidak-ada-slug')->assertNotFound();
    }

    public function test_halaman_publik_galeri_menampilkan_foto_dan_filter_kegiatan(): void
    {
        $kegiatanA = Kegiatan::withoutGlobalScopes()->create([
            'rayon_id'      => $this->rayon->id,
            'judul'         => 'Jumat Bersih',
            'slug'          => 'jumat-bersih',
            'tanggal_mulai' => now()->toDateString(),
            'kategori'      => 'rutin',
            'status'        => 'selesai',
        ]);

        Galeri::create([
            'rayon_id'    => $this->rayon->id,
            'kegiatan_id' => $kegiatanA->id,
            'judul'       => 'Dokumentasi Bersih Lapangan',
            'file_path'   => 'galeri/bersih.jpg',
            'tipe'        => 'foto',
            'uploaded_by' => $this->guru->id,
        ]);

        Galeri::create([
            'rayon_id'    => $this->rayon->id,
            'kegiatan_id' => null,
            'judul'       => 'Foto Rayon Lainnya',
            'file_path'   => 'galeri/lain.jpg',
            'tipe'        => 'foto',
            'uploaded_by' => $this->guru->id,
        ]);

        $this->get('/galeri')
            ->assertOk()
            ->assertSee('Dokumentasi Bersih Lapangan')
            ->assertSee('Foto Rayon Lainnya');

        $this->get('/galeri?kegiatan_id='.$kegiatanA->id)
            ->assertOk()
            ->assertSee('Dokumentasi Bersih Lapangan')
            ->assertDontSee('Foto Rayon Lainnya');
    }

    public function test_halaman_publik_prestasi_hanya_menampilkan_status_verified(): void
    {
        Prestasi::create([
            'user_id'           => $this->siswa->id,
            'judul'             => 'Juara 1 LKS Web Technologies',
            'tingkat'           => 'nasional',
            'kategori'          => 'akademik',
            'peringkat'         => 'Juara 1',
            'tanggal'           => now()->toDateString(),
            'penyelenggara'     => 'Kemendikbudristek',
            'status_verifikasi' => StatusVerifikasi::Verified->value,
        ]);

        Prestasi::create([
            'user_id'           => $this->siswa->id,
            'judul'             => 'Prestasi Belum Diverifikasi',
            'tingkat'           => 'kota',
            'kategori'          => 'non_akademik',
            'peringkat'         => 'Harapan 1',
            'tanggal'           => now()->toDateString(),
            'penyelenggara'     => 'Panitia Lokal',
            'status_verifikasi' => StatusVerifikasi::Pending->value,
        ]);

        $this->get('/prestasi')
            ->assertOk()
            ->assertSee('Juara 1 LKS Web Technologies')
            ->assertDontSee('Prestasi Belum Diverifikasi');

        $this->get('/prestasi?tingkat=provinsi')
            ->assertOk()
            ->assertDontSee('Juara 1 LKS Web Technologies');
    }

    public function test_halaman_publik_talenta_dan_profil_detail_siswa(): void
    {
        $talenta = Talenta::create([
            'user_id'     => $this->siswa->id,
            'headline'    => 'Fullstack Laravel Engineer',
            'bio'         => 'Membangun aplikasi web sekolah.',
            'keahlian'    => ['Laravel', 'Tailwind CSS'],
            'minat'       => 'Web Engineering',
            'github'      => 'nandio-dev',
            'is_verified' => true,
            'is_featured' => true,
        ]);

        TalentaKarya::create([
            'talenta_id' => $talenta->id,
            'judul'      => 'Sistem Manajemen Rayon',
            'deskripsi'  => 'Aplikasi portal terpadu rayon.',
            'link'       => 'https://example.com',
        ]);

        $siswaUnverified = User::factory()->create([
            'rayon_id' => $this->rayon->id,
            'username' => '12200099',
            'name'     => 'Siswa Pending Talenta',
        ]);
        Talenta::create([
            'user_id'     => $siswaUnverified->id,
            'headline'    => 'Belum Terverifikasi',
            'is_verified' => false,
        ]);

        $this->get('/talenta')
            ->assertOk()
            ->assertSee('Nandio Siswa')
            ->assertSee('Fullstack Laravel Engineer')
            ->assertSee('Laravel')
            ->assertDontSee('Siswa Pending Talenta');

        $this->get('/talenta?keahlian=Laravel')
            ->assertOk()
            ->assertSee('Nandio Siswa');

        $this->get('/talenta/12200001')
            ->assertOk()
            ->assertSee('Nandio Siswa')
            ->assertSee('Sistem Manajemen Rayon')
            ->assertSee('https://github.com/nandio-dev', false);

        // Profil yang belum verified harus 404
        $this->get('/talenta/12200099')->assertNotFound();
    }

    public function test_halaman_publik_alumni_filter_kota_dan_chart_sebaran(): void
    {
        Alumni::create([
            'rayon_id'       => $this->rayon->id,
            'nama'           => 'Alumni Jakarta',
            'angkatan_lulus' => 2024,
            'jurusan_id'     => $this->jurusanPplg->id,
            'status'         => StatusAlumni::Kerja->value,
            'instansi'       => 'PT Digital Nusantara',
            'kota'           => 'Jakarta',
        ]);

        Alumni::create([
            'rayon_id'       => $this->rayon->id,
            'nama'           => 'Alumni Bandung',
            'angkatan_lulus' => 2023,
            'jurusan_id'     => $this->jurusanPplg->id,
            'status'         => StatusAlumni::Kuliah->value,
            'instansi'       => 'ITB',
            'kota'           => 'Bandung',
        ]);

        $this->get('/alumni')
            ->assertOk()
            ->assertSee('Alumni Jakarta')
            ->assertSee('Alumni Bandung')
            ->assertSee('Peta Persebaran Kota Alumni');

        $this->get('/alumni?kota=Jakarta')
            ->assertOk()
            ->assertSee('Alumni Jakarta')
            ->assertDontSee('Alumni Bandung');
    }
}


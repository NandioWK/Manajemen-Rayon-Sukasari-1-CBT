<?php

namespace Tests\Feature;

use App\Enums\PoinType;
use App\Enums\StatusAlumni;
use App\Enums\StatusVerifikasi;
use App\Models\Alumni;
use App\Models\Galeri;
use App\Models\Jurusan;
use App\Models\Kegiatan;
use App\Models\PoinKedisiplinan;
use App\Models\Prestasi;
use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\Sertifikat;
use App\Models\Talenta;
use App\Models\TalentaKarya;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase8ShowcaseAlumniTest extends TestCase
{
    use RefreshDatabase;

    private Rayon $rayon;
    private User $admin;
    private User $guru;
    private User $siswa;
    private Jurusan $jurusanPplg;
    private Rombel $rombelPplg;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(RoleSeeder::class);

        $this->guru = User::factory()->guru()->create([
            'name' => 'Didik Suryabuana, S.Kh, M.Kom',
        ]);
        $this->rayon = Rayon::create([
            'name'    => 'Sukasari 1',
            'guru_id' => $this->guru->id,
            'slogan'  => 'Satu Tujuan, Raih Masa Depan',
        ]);
        $this->guru->update(['rayon_id' => $this->rayon->id]);

        $this->admin = User::factory()->admin()->create([
            'rayon_id' => $this->rayon->id,
        ]);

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
            'username'  => '12309801',
            'nis'       => '12309801',
            'name'      => 'Aldi Pratama Sukasari',
        ]);
    }

    public function test_prestasi_stats_nasional_dan_verify_dengan_poin_sop_tanpa_duplikasi(): void
    {
        $pending = Prestasi::create([
            'user_id'           => $this->siswa->id,
            'judul'             => 'Juara 1 Web Tech Nasional',
            'tingkat'           => 'nasional',
            'kategori'          => 'akademik',
            'peringkat'         => 'Juara 1',
            'tanggal'           => now()->toDateString(),
            'penyelenggara'     => 'Puspresnas Kemendikbud',
            'status_verifikasi' => StatusVerifikasi::Pending->value,
        ]);

        Prestasi::create([
            'user_id'           => $this->siswa->id,
            'judul'             => 'Finalis Hackathon Internasional',
            'tingkat'           => 'internasional',
            'kategori'          => 'akademik',
            'peringkat'         => 'Best Innovation',
            'tanggal'           => now()->subWeek()->toDateString(),
            'penyelenggara'     => 'ASEAN Youth Tech',
            'status_verifikasi' => StatusVerifikasi::Verified->value,
        ]);

        $resIndex = $this->actingAs($this->guru)->get(route('guru.prestasi.index'));
        $resIndex->assertOk();
        $resIndex->assertViewHas('stats', function (array $stats) {
            return $stats['total'] === 2
                && $stats['nasional'] === 2
                && $stats['pending'] === 1
                && $stats['verified'] === 1;
        });

        // Verifikasi sekaligus beri Poin SOP +20
        $this->actingAs($this->guru)->patch(route('guru.prestasi.verify', $pending), [
            'status'         => 'verified',
            'beri_poin'      => '1',
            'poin_apresiasi' => 20,
        ])->assertRedirect(route('guru.prestasi.index'));

        $this->assertEquals(StatusVerifikasi::Verified, $pending->fresh()->status_verifikasi);
        $this->assertDatabaseHas('poin_kedisiplinans', [
            'user_id'     => $this->siswa->id,
            'type'        => PoinType::Prestasi->value,
            'point_value' => 20,
            'title'       => 'Prestasi: Juara 1 Web Tech Nasional',
        ]);

        // Verifikasi ulang tidak boleh menggandakan poin
        $this->actingAs($this->guru)->patch(route('guru.prestasi.verify', $pending), [
            'status'         => 'verified',
            'beri_poin'      => '1',
            'poin_apresiasi' => 20,
        ])->assertRedirect(route('guru.prestasi.index'));

        $this->assertEquals(1, PoinKedisiplinan::where('user_id', $this->siswa->id)->count());
    }

    public function test_halaman_publik_prestasi_hall_of_fame_sertifikat_dan_tautan_talenta(): void
    {
        Prestasi::create([
            'user_id'           => $this->siswa->id,
            'judul'             => 'Juara 1 LKS Cloud Computing',
            'tingkat'           => 'provinsi',
            'kategori'          => 'akademik',
            'peringkat'         => 'Juara 1',
            'tanggal'           => now()->toDateString(),
            'penyelenggara'     => 'Disdik Jawa Barat',
            'status_verifikasi' => StatusVerifikasi::Verified->value,
        ]);

        Talenta::create([
            'user_id'     => $this->siswa->id,
            'headline'    => 'Cloud & DevOps Enthusiast',
            'keahlian'    => ['AWS', 'Docker', 'Laravel'],
            'is_verified' => true,
            'is_featured' => true,
        ]);

        Sertifikat::create([
            'user_id'          => $this->siswa->id,
            'nama'             => 'Sertifikasi BNSP Junior Web Developer',
            'penerbit'         => 'LSP SMK Wikrama',
            'nomor_sertifikat' => 'BNSP-2026-001',
            'jenis'            => 'bnsp',
            'tanggal_terbit'   => now()->subMonth()->toDateString(),
            'status'           => 'verified',
        ]);

        $response = $this->get('/prestasi');
        $response->assertOk()
            ->assertSee('Hall of Fame')
            ->assertSee('Aldi Pratama Sukasari')
            ->assertSee('Juara 1 LKS Cloud Computing')
            ->assertSee('Sertifikasi BNSP Junior Web Developer')
            ->assertSee(route('public.talenta.show', $this->siswa->username), false);
    }

    public function test_alumni_mentor_filter_dan_tracer_study_mandiri_tanpa_login(): void
    {
        $mentor = Alumni::create([
            'rayon_id'        => $this->rayon->id,
            'nama'            => 'Bima Mentor Alumni',
            'angkatan_lulus'  => 2023,
            'jurusan_id'      => $this->jurusanPplg->id,
            'status'          => StatusAlumni::Kerja->value,
            'instansi'        => 'PT Inovasi Nusantara',
            'posisi'          => 'Software Engineer',
            'kota'            => 'Jakarta',
            'linkedin_url'    => 'https://linkedin.com/in/bima-mentor',
            'is_mentor'       => true,
            'topik_mentoring' => 'Persiapan LKS & Karier Backend',
            'testimoni'       => 'Sukasari 1 membentuk disiplin kerja sejak SMK.',
        ]);

        $biasa = Alumni::create([
            'rayon_id'       => $this->rayon->id,
            'nama'           => 'Sinta Alumni Reguler',
            'angkatan_lulus' => 2024,
            'jurusan_id'     => $this->jurusanPplg->id,
            'status'         => StatusAlumni::Belum->value,
            'kota'           => 'Bogor',
            'is_mentor'      => false,
        ]);

        $this->assertNotEmpty($mentor->tracer_token);
        $this->assertNotEmpty($biasa->tracer_token);

        // Filter khusus Alumni Mentor
        $this->get('/alumni?mentor=1')
            ->assertOk()
            ->assertSee('Bima Mentor Alumni')
            ->assertSee('Persiapan LKS &amp; Karier Backend', false)
            ->assertDontSee('Sinta Alumni Reguler');

        // Tracer Study Mandiri dengan token valid
        $this->get(route('alumni.tracer.form', $biasa->tracer_token))
            ->assertOk()
            ->assertSee('Sinta Alumni Reguler');

        $this->post(route('alumni.tracer.update', $biasa->tracer_token), [
            'status'          => StatusAlumni::Kerja->value,
            'instansi'        => 'Studio Kreatif Bogor',
            'posisi'          => 'UI/UX Designer',
            'kota'            => 'Bogor',
            'kontak'          => '081234567890',
            'linkedin_url'    => 'https://linkedin.com/in/sinta-uiux',
            'is_mentor'       => '1',
            'topik_mentoring' => 'Desain Figma & Portofolio',
            'testimoni'       => 'Siap membantu adik kelas Sukasari 1 belajar desain.',
        ])->assertRedirect();

        $biasa->refresh();
        $this->assertEquals(StatusAlumni::Kerja, $biasa->status);
        $this->assertEquals('Studio Kreatif Bogor', $biasa->instansi);
        $this->assertTrue($biasa->is_mentor);
        $this->assertNotNull($biasa->tracer_updated_at);

        // Token tidak valid harus 404
        $this->get(route('alumni.tracer.form', 'token-invalid-xyz'))->assertNotFound();
    }

    public function test_admin_dan_guru_dapat_ekspor_excel_dan_pdf_alumni(): void
    {
        Alumni::create([
            'rayon_id'       => $this->rayon->id,
            'nama'           => 'Alumni Ekspor',
            'angkatan_lulus' => 2024,
            'jurusan_id'     => $this->jurusanPplg->id,
            'status'         => StatusAlumni::Kuliah->value,
            'instansi'       => 'Politeknik Negeri Jakarta',
            'kota'           => 'Depok',
        ]);

        $excel = $this->actingAs($this->admin)->get(route('admin.alumni.export'));
        $excel->assertOk();
        $this->assertStringContainsString(
            '.xlsx',
            strtolower((string) $excel->headers->get('content-disposition'))
        );

        $pdf = $this->actingAs($this->guru)->get(route('guru.alumni.pdf'));
        $pdf->assertOk();
        $this->assertStringContainsString(
            'application/pdf',
            strtolower((string) $pdf->headers->get('content-type'))
        );
    }

    public function test_landing_page_dinamis_menampilkan_prestasi_talenta_alumni_dan_galeri(): void
    {
        Prestasi::create([
            'user_id'           => $this->siswa->id,
            'judul'             => 'Medali Emas Olimpiade Informatika',
            'tingkat'           => 'nasional',
            'kategori'          => 'akademik',
            'peringkat'         => 'Medali Emas',
            'tanggal'           => now()->toDateString(),
            'penyelenggara'     => 'Kemendikbudristek',
            'status_verifikasi' => StatusVerifikasi::Verified->value,
        ]);

        $talenta = Talenta::create([
            'user_id'     => $this->siswa->id,
            'headline'    => 'AI & Systems Architect',
            'keahlian'    => ['Python', 'Laravel'],
            'is_verified' => true,
            'is_featured' => true,
        ]);
        TalentaKarya::create([
            'talenta_id' => $talenta->id,
            'judul'      => 'Smart Rayon Dashboard',
        ]);

        Alumni::create([
            'rayon_id'        => $this->rayon->id,
            'nama'            => 'Raka Alumni Spotlight',
            'angkatan_lulus'  => 2022,
            'jurusan_id'      => $this->jurusanPplg->id,
            'status'          => StatusAlumni::Wirausaha->value,
            'instansi'        => 'Raka Digital Studio',
            'kota'            => 'Bogor',
            'is_mentor'       => true,
            'topik_mentoring' => 'Freelance & Agency',
            'testimoni'       => 'Kebersamaan Rayon Sukasari 1 tidak tergantikan.',
        ]);

        $kegiatan = Kegiatan::withoutGlobalScopes()->create([
            'rayon_id'      => $this->rayon->id,
            'judul'         => 'Showcase Karya Sukasari 1',
            'slug'          => 'showcase-karya-sukasari-1',
            'tanggal_mulai' => now()->toDateString(),
            'kategori'      => 'lomba',
            'status'        => 'selesai',
        ]);

        Galeri::create([
            'rayon_id'    => $this->rayon->id,
            'kegiatan_id' => $kegiatan->id,
            'judul'       => 'Expo Inovasi Sukasari 1',
            'file_path'   => 'galeri/expo-showcase.jpg',
            'tipe'        => 'foto',
            'uploaded_by' => $this->guru->id,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Rayon Sukasari 1')
            ->assertSee('Medali Emas Olimpiade Informatika')
            ->assertSee('AI &amp; Systems Architect', false)
            ->assertSee('Raka Alumni Spotlight')
            ->assertSee('Expo Inovasi Sukasari 1')
            ->assertSee('PPLG')
            ->assertSee('https://wa.me/6281998964210', false);
    }
}

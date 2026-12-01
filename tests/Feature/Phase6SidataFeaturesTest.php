<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\Sertifikat;
use App\Models\Talenta;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Phase6SidataFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $guru;
    private User $siswa;
    private Rayon $rayon;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        $this->rayon = Rayon::firstOrCreate(['name' => 'Sukasari 1'], [
            'deskripsi' => 'Rayon Sukasari 1 SMK Wikrama',
            'saldo_kas' => 100000,
        ]);

        $this->admin = User::firstOrCreate(['username' => 'admin_test'], [
            'name'      => 'Admin Test',
            'email'     => 'admin_test@test.com',
            'password'  => bcrypt('password'),
            'role'      => UserRole::Admin->value,
            'is_active' => true,
        ]);

        $this->guru = User::firstOrCreate(['username' => 'guru_test'], [
            'name'      => 'Guru Pembimbing Test',
            'email'     => 'guru_test@test.com',
            'password'  => bcrypt('password'),
            'role'      => UserRole::Guru->value,
            'rayon_id'  => $this->rayon->id,
            'is_active' => true,
        ]);

        $this->siswa = User::firstOrCreate(['username' => 'siswa_test'], [
            'name'      => 'Siswa Test',
            'nis'       => '12345699',
            'email'     => 'siswa_test@test.com',
            'password'  => bcrypt('password'),
            'role'      => UserRole::Siswa->value,
            'rayon_id'  => $this->rayon->id,
            'is_active' => true,
        ]);
    }

    public function test_public_talenta_directory_filters_work(): void
    {
        Talenta::updateOrCreate(['user_id' => $this->siswa->id], [
            'headline'            => 'Fullstack Web Developer Test',
            'bio'                 => 'Bio siswa test',
            'keahlian'            => ['Laravel', 'Vue.js'],
            'minat'               => 'Cloud',
            'status_ketersediaan' => 'tersedia',
            'peluang_dicari'      => ['PKL / Prakerin', 'Magang Industri'],
            'is_verified'         => true,
            'is_featured'         => true,
        ]);

        Sertifikat::updateOrCreate([
            'user_id' => $this->siswa->id,
            'nama'    => 'Sertifikat BNSP Test',
        ], [
            'penerbit'         => 'LSP-P1 Wikrama',
            'nomor_sertifikat' => 'BNSP-TEST-001',
            'jenis'            => 'keahlian',
            'tanggal_terbit'   => now()->subMonth()->toDateString(),
            'status'           => 'verified',
        ]);

        // Akses index talenta
        $response = $this->get(route('public.talenta.index'));
        $response->assertStatus(200);
        $response->assertSee('Fullstack Web Developer Test');

        // Filter bersertifikat
        $responseCert = $this->get(route('public.talenta.index', ['bersertifikat' => 1]));
        $responseCert->assertStatus(200);
        $responseCert->assertSee('Fullstack Web Developer Test');

        // Filter peluang
        $responsePeluang = $this->get(route('public.talenta.index', ['peluang' => 'PKL / Prakerin']));
        $responsePeluang->assertStatus(200);
        $responsePeluang->assertSee('Fullstack Web Developer Test');
    }

    public function test_public_talenta_detail_shows_certificates_and_opportunities(): void
    {
        Talenta::updateOrCreate(['user_id' => $this->siswa->id], [
            'headline'            => 'Fullstack Web Developer Test',
            'bio'                 => 'Bio siswa test',
            'keahlian'            => ['Laravel', 'Vue.js'],
            'minat'               => 'Cloud',
            'status_ketersediaan' => 'tersedia',
            'peluang_dicari'      => ['PKL / Prakerin', 'Magang Industri'],
            'is_verified'         => true,
            'is_featured'         => true,
        ]);

        Sertifikat::updateOrCreate([
            'user_id' => $this->siswa->id,
            'nama'    => 'Sertifikat BNSP Test',
        ], [
            'penerbit'         => 'LSP-P1 Wikrama',
            'nomor_sertifikat' => 'BNSP-TEST-001',
            'jenis'            => 'keahlian',
            'tanggal_terbit'   => now()->subMonth()->toDateString(),
            'status'           => 'verified',
        ]);

        $response = $this->get(route('public.talenta.show', $this->siswa->username));

        $response->assertStatus(200);
        $response->assertSee('Sertifikasi &amp; Lisensi Keahlian Terverifikasi', false);
        $response->assertSee('Sertifikat BNSP Test');
        $response->assertSee('Status Kesiapan &amp; Kemitraan', false);
        $response->assertSee('PKL / Prakerin');
    }

    public function test_siswa_can_manage_and_upload_certificate(): void
    {
        Storage::fake('public');

        $this->actingAs($this->siswa);

        $response = $this->get(route('siswa.sertifikat.index'));
        $response->assertStatus(200);

        $file = UploadedFile::fake()->create('sertifikat.pdf', 500, 'application/pdf');

        $postResponse = $this->post(route('siswa.sertifikat.store'), [
            'nama'             => 'Sertifikat Baru Siswa Test',
            'penerbit'         => 'Dicoding Indonesia',
            'nomor_sertifikat' => 'DICODING-TEST-99',
            'jenis'            => 'pelatihan',
            'tanggal_terbit'   => '2025-06-01',
            'file'             => $file,
        ]);

        $postResponse->assertRedirect();
        $this->assertDatabaseHas('sertifikats', [
            'user_id' => $this->siswa->id,
            'nama'    => 'Sertifikat Baru Siswa Test',
            'status'  => 'pending',
        ]);
    }

    public function test_guru_and_admin_can_verify_certificate(): void
    {
        $cert = Sertifikat::create([
            'user_id'        => $this->siswa->id,
            'nama'           => 'Sertifikat Pending untuk Diverifikasi',
            'penerbit'       => 'Cisco Academy',
            'jenis'          => 'keahlian',
            'tanggal_terbit' => '2025-05-01',
            'status'         => 'pending',
        ]);

        // Guru verifikasi
        $this->actingAs($this->guru);

        $verifyResponse = $this->patch(route('guru.sertifikat.verify', $cert), [
            'catatan' => 'Sertifikat valid dan terverifikasi oleh pembimbing.',
        ]);

        $verifyResponse->assertRedirect();
        $this->assertDatabaseHas('sertifikats', [
            'id'      => $cert->id,
            'status'  => 'verified',
            'catatan' => 'Sertifikat valid dan terverifikasi oleh pembimbing.',
        ]);
    }

    public function test_siswa_can_update_availability_and_opportunities(): void
    {
        $this->actingAs($this->siswa);

        $response = $this->put(route('siswa.talenta.update'), [
            'headline'            => 'Senior Laravel Artisan & Fullstack',
            'bio'                 => 'Siswa fokus web modern',
            'status_ketersediaan' => 'sedang_pkl',
            'peluang_dicari'      => ['PKL / Prakerin', 'Proyek Lepas (Freelance)'],
            'keahlian_raw'        => 'PHP, Laravel, MySQL, Docker',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('talentas', [
            'user_id'             => $this->siswa->id,
            'status_ketersediaan' => 'sedang_pkl',
        ]);
    }
}


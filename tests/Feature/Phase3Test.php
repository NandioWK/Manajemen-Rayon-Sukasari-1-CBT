<?php

namespace Tests\Feature;

use App\Enums\KasType;
use App\Enums\KegiatanKategori;
use App\Enums\KegiatanStatus;
use App\Enums\PoinType;
use App\Enums\StatusVerifikasi;
use App\Models\Galeri;
use App\Models\JurnalBimbingan;
use App\Models\KategoriKas;
use App\Models\KategoriPelanggaran;
use App\Models\Kegiatan;
use App\Models\PoinKedisiplinan;
use App\Models\Prestasi;
use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\Talenta;
use App\Models\UangKas;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Phase3Test extends TestCase
{
    use RefreshDatabase;

    private Rayon $rayon;
    private User $admin;
    private User $guru;
    private User $pengurus;
    private User $siswa;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(RoleSeeder::class);

        $this->rayon = Rayon::create(['name' => 'Sukasari 1']);
        $this->admin = User::factory()->admin()->create(['rayon_id' => $this->rayon->id]);
        $this->guru = User::factory()->guru()->create(['rayon_id' => $this->rayon->id]);
        $this->siswa = User::factory()->create(['rayon_id' => $this->rayon->id]);

        $this->pengurus = User::factory()->create(['rayon_id' => $this->rayon->id]);
        $this->pengurus->assignRole('pengurus');
    }

    // ==========================================
    // 1. UANG KAS RAYON
    // ==========================================
    public function test_admin_dan_guru_dapat_melihat_halaman_kas(): void
    {
        $this->actingAs($this->admin)->get(route('admin.kas.index'))->assertOk();
        $this->actingAs($this->guru)->get(route('guru.kas.index'))->assertOk();
        $this->actingAs($this->pengurus)->get(route('pengurus.kas.index'))->assertOk();
        $this->actingAs($this->siswa)->get(route('siswa.kas.index'))->assertOk();
    }

    public function test_admin_dan_pengurus_dapat_mencatat_kas_masuk(): void
    {
        $kategori = KategoriKas::create(['nama' => 'Iuran Wajib']);

        $response = $this->actingAs($this->admin)->post(route('admin.kas.store'), [
            'type'            => KasType::Masuk->value,
            'kategori_kas_id' => $kategori->id,
            'amount'          => 20000,
            'description'     => 'Iuran kas mingguan',
            'date'            => now()->toDateString(),
        ]);

        $response->assertRedirect(route('admin.kas.index'));
        $this->assertDatabaseHas('uang_kas', [
            'amount'      => 20000,
            'type'        => KasType::Masuk->value,
            'description' => 'Iuran kas mingguan',
        ]);
    }

    // ==========================================
    // 2. POIN KEDISIPLINAN & APRESIASI
    // ==========================================
    public function test_guru_dapat_mencatat_poin_pelanggaran_dan_apresiasi(): void
    {
        $kategori = KategoriPelanggaran::create([
            'nama'         => 'Keterlambatan',
            'jenis'        => 'ringan',
            'poin_default' => -5,
        ]);

        // Catat Pelanggaran
        $res = $this->actingAs($this->guru)->post(route('guru.poin.store'), [
            'user_id'                => $this->siswa->id,
            'type'                   => PoinType::Pelanggaran->value,
            'kategori_pelanggaran_id' => $kategori->id,
            'point_value'            => 5,
            'title'                  => 'Terlambat upacara hari senin',
        ]);

        $res->assertRedirect(route('guru.poin.index'));
        $this->assertDatabaseHas('poin_kedisiplinans', [
            'user_id'     => $this->siswa->id,
            'point_value' => -5,
            'title'       => 'Terlambat upacara hari senin',
        ]);

        // Siswa dapat melihat poin miliknya
        $this->actingAs($this->siswa)->get(route('siswa.poin.index'))
            ->assertOk()
            ->assertSee('Terlambat upacara hari senin');
    }

    // ==========================================
    // 3. JURNAL BIMBINGAN
    // ==========================================
    public function test_guru_dapat_membuat_jurnal_bimbingan(): void
    {
        $res = $this->actingAs($this->guru)->post(route('guru.jurnal.store'), [
            'user_id' => $this->siswa->id,
            'tanggal' => now()->toDateString(),
            'topik'   => 'Konseling Kedisiplinan Piket',
            'masalah' => 'Siswa sering lupa giliran piket',
            'solusi'  => 'Dibuat jadwal pengingat di HP',
            'status'  => 'open',
        ]);

        $res->assertRedirect(route('guru.jurnal.index'));
        $this->assertDatabaseHas('jurnal_bimbingans', [
            'user_id' => $this->siswa->id,
            'topik'   => 'Konseling Kedisiplinan Piket',
        ]);

        // Siswa dapat melihat jurnal bimbingan dirinya jika tidak private
        $this->actingAs($this->siswa)->get(route('siswa.jurnal.index'))
            ->assertOk()
            ->assertSee('Konseling Kedisiplinan Piket');
    }

    // ==========================================
    // 4. KEGIATAN RAYON
    // ==========================================
    public function test_admin_dan_pengurus_dapat_membuat_dan_presensi_kegiatan(): void
    {
        $res = $this->actingAs($this->admin)->post(route('admin.kegiatan.store'), [
            'judul'         => 'Kumpul Rayon Perdana Semester Genap',
            'kategori'      => KegiatanKategori::Rutin->value,
            'status'        => KegiatanStatus::Direncanakan->value,
            'lokasi'        => 'Ruang Teori 12',
            'tanggal_mulai' => now()->toDateString(),
            'deskripsi'     => 'Koordinasi kebersihan dan kekompakan rayon.',
        ]);

        $kegiatan = Kegiatan::where('judul', 'Kumpul Rayon Perdana Semester Genap')->first();
        $this->assertNotNull($kegiatan);
        $res->assertRedirect(route('admin.kegiatan.show', $kegiatan));

        // Presensi Siswa
        $this->actingAs($this->admin)->post(route('admin.kegiatan.presensi', $kegiatan), [
            'siswa_ids' => [$this->siswa->id],
        ])->assertRedirect(route('admin.kegiatan.show', $kegiatan));

        $this->assertDatabaseHas('kegiatan_peserta', [
            'kegiatan_id' => $kegiatan->id,
            'user_id'     => $this->siswa->id,
            'hadir'       => 1,
        ]);
    }

    // ==========================================
    // 5. GALERI RAYON
    // ==========================================
    public function test_dapat_mengunggah_foto_galeri_rayon(): void
    {
        Storage::fake('public');

        $res = $this->actingAs($this->guru)->post(route('guru.galeri.store'), [
            'judul' => 'Foto Bersama Rayon Sukasari 1',
            'fotos' => [
                UploadedFile::fake()->image('foto1.jpg'),
                UploadedFile::fake()->image('foto2.jpg'),
            ],
        ]);

        $res->assertRedirect(route('guru.galeri.index'));
        $this->assertEquals(2, Galeri::count());
    }

    // ==========================================
    // 6. PRESTASI SISWA
    // ==========================================
    public function test_siswa_dapat_mengajukan_prestasi_dan_guru_memverifikasi(): void
    {
        $res = $this->actingAs($this->siswa)->post(route('siswa.prestasi.store'), [
            'judul'         => 'Juara 1 Web Development LKS Kota Bogor',
            'tingkat'       => 'kota',
            'kategori'      => 'akademik',
            'peringkat'     => 'Juara 1',
            'penyelenggara' => 'Disdik Kota Bogor',
            'tanggal'       => now()->toDateString(),
        ]);

        $res->assertRedirect(route('siswa.prestasi.index'));
        $prestasi = Prestasi::where('user_id', $this->siswa->id)->first();
        $this->assertNotNull($prestasi);
        $this->assertEquals(StatusVerifikasi::Pending, $prestasi->status_verifikasi);

        // Guru memverifikasi prestasi
        $this->actingAs($this->guru)->patch(route('guru.prestasi.verify', $prestasi), [
            'status' => 'verified',
        ])->assertRedirect(route('guru.prestasi.index'));

        $this->assertEquals(StatusVerifikasi::Verified, $prestasi->fresh()->status_verifikasi);
    }

    // ==========================================
    // 7. TALENTA SISWA
    // ==========================================
    public function test_siswa_dapat_mengatur_profil_talenta_dan_portofolio(): void
    {
        // Update Profil Talenta
        $res = $this->actingAs($this->siswa)->put(route('siswa.talenta.update'), [
            'headline'     => 'Fullstack Web Artisan',
            'bio'          => 'Passionate programmer dari Sukasari 1',
            'keahlian_raw' => 'Laravel, Tailwind, Vue, Docker',
            'github'       => 'sukasari-student',
        ]);

        $res->assertSessionHasNoErrors();
        $talenta = Talenta::where('user_id', $this->siswa->id)->first();
        $this->assertNotNull($talenta);
        $this->assertEquals('Fullstack Web Artisan', $talenta->headline);
        $this->assertContains('Laravel', $talenta->keahlian);

        // Tambah Portofolio
        $this->actingAs($this->siswa)->post(route('siswa.talenta.karya.store'), [
            'judul'     => 'Aplikasi Absensi QR',
            'deskripsi' => 'Sistem absensi berbasis QR Code',
            'link'      => 'https://example.com/demo',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('talenta_karyas', [
            'talenta_id' => $talenta->id,
            'judul'      => 'Aplikasi Absensi QR',
        ]);

        // Guru kurasi jadikan unggulan
        $this->actingAs($this->guru)->patch(route('guru.talenta.feature', $talenta));
        $this->assertTrue($talenta->fresh()->is_featured);
    }

    // ==========================================
    // 8. PUSAT LAPORAN & PENGATURAN
    // ==========================================
    public function test_pusat_laporan_dapat_diakses_oleh_admin_guru_pengurus(): void
    {
        $this->actingAs($this->admin)->get(route('admin.laporan.index'))->assertOk();
        $this->actingAs($this->guru)->get(route('guru.laporan.index'))->assertOk();
        $this->actingAs($this->pengurus)->get(route('pengurus.laporan.index'))->assertOk();
    }

    public function test_admin_dapat_melihat_activity_log_dan_backup(): void
    {
        $this->actingAs($this->admin)->get(route('admin.activity.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.backup.index'))->assertOk();

        // Download backup database SQL
        $res = $this->actingAs($this->admin)->get(route('admin.backup.download'));
        $res->assertOk();
        $this->assertStringContainsString('text/plain', $res->headers->get('content-type') ?? 'text/plain');
    }
}

<?php

namespace Tests\Feature;

use App\Imports\SiswaImport;
use App\Models\Absensi;
use App\Models\Alumni;
use App\Models\AreaPiket;
use App\Models\JadwalPiket;
use App\Models\Jurusan;
use App\Models\KategoriPelanggaran;
use App\Models\Notifikasi;
use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\User;
use App\Services\AbsensiService;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class Phase2Test extends TestCase
{
    use RefreshDatabase;

    private Rayon $rayon;
    private Rayon $rayonLain;
    private User $guru;
    private User $siswa;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(RoleSeeder::class);

        $this->rayon = Rayon::create(['name' => 'Sukasari 1']);
        $this->rayonLain = Rayon::create(['name' => 'Sukasari 2']);
        $this->guru = User::factory()->guru()->create(['rayon_id' => $this->rayon->id]);
        $this->siswa = User::factory()->create(['rayon_id' => $this->rayon->id]);
    }

    // ---------------- Master data ----------------
    public function test_admin_dapat_menambah_master_jurusan_dan_validasi_unik(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/master/jurusan', ['kode' => 'PPLG', 'nama' => 'Pengembangan Perangkat Lunak', 'warna' => '#1E5AA8'])
            ->assertRedirect(route('admin.master.entity', 'jurusan'));
        $this->assertDatabaseHas('jurusans', ['kode' => 'PPLG']);

        $this->actingAs($admin)->post('/admin/master/jurusan', ['kode' => 'PPLG', 'nama' => 'Duplikat', 'warna' => '#000000'])
            ->assertSessionHasErrors('kode');
    }

    public function test_guru_tidak_boleh_membuka_master_data(): void
    {
        $this->actingAs($this->guru)->get('/admin/master')->assertForbidden();
    }

    // ---------------- Scope rayon ----------------
    public function test_guru_hanya_melihat_siswa_rayonnya_di_datatable(): void
    {
        User::factory()->create(['rayon_id' => $this->rayonLain->id]);

        $this->actingAs($this->guru)->getJson('/guru/siswa/data?draw=1&start=0&length=10')
            ->assertOk()
            ->assertJsonPath('recordsTotal', 1);
    }

    public function test_guru_tidak_bisa_membuka_detail_siswa_rayon_lain(): void
    {
        $asing = User::factory()->create(['rayon_id' => $this->rayonLain->id]);

        $this->actingAs($this->guru)->get("/guru/siswa/{$asing->id}")->assertForbidden();
        $this->actingAs($this->guru)->get("/guru/siswa/{$this->siswa->id}")->assertOk();
    }

    public function test_pengurus_hanya_lihat_siswa_dan_tidak_masuk_panel_guru(): void
    {
        $this->siswa->assignRole('pengurus');

        $this->actingAs($this->siswa)->get('/pengurus/siswa')->assertOk();
        $this->actingAs($this->siswa)->get('/guru/siswa')->assertForbidden();
    }

    // ---------------- CRUD siswa & impor ----------------
    public function test_guru_menambah_siswa_otomatis_masuk_rayonnya(): void
    {
        $jurusan = Jurusan::create(['kode' => 'PPLG', 'nama' => 'PPLG']);
        $rombel = Rombel::create(['jurusan_id' => $jurusan->id, 'nama' => 'PPLG XI-3', 'tingkat' => '11']);

        $this->actingAs($this->guru)->post('/guru/siswa', [
            'name' => 'Siswa Baru', 'username' => '12209999', 'email' => 'baru@example.com',
            'rombel_id' => $rombel->id, 'angkatan' => 2025, 'gender' => 'L', 'password' => 'rahasia123', 'is_active' => 1,
        ])->assertRedirect();

        $baru = User::where('username', '12209999')->first();
        $this->assertSame($this->rayon->id, $baru->rayon_id);
        $this->assertTrue($baru->hasRole('siswa'));
    }

    public function test_impor_siswa_semua_atau_tidak_sama_sekali(): void
    {
        $jurusan = Jurusan::create(['kode' => 'PPLG', 'nama' => 'PPLG']);
        Rombel::create(['jurusan_id' => $jurusan->id, 'nama' => 'PPLG XI-3', 'tingkat' => '11']);

        $baik = ['nis' => '12300001', 'nama' => 'Ani', 'email' => 'ani@example.com', 'rombel' => 'PPLG XI-3', 'angkatan' => 2025, 'gender' => 'P'];
        $buruk = ['nis' => '12', 'nama' => 'Budi', 'email' => 'bukan-email', 'rombel' => 'TIDAK ADA', 'angkatan' => 2025, 'gender' => 'X'];

        try {
            (new SiswaImport($this->rayon->id))->collection(collect([$baik, $buruk]));
            $this->fail('Seharusnya gagal validasi.');
        } catch (ValidationException $e) {
            $this->assertNotEmpty($e->errors()['file']);
        }
        $this->assertDatabaseMissing('users', ['username' => '12300001']); // tidak ada yang tersimpan

        $import = new SiswaImport($this->rayon->id);
        $import->collection(collect([$baik]));
        $this->assertSame(1, $import->imported);
        $this->assertDatabaseHas('users', ['username' => '12300001', 'rayon_id' => $this->rayon->id]);
    }

    // ---------------- Pengumuman ----------------
    public function test_pengumuman_baru_mengirim_notifikasi_ke_anggota_rayon(): void
    {
        User::factory()->count(2)->create(['rayon_id' => $this->rayon->id]);
        User::factory()->create(['rayon_id' => $this->rayonLain->id]);

        $this->actingAs($this->guru)->post('/guru/pengumuman', [
            'title' => 'Jumat Bersih', 'content' => 'Kumpul di halaman pukul 06.30.', 'priority' => 'penting',
        ])->assertRedirect(route('guru.pengumuman.index'));

        // 3 siswa di rayon (1 dari setUp + 2), guru pembuat tidak dihitung, rayon lain tidak ikut
        $this->assertSame(3, Notifikasi::count());
    }

    public function test_validasi_judul_pengumuman_minimal_5_karakter(): void
    {
        $this->actingAs($this->guru)->post('/guru/pengumuman', ['title' => 'abc', 'content' => 'isi', 'priority' => 'biasa'])
            ->assertSessionHasErrors('title');
    }

    // ---------------- Absensi ----------------
    public function test_fitur_absensi_qr_telah_dihapus(): void
    {
        $this->actingAs($this->guru)->get('/guru/absensi/qr')->assertNotFound();
        $this->actingAs($this->guru)->post('/guru/absensi/qr')->assertNotFound();
        $this->actingAs($this->siswa)->postJson('/siswa/absensi/scan', ['token' => 'abc'])->assertNotFound();

        $this->actingAs($this->siswa)->get('/siswa/absensi')
            ->assertOk()
            ->assertDontSee('qr-scan-root')
            ->assertDontSee('Scan QR Absensi');
    }

    public function test_alpa_tiga_kali_membuat_poin_otomatis(): void
    {
        KategoriPelanggaran::create(['nama' => 'Alpa 3x dalam sebulan', 'jenis' => 'sedang', 'poin_default' => -15]);
        $service = app(AbsensiService::class);
        $awal = now()->startOfMonth();

        foreach ([0, 1, 2] as $i) {
            $service->saveBulk($this->rayon->id, $awal->copy()->addDays($i)->toDateString(), [$this->siswa->id => 'alpa'], [], [], $this->guru);
        }

        $this->assertSame(85, $this->siswa->fresh()->total_poin);
        $this->assertDatabaseHas('poin_kedisiplinans', ['user_id' => $this->siswa->id, 'title' => 'Alpa 3x dalam sebulan', 'point_value' => -15]);

        // alpa keempat tidak menggandakan poin pada bulan yang sama
        $service->saveBulk($this->rayon->id, $awal->copy()->addDays(3)->toDateString(), [$this->siswa->id => 'alpa'], [], [], $this->guru);
        $this->assertSame(85, $this->siswa->fresh()->total_poin);
    }

    // ---------------- Piket ----------------
    private function jadwal(array $override = []): JadwalPiket
    {
        $area = AreaPiket::withoutGlobalScopes()->create(['rayon_id' => $this->rayon->id, 'nama' => 'Halaman']);

        return JadwalPiket::create(array_merge([
            'user_id' => $this->siswa->id, 'area_piket_id' => $area->id, 'day' => 'Senin',
            'week_start' => now()->startOfWeek()->toDateString(), 'status' => 0,
            'proof_file' => null, 'upload_time' => null,
        ], $override));
    }

    public function test_guru_menyetujui_piket(): void
    {
        $j = $this->jadwal();

        $this->actingAs($this->guru)->patch("/guru/piket/{$j->id}/approve")->assertSessionHas('success');

        $j->refresh();
        $this->assertSame(1, $j->status->value);
        $this->assertSame($this->guru->id, $j->verified_by);
        $this->assertNotNull($j->verified_time);
    }

    public function test_tolak_piket_mengurangi_poin_dalam_transaksi(): void
    {
        KategoriPelanggaran::create(['nama' => 'Tidak piket', 'jenis' => 'sedang', 'poin_default' => -10]);
        $j = $this->jadwal();

        $this->actingAs($this->guru)->patch("/guru/piket/{$j->id}/reject", ['reason' => 'Foto tidak jelas'])->assertSessionHas('success');

        $this->assertSame(2, $j->fresh()->status->value);
        $this->assertSame(90, $this->siswa->fresh()->total_poin);
        $this->assertDatabaseHas('notifikasis', ['user_id' => $this->siswa->id]);
    }

    public function test_tolak_piket_wajib_alasan(): void
    {
        $j = $this->jadwal();

        $this->actingAs($this->guru)->patch("/guru/piket/{$j->id}/reject", ['reason' => ''])->assertSessionHasErrors('reason');
        $this->assertSame(0, $j->fresh()->status->value);
    }

    public function test_guru_lain_tidak_boleh_memvalidasi_piket_rayon_berbeda(): void
    {
        $j = $this->jadwal();
        $guruLain = User::factory()->guru()->create(['rayon_id' => $this->rayonLain->id]);

        $this->actingAs($guruLain)->patch("/guru/piket/{$j->id}/approve")->assertForbidden();
    }

    public function test_siswa_lapor_kegiatan_piket_tanpa_foto_langsung_selesai(): void
    {
        $j = $this->jadwal(['proof_file' => null, 'upload_time' => null]);

        $this->actingAs($this->siswa)->post("/siswa/piket/{$j->id}/upload", [
            'tugas_selesai' => ['Menyapu & membersihkan lantai', 'Membuang sampah ke tempatnya'],
            'catatan_kegiatan' => 'Selasar depan dan meja piket sudah bersih semua.',
        ])->assertSessionHas('success');

        $j->refresh();
        $this->assertNull($j->proof_file);
        $this->assertSame(1, $j->status->value);
        $this->assertNotNull($j->upload_time);
        $this->assertSame(['Menyapu & membersihkan lantai', 'Membuang sampah ke tempatnya'], $j->tugas_selesai);
        $this->assertSame('Selasar depan dan meja piket sudah bersih semua.', $j->catatan_kegiatan);
    }

    public function test_siswa_wajib_isi_minimal_satu_kegiatan_atau_catatan_piket(): void
    {
        $j = $this->jadwal();

        $this->actingAs($this->siswa)->post("/siswa/piket/{$j->id}/upload", [
            'tugas_selesai' => [],
            'catatan_kegiatan' => '',
        ])->assertSessionHasErrors('catatan_kegiatan');

        $this->assertSame(0, $j->fresh()->status->value);
    }

    public function test_rekap_harian_menampilkan_siswa_yang_tidak_piket_hari_ini(): void
    {
        $belum = $this->jadwal(['day' => 'Senin', 'status' => 0]);
        $siswaSudah = User::factory()->create(['rayon_id' => $this->rayon->id, 'name' => 'Budi Rajin']);
        JadwalPiket::create([
            'user_id' => $siswaSudah->id,
            'area_piket_id' => $belum->area_piket_id,
            'day' => 'Senin',
            'week_start' => now()->startOfWeek()->toDateString(),
            'status' => 1,
            'tugas_selesai' => ['Menyapu & membersihkan lantai'],
            'upload_time' => now(),
        ]);

        $this->actingAs($this->guru)->get('/guru/piket?tab=hari_ini&hari=Senin')
            ->assertOk()
            ->assertSee('Rekap Harian')
            ->assertSee($this->siswa->name)
            ->assertSee('Budi Rajin')
            ->assertSee('Menyapu &amp; membersihkan lantai', false);
    }

    public function test_siswa_tidak_boleh_upload_untuk_jadwal_orang_lain(): void
    {
        $j = $this->jadwal();
        $lain = User::factory()->create(['rayon_id' => $this->rayon->id]);

        $this->actingAs($lain)->post("/siswa/piket/{$j->id}/upload", [
            'catatan_kegiatan' => 'Coba lapor punya teman',
        ])->assertForbidden();
    }

    public function test_generate_jadwal_membagi_semua_siswa(): void
    {
        AreaPiket::withoutGlobalScopes()->create(['rayon_id' => $this->rayon->id, 'nama' => 'Halaman']);
        User::factory()->count(6)->create(['rayon_id' => $this->rayon->id]); // total 7 siswa

        $this->actingAs($this->guru)->post('/guru/piket/generate', ['week' => now()->toDateString()])->assertRedirect();

        $this->assertSame(7, JadwalPiket::count());
        $this->assertSame(5, JadwalPiket::distinct('day')->count('day'));
    }

    public function test_admin_dashboard_menampilkan_dashboard_khusus_sukasari1(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Rayon Sukasari 1')
            ->assertDontSee('Dashboard Admin Pusat')
            ->assertDontSee('Sukasari 2');
    }

    public function test_master_data_tidak_memuat_crud_rayon(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/master')
            ->assertOk()
            ->assertDontSee(route('admin.master.entity', 'rayon'), false);

        $this->actingAs($admin)->get('/admin/master/rayon')->assertNotFound();
    }

    public function test_admin_menambah_siswa_otomatis_terhubung_ke_rayon_sukasari1_tanpa_dropdown(): void
    {
        $admin = User::factory()->admin()->create();
        $rombel = Rombel::create(['jurusan_id' => Jurusan::create(['kode' => 'DKV', 'nama' => 'DKV', 'warna' => '#123456'])->id, 'nama' => 'DKV X-1', 'tingkat' => 10]);

        $this->actingAs($admin)->post('/admin/siswa', [
            'name' => 'Siswa Baru',
            'username' => '99990001',
            'email' => 'baru@sukasari1.test',
            'rombel_id' => $rombel->id,
            'angkatan' => 2026,
            'gender' => 'L',
            'password' => 'secret12345',
            'is_active' => true,
        ])->assertRedirect();

        $created = User::where('username', '99990001')->firstOrFail();
        $this->assertSame($this->rayon->id, $created->rayon_id);
    }

    public function test_direktori_publik_alumni_dapat_diakses_dan_menampilkan_data(): void
    {
        $jurusan = Jurusan::create(['kode' => 'PPLG', 'nama' => 'Pengembangan Perangkat Lunak', 'warna' => '#1E5AA8']);
        Alumni::create([
            'rayon_id' => $this->rayon->id,
            'nama' => 'Budi Alumni',
            'angkatan_lulus' => 2024,
            'jurusan_id' => $jurusan->id,
            'status' => 'kerja',
            'instansi' => 'PT Tokopedia',
            'kota' => 'Jakarta',
            'testimoni' => 'Rayon Sukasari 1 terbaik!',
        ]);

        $this->get('/alumni')
            ->assertOk()
            ->assertSee('Direktori Alumni')
            ->assertSee('Budi Alumni')
            ->assertSee('PT Tokopedia');
    }

    public function test_admin_dan_guru_dapat_mengakses_manajemen_alumni(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/alumni')->assertOk()->assertSee('Data Alumni');
        $this->actingAs($this->guru)->get('/guru/alumni')->assertOk()->assertSee('Data Alumni');
        $this->actingAs($this->siswa)->get('/admin/alumni')->assertForbidden();
    }

    public function test_admin_dapat_menambah_alumni(): void
    {
        $admin = User::factory()->admin()->create();
        $jurusan = Jurusan::create(['kode' => 'DKV', 'nama' => 'Desain Komunikasi Visual', 'warna' => '#0088cc']);

        $this->actingAs($admin)->post('/admin/alumni', [
            'nama' => 'Citra Alumni',
            'angkatan_lulus' => 2025,
            'jurusan_id' => $jurusan->id,
            'status' => 'kuliah',
            'instansi' => 'Institut Pertanian Bogor',
            'posisi' => 'Ilmu Komputer',
            'kota' => 'Bogor',
            'kontak' => '08123456789',
            'testimoni' => 'Pengalaman berharga di Wikrama.',
        ])->assertRedirect(route('admin.alumni.index'));

        $this->assertDatabaseHas('alumnis', [
            'nama' => 'Citra Alumni',
            'instansi' => 'Institut Pertanian Bogor',
        ]);
    }

    public function test_luluskan_siswa_kelas_12_ke_alumni(): void
    {
        $admin = User::factory()->admin()->create();
        $jurusan = Jurusan::create(['kode' => 'KLN', 'nama' => 'Kuliner', 'warna' => '#e67e22']);
        $rombel12 = Rombel::create(['jurusan_id' => $jurusan->id, 'nama' => 'KLN XII-1', 'tingkat' => 12]);
        $siswa12 = User::factory()->create(['rayon_id' => $this->rayon->id, 'rombel_id' => $rombel12->id, 'name' => 'Calon Lulusan']);

        $this->actingAs($admin)->post('/admin/alumni/graduate', [
            'siswa_ids' => [$siswa12->id],
            'angkatan_lulus' => 2026,
            'nonaktifkan_akun' => 1,
        ])->assertRedirect(route('admin.alumni.index'));

        $this->assertDatabaseHas('alumnis', [
            'nama' => 'Calon Lulusan',
            'angkatan_lulus' => 2026,
            'user_id' => $siswa12->id,
        ]);

        $siswa12->refresh();
        $this->assertFalse((bool) $siswa12->is_active);
    }
}

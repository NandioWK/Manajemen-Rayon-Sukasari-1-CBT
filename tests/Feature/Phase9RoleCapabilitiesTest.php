<?php

namespace Tests\Feature;

use App\Enums\Hari;
use App\Enums\JabatanPengurus;
use App\Enums\JenisPelanggaran;
use App\Enums\KasType;
use App\Enums\PiketStatus;
use App\Enums\PoinType;
use App\Enums\UserRole;
use App\Models\AreaPiket;
use App\Models\Aspirasi;
use App\Models\JadwalPiket;
use App\Models\JurnalBimbingan;
use App\Models\Jurusan;
use App\Models\KategoriKas;
use App\Models\KategoriPelanggaran;
use App\Models\Notifikasi;
use App\Models\Pengumuman;
use App\Models\PoinKedisiplinan;
use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\StrukturPengurus;
use App\Models\UangKas;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase9RoleCapabilitiesTest extends TestCase
{
    use RefreshDatabase;

    private Rayon $rayon;
    private User $admin;
    private User $guru;
    private User $siswaBiasa;
    private Rombel $rombel;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(RoleSeeder::class);

        $this->guru = User::factory()->guru()->create([
            'name' => 'Didik Suryabuana, S.Kh, M.Kom',
        ]);
        $this->rayon = Rayon::create([
            'name' => 'Sukasari 1',
            'guru_id' => $this->guru->id,
            'slogan' => 'Satu Tujuan, Raih Masa Depan',
        ]);
        $this->guru->update(['rayon_id' => $this->rayon->id]);

        $this->admin = User::factory()->admin()->create([
            'rayon_id' => $this->rayon->id,
        ]);

        $jurusan = Jurusan::create([
            'kode' => 'PPLG',
            'nama' => 'Pengembangan Perangkat Lunak dan Gim',
            'warna' => '#1E5AA8',
        ]);
        $this->rombel = Rombel::create([
            'jurusan_id' => $jurusan->id,
            'nama' => 'PPLG XI-3',
            'tingkat' => '11',
        ]);

        $this->siswaBiasa = User::factory()->create([
            'rayon_id' => $this->rayon->id,
            'rombel_id' => $this->rombel->id,
            'username' => '12309900',
            'nis' => '12309900',
            'email' => 'rahasia.siswa@test.local',
            'phone' => '089999888777',
            'parent_phone' => '081111222333',
            'total_poin' => 62,
        ]);
    }

    private function makePengurus(JabatanPengurus $jabatan, string $username): User
    {
        $user = User::factory()->create([
            'rayon_id' => $this->rayon->id,
            'rombel_id' => $this->rombel->id,
            'username' => $username,
            'nis' => $username,
        ]);
        $user->assignRole('pengurus');

        StrukturPengurus::create([
            'rayon_id' => $this->rayon->id,
            'user_id' => $user->id,
            'jabatan' => $jabatan->value,
            'periode' => '2026/2027',
        ]);

        return $user->fresh();
    }

    public function test_bendahara_hanya_kelola_kas_laporan_dan_pengumuman(): void
    {
        $bendahara = $this->makePengurus(JabatanPengurus::Bendahara1, '12309805');
        $kategori = KategoriKas::create(['nama' => 'Iuran Mingguan']);

        $this->actingAs($bendahara)->get(route('pengurus.kas.index'))->assertOk();
        $this->actingAs($bendahara)->get(route('pengurus.laporan.index'))->assertOk();
        $this->actingAs($bendahara)->get(route('pengurus.pengumuman.create'))->assertOk();

        $this->actingAs($bendahara)->post(route('pengurus.kas.store'), [
            'kategori_kas_id' => $kategori->id,
            'type' => KasType::Masuk->value,
            'amount' => 50000,
            'description' => 'Kas Rayon Bulan Berjalan',
            'date' => now()->toDateString(),
        ])->assertRedirect(route('pengurus.kas.index'));

        // Diblokir dari modul non-tugasnya
        $this->actingAs($bendahara)->get(route('pengurus.kegiatan.index'))->assertForbidden();
        $this->actingAs($bendahara)->get(route('pengurus.galeri.index'))->assertForbidden();
        $this->actingAs($bendahara)->get(route('pengurus.siswa.index'))->assertForbidden();
        $this->actingAs($bendahara)->get(route('pengurus.piket.index'))->assertForbidden();

        // Tetap bisa mengakses menu siswa pribadinya
        $this->actingAs($bendahara)->get(route('siswa.piket.index'))->assertOk();
        $this->actingAs($bendahara)->get(route('siswa.jurnal.index'))->assertOk();
        $this->actingAs($bendahara)->get(route('siswa.poin.index'))->assertOk();
    }

    public function test_ketua_dan_sekretaris_sesuai_matriks_kapabilitas(): void
    {
        $ketua = $this->makePengurus(JabatanPengurus::Ketua, '12309801');
        $sekretaris = $this->makePengurus(JabatanPengurus::Sekretaris1, '12309803');
        $kategoriKas = KategoriKas::create(['nama' => 'Kas Umum']);
        $area = AreaPiket::create(['rayon_id' => $this->rayon->id, 'nama' => 'Ruang Rayon']);
        $jadwal = JadwalPiket::create([
            'user_id' => $this->siswaBiasa->id,
            'area_piket_id' => $area->id,
            'day' => Hari::Senin->value,
            'week_start' => now()->startOfWeek()->toDateString(),
            'status' => PiketStatus::Pending->value,
        ]);

        // Ketua: bisa lihat kas & piket (read-only), siswa, kegiatan, galeri, laporan; tidak boleh ubah kas atau approve piket
        $this->actingAs($ketua)->get(route('pengurus.kas.index'))->assertOk();
        $this->actingAs($ketua)->get(route('pengurus.piket.index'))->assertOk();
        $this->actingAs($ketua)->get(route('pengurus.siswa.index'))->assertOk();
        $this->actingAs($ketua)->get(route('pengurus.kegiatan.index'))->assertOk();
        $this->actingAs($ketua)->get(route('pengurus.galeri.index'))->assertOk();
        $this->actingAs($ketua)->get(route('pengurus.laporan.index'))->assertOk();

        $this->actingAs($ketua)->get(route('pengurus.kas.create'))->assertForbidden();
        $this->actingAs($ketua)->post(route('pengurus.kas.store'), [
            'kategori_kas_id' => $kategoriKas->id,
            'type' => KasType::Masuk->value,
            'amount' => 10000,
            'description' => 'Coba Input Ketua',
            'date' => now()->toDateString(),
        ])->assertForbidden();
        $this->actingAs($ketua)->patch(route('pengurus.piket.approve', $jadwal))->assertForbidden();

        // Sekretaris: siswa, kegiatan, galeri, pengumuman, laporan OK; kas & piket manage Ditolak
        $this->actingAs($sekretaris)->get(route('pengurus.siswa.index'))->assertOk();
        $this->actingAs($sekretaris)->get(route('pengurus.kegiatan.index'))->assertOk();
        $this->actingAs($sekretaris)->get(route('pengurus.galeri.index'))->assertOk();
        $this->actingAs($sekretaris)->get(route('pengurus.laporan.index'))->assertOk();
        $this->actingAs($sekretaris)->get(route('pengurus.kas.index'))->assertForbidden();
        $this->actingAs($sekretaris)->get(route('pengurus.piket.index'))->assertForbidden();
    }

    public function test_koordinator_piket_validasi_harian_dan_tab_jadwal_aman(): void
    {
        $koor = $this->makePengurus(JabatanPengurus::KoordinatorPiket, '12309809');
        $area = AreaPiket::create(['rayon_id' => $this->rayon->id, 'nama' => 'Koridor Sukasari']);
        $jadwal = JadwalPiket::create([
            'user_id' => $this->siswaBiasa->id,
            'area_piket_id' => $area->id,
            'day' => Hari::Selasa->value,
            'week_start' => now()->startOfWeek()->toDateString(),
            'status' => PiketStatus::Pending->value,
        ]);

        // Halaman piket & tab jadwal harus merender tanpa error route generate/move
        $this->actingAs($koor)->get(route('pengurus.piket.index'))
            ->assertOk()
            ->assertDontSee('Generate Jadwal');
        $this->actingAs($koor)->get(route('pengurus.piket.index', ['tab' => 'jadwal']))
            ->assertOk();

        $this->actingAs($koor)->patch(route('pengurus.piket.approve', $jadwal))->assertRedirect();
        $this->assertEquals(PiketStatus::Approved, $jadwal->fresh()->status);

        // Tidak boleh akses modul lain
        $this->actingAs($koor)->get(route('pengurus.kas.index'))->assertForbidden();
        $this->actingAs($koor)->get(route('pengurus.laporan.index'))->assertForbidden();
        $this->actingAs($koor)->get(route('pengurus.siswa.index'))->assertForbidden();
    }

    public function test_seksi_bidang_lain_dapat_membuat_pengumuman_dan_tetap_punya_menu_siswa(): void
    {
        $dutaGizi = $this->makePengurus(JabatanPengurus::DutaGizi, '12309812');
        $kerohanian = $this->makePengurus(JabatanPengurus::SeksiKerohanian, '12309815');

        $this->actingAs($dutaGizi)->get(route('pengurus.pengumuman.index'))->assertOk();
        $this->actingAs($dutaGizi)->post(route('pengurus.pengumuman.store'), [
            'title' => 'Info Bekal Bergizi Seimbang',
            'content' => 'Jadwal minum TTD dan cek bekal sehat Jumat.',
            'priority' => 'darurat', // harus diturunkan ke penting untuk pengurus
            'is_pinned' => false,
        ])->assertRedirect(route('pengurus.pengumuman.index'));

        $created = Pengumuman::where('user_id', $dutaGizi->id)->first();
        $this->assertNotNull($created);
        $this->assertEquals('penting', $created->priority->value);

        // Kerohanian tidak boleh mengedit pengumuman milik Duta Gizi
        $this->actingAs($kerohanian)->get(route('pengurus.pengumuman.edit', $created))->assertForbidden();

        // Seksi bidang lain diblokir dari kas, siswa, kegiatan, galeri, laporan, piket
        foreach (['kas.index', 'siswa.index', 'kegiatan.index', 'galeri.index', 'laporan.index', 'piket.index'] as $route) {
            $this->actingAs($kerohanian)->get(route('pengurus.'.$route))->assertForbidden();
        }

        // Dashboard menampilkan menu pribadi siswa + pengumuman pengurus saja
        $dash = $this->actingAs($dutaGizi)->get(route('siswa.dashboard'));
        $dash->assertOk()
            ->assertSee('Seksi Kesehatan (Duta Gizi)')
            ->assertSee(route('siswa.piket.index'))
            ->assertSee(route('siswa.jurnal.index'))
            ->assertSee(route('siswa.poin.index'))
            ->assertSee(route('siswa.aspirasi.index'))
            ->assertDontSee(route('pengurus.kas.index'))
            ->assertDontSee(route('pengurus.laporan.index'));
    }

    public function test_privasi_siswa_terlindungi_dari_pengurus_dan_catatan_privat_guru(): void
    {
        $ketua = $this->makePengurus(JabatanPengurus::Ketua, '12309821');

        $kategoriKas = KategoriKas::create(['nama' => 'Tabungan Pribadi']);
        UangKas::create([
            'rayon_id' => $this->rayon->id,
            'user_id' => $this->siswaBiasa->id,
            'kategori_kas_id' => $kategoriKas->id,
            'type' => KasType::Masuk->value,
            'amount' => 75000,
            'description' => 'Setoran Pribadi Rahasia',
            'date' => now()->toDateString(),
            'created_by' => $this->guru->id,
        ]);

        $katPel = KategoriPelanggaran::create([
            'nama' => 'Keterlambatan Khusus',
            'jenis' => JenisPelanggaran::Sedang->value,
            'poin_default' => 15,
        ]);
        PoinKedisiplinan::create([
            'user_id' => $this->siswaBiasa->id,
            'kategori_pelanggaran_id' => $katPel->id,
            'type' => PoinType::Pelanggaran->value,
            'title' => 'Kejadian Rahasia Pelanggaran',
            'description' => 'Kronologi catatan pelanggaran rahasia.',
            'point_value' => -15,
            'created_by' => $this->guru->id,
        ]);

        JurnalBimbingan::create([
            'user_id' => $this->siswaBiasa->id,
            'guru_id' => $this->guru->id,
            'tanggal' => now()->toDateString(),
            'topik' => 'Topik Umum Publik',
            'masalah' => 'Adaptasi tugas',
            'solusi' => 'Susun jadwal belajar',
            'status' => 'selesai',
            'is_private' => false,
        ]);
        JurnalBimbingan::create([
            'user_id' => $this->siswaBiasa->id,
            'guru_id' => $this->guru->id,
            'tanggal' => now()->toDateString(),
            'topik' => 'Catatan Sangat Rahasia Guru',
            'masalah' => 'Konflik keluarga',
            'solusi' => 'Tindak lanjut eksklusif guru',
            'status' => 'open',
            'is_private' => true,
        ]);

        // Ketua membuka profil siswa -> semua data sensitif tidak ditampilkan
        $showRes = $this->actingAs($ketua)->get(route('pengurus.siswa.show', $this->siswaBiasa));
        $showRes->assertOk()
            ->assertSee($this->siswaBiasa->name)
            ->assertDontSee('rahasia.siswa@test.local')
            ->assertDontSee('089999888777')
            ->assertDontSee('081111222333')
            ->assertDontSee('Setoran Pribadi Rahasia')
            ->assertDontSee('Kejadian Rahasia Pelanggaran')
            ->assertDontSee('Catatan Sangat Rahasia Guru')
            ->assertDontSee('Topik Umum Publik')
            ->assertDontSee('62 poin');

        // Pencarian DataTables pengurus tidak mengembalikan poin numerik & tidak bisa search berdasarkan email
        $dtRes = $this->actingAs($ketua)->getJson(route('pengurus.siswa.data', [
            'draw' => 1,
            'search' => ['value' => 'rahasia.siswa@test.local'],
        ]));
        $dtRes->assertOk();
        $this->assertCount(0, $dtRes->json('data'));

        // Siswa membuka /siswa/jurnal -> catatan is_private = true tidak bocor baik di daftar maupun statistik
        $jurnalRes = $this->actingAs($this->siswaBiasa)->get(route('siswa.jurnal.index'));
        $jurnalRes->assertOk()
            ->assertSee('Topik Umum Publik')
            ->assertDontSee('Catatan Sangat Rahasia Guru');
        $this->assertEquals(1, $jurnalRes->viewData('stats')['total']);
    }

    public function test_suara_sukasari_eksklusif_guru_dan_admin(): void
    {
        $peerCounselor = $this->makePengurus(JabatanPengurus::PeerCounselor, '12309813');

        Aspirasi::create([
            'rayon_id' => $this->rayon->id,
            'user_id' => $this->siswaBiasa->id,
            'kategori' => 'anti_bullying',
            'judul' => 'Laporan Sensitif Siswa',
            'isi' => 'Keluhan yang hanya boleh dibaca pembimbing dan admin.',
            'is_anonim' => true,
            'status' => 'menunggu',
        ]);

        // Peer Counselor maupun pengurus tidak boleh mengakses kotak masuk Guru/Admin
        $this->actingAs($peerCounselor)->get(route('guru.aspirasi.index'))->assertForbidden();
        $this->actingAs($peerCounselor)->get(route('admin.aspirasi.index'))->assertForbidden();

        // Siswa/Peer Counselor hanya melihat kiriman miliknya sendiri di /siswa/aspirasi
        $this->actingAs($peerCounselor)->get(route('siswa.aspirasi.index'))
            ->assertOk()
            ->assertDontSee('Laporan Sensitif Siswa');

        // Pa Didik & Admin bisa menelaah
        $this->actingAs($this->guru)->get(route('guru.aspirasi.index'))
            ->assertOk()
            ->assertSee('Laporan Sensitif Siswa');
        $this->actingAs($this->admin)->get(route('admin.aspirasi.index'))
            ->assertOk()
            ->assertSee('Laporan Sensitif Siswa');
    }

    public function test_guru_dapat_menerima_notifikasi_dan_aktivasi_pendaftar_siswa(): void
    {
        // Registrasi siswa baru memicu notifikasi ke Guru Pembimbing & Admin
        $this->post('/register', [
            'name' => 'Calon Anggota Sukasari',
            'username' => '12410099',
            'email' => 'calon99@smkwikrama.sch.id',
            'role' => UserRole::Siswa->value,
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertRedirect(route('login'));

        $pendaftar = User::where('username', '12410099')->firstOrFail();
        $this->assertFalse($pendaftar->is_active);
        $this->assertDatabaseHas('notifikasis', [
            'user_id' => $this->guru->id,
            'judul' => 'Pendaftar siswa baru menunggu aktivasi',
        ]);

        // Widget aktivasi tampil di dashboard Guru
        $this->actingAs($this->guru)->get(route('guru.dashboard'))
            ->assertOk()
            ->assertSee('Calon Anggota Sukasari');

        // Guru mengaktifkan akun siswa
        $this->actingAs($this->guru)->patch(route('guru.users.activate', $pendaftar), [
            'rayon_id' => $this->rayon->id,
        ])->assertRedirect();

        $pendaftar->refresh();
        $this->assertTrue($pendaftar->is_active);
        $this->assertEquals($this->rayon->id, $pendaftar->rayon_id);
        $this->assertTrue(Notifikasi::where('user_id', $pendaftar->id)->where('judul', 'Akun diaktifkan')->exists());

        // Guru dapat menolak pendaftar siswa lain yang nonaktif
        $pendaftarTolak = User::factory()->create([
            'role' => UserRole::Siswa->value,
            'is_active' => false,
            'rayon_id' => null,
        ]);
        $this->actingAs($this->guru)->delete(route('guru.users.reject', $pendaftarTolak))->assertRedirect();
        $this->assertSoftDeleted('users', ['id' => $pendaftarTolak->id]);

        // Guru TIDAK boleh mengaktifkan akun pendaftar Guru atau Admin
        $pendingGuru = User::factory()->guru()->create(['is_active' => false, 'rayon_id' => $this->rayon->id]);
        $this->actingAs($this->guru)->patch(route('guru.users.activate', $pendingGuru))->assertForbidden();
        $this->actingAs($this->guru)->delete(route('guru.users.reject', $pendingGuru))->assertForbidden();
    }

    public function test_transaksi_kas_memperbarui_saldo_rayon_saat_tambah_ubah_dan_hapus(): void
    {
        $bendahara = $this->makePengurus(JabatanPengurus::Bendahara1, '12309855');
        $kategori = KategoriKas::create(['nama' => 'Iuran Mingguan']);

        // Validasi minimum Rp1.000 & keterangan min 10 karakter
        $this->actingAs($bendahara)->post(route('pengurus.kas.store'), [
            'kategori_kas_id' => $kategori->id,
            'type' => KasType::Masuk->value,
            'amount' => 500,
            'description' => 'Pendek',
            'date' => now()->toDateString(),
        ])->assertSessionHasErrors(['amount', 'description']);

        // Tambah kas masuk Rp50.000 -> saldo_kas rayon bertambah jadi 50.000
        $this->actingAs($bendahara)->post(route('pengurus.kas.store'), [
            'kategori_kas_id' => $kategori->id,
            'type' => KasType::Masuk->value,
            'amount' => 50000,
            'description' => 'Iuran kas mingguan periode satu',
            'date' => now()->toDateString(),
        ])->assertRedirect(route('pengurus.kas.index'));
        $this->assertEquals(50000, $this->rayon->fresh()->saldo_kas);

        $kas = UangKas::latest('id')->firstOrFail();

        // Bendahara ubah kas menjadi Rp75.000 -> saldo_kas ikut terbarui ke 75.000
        $this->actingAs($bendahara)->put(route('pengurus.kas.update', $kas), [
            'kategori_kas_id' => $kategori->id,
            'type' => KasType::Masuk->value,
            'amount' => 75000,
            'description' => 'Revisi nominal iuran kas mingguan',
            'date' => now()->toDateString(),
        ])->assertRedirect(route('pengurus.kas.index'));
        $this->assertEquals(75000, $this->rayon->fresh()->saldo_kas);

        // Admin catat kas keluar Rp15.000 -> saldo menjadi 60.000, lalu hapus kas pertama -> saldo menjadi -15.000
        $this->actingAs($this->admin)->post(route('admin.kas.store'), [
            'kategori_kas_id' => $kategori->id,
            'type' => KasType::Keluar->value,
            'amount' => 15000,
            'description' => 'Pembelian spidol whiteboard rayon',
            'date' => now()->toDateString(),
        ])->assertRedirect(route('admin.kas.index'));
        $this->assertEquals(60000, $this->rayon->fresh()->saldo_kas);

        $this->actingAs($this->admin)->delete(route('admin.kas.destroy', $kas))->assertRedirect(route('admin.kas.index'));
        $this->assertEquals(-15000, $this->rayon->fresh()->saldo_kas);
    }

    public function test_poin_kedisiplinan_update_dan_delete_mensinkronkan_total_poin_serta_wa_link(): void
    {
        $awal = $this->siswaBiasa->total_poin; // 62
        $katPel = KategoriPelanggaran::create([
            'nama' => 'Atribut Tidak Lengkap',
            'jenis' => JenisPelanggaran::Ringan->value,
            'poin_default' => -5,
        ]);

        // Simpan poin pelanggaran -10 dengan send_wa = 1
        $res = $this->actingAs($this->guru)->post(route('guru.poin.store'), [
            'user_id' => $this->siswaBiasa->id,
            'type' => PoinType::Pelanggaran->value,
            'kategori_pelanggaran_id' => $katPel->id,
            'title' => 'Tidak memakai dasi saat apel',
            'description' => 'Siswa tidak mengenakan dasi lengkap pada apel pagi rayon.',
            'point_value' => 10,
            'send_wa' => true,
        ]);
        $res->assertRedirect(route('guru.poin.index'))->assertSessionHas('wa_link');
        $this->assertEquals($awal - 10, $this->siswaBiasa->fresh()->total_poin);

        $poin = PoinKedisiplinan::latest('id')->firstOrFail();

        // Ubah menjadi pelanggaran -20 -> delta -10, total menjadi $awal - 20
        $this->actingAs($this->guru)->put(route('guru.poin.update', $poin), [
            'user_id' => $this->siswaBiasa->id,
            'type' => PoinType::Pelanggaran->value,
            'kategori_pelanggaran_id' => $katPel->id,
            'title' => 'Tidak memakai atribut lengkap',
            'description' => 'Siswa tidak memakai dasi dan name tag saat apel.',
            'point_value' => 20,
        ])->assertRedirect(route('guru.poin.index'));
        $this->assertEquals($awal - 20, $this->siswaBiasa->fresh()->total_poin);

        // Hapus catatan poin -> total poin kembali ke nilai awal
        $this->actingAs($this->guru)->delete(route('guru.poin.destroy', $poin))->assertRedirect(route('guru.poin.index'));
        $this->assertEquals($awal, $this->siswaBiasa->fresh()->total_poin);
    }

    public function test_command_penalti_piket_mingguan_mengurangi_poin_jadwal_pending_tanpa_duplikasi(): void
    {
        KategoriPelanggaran::create([
            'nama' => 'Tidak piket',
            'jenis' => JenisPelanggaran::Sedang->value,
            'poin_default' => -10,
        ]);

        $area = AreaPiket::create(['rayon_id' => $this->rayon->id, 'nama' => 'Ruang Teori']);
        $weekLalu = now()->subWeek()->startOfWeek()->toDateString();
        $awal = $this->siswaBiasa->total_poin;

        $jadwal = JadwalPiket::create([
            'user_id' => $this->siswaBiasa->id,
            'area_piket_id' => $area->id,
            'day' => Hari::Senin->value,
            'week_start' => $weekLalu,
            'status' => PiketStatus::Pending->value,
        ]);

        $this->artisan('sukasari:piket-penalti-mingguan', ['--week' => $weekLalu])
            ->assertExitCode(0);

        $this->assertEquals(PiketStatus::Rejected, $jadwal->fresh()->status);
        $this->assertEquals($awal - 10, $this->siswaBiasa->fresh()->total_poin);

        // Dijalankan kedua kali untuk minggu sama tidak boleh memotong poin lagi
        $this->artisan('sukasari:piket-penalti-mingguan', ['--week' => $weekLalu])
            ->assertExitCode(0);

        $this->assertEquals($awal - 10, $this->siswaBiasa->fresh()->total_poin);
    }

    public function test_guru_dapat_mengekspor_pdf_jurnal_bimbingan_per_siswa(): void
    {
        JurnalBimbingan::create([
            'user_id' => $this->siswaBiasa->id,
            'guru_id' => $this->guru->id,
            'tanggal' => now()->toDateString(),
            'topik' => 'Konseling Karier & PKL',
            'masalah' => 'Menentukan fokus keahlian untuk persiapan PKL.',
            'solusi' => 'Menyusun target belajar mingguan.',
            'status' => 'selesai',
            'is_private' => false,
        ]);

        $res = $this->actingAs($this->guru)->get(route('guru.jurnal.pdf-siswa', $this->siswaBiasa));
        $res->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $res->headers->get('content-type'));
    }
}

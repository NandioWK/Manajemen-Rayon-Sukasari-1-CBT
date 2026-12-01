<?php

namespace Tests\Feature;

use App\Enums\AbsensiStatus;
use App\Enums\KasType;
use App\Enums\PoinType;
use App\Enums\UserRole;
use App\Models\Absensi;
use App\Models\Jurusan;
use App\Models\KategoriKas;
use App\Models\PoinKedisiplinan;
use App\Models\Prestasi;
use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\UangKas;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase5Test extends TestCase
{
    use RefreshDatabase;

    private Rayon $rayon;
    private User $admin;
    private User $guru;
    private User $siswa;
    private User $pengurus;
    private Jurusan $jurusan;
    private Rombel $rombel;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(RoleSeeder::class);

        $this->admin = User::factory()->admin()->create(['name' => 'Administrator Rayon']);
        $this->guru = User::factory()->guru()->create(['name' => 'Guru Pembimbing Sukasari 1']);

        $this->rayon = Rayon::create([
            'name'      => 'Sukasari 1',
            'guru_id'   => $this->guru->id,
            'slogan'    => 'Satu Tujuan, Raih Masa Depan',
            'saldo_kas' => 500000,
        ]);
        $this->guru->update(['rayon_id' => $this->rayon->id]);

        $this->jurusan = Jurusan::create(['nama' => 'Pengembangan Perangkat Lunak dan Gim', 'kode' => 'PPLG']);
        $this->rombel  = Rombel::create(['nama' => 'PPLG XII-2', 'jurusan_id' => $this->jurusan->id, 'tingkat' => 12]);

        $this->siswa = User::factory()->create([
            'role'       => UserRole::Siswa->value,
            'rayon_id'   => $this->rayon->id,
            'rombel_id'  => $this->rombel->id,
            'name'       => 'Muhammad Fatih',
            'username'   => '12200001',
            'total_poin' => 95,
        ]);

        $this->pengurus = User::factory()->create([
            'role'       => UserRole::Siswa->value,
            'rayon_id'   => $this->rayon->id,
            'rombel_id'  => $this->rombel->id,
            'name'       => 'Bendahara Sukasari 1',
            'username'   => '12200002',
            'total_poin' => 100,
        ]);
        $this->pengurus->assignRole('pengurus');

        // Seed some sample data for absensi, kas, and poin
        Absensi::create([
            'user_id' => $this->siswa->id,
            'date'    => today(),
            'status'  => AbsensiStatus::Hadir,
        ]);

        $katKas = KategoriKas::create(['nama' => 'Iuran Wajib']);
        UangKas::create([
            'rayon_id'        => $this->rayon->id,
            'user_id'         => $this->siswa->id,
            'kategori_kas_id' => $katKas->id,
            'type'            => KasType::Masuk,
            'amount'          => 20000,
            'date'            => today(),
            'description'     => 'Iuran minggu pertama',
            'created_by'      => $this->pengurus->id,
        ]);

        PoinKedisiplinan::create([
            'user_id'     => $this->siswa->id,
            'title'       => 'Juara Lomba Coding',
            'description' => 'Apresiasi karakter rajin dan berprestasi',
            'type'        => PoinType::Prestasi,
            'point_value' => 5,
        ]);
    }

    public function test_admin_dashboard_renders_with_chart_data(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertViewHasAll(['absensiChart', 'jurusanChart', 'kasChart', 'poinChart', 'topSiswa']);
        $response->assertSee('adminAbsensiChart');
        $response->assertSee('adminJurusanChart');
        $response->assertSee('adminKasChart');
        $response->assertSee('adminPoinChart');
        $response->assertSee('Dashboard Rayon Sukasari 1');
    }

    public function test_guru_dashboard_renders_with_chart_data(): void
    {
        $response = $this->actingAs($this->guru)->get(route('guru.dashboard'));

        $response->assertOk();
        $response->assertViewHasAll(['attendanceTrend', 'piketChart', 'poinChart', 'jurnalTerbaru']);
        $response->assertSee('guruAttendanceChart');
        $response->assertSee('guruPiketChart');
        $response->assertSee('guruPoinChart');
        $response->assertSee('Dashboard Guru Pembimbing');
    }

    public function test_siswa_dashboard_renders_with_chart_and_pengurus_banner(): void
    {
        $response = $this->actingAs($this->pengurus)->get(route('siswa.dashboard'));

        $response->assertOk();
        $response->assertViewHasAll(['absensiChart', 'poinHistory', 'saldoKasRayon', 'iuranSaya']);
        $response->assertSee('siswaAbsensiChart');
        $response->assertSee('Akses Pengurus Rayon Sukasari 1');
        $response->assertSee('Transparansi Kas Rayon');
    }

    public function test_pusat_laporan_index_renders_for_admin_guru_and_pengurus(): void
    {
        // Admin
        $resAdmin = $this->actingAs($this->admin)->get(route('admin.laporan.index'));
        $resAdmin->assertOk();
        $resAdmin->assertSee('Unduh PDF Resmi');
        $resAdmin->assertSee('Ekspor Excel (.xlsx)');
        $resAdmin->assertSee('SMK WIKRAMA BOGOR');

        // Guru
        $resGuru = $this->actingAs($this->guru)->get(route('guru.laporan.index'));
        $resGuru->assertOk();
        $resGuru->assertSee('Pusat Laporan Rayon Sukasari 1');

        // Pengurus
        $resPengurus = $this->actingAs($this->pengurus)->get(route('pengurus.laporan.index'));
        $resPengurus->assertOk();
        $resPengurus->assertSee('Pusat Laporan Rayon Sukasari 1');
    }

    public function test_pusat_laporan_pdf_export_downloads_valid_pdf(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.laporan.pdf', [
            'bulan' => now()->month,
            'tahun' => now()->year,
        ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('attachment;', (string) $response->headers->get('content-disposition'));
        $this->assertStringContainsString('laporan-bulanan-sukasari1', (string) $response->headers->get('content-disposition'));
    }

    public function test_pusat_laporan_excel_export_downloads_valid_excel(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.laporan.export', [
            'bulan' => now()->month,
            'tahun' => now()->year,
        ]));

        $response->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', (string) $response->headers->get('content-type'));
        $this->assertStringContainsString('laporan-bulanan-sukasari1', (string) $response->headers->get('content-disposition'));
    }

    public function test_pusat_laporan_filter_by_month_and_year(): void
    {
        $response = $this->actingAs($this->guru)->get(route('guru.laporan.index', [
            'bulan' => 5,
            'tahun' => 2025,
        ]));

        $response->assertOk();
        $response->assertSee('Mei 2025');
    }
}

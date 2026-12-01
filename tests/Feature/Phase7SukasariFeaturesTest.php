<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Aspirasi;
use App\Models\Rayon;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase7SukasariFeaturesTest extends TestCase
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
            'deskripsi' => 'Rayon Sukasari 1 SMK Wikrama Bogor',
            'saldo_kas' => 200000,
        ]);

        $this->admin = User::firstOrCreate(['username' => 'admin_test'], [
            'name'      => 'Admin Test',
            'email'     => 'admin_phase7@test.com',
            'password'  => bcrypt('password'),
            'role'      => UserRole::Admin->value,
            'is_active' => true,
        ]);

        $this->guru = User::firstOrCreate(['username' => 'guru_test'], [
            'name'      => 'Didik Suryabuana Test',
            'email'     => 'guru_phase7@test.com',
            'password'  => bcrypt('password'),
            'role'      => UserRole::Guru->value,
            'rayon_id'  => $this->rayon->id,
            'is_active' => true,
        ]);

        $this->siswa = User::firstOrCreate(['username' => '12309899'], [
            'name'      => 'Siswa Sukasari Test',
            'nis'       => '12309899',
            'email'     => 'siswa_phase7@test.com',
            'password'  => bcrypt('password'),
            'role'      => UserRole::Siswa->value,
            'rayon_id'  => $this->rayon->id,
            'is_active' => true,
        ]);
    }

    public function test_siswa_can_view_and_submit_aspirasi(): void
    {
        $this->actingAs($this->siswa);

        $response = $this->get(route('siswa.aspirasi.index'));
        $response->assertStatus(200);
        $response->assertSee('Suara Sukasari 1');

        $postResponse = $this->post(route('siswa.aspirasi.store'), [
            'kategori'  => 'peer_counseling',
            'judul'     => 'Butuh Pendampingan Manajemen Waktu',
            'isi'       => 'Saya merasa kesulitan membagi waktu antara tugas kejuruan dan ibadah.',
            'is_anonim' => 0,
        ]);

        $postResponse->assertRedirect();
        $this->assertDatabaseHas('aspirasis', [
            'user_id'   => $this->siswa->id,
            'kategori'  => 'peer_counseling',
            'judul'     => 'Butuh Pendampingan Manajemen Waktu',
            'status'    => 'menunggu',
            'is_anonim' => false,
        ]);
    }

    public function test_guru_and_admin_can_manage_and_respond_to_aspirasi(): void
    {
        $aspirasi = Aspirasi::create([
            'rayon_id'  => $this->rayon->id,
            'user_id'   => $this->siswa->id,
            'kategori'  => 'anti_bullying',
            'judul'     => 'Laporan Sikap Ejekan Verbal',
            'isi'       => 'Ada ejekan verbal di area luar sekolah.',
            'is_anonim' => true,
            'status'    => 'menunggu',
        ]);

        $this->actingAs($this->guru);

        $response = $this->get(route('guru.aspirasi.index'));
        $response->assertStatus(200);
        $response->assertSee('Laporan Sikap Ejekan Verbal');

        $updateResponse = $this->patch(route('guru.aspirasi.update', $aspirasi), [
            'status'    => 'selesai',
            'tanggapan' => 'Sudah dilakukan pembinaan karakter dan pemahaman Keyakinan 03.',
        ]);

        $updateResponse->assertRedirect();
        $this->assertDatabaseHas('aspirasis', [
            'id'        => $aspirasi->id,
            'status'    => 'selesai',
            'tanggapan' => 'Sudah dilakukan pembinaan karakter dan pemahaman Keyakinan 03.',
        ]);
    }

    public function test_sidata_sukasari1_seeder_produces_exact_authentic_counts(): void
    {
        $this->seed(\Database\Seeders\SidataSukasari1Seeder::class);

        $rayon = Rayon::where('name', 'Sukasari 1')->firstOrFail();

        // Exactly 43 active students
        $totalSiswa = User::where('role', UserRole::Siswa->value)
            ->where('rayon_id', $rayon->id)
            ->where('is_active', true)
            ->count();
        $this->assertEquals(43, $totalSiswa);

        // Major distribution counts: DKV 13, PPLG 9, KLN 6, TJKT 6, HTL 4, PMN 3, MPLB 2
        $distribution = [
            'DKV'  => 13,
            'PPLG' => 9,
            'KLN'  => 6,
            'TJKT' => 6,
            'HTL'  => 4,
            'PMN'  => 3,
            'MPLB' => 2,
        ];

        foreach ($distribution as $kode => $expectedCount) {
            $actualCount = User::join('rombels', 'users.rombel_id', '=', 'rombels.id')
                ->join('jurusans', 'rombels.jurusan_id', '=', 'jurusans.id')
                ->where('users.role', UserRole::Siswa->value)
                ->where('users.rayon_id', $rayon->id)
                ->where('users.is_active', true)
                ->where('jurusans.kode', $kode)
                ->count();
            $this->assertEquals($expectedCount, $actualCount, "Jurusan {$kode} must have exactly {$expectedCount} students");
        }

        // Exactly 22 Pengurus
        $pengurusCount = \App\Models\StrukturPengurus::where('rayon_id', $rayon->id)->count();
        $this->assertEquals(22, $pengurusCount);

        // Exactly 32 Jadwal Piket
        $piketCount = \App\Models\JadwalPiket::whereHas('user', fn ($q) => $q->where('rayon_id', $rayon->id))->count();
        $this->assertEquals(32, $piketCount);

        // Check Monday-Friday distribution: Senin 5, Selasa 8, Rabu 6, Kamis 6, Jumat 7
        $daysCount = [
            'Senin'  => 5,
            'Selasa' => 8,
            'Rabu'   => 6,
            'Kamis'  => 6,
            'Jumat'  => 7,
        ];

        foreach ($daysCount as $day => $count) {
            $actualDayCount = \App\Models\JadwalPiket::whereHas('user', fn ($q) => $q->where('rayon_id', $rayon->id))
                ->where('day', $day)
                ->count();
            $this->assertEquals($count, $actualDayCount, "Day {$day} must have exactly {$count} piket students");
        }
    }

    public function test_public_pages_display_authentic_sidata_sukasari1_data(): void
    {
        $this->seed(\Database\Seeders\SidataSukasari1Seeder::class);

        // 1. Landing Page
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('43');
        $home->assertSee('Siswa Aktif');
        $home->assertSee('Didik Suryabuana, S.Kh, M.Kom');

        // 2. Piket Page
        $piket = $this->get('/piket');
        $piket->assertStatus(200);
        $piket->assertSee('Jadwal Piket Rayon Sukasari 1');
        $piket->assertSee('Arsyila Arsyanova Shaqi');
        $piket->assertSee('Bara Samudra Al-Asya');
        $piket->assertSee('Cantika Shifa Dwi Murti');
        $piket->assertSee('Nandio Difanusantara Maftuh');

        // 3. Struktur Page
        $struktur = $this->get('/struktur');
        $struktur->assertStatus(200);
        $struktur->assertSee('Khanza Amira Syaqina');
        $struktur->assertSee('Bara Samudra Al-Asya');
        $struktur->assertSee('Nasywa Arnesta Salsabila');
        $struktur->assertSee('Cantika Shifa Dwi Murti');
    }
}


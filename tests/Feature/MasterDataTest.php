<?php

namespace Tests\Feature;

use App\Models\Jurusan;
use App\Models\Rombel;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('role', 'admin')->first();
    }

    public function test_admin_bisa_membuka_halaman_master_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.master.index'));
        $response->assertOk();
        $response->assertSee('Master Data');
        $response->assertSee('Jurusan');
        $response->assertSee('Rombel');
    }

    public function test_admin_bisa_membuka_dan_load_data_semua_entitas_master(): void
    {
        $entities = ['jurusan', 'rombel', 'area-piket', 'kategori-pelanggaran', 'kategori-kas'];

        foreach ($entities as $entity) {
            // 1. Test load halaman HTML
            $response = $this->actingAs($this->admin)->get(route('admin.master.entity', $entity));
            $response->assertOk();
            $response->assertSee('tbl-master');

            // 2. Test DataTables Ajax JSON
            $dataResponse = $this->actingAs($this->admin)->get(route('admin.master.data', $entity));
            $dataResponse->assertOk();
            $dataResponse->assertJsonStructure([
                'draw',
                'recordsTotal',
                'recordsFiltered',
                'data',
            ]);
            $json = $dataResponse->json();
            $this->assertArrayNotHasKey('error', $json, "Entitas master {$entity} menghasilkan error di DataTables: " . ($json['error'] ?? ''));
        }
    }

    public function test_admin_bisa_tambah_ubah_hapus_jurusan(): void
    {
        // 1. Tambah Jurusan
        $resStore = $this->actingAs($this->admin)->post(route('admin.master.store', 'jurusan'), [
            'kode' => 'SIJA',
            'nama' => 'Sistem Informasi Jaringan dan Aplikasi',
            'warna' => '#10b981',
        ]);
        $resStore->assertRedirect(route('admin.master.entity', 'jurusan'));
        $this->assertDatabaseHas('jurusans', ['kode' => 'SIJA']);

        $jurusan = Jurusan::where('kode', 'SIJA')->first();

        // 2. Ubah Jurusan
        $resUpdate = $this->actingAs($this->admin)->put(route('admin.master.update', ['jurusan', $jurusan->id]), [
            'kode' => 'SIJA',
            'nama' => 'Sistem Informasi Jaringan & Aplikasi Terpadu',
            'warna' => '#059669',
        ]);
        $resUpdate->assertRedirect(route('admin.master.entity', 'jurusan'));
        $this->assertDatabaseHas('jurusans', ['nama' => 'Sistem Informasi Jaringan & Aplikasi Terpadu']);

        // 3. Hapus Jurusan
        $resDelete = $this->actingAs($this->admin)->delete(route('admin.master.destroy', ['jurusan', $jurusan->id]));
        $resDelete->assertRedirect(route('admin.master.entity', 'jurusan'));
        $this->assertDatabaseMissing('jurusans', ['id' => $jurusan->id]);
    }

    public function test_admin_bisa_tambah_ubah_hapus_rombel(): void
    {
        $jurusan = Jurusan::first();

        // 1. Tambah Rombel
        $resStore = $this->actingAs($this->admin)->post(route('admin.master.store', 'rombel'), [
            'jurusan_id' => $jurusan->id,
            'nama' => 'TEST XI-9',
            'tingkat' => '11',
        ]);
        $resStore->assertRedirect(route('admin.master.entity', 'rombel'));
        $this->assertDatabaseHas('rombels', ['nama' => 'TEST XI-9']);

        $rombel = Rombel::where('nama', 'TEST XI-9')->first();

        // 2. Ubah Rombel
        $resUpdate = $this->actingAs($this->admin)->put(route('admin.master.update', ['rombel', $rombel->id]), [
            'jurusan_id' => $jurusan->id,
            'nama' => 'TEST XII-9',
            'tingkat' => '12',
        ]);
        $resUpdate->assertRedirect(route('admin.master.entity', 'rombel'));
        $this->assertDatabaseHas('rombels', ['nama' => 'TEST XII-9']);

        // 3. Hapus Rombel
        $resDelete = $this->actingAs($this->admin)->delete(route('admin.master.destroy', ['rombel', $rombel->id]));
        $resDelete->assertRedirect(route('admin.master.entity', 'rombel'));
        $this->assertDatabaseMissing('rombels', ['id' => $rombel->id]);
    }
}

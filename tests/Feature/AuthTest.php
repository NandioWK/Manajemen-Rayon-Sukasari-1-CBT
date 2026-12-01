<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(RoleSeeder::class);
    }

    public function test_halaman_login_tampil(): void
    {
        $this->get('/login')->assertOk()->assertSee('Selamat Datang di Portal Rayon');
    }

    public function test_root_menampilkan_landing_page_publik(): void
    {
        $this->get('/')->assertOk()->assertSee('Sukasari 1');
    }

    public function test_login_berhasil_diarahkan_sesuai_role(): void
    {
        User::factory()->admin()->create(['password' => 'admin12345']);

        $this->post('/login', ['username' => 'admin', 'password' => 'admin12345'])
            ->assertRedirect(route('dashboard'));

        $this->get('/dashboard')->assertRedirect(route('admin.dashboard'));
        $this->get('/admin/dashboard')->assertOk();
    }

    public function test_password_salah_menampilkan_alert_gagal(): void
    {
        User::factory()->create(['username' => 'siswa001']);

        $this->from('/login')
            ->post('/login', ['username' => 'siswa001', 'password' => 'salahsalah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['login' => 'Gagal login, periksa dan coba lagi']);
    }

    public function test_username_tidak_terdaftar(): void
    {
        $this->from('/login')
            ->post('/login', ['username' => 'tidakada', 'password' => 'apasaja123'])
            ->assertSessionHasErrors(['username' => "This username doesn't exists"]);
    }

    public function test_akun_belum_aktif_tidak_bisa_login(): void
    {
        User::factory()->inactive()->create(['username' => 'pending01', 'password' => 'password123']);

        $this->post('/login', ['username' => 'pending01', 'password' => 'password123'])
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_register_membuat_akun_nonaktif_dan_redirect_ke_login(): void
    {
        $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'username' => 'budi1234',
            'role' => 'siswa',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('login'))->assertSessionHas('success');

        $user = User::where('username', 'budi1234')->first();
        $this->assertNotNull($user);
        $this->assertFalse($user->is_active);
        $this->assertTrue($user->hasRole('siswa'));
        $this->assertNotSame('rahasia123', $user->password); // ter-hash
    }

    public function test_validasi_register(): void
    {
        $this->post('/register', [
            'name' => '',
            'email' => 'bukan-email',
            'username' => 'abc',
            'role' => 'admin',                       // admin tidak boleh dipilih lewat register
            'password' => 'passwordterlalupanjang123',
            'password_confirmation' => 'passwordterlalupanjang123',
        ])->assertSessionHasErrors(['name', 'email', 'username', 'role', 'password']);
    }

    public function test_siswa_tidak_bisa_membuka_dashboard_admin(): void
    {
        $siswa = User::factory()->create();

        $this->actingAs($siswa)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($siswa)->get('/siswa/dashboard')->assertOk();
    }

    public function test_tamu_dialihkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_pengurus_adalah_siswa_dengan_role_tambahan(): void
    {
        $user = User::factory()->create();
        $user->assignRole('pengurus');

        $this->assertTrue($user->hasRole(['siswa', 'pengurus']));
        $this->assertTrue($user->isPengurus());
    }

    public function test_ubah_password(): void
    {
        $user = User::factory()->create(['password' => 'lama12345']);

        $this->actingAs($user)->put('/password', [
            'current_password' => 'lama12345',
            'password' => 'baru123456',
            'password_confirmation' => 'baru123456',
        ])->assertRedirect(route('profile.edit'))->assertSessionHas('success');

        $this->assertTrue(\Hash::check('baru123456', $user->fresh()->password));
    }

    public function test_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }
}

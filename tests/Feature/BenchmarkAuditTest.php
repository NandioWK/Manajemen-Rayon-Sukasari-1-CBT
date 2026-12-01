<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BenchmarkAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }
    public function test_audit_dan_benchmark_semua_halaman(): void
    {
        $this->withoutVite();

        $routesToAudit = [
            // 1. Publik
            ['method' => 'GET', 'uri' => '/', 'role' => 'guest', 'name' => 'Landing Page'],
            ['method' => 'GET', 'uri' => '/struktur', 'role' => 'guest', 'name' => 'Struktur Rayon'],
            ['method' => 'GET', 'uri' => '/piket', 'role' => 'guest', 'name' => 'Jadwal Piket Publik'],
            ['method' => 'GET', 'uri' => '/kegiatan', 'role' => 'guest', 'name' => 'Agenda Kegiatan'],
            ['method' => 'GET', 'uri' => '/galeri', 'role' => 'guest', 'name' => 'Galeri Dokumentasi'],
            ['method' => 'GET', 'uri' => '/prestasi', 'role' => 'guest', 'name' => 'Prestasi Siswa'],
            ['method' => 'GET', 'uri' => '/talenta', 'role' => 'guest', 'name' => 'Direktori Talenta'],
            ['method' => 'GET', 'uri' => '/alumni', 'role' => 'guest', 'name' => 'Tracer Alumni'],
            ['method' => 'GET', 'uri' => '/login', 'role' => 'guest', 'name' => 'Login Form'],
            ['method' => 'GET', 'uri' => '/register', 'role' => 'guest', 'name' => 'Register Form'],

            // 2. Admin
            ['method' => 'GET', 'uri' => '/admin/dashboard', 'role' => 'admin', 'name' => 'Admin Dashboard'],
            ['method' => 'GET', 'uri' => '/admin/siswa', 'role' => 'admin', 'name' => 'Admin Data Siswa'],
            ['method' => 'GET', 'uri' => '/admin/prestasi', 'role' => 'admin', 'name' => 'Admin Prestasi Siswa'],
            ['method' => 'GET', 'uri' => '/admin/piket', 'role' => 'admin', 'name' => 'Admin Piket 5R'],
            ['method' => 'GET', 'uri' => '/admin/kas', 'role' => 'admin', 'name' => 'Admin Kas Rayon'],
            ['method' => 'GET', 'uri' => '/admin/poin', 'role' => 'admin', 'name' => 'Admin Poin Disiplin'],
            ['method' => 'GET', 'uri' => '/admin/jurnal', 'role' => 'admin', 'name' => 'Admin Jurnal Guru'],
            ['method' => 'GET', 'uri' => '/admin/laporan', 'role' => 'admin', 'name' => 'Admin Pusat Laporan'],

            // 3. Guru
            ['method' => 'GET', 'uri' => '/guru/dashboard', 'role' => 'guru', 'name' => 'Guru Dashboard'],
            ['method' => 'GET', 'uri' => '/guru/piket', 'role' => 'guru', 'name' => 'Guru Rekap Piket'],
            ['method' => 'GET', 'uri' => '/guru/jurnal', 'role' => 'guru', 'name' => 'Guru Jurnal Konseling'],
            ['method' => 'GET', 'uri' => '/guru/aspirasi', 'role' => 'guru', 'name' => 'Guru Kotak Aspirasi'],
            ['method' => 'GET', 'uri' => '/guru/poin', 'role' => 'guru', 'name' => 'Guru Poin Disiplin'],
            ['method' => 'GET', 'uri' => '/guru/laporan', 'role' => 'guru', 'name' => 'Guru Pusat Laporan'],

            // 4. Siswa
            ['method' => 'GET', 'uri' => '/siswa/dashboard', 'role' => 'siswa', 'name' => 'Siswa Dashboard'],
            ['method' => 'GET', 'uri' => '/siswa/kartu', 'role' => 'siswa', 'name' => 'Siswa Kartu Digital'],
            ['method' => 'GET', 'uri' => '/siswa/piket', 'role' => 'siswa', 'name' => 'Siswa Piket 5R'],
            ['method' => 'GET', 'uri' => '/siswa/kas', 'role' => 'siswa', 'name' => 'Siswa Kas Rayon'],
            ['method' => 'GET', 'uri' => '/siswa/poin', 'role' => 'siswa', 'name' => 'Siswa Poin Karakter'],
            ['method' => 'GET', 'uri' => '/siswa/jurnal', 'role' => 'siswa', 'name' => 'Siswa Konseling'],
            ['method' => 'GET', 'uri' => '/siswa/prestasi', 'role' => 'siswa', 'name' => 'Siswa Prestasi'],
            ['method' => 'GET', 'uri' => '/siswa/sertifikat', 'role' => 'siswa', 'name' => 'Siswa Sertifikat'],
            ['method' => 'GET', 'uri' => '/siswa/talenta', 'role' => 'siswa', 'name' => 'Siswa Portofolio'],
            ['method' => 'GET', 'uri' => '/siswa/aspirasi', 'role' => 'siswa', 'name' => 'Siswa Kotak Aspirasi'],
            ['method' => 'GET', 'uri' => '/siswa/pengumuman', 'role' => 'siswa', 'name' => 'Siswa Pengumuman'],
        ];

        $admin = User::where('role', 'admin')->first();
        $guru = User::where('role', 'guru')->first();
        $siswa = User::where('role', 'siswa')->first();

        $report = [];
        $report[] = str_repeat('=', 85);
        $report[] = sprintf("%-25s | %-20s | %-8s | %-12s | %-7s", "Halaman / Fitur", "URI", "Status", "Waktu (ms)", "Query");
        $report[] = str_repeat('-', 85);

        $totalMs = 0;
        $count = 0;
        $maxMs = 0;
        $slowestRoute = '';

        foreach ($routesToAudit as $item) {
            $client = match ($item['role']) {
                'admin' => $this->actingAs($admin),
                'guru' => $this->actingAs($guru),
                'siswa' => $this->actingAs($siswa),
                default => $this,
            };

            DB::enableQueryLog();
            DB::flushQueryLog();

            $start = microtime(true);
            $response = $client->call($item['method'], $item['uri']);
            $durationMs = round((microtime(true) - $start) * 1000, 2);
            $queryCount = count(DB::getQueryLog());

            $status = $response->status();
            $this->assertEquals(200, $status, "Halaman {$item['name']} ({$item['uri']}) gagal dimuat dengan status {$status}");

            $report[] = sprintf("%-25s | %-20s | HTTP %-3d | %8.2f ms | %3d SQL", 
                $item['name'], 
                $item['uri'], 
                $status, 
                $durationMs, 
                $queryCount
            );

            $totalMs += $durationMs;
            $count++;
            if ($durationMs > $maxMs) {
                $maxMs = $durationMs;
                $slowestRoute = "{$item['name']} ({$item['uri']})";
            }
        }

        $report[] = str_repeat('=', 85);
        $avgMs = round($totalMs / $count, 2);
        $report[] = sprintf("Ringkasan: %d Halaman Diuji | Rata-rata: %6.2f ms | Terlama: %s (%6.2f ms)", $count, $avgMs, $slowestRoute, $maxMs);
        $report[] = str_repeat('=', 85);

        file_put_contents(base_path('benchmark_report.txt'), implode("\n", $report));

        // Assert all pages load under 1000ms in testing environment
        $this->assertLessThan(1000, $avgMs, "Rata-rata respon aplikasi harus cepat");
    }
}

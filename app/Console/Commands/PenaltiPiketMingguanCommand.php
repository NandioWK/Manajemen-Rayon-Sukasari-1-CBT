<?php

namespace App\Console\Commands;

use App\Enums\PiketStatus;
use App\Enums\UserRole;
use App\Models\JadwalPiket;
use App\Models\User;
use App\Services\PiketService;
use Carbon\Carbon;
use Illuminate\Console\Command;

// Command artisan terjadwal (tiap Sabtu 08.00 WIB di routes/console.php)
// Alur: cari semua jadwal piket minggu ini/kemarin yang masih Pending (belum piket) lalu jalankan PiketService::tolak() untuk potong poin otomatis
class PenaltiPiketMingguanCommand extends Command
{
    protected $signature = 'sukasari:piket-penalti-mingguan {--week= : Tanggal Senin awal minggu (Y-m-d)}';

    protected $description = 'Evaluasi jadwal piket 1 minggu yang belum dilaksanakan dan kurangi poin siswa secara otomatis.';

    public function handle(PiketService $piketService): int
    {
        $weekOption = $this->option('week');
        if ($weekOption) {
            $weekStart = Carbon::parse((string) $weekOption)->startOfWeek();
        } else {
            // Jika dijalankan akhir pekan (Sabtu/Minggu), evaluasi minggu berjalan; selain itu minggu sebelumnya.
            $weekStart = now()->isWeekend()
                ? today()->startOfWeek()
                : today()->subWeek()->startOfWeek();
        }

        $fallbackActor = User::where('role', UserRole::Guru->value)->where('is_active', true)->first()
            ?? User::where('role', UserRole::Admin->value)->where('is_active', true)->first();

        if (! $fallbackActor) {
            $this->warn('Tidak ada user guru/admin aktif untuk memproses evaluasi piket.');

            return self::SUCCESS;
        }

        $belumList = JadwalPiket::with(['user.rayon.guru'])
            ->whereDate('week_start', $weekStart->toDateString())
            ->where('status', PiketStatus::Pending->value)
            ->get();

        $penalized = 0;
        foreach ($belumList as $jadwal) {
            if (! $jadwal->user) {
                continue;
            }

            // Hanya beri penalti untuk hari piket yang sudah terlewat
            if ($jadwal->tanggal->gte(today()) && ! $weekOption) {
                continue;
            }

            $actor = $jadwal->user->rayon?->guru ?? $fallbackActor;
            $piketService->tolak(
                $jadwal,
                $actor,
                'Tidak melaksanakan piket selama 1 minggu (minggu '.$weekStart->format('d M Y').', evaluasi otomatis sistem).'
            );
            $penalized++;
        }

        $this->info("Evaluasi piket minggu {$weekStart->toDateString()}: {$penalized} siswa dikenakan penalti otomatis.");

        return self::SUCCESS;
    }
}

<?php

namespace App\Providers;

use App\Models\JadwalPiket;
use App\Models\Notifikasi;
use App\Models\Pengumuman;
use App\Policies\JadwalPiketPolicy;
use App\Policies\PengumumanPolicy;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');

        // Nama model Indonesia tidak selalu ter-discover otomatis: daftarkan eksplisit
        Gate::policy(Pengumuman::class, PengumumanPolicy::class);
        Gate::policy(JadwalPiket::class, JadwalPiketPolicy::class);

        Pengumuman::saved(fn () => Cache::forget('sukasari_darurat_banner_id'));
        Pengumuman::deleted(fn () => Cache::forget('sukasari_darurat_banner_id'));

        // Pengumuman darurat + notifikasi awal (hemat extra HTTP fetch saat pindah halaman)
        View::composer('components.layouts.app', function ($view) {
            $banner = null;
            $notifInitial = ['count' => 0, 'items' => []];

            if (auth()->check()) {
                if (app()->runningUnitTests()) {
                    $banner = Pengumuman::aktif()
                        ->where('priority', 'darurat')
                        ->latest('published_at')
                        ->first();
                } else {
                    // Hanya cache ID skalar/0 agar aman dari Laravel serializable_classes=false
                    $bannerId = Cache::remember('sukasari_darurat_banner_id', 30, fn () => (int) (Pengumuman::aktif()
                        ->where('priority', 'darurat')
                        ->latest('published_at')
                        ->value('id') ?? 0));

                    $banner = $bannerId > 0 ? Pengumuman::find($bannerId) : null;
                }

                $unreadQuery = auth()->user()->notifikasis()->unread();
                $notifInitial = [
                    'count' => (clone $unreadQuery)->count(),
                    'items' => $unreadQuery->latest()->limit(8)->get()->map(fn (Notifikasi $n) => [
                        'id'    => $n->id,
                        'judul' => $n->judul,
                        'pesan' => $n->pesan,
                        'link'  => $n->link,
                        'waktu' => $n->created_at->diffForHumans(),
                    ])->values()->all(),
                ];
            }

            $view->with('daruratBanner', $banner)
                ->with('notifBellInitial', $notifInitial);
        });
    }
}

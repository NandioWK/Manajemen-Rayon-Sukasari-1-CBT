<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\Jurusan;
use App\Models\Rayon;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

// Service penyedia data bersama untuk halaman Portal Publik (profil rayon, grafik jurusan, link WA BKK, keyakinan kelas)
class PublicPortalService
{
    // Ambil data profil Rayon Sukasari 1 beserta guru pembimbingnya (di-cache dalam 1 request pakai once)
    public function rayon(): ?Rayon
    {
        return once(fn () => Rayon::where('name', 'Sukasari 1')
            ->with('guru')
            ->first()
            ?? Rayon::with('guru')->first());
    }

    // Hitung sebaran jumlah siswa aktif per jurusan untuk progress bar & grafik doughnut Chart.js
    public function jurusanDistribution(?Rayon $rayon): array
    {
        $rayonId = $rayon?->id;

        $computeRaw = function () use ($rayonId) {
            $totalSiswa = User::where('role', UserRole::Siswa->value)
                ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId))
                ->where('is_active', true)
                ->count();

            // Join users ke rombels supaya bisa mengelompokkan jumlah siswa berdasarkan jurusan_id
            $countsByJurusan = User::query()
                ->join('rombels', 'users.rombel_id', '=', 'rombels.id')
                ->where('users.role', UserRole::Siswa->value)
                ->where('users.is_active', true)
                ->when($rayonId, fn ($q) => $q->where('users.rayon_id', $rayonId))
                ->whereNull('users.deleted_at')
                ->selectRaw('rombels.jurusan_id as jurusan_id, COUNT(*) as total')
                ->groupBy('rombels.jurusan_id')
                ->pluck('total', 'jurusan_id');

            $jurusans = Jurusan::orderBy('kode')->get();
            $pembagi = max($totalSiswa, 1);

            $items = $jurusans->map(function (Jurusan $j) use ($countsByJurusan, $totalSiswa, $pembagi) {
                $count = (int) ($countsByJurusan[$j->id] ?? 0);
                $pct = $totalSiswa > 0 ? round(($count / $pembagi) * 100, 1) : 0;

                return [
                    'id'          => $j->id,
                    'kode'        => $j->kode,
                    'nama'        => $j->nama,
                    'warna'       => $j->warna ?: '#0D9488',
                    'siswa_count' => $count,
                    'persentase'  => $pct,
                ];
            })->sortByDesc('siswa_count')->values()->all();

            return [
                'total_siswa' => $totalSiswa,
                'items'       => $items,
                'chart'       => [
                    'labels' => array_column($items, 'kode'),
                    'counts' => array_column($items, 'siswa_count'),
                    'colors' => array_column($items, 'warna'),
                ],
            ];
        };

        // Simpan hasil hitungan ke cache selama 30 detik biar halaman depan ringan
        $raw = app()->runningUnitTests()
            ? $computeRaw()
            : Cache::remember('portal_jurusan_dist_' . ($rayonId ?? 'all'), 30, $computeRaw);

        return [
            'total_siswa' => $raw['total_siswa'],
            'items'       => collect($raw['items']),
            'chart'       => $raw['chart'],
        ];
    }

    // Buat link WhatsApp ke BKK SMK Wikrama Bogor untuk tombol kemitraan / rekrutmen
    public function bkkWhatsappUrl(?string $pesan = null): string
    {
        $number = preg_replace('/[^0-9]/', '', (string) config('sukasari.bkk_whatsapp', '6281998964210'));
        $text = $pesan ?? 'Halo BKK SMK Wikrama Bogor, saya tertarik menjalin kemitraan PKL / rekrutmen lulusan Rayon Sukasari 1.';

        return 'https://wa.me/'.$number.'?text='.rawurlencode($text);
    }

    // Daftar 4 keyakinan rayon yang ditampilkan di halaman landing publik
    public function keyakinan(): array
    {
        return [
            [
                'no'    => '01',
                'judul' => 'Tidak Merokok',
                'isi'   => 'KAMI YAKIN bahwa berhenti merokok bisa mengurangi pencemaran udara, terhindar dari penyakit serta bermanfaat bagi diri sendiri dan orang lain.',
                'badge' => 'Udara Bersih & Sehat',
                'icon'  => 'shield-check',
                'tone'  => 'teal',
            ],
            [
                'no'    => '02',
                'judul' => 'Kesehatan',
                'isi'   => 'KAMI YAKIN bahwa menjaga kesehatan dapat menjalani aktivitas sehari-hari dengan mudah, dan tidak cepat terserang penyakit. Dengan cara olahraga teratur dan pola makan gizi seimbang.',
                'badge' => 'Pola Hidup Bugar',
                'icon'  => 'heart-pulse',
                'tone'  => 'emerald',
            ],
            [
                'no'    => '03',
                'judul' => 'Tidak Membully',
                'isi'   => 'KAMI YAKIN bahwa berhenti membully akan mengurangi korban perundungan, dan terhindar dari kekerasan.',
                'badge' => 'Harmoni & Empati',
                'icon'  => 'smile',
                'tone'  => 'blue',
            ],
            [
                'no'    => '04',
                'judul' => 'Kehadiran',
                'isi'   => 'KAMI YAKIN bahwa memenuhi kehadiran dapat mempermudah kita untuk daftar kenaikan kelas.',
                'badge' => 'Disiplin Wikrama',
                'icon'  => 'clock',
                'tone'  => 'amber',
            ],
        ];
    }
}

<?php

namespace App\Services;

use App\Enums\AbsensiMethod;
use App\Enums\AbsensiStatus;
use App\Models\Absensi;
use App\Models\PoinKedisiplinan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

// Service untuk logika bisnis absensi harian, aturan otomatis alpa 3x, dan rekap bulanan
class AbsensiService
{
    public const KATEGORI_ALPA = 'Alpa 3x dalam sebulan';

    public function __construct(
        private readonly ImageService $images,
        private readonly PoinService $poin,
    ) {}

    // Simpan absensi massal untuk satu tanggal sekaligus (dipakai di halaman input absensi harian)
    // Alur: filter siswa valid di rayon -> simpan/update per siswa dalam DB::transaction -> cek otomatis penalti alpa >= 3x
    public function saveBulk(int $rayonId, string $date, array $statuses, array $notes, array $proofs, User $recorder): array
    {
        // Ambil ID siswa aktif di rayon ini supaya tidak bisa input user dari luar rayon
        $validIds = User::siswa()->active()->where('rayon_id', $rayonId)
            ->whereIn('id', array_keys($statuses))->pluck('id')->all();

        $saved = 0;
        $alpaUsers = [];

        DB::transaction(function () use ($validIds, $statuses, $notes, $proofs, $date, $recorder, &$saved, &$alpaUsers) {
            foreach ($validIds as $uid) {
                $status = AbsensiStatus::tryFrom($statuses[$uid] ?? '');
                if (! $status) {
                    continue;
                }

                // Cek apakah sudah ada data absen siswa di tanggal tersebut (update kalau ada, buat baru kalau belum)
                $absen = Absensi::where('user_id', $uid)->whereDate('date', $date)->first()
                    ?? new Absensi(['user_id' => $uid, 'date' => $date]);
                $absen->fill([
                    'status' => $status,
                    'note' => isset($notes[$uid]) ? Str::limit($notes[$uid], 255, '') : null,
                    'recorded_by' => $recorder->id,
                ]);

                if (! $absen->exists) {
                    $absen->method = AbsensiMethod::Manual;
                }

                // Kalau status sakit/izin dan ada file surat, hapus file lama lalu kompres & simpan file baru
                if (isset($proofs[$uid]) && in_array($status, [AbsensiStatus::Sakit, AbsensiStatus::Izin], true)) {
                    $this->images->delete($absen->proof_file);
                    $absen->proof_file = $this->images->storeCompressed($proofs[$uid], 'surat');
                }

                $absen->save();
                $saved++;

                // Kumpulkan siswa yang statusnya alpa untuk dicek penalti otomatis setelah transaksi selesai
                if ($status === AbsensiStatus::Alpa) {
                    $alpaUsers[] = $uid;
                }
            }
        });

        // Jalankan pengecekan alpa berulang untuk setiap siswa yang baru ditandai alpa
        $otomatis = 0;
        foreach ($alpaUsers as $uid) {
            if ($this->cekAlpaBerulang(User::find($uid), Carbon::parse($date), $recorder)) {
                $otomatis++;
            }
        }

        return ['tersimpan' => $saved, 'alpa_otomatis' => $otomatis];
    }

    // Aturan otomatis: kalau siswa sudah alpa >= 3 kali dalam 1 bulan, sistem otomatis potong poin (maksimal 1x per bulan)
    public function cekAlpaBerulang(User $siswa, Carbon $tanggal, ?User $by = null): bool
    {
        $jumlah = Absensi::where('user_id', $siswa->id)
            ->where('status', AbsensiStatus::Alpa->value)
            ->whereYear('date', $tanggal->year)
            ->whereMonth('date', $tanggal->month)
            ->count();

        if ($jumlah < 3) {
            return false;
        }

        $kategori = $this->poin->kategori(self::KATEGORI_ALPA);

        // Pastikan penalti bulan ini belum pernah tercatat supaya tidak double potong poin
        $sudah = PoinKedisiplinan::where('user_id', $siswa->id)
            ->where('title', self::KATEGORI_ALPA)
            ->whereYear('created_at', $tanggal->year)
            ->whereMonth('created_at', $tanggal->month)
            ->exists();

        if ($sudah) {
            return false;
        }

        // Catat pelanggaran via PoinService (otomatis kurangi total_poin dan kirim notifikasi)
        $this->poin->record(
            $siswa,
            self::KATEGORI_ALPA,
            "Otomatis oleh sistem: alpa {$jumlah}x pada bulan {$tanggal->translatedFormat('F Y')}.",
            $kategori?->poin_default ?? -15,
            $kategori,
            $by,
        );

        return true;
    }

    // Hitung rekap kehadiran per siswa dalam 1 bulan beserta persentase kehadirannya
    public function rekapBulanan(int $rayonId, Carbon $bulan, ?int $rombelId = null)
    {
        $siswas = User::with('rombel')
            ->siswa()->active()->where('rayon_id', $rayonId)
            ->when($rombelId, fn ($q) => $q->where('rombel_id', $rombelId))
            ->orderBy('name')->get();

        // Ambil semua absensi bulan ini lalu kelompokkan per user_id biar tidak query berulang (cegah N+1)
        $absensi = Absensi::whereIn('user_id', $siswas->pluck('id'))
            ->whereYear('date', $bulan->year)->whereMonth('date', $bulan->month)
            ->get()->groupBy('user_id');

        // Hitung jumlah hari kerja (Senin-Jumat) sampai hari ini sebagai pembagi persentase
        $hariEfektif = collect(range(1, $bulan->daysInMonth))
            ->filter(fn ($d) => $bulan->copy()->day($d)->isWeekday() && $bulan->copy()->day($d)->lte(today()))
            ->count();

        return $siswas->map(function (User $s) use ($absensi, $hariEfektif) {
            $rows = $absensi->get($s->id, collect());
            $hitung = fn (string $st) => $rows->filter(fn ($r) => $r->status->value === $st)->count();
            $hadir = $hitung('hadir') + $hitung('terlambat');

            return [
                'user' => $s,
                'hadir' => $hitung('hadir'),
                'terlambat' => $hitung('terlambat'),
                'sakit' => $hitung('sakit'),
                'izin' => $hitung('izin'),
                'alpa' => $hitung('alpa'),
                'persen' => $hariEfektif > 0 ? round($hadir / $hariEfektif * 100, 1) : 0,
            ];
        });
    }
}

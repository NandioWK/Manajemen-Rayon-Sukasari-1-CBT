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

class AbsensiService
{
    public const KATEGORI_ALPA = 'Alpa 3x dalam sebulan';

    public function __construct(
        private readonly ImageService $images,
        private readonly PoinService $poin,
    ) {}

    /**
     * Simpan absensi massal untuk satu tanggal.
     *
     * @param  array<int,string>  $statuses  [user_id => status]
     * @param  array<int,string|null>  $notes  [user_id => catatan]
     * @param  array<int,UploadedFile>  $proofs  [user_id => file surat sakit/izin]
     * @return array{tersimpan:int, alpa_otomatis:int}
     */
    public function saveBulk(int $rayonId, string $date, array $statuses, array $notes, array $proofs, User $recorder): array
    {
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

                if (isset($proofs[$uid]) && in_array($status, [AbsensiStatus::Sakit, AbsensiStatus::Izin], true)) {
                    $this->images->delete($absen->proof_file);
                    $absen->proof_file = $this->images->storeCompressed($proofs[$uid], 'surat');
                }

                $absen->save();
                $saved++;

                if ($status === AbsensiStatus::Alpa) {
                    $alpaUsers[] = $uid;
                }
            }
        });

        $otomatis = 0;
        foreach ($alpaUsers as $uid) {
            if ($this->cekAlpaBerulang(User::find($uid), Carbon::parse($date), $recorder)) {
                $otomatis++;
            }
        }

        return ['tersimpan' => $saved, 'alpa_otomatis' => $otomatis];
    }

    /**
     * Aturan otomatis: alpa >= 3x dalam satu bulan -> rekod poin pelanggaran + notifikasi (sekali per bulan).
     */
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

        $sudah = PoinKedisiplinan::where('user_id', $siswa->id)
            ->where('title', self::KATEGORI_ALPA)
            ->whereYear('created_at', $tanggal->year)
            ->whereMonth('created_at', $tanggal->month)
            ->exists();

        if ($sudah) {
            return false;
        }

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

    /**
     * Rekap per siswa untuk satu bulan.
     *
     * @return \Illuminate\Support\Collection<int,array>
     */
    public function rekapBulanan(int $rayonId, Carbon $bulan, ?int $rombelId = null)
    {
        $siswas = User::with('rombel')
            ->siswa()->active()->where('rayon_id', $rayonId)
            ->when($rombelId, fn ($q) => $q->where('rombel_id', $rombelId))
            ->orderBy('name')->get();

        $absensi = Absensi::whereIn('user_id', $siswas->pluck('id'))
            ->whereYear('date', $bulan->year)->whereMonth('date', $bulan->month)
            ->get()->groupBy('user_id');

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

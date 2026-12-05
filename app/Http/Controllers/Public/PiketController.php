<?php

namespace App\Http\Controllers\Public;

use App\Enums\Hari;
use App\Enums\PiketStatus;
use App\Http\Controllers\Controller;
use App\Models\AreaPiket;
use App\Models\JadwalPiket;
use App\Services\PublicPortalService;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller Portal Publik Jadwal Piket: menampilkan jadwal piket 5R per minggu/area/hari dan daftar yang belum piket hari ini
class PiketController extends Controller
{
    public function __construct(private readonly PublicPortalService $portal)
    {
    }

    public function index(Request $request): View
    {
        $rayon = $this->portal->rayon();
        $rayonId = $rayon?->id;

        $weeks = JadwalPiket::query()
            ->when($rayonId, fn ($q) => $q->whereHas('user', fn ($u) => $u->where('rayon_id', $rayonId)))
            ->select('week_start')
            ->distinct()
            ->orderByDesc('week_start')
            ->limit(6)
            ->pluck('week_start')
            ->map(fn ($d) => \Carbon\Carbon::parse($d)->toDateString())
            ->values();

        $selectedWeek = $request->input('week');
        if (! $selectedWeek || ! $weeks->contains($selectedWeek)) {
            $selectedWeek = $weeks->first();
        }

        $selectedAreaId = $request->integer('area_id') ?: null;
        $selectedDay = $request->input('day');

        $areas = AreaPiket::withoutGlobalScopes()
            ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId))
            ->orderBy('nama')
            ->get();

        $jadwals = collect();
        if ($selectedWeek) {
            $jadwals = JadwalPiket::query()
                ->whereDate('week_start', $selectedWeek)
                ->when($rayonId, fn ($q) => $q->whereHas('user', fn ($u) => $u->where('rayon_id', $rayonId)))
                ->when($selectedAreaId, fn ($q) => $q->where('area_piket_id', $selectedAreaId))
                ->with(['user.rombel.jurusan', 'area'])
                ->get()
                ->sortBy(fn ($item) => $item->user?->name ?? '');
        }

        $allDays = Hari::cases();
        $days = collect($allDays)
            ->map(fn (Hari $h) => $h->value)
            ->when($selectedDay, fn ($c) => $c->filter(fn ($d) => $d === $selectedDay))
            ->values();

        $jadwalByDay = [];
        foreach ($days as $dayName) {
            $jadwalByDay[$dayName] = $jadwals
                ->filter(fn ($item) => ($item->day->value ?? $item->day) === $dayName)
                ->values();
        }

        $iso = now()->dayOfWeekIso;
        $hariValues = array_map(fn (Hari $h) => $h->value, $allDays);
        $hariIniName = ($iso >= 1 && $iso <= 5) ? $hariValues[$iso - 1] : null;
        $tidakPiketHariIni = collect();
        if ($hariIniName && $selectedWeek === now()->startOfWeek()->toDateString()) {
            $tidakPiketHariIni = $jadwals
                ->filter(fn ($j) => ($j->day->value ?? $j->day) === $hariIniName && $j->status !== PiketStatus::Approved)
                ->values();
        }

        $stats = [
            'total'     => $jadwals->count(),
            'approved'  => $jadwals->filter(fn ($j) => $j->status === PiketStatus::Approved)->count(),
            'belum'     => $jadwals->filter(fn ($j) => $j->status !== PiketStatus::Approved)->count(),
            'ditolak'   => $jadwals->filter(fn ($j) => $j->status === PiketStatus::Rejected)->count(),
            'areaCount' => $areas->count(),
        ];

        return view('public.piket', [
            'rayon'               => $rayon,
            'weeks'               => $weeks,
            'selectedWeek'        => $selectedWeek,
            'selectedAreaId'      => $selectedAreaId,
            'selectedDay'         => $selectedDay,
            'allDays'             => $allDays,
            'areas'               => $areas,
            'jadwalByDay'         => $jadwalByDay,
            'stats'               => $stats,
            'hariIniName'         => $hariIniName,
            'tidakPiketHariIni'   => $tidakPiketHariIni,
            'jurusanDistribution' => $this->portal->jurusanDistribution($rayon),
            'bkkUrl'              => $this->portal->bkkWhatsappUrl(),
        ]);
    }
}

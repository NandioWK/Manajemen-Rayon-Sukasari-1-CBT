<?php

namespace App\Http\Controllers\Public;

use App\Enums\StatusVerifikasi;
use App\Http\Controllers\Controller;
use App\Models\Prestasi;
use App\Models\Sertifikat;
use App\Models\User;
use App\Services\PublicPortalService;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller Portal Publik Prestasi: hanya menampilkan prestasi & sertifikat yang sudah terverifikasi beserta Hall of Fame dan grafik
class PrestasiController extends Controller
{
    public function __construct(private readonly PublicPortalService $portal)
    {
    }

    public function index(Request $request): View
    {
        $rayon = $this->portal->rayon();
        $rayonId = $rayon?->id;

        $filters = [
            'tingkat'  => $request->input('tingkat'),
            'kategori' => $request->input('kategori'),
            'tahun'    => $request->input('tahun'),
            'q'        => trim((string) $request->input('q')),
        ];

        $baseVerified = Prestasi::query()
            ->where('status_verifikasi', StatusVerifikasi::Verified->value)
            ->when($rayonId, fn ($q) => $q->whereHas('user', fn ($u) => $u->where('rayon_id', $rayonId)));

        $prestasis = (clone $baseVerified)
            ->with(['user.rombel.jurusan', 'user.talenta'])
            ->filter($filters)
            ->when($filters['q'] !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('judul', 'like', "%{$filters['q']}%")
                ->orWhere('penyelenggara', 'like', "%{$filters['q']}%")
                ->orWhere('peringkat', 'like', "%{$filters['q']}%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$filters['q']}%"))
            ))
            ->orderByDesc('tanggal')
            ->paginate(12)
            ->withQueryString();

        // Hitung data chart & tahun dari seluruh prestasi terverifikasi (agnostik SQLite & MySQL)
        $allVerified = (clone $baseVerified)->get(['id', 'tingkat', 'kategori', 'tanggal']);

        $tahuns = $allVerified
            ->map(fn ($p) => $p->tanggal?->format('Y'))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        $byYear = $allVerified
            ->filter(fn ($p) => $p->tanggal !== null)
            ->groupBy(fn ($p) => $p->tanggal->format('Y'))
            ->sortKeys();

        $chartTahun = [
            'labels'       => $byYear->keys()->values()->all(),
            'akademik'     => $byYear->map(fn ($g) => $g->where('kategori', 'akademik')->count())->values()->all(),
            'non_akademik' => $byYear->map(fn ($g) => $g->where('kategori', 'non_akademik')->count())->values()->all(),
        ];

        $tingkatList = [
            'sekolah'       => 'Sekolah',
            'kota'          => 'Kota / Kab',
            'provinsi'      => 'Provinsi',
            'nasional'      => 'Nasional',
            'internasional' => 'Internasional',
        ];

        $chartTingkat = [
            'labels' => array_values($tingkatList),
            'counts' => collect(array_keys($tingkatList))
                ->map(fn ($key) => $allVerified->where('tingkat', $key)->count())
                ->all(),
        ];

        // Sertifikasi keahlian resmi terverifikasi (BNSP/LSP-P1/Industri)
        $sertifikatsQuery = Sertifikat::verified()
            ->whereHas('user', fn ($u) => $u
                ->where('is_active', true)
                ->when($rayonId, fn ($r) => $r->where('rayon_id', $rayonId))
            );
        $totalSertifikat = (clone $sertifikatsQuery)->count();
        $sertifikats = (clone $sertifikatsQuery)
            ->with(['user.rombel.jurusan', 'user.talenta'])
            ->latest('tanggal_terbit')
            ->limit(6)
            ->get();

        // Hall of Fame Top 6 Siswa (berdasarkan jumlah prestasi + sertifikasi terverifikasi)
        $hallOfFame = User::siswa()
            ->active()
            ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId))
            ->with(['rombel.jurusan', 'talenta'])
            ->withCount([
                'prestasis as prestasi_verified_count' => fn ($q) => $q->where('status_verifikasi', StatusVerifikasi::Verified->value),
                'sertifikats as sertifikat_verified_count' => fn ($q) => $q->where('status', 'verified'),
            ])
            ->get()
            ->filter(fn ($u) => ($u->prestasi_verified_count + $u->sertifikat_verified_count) > 0)
            ->sortByDesc(fn ($u) => ($u->prestasi_verified_count * 2) + $u->sertifikat_verified_count)
            ->take(6)
            ->values();

        $stats = [
            'total'        => $allVerified->count(),
            'akademik'     => $allVerified->where('kategori', 'akademik')->count(),
            'non_akademik' => $allVerified->where('kategori', 'non_akademik')->count(),
            'nasional_up'  => $allVerified->whereIn('tingkat', ['nasional', 'internasional'])->count(),
            'sertifikat'   => $totalSertifikat,
        ];

        return view('public.prestasi', [
            'rayon'               => $rayon,
            'prestasis'           => $prestasis,
            'hallOfFame'          => $hallOfFame,
            'sertifikats'         => $sertifikats,
            'tingkats'            => $tingkatList,
            'kategoris'           => ['akademik' => 'Akademik', 'non_akademik' => 'Non-Akademik'],
            'tahuns'              => $tahuns,
            'filters'             => $filters,
            'stats'               => $stats,
            'chartTahun'          => $chartTahun,
            'chartTingkat'        => $chartTingkat,
            'jurusanDistribution' => $this->portal->jurusanDistribution($rayon),
            'bkkUrl'              => $this->portal->bkkWhatsappUrl(),
        ]);
    }
}

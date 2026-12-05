<?php

namespace App\Http\Controllers\Public;

use App\Enums\KegiatanKategori;
use App\Enums\KegiatanStatus;
use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Services\PublicPortalService;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller Portal Publik Kegiatan: daftar agenda kegiatan rayon dan halaman detail kegiatan berdasarkan slug
class KegiatanController extends Controller
{
    public function __construct(private readonly PublicPortalService $portal)
    {
    }

    // Tampilkan daftar kegiatan rayon dengan filter kategori, status, dan pencarian
    public function index(Request $request): View
    {
        $rayon = $this->portal->rayon();
        $rayonId = $rayon?->id;

        $filters = [
            'kategori' => $request->input('kategori'),
            'status'   => $request->input('status'),
            'search'   => trim((string) $request->input('q')),
        ];

        $kegiatans = Kegiatan::withoutGlobalScopes()
            ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId))
            ->filter($filters)
            ->withCount(['peserta', 'galeris'])
            ->orderByDesc('tanggal_mulai')
            ->paginate(9)
            ->withQueryString();

        $baseCount = Kegiatan::withoutGlobalScopes()
            ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId));

        $stats = [
            'total'       => (clone $baseCount)->count(),
            'berjalan'    => (clone $baseCount)->where('status', KegiatanStatus::Berjalan->value)->count(),
            'direncanakan'=> (clone $baseCount)->where('status', KegiatanStatus::Direncanakan->value)->count(),
            'selesai'     => (clone $baseCount)->where('status', KegiatanStatus::Selesai->value)->count(),
        ];

        return view('public.kegiatan.index', [
            'rayon'               => $rayon,
            'kegiatans'           => $kegiatans,
            'kategoris'           => KegiatanKategori::cases(),
            'statuses'            => KegiatanStatus::cases(),
            'filters'             => $filters,
            'stats'               => $stats,
            'jurusanDistribution' => $this->portal->jurusanDistribution($rayon),
            'bkkUrl'              => $this->portal->bkkWhatsappUrl(),
        ]);
    }

    // Tampilkan halaman detail satu kegiatan berdasarkan slug, daftar peserta hadir, galeri, dan 3 kegiatan lainnya
    public function show(string $slug): View
    {
        $rayon = $this->portal->rayon();
        $rayonId = $rayon?->id;

        $kegiatan = Kegiatan::withoutGlobalScopes()
            ->where('slug', $slug)
            ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId))
            ->with(['peserta.rombel', 'galeris' => fn ($q) => $q->latest()])
            ->firstOrFail();

        $hadirCount = $kegiatan->peserta->filter(fn ($p) => (bool) $p->pivot?->hadir)->count();

        $lainnya = Kegiatan::withoutGlobalScopes()
            ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId))
            ->where('id', '!=', $kegiatan->id)
            ->orderByDesc('tanggal_mulai')
            ->limit(3)
            ->get();

        return view('public.kegiatan.show', [
            'rayon'               => $rayon,
            'kegiatan'            => $kegiatan,
            'hadirCount'          => $hadirCount,
            'lainnya'             => $lainnya,
            'jurusanDistribution' => $this->portal->jurusanDistribution($rayon),
            'bkkUrl'              => $this->portal->bkkWhatsappUrl(),
        ]);
    }
}


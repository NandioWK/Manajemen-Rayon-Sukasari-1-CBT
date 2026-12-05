<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Models\Kegiatan;
use App\Services\PublicPortalService;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller Portal Publik Galeri: tampilkan dokumentasi foto/video rayon dengan filter kegiatan dan pencarian
class GaleriController extends Controller
{
    public function __construct(private readonly PublicPortalService $portal)
    {
    }

    public function index(Request $request): View
    {
        $rayon = $this->portal->rayon();
        $rayonId = $rayon?->id;

        $kegiatanId = $request->integer('kegiatan_id') ?: null;
        $tipe = $request->input('tipe');
        $q = trim((string) $request->input('q'));

        $galeris = Galeri::query()
            ->with(['kegiatan', 'uploader'])
            ->when($rayonId, fn ($query) => $query->where(fn ($w) => $w->where('rayon_id', $rayonId)->orWhereNull('rayon_id')))
            ->when($kegiatanId, fn ($query) => $query->where('kegiatan_id', $kegiatanId))
            ->when($tipe && in_array($tipe, ['foto', 'video'], true), fn ($query) => $query->where('tipe', $tipe))
            ->when($q !== '', fn ($query) => $query->where('judul', 'like', "%{$q}%"))
            ->latest()
            ->paginate(18)
            ->withQueryString();

        $kegiatans = Kegiatan::withoutGlobalScopes()
            ->when($rayonId, fn ($query) => $query->where('rayon_id', $rayonId))
            ->whereHas('galeris')
            ->orderByDesc('tanggal_mulai')
            ->get(['id', 'judul', 'slug']);

        $totalMedia = Galeri::query()
            ->when($rayonId, fn ($query) => $query->where(fn ($w) => $w->where('rayon_id', $rayonId)->orWhereNull('rayon_id')))
            ->count();

        return view('public.galeri', [
            'rayon'      => $rayon,
            'galeris'    => $galeris,
            'kegiatans'  => $kegiatans,
            'kegiatanId' => $kegiatanId,
            'tipe'       => $tipe,
            'search'     => $q,
            'totalMedia' => $totalMedia,
            'bkkUrl'     => $this->portal->bkkWhatsappUrl(),
        ]);
    }
}


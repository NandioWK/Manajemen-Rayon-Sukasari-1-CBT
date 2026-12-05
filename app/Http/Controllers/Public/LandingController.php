<?php

namespace App\Http\Controllers\Public;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\Galeri;
use App\Models\Kegiatan;
use App\Models\Pengumuman;
use App\Models\Prestasi;
use App\Models\Sertifikat;
use App\Models\Talenta;
use App\Models\User;
use App\Services\PublicPortalService;
use Illuminate\View\View;

// Controller halaman depan (Landing Page) Portal Publik Rayon Sukasari 1
// Menampilkan statistik ringkas, pengumuman terbaru, prestasi terverifikasi, talenta, galeri, kegiatan, dan alumni
class LandingController extends Controller
{
    public function __construct(private readonly PublicPortalService $portal)
    {
    }

    public function index(): View
    {
        $rayon = $this->portal->rayon();
        $rayonId = $rayon?->id;

        $totalSiswa = User::where('role', UserRole::Siswa->value)
            ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId))
            ->where('is_active', true)
            ->count();

        $prestasiBase = Prestasi::verified()
            ->when($rayonId, fn ($q) => $q->whereHas('user', fn ($u) => $u->where('rayon_id', $rayonId)));

        $talentaBase = Talenta::published()
            ->whereHas('user', fn ($u) => $u->where('is_active', true)->when($rayonId, fn ($r) => $r->where('rayon_id', $rayonId)));

        $alumniBase = Alumni::query()
            ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId));

        $kegiatanBase = Kegiatan::withoutGlobalScopes()
            ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId));

        $galeriBase = Galeri::withoutGlobalScopes()
            ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId));

        $stats = [
            'siswa'      => $totalSiswa,
            'jurusan'    => 7,
            'pengumuman' => Pengumuman::withoutGlobalScopes()->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId))->aktif()->count(),
            'prestasi'   => (clone $prestasiBase)->count(),
            'talenta'    => (clone $talentaBase)->count(),
            'sertifikat' => Sertifikat::verified()->whereHas('user', fn ($u) => $u->where('is_active', true)->when($rayonId, fn ($r) => $r->where('rayon_id', $rayonId)))->count(),
            'alumni'     => (clone $alumniBase)->count(),
            'kegiatan'   => (clone $kegiatanBase)->count(),
        ];

        $prestasis = (clone $prestasiBase)
            ->with(['user.rombel.jurusan', 'user.talenta'])
            ->latest('tanggal')
            ->limit(6)
            ->get();

        $talentas = (clone $talentaBase)
            ->with(['user.rombel.jurusan'])
            ->withCount(['karyas', 'user as sertifikats_count' => fn ($q) => $q->join('sertifikats', 'users.id', '=', 'sertifikats.user_id')->where('sertifikats.status', 'verified')])
            ->orderByDesc('is_featured')
            ->latest()
            ->limit(3)
            ->get();

        $alumnis = (clone $alumniBase)
            ->with('jurusan')
            ->orderByRaw("CASE WHEN testimoni IS NOT NULL AND testimoni != '' THEN 0 ELSE 1 END")
            ->orderByDesc('is_mentor')
            ->orderByDesc('angkatan_lulus')
            ->limit(3)
            ->get();

        $galeris = (clone $galeriBase)
            ->with('kegiatan')
            ->latest()
            ->limit(4)
            ->get();

        $kegiatans = (clone $kegiatanBase)
            ->latest('tanggal_mulai')
            ->limit(3)
            ->get();

        $pengumumans = Pengumuman::withoutGlobalScopes()
            ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId))
            ->aktif()
            ->with('author')
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('public.landing', [
            'rayon'               => $rayon,
            'stats'               => $stats,
            'pengumumans'         => $pengumumans,
            'keyakinan'           => $this->portal->keyakinan(),
            'guru'                => $rayon?->guru,
            'pengurus'            => collect(),
            'jurusans'            => collect(),
            'jurusanDistribution' => ['total_siswa' => $totalSiswa, 'items' => collect()],
            'bkkUrl'              => $this->portal->bkkWhatsappUrl(),
            'areas'               => collect(),
            'jadwalPiketByDay'    => [
                'Senin' => collect(), 'Selasa' => collect(), 'Rabu' => collect(), 'Kamis' => collect(), 'Jumat' => collect(),
            ],
            'talentas'            => $talentas,
            'prestasis'           => $prestasis,
            'galeris'             => $galeris,
            'kegiatans'           => $kegiatans,
            'alumnis'             => $alumnis,
        ]);
    }
}

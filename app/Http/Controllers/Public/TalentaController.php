<?php

namespace App\Http\Controllers\Public;

use App\Enums\StatusVerifikasi;
use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Models\Talenta;
use App\Models\User;
use App\Services\PublicPortalService;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller Portal Publik Talenta: etalase profil & portofolio karya siswa terverifikasi untuk industri/BKK
class TalentaController extends Controller
{
    public function __construct(private readonly PublicPortalService $portal)
    {
    }

    // Tampilkan daftar talenta siswa terverifikasi dengan filter jurusan, keahlian, peluang, dan sertifikasi
    public function index(Request $request): View
    {
        $rayon = $this->portal->rayon();
        $rayonId = $rayon?->id;

        $filters = [
            'q'             => trim((string) $request->input('q')),
            'jurusan_id'    => $request->integer('jurusan_id') ?: null,
            'keahlian'      => trim((string) $request->input('keahlian')),
            'peluang'       => trim((string) $request->input('peluang')),
            'bersertifikat' => $request->boolean('bersertifikat'),
            'featured'      => $request->boolean('featured'),
        ];

        $baseQuery = Talenta::published()
            ->whereHas('user', fn ($u) => $u
                ->where('is_active', true)
                ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId))
            );

        $allSkills = (clone $baseQuery)
            ->pluck('keahlian')
            ->flatten()
            ->filter()
            ->map(fn ($s) => trim((string) $s))
            ->unique()
            ->sort()
            ->values();

        $talentas = (clone $baseQuery)
            ->with(['user.rombel.jurusan', 'user.sertifikats' => fn ($q) => $q->where('status', 'verified'), 'karyas'])
            ->withCount(['karyas', 'user as sertifikats_count' => fn ($q) => $q->join('sertifikats', 'users.id', '=', 'sertifikats.user_id')->where('sertifikats.status', 'verified')])
            ->when($filters['featured'], fn ($q) => $q->where('is_featured', true))
            ->when($filters['jurusan_id'], fn ($q) => $q->whereHas('user.rombel', fn ($r) => $r->where('jurusan_id', $filters['jurusan_id'])))
            ->when($filters['keahlian'] !== '', fn ($q) => $q->whereJsonContains('keahlian', $filters['keahlian']))
            ->when($filters['peluang'] !== '', fn ($q) => $q->whereJsonContains('peluang_dicari', $filters['peluang']))
            ->when($filters['bersertifikat'], fn ($q) => $q->whereHas('user.sertifikats', fn ($s) => $s->where('status', 'verified')))
            ->when($filters['q'] !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('headline', 'like', "%{$filters['q']}%")
                ->orWhere('bio', 'like', "%{$filters['q']}%")
                ->orWhere('minat', 'like', "%{$filters['q']}%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$filters['q']}%"))
            ))
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $statsRaw = (clone $baseQuery)->selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN is_featured = 1 THEN 1 ELSE 0 END) as featured,
            SUM(CASE WHEN status_ketersediaan = 'tersedia' THEN 1 ELSE 0 END) as terbuka_peluang
        ")->first();

        $stats = [
            'total'           => (int) ($statsRaw->total ?? 0),
            'featured'        => (int) ($statsRaw->featured ?? 0),
            'bersertifikat'   => (clone $baseQuery)->whereHas('user.sertifikats', fn ($s) => $s->where('status', 'verified'))->count(),
            'terbuka_peluang' => (int) ($statsRaw->terbuka_peluang ?? 0),
        ];

        return view('public.talenta.index', [
            'rayon'               => $rayon,
            'talentas'            => $talentas,
            'jurusans'            => Jurusan::orderBy('kode')->get(),
            'allSkills'           => $allSkills,
            'filters'             => $filters,
            'stats'               => $stats,
            'jurusanDistribution' => $this->portal->jurusanDistribution($rayon),
            'bkkUrl'              => $this->portal->bkkWhatsappUrl('Halo BKK SMK Wikrama Bogor, saya tertarik merekrut / mengajak kolaborasi talenta siswa Rayon Sukasari 1.'),
        ]);
    }

    // Tampilkan halaman profil publik & portofolio satu siswa berdasarkan username (hanya jika talenta sudah terverifikasi)
    public function show(string $username): View
    {
        $rayon = $this->portal->rayon();
        $rayonId = $rayon?->id;

        $siswa = User::query()
            ->where('username', $username)
            ->where('is_active', true)
            ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId))
            ->with([
                'rombel.jurusan',
                'talenta.karyas',
                'sertifikats' => fn ($q) => $q->where('status', 'verified')->orderByDesc('tanggal_terbit'),
                'prestasis' => fn ($q) => $q->where('status_verifikasi', StatusVerifikasi::Verified->value)->orderByDesc('tanggal'),
            ])
            ->firstOrFail();

        abort_if(! $siswa->talenta || ! $siswa->talenta->is_verified, 404);

        return view('public.talenta.show', [
            'rayon'   => $rayon,
            'siswa'   => $siswa,
            'talenta' => $siswa->talenta,
            'bkkUrl'  => $this->portal->bkkWhatsappUrl("Halo BKK SMK Wikrama Bogor, saya tertarik dengan portofolio {$siswa->name} ({$siswa->talenta->headline}) dari Rayon Sukasari 1."),
        ]);
    }
}


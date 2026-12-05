<?php

namespace App\Http\Controllers\Public;

use App\Enums\StatusAlumni;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Alumni;
use App\Models\Jurusan;
use App\Services\PublicPortalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

// Controller Portal Publik Alumni: direktori alumni, grafik status karier, peta sebaran kota, dan form tracer study mandiri (via token)
class AlumniController extends Controller
{
    public function __construct(private readonly PublicPortalService $portal)
    {
    }

    // Tampilkan direktori publik alumni dengan filter angkatan, status, jurusan, kota, dan status mentor
    public function index(Request $request): View
    {
        $rayon = $this->portal->rayon();
        $rayonId = $rayon?->id;

        $filters = [
            'angkatan'   => $request->input('angkatan'),
            'status'     => $request->input('status'),
            'jurusan_id' => $request->input('jurusan_id'),
            'kota'       => $request->input('kota'),
            'mentor'     => $request->boolean('mentor'),
            'q'          => trim((string) $request->input('q')),
        ];

        $baseQuery = Alumni::query()
            ->when($rayonId, fn ($q) => $q->where('rayon_id', $rayonId));

        $alumnis = (clone $baseQuery)
            ->with('jurusan')
            ->filter([
                'angkatan' => $filters['angkatan'] ? (int) $filters['angkatan'] : null,
                'status' => $filters['status'],
                'jurusan_id' => $filters['jurusan_id'] ? (int) $filters['jurusan_id'] : null,
                'kota' => $filters['kota'],
                'mentor' => $filters['mentor'],
                'search' => $filters['q'],
            ])
            ->orderByDesc('is_mentor')
            ->orderByDesc('angkatan_lulus')
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        $allForStats = (clone $baseQuery)->get(['id', 'status', 'kota', 'angkatan_lulus', 'is_mentor']);
        $totalAlumni = $allForStats->count();
        $kerjaCount = $allForStats->where('status', StatusAlumni::Kerja)->count();
        $kuliahCount = $allForStats->where('status', StatusAlumni::Kuliah)->count();
        $wirausahaCount = $allForStats->where('status', StatusAlumni::Wirausaha)->count();
        $belumCount = $allForStats->where('status', StatusAlumni::Belum)->count();
        $mentorCount = $allForStats->where('is_mentor', true)->count();

        $angkatans = $allForStats
            ->pluck('angkatan_lulus')
            ->filter()
            ->unique()
            ->sortDesc()
            ->values()
            ->all();

        // Sebaran kota alumni untuk visual "Peta Kota Alumni"
        $kotaStats = $allForStats
            ->pluck('kota')
            ->filter()
            ->countBy()
            ->sortDesc()
            ->map(function (int $jumlah, string $kota) use ($totalAlumni) {
                return [
                    'kota'       => $kota,
                    'jumlah'     => $jumlah,
                    'persentase' => $totalAlumni > 0 ? round(($jumlah / $totalAlumni) * 100, 1) : 0,
                ];
            })
            ->values();

        return view('public.alumni', [
            'rayon'      => $rayon,
            'alumnis'    => $alumnis,
            'jurusans'   => Jurusan::orderBy('nama')->get(),
            'angkatans'  => $angkatans,
            'statuses'   => StatusAlumni::cases(),
            'kotaStats'  => $kotaStats,
            'stats'      => [
                'total'            => $totalAlumni,
                'kerja'            => $kerjaCount,
                'kuliah'           => $kuliahCount,
                'wirausaha'        => $wirausahaCount,
                'belum'            => $belumCount,
                'mentor'           => $mentorCount,
                'persen_kerja'     => $totalAlumni > 0 ? round(($kerjaCount / $totalAlumni) * 100) : 0,
                'persen_kuliah'    => $totalAlumni > 0 ? round(($kuliahCount / $totalAlumni) * 100) : 0,
                'persen_wirausaha' => $totalAlumni > 0 ? round(($wirausahaCount / $totalAlumni) * 100) : 0,
            ],
            'chartStatus' => [
                'labels' => ['Bekerja', 'Kuliah', 'Wirausaha', 'Mencari Kerja'],
                'counts' => [$kerjaCount, $kuliahCount, $wirausahaCount, $belumCount],
            ],
            'filters' => $filters,
            'bkkUrl'  => $this->portal->bkkWhatsappUrl('Halo BKK SMK Wikrama Bogor, saya tertarik dengan profil lulusan dan alumni Rayon Sukasari 1.'),
        ]);
    }

    /** Halaman Tracer Study Mandiri untuk alumni memperbarui data kariernya tanpa login. */
    public function tracerForm(string $token): View
    {
        $alumni = Alumni::with('jurusan')->where('tracer_token', $token)->firstOrFail();

        return view('public.alumni-tracer', [
            'rayon'    => $this->portal->rayon(),
            'alumni'   => $alumni,
            'statuses' => StatusAlumni::cases(),
            'bkkUrl'   => $this->portal->bkkWhatsappUrl(),
        ]);
    }

    /** Simpan pembaruan Tracer Study Mandiri dari alumni. */
    public function tracerUpdate(Request $request, string $token): RedirectResponse
    {
        $alumni = Alumni::where('tracer_token', $token)->firstOrFail();

        $validated = $request->validate([
            'status'          => ['required', Rule::in(array_column(StatusAlumni::cases(), 'value'))],
            'instansi'        => ['nullable', 'string', 'max:255'],
            'posisi'          => ['nullable', 'string', 'max:255'],
            'kota'            => ['nullable', 'string', 'max:255'],
            'kontak'          => ['nullable', 'string', 'max:255'],
            'linkedin_url'    => ['nullable', 'string', 'max:255'],
            'is_mentor'       => ['nullable', 'boolean'],
            'topik_mentoring' => ['nullable', 'string', 'max:255'],
            'testimoni'       => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['is_mentor'] = $request->boolean('is_mentor');
        if (! $validated['is_mentor']) {
            $validated['topik_mentoring'] = null;
        }
        $validated['tracer_updated_at'] = now();

        $alumni->update($validated);
        ActivityLog::record('tracer_mandiri_alumni', $alumni, ['nama' => $alumni->nama, 'status' => $alumni->status->value]);

        return back()->with('success', 'Terima kasih! Data Tracer Study Anda berhasil diperbarui dan tampil di Direktori Alumni Sukasari 1.');
    }
}

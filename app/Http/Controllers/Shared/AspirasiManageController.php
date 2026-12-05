<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Aspirasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller kotak aspirasi & konseling sebaya untuk Admin/Guru: pantau laporan siswa dan berikan tanggapan
class AspirasiManageController extends Controller
{
    // Tampilkan daftar aspirasi masuk beserta filter kategori, status, dan ringkasan statistiknya
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $user->isGuru(), 403);
        $rayonId = $user->rayon_id ?? 1;

        $filters = [
            'kategori' => trim((string) $request->input('kategori')),
            'status'   => trim((string) $request->input('status')),
            'q'        => trim((string) $request->input('q')),
        ];

        $baseQuery = Aspirasi::withoutGlobalScopes()
            ->where('rayon_id', $rayonId);

        $aspirasis = (clone $baseQuery)
            ->with(['user.rombel', 'penanggap'])
            ->when($filters['kategori'] !== '', fn ($q) => $q->where('kategori', $filters['kategori']))
            ->when($filters['status'] !== '', fn ($q) => $q->where('status', $filters['status']))
            ->when($filters['q'] !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('judul', 'like', "%{$filters['q']}%")
                ->orWhere('isi', 'like', "%{$filters['q']}%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$filters['q']}%"))
            ))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'total'             => (clone $baseQuery)->count(),
            'menunggu'          => (clone $baseQuery)->menunggu()->count(),
            'diproses'          => (clone $baseQuery)->diproses()->count(),
            'selesai'           => (clone $baseQuery)->selesai()->count(),
            'anti_bullying'     => (clone $baseQuery)->where('kategori', 'anti_bullying')->count(),
            'peer_counseling'   => (clone $baseQuery)->where('kategori', 'peer_counseling')->count(),
        ];

        return view('shared.aspirasi.index', [
            'aspirasis' => $aspirasis,
            'filters'   => $filters,
            'stats'     => $stats,
        ]);
    }

    // Simpan tanggapan dan ubah status aspirasi (menunggu/diproses/selesai) beserta penanggap & waktunya
    public function update(Request $request, Aspirasi $aspirasi): RedirectResponse
    {
        abort_unless($request->user()->isAdmin() || $request->user()->isGuru(), 403);

        $validated = $request->validate([
            'status'    => ['required', 'string', 'in:menunggu,diproses,selesai'],
            'tanggapan' => ['nullable', 'string', 'max:3000'],
        ]);

        $validated['ditanggapi_oleh'] = $request->user()->id;
        $validated['ditanggapi_pada'] = now();

        $aspirasi->update($validated);

        ActivityLog::record('tanggapi_aspirasi', $aspirasi, [
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Tanggapan dan status aspirasi berhasil diperbarui.');
    }
}


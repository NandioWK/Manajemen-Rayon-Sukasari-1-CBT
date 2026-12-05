<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Concerns\ResolvesPanel;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Talenta;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

// Controller kurasi profil talenta & portofolio siswa: verifikasi agar tampil di Portal Publik dan tandai unggulan
class TalentaController extends Controller
{
    use ResolvesPanel;

    // Tampilkan ringkasan jumlah profil talenta (total, terverifikasi, unggulan) dan tabel DataTables
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Talenta::class);

        $stats = [
            'total'    => Talenta::count(),
            'verified' => Talenta::where('is_verified', true)->count(),
            'featured' => Talenta::where('is_featured', true)->count(),
        ];

        return view('manage.talenta.index', [
            'panel' => $this->panel(),
            'stats' => $stats,
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Talenta::class);

        $query = Talenta::with(['user.rombel', 'karyas'])
            ->when($request->filled('status'), function ($q) use ($request) {
                if ($request->input('status') === 'featured') {
                    $q->where('is_featured', true);
                } elseif ($request->input('status') === 'verified') {
                    $q->where('is_verified', true);
                }
            });

        return DataTables::eloquent($query)
            ->filter(function ($q) use ($request) {
                $s = trim((string) $request->input('search.value'));
                if ($s !== '') {
                    $q->where(fn ($w) => $w->where('headline', 'like', "%{$s}%")
                        ->orWhere('bio', 'like', "%{$s}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%")));
                }
            })
            ->editColumn('user_id', function (Talenta $t) {
                $initial = strtoupper(substr($t->user?->name ?? '?', 0, 1));
                return '<div class="flex items-center gap-2">
                    <div class="grid size-8 place-items-center rounded-lg bg-teal-100 font-bold text-teal-800 text-xs dark:bg-teal-950 dark:text-teal-300">' . $initial . '</div>
                    <div>
                        <a href="' . route($this->panel() . '.talenta.show', $t) . '" class="font-bold text-slate-900 hover:text-teal-600 dark:text-white dark:hover:text-teal-400">' . e($t->user?->name ?? '—') . '</a>
                        <span class="block text-xs text-slate-500">' . e($t->user?->rombel?->nama ?? '-') . '</span>
                    </div>
                </div>';
            })
            ->editColumn('headline', fn (Talenta $t) => e($t->headline ?? '—'))
            ->addColumn('keahlian', function (Talenta $t) {
                $skills = is_array($t->keahlian) ? $t->keahlian : [];
                $badges = array_slice($skills, 0, 3);
                $html   = '';
                foreach ($badges as $b) {
                    $html .= '<span class="mr-1 inline-flex rounded-md bg-teal-50 px-2 py-0.5 text-[11px] font-semibold text-teal-700 dark:bg-teal-950/60 dark:text-teal-300">' . e($b) . '</span>';
                }
                if (count($skills) > 3) {
                    $html .= '<span class="text-xs text-slate-400">+' . (count($skills) - 3) . '</span>';
                }
                return $html ?: '—';
            })
            ->editColumn('is_featured', function (Talenta $t) {
                return $t->is_featured
                    ? '<span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-800 dark:bg-amber-950 dark:text-amber-300">★ Unggulan</span>'
                    : '<span class="text-xs text-slate-400">Reguler</span>';
            })
            ->editColumn('is_verified', function (Talenta $t) {
                return $t->is_verified
                    ? '<span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">Terverifikasi</span>'
                    : '<span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-400">Pending</span>';
            })
            ->addColumn('aksi', fn (Talenta $t) => view('manage.talenta._actions', ['talenta' => $t, 'panel' => $this->panel()])->render())
            ->rawColumns(['user_id', 'keahlian', 'is_featured', 'is_verified', 'aksi'])
            ->toJson();
    }

    // Tampilkan halaman detail profil talenta beserta daftar karya portofolio siswa
    public function show(Talenta $talenta): View
    {
        $this->authorize('view', $talenta);

        $talenta->load(['user.rombel', 'karyas']);

        return view('manage.talenta.show', [
            'panel'   => $this->panel(),
            'talenta' => $talenta,
        ]);
    }

    // Tandai atau batalkan status Talenta Unggulan (featured) agar muncul di urutan teratas Portal Publik
    public function toggleFeatured(Talenta $talenta): RedirectResponse
    {
        $this->authorize('update', $talenta);

        $talenta->update(['is_featured' => !$talenta->is_featured]);
        ActivityLog::record('toggle_featured_talenta', $talenta, ['is_featured' => $talenta->is_featured]);

        $status = $talenta->is_featured ? 'dijadikan Talenta Unggulan' : 'dihapus dari Talenta Unggulan';
        return back()->with('success', "Talenta siswa berhasil {$status}.");
    }

    // Aktifkan atau nonaktifkan verifikasi publikasi profil talenta siswa
    public function toggleVerified(Talenta $talenta): RedirectResponse
    {
        $this->authorize('update', $talenta);

        $talenta->update(['is_verified' => !$talenta->is_verified]);
        ActivityLog::record('toggle_verified_talenta', $talenta, ['is_verified' => $talenta->is_verified]);

        $status = $talenta->is_verified ? 'diverifikasi dan dipublikasikan' : 'dinonaktifkan publikasinya';
        return back()->with('success', "Profil talenta {$status}.");
    }

    // Hapus profil talenta siswa dari database
    public function destroy(Talenta $talenta): RedirectResponse
    {
        $this->authorize('delete', $talenta);

        $talenta->delete();
        ActivityLog::record('hapus_talenta', null, ['siswa' => $talenta->user?->name]);

        return redirect()->route($this->panel() . '.talenta.index')
            ->with('success', 'Profil talenta berhasil dihapus.');
    }
}


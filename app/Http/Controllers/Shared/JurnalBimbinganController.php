<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Concerns\ResolvesPanel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\JurnalRequest;
use App\Models\ActivityLog;
use App\Models\JurnalBimbingan;
use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

// Controller jurnal bimbingan & konseling siswa (Admin & Guru Pembimbing)
// Guru hanya melihat jurnal buatannya sendiri, sedangkan Admin bisa melihat semua; mendukung cetak PDF per siswa
class JurnalBimbinganController extends Controller
{
    use ResolvesPanel;

    // Query dasar: batasi hanya milik guru yang login jika bukan admin
    private function baseQuery(Request $request)
    {
        $user = $request->user();
        return JurnalBimbingan::with(['siswa.rombel', 'guru'])
            ->when(!$user->isAdmin(), fn ($q) => $q->where('guru_id', $user->id));
    }

    // Tampilkan halaman daftar jurnal beserta statistik status (dalam pembinaan / selesai)
    public function index(Request $request): View
    {
        $this->authorize('viewAny', JurnalBimbingan::class);

        $user   = $request->user();
        $base   = JurnalBimbingan::when(!$user->isAdmin(), fn ($q) => $q->where('guru_id', $user->id));

        $stats = [
            'total'    => $base->clone()->count(),
            'open'     => $base->clone()->where('status', 'open')->count(),
            'selesai'  => $base->clone()->where('status', 'selesai')->count(),
        ];

        return view('manage.jurnal.index', [
            'panel'      => $this->panel(),
            'stats'      => $stats,
            'siswaList'  => User::siswa()->active()->orderBy('name')->get(['id', 'name', 'nis']),
            'guruList'   => $user->isAdmin() ? User::guru()->active()->orderBy('name')->get(['id', 'name']) : collect(),
            'statuses'   => ['open' => 'Dalam Pembinaan', 'selesai' => 'Selesai'],
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $this->authorize('viewAny', JurnalBimbingan::class);

        $query = $this->baseQuery($request)
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('user_id'), fn ($q) => $q->where('user_id', $request->integer('user_id')));

        return DataTables::eloquent($query)
            ->filter(function ($q) use ($request) {
                $s = trim((string) $request->input('search.value'));
                if ($s !== '') {
                    $q->where('topik', 'like', "%{$s}%");
                }
            })
            ->editColumn('tanggal', fn (JurnalBimbingan $j) => $j->tanggal->translatedFormat('d M Y'))
            ->addColumn('siswa_nama', function (JurnalBimbingan $j) {
                $initial = strtoupper(substr($j->siswa?->name ?? '?', 0, 1));
                return '<div class="flex items-center gap-2">
                    <div class="grid size-8 place-items-center rounded-lg bg-teal-100 font-bold text-teal-800 text-xs dark:bg-teal-950 dark:text-teal-300">' . $initial . '</div>
                    <div>
                        <span class="block font-semibold">' . e($j->siswa?->name ?? '—') . '</span>
                        <span class="block text-xs text-slate-500">' . e($j->siswa?->rombel?->nama ?? '') . '</span>
                    </div>
                </div>';
            })
            ->editColumn('status', function (JurnalBimbingan $j) {
                $map = [
                    'open'    => 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300',
                    'selesai' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300',
                ];
                $labels = ['open' => 'Dalam Pembinaan', 'selesai' => 'Selesai'];
                $cls    = $map[$j->status] ?? 'bg-slate-100 text-slate-700';
                $lbl    = $labels[$j->status] ?? ucfirst((string) $j->status);
                return '<span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold ' . $cls . '">' . $lbl . '</span>';
            })
            ->addColumn('guru_nama', fn (JurnalBimbingan $j) => e($j->guru?->name ?? '—'))
            ->addColumn('aksi', fn (JurnalBimbingan $j) => view('manage.jurnal._actions', ['jurnal' => $j, 'panel' => $this->panel()])->render())
            ->rawColumns(['siswa_nama', 'status', 'aksi'])
            ->toJson();
    }

    // Tampilkan form buat catatan jurnal bimbingan baru
    public function create(): View
    {
        $this->authorize('create', JurnalBimbingan::class);

        return view('manage.jurnal.form', [
            'panel'     => $this->panel(),
            'jurnal'    => new JurnalBimbingan(['tanggal' => now()->toDateString(), 'status' => 'open']),
            'siswaList' => User::siswa()->active()->orderBy('name')->get(['id', 'name', 'nis']),
            'statuses'  => ['open' => 'Dalam Pembinaan', 'selesai' => 'Selesai'],
        ]);
    }

    // Simpan jurnal bimbingan baru (guru_id otomatis diisi ID user yang login)
    public function store(JurnalRequest $request): RedirectResponse
    {
        $this->authorize('create', JurnalBimbingan::class);

        $data            = $request->validated();
        $data['guru_id'] = $request->user()->id;

        $jurnal = JurnalBimbingan::create($data);
        ActivityLog::record('tambah_jurnal', $jurnal, ['topik' => $jurnal->topik]);

        return redirect()->route($this->panel() . '.jurnal.index')
            ->with('success', 'Jurnal bimbingan berhasil dicatat.');
    }

    // Tampilkan halaman detail satu catatan jurnal bimbingan
    public function show(JurnalBimbingan $jurnal): View
    {
        $this->authorize('view', $jurnal);

        return view('manage.jurnal.show', [
            'panel'  => $this->panel(),
            'jurnal' => $jurnal->load(['siswa.rombel', 'guru']),
        ]);
    }

    // Tampilkan form edit jurnal bimbingan terpilih
    public function edit(JurnalBimbingan $jurnal): View
    {
        $this->authorize('update', $jurnal);

        return view('manage.jurnal.form', [
            'panel'     => $this->panel(),
            'jurnal'    => $jurnal,
            'siswaList' => User::siswa()->active()->orderBy('name')->get(['id', 'name', 'nis']),
            'statuses'  => ['open' => 'Dalam Pembinaan', 'selesai' => 'Selesai'],
        ]);
    }

    // Simpan perubahan isi/status/privasi jurnal bimbingan
    public function update(JurnalRequest $request, JurnalBimbingan $jurnal): RedirectResponse
    {
        $this->authorize('update', $jurnal);

        $jurnal->update($request->validated());
        ActivityLog::record('ubah_jurnal', $jurnal, ['topik' => $jurnal->topik]);

        return redirect()->route($this->panel() . '.jurnal.index')
            ->with('success', 'Jurnal bimbingan berhasil diperbarui.');
    }

    // Hapus catatan jurnal bimbingan dan simpan jejaknya ke ActivityLog
    public function destroy(JurnalBimbingan $jurnal): RedirectResponse
    {
        $this->authorize('delete', $jurnal);

        $topik = $jurnal->topik;
        $jurnal->delete();
        ActivityLog::record('hapus_jurnal', null, ['topik' => $topik]);

        return redirect()->route($this->panel() . '.jurnal.index')
            ->with('success', 'Jurnal bimbingan berhasil dihapus.');
    }

    // Cetak seluruh riwayat jurnal bimbingan milik satu siswa dalam format PDF (DomPDF)
    public function pdfSiswa(Request $request, User $siswa)
    {
        abort_unless($siswa->isSiswa(), 404);
        $this->authorize('view', $siswa);
        $this->authorize('viewAny', JurnalBimbingan::class);

        $user = $request->user();
        abort_unless($user->isAdmin() || $user->isGuru(), 403);

        $jurnals = JurnalBimbingan::with('guru')
            ->where('user_id', $siswa->id)
            ->when(! $user->isAdmin(), fn ($q) => $q->where('guru_id', $user->id))
            ->orderByDesc('tanggal')
            ->get();

        $siswa->load(['rayon.guru', 'rombel.jurusan']);
        $rayon = $siswa->rayon ?? Rayon::with('guru')->where('name', 'Sukasari 1')->first();

        ActivityLog::record('cetak_pdf_jurnal', $siswa);

        return Pdf::loadView('pdf.jurnal-siswa', [
            'siswa' => $siswa,
            'rayon' => $rayon,
            'jurnals' => $jurnals,
            'dicetak' => now(),
        ])->setPaper('a4', 'portrait')->download('jurnal-bimbingan-'.$siswa->username.'.pdf');
    }
}


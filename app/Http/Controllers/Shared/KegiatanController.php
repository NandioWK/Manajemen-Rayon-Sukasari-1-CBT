<?php

namespace App\Http\Controllers\Shared;

use App\Enums\KegiatanKategori;
use App\Enums\KegiatanStatus;
use App\Http\Controllers\Concerns\ResolvesPanel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\KegiatanRequest;
use App\Models\ActivityLog;
use App\Models\Kegiatan;
use App\Models\Rayon;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

// Controller manajemen agenda kegiatan rayon: CRUD kegiatan, generate slug unik, dan simpan presensi peserta (Many-to-Many)
class KegiatanController extends Controller
{
    use ResolvesPanel;

    // Tampilkan daftar kegiatan rayon dan kartu ringkasan status (berjalan, direncanakan, selesai)
    public function index(Request $request): View
    {
        $this->ensureCanAccess($request);
        $this->authorize('viewAny', Kegiatan::class);

        $stats = [
            'total'     => Kegiatan::count(),
            'berjalan'  => Kegiatan::where('status', KegiatanStatus::Berjalan)->count(),
            'rencana'   => Kegiatan::where('status', KegiatanStatus::Direncanakan)->count(),
            'selesai'   => Kegiatan::where('status', KegiatanStatus::Selesai)->count(),
        ];

        return view('manage.kegiatan.index', [
            'panel'      => $this->panel(),
            'stats'      => $stats,
            'kategoris'  => KegiatanKategori::cases(),
            'statuses'   => KegiatanStatus::cases(),
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $this->ensureCanAccess($request);
        $this->authorize('viewAny', Kegiatan::class);

        $query = Kegiatan::withCount('peserta')
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori', $request->input('kategori')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')));

        return DataTables::eloquent($query)
            ->filter(function ($q) use ($request) {
                $s = trim((string) $request->input('search.value'));
                if ($s !== '') {
                    $q->where(fn ($w) => $w->where('judul', 'like', "%{$s}%")
                        ->orWhere('lokasi', 'like', "%{$s}%"));
                }
            })
            ->editColumn('judul', function (Kegiatan $k) {
                return '<div>
                    <a href="' . route($this->panel() . '.kegiatan.show', $k) . '" class="font-bold text-slate-900 hover:text-teal-600 dark:text-white dark:hover:text-teal-400">' . e($k->judul) . '</a>
                    <span class="block text-xs text-slate-500">' . e($k->lokasi) . '</span>
                </div>';
            })
            ->editColumn('kategori', function (Kegiatan $k) {
                return '<span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">' . ucfirst($k->kategori->value) . '</span>';
            })
            ->editColumn('status', function (Kegiatan $k) {
                $cls = match ($k->status) {
                    KegiatanStatus::Berjalan     => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300',
                    KegiatanStatus::Direncanakan => 'bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-300',
                    KegiatanStatus::Selesai      => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
                    KegiatanStatus::Batal        => 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300',
                };
                return '<span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold ' . $cls . '">' . ucfirst($k->status->value) . '</span>';
            })
            ->editColumn('tanggal_mulai', fn (Kegiatan $k) => $k->tanggal_mulai->translatedFormat('d M Y'))
            ->addColumn('peserta_count', fn (Kegiatan $k) => '<span class="font-semibold">' . $k->peserta_count . '</span> siswa')
            ->addColumn('aksi', fn (Kegiatan $k) => view('manage.kegiatan._actions', ['kegiatan' => $k, 'panel' => $this->panel()])->render())
            ->rawColumns(['judul', 'kategori', 'status', 'peserta_count', 'aksi'])
            ->toJson();
    }

    // Tampilkan form buat kegiatan rayon baru
    public function create(): View
    {
        $this->authorize('create', Kegiatan::class);

        return view('manage.kegiatan.form', [
            'panel'     => $this->panel(),
            'kegiatan'  => new Kegiatan([
                'tanggal_mulai' => now()->toDateString(),
                'status'        => KegiatanStatus::Direncanakan,
                'kategori'      => KegiatanKategori::Rutin,
            ]),
            'kategoris' => KegiatanKategori::cases(),
            'statuses'  => KegiatanStatus::cases(),
        ]);
    }

    // Simpan kegiatan baru: buat slug unik dari judul dan simpan gambar cover bila diupload
    public function store(KegiatanRequest $request): RedirectResponse
    {
        $this->authorize('create', Kegiatan::class);

        $data             = $request->validated();
        $data['rayon_id'] = Rayon::first()?->id ?? 1;

        $slug = Str::slug($data['judul']);
        if (Kegiatan::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::random(5);
        }
        $data['slug'] = $slug;

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('kegiatan', 'public');
        }

        $kegiatan = Kegiatan::create($data);
        ActivityLog::record('tambah_kegiatan', $kegiatan, ['judul' => $kegiatan->judul]);

        return redirect()->route($this->panel() . '.kegiatan.show', $kegiatan)
            ->with('success', 'Kegiatan rayon berhasil dibuat.');
    }

    // Tampilkan detail kegiatan beserta daftar peserta (Many-to-Many) dan foto galerinya
    public function show(Request $request, Kegiatan $kegiatan): View
    {
        $this->ensureCanAccess($request);
        $this->authorize('view', $kegiatan);

        $kegiatan->load(['peserta', 'galeris']);
        $siswaRayon = User::siswa()->active()->orderBy('name')->get();

        return view('manage.kegiatan.show', [
            'panel'      => $this->panel(),
            'kegiatan'   => $kegiatan,
            'siswaRayon' => $siswaRayon,
        ]);
    }

    // Tampilkan form edit kegiatan
    public function edit(Kegiatan $kegiatan): View
    {
        $this->authorize('update', $kegiatan);

        return view('manage.kegiatan.form', [
            'panel'     => $this->panel(),
            'kegiatan'  => $kegiatan,
            'kategoris' => KegiatanKategori::cases(),
            'statuses'  => KegiatanStatus::cases(),
        ]);
    }

    // Simpan perubahan data kegiatan dan gambar cover baru bila ada
    public function update(KegiatanRequest $request, Kegiatan $kegiatan): RedirectResponse
    {
        $this->authorize('update', $kegiatan);

        $data = $request->validated();

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('kegiatan', 'public');
        }

        $kegiatan->update($data);
        ActivityLog::record('ubah_kegiatan', $kegiatan, ['judul' => $kegiatan->judul]);

        return redirect()->route($this->panel() . '.kegiatan.show', $kegiatan)
            ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    // Hapus kegiatan dari database dan catat ke ActivityLog
    public function destroy(Kegiatan $kegiatan): RedirectResponse
    {
        $this->authorize('delete', $kegiatan);

        $judul = $kegiatan->judul;
        $kegiatan->delete();
        ActivityLog::record('hapus_kegiatan', null, ['judul' => $judul]);

        return redirect()->route($this->panel() . '.kegiatan.index')
            ->with('success', 'Kegiatan berhasil dihapus.');
    }

    // Simpan presensi peserta kegiatan lewat relasi Many-to-Many sync() pada tabel pivot kegiatan_peserta
    public function presensi(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $this->authorize('update', $kegiatan);

        $validated = $request->validate([
            'siswa_ids' => ['array'],
            'siswa_ids.*' => ['exists:users,id'],
        ]);

        $siswaIds = $validated['siswa_ids'] ?? [];
        $syncData = [];
        foreach ($siswaIds as $id) {
            $syncData[$id] = ['hadir' => true];
        }

        $kegiatan->peserta()->sync($syncData);
        ActivityLog::record('presensi_kegiatan', $kegiatan, ['hadir_count' => count($syncData)]);

        return redirect()->route($this->panel() . '.kegiatan.show', $kegiatan)
            ->with('success', 'Presensi peserta kegiatan berhasil disimpan.');
    }

    private function ensureCanAccess(Request $request): void
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $user->isGuru() || $user->canPengurus('kegiatan'), 403);
    }
}


<?php

namespace App\Http\Controllers\Shared;

use App\Enums\StatusVerifikasi;
use App\Http\Controllers\Concerns\ResolvesPanel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\PrestasiRequest;
use App\Models\ActivityLog;
use App\Models\PoinKedisiplinan;
use App\Models\Prestasi;
use App\Models\User;
use App\Services\PoinService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

// Controller manajemen & verifikasi prestasi siswa: CRUD prestasi, ubah status verifikasi, dan opsional beri poin apresiasi
class PrestasiController extends Controller
{
    use ResolvesPanel;

    public function __construct(private readonly PoinService $poinService) {}

    // Tampilkan ringkasan jumlah prestasi (terverifikasi, pending, tingkat nasional) dan tabel DataTables
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Prestasi::class);

        $stats = [
            'total'    => Prestasi::count(),
            'verified' => Prestasi::where('status_verifikasi', StatusVerifikasi::Verified)->count(),
            'pending'  => Prestasi::where('status_verifikasi', StatusVerifikasi::Pending)->count(),
            'nasional' => Prestasi::whereIn('tingkat', ['nasional', 'internasional'])->count(),
        ];

        return view('manage.prestasi.index', [
            'panel'     => $this->panel(),
            'stats'     => $stats,
            'tingkats'  => Prestasi::TINGKATS,
            'kategoris' => Prestasi::KATEGORIS,
            'statuses'  => StatusVerifikasi::cases(),
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Prestasi::class);

        $query = Prestasi::with('user.rombel')
            ->when($request->filled('tingkat'), fn ($q) => $q->where('tingkat', $request->input('tingkat')))
            ->when($request->filled('status_verifikasi'), fn ($q) => $q->where('status_verifikasi', $request->input('status_verifikasi')))
            ->when($request->filled('tahun'), fn ($q) => $q->whereYear('tanggal', $request->integer('tahun')));

        return DataTables::eloquent($query)
            ->filter(function ($q) use ($request) {
                $s = trim((string) $request->input('search.value'));
                if ($s !== '') {
                    $q->where(fn ($w) => $w->where('judul', 'like', "%{$s}%")
                        ->orWhere('penyelenggara', 'like', "%{$s}%")
                        ->orWhere('peringkat', 'like', "%{$s}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%")));
                }
            })
            ->editColumn('user_id', function (Prestasi $p) {
                $initial = strtoupper(substr($p->user?->name ?? '?', 0, 1));
                return '<div class="flex items-center gap-2">
                    <div class="grid size-8 place-items-center rounded-lg bg-teal-100 font-bold text-teal-800 text-xs dark:bg-teal-950 dark:text-teal-300">' . $initial . '</div>
                    <div>
                        <span class="block font-semibold text-slate-900 dark:text-white">' . e($p->user?->name ?? '—') . '</span>
                        <span class="block text-xs text-slate-500">' . e($p->user?->rombel?->nama ?? '-') . '</span>
                    </div>
                </div>';
            })
            ->editColumn('judul', function (Prestasi $p) {
                return '<div>
                    <span class="font-bold text-slate-900 dark:text-white">' . e($p->judul) . '</span>
                    <span class="block text-xs text-slate-500">' . e($p->peringkat) . ' · ' . e($p->penyelenggara) . '</span>
                </div>';
            })
            ->editColumn('tingkat', function (Prestasi $p) {
                return '<span class="inline-flex rounded-md bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">' . e($p->tingkat_label) . '</span>';
            })
            ->editColumn('kategori', fn (Prestasi $p) => e($p->kategori === 'non_akademik' ? 'Non-Akademik' : 'Akademik'))
            ->editColumn('tanggal', fn (Prestasi $p) => $p->tanggal->translatedFormat('d M Y'))
            ->editColumn('status_verifikasi', function (Prestasi $p) {
                return '<span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold ' . $p->status_verifikasi->badgeClass() . '">' . e($p->status_verifikasi->label()) . '</span>';
            })
            ->addColumn('aksi', fn (Prestasi $p) => view('manage.prestasi._actions', ['prestasi' => $p, 'panel' => $this->panel()])->render())
            ->rawColumns(['user_id', 'judul', 'tingkat', 'status_verifikasi', 'aksi'])
            ->toJson();
    }

    // Tampilkan form catat prestasi siswa baru oleh Admin/Guru
    public function create(): View
    {
        $this->authorize('create', Prestasi::class);

        return view('manage.prestasi.form', [
            'panel'     => $this->panel(),
            'prestasi'  => new Prestasi([
                'tanggal'           => now()->toDateString(),
                'status_verifikasi' => StatusVerifikasi::Verified,
                'tingkat'           => 'kota',
                'kategori'          => 'akademik',
                'peringkat'         => 'Juara 1',
            ]),
            'siswaList' => User::siswa()->active()->orderBy('name')->get(['id', 'name', 'nis']),
            'tingkats'  => Prestasi::TINGKATS,
            'kategoris' => Prestasi::KATEGORIS,
            'statuses'  => StatusVerifikasi::cases(),
        ]);
    }

    // Simpan data prestasi baru (default langsung verified bila diinput Admin/Guru) beserta file sertifikatnya
    public function store(PrestasiRequest $request): RedirectResponse
    {
        $this->authorize('create', Prestasi::class);

        $data = $request->validated();
        if (empty($data['status_verifikasi'])) {
            $data['status_verifikasi'] = StatusVerifikasi::Verified->value;
        }

        if ($request->hasFile('sertifikat')) {
            $data['sertifikat'] = $request->file('sertifikat')->store('prestasi', 'public');
        }

        $prestasi = Prestasi::create($data);
        ActivityLog::record('tambah_prestasi', $prestasi, ['judul' => $prestasi->judul, 'siswa' => $prestasi->user?->name]);

        return redirect()->route($this->panel() . '.prestasi.index')
            ->with('success', 'Prestasi siswa berhasil dicatat.');
    }

    // Tampilkan form edit data prestasi
    public function edit(Prestasi $prestasi): View
    {
        $this->authorize('update', $prestasi);

        return view('manage.prestasi.form', [
            'panel'     => $this->panel(),
            'prestasi'  => $prestasi,
            'siswaList' => User::siswa()->active()->orderBy('name')->get(['id', 'name', 'nis']),
            'tingkats'  => Prestasi::TINGKATS,
            'kategoris' => Prestasi::KATEGORIS,
            'statuses'  => StatusVerifikasi::cases(),
        ]);
    }

    // Simpan perubahan data prestasi dan file sertifikat baru jika ada
    public function update(PrestasiRequest $request, Prestasi $prestasi): RedirectResponse
    {
        $this->authorize('update', $prestasi);

        $data = $request->validated();

        if ($request->hasFile('sertifikat')) {
            $data['sertifikat'] = $request->file('sertifikat')->store('prestasi', 'public');
        }

        $prestasi->update($data);
        ActivityLog::record('ubah_prestasi', $prestasi, ['judul' => $prestasi->judul]);

        return redirect()->route($this->panel() . '.prestasi.index')
            ->with('success', 'Prestasi siswa berhasil diperbarui.');
    }

    // Verifikasi/tolak pengajuan prestasi siswa; jika disetujui dan opsi beri_poin dicentang, otomatis tambah poin apresiasi (dicegah double)
    public function verify(Request $request, Prestasi $prestasi): RedirectResponse
    {
        $this->authorize('update', $prestasi);

        $status = $request->input('status', 'verified');
        $validStatus = StatusVerifikasi::tryFrom($status) ?? StatusVerifikasi::Verified;
        $beriPoin = $request->boolean('beri_poin');
        $poinNilai = max(1, min(100, $request->integer('poin_apresiasi', $prestasi->defaultPoinApresiasi())));

        $prestasi->load('user');
        $prestasi->update(['status_verifikasi' => $validStatus]);

        $poinMessage = '';
        if ($beriPoin && $validStatus === StatusVerifikasi::Verified && $prestasi->user) {
            $titlePoin = 'Prestasi: ' . $prestasi->judul;
            // Cek dulu apakah prestasi ini sudah pernah diberi poin supaya tidak double
            $alreadyAwarded = PoinKedisiplinan::where('user_id', $prestasi->user_id)
                ->where('title', $titlePoin)
                ->exists();

            if (! $alreadyAwarded) {
                $this->poinService->record(
                    $prestasi->user,
                    $titlePoin,
                    "{$prestasi->peringkat} ({$prestasi->tingkat_label}) — {$prestasi->penyelenggara}",
                    $poinNilai,
                    null,
                    $request->user()
                );
                $poinMessage = " (+{$poinNilai} Poin SOP diberikan)";
            }
        }

        ActivityLog::record('verifikasi_prestasi', $prestasi, [
            'status' => $validStatus->value,
            'beri_poin' => $beriPoin,
        ]);

        return redirect()->route($this->panel() . '.prestasi.index')
            ->with('success', "Status verifikasi prestasi {$prestasi->judul} berhasil diubah menjadi {$validStatus->label()}{$poinMessage}.");
    }

    // Hapus data prestasi siswa dari database
    public function destroy(Prestasi $prestasi): RedirectResponse
    {
        $this->authorize('delete', $prestasi);

        $judul = $prestasi->judul;
        $prestasi->delete();
        ActivityLog::record('hapus_prestasi', null, ['judul' => $judul]);

        return redirect()->route($this->panel() . '.prestasi.index')
            ->with('success', 'Prestasi siswa berhasil dihapus.');
    }
}

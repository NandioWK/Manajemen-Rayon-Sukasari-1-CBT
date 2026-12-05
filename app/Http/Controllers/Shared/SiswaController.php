<?php

namespace App\Http\Controllers\Shared;

use App\Exports\SiswaExport;
use App\Exports\SiswaTemplateExport;
use App\Http\Controllers\Concerns\ResolvesPanel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\ImportSiswaRequest;
use App\Http\Requests\Manage\SiswaRequest;
use App\Imports\SiswaImport;
use App\Models\ActivityLog;
use App\Models\Jurusan;
use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Yajra\DataTables\Facades\DataTables;

// Controller manajemen data anggota siswa: CRUD penuh untuk Admin & Guru, lihat terbatas untuk Pengurus
// Juga menangani ekspor Excel/PDF serta impor massal data siswa dari template Excel
class SiswaController extends Controller
{
    use ResolvesPanel;

    // Tampilkan halaman daftar siswa lengkap dengan opsi filter rombel, jurusan, dan angkatan
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        return view('manage.siswa.index', [
            'panel' => $this->panel(),
            'rombels' => Rombel::orderBy('nama')->get(),
            'jurusans' => Jurusan::orderBy('nama')->get(),
            'rayons' => $request->user()->isAdmin() ? Rayon::orderBy('name')->get() : collect(),
            'angkatans' => range(now()->year + 1, now()->year - 6),
        ]);
    }

    // Endpoint DataTables daftar siswa (data sensitif seperti poin dan email disembunyikan untuk role pengurus)
    public function data(Request $request): JsonResponse
    {
        $this->authorize('viewAny', User::class);

        $panel = $this->panel();
        $query = $this->baseQuery($request)->with('rombel.jurusan')->filter($this->filters($request));

        $canSeeSensitive = $panel !== 'pengurus';

        return DataTables::eloquent($query)
            ->filter(function ($q) use ($request, $canSeeSensitive) {
                $s = trim((string) $request->input('search.value'));
                if ($s !== '') {
                    $q->where(function ($w) use ($s, $canSeeSensitive) {
                        $w->where('name', 'like', "%{$s}%")
                            ->orWhere('username', 'like', "%{$s}%");
                        if ($canSeeSensitive) {
                            $w->orWhere('email', 'like', "%{$s}%");
                        }
                    });
                }
            })
            ->editColumn('name', fn (User $u) => view('manage.siswa._nama', ['u' => $u, 'panel' => $panel])->render())
            ->addColumn('rombel_nama', fn (User $u) => $u->rombel?->nama ?? '—')
            ->addColumn('jurusan_nama', fn (User $u) => $u->rombel?->jurusan?->kode ?? '—')
            ->editColumn('total_poin', fn (User $u) => $canSeeSensitive
                ? '<span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold '
                    .match ($u->status_poin) {
                        'Baik' => 'bg-green-100 text-green-700',
                        'Perhatian' => 'bg-amber-100 text-amber-700',
                        default => 'bg-red-100 text-red-700',
                    }.'">'.(int) $u->total_poin.' · '.e($u->status_poin).'</span>'
                : '<span class="text-xs text-slate-400">Terlindung</span>')
            ->editColumn('is_active', fn (User $u) => $u->is_active
                ? '<span class="text-xs font-semibold text-success">Aktif</span>'
                : '<span class="text-xs font-semibold text-danger">Nonaktif</span>')
            ->addColumn('aksi', fn (User $u) => view('manage.siswa._actions', ['u' => $u, 'panel' => $panel])->render())
            ->rawColumns(['name', 'total_poin', 'is_active', 'aksi'])
            ->toJson();
    }

    // Tampilkan form tambah siswa baru
    public function create(Request $request): View
    {
        $this->authorize('create', User::class);

        return view('manage.siswa.form', $this->formData($request, new User(['is_active' => true])));
    }

    // Simpan siswa baru: role dipaksa 'siswa', nis disamakan dengan username, dan rayon otomatis disesuaikan
    public function store(SiswaRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $data = $request->validated();
        $data['role'] = 'siswa';
        $data['nis'] = $data['username'];
        $sukasari1Id = Rayon::where('name', 'Sukasari 1')->value('id') ?? Rayon::value('id') ?? 1;
        $data['rayon_id'] = $request->user()->isAdmin() ? ($data['rayon_id'] ?? $sukasari1Id) : ($request->user()->rayon_id ?? $sukasari1Id);

        $siswa = User::create($data);
        ActivityLog::record('tambah_siswa', $siswa);

        return redirect()->route($this->panel().'.siswa.show', $siswa)->with('success', "Siswa {$siswa->name} berhasil ditambahkan.");
    }

    // Halaman detail siswa: muat riwayat piket, kas, poin, jurnal, dan prestasi (data sensitif dibatasi hanya untuk Admin & Guru)
    public function show(Request $request, User $siswa): View
    {
        abort_unless($siswa->isSiswa(), 404);
        $this->authorize('view', $siswa);

        $siswa->load('rayon', 'rombel.jurusan');
        $bulan = Carbon::parse(($request->input('bulan') ?: now()->format('Y-m')).'-01');
        $canSeeSensitive = $this->panel() !== 'pengurus'
            && ($request->user()->isAdmin() || $request->user()->isGuru());

        return view('manage.siswa.show', [
            'panel' => $this->panel(),
            'canSeeSensitive' => $canSeeSensitive,
            'siswa' => $siswa,
            'bulan' => $bulan,
            'piket' => $siswa->jadwalPikets()->with('area')->latest('week_start')->limit(10)->get(),
            // Pengurus tidak boleh melihat data finansial pribadi, poin pelanggaran, kontak pribadi, & jurnal bimbingan
            'kas' => $canSeeSensitive ? $siswa->uangKas()->with('kategori')->latest('date')->limit(10)->get() : collect(),
            'poin' => $canSeeSensitive ? $siswa->poinKedisiplinans()->latest()->limit(10)->get() : collect(),
            'jurnal' => $canSeeSensitive ? $siswa->jurnalBimbingans()->latest('tanggal')->limit(10)->get() : null,
            'prestasi' => $siswa->prestasis()->latest('tanggal')->get(),
        ]);
    }

    // Tampilkan form edit biodata siswa
    public function edit(Request $request, User $siswa): View
    {
        abort_unless($siswa->isSiswa(), 404);
        $this->authorize('update', $siswa);

        return view('manage.siswa.form', $this->formData($request, $siswa));
    }

    // Simpan perubahan data siswa (password tidak diubah kalau kosong; guru tidak bisa memindah rayon siswa)
    public function update(SiswaRequest $request, User $siswa): RedirectResponse
    {
        abort_unless($siswa->isSiswa(), 404);
        $this->authorize('update', $siswa);

        $data = $request->validated();
        $data['nis'] = $data['username'];

        if (empty($data['password'])) {
            unset($data['password']);
        }
        if (! $request->user()->isAdmin()) {
            unset($data['rayon_id']); // guru tidak boleh memindahkan rayon
        }

        $siswa->update($data);
        ActivityLog::record('ubah_siswa', $siswa);

        return redirect()->route($this->panel().'.siswa.show', $siswa)->with('success', 'Data siswa berhasil diperbarui.');
    }

    // Hapus data siswa secara soft delete agar riwayat absen/kas/poin tetap aman
    public function destroy(User $siswa): RedirectResponse
    {
        abort_unless($siswa->isSiswa(), 404);
        $this->authorize('delete', $siswa);

        ActivityLog::record('hapus_siswa', $siswa, ['username' => $siswa->username]);
        $siswa->delete(); // soft delete

        return redirect()->route($this->panel().'.siswa.index')->with('success', "Siswa {$siswa->name} berhasil dihapus.");
    }

    // Ekspor daftar siswa sesuai filter aktif ke file Excel (.xlsx)
    public function export(Request $request): BinaryFileResponse
    {
        $this->authorize('viewAny', User::class);

        $query = $this->baseQuery($request)->with('rombel.jurusan')->filter($this->filters($request))->orderBy('name');

        return Excel::download(new SiswaExport($query), 'data-siswa-'.now()->format('Ymd').'.xlsx');
    }

    // Cetak daftar siswa sesuai filter aktif ke file PDF landscape (DomPDF)
    public function pdf(Request $request)
    {
        $this->authorize('viewAny', User::class);

        $siswas = $this->baseQuery($request)->with('rombel.jurusan')->filter($this->filters($request))->orderBy('name')->get();
        $rayon = $request->user()->isAdmin() && $request->filled('rayon_id')
            ? Rayon::find($request->integer('rayon_id'))
            : $request->user()->rayon;

        return Pdf::loadView('pdf.siswa', ['siswas' => $siswas, 'rayon' => $rayon, 'dicetak' => now()])
            ->setPaper('a4', 'landscape')
            ->download('data-siswa-'.now()->format('Ymd').'.pdf');
    }

    // Tampilkan halaman form unggah Excel untuk impor siswa massal
    public function importForm(Request $request): View
    {
        $this->authorize('create', User::class);

        return view('manage.siswa.import', [
            'panel' => $this->panel(),
            'rayons' => $request->user()->isAdmin() ? Rayon::orderBy('name')->get() : collect(),
        ]);
    }

    // Proses file Excel siswa memakai SiswaImport, lalu catat jumlah baris yang berhasil diimpor
    public function import(ImportSiswaRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $sukasari1Id = Rayon::where('name', 'Sukasari 1')->value('id') ?? Rayon::value('id') ?? 1;
        $rayonId = $request->user()->isAdmin() ? ($request->integer('rayon_id') ?: $sukasari1Id) : ($request->user()->rayon_id ?? $sukasari1Id);
        $import = new SiswaImport($rayonId);

        Excel::import($import, $request->file('file')); // ValidationException otomatis kembali ke form

        ActivityLog::record('impor_siswa', null, ['jumlah' => $import->imported]);

        return redirect()->route($this->panel().'.siswa.index')
            ->with('success', "{$import->imported} siswa berhasil diimpor. Password awal: ".config('sukasari.default_password'));
    }

    // Unduh file template Excel kosong sebagai panduan format impor siswa
    public function template(): BinaryFileResponse
    {
        return Excel::download(new SiswaTemplateExport, 'template-impor-siswa.xlsx');
    }

    // ------------------------------------------------------------------
    private function baseQuery(Request $request): Builder
    {
        $query = User::siswa();
        $user = $request->user();

        if (! $user->isAdmin()) {
            return $user->rayon_id ? $query->where('rayon_id', $user->rayon_id) : $query->whereRaw('1 = 0');
        }

        return $query->when($request->filled('rayon_id'), fn ($q) => $q->where('rayon_id', $request->integer('rayon_id')));
    }

    private function filters(Request $request): array
    {
        return $request->only(['rombel_id', 'jurusan_id', 'tingkat', 'angkatan', 'status']);
    }

    private function formData(Request $request, User $siswa): array
    {
        return [
            'panel' => $this->panel(),
            'siswa' => $siswa,
            'rombels' => Rombel::with('jurusan')->orderBy('nama')->get(),
            'rayons' => $request->user()->isAdmin() ? Rayon::orderBy('name')->get() : collect(),
        ];
    }
}

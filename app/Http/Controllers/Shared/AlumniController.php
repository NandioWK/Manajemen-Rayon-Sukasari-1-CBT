<?php

namespace App\Http\Controllers\Shared;

use App\Enums\StatusAlumni;
use App\Exports\AlumniExport;
use App\Http\Controllers\Concerns\ResolvesPanel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\AlumniRequest;
use App\Models\ActivityLog;
use App\Models\Alumni;
use App\Models\Jurusan;
use App\Models\Rayon;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Yajra\DataTables\Facades\DataTables;

// Controller pengelolaan data alumni, tracer study, ekspor Excel/PDF, dan proses kelulusan massal kelas 12
class AlumniController extends Controller
{
    use ResolvesPanel;

    // Tampilkan daftar alumni, statistik sebaran (kerja/kuliah/wirausaha), dan daftar siswa kelas 12 siap lulus
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Alumni::class);

        $stats = [
            'total' => Alumni::count(),
            'kerja' => Alumni::where('status', StatusAlumni::Kerja->value)->count(),
            'kuliah' => Alumni::where('status', StatusAlumni::Kuliah->value)->count(),
            'wirausaha' => Alumni::where('status', StatusAlumni::Wirausaha->value)->count(),
            'belum' => Alumni::where('status', StatusAlumni::Belum->value)->count(),
            'mentor' => Alumni::where('is_mentor', true)->count(),
        ];

        // Siswa kelas 12 aktif Rayon Sukasari 1 yang siap diluluskan
        $sukasari1 = Rayon::where('name', 'Sukasari 1')->first();
        $calonAlumni = User::with('rombel.jurusan')
            ->siswa()
            ->active()
            ->when($sukasari1, fn ($q) => $q->where('rayon_id', $sukasari1->id))
            ->whereHas('rombel', fn ($q) => $q->where('tingkat', 12))
            ->orderBy('name')
            ->get();

        $angkatans = Alumni::select('angkatan_lulus')
            ->distinct()
            ->orderByDesc('angkatan_lulus')
            ->pluck('angkatan_lulus')
            ->all();

        if (empty($angkatans)) {
            $angkatans = [now()->year, now()->year - 1, now()->year - 2];
        }

        return view('manage.alumni.index', [
            'panel' => $this->panel(),
            'stats' => $stats,
            'calonAlumni' => $calonAlumni,
            'jurusans' => Jurusan::orderBy('nama')->get(),
            'angkatans' => $angkatans,
            'statuses' => StatusAlumni::cases(),
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Alumni::class);

        $query = $this->filteredQuery($request);

        return DataTables::eloquent($query)
            ->filter(function ($q) use ($request) {
                $s = trim((string) $request->input('search.value'));
                if ($s !== '') {
                    $q->where(fn ($w) => $w->where('nama', 'like', "%{$s}%")
                        ->orWhere('instansi', 'like', "%{$s}%")
                        ->orWhere('posisi', 'like', "%{$s}%")
                        ->orWhere('kota', 'like', "%{$s}%")
                        ->orWhere('topik_mentoring', 'like', "%{$s}%"));
                }
            })
            ->editColumn('nama', function (Alumni $a) {
                $initial = $a->initials;
                $sub = e($a->instansi ?? ($a->kota ? 'Kota ' . $a->kota : 'Alumni Sukasari 1'));
                if ($a->posisi) {
                    $sub .= ' · ' . e($a->posisi);
                }
                $mentorBadge = $a->is_mentor
                    ? '<span class="ml-1.5 inline-flex items-center rounded-md bg-emerald-50 px-1.5 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">Mentor</span>'
                    : '';

                return '<div class="flex items-center gap-3">
                    <div class="grid size-9 shrink-0 place-items-center rounded-xl bg-teal-100 font-bold text-teal-800 text-sm dark:bg-teal-950 dark:text-teal-300">' . $initial . '</div>
                    <div class="min-w-0">
                        <span class="block truncate font-semibold text-slate-900 dark:text-white">' . e($a->nama) . $mentorBadge . '</span>
                        <span class="block truncate text-xs text-slate-500">' . $sub . '</span>
                    </div>
                </div>';
            })
            ->addColumn('angkatan', fn (Alumni $a) => '<span class="inline-flex rounded-md bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">Lulus ' . $a->angkatan_lulus . '</span>')
            ->addColumn('jurusan_nama', fn (Alumni $a) => $a->jurusan ? '<span class="font-medium">' . e($a->jurusan->kode) . '</span>' : '—')
            ->editColumn('status', function (Alumni $a) {
                $statusEnum = $a->status_enum;
                $cls = $statusEnum?->badgeClass() ?? 'bg-slate-100 text-slate-700';
                $lbl = $statusEnum?->label() ?? ucfirst((string) ($a->status ?? 'belum'));

                return '<span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold ' . $cls . '">' . e($lbl) . '</span>';
            })
            ->addColumn('instansi_info', function (Alumni $a) {
                $info = e($a->instansi ?? '—');
                if ($a->kota) {
                    $info .= ' <span class="text-xs text-slate-400">(' . e($a->kota) . ')</span>';
                }

                return $info;
            })
            ->addColumn('aksi', function (Alumni $a) {
                $a->ensureTracerToken();

                return view('manage.alumni._actions', ['a' => $a, 'panel' => $this->panel()])->render();
            })
            ->rawColumns(['nama', 'angkatan', 'jurusan_nama', 'status', 'instansi_info', 'aksi'])
            ->toJson();
    }

    // Ekspor data alumni sesuai filter aktif ke file Excel (.xlsx)
    public function export(Request $request): BinaryFileResponse
    {
        $this->authorize('viewAny', Alumni::class);

        $alumnis = $this->filteredQuery($request)
            ->orderByDesc('angkatan_lulus')
            ->orderBy('nama')
            ->get();

        return Excel::download(new AlumniExport($alumnis), 'tracer-study-alumni-sukasari1-' . now()->format('Y-m-d') . '.xlsx');
    }

    // Cetak laporan rekap tracer study alumni dalam format PDF landscape
    public function pdf(Request $request)
    {
        $this->authorize('viewAny', Alumni::class);

        $rayon = Rayon::with('guru')->where('name', 'Sukasari 1')->first() ?? Rayon::with('guru')->first();
        $alumnis = $this->filteredQuery($request)
            ->orderByDesc('angkatan_lulus')
            ->orderBy('nama')
            ->get();

        $stats = [
            'total' => $alumnis->count(),
            'kerja' => $alumnis->where('status', StatusAlumni::Kerja)->count(),
            'kuliah' => $alumnis->where('status', StatusAlumni::Kuliah)->count(),
            'wirausaha' => $alumnis->where('status', StatusAlumni::Wirausaha)->count(),
            'mentor' => $alumnis->where('is_mentor', true)->count(),
        ];

        return Pdf::loadView('pdf.alumni-rekap', compact('rayon', 'alumnis', 'stats'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-alumni-sukasari1-' . now()->format('Y-m-d') . '.pdf');
    }

    // Tampilkan form tambah data alumni manual
    public function create(): View
    {
        $this->authorize('create', Alumni::class);

        return view('manage.alumni.form', [
            'panel' => $this->panel(),
            'alumni' => new Alumni([
                'angkatan_lulus' => now()->year,
                'status' => StatusAlumni::Kerja,
            ]),
            'jurusans' => Jurusan::orderBy('nama')->get(),
            'statuses' => StatusAlumni::cases(),
        ]);
    }

    // Simpan data alumni baru beserta tracer_token acak 32 karakter untuk link update mandiri
    public function store(AlumniRequest $request): RedirectResponse
    {
        $this->authorize('create', Alumni::class);

        $sukasari1 = Rayon::where('name', 'Sukasari 1')->first();
        $data = $request->validated();
        $data['rayon_id'] = $sukasari1?->id ?? 1;
        $data['is_mentor'] = $request->boolean('is_mentor');
        $data['tracer_token'] = Str::random(32);

        $alumni = Alumni::create($data);
        ActivityLog::record('tambah_alumni', $alumni, ['nama' => $alumni->nama]);

        return redirect()->route($this->panel() . '.alumni.index')
            ->with('success', "Data alumni {$alumni->nama} berhasil disimpan.");
    }

    // Tampilkan form edit data alumni
    public function edit(Alumni $alumni): View
    {
        $this->authorize('update', $alumni);

        return view('manage.alumni.form', [
            'panel' => $this->panel(),
            'alumni' => $alumni,
            'jurusans' => Jurusan::orderBy('nama')->get(),
            'statuses' => StatusAlumni::cases(),
        ]);
    }

    // Perbarui data alumni (kosongkan topik_mentoring otomatis jika bukan mentor)
    public function update(AlumniRequest $request, Alumni $alumni): RedirectResponse
    {
        $this->authorize('update', $alumni);

        $data = $request->validated();
        $data['is_mentor'] = $request->boolean('is_mentor');
        if (! $data['is_mentor']) {
            $data['topik_mentoring'] = null;
        }

        $alumni->update($data);
        ActivityLog::record('ubah_alumni', $alumni, ['nama' => $alumni->nama]);

        return redirect()->route($this->panel() . '.alumni.index')
            ->with('success', "Data alumni {$alumni->nama} berhasil diperbarui.");
    }

    // Hapus data alumni dari direktori dan catat ke ActivityLog
    public function destroy(Alumni $alumni): RedirectResponse
    {
        $this->authorize('delete', $alumni);

        $nama = $alumni->nama;
        $alumni->delete();
        ActivityLog::record('hapus_alumni', null, ['nama' => $nama]);

        return redirect()->route($this->panel() . '.alumni.index')
            ->with('success', "Alumni {$nama} berhasil dihapus.");
    }

    // Luluskan siswa kelas 12 secara massal dalam DB::transaction:
    // salin data siswa ke tabel alumnis, buat tracer_token unik, dan nonaktifkan akun siswa bila dicentang
    public function graduate(Request $request): RedirectResponse
    {
        $this->authorize('create', Alumni::class);

        $validated = $request->validate([
            'siswa_ids' => ['required', 'array', 'min:1'],
            'siswa_ids.*' => ['exists:users,id'],
            'angkatan_lulus' => ['required', 'integer', 'between:2000,' . (now()->year + 1)],
            'nonaktifkan_akun' => ['nullable', 'boolean'],
        ]);

        $sukasari1 = Rayon::where('name', 'Sukasari 1')->first();
        $sukasari1Id = $sukasari1?->id ?? 1;
        $count = 0;

        DB::transaction(function () use ($validated, $sukasari1Id, &$count) {
            $siswas = User::with('rombel')->whereIn('id', $validated['siswa_ids'])->get();

            foreach ($siswas as $siswa) {
                Alumni::updateOrCreate(
                    ['user_id' => $siswa->id],
                    [
                        'rayon_id' => $sukasari1Id,
                        'nama' => $siswa->name,
                        'angkatan_lulus' => $validated['angkatan_lulus'],
                        'jurusan_id' => $siswa->rombel?->jurusan_id,
                        'status' => StatusAlumni::Belum->value,
                        'kontak' => $siswa->phone ?? $siswa->email,
                        'tracer_token' => Str::random(32),
                    ]
                );

                if (! empty($validated['nonaktifkan_akun'])) {
                    $siswa->update(['is_active' => false]);
                }

                $count++;
            }

            ActivityLog::record('kelulusan_siswa', null, [
                'jumlah' => $count,
                'angkatan_lulus' => $validated['angkatan_lulus'],
            ]);
        });

        return redirect()->route($this->panel() . '.alumni.index')
            ->with('success', "{$count} siswa kelas 12 berhasil diluluskan menjadi Alumni Rayon Sukasari 1.");
    }

    private function filteredQuery(Request $request)
    {
        return Alumni::with('jurusan')
            ->when($request->filled('angkatan'), fn ($q) => $q->where('angkatan_lulus', $request->integer('angkatan')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('jurusan_id'), fn ($q) => $q->where('jurusan_id', $request->integer('jurusan_id')))
            ->when($request->boolean('mentor'), fn ($q) => $q->where('is_mentor', true));
    }
}

<?php

namespace App\Http\Controllers\Shared;

use App\Enums\PoinType;
use App\Http\Controllers\Concerns\ResolvesPanel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\PoinRequest;
use App\Models\ActivityLog;
use App\Models\KategoriPelanggaran;
use App\Models\PoinKedisiplinan;
use App\Models\Rombel;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

// Controller pencatatan poin pelanggaran dan apresiasi siswa (Admin & Guru Pembimbing)
// Menggunakan PoinService agar total_poin siswa otomatis berubah dan opsional membuat link WhatsApp ke wali murid
class PoinKedisiplinanController extends Controller
{
    use ResolvesPanel;

    // Tampilkan ringkasan jumlah catatan poin, apresiasi, pelanggaran, dan tabel DataTables
    public function index(Request $request): View
    {
        $this->authorize('viewAny', PoinKedisiplinan::class);

        $stats = [
            'total_records'    => PoinKedisiplinan::count(),
            'total_apresiasi'  => PoinKedisiplinan::where('type', PoinType::Prestasi)->count(),
            'total_pelanggaran' => PoinKedisiplinan::where('type', PoinType::Pelanggaran)->count(),
            'siswa_bermasalah' => PoinKedisiplinan::where('type', PoinType::Pelanggaran)
                ->select('user_id')->distinct()->count(),
        ];

        return view('manage.poin.index', [
            'panel'      => $this->panel(),
            'stats'      => $stats,
            'siswaList'  => User::siswa()->active()->orderBy('name')->get(['id', 'name', 'nis']),
            'kategoris'  => KategoriPelanggaran::orderBy('nama')->get(),
            'rombels'    => Rombel::with('jurusan')->orderBy('tingkat')->get(),
            'types'      => PoinType::cases(),
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $this->authorize('viewAny', PoinKedisiplinan::class);

        $query = PoinKedisiplinan::with(['user.rombel.jurusan', 'kategori', 'creator'])
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->input('type')))
            ->when($request->filled('user_id'), fn ($q) => $q->where('user_id', $request->integer('user_id')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->input('to')));

        return DataTables::eloquent($query)
            ->filter(function ($q) use ($request) {
                $s = trim((string) $request->input('search.value'));
                if ($s !== '') {
                    $q->where(fn ($w) => $w->where('title', 'like', "%{$s}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%")));
                }
            })
            ->editColumn('user_id', function (PoinKedisiplinan $p) {
                $initial = strtoupper(substr($p->user?->name ?? '?', 0, 1));
                $sub     = e($p->user?->rombel?->nama ?? 'Tanpa Rombel');
                return '<div class="flex items-center gap-2">
                    <div class="grid size-8 shrink-0 place-items-center rounded-lg bg-teal-100 font-bold text-teal-800 text-xs dark:bg-teal-950 dark:text-teal-300">' . $initial . '</div>
                    <div>
                        <span class="block font-semibold text-slate-900 dark:text-white">' . e($p->user?->name ?? '—') . '</span>
                        <span class="block text-xs text-slate-500">' . $sub . '</span>
                    </div>
                </div>';
            })
            ->editColumn('type', function (PoinKedisiplinan $p) {
                $isApresiasi = $p->type === PoinType::Prestasi;
                $cls  = $isApresiasi ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300';
                $lbl  = $isApresiasi ? 'Apresiasi' : 'Pelanggaran';
                return '<span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold ' . $cls . '">' . $lbl . '</span>';
            })
            ->editColumn('point_value', function (PoinKedisiplinan $p) {
                $isApresiasi = $p->type === PoinType::Prestasi || $p->point_value > 0;
                $cls  = $isApresiasi ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400';
                $sign = $isApresiasi ? '+' : '-';
                return '<span class="font-mono font-bold ' . $cls . '">' . $sign . abs($p->point_value) . ' poin</span>';
            })
            ->editColumn('created_at', fn (PoinKedisiplinan $p) => $p->created_at->translatedFormat('d M Y'))
            ->addColumn('kategori_nama', fn (PoinKedisiplinan $p) => e($p->kategori?->nama ?? '—'))
            ->addColumn('pembuat', fn (PoinKedisiplinan $p) => e($p->creator?->name ?? '—'))
            ->addColumn('aksi', fn (PoinKedisiplinan $p) => view('manage.poin._actions', ['poin' => $p, 'panel' => $this->panel()])->render())
            ->rawColumns(['user_id', 'type', 'point_value', 'aksi'])
            ->toJson();
    }

    // Tampilkan form tambah catatan poin baru
    public function create(): View
    {
        $this->authorize('create', PoinKedisiplinan::class);

        return view('manage.poin.form', [
            'panel'     => $this->panel(),
            'poin'      => new PoinKedisiplinan(['type' => PoinType::Pelanggaran, 'point_value' => 5]),
            'siswaList' => User::siswa()->active()->orderBy('name')->get(['id', 'name', 'nis']),
            'kategoris' => KategoriPelanggaran::orderBy('nama')->get(),
            'types'     => PoinType::cases(),
        ]);
    }

    // Simpan catatan poin lewat PoinService (update total_poin & notifikasi), lalu siapkan link WA orang tua jika dicentang
    public function store(PoinRequest $request): RedirectResponse
    {
        $this->authorize('create', PoinKedisiplinan::class);

        $data = $request->validated();
        $siswa = User::findOrFail($data['user_id']);
        $kategori = !empty($data['kategori_pelanggaran_id']) ? KategoriPelanggaran::find($data['kategori_pelanggaran_id']) : null;

        // Pastikan nilai poin bertanda negatif jika jenisnya pelanggaran
        $pointVal = (int) $data['point_value'];
        if ($data['type'] === PoinType::Pelanggaran->value && $pointVal > 0) {
            $pointVal = -$pointVal;
        }

        $description = $data['description'] ?? $data['title'];

        $poin = app(\App\Services\PoinService::class)->record(
            siswa: $siswa,
            title: $data['title'],
            description: $description,
            point: $pointVal,
            kategori: $kategori,
            by: $request->user(),
            sendWa: (bool) ($data['send_wa'] ?? false)
        );

        ActivityLog::record('tambah_poin', $poin, [
            'siswa'  => $siswa->name,
            'type'   => $poin->type->value,
            'nilai'  => $poin->point_value,
        ]);

        $redirect = redirect()->route($this->panel() . '.poin.index')
            ->with('success', 'Catatan poin kedisiplinan berhasil disimpan.');

        if ($request->boolean('send_wa')) {
            $waUrl = app(\App\Services\WhatsAppNotifier::class)->buildParentNotificationUrl(
                $siswa,
                $poin->title,
                $poin->point_value,
                $description
            );
            $redirect->with('wa_link', $waUrl);
        }

        return $redirect;
    }

    // Tampilkan form edit catatan poin terpilih
    public function edit(PoinKedisiplinan $poin): View
    {
        $this->authorize('update', $poin);

        return view('manage.poin.form', [
            'panel'     => $this->panel(),
            'poin'      => $poin,
            'siswaList' => User::siswa()->active()->orderBy('name')->get(['id', 'name', 'nis']),
            'kategoris' => KategoriPelanggaran::orderBy('nama')->get(),
            'types'     => PoinType::cases(),
        ]);
    }

    // Perbarui catatan poin dan sesuaikan selisih total_poin siswa melalui PoinService
    public function update(PoinRequest $request, PoinKedisiplinan $poin): RedirectResponse
    {
        $this->authorize('update', $poin);

        $poin = app(\App\Services\PoinService::class)->update($poin, $request->validated());
        ActivityLog::record('ubah_poin', $poin, ['siswa' => $poin->user?->name]);

        return redirect()->route($this->panel() . '.poin.index')
            ->with('success', 'Catatan poin berhasil diperbarui.');
    }

    // Hapus catatan poin dan kembalikan nilai total_poin siswa melalui PoinService
    public function destroy(PoinKedisiplinan $poin): RedirectResponse
    {
        $this->authorize('delete', $poin);

        $title = $poin->title;
        app(\App\Services\PoinService::class)->delete($poin);
        ActivityLog::record('hapus_poin', null, ['title' => $title]);

        return redirect()->route($this->panel() . '.poin.index')
            ->with('success', 'Catatan poin berhasil dihapus.');
    }
}


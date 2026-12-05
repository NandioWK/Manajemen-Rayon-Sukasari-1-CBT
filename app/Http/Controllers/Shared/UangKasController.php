<?php

namespace App\Http\Controllers\Shared;

use App\Enums\KasType;
use App\Http\Controllers\Concerns\ResolvesPanel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\UangKasRequest;
use App\Models\ActivityLog;
use App\Models\KategoriKas;
use App\Models\Rayon;
use App\Models\UangKas;
use App\Models\User;
use App\Services\KasService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

// Controller kelola transaksi uang kas rayon (Admin, Guru, dan Bendahara/Pengurus)
// Semua simpan/ubah/hapus didelegasikan ke KasService supaya saldo_kas di tabel rayons selalu sinkron
class UangKasController extends Controller
{
    use ResolvesPanel;

    public function __construct(private readonly KasService $kasService) {}

    // Tampilkan ringkasan total masuk, total keluar, saldo kas, serta tabel riwayat transaksi
    public function index(Request $request): View
    {
        $this->authorize('viewAny', UangKas::class);
        $this->ensureCanViewPanel($request);

        $rayon       = Rayon::first();
        $totalMasuk  = UangKas::where('type', KasType::Masuk)->sum('amount');
        $totalKeluar = UangKas::where('type', KasType::Keluar)->sum('amount');
        $saldo       = $totalMasuk - $totalKeluar;

        $stats = [
            'saldo'        => $saldo,
            'total_masuk'  => $totalMasuk,
            'total_keluar' => $totalKeluar,
            'transaksi'    => UangKas::count(),
        ];

        return view('manage.kas.index', [
            'panel'      => $this->panel(),
            'stats'      => $stats,
            'rayon'      => $rayon,
            'kategoris'  => KategoriKas::orderBy('nama')->get(),
            'types'      => KasType::cases(),
            'siswaList'  => User::siswa()->active()->orderBy('name')->get(['id', 'name', 'nis']),
        ]);
    }

    // Endpoint DataTables daftar transaksi kas dengan filter tipe (masuk/keluar), kategori, dan tanggal
    public function data(Request $request): JsonResponse
    {
        $this->authorize('viewAny', UangKas::class);
        $this->ensureCanViewPanel($request);

        $query = UangKas::with(['kategori', 'creator'])
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->input('type')))
            ->when($request->filled('kategori_kas_id'), fn ($q) => $q->where('kategori_kas_id', $request->integer('kategori_kas_id')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('date', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('date', '<=', $request->input('to')));

        return DataTables::eloquent($query)
            ->filter(function ($q) use ($request) {
                $s = trim((string) $request->input('search.value'));
                if ($s !== '') {
                    $q->where(fn ($w) => $w->where('description', 'like', "%{$s}%"));
                }
            })
            ->editColumn('date', fn (UangKas $k) => $k->date->translatedFormat('d M Y'))
            ->editColumn('type', function (UangKas $k) {
                $isIn = $k->type === KasType::Masuk;
                $cls  = $isIn ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300';
                $icon = $isIn ? '↑' : '↓';
                return '<span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-bold ' . $cls . '">' . $icon . ' ' . ucfirst($k->type->value) . '</span>';
            })
            ->editColumn('amount', function (UangKas $k) {
                $isIn = $k->type === KasType::Masuk;
                $cls  = $isIn ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400';
                $sign = $isIn ? '+' : '-';
                return '<span class="font-mono font-semibold ' . $cls . '">' . $sign . 'Rp ' . number_format($k->amount, 0, ',', '.') . '</span>';
            })
            ->addColumn('kategori_nama', fn (UangKas $k) => e($k->kategori?->nama ?? '—'))
            ->addColumn('pembuat', fn (UangKas $k) => e($k->creator?->name ?? '—'))
            ->addColumn('aksi', fn (UangKas $k) => view('manage.kas._actions', ['kas' => $k, 'panel' => $this->panel()])->render())
            ->rawColumns(['type', 'amount', 'aksi'])
            ->toJson();
    }

    // Tampilkan form catat transaksi kas baru
    public function create(): View
    {
        $this->authorize('create', UangKas::class);

        return view('manage.kas.form', [
            'panel'     => $this->panel(),
            'kas'       => new UangKas(['date' => now()->toDateString(), 'type' => KasType::Masuk]),
            'kategoris' => KategoriKas::orderBy('nama')->get(),
            'types'     => KasType::cases(),
            'siswaList' => User::siswa()->active()->orderBy('name')->get(['id', 'name', 'nis']),
        ]);
    }

    // Simpan transaksi kas lewat KasService (otomatis hitung ulang rayons.saldo_kas dalam transaksi DB)
    public function store(UangKasRequest $request): RedirectResponse
    {
        $this->authorize('create', UangKas::class);

        $data = $request->validated();
        $data['rayon_id'] = Rayon::where('name', 'Sukasari 1')->value('id') ?? Rayon::first()?->id ?? 1;

        $kas = $this->kasService->record($data, $request->file('proof_file'), $request->user());
        ActivityLog::record('tambah_kas', $kas, ['amount' => $kas->amount, 'type' => $kas->type->value]);

        return redirect()->route($this->panel() . '.kas.index')
            ->with('success', 'Transaksi kas berhasil dicatat.');
    }

    // Tampilkan form edit transaksi kas terpilih
    public function edit(UangKas $kas): View
    {
        $this->authorize('update', $kas);

        return view('manage.kas.form', [
            'panel'     => $this->panel(),
            'kas'       => $kas,
            'kategoris' => KategoriKas::orderBy('nama')->get(),
            'types'     => KasType::cases(),
            'siswaList' => User::siswa()->active()->orderBy('name')->get(['id', 'name', 'nis']),
        ]);
    }

    // Perbarui transaksi kas dan sinkronkan ulang saldo kas rayon lewat KasService
    public function update(UangKasRequest $request, UangKas $kas): RedirectResponse
    {
        $this->authorize('update', $kas);

        $kas = $this->kasService->update($kas, $request->validated(), $request->file('proof_file'));
        ActivityLog::record('ubah_kas', $kas, ['amount' => $kas->amount]);

        return redirect()->route($this->panel() . '.kas.index')
            ->with('success', 'Transaksi kas berhasil diperbarui.');
    }

    // Hapus transaksi kas beserta bukti struknya dan hitung ulang saldo kas rayon
    public function destroy(UangKas $kas): RedirectResponse
    {
        $this->authorize('delete', $kas);

        $desc = $kas->description;
        $this->kasService->delete($kas);
        ActivityLog::record('hapus_kas', null, ['description' => $desc]);

        return redirect()->route($this->panel() . '.kas.index')
            ->with('success', 'Transaksi kas berhasil dihapus.');
    }

    private function ensureCanViewPanel(Request $request): void
    {
        if ($this->panel() !== 'pengurus') {
            return;
        }

        $user = $request->user();
        abort_unless($user->canPengurus('kas.view') || $user->canPengurus('kas.manage'), 403);
    }
}


<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\MasterDataRequest;
use App\Models\ActivityLog;
use App\Models\Jurusan;
use App\Models\Rayon;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

// Controller CRUD dinamis untuk semua data master (jurusan, rombel, area piket, kategori pelanggaran, kategori kas)
// Struktur kolom, validasi, dan model tiap master dibaca otomatis dari file config/master.php
class MasterDataController extends Controller
{
    // Tampilkan halaman ringkasan semua jenis data master beserta jumlah datanya
    public function index(): View
    {
        $entities = collect(config('master'))->map(fn ($cfg, $key) => [
            'key' => $key,
            'label' => $cfg['label'],
            'icon' => $cfg['icon'],
            'description' => $cfg['description'],
            'count' => $cfg['model']::count(),
        ]);

        return view('admin.master.index', compact('entities'));
    }

    // Tampilkan halaman tabel dan modal CRUD untuk satu entitas master terpilih
    public function entity(string $entity): View
    {
        $cfg = $this->cfg($entity);

        return view('admin.master.entity', [
            'entity' => $entity,
            'cfg' => $cfg,
            'options' => $this->options($cfg),
        ]);
    }

    // Endpoint JSON DataTables server-side untuk entitas master yang diminta
    public function data(Request $request, string $entity): JsonResponse
    {
        $cfg = $this->cfg($entity);
        $query = $cfg['model']::query()->with($cfg['with'] ?? []);

        $dt = DataTables::eloquent($query)
            ->filter(function ($q) use ($request, $cfg) {
                $s = trim((string) $request->input('search.value'));
                if ($s !== '') {
                    $q->where(function ($w) use ($cfg, $s) {
                        foreach ($cfg['search'] as $col) {
                            $w->orWhere($col, 'like', "%{$s}%");
                        }
                    });
                }
            })
            ->addColumn('aksi', fn ($row) => view('admin.master._actions', [
                'row' => $row,
                'entity' => $entity,
                'cfg' => $cfg,
            ])->render());

        $raw = ['aksi'];

        foreach ($cfg['columns'] as $col) {
            if (isset($col['path'])) {
                $dt->addColumn($col['data'], fn ($row) => data_get($row, $col['path']) ?? '—');
            }
        }

        if ($entity === 'jurusan') {
            $dt->addColumn('warna_html', fn ($row) => '<span class="inline-flex items-center gap-2"><span class="size-4 rounded-full border border-slate-200" style="background:'
                .e($row->warna).'"></span><code class="text-xs">'.e($row->warna).'</code></span>');
            $raw[] = 'warna_html';
        }

        if ($entity === 'rayon') {
            $dt->editColumn('saldo_kas', fn ($row) => 'Rp '.number_format($row->saldo_kas, 0, ',', '.'));
        }

        return $dt->rawColumns($raw)->toJson();
    }

    // Simpan data master baru sesuai konfigurasi entitas di config/master.php
    public function store(MasterDataRequest $request, string $entity): RedirectResponse
    {
        $cfg = $this->cfg($entity);
        $data = $request->validated();

        if ($entity === 'area-piket' && empty($data['rayon_id'])) {
            $data['rayon_id'] = Rayon::where('name', 'Sukasari 1')->value('id') ?? Rayon::value('id') ?? 1;
        }

        $record = $cfg['model']::create($data);

        $this->afterSave($entity, $record);
        ActivityLog::record("tambah_{$entity}", $record);

        return redirect()->route('admin.master.entity', $entity)->with('success', "{$cfg['label']} berhasil ditambahkan.");
    }

    // Perbarui data master berdasarkan entitas dan ID-nya
    public function update(MasterDataRequest $request, string $entity, int $id): RedirectResponse
    {
        $cfg = $this->cfg($entity);
        $record = $cfg['model']::findOrFail($id);
        $record->update($request->validated());

        $this->afterSave($entity, $record);
        ActivityLog::record("ubah_{$entity}", $record);

        return redirect()->route('admin.master.entity', $entity)->with('success', "{$cfg['label']} berhasil diperbarui.");
    }

    // Hapus data master; jika masih terpakai foreign key tabel lain, tangkap QueryException dan tampilkan pesan aman
    public function destroy(string $entity, int $id): RedirectResponse
    {
        $cfg = $this->cfg($entity);
        $record = $cfg['model']::findOrFail($id);

        try {
            $record->delete();
        } catch (QueryException $e) {
            return back()->with('error', "{$cfg['label']} tidak bisa dihapus karena masih dipakai data lain.");
        }

        ActivityLog::record("hapus_{$entity}", null, ['id' => $id]);

        return redirect()->route('admin.master.entity', $entity)->with('success', "{$cfg['label']} berhasil dihapus.");
    }

    // ------------------------------------------------------------------

    private function cfg(string $entity): array
    {
        $cfg = config("master.{$entity}");
        abort_unless($cfg, 404);

        return $cfg;
    }

    /** Opsi untuk field select. */
    private function options(array $cfg): array
    {
        $result = [];

        foreach ($cfg['fields'] as $f) {
            if (($f['type'] ?? null) !== 'select') {
                continue;
            }

            $src = $f['options'];
            $result[$f['name']] = isset($src['static'])
                ? $src['static']
                : match ($src['source']) {
                    'gurus' => User::where('role', UserRole::Guru->value)->orderBy('name')->pluck('name', 'id')->all(),
                    'jurusans' => Jurusan::orderBy('nama')->pluck('nama', 'id')->all(),
                    'rayons' => Rayon::orderBy('name')->pluck('name', 'id')->all(),
                    default => [],
                };
        }

        return $result;
    }

    /** Saat guru dipasang pada rayon, sinkronkan users.rayon_id guru tersebut. */
    private function afterSave(string $entity, $record): void
    {
        if ($entity === 'rayon' && $record->guru_id) {
            User::whereKey($record->guru_id)->update(['rayon_id' => $record->id]);
        }
    }
}

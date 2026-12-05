<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Concerns\ResolvesPanel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\PengumumanRequest;
use App\Models\ActivityLog;
use App\Models\Notifikasi;
use App\Models\Pengumuman;
use App\Models\Rayon;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

// Controller pengumuman rayon: Admin/Guru/Pengurus membuat pengumuman, siswa membaca dalam bentuk feed
// Saat pengumuman baru disimpan, sistem otomatis mengirim notifikasi massal ke seluruh anggota aktif rayon
class PengumumanController extends Controller
{
    use ResolvesPanel;

    // Tampilkan feed pengumuman untuk siswa atau tabel manajemen untuk Admin/Guru/Pengurus
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Pengumuman::class);

        // Siswa (non-pengurus): tampilan baca berupa daftar kartu
        if ($this->panel() === 'siswa') {
            return view('pengumuman.feed', [
                'items' => Pengumuman::with('author')->aktif()
                    ->orderByDesc('is_pinned')->latest('published_at')->paginate(10),
            ]);
        }

        if ($this->panel() === 'pengurus') {
            abort_unless($request->user()->canPengurus('pengumuman'), 403);
        }

        return view('manage.pengumuman.index', ['panel' => $this->panel()]);
    }

    public function data(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Pengumuman::class);

        $panel = $this->panel();
        if ($panel === 'pengurus') {
            abort_unless($request->user()->canPengurus('pengumuman'), 403);
        }
        $query = Pengumuman::with(['author', 'rayon'])
            ->when($request->filled('priority'), fn ($q) => $q->where('priority', $request->input('priority')));

        return DataTables::eloquent($query)
            ->filter(function ($q) use ($request) {
                $s = trim((string) $request->input('search.value'));
                if ($s !== '') {
                    $q->where('title', 'like', "%{$s}%");
                }
            })
            ->editColumn('title', fn (Pengumuman $p) => '<a href="'.e(route('pengumuman.show', $p)).'" class="font-semibold hover:underline">'
                .($p->is_pinned ? '📌 ' : '').e($p->title).'</a>')
            ->editColumn('priority', fn (Pengumuman $p) => '<span class="rounded-full px-2.5 py-0.5 text-xs font-bold '
                .['biasa' => 'bg-slate-100 text-slate-600', 'penting' => 'bg-amber-100 text-amber-700', 'darurat' => 'bg-red-100 text-red-700'][$p->priority->value]
                .'">'.e(ucfirst($p->priority->value)).'</span>')
            ->addColumn('rayon_nama', fn (Pengumuman $p) => $p->rayon?->name ?? '—')
            ->addColumn('penulis', fn (Pengumuman $p) => $p->author?->name ?? '—')
            ->editColumn('published_at', fn (Pengumuman $p) => $p->published_at?->translatedFormat('d M Y H:i') ?? '—')
            ->addColumn('aksi', fn (Pengumuman $p) => view('manage.pengumuman._actions', ['p' => $p, 'panel' => $panel])->render())
            ->rawColumns(['title', 'priority', 'aksi'])
            ->toJson();
    }

    // Tampilkan halaman detail pengumuman (bisa dibuka semua role dalam rayon yang sama)
    public function show(Pengumuman $pengumuman): View
    {
        $this->authorize('view', $pengumuman);

        return view('pengumuman.show', ['p' => $pengumuman->load('author', 'rayon')]);
    }

    // Tampilkan form buat pengumuman baru
    public function create(Request $request): View
    {
        $this->authorize('create', Pengumuman::class);

        return view('manage.pengumuman.form', $this->formData($request, new Pengumuman(['priority' => 'biasa'])));
    }

    // Simpan pengumuman baru dan kirim notifikasi massal ke seluruh anggota aktif rayon dalam 1 transaksi DB (chunk per 200 baris)
    public function store(PengumumanRequest $request): RedirectResponse
    {
        $this->authorize('create', Pengumuman::class);

        $user = $request->user();
        $data = $request->safe()->except('attachment');
        // Pengurus tidak diizinkan mengirim prioritas darurat (otomatis diturunkan ke penting)
        if (! $user->isAdmin() && ! $user->isGuru() && ($data['priority'] ?? null) === 'darurat') {
            $data['priority'] = 'penting';
        }
        $sukasari1Id = Rayon::where('name', 'Sukasari 1')->value('id') ?? Rayon::value('id') ?? 1;
        $data['rayon_id'] = $user->isAdmin() ? ($data['rayon_id'] ?? $sukasari1Id) : ($user->rayon_id ?? $sukasari1Id);
        $data['user_id'] = $user->id;
        $data['published_at'] = $data['published_at'] ?? now();

        abort_if(! $data['rayon_id'], 422, 'Akun Anda belum terhubung ke rayon.');

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('pengumuman', 'public');
        }

        DB::transaction(function () use ($data, $user, &$pengumuman) {
            $pengumuman = Pengumuman::withoutGlobalScopes()->create($data);

            // Notifikasi untuk semua anggota aktif rayon (kecuali pembuat)
            $rows = User::where('rayon_id', $data['rayon_id'])->where('is_active', true)
                ->where('id', '!=', $user->id)->pluck('id')
                ->map(fn ($id) => [
                    'user_id' => $id,
                    'judul' => ($pengumuman->priority->value === 'darurat' ? '🚨 ' : '').'Pengumuman: '.$pengumuman->title,
                    'pesan' => str($pengumuman->content)->limit(120)->toString(),
                    'link' => route('pengumuman.show', $pengumuman),
                    'created_at' => now(),
                    'updated_at' => now(),
                ])->all();

            foreach (array_chunk($rows, 200) as $chunk) {
                Notifikasi::insert($chunk);
            }
        });

        ActivityLog::record('tambah_pengumuman', $pengumuman);

        return redirect()->route($this->panel().'.pengumuman.index')->with('success', 'Pengumuman terbit dan notifikasi dikirim ke anggota rayon.');
    }

    // Tampilkan form edit pengumuman
    public function edit(Request $request, Pengumuman $pengumuman): View
    {
        $this->authorize('update', $pengumuman);

        return view('manage.pengumuman.form', $this->formData($request, $pengumuman));
    }

    // Simpan perubahan pengumuman dan ganti file lampiran jika diupload ulang
    public function update(PengumumanRequest $request, Pengumuman $pengumuman): RedirectResponse
    {
        $this->authorize('update', $pengumuman);

        $data = $request->safe()->except('attachment');
        if (! $request->user()->isAdmin()) {
            unset($data['rayon_id']);
        }
        if (! $request->user()->isAdmin() && ! $request->user()->isGuru() && ($data['priority'] ?? null) === 'darurat') {
            $data['priority'] = 'penting';
        }

        if ($request->hasFile('attachment')) {
            if ($pengumuman->attachment) {
                Storage::disk('public')->delete($pengumuman->attachment);
            }
            $data['attachment'] = $request->file('attachment')->store('pengumuman', 'public');
        }

        $pengumuman->update($data);
        ActivityLog::record('ubah_pengumuman', $pengumuman);

        return redirect()->route($this->panel().'.pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    // Hapus file lampiran (jika ada) lalu hapus data pengumuman dari database
    public function destroy(Pengumuman $pengumuman): RedirectResponse
    {
        $this->authorize('delete', $pengumuman);

        if ($pengumuman->attachment) {
            Storage::disk('public')->delete($pengumuman->attachment);
        }

        ActivityLog::record('hapus_pengumuman', null, ['title' => $pengumuman->title]);
        $pengumuman->delete();

        return redirect()->route($this->panel().'.pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function formData(Request $request, Pengumuman $pengumuman): array
    {
        return [
            'panel' => $this->panel(),
            'p' => $pengumuman,
            'rayons' => $request->user()->isAdmin() ? Rayon::orderBy('name')->get() : collect(),
        ];
    }
}

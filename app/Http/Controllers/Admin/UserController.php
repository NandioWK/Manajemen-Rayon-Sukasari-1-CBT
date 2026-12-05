<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\UserRequest;
use App\Models\ActivityLog;
use App\Models\Rayon;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

// Controller CRUD manajemen user khusus Admin (admin, guru, siswa): DataTables, tambah, edit, hapus, reset password, toggle aktif
class UserController extends Controller
{
    // Tampilkan halaman daftar user dan filter role/rayon
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        return view('admin.users.index', [
            'role' => $request->input('role'),
            'rayons' => Rayon::orderBy('name')->get(),
        ]);
    }

    // Endpoint JSON server-side untuk Yajra DataTables (mendukung filter role, rayon, status, dan pencarian)
    public function data(Request $request): JsonResponse
    {
        $this->authorize('viewAny', User::class);

        $query = User::with('rayon')
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->input('role')))
            ->when($request->filled('rayon_id'), fn ($q) => $q->where('rayon_id', $request->integer('rayon_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->boolean('status')));

        return DataTables::eloquent($query)
            ->filter(function ($q) use ($request) {
                $s = trim((string) $request->input('search.value'));
                if ($s !== '') {
                    $q->where(fn ($w) => $w->where('name', 'like', "%{$s}%")
                        ->orWhere('username', 'like', "%{$s}%")
                        ->orWhere('email', 'like', "%{$s}%"));
                }
            })
            ->editColumn('name', fn (User $u) => '<div class="flex items-center gap-3"><span class="min-w-0"><span class="block truncate font-semibold">'
                .e($u->name).'</span><span class="block truncate text-xs text-slate-500">'.e($u->email).'</span></span></div>')
            ->editColumn('role', fn (User $u) => '<span class="rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-semibold text-brand-600">'.e($u->role->label()).'</span>')
            ->addColumn('rayon_nama', fn (User $u) => $u->rayon?->name ?? '—')
            ->editColumn('is_active', fn (User $u) => $u->is_active
                ? '<span class="text-xs font-semibold text-success">Aktif</span>'
                : '<span class="text-xs font-semibold text-danger">Nonaktif</span>')
            ->addColumn('aksi', fn (User $u) => view('admin.users._actions', ['u' => $u])->render())
            ->rawColumns(['name', 'role', 'is_active', 'aksi'])
            ->toJson();
    }

    // Tampilkan form tambah akun user baru (default role guru, status aktif)
    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('admin.users.form', ['user' => new User(['is_active' => true, 'role' => 'guru']), 'rayons' => Rayon::orderBy('name')->get()]);
    }

    // Simpan akun baru: kalau role siswa, kolom nis otomatis diisi username; sinkronkan guru_id ke rayon jika guru
    public function store(UserRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $data = $request->validated();
        $data['nis'] = $data['role'] === 'siswa' ? $data['username'] : null;
        if (empty($data['rayon_id'])) {
            $data['rayon_id'] = Rayon::where('name', 'Sukasari 1')->value('id') ?? Rayon::value('id') ?? 1;
        }

        $user = User::create($data);
        $this->sinkronGuruRayon($user);
        ActivityLog::record('tambah_user', $user);

        return redirect()->route('admin.users.index')->with('success', "Akun {$user->name} berhasil dibuat.");
    }

    // Tampilkan form edit data user terpilih
    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        return view('admin.users.form', ['user' => $user, 'rayons' => Rayon::orderBy('name')->get()]);
    }

    // Simpan perubahan user: cegah admin menonaktifkan diri sendiri dan abaikan password jika dikosongkan
    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $data = $request->validated();
        $data['nis'] = $data['role'] === 'siswa' ? $data['username'] : null;
        if (empty($data['rayon_id'])) {
            $data['rayon_id'] = Rayon::where('name', 'Sukasari 1')->value('id') ?? Rayon::value('id') ?? 1;
        }

        // Admin tidak boleh menonaktifkan / menurunkan role dirinya sendiri
        if ($user->id === $request->user()->id) {
            $data['is_active'] = true;
            $data['role'] = 'admin';
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);
        $this->sinkronGuruRayon($user);
        ActivityLog::record('ubah_user', $user);

        return redirect()->route('admin.users.index')->with('success', 'Data akun berhasil diperbarui.');
    }

    // Hapus user (soft delete) dan catat ke log aktivitas
    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        ActivityLog::record('hapus_user', $user, ['username' => $user->username]);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', "Akun {$user->name} berhasil dihapus.");
    }

    // Reset password user kembali ke password default dari config/sukasari.php
    public function resetPassword(User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $user->update(['password' => config('sukasari.default_password')]);
        ActivityLog::record('reset_password', $user);

        return back()->with('success', "Password {$user->name} direset menjadi: ".config('sukasari.default_password'));
    }

    // Ubah status aktif/nonaktif akun (tidak boleh menonaktifkan akun sendiri)
    public function toggle(Request $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);
        abort_if($user->id === $request->user()->id, 422, 'Tidak bisa menonaktifkan akun sendiri.');

        $user->update(['is_active' => ! $user->is_active]);
        ActivityLog::record($user->is_active ? 'aktifkan_user' : 'nonaktifkan_user', $user);

        return back()->with('success', 'Akun '.$user->name.' sekarang '.($user->is_active ? 'aktif.' : 'nonaktif.'));
    }

    /** Guru yang dipasang ke rayon tanpa guru otomatis menjadi guru pembimbing rayon tersebut. */
    private function sinkronGuruRayon(User $user): void
    {
        if ($user->isGuru() && $user->rayon_id) {
            Rayon::whereKey($user->rayon_id)->whereNull('guru_id')->update(['guru_id' => $user->id]);
        }
    }
}

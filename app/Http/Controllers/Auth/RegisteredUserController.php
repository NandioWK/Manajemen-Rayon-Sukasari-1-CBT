<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\ActivityLog;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

// Controller registrasi akun baru (status awal belum aktif sampai diaktifkan guru pembimbing atau admin)
class RegisteredUserController extends Controller
{
    // Tampilkan halaman form registrasi
    public function create(): View
    {
        return view('auth.register');
    }

    // Proses daftar akun baru dalam DB::transaction: buat user non-aktif, catat log, dan kirim notifikasi ke admin/guru
    public function store(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = null;

        DB::transaction(function () use ($data, &$user) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'username' => $data['username'],
                'nis' => $data['role'] === UserRole::Siswa->value ? $data['username'] : null,
                'role' => $data['role'],
                'password' => $data['password'], // di-hash otomatis oleh cast "hashed" (bcrypt)
                'is_active' => false,            // menunggu aktivasi pembimbing / admin
            ]);

            ActivityLog::record('register', $user, ['role' => $data['role']]);

            // Beritahu semua admin ada akun baru
            User::where('role', UserRole::Admin->value)->where('is_active', true)->get()
                ->each(fn (User $admin) => Notifikasi::create([
                    'user_id' => $admin->id,
                    'judul' => 'Akun baru menunggu aktivasi',
                    'pesan' => "{$user->name} ({$user->username}) mendaftar sebagai {$user->role->label()}.",
                    'link' => route('admin.dashboard'),
                ]));

            // Pendaftar siswa juga diberitahukan ke Guru Pembimbing agar bisa langsung diaktifkan
            if ($user->isSiswa()) {
                User::where('role', UserRole::Guru->value)->where('is_active', true)->get()
                    ->each(fn (User $guru) => Notifikasi::create([
                        'user_id' => $guru->id,
                        'judul' => 'Pendaftar siswa baru menunggu aktivasi',
                        'pesan' => "{$user->name} ({$user->username}) mendaftar sebagai Siswa Rayon.",
                        'link' => route('guru.dashboard'),
                    ]));
            }
        });

        return redirect()->route('login')
            ->with('success', 'Berhasil register akun! Akun Anda akan diaktifkan oleh pembimbing atau admin, setelah itu silakan login.');
    }
}

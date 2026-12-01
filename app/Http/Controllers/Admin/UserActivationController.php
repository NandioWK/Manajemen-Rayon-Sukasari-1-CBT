<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ActivateUserRequest;
use App\Models\ActivityLog;
use App\Models\Notifikasi;
use App\Models\Rayon;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

/**
 * Aktivasi akun hasil register (Phase 1).
 * Manajemen user lengkap (CRUD, impor Excel, reset password) dibuat di Phase 2.
 */
class UserActivationController extends Controller
{
    public function activate(ActivateUserRequest $request, User $user): RedirectResponse
    {
        $this->authorize('activate', $user);

        $sukasari1Id = Rayon::where('name', 'Sukasari 1')->value('id') ?? Rayon::value('id') ?? 1;
        $actorLabel = $request->user()->isGuru() ? 'Guru Pembimbing' : 'Admin';
        $targetRayonId = $request->user()->isAdmin()
            ? ($request->validated('rayon_id') ?? $user->rayon_id ?? $sukasari1Id)
            : ($request->user()->rayon_id ?? $user->rayon_id ?? $sukasari1Id);

        DB::transaction(function () use ($user, $targetRayonId, $actorLabel) {
            $user->update([
                'is_active' => true,
                'rayon_id' => $targetRayonId,
            ]);

            Notifikasi::create([
                'user_id' => $user->id,
                'judul' => 'Akun diaktifkan',
                'pesan' => "Akun Anda telah diaktifkan oleh {$actorLabel}. Selamat datang di Sukasari 1 Management!",
                'link' => route('dashboard'),
            ]);

            ActivityLog::record('aktivasi_akun', $user);
        });

        return back()->with('success', "Akun {$user->name} berhasil diaktifkan.");
    }

    public function reject(User $user): RedirectResponse
    {
        $this->authorize('activate', $user);

        abort_if($user->is_active, 422, 'Hanya akun yang belum aktif yang dapat ditolak.');

        ActivityLog::record('tolak_akun', $user, ['username' => $user->username]);
        $user->delete(); // soft delete

        return back()->with('success', "Pendaftaran {$user->name} ditolak.");
    }
}

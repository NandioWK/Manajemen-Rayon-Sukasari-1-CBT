<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

// Middleware untuk memastikan akun user yang sedang login statusnya aktif (is_active = true)
// Kalau akun baru register belum diaktivasi atau dinonaktifkan admin saat sedang login, langsung dipaksa logout
class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Cek jika user sudah login tapi flag is_active bernilai false
        if ($user && ! $user->is_active) {
            // Hapus sesi login dan buat ulang CSRF token biar aman
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['username' => 'Akun Anda belum aktif atau telah dinonaktifkan oleh admin.']);
        }

        // Akun aktif, lanjutkan ke controller tujuan
        return $next($request);
    }
}

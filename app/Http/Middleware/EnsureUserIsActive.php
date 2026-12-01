<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Akun hasil register berstatus "menunggu aktivasi admin" (is_active = false).
 * Jika akun dinonaktifkan saat sesi berjalan, user otomatis dikeluarkan.
 */
class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->is_active) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['username' => 'Akun Anda belum aktif atau telah dinonaktifkan oleh admin.']);
        }

        return $next($request);
    }
}

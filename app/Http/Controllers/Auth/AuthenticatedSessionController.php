<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

// Controller autentikasi untuk proses login dan logout user
class AuthenticatedSessionController extends Controller
{
    // Tampilkan halaman form login
    public function create(): View
    {
        return view('auth.login');
    }

    // Proses login: validasi kredensial di LoginRequest, regenerasi session, catat log, lalu arahkan ke /dashboard
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        ActivityLog::record('login', $request->user());

        // Diarahkan ke dasbor sesuai role
        return redirect()->route('dashboard');
    }

    // Proses logout: catat log, hapus sesi, buat ulang CSRF token, lalu kembali ke halaman login
    public function destroy(Request $request): RedirectResponse
    {
        if ($user = $request->user()) {
            ActivityLog::record('logout', $user);
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah keluar dari sistem.');
    }
}

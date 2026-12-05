<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\PasswordUpdateRequest;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;

// Controller untuk mengubah password user yang sedang login dari halaman profil
class PasswordController extends Controller
{
    public function update(PasswordUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        // Password baru otomatis di-hash oleh cast "hashed" di model User
        $user->update(['password' => $request->validated('password')]);

        ActivityLog::record('ubah_password', $user);

        return redirect()->route('profile.edit')->with('success', 'Password berhasil diubah.');
    }
}

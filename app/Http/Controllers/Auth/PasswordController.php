<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\PasswordUpdateRequest;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;

class PasswordController extends Controller
{
    public function update(PasswordUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        // di-hash otomatis oleh cast "hashed"
        $user->update(['password' => $request->validated('password')]);

        ActivityLog::record('ubah_password', $user);

        return redirect()->route('profile.edit')->with('success', 'Password berhasil diubah.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\ActivityLog;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Controller untuk melihat dan memperbarui profil pribadi user yang sedang login
class ProfileController extends Controller
{
    // Tampilkan form edit profil beserta relasi rayon dan rombel/jurusan
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()->load('rayon', 'rombel.jurusan')]);
    }

    // Simpan perubahan profil: kalau ada foto baru, hapus foto lama lalu kompres lewat ImageService
    public function update(ProfileUpdateRequest $request, ImageService $images): RedirectResponse
    {
        $user = $request->user();
        $data = $request->safe()->except('photo');

        if ($request->hasFile('photo')) {
            $images->delete($user->photo);
            $data['photo'] = $images->storeAvatar($request->file('photo'));
        }

        $user->update($data);

        ActivityLog::record('update_profil', $user);

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}

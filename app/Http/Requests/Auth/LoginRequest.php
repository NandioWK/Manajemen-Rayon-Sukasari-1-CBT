<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Username (NIS/NUPTK) wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ];
    }

    /**
     * Coba autentikasi dengan username + password.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $username = (string) $this->input('username');

        // Username belum terdaftar -> teks merah di bawah input username (sesuai spesifikasi)
        if (! User::where('username', $username)->exists()) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'username' => "This username doesn't exists",
            ]);
        }

        // Password salah -> alert banner merah
        if (! Auth::attempt(['username' => $username, 'password' => $this->input('password')], $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'login' => 'Gagal login, periksa dan coba lagi',
            ]);
        }

        // Akun hasil register menunggu aktivasi admin
        if (! Auth::user()->is_active) {
            Auth::guard('web')->logout();

            throw ValidationException::withMessages([
                'username' => 'Akun Anda masih menunggu aktivasi admin atau telah dinonaktifkan.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /** Rate limit: maksimal 5 percobaan per menit. */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'login' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower((string) $this->input('username')).'|'.$this->ip());
    }
}

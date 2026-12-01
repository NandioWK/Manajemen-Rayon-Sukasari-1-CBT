<?php

namespace App\Http\Requests\Auth;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'username' => ['required', 'string', 'min:4', 'max:12', 'regex:/^[A-Za-z0-9._-]+$/', 'unique:users,username'],
            'role' => ['required', Rule::in(UserRole::registrable())],
            'password' => ['required', 'string', 'min:8', 'max:15', 'confirmed'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap',
            'email' => 'alamat email',
            'username' => 'username',
            'role' => 'peran akses',
            'password' => 'password',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah terdaftar.',
            'username.required' => 'Username (NIS/NUPTK) wajib diisi.',
            'username.min' => 'Minimal 4 karakter.',
            'username.max' => 'Maksimal 12 karakter.',
            'username.unique' => 'Username sudah terdaftar.',
            'username.regex' => 'Username hanya boleh huruf, angka, titik, strip, dan garis bawah.',
            'role.required' => 'Peran akses wajib dipilih.',
            'role.in' => 'Peran akses tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Minimal 8 karakter.',
            'password.max' => 'Maksimal 15 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];
    }
}

<?php

namespace App\Http\Requests\Manage;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $user = $this->route('user');
        $id = $user?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:4', 'max:12', 'regex:/^[A-Za-z0-9._-]+$/', Rule::unique('users', 'username')->ignore($id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'role' => ['required', Rule::in(['admin', 'guru', 'siswa'])],
            'rayon_id' => ['nullable', 'exists:rayons,id'],
            'phone' => ['nullable', 'string', 'regex:/^[0-9+]{8,20}$/'],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'max:15'],
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama lengkap', 'username' => 'Username', 'email' => 'Alamat email',
            'role' => 'Peran', 'rayon_id' => 'Rayon', 'phone' => 'Nomor telepon', 'password' => 'Password',
        ];
    }

    public function messages(): array
    {
        return [
            'username.min' => 'Minimal 4 karakter.',
            'username.max' => 'Maksimal 12 karakter.',
            'password.min' => 'Minimal 8 karakter.',
            'password.max' => 'Maksimal 15 karakter.',
            'username.regex' => 'Username hanya boleh huruf, angka, titik, strip, dan garis bawah.',
            'phone.regex' => 'Nomor telepon hanya berisi angka (8-20 digit).',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }
}

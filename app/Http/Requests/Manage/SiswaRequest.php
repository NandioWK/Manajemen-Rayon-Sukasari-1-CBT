<?php

namespace App\Http\Requests\Manage;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // otorisasi via UserPolicy di controller
    }

    public function rules(): array
    {
        $siswa = $this->route('siswa');
        $id = $siswa?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:4', 'max:12', 'regex:/^[A-Za-z0-9._-]+$/', Rule::unique('users', 'username')->ignore($id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'rayon_id' => ['nullable', 'exists:rayons,id'],
            'rombel_id' => ['required', 'exists:rombels,id'],
            'angkatan' => ['required', 'integer', 'between:2015,'.(now()->year + 1)],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'phone' => ['nullable', 'string', 'regex:/^[0-9+]{8,20}$/'],
            'parent_phone' => ['nullable', 'string', 'regex:/^[0-9+]{8,20}$/'],
            'password' => [$siswa ? 'nullable' : 'required', 'string', 'min:8', 'max:15'],
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama lengkap',
            'username' => 'Username (NIS)',
            'email' => 'Alamat email',
            'rayon_id' => 'Rayon',
            'rombel_id' => 'Rombel',
            'angkatan' => 'Angkatan',
            'gender' => 'Jenis kelamin',
            'phone' => 'Nomor telepon',
            'parent_phone' => 'Nomor WA orang tua',
            'password' => 'Password',
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Nomor telepon hanya berisi angka (8-20 digit).',
            'parent_phone.regex' => 'Nomor WA orang tua hanya berisi angka (8-20 digit).',
            'username.regex' => 'Username hanya boleh huruf, angka, titik, strip, dan garis bawah.',
            'username.min' => 'Minimal 4 karakter.',
            'username.max' => 'Maksimal 12 karakter.',
            'password.min' => 'Minimal 8 karakter.',
            'password.max' => 'Maksimal 15 karakter.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }
}

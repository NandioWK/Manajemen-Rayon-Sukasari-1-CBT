<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ActivateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // otorisasi lewat UserPolicy@activate di controller
    }

    public function rules(): array
    {
        return [
            'rayon_id' => ['nullable', 'exists:rayons,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'rayon_id.required' => 'Rayon wajib dipilih sebelum mengaktifkan akun.',
            'rayon_id.exists' => 'Rayon tidak ditemukan.',
        ];
    }
}

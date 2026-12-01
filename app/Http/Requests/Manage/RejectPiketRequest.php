<?php

namespace App\Http\Requests\Manage;

use Illuminate\Foundation\Http\FormRequest;

class RejectPiketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // JadwalPiketPolicy@validate di controller
    }

    public function rules(): array
    {
        return ['reason' => ['required', 'string', 'min:5', 'max:255']];
    }

    public function attributes(): array
    {
        return ['reason' => 'Alasan penolakan'];
    }

    public function messages(): array
    {
        return [
            'reason.required' => 'Alasan penolakan wajib diisi.',
            'reason.min' => 'Alasan minimal 5 karakter.',
        ];
    }
}

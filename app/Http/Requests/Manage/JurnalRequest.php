<?php

namespace App\Http\Requests\Manage;

use Illuminate\Foundation\Http\FormRequest;

class JurnalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id'       => ['required', 'exists:users,id'],
            'tanggal'       => ['required', 'date'],
            'topik'         => ['required', 'string', 'max:200'],
            'masalah'       => ['required', 'string'],
            'solusi'        => ['nullable', 'string'],
            'tindak_lanjut' => ['nullable', 'string'],
            'status'        => ['required', 'in:open,selesai'],
            'is_private'    => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'user_id'   => 'siswa',
            'tanggal'   => 'tanggal bimbingan',
            'topik'     => 'topik bimbingan',
            'masalah'   => 'uraian masalah',
            'status'    => 'status',
        ];
    }
}


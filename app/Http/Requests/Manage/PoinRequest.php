<?php

namespace App\Http\Requests\Manage;

use App\Enums\PoinType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PoinRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id'                => ['required', 'exists:users,id'],
            'type'                   => ['required', Rule::enum(PoinType::class)],
            'title'                  => ['required', 'string', 'min:4', 'max:200'],
            'description'            => ['nullable', 'string', 'max:1000'],
            'point_value'            => ['required', 'integer', 'min:1', 'max:100'],
            'kategori_pelanggaran_id' => ['nullable', Rule::when(
                $this->input('type') === PoinType::Pelanggaran->value,
                ['required'],
                ['nullable']
            ), 'exists:kategori_pelanggarans,id'],
            'send_wa'                => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'user_id'    => 'siswa',
            'type'       => 'jenis poin',
            'title'      => 'judul/alasan',
            'point_value' => 'nilai poin',
        ];
    }
}


<?php

namespace App\Http\Requests\Manage;

use Illuminate\Foundation\Http\FormRequest;

class ImportSiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:2048'],
            'rayon_id' => ['nullable', 'exists:rayons,id'],
        ];
    }

    public function attributes(): array
    {
        return ['file' => 'File Excel', 'rayon_id' => 'Rayon'];
    }
}

<?php

namespace App\Http\Requests\Manage;

use App\Enums\Prioritas;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PengumumanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // otorisasi via PengumumanPolicy
    }

    public function rules(): array
    {
        return [
            'rayon_id' => ['nullable', 'exists:rayons,id'],
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'content' => ['required', 'string', 'max:5000'],
            'priority' => ['required', Rule::in(array_column(Prioritas::cases(), 'value'))],
            'is_pinned' => ['boolean'],
            'published_at' => ['nullable', 'date'],
            'expired_at' => ['nullable', 'date', 'after:published_at'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,docx,xlsx', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'rayon_id' => 'Rayon', 'title' => 'Judul', 'content' => 'Isi pengumuman', 'priority' => 'Prioritas',
            'published_at' => 'Waktu tayang', 'expired_at' => 'Waktu kedaluwarsa', 'attachment' => 'Lampiran',
        ];
    }

    public function messages(): array
    {
        return [
            'title.min' => 'Judul minimal 5 karakter.',
            'expired_at.after' => 'Waktu kedaluwarsa harus setelah waktu tayang.',
            'attachment.mimes' => 'Lampiran harus berupa pdf, jpg, png, docx, atau xlsx.',
            'attachment.max' => 'Ukuran lampiran maksimal 2MB.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_pinned' => $this->boolean('is_pinned')]);
    }
}

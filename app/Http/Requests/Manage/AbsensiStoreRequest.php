<?php

namespace App\Http\Requests\Manage;

use App\Enums\AbsensiStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AbsensiStoreRequest extends FormRequest
{
    // Hanya Admin, Guru, dan Pengurus berkapabilitas 'absensi' yang boleh menyimpan absensi harian
    public function authorize(): bool
    {
        $u = $this->user();

        return $u->isAdmin() || $u->isGuru() || $u->canPengurus('absensi');
    }

    public function rules(): array
    {
        $statuses = array_column(AbsensiStatus::cases(), 'value');

        return [
            'date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'rayon_id' => ['nullable', 'exists:rayons,id'],
            'status' => ['required', 'array', 'min:1'],
            'status.*' => ['required', Rule::in($statuses)],
            'note' => ['nullable', 'array'],
            'note.*' => ['nullable', 'string', 'max:255'],
            'proof' => ['nullable', 'array'],
            'proof.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return ['date' => 'Tanggal', 'status' => 'Status absensi', 'status.*' => 'Status absensi', 'proof.*' => 'Surat sakit/izin'];
    }

    public function messages(): array
    {
        return [
            'date.before_or_equal' => 'Tanggal absensi tidak boleh di masa depan.',
            'status.required' => 'Tidak ada data absensi yang dikirim.',
            'proof.*.mimes' => 'Surat harus berupa gambar jpg, png, atau webp.',
            'proof.*.max' => 'Ukuran surat maksimal 2MB.',
        ];
    }
}

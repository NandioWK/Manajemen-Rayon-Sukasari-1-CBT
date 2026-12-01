<?php

namespace App\Http\Requests\Manage;

use App\Enums\StatusVerifikasi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PrestasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id'           => ['required', 'exists:users,id'],
            'judul'             => ['required', 'string', 'max:200'],
            'tingkat'           => ['required', 'in:sekolah,kota,provinsi,nasional,internasional'],
            'kategori'          => ['required', 'in:akademik,non_akademik'],
            'peringkat'         => ['required', 'string', 'max:50'], // Juara 1, Juara 2, Juara 3, Harapan, Finalis
            'tanggal'           => ['required', 'date'],
            'penyelenggara'     => ['required', 'string', 'max:150'],
            'sertifikat'        => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'status_verifikasi' => ['nullable', Rule::enum(StatusVerifikasi::class)],
        ];
    }

    public function attributes(): array
    {
        return [
            'user_id'       => 'siswa',
            'judul'         => 'nama prestasi / kejuaraan',
            'tingkat'       => 'tingkat kompetisi',
            'kategori'      => 'bidang / kategori',
            'peringkat'     => 'peringkat yang diraih',
            'penyelenggara' => 'lembaga penyelenggara',
        ];
    }
}


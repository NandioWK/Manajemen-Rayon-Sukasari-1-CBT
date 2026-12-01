<?php

namespace App\Http\Requests\Manage;

use App\Enums\StatusAlumni;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AlumniRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() || $this->user()?->isGuru();
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'angkatan_lulus' => ['required', 'integer', 'between:2000,' . (now()->year + 1)],
            'jurusan_id' => ['required', 'exists:jurusans,id'],
            'status' => ['required', Rule::in(array_column(StatusAlumni::cases(), 'value'))],
            'instansi' => ['nullable', 'string', 'max:255'],
            'posisi' => ['nullable', 'string', 'max:255'],
            'kota' => ['nullable', 'string', 'max:255'],
            'kontak' => ['nullable', 'string', 'max:255'],
            'linkedin_url' => ['nullable', 'string', 'max:255'],
            'is_mentor' => ['nullable', 'boolean'],
            'topik_mentoring' => ['nullable', 'string', 'max:255'],
            'testimoni' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'Nama alumni',
            'angkatan_lulus' => 'Tahun kelulusan',
            'jurusan_id' => 'Program keahlian (jurusan)',
            'status' => 'Status aktivitas alumni',
            'instansi' => 'Nama instansi / universitas / perusahaan',
            'posisi' => 'Jabatan / bidang posisi',
            'kota' => 'Kota domisili',
            'kontak' => 'Kontak / WhatsApp / Email',
            'linkedin_url' => 'Tautan LinkedIn / Portofolio',
            'is_mentor' => 'Kesediaan menjadi mentor',
            'topik_mentoring' => 'Topik bimbingan mentoring',
            'testimoni' => 'Testimoni alumni',
        ];
    }
}

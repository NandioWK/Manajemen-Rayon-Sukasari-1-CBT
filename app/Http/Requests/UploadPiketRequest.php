<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UploadPiketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // JadwalPiketPolicy@upload di controller
    }

    public function rules(): array
    {
        return [
            'tugas_selesai' => ['nullable', 'array'],
            'tugas_selesai.*' => ['string', 'max:120'],
            'catatan_kegiatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            $tugas = array_filter((array) $this->input('tugas_selesai', []));
            $catatan = trim((string) $this->input('catatan_kegiatan', ''));

            if (empty($tugas) && $catatan === '') {
                $v->errors()->add('catatan_kegiatan', 'Pilih minimal satu tugas 5R atau tuliskan kegiatan piket yang sudah dilakukan.');
            }
        });
    }

    public function attributes(): array
    {
        return [
            'tugas_selesai' => 'Daftar tugas 5R',
            'catatan_kegiatan' => 'Catatan kegiatan piket',
        ];
    }

    public function messages(): array
    {
        return [
            'catatan_kegiatan.max' => 'Catatan kegiatan piket maksimal 500 karakter.',
        ];
    }
}

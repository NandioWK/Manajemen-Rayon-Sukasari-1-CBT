<?php

namespace App\Http\Requests\Manage;

use App\Enums\KegiatanKategori;
use App\Enums\KegiatanStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KegiatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul'           => ['required', 'string', 'max:200'],
            'kategori'        => ['required', Rule::enum(KegiatanKategori::class)],
            'status'          => ['required', Rule::enum(KegiatanStatus::class)],
            'lokasi'          => ['required', 'string', 'max:200'],
            'tanggal_mulai'   => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'deskripsi'       => ['required', 'string'],
            'tujuan'          => ['nullable', 'string'],
            'cover'           => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'judul'           => 'judul kegiatan',
            'kategori'        => 'kategori',
            'status'          => 'status',
            'lokasi'          => 'lokasi',
            'tanggal_mulai'   => 'tanggal mulai',
            'tanggal_selesai' => 'tanggal selesai',
            'deskripsi'       => 'deskripsi kegiatan',
        ];
    }
}


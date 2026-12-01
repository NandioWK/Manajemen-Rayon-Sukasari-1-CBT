<?php

namespace App\Http\Requests\Manage;

use App\Enums\KasType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UangKasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $minAmount = (int) config('sukasari.kas_min_amount', 1000);

        return [
            'kategori_kas_id' => ['required', 'exists:kategori_kas,id'],
            'type'            => ['required', Rule::enum(KasType::class)],
            'amount'          => ['required', 'integer', "min:{$minAmount}"],
            'description'     => ['required', 'string', 'min:10', 'max:500'],
            'date'            => ['required', 'date'],
            'user_id'         => ['nullable', 'exists:users,id'],
            'proof_file'      => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'kategori_kas_id' => 'kategori kas',
            'type'            => 'jenis transaksi',
            'amount'          => 'nominal',
            'description'     => 'keterangan',
            'date'            => 'tanggal',
        ];
    }
}


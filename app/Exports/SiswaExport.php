<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SiswaExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    use Exportable;

    private int $no = 0;

    public function __construct(private readonly Builder $query) {}

    public function query(): Builder
    {
        return $this->query;
    }

    public function headings(): array
    {
        return ['No', 'NIS', 'Nama', 'Email', 'Rombel', 'Jurusan', 'Angkatan', 'L/P', 'No. HP', 'No. HP Ortu', 'Total Poin', 'Status Poin', 'Akun'];
    }

    /** @param  User  $u */
    public function map($u): array
    {
        $this->no++;

        return [
            $this->no,
            $u->username,
            $u->name,
            $u->email,
            $u->rombel?->nama,
            $u->rombel?->jurusan?->nama,
            $u->angkatan,
            $u->gender?->value,
            $u->phone,
            $u->parent_phone,
            $u->total_poin,
            $u->status_poin,
            $u->is_active ? 'Aktif' : 'Nonaktif',
        ];
    }
}

<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

/** Template impor siswa (nama kolom WAJIB sama persis). */
class SiswaTemplateExport implements FromArray, ShouldAutoSize, WithHeadings
{
    use Exportable;

    public function headings(): array
    {
        return ['nis', 'nama', 'email', 'rombel', 'angkatan', 'gender', 'no_hp', 'no_hp_ortu'];
    }

    public function array(): array
    {
        return [
            ['12209999', 'Contoh Nama Siswa', 'contoh@email.com', 'PPLG XI-3', 2025, 'L', '081234567890', '081298765432'],
        ];
    }
}

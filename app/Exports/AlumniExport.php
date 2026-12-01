<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class AlumniExport implements FromCollection, ShouldAutoSize, WithHeadings, WithTitle
{
    use Exportable;

    public function __construct(private readonly Collection $alumnis) {}

    public function title(): string
    {
        return 'Data Alumni Sukasari 1';
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Alumni',
            'Angkatan Lulus',
            'Jurusan',
            'Status Aktivitas',
            'Instansi / Kampus / Usaha',
            'Posisi / Program Studi',
            'Kota Domisili',
            'Alumni Mentor',
            'Topik Mentoring',
            'Kontak',
            'LinkedIn / Portofolio',
            'Testimoni',
        ];
    }

    public function collection(): Collection
    {
        return $this->alumnis->values()->map(fn ($a, $i) => [
            $i + 1,
            $a->nama,
            $a->angkatan_lulus,
            $a->jurusan?->kode ?? '-',
            $a->status_enum?->label() ?? ucfirst((string) $a->status),
            $a->instansi ?? '-',
            $a->posisi ?? '-',
            $a->kota ?? '-',
            $a->is_mentor ? 'Ya' : 'Tidak',
            $a->topik_mentoring ?? '-',
            $a->kontak ?? '-',
            $a->linkedin_url ?? '-',
            $a->testimoni ?? '-',
        ]);
    }
}

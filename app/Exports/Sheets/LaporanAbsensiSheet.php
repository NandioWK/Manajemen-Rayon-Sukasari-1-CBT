<?php

namespace App\Exports\Sheets;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class LaporanAbsensiSheet implements FromCollection, ShouldAutoSize, WithHeadings, WithTitle
{
    public function __construct(protected Collection|array $siswaRekap) {}

    public function title(): string
    {
        return 'Rekap Absensi Siswa';
    }

    public function headings(): array
    {
        return ['No', 'NIS', 'Nama Siswa', 'Rombel', 'Hadir', 'Terlambat', 'Sakit', 'Izin', 'Alpa', 'Total Kehadiran', 'Persentase (%)'];
    }

    public function collection(): Collection
    {
        $rows = is_array($this->siswaRekap) ? collect($this->siswaRekap) : $this->siswaRekap;

        return $rows->values()->map(fn ($r, $idx) => [
            $idx + 1,
            $r['user']->username,
            $r['user']->name,
            $r['user']->rombel?->nama ?? '-',
            $r['hadir'],
            $r['terlambat'],
            $r['sakit'],
            $r['izin'],
            $r['alpa'],
            $r['total'],
            $r['persen'].'%',
        ]);
    }
}


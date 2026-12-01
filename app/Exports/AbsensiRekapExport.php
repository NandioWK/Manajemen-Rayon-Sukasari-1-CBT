<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class AbsensiRekapExport implements FromCollection, ShouldAutoSize, WithHeadings, WithTitle
{
    use Exportable;

    public function __construct(private readonly Collection $rekap, private readonly string $judulBulan) {}

    public function title(): string
    {
        return 'Rekap '.$this->judulBulan;
    }

    public function headings(): array
    {
        return ['No', 'NIS', 'Nama', 'Rombel', 'Hadir', 'Terlambat', 'Sakit', 'Izin', 'Alpa', 'Kehadiran (%)'];
    }

    public function collection(): Collection
    {
        return $this->rekap->values()->map(fn ($r, $i) => [
            $i + 1,
            $r['user']->username,
            $r['user']->name,
            $r['user']->rombel?->nama,
            $r['hadir'],
            $r['terlambat'],
            $r['sakit'],
            $r['izin'],
            $r['alpa'],
            $r['persen'],
        ]);
    }
}

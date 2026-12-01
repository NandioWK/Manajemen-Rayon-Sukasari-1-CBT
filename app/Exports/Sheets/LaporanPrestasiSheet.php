<?php

namespace App\Exports\Sheets;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class LaporanPrestasiSheet implements FromCollection, ShouldAutoSize, WithHeadings, WithTitle
{
    public function __construct(protected Collection $prestasis) {}

    public function title(): string
    {
        return 'Prestasi Siswa';
    }

    public function headings(): array
    {
        return ['No', 'Nama Siswa', 'Rombel', 'Judul Prestasi', 'Kategori', 'Tingkat', 'Peringkat', 'Penyelenggara', 'Tanggal Perolehan'];
    }

    public function collection(): Collection
    {
        return $this->prestasis->values()->map(fn ($p, $idx) => [
            $idx + 1,
            $p->user?->name ?? '-',
            $p->user?->rombel?->nama ?? '-',
            $p->judul,
            $p->kategori ?? '-',
            $p->tingkat ?? '-',
            $p->peringkat ?? '-',
            $p->penyelenggara ?? '-',
            $p->tanggal ? $p->tanggal->format('Y-m-d') : '-',
        ]);
    }
}


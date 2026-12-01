<?php

namespace App\Exports\Sheets;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class LaporanKasSheet implements FromCollection, ShouldAutoSize, WithHeadings, WithTitle
{
    public function __construct(protected Collection $transactions) {}

    public function title(): string
    {
        return 'Buku Kas';
    }

    public function headings(): array
    {
        return ['No', 'Tanggal', 'Tipe Transaksi', 'Kategori', 'Keterangan', 'Nominal (Rp)', 'Dicatat Oleh'];
    }

    public function collection(): Collection
    {
        return $this->transactions->values()->map(fn ($k, $idx) => [
            $idx + 1,
            $k->date ? $k->date->format('Y-m-d') : '-',
            $k->type?->value ?? ($k->type === 'masuk' ? 'Masuk' : 'Keluar'),
            $k->kategori?->nama ?? 'Kas Umum',
            $k->description ?? '-',
            $k->amount,
            $k->creator?->name ?? 'Pengurus',
        ]);
    }
}


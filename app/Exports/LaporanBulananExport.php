<?php

namespace App\Exports;

use App\Exports\Sheets\LaporanAbsensiSheet;
use App\Exports\Sheets\LaporanKasSheet;
use App\Exports\Sheets\LaporanPrestasiSheet;
use App\Exports\Sheets\LaporanRingkasanSheet;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class LaporanBulananExport implements Export, WithMultipleSheets
{
    use Exportable;

    public function __construct(protected array $data) {}

    public function sheets(): array
    {
        return [
            new LaporanRingkasanSheet($this->data),
            new LaporanKasSheet($this->data['kasTransactions']),
            new LaporanAbsensiSheet($this->data['siswaRekap']),
            new LaporanPrestasiSheet($this->data['prestasiBulan']),
        ];
    }
}

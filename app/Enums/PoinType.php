<?php

namespace App\Enums;

enum PoinType: string
{
    case Prestasi = 'prestasi';
    case Pelanggaran = 'pelanggaran';

    public function label(): string
    {
        return $this === self::Prestasi ? 'Apresiasi' : 'Pelanggaran';
    }
}

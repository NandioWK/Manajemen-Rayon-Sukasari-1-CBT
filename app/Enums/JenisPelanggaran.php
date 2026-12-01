<?php

namespace App\Enums;

enum JenisPelanggaran: string
{
    case Ringan = 'ringan';
    case Sedang = 'sedang';
    case Berat = 'berat';
    case Apresiasi = 'apresiasi';
}

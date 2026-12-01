<?php

namespace App\Enums;

enum KegiatanStatus: string
{
    case Direncanakan = 'direncanakan';
    case Berjalan = 'berjalan';
    case Selesai = 'selesai';
    case Batal = 'batal';
}

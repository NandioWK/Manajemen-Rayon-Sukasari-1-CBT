<?php

namespace App\Enums;

enum KasType: string
{
    case Masuk = 'masuk';
    case Keluar = 'keluar';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}

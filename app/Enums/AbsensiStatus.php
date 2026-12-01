<?php

namespace App\Enums;

enum AbsensiStatus: string
{
    case Hadir = 'hadir';
    case Sakit = 'sakit';
    case Izin = 'izin';
    case Alpa = 'alpa';
    case Terlambat = 'terlambat';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function badge(): string
    {
        return match ($this) {
            self::Hadir => 'success',
            self::Sakit => 'info',
            self::Izin => 'warning',
            self::Alpa => 'danger',
            self::Terlambat => 'warning',
        };
    }
}

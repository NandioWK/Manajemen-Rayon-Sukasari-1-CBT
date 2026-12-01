<?php

namespace App\Enums;

enum PiketStatus: int
{
    case Pending = 0;
    case Approved = 1;
    case Rejected = 2;

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Belum Piket',
            self::Approved => 'Sudah Piket',
            self::Rejected => 'Tidak Piket',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Approved => 'success',
            self::Rejected => 'danger',
        };
    }
}

<?php

namespace App\Enums;

enum Prioritas: string
{
    case Biasa = 'biasa';
    case Penting = 'penting';
    case Darurat = 'darurat';

    public function badge(): string
    {
        return match ($this) {
            self::Biasa => 'neutral',
            self::Penting => 'warning',
            self::Darurat => 'danger',
        };
    }
}

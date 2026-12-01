<?php

namespace App\Enums;

enum StatusVerifikasi: string
{
    case Pending = 'pending';
    case Verified = 'verified';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu Validasi',
            self::Verified => 'Terverifikasi',
            self::Rejected => 'Ditolak',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Verified => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300',
            self::Rejected => 'bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300',
            self::Pending => 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300',
        };
    }
}

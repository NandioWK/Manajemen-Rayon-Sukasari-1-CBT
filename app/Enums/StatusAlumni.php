<?php

namespace App\Enums;

enum StatusAlumni: string
{
    case Kuliah = 'kuliah';
    case Kerja = 'kerja';
    case Wirausaha = 'wirausaha';
    case Belum = 'belum';

    public function label(): string
    {
        return match ($this) {
            self::Kuliah => 'Kuliah / Perguruan Tinggi',
            self::Kerja => 'Bekerja',
            self::Wirausaha => 'Wirausaha / Bisnis',
            self::Belum => 'Mencari Kerja / Belum',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::Kuliah => 'Kuliah',
            self::Kerja => 'Bekerja',
            self::Wirausaha => 'Wirausaha',
            self::Belum => 'Mencari Kerja',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Kuliah => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
            self::Kerja => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300',
            self::Wirausaha => 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300',
            self::Belum => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Kuliah => 'graduation-cap',
            self::Kerja => 'briefcase',
            self::Wirausaha => 'rocket',
            self::Belum => 'clock',
        };
    }
}

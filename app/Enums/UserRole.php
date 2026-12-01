<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Guru = 'guru';
    case Siswa = 'siswa';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin Rayon',
            self::Guru => 'Guru Pembimbing',
            self::Siswa => 'Siswa Rayon',
        };
    }

    /** Nama route dashboard untuk tiap role. */
    public function dashboardRoute(): string
    {
        return match ($this) {
            self::Admin => 'admin.dashboard',
            self::Guru => 'guru.dashboard',
            self::Siswa => 'siswa.dashboard',
        };
    }

    /** Role yang boleh dipilih saat register. */
    public static function registrable(): array
    {
        return [self::Siswa->value, self::Guru->value];
    }
}

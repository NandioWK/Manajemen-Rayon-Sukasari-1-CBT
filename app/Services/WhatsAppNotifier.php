<?php

namespace App\Services;

use App\Models\User;

/**
 * Layanan notifikasi WhatsApp untuk pembinaan/poin orang tua.
 * Siap diarahkan ke gateway API (seperti Fonnte) atau menghasilkan tautan wa.me 1-klik.
 */
class WhatsAppNotifier
{
    public function formatPhone(?string $raw): ?string
    {
        if (! $raw) {
            return null;
        }

        $clean = preg_replace('/[^0-9]/', '', $raw);
        if (! $clean) {
            return null;
        }

        if (str_starts_with($clean, '0')) {
            return '62'.substr($clean, 1);
        }

        return $clean;
    }

    public function buildParentNotificationUrl(User $siswa, string $title, int $pointValue, string $description = ''): string
    {
        $phone = $this->formatPhone($siswa->parent_phone ?: $siswa->phone);
        $label = $pointValue < 0 ? 'Catatan Kedisiplinan' : 'Apresiasi Karakter';
        $poinStr = ($pointValue > 0 ? '+' : '').$pointValue.' poin';

        $text = "Assalamu'alaikum Bapak/Ibu wali dari {$siswa->name} ({$siswa->username}). "
            ."Berikut {$label} Rayon Sukasari 1 SMK Wikrama Bogor:\n"
            ."Perihal: {$title} ({$poinStr})\n"
            .($description !== '' ? "Keterangan: {$description}\n" : '')
            ."Total poin saat ini: {$siswa->fresh()->total_poin}.";

        return $phone
            ? 'https://wa.me/'.$phone.'?text='.rawurlencode($text)
            : 'https://wa.me/?text='.rawurlencode($text);
    }
}

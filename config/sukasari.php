<?php

return [
    'nama_sekolah' => 'SMK Wikrama Bogor',

    // Jam batas absen / unggah piket (WIB)
    'batas_jam' => env('SUKASARI_BATAS_JAM', '07:00'),

    // Ambang status poin
    'poin' => [
        'awal' => 100,
        'baik' => 80,        // >= 80  Baik
        'perhatian' => 50,   // 50-79  Perhatian, < 50 Kritis
    ],

    // Target kehadiran (%) untuk rekap
    'target_kehadiran' => 90,

    // Kemitraan BKK (WhatsApp)
    'bkk_whatsapp' => env('BKK_WHATSAPP', '6281998964210'),

    // Password awal untuk akun hasil impor / reset oleh admin
    'default_password' => env('SUKASARI_DEFAULT_PASSWORD', 'siswa12345'),

    // Batas minimal nominal kas
    'kas_min_amount' => 1000,
];

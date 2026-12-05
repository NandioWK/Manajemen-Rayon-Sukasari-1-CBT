<?php

/*
| Konfigurasi sidebar. Tiap item memiliki peta `routes` berdasarkan role.
| Kunci yang dipakai: admin | guru | pengurus | siswa.
| Jika `pengurus_cap` didefinisikan, route `pengurus` hanya dipilih bila user pengurus memiliki
| salah satu kapabilitas tsb; jika tidak, fallback ke route `siswa` (jika tersedia).
*/
return [
    'Utama' => [
        ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'routes' => [
            'admin' => 'dashboard', 'guru' => 'dashboard', 'pengurus' => 'dashboard', 'siswa' => 'dashboard',
        ], 'match' => ['*.dashboard', 'dashboard']],
        ['label' => 'Pengumuman', 'icon' => 'megaphone', 'routes' => [
            'admin' => 'admin.pengumuman.index', 'guru' => 'guru.pengumuman.index',
            'pengurus' => 'pengurus.pengumuman.index', 'siswa' => 'siswa.pengumuman.index',
        ], 'pengurus_cap' => 'pengumuman', 'match' => ['*.pengumuman.*']],
    ],

    'Anggota' => [
        ['label' => 'Data Siswa', 'icon' => 'users', 'routes' => [
            'admin' => 'admin.siswa.index', 'guru' => 'guru.siswa.index', 'pengurus' => 'pengurus.siswa.index',
        ], 'pengurus_cap' => 'siswa.view', 'match' => ['*.siswa.*']],
        ['label' => 'Kelola User', 'icon' => 'settings', 'routes' => [
            'admin' => 'admin.users.index',
        ], 'match' => ['admin.users.index', 'admin.users.create', 'admin.users.edit']],
    ],

    'Kegiatan Harian' => [
        ['label' => 'Absensi Kehadiran', 'icon' => 'calendar-check-2', 'routes' => [
            'admin' => 'admin.absensi.index', 'guru' => 'guru.absensi.index', 'siswa' => 'siswa.absensi.index',
        ], 'match' => ['admin.absensi.*', 'guru.absensi.*', 'siswa.absensi.*']],
        ['label' => 'Input Absensi Rayon', 'icon' => 'user-check', 'routes' => [
            'pengurus' => 'pengurus.absensi.index',
        ], 'pengurus_cap' => 'absensi', 'match' => ['pengurus.absensi.*']],
        ['label' => 'Jadwal & Rekap Piket', 'icon' => 'spray-can', 'routes' => [
            'admin' => 'admin.piket.index', 'guru' => 'guru.piket.index', 'siswa' => 'siswa.piket.index',
        ], 'match' => ['admin.piket.*', 'guru.piket.*', 'siswa.piket.*']],
        ['label' => 'Rekap Piket Rayon', 'icon' => 'clipboard-check', 'routes' => [
            'pengurus' => 'pengurus.piket.index',
        ], 'pengurus_cap' => ['piket.view', 'piket.manage'], 'match' => ['pengurus.piket.*']],
    ],

    'Keuangan' => [
        ['label' => 'Uang Kas', 'icon' => 'wallet', 'routes' => [
            'admin' => 'admin.kas.index', 'guru' => 'guru.kas.index',
            'pengurus' => 'pengurus.kas.index', 'siswa' => 'siswa.kas.index',
        ], 'pengurus_cap' => ['kas.view', 'kas.manage'], 'match' => ['*.kas.*']],
    ],

    'Disiplin & Bimbingan' => [
        ['label' => 'Poin Disiplin', 'icon' => 'scale', 'routes' => [
            'admin' => 'admin.poin.index', 'guru' => 'guru.poin.index', 'siswa' => 'siswa.poin.index',
        ], 'match' => ['*.poin.*']],
        ['label' => 'Jurnal Bimbingan', 'icon' => 'notebook-pen', 'routes' => [
            'admin' => 'admin.jurnal.index', 'guru' => 'guru.jurnal.index', 'siswa' => 'siswa.jurnal.index',
        ], 'match' => ['*.jurnal.*']],
        ['label' => 'Suara Sukasari (Aspirasi)', 'icon' => 'message-square-heart', 'routes' => [
            'admin' => 'admin.aspirasi.index', 'guru' => 'guru.aspirasi.index', 'siswa' => 'siswa.aspirasi.index',
        ], 'match' => ['*.aspirasi.*']],
    ],

    'Konten Publik' => [
        ['label' => 'Kegiatan', 'icon' => 'calendar-days', 'routes' => [
            'admin' => 'admin.kegiatan.index', 'guru' => 'guru.kegiatan.index', 'pengurus' => 'pengurus.kegiatan.index',
        ], 'pengurus_cap' => 'kegiatan', 'match' => ['*.kegiatan.*']],
        ['label' => 'Galeri', 'icon' => 'images', 'routes' => [
            'admin' => 'admin.galeri.index', 'guru' => 'guru.galeri.index', 'pengurus' => 'pengurus.galeri.index',
        ], 'pengurus_cap' => 'galeri', 'match' => ['*.galeri.*']],
        ['label' => 'Prestasi', 'icon' => 'trophy', 'routes' => [
            'admin' => 'admin.prestasi.index', 'guru' => 'guru.prestasi.index', 'siswa' => 'siswa.prestasi.index',
        ], 'match' => ['*.prestasi.*']],
        ['label' => 'Talenta', 'icon' => 'sparkles', 'routes' => [
            'admin' => 'admin.talenta.index', 'guru' => 'guru.talenta.index', 'siswa' => 'siswa.talenta.index',
        ], 'match' => ['*.talenta.*']],
        ['label' => 'Sertifikat', 'icon' => 'award', 'routes' => [
            'admin' => 'admin.sertifikat.index', 'guru' => 'guru.sertifikat.index', 'siswa' => 'siswa.sertifikat.index',
        ], 'match' => ['*.sertifikat.*']],
        ['label' => 'Alumni', 'icon' => 'graduation-cap', 'routes' => [
            'admin' => 'admin.alumni.index', 'guru' => 'guru.alumni.index',
        ], 'match' => ['*.alumni.*']],
    ],

    'Laporan' => [
        ['label' => 'Pusat Laporan', 'icon' => 'file-text', 'routes' => [
            'admin' => 'admin.laporan.index', 'guru' => 'guru.laporan.index', 'pengurus' => 'pengurus.laporan.index',
        ], 'pengurus_cap' => 'laporan', 'match' => ['*.laporan.*']],
    ],

    'Pengaturan' => [
        ['label' => 'Master Data', 'icon' => 'database', 'routes' => [
            'admin' => 'admin.master.index',
        ], 'match' => ['admin.master.*']],
        ['label' => 'Activity Log', 'icon' => 'history', 'routes' => [
            'admin' => 'admin.activity.index',
        ], 'match' => ['admin.activity.*']],
        ['label' => 'Backup Database', 'icon' => 'hard-drive-download', 'routes' => [
            'admin' => 'admin.backup.index',
        ], 'match' => ['admin.backup.*']],
        ['label' => 'Profil Saya', 'icon' => 'user-round', 'routes' => [
            'admin' => 'profile.edit', 'guru' => 'profile.edit', 'pengurus' => 'profile.edit', 'siswa' => 'profile.edit',
        ], 'match' => ['profile.*']],
    ],
];

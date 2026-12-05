<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Jadwal otomatis mingguan: setiap Sabtu jam 08.00 WIB sistem cek siswa yang belum piket lalu potong poin
Schedule::command('sukasari:piket-penalti-mingguan')
    ->weeklyOn(6, '08:00')
    ->timezone('Asia/Jakarta');

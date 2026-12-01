<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Aturan mingguan: evaluasi siswa yang belum piket 1 minggu setiap Sabtu pagi
Schedule::command('sukasari:piket-penalti-mingguan')
    ->weeklyOn(6, '08:00')
    ->timezone('Asia/Jakarta');

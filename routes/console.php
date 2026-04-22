<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Jalankan setiap menit untuk expire booking yang melewati batas waktu bayar
Schedule::command('bookings:expire')->everyMinute();

// Jalankan setiap hari pukul 00:00 untuk pembuatan jadwal otomatis (jika aktif)
Schedule::command('schedules:generate')->daily();

// Pengecekan otomatis untuk status kesiapan supir setiap 5 menit
Schedule::command('driver:heartbeat')->everyFiveMinutes();

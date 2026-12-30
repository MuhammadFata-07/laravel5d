<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Setiap hari pukul 01.00 (zona waktu aplikasi): sinkronkan progress belajar
Schedule::command('ruangkelas:harian')->dailyAt('01:00');

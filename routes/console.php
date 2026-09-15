<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Register Scheduled Tasks (Cron Jobs replacing older legacy scripts)
Schedule::command('orders:check-pending')->everyFiveMinutes()->withoutOverlapping();
Schedule::command('transactions:process')->everyMinute()->withoutOverlapping();
Schedule::command('settlement:run')->dailyAt('00:05');
Schedule::command('callback:retry')->everyTenMinutes();

<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Expire booking requests past their decision deadline and send admin reminders.
// Locally: keep `php artisan schedule:work` running. On a server: one cron entry for `schedule:run`.
Schedule::command('bookings:process-pending')
    ->everyFiveMinutes()
    ->withoutOverlapping();

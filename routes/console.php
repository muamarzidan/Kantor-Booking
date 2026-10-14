<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('bookings:mark-overdue')->everyFifteenMinutes()->withoutOverlapping()->onOneServer();
Schedule::command('assets:update-status')->hourly()->withoutOverlapping()->onOneServer();

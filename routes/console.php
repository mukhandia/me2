<?php

use App\Console\Commands\DispatchCourseDeadlineNotifications;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command(DispatchCourseDeadlineNotifications::class)->daily();
Schedule::command('communication:publish-due')->everyMinute()->withoutOverlapping();
Schedule::command('communication:remind-due')->dailyAt('07:00')->withoutOverlapping();

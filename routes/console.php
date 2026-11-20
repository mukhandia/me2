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
Schedule::command('entrepreneurship:send-mentor-session-reminders')
    ->hourly()
    ->withoutOverlapping();

Schedule::command('backup:run --only-db --disable-notifications')
    ->dailyAt('02:15')
    ->withoutOverlapping();

Schedule::command('backup:run --disable-notifications')
    ->weeklyOn(0, '03:30')
    ->withoutOverlapping();

Schedule::command('backup:clean --disable-notifications')
    ->dailyAt('04:00')
    ->withoutOverlapping();

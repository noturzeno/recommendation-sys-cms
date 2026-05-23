<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule system health check every 5 minutes
Schedule::command('system:check-health')
    ->everyFiveMinutes()
    ->withoutOverlapping()
    ->runInBackground();

// Schedule CMS pages auto-publish check every minute
Schedule::command('cms:publish-scheduled')
    ->everyMinute()
    ->withoutOverlapping()
    ->runInBackground();

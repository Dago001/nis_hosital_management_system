<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Automated daily database backup at 2:00 AM (retains last 14 backups)
Schedule::command('db:backup --keep=14')->dailyAt('02:00');

<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(\Illuminate\Foundation\Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('app:update-currency-rates')->dailyAt('00:00');
Schedule::command('app:cleanup-old-jobs')->daily();
Schedule::command('app:cache-manager')->weekly();
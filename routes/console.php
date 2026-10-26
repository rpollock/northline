<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('orders:push-to-catalogue')->everyMinute()->withoutOverlapping();
Schedule::command('page-views:push-to-catalogue')->everyMinute()->withoutOverlapping();

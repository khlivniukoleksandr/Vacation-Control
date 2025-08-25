<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Jobs\AccrualDailyVacationJob;
use App\Jobs\ResetVacationJob;
use Illuminate\Support\Facades\Schedule;


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');



Schedule::call(function () {
    (new AccrualDailyVacationJob())->handle();
})->everyMinute();
  //dailyAt('04:00');

Schedule::job(new ResetVacationJob)->yearlyOn(1, 1, '05:00');

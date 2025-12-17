<?php

use App\Models\Campaign;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Schedule::call(function () {
    Campaign::where('deadline_date', '<', now())
             ->where('status', '=', 'ongoing')
             ->update(['status' => 'completed']);
})->everyThirtyMinutes();
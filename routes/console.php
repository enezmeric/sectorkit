<?php

use App\Models\Appointment;
use App\Models\Message;
use App\Models\Quote;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Deletes appointments, quote requests and messages older than the retention period in the settings.
Schedule::command('model:prune', [
    '--model' => [Appointment::class, Message::class, Quote::class],
])->daily();

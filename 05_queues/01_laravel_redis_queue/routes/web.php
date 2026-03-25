<?php

use App\Jobs\LogMessageJob;
use Illuminate\Support\Facades\Route;

Route::get('/dispatch-job', function () {
    LogMessageJob::dispatch('Hello from Laravel Redis queue');

    return 'Job dispatched';
});

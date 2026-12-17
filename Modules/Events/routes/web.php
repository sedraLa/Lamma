<?php

use Illuminate\Support\Facades\Route;
use Modules\Events\Http\Controllers\EventsController;

Route::middleware('auth')->group(function () {
    Route::resource('events', EventsController::class)->names('events');
});

<?php

use Illuminate\Support\Facades\Route;
use Modules\Registrations\Http\Controllers\RegistrationsController;

Route::middleware('auth')->group(function () {
    Route::post('registrations', [RegistrationsController::class, 'store'])
        ->name('registrations.store');

    Route::delete('registrations/{registration}', [RegistrationsController::class, 'destroy'])
        ->name('registrations.destroy');

    Route::get('events/{event}/registrants', [RegistrationsController::class, 'registrants'])
        ->name('registrations.registrants');

    Route::get('events/{event}/check-in', [RegistrationsController::class, 'checkInForm'])
        ->name('registrations.check-in');

    Route::post('events/{event}/check-in', [RegistrationsController::class, 'checkIn'])
        ->name('registrations.check-in.submit');
});

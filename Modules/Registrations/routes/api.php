<?php

use Illuminate\Support\Facades\Route;
use Modules\Registrations\Http\Controllers\RegistrationController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::post('registrations', [RegistrationController::class, 'store'])
        ->name('registrations.store');

    Route::delete('registrations/{registration}', [RegistrationController::class, 'destroy'])
        ->name('registrations.destroy');

    Route::get('events/{event}/registration-status', [RegistrationController::class, 'status'])
        ->name('registrations.status');
});

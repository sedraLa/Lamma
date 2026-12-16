<?php

use Illuminate\Support\Facades\Route;
use Modules\Communities\Http\Controllers\CommunitiesController;

Route::middleware('auth')->group(function () {
    Route::resource('communities', CommunitiesController::class);
});
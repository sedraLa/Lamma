<?php

use Illuminate\Support\Facades\Route;
use Modules\Events\Http\Controllers\AttachmentController;
use Modules\Events\Http\Controllers\CommentController;
use Modules\Events\Http\Controllers\EventsController;
use Modules\Events\Http\Controllers\ReportController;

Route::middleware('auth')->group(function () {
    Route::resource('events', EventsController::class)->names('events');

    // Comments
    Route::post('events/{event}/comments',           [CommentController::class, 'storeForEvent'])
        ->name('events.comments.store');
    Route::post('communities/{community}/comments',  [CommentController::class, 'storeForCommunity'])
        ->name('communities.comments.store');
    Route::patch('comments/{comment}',               [CommentController::class, 'update'])
        ->name('comments.update');
    Route::delete('comments/{comment}',              [CommentController::class, 'destroy'])
        ->name('comments.destroy');

    // Attachments
    Route::post('events/{event}/attachments',        [AttachmentController::class, 'storeForEvent'])
        ->name('events.attachments.store');
    Route::post('comments/{comment}/attachments',    [AttachmentController::class, 'storeForComment'])
        ->name('comments.attachments.store');
    Route::delete('attachments/{attachment}',        [AttachmentController::class, 'destroy'])
        ->name('attachments.destroy');
    Route::get('attachments/{attachment}/download',  [AttachmentController::class, 'download'])
        ->name('attachments.download');

    // Reports
    Route::get('reports',                            [ReportController::class, 'index'])
        ->name('reports.index');
    Route::post('events/{event}/reports',            [ReportController::class, 'storeForEvent'])
        ->name('events.reports.store');
    Route::post('communities/{community}/reports',   [ReportController::class, 'storeForCommunity'])
        ->name('communities.reports.store');
    Route::post('comments/{comment}/reports',        [ReportController::class, 'storeForComment'])
        ->name('comments.reports.store');
    Route::patch('reports/{report}/review',          [ReportController::class, 'review'])
        ->name('reports.review');
});

<?php

use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketAttachmentController;
use App\Http\Controllers\TicketCommentController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('web')->group(function (): void {
    Route::middleware(['guest', 'throttle:10,1'])->group(function (): void {
        Route::post('/login', [SessionController::class, 'store']);
        Route::post('/register', [RegistrationController::class, 'store']);
    });

    Route::middleware('auth')->group(function (): void {
        Route::post('/logout', [SessionController::class, 'destroy']);
        Route::get('dashboard', DashboardController::class);
        Route::get('tickets/{ticket}/attachments/{file}', TicketAttachmentController::class)
            ->whereNumber('ticket')->name('tickets.attachments.download');
        Route::post('tickets/{ticket}/comments', [TicketCommentController::class, 'store'])->whereNumber('ticket');
        Route::apiResource('tickets', TicketController::class)->whereNumber('ticket');
    });
});

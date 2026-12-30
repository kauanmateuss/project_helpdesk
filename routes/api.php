<?php

use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\Auth\SessionController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('web')->group(function (): void {
    Route::middleware(['guest', 'throttle:10,1'])->group(function (): void {
        Route::post('/login', [SessionController::class, 'store']);
        Route::post('/register', [RegistrationController::class, 'store']);
    });

    Route::post('/logout', [SessionController::class, 'destroy'])->middleware('auth');
});

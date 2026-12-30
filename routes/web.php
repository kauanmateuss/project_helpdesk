<?php

use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\Auth\SessionController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'vue')->name('home');
Route::redirect('/vue', '/');
Route::view('/login', 'vue')->name('login');
Route::view('/register', 'vue')->name('register');
Route::view('/conta', 'vue')->middleware('auth')->name('account');

Route::prefix('api/v1')->group(function (): void {
    Route::middleware(['guest', 'throttle:10,1'])->group(function (): void {
        Route::post('/login', [SessionController::class, 'store']);
        Route::post('/register', [RegistrationController::class, 'store']);
    });

    Route::post('/logout', [SessionController::class, 'destroy'])->middleware('auth');
});

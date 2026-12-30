<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'vue')->name('home');
Route::redirect('/vue', '/');
Route::view('/login', 'vue')->name('login');
Route::view('/register', 'vue')->name('register');
Route::view('/conta', 'vue')->middleware('auth')->name('account');
Route::middleware('auth')->group(function (): void {
    Route::view('/dashboard', 'vue')->name('dashboard');
    Route::view('/chamados', 'vue')->name('chamados');
    Route::view('/chamados/novo', 'vue');
    Route::view('/chamados/{ticket}', 'vue')->whereNumber('ticket');
    Route::view('/chamados/{ticket}/editar', 'vue')->whereNumber('ticket');
});

<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'vue')->name('home');
Route::redirect('/vue', '/');
Route::view('/login', 'vue')->name('login');
Route::view('/register', 'vue')->name('register');
Route::view('/conta', 'vue')->middleware('auth')->name('account');

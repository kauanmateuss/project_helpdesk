<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'vue')->name('home');
Route::redirect('/vue', '/');

<?php

use Illuminate\Support\Facades\Route;
use Modules\Public\Http\Controllers\HomeController;

Route::get('/', HomeController::class)->name('home');

Route::view('/photo-credits', 'public::photo-credits')->name('photo-credits');

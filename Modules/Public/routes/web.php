<?php

use Illuminate\Support\Facades\Route;
use Modules\Public\Http\Controllers\DealsController;
use Modules\Public\Http\Controllers\HomeController;

Route::get('/', HomeController::class)->name('home');
Route::get('/deals', [DealsController::class, 'index'])->name('deals.index');
Route::post('/deals/{coupon}/claim', [DealsController::class, 'claim'])
    ->middleware(['auth', 'role:wisatawan'])
    ->whereNumber('coupon')
    ->name('deals.claim');

Route::view('/photo-credits', 'public::photo-credits')->name('photo-credits');

<?php

// REST API baca pemesanan wisatawan untuk integrasi ulasan.

\Illuminate\Support\Facades\Route::middleware('auth:sanctum')
    ->group(function () {

        \Illuminate\Support\Facades\Route::get(
            'bookings',
            [
                \Modules\Bookings\Http\Controllers\PemesananBacaApiController::class,
                'index'
            ]
        )->name('integrasi.bookings.index');

        \Illuminate\Support\Facades\Route::get(
            'bookings/{booking}',
            [
                \Modules\Bookings\Http\Controllers\PemesananBacaApiController::class,
                'show'
            ]
        )->name('integrasi.bookings.show');

    });
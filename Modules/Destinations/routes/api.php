<?php

// REST API baca destinasi untuk integrasi ulasan.

\Illuminate\Support\Facades\Route::get(
    'destinations',
    [
        \Modules\Destinations\Http\Controllers\DestinasiBacaApiController::class,
        'index'
    ]
)->name('integrasi.destinations.index');

\Illuminate\Support\Facades\Route::get(
    'destinations/{product}',
    [
        \Modules\Destinations\Http\Controllers\DestinasiBacaApiController::class,
        'show'
    ]
)->name('integrasi.destinations.show');

// REST API foto destinasi publik.
\Illuminate\Support\Facades\Route::get(
    'destinations/{product}/foto',
    [
        \Modules\Destinations\Http\Controllers\DestinasiBacaApiController::class,
        'foto'
    ]
)->name('integrasi.destinations.foto');
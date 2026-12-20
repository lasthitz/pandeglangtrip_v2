<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\RegistrasiPengelolaController;
use App\Http\Controllers\Api\AuthApiController;

// REST API Registrasi Pengelola
Route::post('register/pengelola', [
    RegistrasiPengelolaController::class,
    'prosesPendaftaranApi'
])
    ->middleware('throttle:10,1')
    ->name('register.pengelola');

    // REST API Autentikasi Mobile
Route::prefix('auth')->group(function () {

    Route::post('register', [
        AuthApiController::class,
        'register'
    ])->middleware('throttle:10,1');

    Route::post('login', [
        AuthApiController::class,
        'login'
    ])->middleware('throttle:10,1');

    Route::middleware('auth:sanctum')->group(function () {

        Route::get('me', [
            AuthApiController::class,
            'me'
        ]);

        Route::post('logout', [
            AuthApiController::class,
            'logout'
        ]);

    });

});
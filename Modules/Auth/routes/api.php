<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\RegistrasiPengelolaController;

// REST API Registrasi Pengelola
Route::post('register/pengelola', [
    RegistrasiPengelolaController::class,
    'prosesPendaftaranApi'
])
    ->middleware('throttle:10,1')
    ->name('register.pengelola');
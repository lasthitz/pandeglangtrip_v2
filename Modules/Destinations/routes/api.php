<?php

use Illuminate\Support\Facades\Route;
use Modules\Destinations\Http\Controllers\DestinasiBacaApiController;

// REST API foto destinasi publik (UC-03 / UC-05).
// Endpoint GET /api/destinations dan /api/destinations/{product} tetap dikelola di routes/api.php.
Route::get(
    'destinations/{product}/foto',
    [DestinasiBacaApiController::class, 'foto']
)->name('integrasi.destinations.foto');

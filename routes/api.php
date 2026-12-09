<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\BookingApiController;
use App\Http\Controllers\Api\CatalogApiController;
use Illuminate\Support\Facades\Route;

// Public Tourist Catalog & Auth (FK-01, FK-02)
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthApiController::class, 'register']);
    Route::post('/login', [AuthApiController::class, 'login']);
});

Route::get('/destinations', [CatalogApiController::class, 'destinations']);
Route::get('/destinations/{product}', [CatalogApiController::class, 'destinationShow']);
Route::get('/tours', [CatalogApiController::class, 'tours']);
Route::get('/tours/{product}', [CatalogApiController::class, 'tourShow']);

// Protected Tourist Routes (FK-01, FK-03, FK-04, FK-05)
Route::middleware(['auth:sanctum', 'role:wisatawan'])->group(function () {
    Route::get('/auth/me', [AuthApiController::class, 'me']);
    Route::post('/auth/logout', [AuthApiController::class, 'logout']);

    Route::post('/destinations/{product}/bookings', [BookingApiController::class, 'storeDestination']);
    Route::post('/tours/{product}/bookings', [BookingApiController::class, 'storeTour']);

    Route::get('/bookings', [BookingApiController::class, 'index']);
    Route::get('/bookings/{booking}', [BookingApiController::class, 'show']);
    Route::post('/bookings/{booking}/payment', [BookingApiController::class, 'confirmPayment']);
    Route::post('/bookings/{booking}/cancel', [BookingApiController::class, 'cancel']);
    Route::get('/bookings/{booking}/ticket', [BookingApiController::class, 'ticket']);
    Route::get('/bookings/{booking}/ticket.pdf', [BookingApiController::class, 'ticketPdf']);
});

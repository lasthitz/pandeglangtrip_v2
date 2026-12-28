<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\BookingApiController;
use App\Http\Controllers\Api\CatalogApiController;
use App\Http\Controllers\Api\CouponApiController;
use Illuminate\Support\Facades\Route;

// Public Tourist Catalog & Auth (FK-01, FK-02, FK-06)
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthApiController::class, 'register']);
    Route::post('/login', [AuthApiController::class, 'login']);
});

Route::get('/destinations', [CatalogApiController::class, 'destinations']);
Route::get('/destinations/{product}', [CatalogApiController::class, 'destinationShow']);
Route::get('/tours', [CatalogApiController::class, 'tours']);
Route::get('/tours/{product}', [CatalogApiController::class, 'tourShow']);
Route::get('/deals', [CouponApiController::class, 'index']);

// Protected Shared Auth Routes (Wisatawan & Pengelola)
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/auth/me', [AuthApiController::class, 'me']);
    Route::post('/auth/logout', [AuthApiController::class, 'logout']);
});

// Protected Tourist Routes (FK-01, FK-03, FK-04, FK-05, FK-06)
Route::middleware(['auth:sanctum', 'role:wisatawan'])->group(function () {

    Route::post('/deals/{coupon}/claim', [CouponApiController::class, 'claim']);
    Route::get('/my-coupon', [CouponApiController::class, 'myCoupon']);
    Route::post('/deals/validate', [CouponApiController::class, 'validateCoupon']);

    Route::post('/destinations/{product}/bookings', [BookingApiController::class, 'storeDestination']);
    Route::post('/tours/{product}/bookings', [BookingApiController::class, 'storeTour']);

    Route::get('/bookings', [BookingApiController::class, 'index']);
    Route::get('/bookings/{booking}', [BookingApiController::class, 'show']);
    Route::post('/bookings/{booking}/payment', [BookingApiController::class, 'confirmPayment']);
    Route::post('/bookings/{booking}/cancel', [BookingApiController::class, 'cancel']);
    Route::get('/bookings/{booking}/ticket', [BookingApiController::class, 'ticket']);
    Route::get('/bookings/{booking}/ticket.pdf', [BookingApiController::class, 'ticketPdf']);
});

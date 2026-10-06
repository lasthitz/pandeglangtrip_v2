<?php

use Illuminate\Support\Facades\Route;
use Modules\Payments\Http\Controllers\PaymentController;

Route::middleware(['auth', 'role:wisatawan'])->group(function () {
    Route::get('/bookings/{booking}/payment', [PaymentController::class, 'show'])->whereNumber('booking')->name('payments.show');
    Route::post('/bookings/{booking}/payment', [PaymentController::class, 'confirm'])->whereNumber('booking')->name('payments.confirm');
    Route::get('/bookings/{booking}/payment/success', [PaymentController::class, 'success'])->whereNumber('booking')->name('payments.success');
});

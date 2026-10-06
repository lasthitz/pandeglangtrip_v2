<?php
use Illuminate\Support\Facades\Route;
use Modules\Payments\Http\Controllers\PaymentController;
Route::get('/bookings/{booking}/payment',[PaymentController::class,'show'])->middleware(['auth','role:wisatawan'])->whereNumber('booking')->name('payments.show');
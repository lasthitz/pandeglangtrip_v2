<?php
use Illuminate\Support\Facades\Route;
use Modules\Bookings\Http\Controllers\BookingController;
Route::middleware(['auth','role:wisatawan'])->group(function(){
    Route::post('/destinations/{product}/bookings',[BookingController::class,'destination'])->whereNumber('product')->name('bookings.destinations.store');
    Route::post('/tours/{product}/bookings',[BookingController::class,'tour'])->whereNumber('product')->name('bookings.tours.store');
});
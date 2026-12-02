<?php

use Illuminate\Support\Facades\Route;
use Modules\Bookings\Http\Controllers\BookingController;
use Modules\Bookings\Http\Controllers\HistoryController;
use Modules\Bookings\Http\Controllers\TransactionController;

Route::middleware(['auth', 'role:wisatawan'])->group(function () {
    Route::post('/destinations/{product}/bookings', [BookingController::class, 'destination'])->whereNumber('product')->name('bookings.destinations.store');
    Route::post('/tours/{product}/bookings', [BookingController::class, 'tour'])->whereNumber('product')->name('bookings.tours.store');
    Route::get('/bookings', [HistoryController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [HistoryController::class, 'show'])->whereNumber('booking')->name('bookings.show');
    Route::get('/bookings/{booking}/ticket', [HistoryController::class, 'ticket'])->whereNumber('booking')->name('bookings.ticket');
    Route::get('/bookings/{booking}/ticket/pdf', [HistoryController::class, 'ticketPdf'])->whereNumber('booking')->name('bookings.ticket.pdf');
    Route::post('/bookings/{booking}/cancel', [HistoryController::class, 'cancel'])->whereNumber('booking')->name('bookings.cancel');
});
Route::get('/pengelola/transactions', [TransactionController::class, 'index'])->middleware(['auth', 'role:pengelola'])->name('pengelola.transactions.index');

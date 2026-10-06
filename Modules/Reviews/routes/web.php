<?php

use Illuminate\Support\Facades\Route;
use Modules\Reviews\Http\Controllers\ReviewController;

Route::post('/bookings/{booking}/review', [ReviewController::class, 'store'])->middleware(['auth', 'role:wisatawan'])->whereNumber('booking')->name('reviews.store');

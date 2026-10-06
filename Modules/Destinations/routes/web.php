<?php

use Illuminate\Support\Facades\Route;
use Modules\Destinations\Http\Controllers\DestinationsController;
use Modules\Destinations\Http\Controllers\ProductController;
use Modules\Destinations\Http\Controllers\ScheduleController;

Route::get('/destinations', [DestinationsController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{product}', [DestinationsController::class, 'show'])->whereNumber('product')->name('destinations.show');
Route::prefix('pengelola')->name('pengelola.')->middleware(['auth', 'role:pengelola'])->group(function () {
    Route::resource('destinations', ProductController::class)->except('show')->parameters(['destinations' => 'product']);
    Route::resource('destinations.schedules', ScheduleController::class)->except('show')->parameters(['destinations' => 'product']);
});

<?php

use Illuminate\Support\Facades\Route;
use Modules\Tours\Http\Controllers\ProductController;
use Modules\Tours\Http\Controllers\ScheduleController;
use Modules\Tours\Http\Controllers\ToursController;

Route::get('/tours', [ToursController::class, 'index'])->name('tours.index');
Route::get('/tours/{product}', [ToursController::class, 'show'])->whereNumber('product')->name('tours.show');
Route::prefix('pengelola')->name('pengelola.')->middleware(['auth', 'role:pengelola'])->group(function () {
    Route::resource('tours', ProductController::class)->except('show')->parameters(['tours' => 'product']);
    Route::resource('tours.schedules', ScheduleController::class)->except('show')->parameters(['tours' => 'product']);
});

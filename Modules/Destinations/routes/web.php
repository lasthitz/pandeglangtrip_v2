<?php

use Illuminate\Support\Facades\Route;
use Modules\Destinations\Http\Controllers\DestinationsController;
use Modules\Destinations\Http\Controllers\ProductController;
use Modules\Destinations\Http\Controllers\ScheduleController;

Route::get('/destinations', [DestinationsController::class, 'index'])->name('destinations.index');
Route::get('/destinations/{product}', [DestinationsController::class, 'show'])->whereNumber('product')->name('destinations.show');
Route::prefix('pengelola')->name('pengelola.')->middleware(['auth', 'role:pengelola'])->group(function () {
       // Integrasi navigasi destinasi lama ke UC-03
    Route::get('destinations', function () {
        return redirect()->route('pengelola.tiket-destinasi.index');
    })->name('destinations.index');

    Route::get('destinations/create', function () {
        return redirect()->route('pengelola.tiket-destinasi.tambah');
    })->name('destinations.create');

    Route::get('destinations/{product}/edit', function ($product) {
        return redirect()->route(
            'pengelola.tiket-destinasi.ubah',
            [
                'idTiket' => $product,
                'bagian' => 'informasi',
            ]
        );
    })->whereNumber('product')->name('destinations.edit');

    // Mencegah penyimpanan melalui CRUD lama
    Route::post('destinations', function () {
        abort(403, 'Gunakan menu Kelola Tiket Destinasi.');
    })->name('destinations.store');

    Route::match(['put', 'patch'], 'destinations/{product}', function ($product) {
        abort(403, 'Gunakan menu Kelola Tiket Destinasi.');
    })->whereNumber('product')->name('destinations.update');

    Route::delete('destinations/{product}', function ($product) {
        abort(403, 'Gunakan menu Kelola Tiket Destinasi.');
    })->whereNumber('product')->name('destinations.destroy');
    Route::resource('destinations.schedules', ScheduleController::class)->except('show')->parameters(['destinations' => 'product']);
});

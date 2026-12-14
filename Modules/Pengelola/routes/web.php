<?php

use Illuminate\Support\Facades\Route;
use Modules\Pengelola\Http\Controllers\CouponController;
use Modules\Pengelola\Http\Controllers\DashboardController;

Route::middleware(['auth', 'role:pengelola'])->group(function () {
    Route::get('/pengelola/dashboard', DashboardController::class)->name('pengelola.dashboard');

    Route::get('/pengelola/coupons', [CouponController::class, 'index'])->name('pengelola.coupons.index');
    Route::get('/pengelola/coupons/create', [CouponController::class, 'create'])->name('pengelola.coupons.create');
    Route::post('/pengelola/coupons', [CouponController::class, 'store'])->name('pengelola.coupons.store');
    Route::get('/pengelola/coupons/{coupon}/edit', [CouponController::class, 'edit'])->name('pengelola.coupons.edit');
    Route::put('/pengelola/coupons/{coupon}', [CouponController::class, 'update'])->name('pengelola.coupons.update');
    Route::patch('/pengelola/coupons/{coupon}/toggle', [CouponController::class, 'toggle'])->name('pengelola.coupons.toggle');
    Route::delete('/pengelola/coupons/{coupon}', [CouponController::class, 'destroy'])->name('pengelola.coupons.destroy');
});

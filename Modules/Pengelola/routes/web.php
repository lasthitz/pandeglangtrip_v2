<?php

use Illuminate\Support\Facades\Route;
use Modules\Pengelola\Http\Controllers\DashboardController;

Route::get('/pengelola/dashboard', DashboardController::class)->middleware(['auth', 'role:pengelola'])->name('pengelola.dashboard');

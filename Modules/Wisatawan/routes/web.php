<?php

use Illuminate\Support\Facades\Route;
use Modules\Wisatawan\Http\Controllers\DashboardController;

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'role:wisatawan'])->name('dashboard');

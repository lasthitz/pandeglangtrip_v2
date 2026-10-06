<?php

use Illuminate\Support\Facades\Route;
use Modules\Reports\Http\Controllers\ReportsController;

Route::get('/pengelola/reports', [ReportsController::class, 'index'])->middleware(['auth', 'role:pengelola'])->name('pengelola.reports.index');

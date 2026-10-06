<?php

use Illuminate\Support\Facades\Route;
use Modules\Public\Http\Controllers\HomeController;

Route::get('/', HomeController::class)->name('home');

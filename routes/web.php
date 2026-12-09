<?php

use Illuminate\Support\Facades\Route;

// Routes are registered by HMVC modules.
Route::get('/mobile', fn () => redirect('/mobile/index.html'));

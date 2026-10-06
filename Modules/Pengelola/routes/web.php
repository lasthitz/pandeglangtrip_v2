<?php
use Illuminate\Support\Facades\Route;
Route::view('/pengelola/dashboard','pengelola::index')->middleware(['auth','role:pengelola'])->name('pengelola.dashboard');
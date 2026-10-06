<?php
use Illuminate\Support\Facades\Route;
Route::view('/dashboard','wisatawan::index')->middleware(['auth','role:wisatawan'])->name('dashboard');
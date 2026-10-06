<?php
use Illuminate\Support\Facades\Route;
use Modules\Destinations\Http\Controllers\DestinationsController;
Route::get('/destinations',[DestinationsController::class,'index'])->name('destinations.index');
Route::get('/destinations/{product}',[DestinationsController::class,'show'])->whereNumber('product')->name('destinations.show');
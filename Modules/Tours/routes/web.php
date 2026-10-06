<?php
use Illuminate\Support\Facades\Route;
use Modules\Tours\Http\Controllers\ToursController;
Route::get('/tours',[ToursController::class,'index'])->name('tours.index');
Route::get('/tours/{product}',[ToursController::class,'show'])->whereNumber('product')->name('tours.show');
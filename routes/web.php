<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('html101');
});

Route::get('/view2', function () {
    return view('myview2');
});

Route::get('/controller', [App\Http\Controllers\MyControllers::class, 'INDEX']);
Route::post('/controller', [App\Http\Controllers\MyControllers::class, 'process']);

Route::get('/workshop', [\App\Http\Controllers\WorkshopController::class, 'index']);
Route::post('/workshop/store', [\App\Http\Controllers\WorkshopController::class, 'store'])->name('workshop.store');

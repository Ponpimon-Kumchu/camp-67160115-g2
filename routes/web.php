<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('html101');
});

Route::get('/view2', function () {
    return view('myview2');
});

Route::get('/controller', [App\Http\Controllers\MyControllers::class, 'index']);
Route::post('/controller', [App\Http\Controllers\MyControllers::class, 'process']);

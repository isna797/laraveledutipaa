<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BukuController;

Route::get('/home', [HomeController::class, 'index']);
Route::post('/submit', [HomeController::class, 'submit']);
Route::get('/buku', [BukuController::class, 'index']);

Route::get('/', function () {
    return redirect('/home');
});

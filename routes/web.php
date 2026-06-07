<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DivisiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    //Route Divisi
    Route::get('/divisi', [DivisiController::class, 'index'])->name('divisi');
});

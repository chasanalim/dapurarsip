<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Dashboard2Controller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/catalogs-acquisition', [DashboardController::class, 'catalogsAcquisition'])->name('catalogs-acquisition');
});

Route::get('/dashboard2', [Dashboard2Controller::class, 'index'])->name('dashboard2');

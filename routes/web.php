<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard.catalogs-acquisition');
})->name('home');

Route::prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('dashboard.catalogs-acquisition');
    })->name('index');
    Route::get('/catalogs-acquisition', [DashboardController::class, 'catalogsAcquisition'])->name('catalogs-acquisition');
    Route::get('/catalogs-sirculation', [DashboardController::class, 'catalogsCirculation'])->name('catalogs-sirculation');
});

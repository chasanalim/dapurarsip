<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\FormController;
use Illuminate\Support\Facades\Route;

// ROUTE LOGIN + REGISTER (guest) dan logout (auth)
Route::middleware('web')->group(function () {
    require __DIR__.'/auth.php';
});

// HOME REDIRECT
Route::get('/', function () {
    return redirect()->route('dashboard.catalogs-acquisition');
})->name('home');

// DASHBOARD ROUTES (harus login)
Route::prefix('dashboard')->name('dashboard.')->middleware('guard')->group(function () {
    Route::get('/', function () {
        return redirect()->route('dashboard.catalogs-acquisition');
    })->name('index');

    Route::get('/catalogs-acquisition', [DashboardController::class, 'catalogsAcquisition'])
        ->middleware('role:3')->name('catalogs-acquisition');

    Route::get('/catalogs-sirculation', [DashboardController::class, 'catalogsCirculation'])
        ->name('catalogs-sirculation');
});

Route::prefix('survey')->name('survey.')->group(function () {
    Route::resource('/forms', FormController::class);
});



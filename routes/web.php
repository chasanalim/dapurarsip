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

// ROUTE PROFILE (harus auth)
Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// HOME REDIRECT
Route::get('/', function () {
    return redirect()->route('dashboard.catalogs-acquisition');
})->name('home');

// DASHBOARD ROUTES (harus login)
Route::middleware('guard')->group(function () {
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/', function () {
            return redirect()->route('dashboard.catalogs-acquisition');
        })->name('index');
    
        Route::get('/catalogs-acquisition', [DashboardController::class, 'catalogsAcquisition'])
            ->name('catalogs-acquisition');
    
        Route::get('/catalogs-sirculation', [DashboardController::class, 'catalogsCirculation'])
            ->name('catalogs-sirculation');
    });
    
    Route::prefix('survey')->name('survey.')->group(function () {
        Route::resource('/forms', FormController::class);
    });
});




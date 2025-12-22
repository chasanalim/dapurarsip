<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\SurveyResponseController;
use Illuminate\Support\Facades\Auth;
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
Route::middleware('guard')->group(function () {
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/', function () {
            return redirect()->route('dashboard.catalogs-acquisition');
        })->name('index');

        Route::get('/catalogs-acquisition', [DashboardController::class, 'catalogsAcquisition'])
            ->name('catalogs-acquisition');

        Route::get('/catalogs-sirculation', [DashboardController::class, 'catalogsCirculation'])
            ->name('catalogs-sirculation');

        Route::get('/guest-book', [DashboardController::class, 'guestBook'])
            ->name('guest-book');
    });

    Route::prefix('survey')->name('survey.')->group(function () {
        Route::resource('/forms', FormController::class);
        Route::resource('/fill', SurveyResponseController::class)->names('responses');
    });

    Route::resource('/survey', SurveyController::class);

});

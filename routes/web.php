<?php

use App\Http\Controllers\Api\V1\DataController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\GuestBookController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\SurveyResponseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ROUTE LOGIN + REGISTER (guest) dan logout (auth)
Route::middleware('web')->group(function () {
    require __DIR__.'/auth.php';
});

Route::get('/inlislite3', function () {
    return redirect()->away(env('APP_INLISLITE3_URL'));
})->name('inlislite3');

// HOME REDIRECT
Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->is_admin
            ? redirect()->route('dashboard.catalogs-acquisition')
            : redirect()->route('survey.responses.index');
    }

    return redirect()->route('login');
})->name('home');

// DASHBOARD ROUTES (harus login dan admin)
Route::middleware('guard')->group(function () {
    // Profile/Account Settings Routes
    Route::get('/account/settings', [ProfileController::class, 'settings'])->name('profile.settings');
    Route::put('/account/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    Route::middleware('admin')->group(function () {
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
    });

    Route::prefix('survey')->name('survey.')->group(function () {
        Route::resource('/forms', FormController::class);
        Route::resource('/fill', SurveyResponseController::class)->names('responses');
        Route::get('/unfilled-libraries/{surveyId}', [SurveyResponseController::class, 'unfilledLocationLibraries'])->name('responses.unfilled-libraries');
    });

    Route::resource('/survey', SurveyController::class);
    Route::get('/survey/{survey}/responses', [SurveyController::class, 'responses'])->name('survey.responses');

    // Library Routes
    Route::prefix('library')->name('library.')->group(function () {
        Route::get('/', [LibraryController::class, 'index'])->name('index');
        Route::get('/{id}', [LibraryController::class, 'show'])->name('show');
        Route::get('/location/{locationId}/guestbook/generate-token', [GuestBookController::class, 'generateToken'])
            ->name('location.guestbook.generate-token');
    });

    Route::prefix('api/v1')->group(function () {
        Route::get('/user', function (Request $request) {
            return $request->user();
        })->middleware('auth:sanctum');

        Route::prefix('data')->group(function () {
            Route::get('/surveys-location-libraries-avail', [DataController::class, 'surveysLocationLibrariesAvail']);
        });
    });
});

// Guest Book Routes (Public - No Auth Required)
Route::prefix('guestbook')->name('guestbook.')->group(function () {
    Route::get('/{locationId}/{token}', [GuestBookController::class, 'show'])->name('show');
    Route::post('/{locationId}/{token}', [GuestBookController::class, 'store'])->name('store');
    Route::post('/{locationId}/{token}/member', [GuestBookController::class, 'storeMemberVisit'])->name('store.member');
    Route::post('/{locationId}/{token}/group', [GuestBookController::class, 'storeGroupVisit'])->name('store.group');
    Route::get('/{locationId}/{token}/thankyou', [GuestBookController::class, 'thankYou'])->name('thankyou');
});

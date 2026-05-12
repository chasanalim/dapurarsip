<?php

use App\Http\Controllers\Api\V1\ChartController;
use App\Http\Controllers\Api\V1\DataController;
use App\Http\Controllers\GuestBookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    // Define your API v1 routes here
    Route::get('/berita', function () {
        $berita = Http::get('https://kedirikota.go.id/api/berita')->json();

        return response()->json($berita);
    });

    Route::prefix('charts')->group(function () {
        Route::get('/catalog-growth-monthly', [ChartController::class, 'catalogGrowthMonthly']);
        Route::get('/collection-growth-monthly', [ChartController::class, 'collectionGrowthMonthly']);
        Route::get('/catalog-collection-by-location', [ChartController::class, 'catalogCollectionByLocation']);
        Route::get('/cetak-loan-growth-monthly', [ChartController::class, 'cetakLoanGrowthMonthly']);
        Route::get('/loan-catalog-collection-by-location', [ChartController::class, 'loanCatalogCollectionByLocation']);
        Route::get('/visit-trend', [ChartController::class, 'visitTrend']);
        Route::get('/visitor-distribution', [ChartController::class, 'visitorDistribution']);
        Route::get('/age-gender-distribution', [ChartController::class, 'ageGenderDistribution']);
        Route::get('/gender-membership', [ChartController::class, 'genderMembership']);
        Route::get('/job-category', [ChartController::class, 'jobCategory']);
        Route::get('/visitors/heatmap', [ChartController::class, 'visitorHeatmap']);
    });

    Route::prefix('data')->group(function () {
        Route::get('/location-libraries', [DataController::class, 'locationLibraries']);
    });

    // Guestbook API
    Route::get('/member-info', [GuestBookController::class, 'getMemberInfo']);
});

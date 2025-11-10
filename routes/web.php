<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return view('pages.dashboard.index');
})->name('dashboard');

// Example catalog routes to demonstrate auto breadcrumb
Route::prefix('catalogs')->name('catalogs.')->group(function () {
    Route::get('/', function () {
        return view('pages.catalogs.index');
    })->name('index');

    Route::get('/create', function () {
        return view('pages.catalogs.create');
    })->name('create');

    Route::get('/{catalog}', function (App\Models\Catalog $catalog) {
        return view('pages.catalogs.show', compact('catalog'));
    })->name('show');

    Route::get('/{catalog}/edit', function (App\Models\Catalog $catalog) {
        return view('pages.catalogs.edit', compact('catalog'));
    })->name('edit');
});

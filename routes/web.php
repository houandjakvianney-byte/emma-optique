<?php

use App\Http\Controllers\ProductCatalogController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Pages publiques
|--------------------------------------------------------------------------
*/

Route::get('/', [ProductCatalogController::class, 'home'])
    ->name('home');

/*
|--------------------------------------------------------------------------
| Catalogue public
|--------------------------------------------------------------------------
*/

Route::get('/catalogue', [ProductCatalogController::class, 'index'])
    ->name('catalog.index');

Route::get('/catalogue/{category:slug}', [ProductCatalogController::class, 'category'])
    ->name('catalog.category');

Route::get('/produit/{product:slug}', [ProductCatalogController::class, 'show'])
    ->name('products.show');

/*
|--------------------------------------------------------------------------
| Espace client
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
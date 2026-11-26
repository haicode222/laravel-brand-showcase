<?php

use App\Http\Controllers\Api\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:api')->name('api.v1.')->group(function (): void {
    // Public Admin Authentication
    Route::post('/auth/login', [AuthController::class, 'login'])
        ->middleware('throttle:admin-login')
        ->name('auth.login');

    // Protected Admin Auth & Profile (Sanctum Bearer Token)
    Route::middleware('auth:sanctum')->prefix('auth')->name('auth.')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/me', [AuthController::class, 'me'])->name('me');
        Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile');
        Route::put('/password', [AuthController::class, 'changePassword'])->name('password');
    });

    // Public Guest Showcase APIs
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products/batch', [ProductController::class, 'batch'])->name('products.batch');
    Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

    // Protected Admin CMS APIs (Sanctum Bearer Token)
    Route::prefix('admin')->middleware('auth:sanctum')->name('admin.')->group(function (): void {
        Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}', [AdminCategoryController::class, 'show'])->name('categories.show');
        Route::match(['put', 'patch'], '/categories/{category}', [AdminCategoryController::class, 'update'])
            ->name('categories.update');
        Route::patch('/categories/{category}/toggle-visibility', [AdminCategoryController::class, 'toggleVisibility'])
            ->name('categories.toggle-visibility');
        Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
        Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}', [AdminProductController::class, 'show'])->name('products.show');
        Route::match(['put', 'patch'], '/products/{product}', [AdminProductController::class, 'update'])
            ->name('products.update');
        Route::patch('/products/{product}/toggle-feature', [AdminProductController::class, 'toggleFeature'])
            ->name('products.toggle-feature');
        Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    });
});

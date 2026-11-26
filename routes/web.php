<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\ProductController as ClientProductController;
use App\Http\Controllers\Client\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('client.home');
Route::get('/about', [HomeController::class, 'about'])->name('client.about');
Route::get('/products', [ClientProductController::class, 'index'])->name('client.products.index');
Route::get('/category/{slug}', [ClientProductController::class, 'byCategory'])->name('client.products.category');
Route::get('/search', [ClientProductController::class, 'search'])->name('client.products.search');
Route::get('/products/{slug}', [ClientProductController::class, 'show'])->name('client.products.show');
Route::get('/wishlist', [WishlistController::class, 'index'])->name('client.wishlist.index');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:admin-login')
        ->name('login.submit');

    Route::middleware('admin.auth')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::patch('/categories/{category}/toggle-visibility', [CategoryController::class, 'toggleVisibility'])
            ->name('categories.toggle-visibility');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::patch('/products/{product}/toggle-feature', [ProductController::class, 'toggleFeature'])
            ->name('products.toggle-feature');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        Route::get('/profile', [AuthController::class, 'editProfile'])->name('profile.edit');
        Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
        Route::put('/profile/password', [AuthController::class, 'changePassword'])->name('profile.password');
        Route::delete('/profile/sessions/{sessionId}', [AuthController::class, 'destroySession'])
            ->where('sessionId', '[A-Za-z0-9\-_]+')
            ->name('profile.sessions.destroy');
        Route::post('/profile/logout-other-devices', [AuthController::class, 'logoutOtherDevices'])
            ->name('profile.logout-other-devices');
    });
});

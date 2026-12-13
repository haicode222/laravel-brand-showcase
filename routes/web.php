<?php

use App\Http\Controllers\Admin\AccessController;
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
Route::view('/docs/api', 'docs.swagger')->name('docs.api');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:admin-login')
        ->name('login.submit');

    Route::middleware('admin.auth')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->middleware('permission:dashboard.view')
            ->name('dashboard');

        Route::get('/categories', [CategoryController::class, 'index'])
            ->middleware('permission:categories.view')
            ->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])
            ->middleware('permission:categories.create')
            ->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])
            ->middleware('permission:categories.update')
            ->name('categories.update');
        Route::patch('/categories/{category}/toggle-visibility', [CategoryController::class, 'toggleVisibility'])
            ->middleware('permission:categories.toggle_visibility')
            ->name('categories.toggle-visibility');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
            ->middleware('permission:categories.delete')
            ->name('categories.destroy');

        Route::get('/products', [ProductController::class, 'index'])
            ->middleware('permission:products.view')
            ->name('products.index');
        Route::get('/products/create', [ProductController::class, 'create'])
            ->middleware('permission:products.create')
            ->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])
            ->middleware('permission:products.create')
            ->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
            ->middleware('permission:products.update')
            ->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])
            ->middleware('permission:products.update')
            ->name('products.update');
        Route::patch('/products/{product}/toggle-feature', [ProductController::class, 'toggleFeature'])
            ->middleware('permission:products.toggle_feature')
            ->name('products.toggle-feature');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])
            ->middleware('permission:products.delete')
            ->name('products.destroy');

        Route::middleware('permission:profile.manage')->group(function (): void {
            Route::get('/profile', [AuthController::class, 'editProfile'])->name('profile.edit');
            Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
            Route::put('/profile/password', [AuthController::class, 'changePassword'])->name('profile.password');
            Route::delete('/profile/sessions/{sessionId}', [AuthController::class, 'destroySession'])
                ->where('sessionId', '[A-Za-z0-9\-_]+')
                ->name('profile.sessions.destroy');
            Route::post('/profile/logout-other-devices', [AuthController::class, 'logoutOtherDevices'])
                ->name('profile.logout-other-devices');
        });

        Route::prefix('access')->name('access.')->group(function (): void {
            Route::get('/', [AccessController::class, 'index'])
                ->middleware('permission:users.manage')
                ->name('index');
            Route::post('/users', [AccessController::class, 'storeUser'])
                ->middleware('permission:users.manage')
                ->name('users.store');
            Route::patch('/users/{targetUser}/role', [AccessController::class, 'updateUserRole'])
                ->middleware('permission:users.manage')
                ->name('users.role');
            Route::put('/roles/{role}/permissions', [AccessController::class, 'updateRolePermissions'])
                ->middleware('permission:roles.manage')
                ->name('roles.permissions');
        });
    });
});

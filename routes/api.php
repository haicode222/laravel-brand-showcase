<?php

use App\Http\Controllers\Api\Admin\AccessController as AdminAccessController;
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
        Route::get('/me', [AuthController::class, 'me'])
            ->middleware('permission:profile.manage')
            ->name('me');
        Route::put('/profile', [AuthController::class, 'updateProfile'])
            ->middleware('permission:profile.manage')
            ->name('profile');
        Route::put('/password', [AuthController::class, 'changePassword'])
            ->middleware('permission:profile.manage')
            ->name('password');
    });

    // Public Guest Showcase APIs
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products/batch', [ProductController::class, 'batch'])->name('products.batch');
    Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

    // Protected Admin CMS APIs (Sanctum Bearer Token + RBAC Permissions)
    Route::prefix('admin')->middleware('auth:sanctum')->name('admin.')->group(function (): void {
        Route::get('/categories', [AdminCategoryController::class, 'index'])
            ->middleware('permission:categories.view')
            ->name('categories.index');
        Route::post('/categories', [AdminCategoryController::class, 'store'])
            ->middleware('permission:categories.create')
            ->name('categories.store');
        Route::get('/categories/{category}', [AdminCategoryController::class, 'show'])
            ->middleware('permission:categories.view')
            ->name('categories.show');
        Route::match(['put', 'patch'], '/categories/{category}', [AdminCategoryController::class, 'update'])
            ->middleware('permission:categories.update')
            ->name('categories.update');
        Route::patch('/categories/{category}/toggle-visibility', [AdminCategoryController::class, 'toggleVisibility'])
            ->middleware('permission:categories.toggle_visibility')
            ->name('categories.toggle-visibility');
        Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])
            ->middleware('permission:categories.delete')
            ->name('categories.destroy');

        Route::get('/products', [AdminProductController::class, 'index'])
            ->middleware('permission:products.view')
            ->name('products.index');
        Route::post('/products', [AdminProductController::class, 'store'])
            ->middleware('permission:products.create')
            ->name('products.store');
        Route::get('/products/{product}', [AdminProductController::class, 'show'])
            ->middleware('permission:products.view')
            ->name('products.show');
        Route::match(['put', 'patch'], '/products/{product}', [AdminProductController::class, 'update'])
            ->middleware('permission:products.update')
            ->name('products.update');
        Route::patch('/products/{product}/toggle-feature', [AdminProductController::class, 'toggleFeature'])
            ->middleware('permission:products.toggle_feature')
            ->name('products.toggle-feature');
        Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])
            ->middleware('permission:products.delete')
            ->name('products.destroy');

        Route::prefix('access')->name('access.')->group(function (): void {
            Route::get('/users', [AdminAccessController::class, 'users'])
                ->middleware('permission:users.manage')
                ->name('users.index');
            Route::post('/users', [AdminAccessController::class, 'storeUser'])
                ->middleware('permission:users.manage')
                ->name('users.store');
            Route::patch('/users/{targetUser}/role', [AdminAccessController::class, 'updateUserRole'])
                ->middleware('permission:users.manage')
                ->name('users.role');
            Route::get('/roles', [AdminAccessController::class, 'roles'])
                ->middleware('permission:roles.manage')
                ->name('roles.index');
            Route::put('/roles/{role}/permissions', [AdminAccessController::class, 'updateRolePermissions'])
                ->middleware('permission:roles.manage')
                ->name('roles.permissions');
            Route::get('/audit-logs', [AdminAccessController::class, 'auditLogs'])
                ->middleware('permission:roles.manage')
                ->name('audit-logs.index');
        });
    });
});

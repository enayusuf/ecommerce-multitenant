<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {

    // Sanctum CSRF cookie route
    Route::get('/sanctum/csrf-cookie', [\Laravel\Sanctum\Http\Controllers\CsrfCookieController::class, 'show']);

    Route::prefix('api')->group(function () {
        Route::get('/user', function (Illuminate\Http\Request $request) {
            return $request->user()->load('roles');
        })->middleware('auth:sanctum');

        // Product routes (public)
        Route::get('/products', [\App\Http\Controllers\Api\ProductController::class, 'index']);
        Route::get('/products/{product}', [\App\Http\Controllers\Api\ProductController::class, 'show']);

        // Protected product management routes (admin only)
        Route::middleware(['auth:sanctum', 'admin'])->group(function () {
            Route::post('/products', [\App\Http\Controllers\Api\ProductController::class, 'store']);
            Route::put('/products/{product}', [\App\Http\Controllers\Api\ProductController::class, 'update']);
            Route::delete('/products/{product}', [\App\Http\Controllers\Api\ProductController::class, 'destroy']);
        });
    });

    require __DIR__.'/auth.php';

    Route::get('/{any?}', function () {
        return view('app');
    })->where('any', '.*');
});

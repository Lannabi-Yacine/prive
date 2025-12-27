<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CampaignController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\DeviceController;
use App\Http\Controllers\Api\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Api\Admin\CampaignController as AdminCampaignController;
use App\Http\Controllers\Api\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Api\Admin\AnalyticsController as AdminAnalyticsController;

/*
|--------------------------------------------------------------------------
| API Routes v1
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // 🔹 TEMPORARY PUBLIC ROUTE (TEST)
    Route::get('/ping', function () {
        return response()->json([
            'status' => 'ok',
            'message' => 'API v1 is alive'
        ]);
    });
    Route::get('/campaigns-test', [CampaignController::class, 'index']);
    /*
    |--------------------------------------------------------------------------
    | Authenticated Routes (Firebase)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['firebase.auth'])->group(function () {

        Route::post('/auth/login', [AuthController::class, 'login']);
        Route::get('/auth/profile', [AuthController::class, 'profile']);
        Route::put('/auth/profile', [AuthController::class, 'updateProfile']);

        Route::prefix('campaigns')->group(function () {
            Route::get('/', [CampaignController::class, 'index']);
            Route::get('/special', [CampaignController::class, 'special']);
            Route::get('/upcoming', [CampaignController::class, 'upcoming']);
            Route::get('/{id}', [CampaignController::class, 'show']);
        });

        Route::prefix('products')->group(function () {
            Route::get('/', [ProductController::class, 'index']);
            Route::get('/featured', [ProductController::class, 'featured']);
            Route::get('/{id}', [ProductController::class, 'show']);
        });

        Route::prefix('cart')->group(function () {
            Route::get('/', [CartController::class, 'index']);
            Route::post('/add', [CartController::class, 'add']);
            Route::put('/{cartItemId}', [CartController::class, 'update']);
            Route::delete('/{cartItemId}', [CartController::class, 'remove']);
            Route::delete('/', [CartController::class, 'clear']);
        });

        Route::prefix('orders')->group(function () {
            Route::get('/', [OrderController::class, 'index']);
            Route::get('/{id}', [OrderController::class, 'show']);
            Route::post('/', [OrderController::class, 'store']);
            Route::post('/{id}/cancel', [OrderController::class, 'cancel']);
        });

        Route::prefix('devices')->group(function () {
            Route::post('/register', [DeviceController::class, 'register']);
            Route::post('/unregister', [DeviceController::class, 'unregister']);
            Route::get('/', [DeviceController::class, 'list']);
        });

        Route::prefix('notifications')->group(function () {
            Route::get('/preferences', [DeviceController::class, 'getNotificationPreferences']);
            Route::put('/preferences', [DeviceController::class, 'updateNotificationPreferences']);
        });

        /*
        |--------------------------------------------------------------------------
        | Admin Routes
        |--------------------------------------------------------------------------
        */
        Route::middleware(['admin.only'])->prefix('admin')->group(function () {

            Route::get('/dashboard', [AdminDashboardController::class, 'index']);

            Route::prefix('analytics')->group(function () {
                Route::get('/sales', [AdminAnalyticsController::class, 'sales']);
                Route::get('/products', [AdminAnalyticsController::class, 'products']);
            });

            Route::apiResource('brands', AdminBrandController::class);
            Route::apiResource('campaigns', AdminCampaignController::class);
            Route::apiResource('products', AdminProductController::class);

            Route::prefix('orders')->group(function () {
                Route::get('/', [AdminOrderController::class, 'index']);
                Route::get('/{id}', [AdminOrderController::class, 'show']);
            });
        });
    });
});

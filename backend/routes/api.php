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

Route::prefix('v1')->group(function () {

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

        Route::middleware(['admin.only'])->prefix('admin')->group(function () {

            Route::prefix('dashboard')->group(function () {
                Route::get('/', [AdminDashboardController::class, 'index']);
                Route::get('/orders', [AdminDashboardController::class, 'orders']);
                Route::get('/revenue', [AdminDashboardController::class, 'revenue']);
                Route::get('/campaigns', [AdminDashboardController::class, 'campaigns']);
                Route::get('/users', [AdminDashboardController::class, 'users']);
                Route::get('/products', [AdminDashboardController::class, 'products']);
            });

            Route::prefix('analytics')->group(function () {
                Route::get('/sales', [AdminAnalyticsController::class, 'sales']);
                Route::get('/sales/per-day', [AdminAnalyticsController::class, 'salesPerDay']);
                Route::get('/sales/per-campaign', [AdminAnalyticsController::class, 'salesPerCampaign']);
                Route::get('/sales/top-products', [AdminAnalyticsController::class, 'topProducts']);
                Route::get('/sales/revenue-trend', [AdminAnalyticsController::class, 'revenueTrend']);

                Route::get('/products', [AdminAnalyticsController::class, 'products']);
                Route::get('/products/most-viewed', [AdminAnalyticsController::class, 'mostViewedProducts']);
                Route::get('/products/low-stock', [AdminAnalyticsController::class, 'lowStockProducts']);
                Route::get('/products/out-of-stock', [AdminAnalyticsController::class, 'outOfStockProducts']);
                Route::get('/products/best-sellers', [AdminAnalyticsController::class, 'bestSellers']);
                Route::get('/products/worst-performers', [AdminAnalyticsController::class, 'worstPerformers']);
            });

            Route::apiResource('brands', AdminBrandController::class);

            Route::apiResource('campaigns', AdminCampaignController::class);

            Route::apiResource('products', AdminProductController::class);

            Route::prefix('orders')->group(function () {
                Route::get('/', [AdminOrderController::class, 'index']);
                Route::get('/statistics', [AdminOrderController::class, 'statistics']);
                Route::get('/cod', [AdminOrderController::class, 'codOrders']);
                Route::get('/{id}', [AdminOrderController::class, 'show']);
                Route::put('/{id}/status', [AdminOrderController::class, 'updateStatus']);
                Route::post('/{id}/ship', [AdminOrderController::class, 'markAsShipped']);
                Route::post('/{id}/deliver', [AdminOrderController::class, 'markAsDelivered']);
                Route::put('/{id}/payment-status', [AdminOrderController::class, 'updatePaymentStatus']);
            });
        });
    });
});

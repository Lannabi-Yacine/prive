<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    protected $analyticsService;

    public function __construct(AnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    public function sales(Request $request): JsonResponse
    {
        $days = $request->input('days', 30);

        if ($days < 1 || $days > 365) {
            return response()->json([
                'success' => false,
                'message' => 'Days must be between 1 and 365',
            ], 400);
        }

        $analytics = $this->analyticsService->getSalesAnalytics($days);

        return response()->json([
            'success' => true,
            'data' => $analytics,
        ]);
    }

    public function salesPerDay(Request $request): JsonResponse
    {
        $days = $request->input('days', 30);
        $startDate = now()->subDays($days);

        $data = $this->analyticsService->getSalesPerDay($startDate);

        return response()->json([
            'success' => true,
            'data' => [
                'sales_per_day' => $data,
                'period' => [
                    'start_date' => $startDate->toDateString(),
                    'end_date' => now()->toDateString(),
                    'days' => $days,
                ],
            ],
        ]);
    }

    public function salesPerCampaign(): JsonResponse
    {
        $data = $this->analyticsService->getSalesPerCampaign();

        return response()->json([
            'success' => true,
            'data' => [
                'campaigns' => $data,
                'total_campaigns' => count($data),
            ],
        ]);
    }

    public function topProducts(Request $request): JsonResponse
    {
        $limit = $request->input('limit', 10);

        if ($limit < 1 || $limit > 100) {
            return response()->json([
                'success' => false,
                'message' => 'Limit must be between 1 and 100',
            ], 400);
        }

        $data = $this->analyticsService->getTopProducts($limit);

        return response()->json([
            'success' => true,
            'data' => [
                'products' => $data,
                'total' => count($data),
            ],
        ]);
    }

    public function revenueTrend(Request $request): JsonResponse
    {
        $days = $request->input('days', 30);
        $startDate = now()->subDays($days);

        $data = $this->analyticsService->getRevenueTrend($startDate);

        return response()->json([
            'success' => true,
            'data' => [
                'trend' => $data,
                'period' => [
                    'start_date' => $startDate->toDateString(),
                    'end_date' => now()->toDateString(),
                    'days' => $days,
                ],
            ],
        ]);
    }

    public function products(): JsonResponse
    {
        $analytics = $this->analyticsService->getProductAnalytics();

        return response()->json([
            'success' => true,
            'data' => $analytics,
        ]);
    }

    public function mostViewedProducts(Request $request): JsonResponse
    {
        $limit = $request->input('limit', 10);

        if ($limit < 1 || $limit > 100) {
            return response()->json([
                'success' => false,
                'message' => 'Limit must be between 1 and 100',
            ], 400);
        }

        $data = $this->analyticsService->getMostViewedProducts($limit);

        return response()->json([
            'success' => true,
            'data' => [
                'products' => $data,
                'total' => count($data),
            ],
        ]);
    }

    public function lowStockProducts(Request $request): JsonResponse
    {
        $threshold = $request->input('threshold', 10);

        if ($threshold < 1 || $threshold > 100) {
            return response()->json([
                'success' => false,
                'message' => 'Threshold must be between 1 and 100',
            ], 400);
        }

        $data = $this->analyticsService->getLowStockProducts($threshold);

        return response()->json([
            'success' => true,
            'data' => [
                'products' => $data,
                'total' => count($data),
                'threshold' => $threshold,
            ],
        ]);
    }

    public function outOfStockProducts(): JsonResponse
    {
        $data = $this->analyticsService->getOutOfStockProducts();

        return response()->json([
            'success' => true,
            'data' => [
                'products' => $data,
                'total' => count($data),
            ],
        ]);
    }

    public function bestSellers(Request $request): JsonResponse
    {
        $limit = $request->input('limit', 10);

        if ($limit < 1 || $limit > 100) {
            return response()->json([
                'success' => false,
                'message' => 'Limit must be between 1 and 100',
            ], 400);
        }

        $data = $this->analyticsService->getBestSellingProducts($limit);

        return response()->json([
            'success' => true,
            'data' => [
                'products' => $data,
                'total' => count($data),
            ],
        ]);
    }

    public function worstPerformers(Request $request): JsonResponse
    {
        $limit = $request->input('limit', 10);

        if ($limit < 1 || $limit > 100) {
            return response()->json([
                'success' => false,
                'message' => 'Limit must be between 1 and 100',
            ], 400);
        }

        $data = $this->analyticsService->getWorstPerformingProducts($limit);

        return response()->json([
            'success' => true,
            'data' => [
                'products' => $data,
                'total' => count($data),
            ],
        ]);
    }
}

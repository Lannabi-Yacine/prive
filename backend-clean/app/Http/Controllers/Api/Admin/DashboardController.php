<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    protected $analyticsService;

    public function __construct(AnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    public function index(): JsonResponse
    {
        $metrics = $this->analyticsService->getDashboardMetrics();

        return response()->json([
            'success' => true,
            'data' => $metrics,
        ]);
    }

    public function orders(): JsonResponse
    {
        $metrics = $this->analyticsService->getOrderMetrics();

        return response()->json([
            'success' => true,
            'data' => ['orders' => $metrics],
        ]);
    }

    public function revenue(): JsonResponse
    {
        $metrics = $this->analyticsService->getRevenueMetrics();

        return response()->json([
            'success' => true,
            'data' => ['revenue' => $metrics],
        ]);
    }

    public function campaigns(): JsonResponse
    {
        $metrics = $this->analyticsService->getCampaignMetrics();

        return response()->json([
            'success' => true,
            'data' => ['campaigns' => $metrics],
        ]);
    }

    public function users(): JsonResponse
    {
        $metrics = $this->analyticsService->getUserMetrics();

        return response()->json([
            'success' => true,
            'data' => ['users' => $metrics],
        ]);
    }

    public function products(): JsonResponse
    {
        $metrics = $this->analyticsService->getProductMetrics();

        return response()->json([
            'success' => true,
            'data' => ['products' => $metrics],
        ]);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CampaignService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    protected $campaignService;

    public function __construct(CampaignService $campaignService)
    {
        $this->campaignService = $campaignService;
    }

    public function index(Request $request): JsonResponse
    {
        $campaigns = $this->campaignService->getActiveCampaigns();

        return response()->json([
            'success' => true,
            'data' => [
                'campaigns' => $campaigns,
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $campaign = $this->campaignService->getCampaignById($id);

        if (!$campaign) {
            return response()->json([
                'success' => false,
                'message' => 'Campaign not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'campaign' => $campaign,
            ],
        ]);
    }

    public function special(): JsonResponse
    {
        $campaigns = $this->campaignService->getSpecialCampaigns();

        return response()->json([
            'success' => true,
            'data' => [
                'campaigns' => $campaigns,
            ],
        ]);
    }

    public function upcoming(): JsonResponse
    {
        $campaigns = $this->campaignService->getUpcomingCampaigns();

        return response()->json([
            'success' => true,
            'data' => [
                'campaigns' => $campaigns,
            ],
        ]);
    }
}

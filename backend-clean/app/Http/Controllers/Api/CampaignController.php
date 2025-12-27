<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class CampaignController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => [
                [
                    'id' => 1,
                    'title' => 'Private Sale Nike',
                    'discount' => 50,
                ],
                [
                    'id' => 2,
                    'title' => 'Private Sale Adidas',
                    'discount' => 40,
                ]
            ]
        ]);
    }
}

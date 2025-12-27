<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index(): JsonResponse
    {
        $campaigns = Campaign::withCount('products')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => ['campaigns' => $campaigns],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'banner_image' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_special' => 'sometimes|boolean',
            'status' => 'sometimes|in:DRAFT,SCHEDULED,ACTIVE,ENDED,CANCELLED',
            'discount_percentage' => 'nullable|integer|min:0|max:100',
        ]);

        $campaign = Campaign::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Campaign created successfully',
            'data' => ['campaign' => $campaign],
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $campaign = Campaign::with('products')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => ['campaign' => $campaign],
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'banner_image' => 'nullable|string',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date',
            'is_special' => 'sometimes|boolean',
            'status' => 'sometimes|in:DRAFT,SCHEDULED,ACTIVE,ENDED,CANCELLED',
            'discount_percentage' => 'nullable|integer|min:0|max:100',
        ]);

        $campaign = Campaign::findOrFail($id);
        $campaign->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Campaign updated successfully',
            'data' => ['campaign' => $campaign],
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $campaign = Campaign::findOrFail($id);
        $campaign->delete();

        return response()->json([
            'success' => true,
            'message' => 'Campaign deleted successfully',
        ]);
    }
}

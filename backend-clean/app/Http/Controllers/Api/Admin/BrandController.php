<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index(): JsonResponse
    {
        $brands = Brand::withCount('products')->get();

        return response()->json([
            'success' => true,
            'data' => ['brands' => $brands],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:brands',
            'logo' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $brand = Brand::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Brand created successfully',
            'data' => ['brand' => $brand],
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $brand = Brand::with('products')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => ['brand' => $brand],
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|string|max:255|unique:brands,name,' . $id,
            'logo' => 'nullable|string',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        $brand = Brand::findOrFail($id);
        $brand->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Brand updated successfully',
            'data' => ['brand' => $brand],
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $brand = Brand::findOrFail($id);
        $brand->delete();

        return response()->json([
            'success' => true,
            'message' => 'Brand deleted successfully',
        ]);
    }
}

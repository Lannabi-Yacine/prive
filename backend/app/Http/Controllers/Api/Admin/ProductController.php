<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::with(['brand', 'category', 'campaign']);

        if ($request->has('campaign_id')) {
            $query->where('campaign_id', $request->campaign_id);
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(50);

        return response()->json([
            'success' => true,
            'data' => [
                'products' => $products->items(),
                'pagination' => [
                    'total' => $products->total(),
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                ],
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'campaign_id' => 'required|exists:campaigns,id',
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
            'price_original' => 'required|numeric|min:0',
            'price_discount' => 'required|numeric|min:0',
            'images' => 'nullable|array',
            'is_featured' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
        ]);

        $data = $request->all();
        $data['discount_percentage'] = round((($data['price_original'] - $data['price_discount']) / $data['price_original']) * 100);

        $product = Product::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data' => ['product' => $product->load(['brand', 'category', 'campaign'])],
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $product = Product::with(['brand', 'category', 'campaign', 'variants'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => ['product' => $product],
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'campaign_id' => 'sometimes|exists:campaigns,id',
            'brand_id' => 'sometimes|exists:brands,id',
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'sometimes|string|max:255',
            'sku' => 'sometimes|string|unique:products,sku,' . $id,
            'description' => 'nullable|string',
            'features' => 'nullable|string',
            'price_original' => 'sometimes|numeric|min:0',
            'price_discount' => 'sometimes|numeric|min:0',
            'images' => 'nullable|array',
            'is_featured' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
        ]);

        $product = Product::findOrFail($id);
        $data = $request->all();

        if (isset($data['price_original']) && isset($data['price_discount'])) {
            $data['discount_percentage'] = round((($data['price_original'] - $data['price_discount']) / $data['price_original']) * 100);
        }

        $product->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'data' => ['product' => $product->load(['brand', 'category', 'campaign'])],
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully',
        ]);
    }
}

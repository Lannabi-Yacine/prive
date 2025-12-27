<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductService
{
    public function getAllProducts(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = Product::with(['brand', 'category', 'campaign', 'variants'])
            ->where('is_active', true);

        if (isset($filters['campaign_id'])) {
            $query->where('campaign_id', $filters['campaign_id']);
        }

        if (isset($filters['brand_id'])) {
            $query->where('brand_id', $filters['brand_id']);
        }

        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (isset($filters['is_featured'])) {
            $query->where('is_featured', $filters['is_featured']);
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                  ->orWhere('description', 'ILIKE', "%{$search}%");
            });
        }

        if (isset($filters['sort'])) {
            switch ($filters['sort']) {
                case 'price_asc':
                    $query->orderBy('price_discount', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price_discount', 'desc');
                    break;
                case 'popular':
                    $query->orderBy('views_count', 'desc');
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        return $query->paginate($perPage);
    }

    public function getProductById(int $id): ?Product
    {
        $product = Product::with(['brand', 'category', 'campaign', 'variants'])
            ->find($id);

        if ($product) {
            $product->incrementViews();
        }

        return $product;
    }

    public function getProductBySlug(string $slug): ?Product
    {
        $product = Product::where('slug', $slug)
            ->with(['brand', 'category', 'campaign', 'variants'])
            ->first();

        if ($product) {
            $product->incrementViews();
        }

        return $product;
    }

    public function getFeaturedProducts(int $limit = 10): Collection
    {
        return Product::where('is_featured', true)
            ->where('is_active', true)
            ->with(['brand', 'category', 'variants'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getRelatedProducts(Product $product, int $limit = 6): Collection
    {
        return Product::where('id', '!=', $product->id)
            ->where('is_active', true)
            ->where(function ($query) use ($product) {
                $query->where('category_id', $product->category_id)
                    ->orWhere('brand_id', $product->brand_id);
            })
            ->with(['brand', 'category', 'variants'])
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }
}

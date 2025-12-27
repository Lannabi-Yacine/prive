<?php

namespace App\Services;

use App\Models\Campaign;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsService
{
    public function getDashboardMetrics(): array
    {
        return [
            'orders' => $this->getOrderMetrics(),
            'revenue' => $this->getRevenueMetrics(),
            'campaigns' => $this->getCampaignMetrics(),
            'users' => $this->getUserMetrics(),
            'products' => $this->getProductMetrics(),
        ];
    }

    public function getOrderMetrics(): array
    {
        return [
            'total' => Order::count(),
            'pending' => Order::where('status', 'PENDING')->count(),
            'confirmed' => Order::where('status', 'CONFIRMED')->count(),
            'processing' => Order::where('status', 'PROCESSING')->count(),
            'shipped' => Order::where('status', 'SHIPPED')->count(),
            'delivered' => Order::where('status', 'DELIVERED')->count(),
            'cancelled' => Order::where('status', 'CANCELLED')->count(),
            'today' => Order::whereDate('created_at', Carbon::today())->count(),
            'this_week' => Order::whereBetween('created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek(),
            ])->count(),
            'this_month' => Order::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count(),
        ];
    }

    public function getRevenueMetrics(): array
    {
        return [
            'total' => Order::where('payment_status', 'PAID')->sum('total'),
            'pending' => Order::where('payment_status', 'PENDING')->sum('total'),
            'today' => Order::where('payment_status', 'PAID')
                ->whereDate('created_at', Carbon::today())
                ->sum('total'),
            'this_week' => Order::where('payment_status', 'PAID')
                ->whereBetween('created_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek(),
                ])
                ->sum('total'),
            'this_month' => Order::where('payment_status', 'PAID')
                ->whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->sum('total'),
            'average_order_value' => Order::where('payment_status', 'PAID')->avg('total'),
            'cod_pending' => Order::where('payment_method', 'COD')
                ->where('payment_status', 'PENDING')
                ->sum('total'),
            'cod_collected' => Order::where('payment_method', 'COD')
                ->where('payment_status', 'PAID')
                ->sum('total'),
        ];
    }

    public function getCampaignMetrics(): array
    {
        return [
            'total' => Campaign::count(),
            'active' => Campaign::where('status', 'ACTIVE')
                ->where('start_date', '<=', Carbon::now())
                ->where('end_date', '>=', Carbon::now())
                ->count(),
            'upcoming' => Campaign::where('status', 'ACTIVE')
                ->where('start_date', '>', Carbon::now())
                ->count(),
            'ended' => Campaign::where('status', 'ACTIVE')
                ->where('end_date', '<', Carbon::now())
                ->count(),
        ];
    }

    public function getUserMetrics(): array
    {
        return [
            'total' => User::count(),
            'active' => User::where('is_active', true)->count(),
            'with_orders' => User::has('orders')->count(),
            'new_today' => User::whereDate('created_at', Carbon::today())->count(),
            'new_this_week' => User::whereBetween('created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek(),
            ])->count(),
            'new_this_month' => User::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count(),
        ];
    }

    public function getProductMetrics(): array
    {
        return [
            'total' => Product::count(),
            'active' => Product::where('is_active', true)->count(),
            'featured' => Product::where('is_featured', true)->count(),
            'low_stock' => $this->getLowStockCount(),
            'out_of_stock' => $this->getOutOfStockCount(),
        ];
    }

    public function getSalesAnalytics(int $days = 30): array
    {
        $startDate = Carbon::now()->subDays($days);

        return [
            'sales_per_day' => $this->getSalesPerDay($startDate),
            'sales_per_campaign' => $this->getSalesPerCampaign(),
            'top_products' => $this->getTopProducts(10),
            'revenue_trend' => $this->getRevenueTrend($startDate),
        ];
    }

    public function getSalesPerDay(Carbon $startDate): array
    {
        return Order::where('payment_status', 'PAID')
            ->where('created_at', '>=', $startDate)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as orders_count'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('AVG(total) as average_order_value')
            )
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get()
            ->toArray();
    }

    public function getSalesPerCampaign(): array
    {
        return Campaign::select('campaigns.*')
            ->withCount('products')
            ->with(['products' => function ($query) {
                $query->withCount('orderItems')
                    ->withSum('orderItems as revenue', DB::raw('price * quantity'));
            }])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($campaign) {
                $totalRevenue = $campaign->products->sum('revenue');
                $totalOrders = $campaign->products->sum('order_items_count');

                return [
                    'id' => $campaign->id,
                    'title' => $campaign->title,
                    'status' => $campaign->status,
                    'start_date' => $campaign->start_date,
                    'end_date' => $campaign->end_date,
                    'products_count' => $campaign->products_count,
                    'total_orders' => $totalOrders,
                    'total_revenue' => $totalRevenue,
                ];
            })
            ->toArray();
    }

    public function getTopProducts(int $limit = 10): array
    {
        return Product::select('products.*')
            ->withCount('orderItems')
            ->withSum('orderItems as total_revenue', DB::raw('price * quantity'))
            ->withSum('orderItems as total_quantity_sold', 'quantity')
            ->having('order_items_count', '>', 0)
            ->orderBy('total_revenue', 'desc')
            ->limit($limit)
            ->with(['brand', 'category', 'campaign'])
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'brand' => $product->brand?->name,
                    'category' => $product->category?->name,
                    'campaign' => $product->campaign?->title,
                    'price_original' => $product->price_original,
                    'price_discount' => $product->price_discount,
                    'orders_count' => $product->order_items_count,
                    'quantity_sold' => $product->total_quantity_sold,
                    'total_revenue' => $product->total_revenue,
                    'views_count' => $product->views_count,
                ];
            })
            ->toArray();
    }

    public function getRevenueTrend(Carbon $startDate): array
    {
        $data = Order::where('payment_status', 'PAID')
            ->where('created_at', '>=', $startDate)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as revenue')
            )
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $trend = [];
        $previousRevenue = 0;

        foreach ($data as $item) {
            $growth = $previousRevenue > 0
                ? (($item->revenue - $previousRevenue) / $previousRevenue) * 100
                : 0;

            $trend[] = [
                'date' => $item->date,
                'revenue' => $item->revenue,
                'growth_percentage' => round($growth, 2),
            ];

            $previousRevenue = $item->revenue;
        }

        return $trend;
    }

    public function getProductAnalytics(): array
    {
        return [
            'most_viewed' => $this->getMostViewedProducts(10),
            'low_stock' => $this->getLowStockProducts(20),
            'out_of_stock' => $this->getOutOfStockProducts(),
            'best_sellers' => $this->getBestSellingProducts(10),
            'worst_performers' => $this->getWorstPerformingProducts(10),
        ];
    }

    public function getMostViewedProducts(int $limit = 10): array
    {
        return Product::where('is_active', true)
            ->where('views_count', '>', 0)
            ->orderBy('views_count', 'desc')
            ->limit($limit)
            ->with(['brand', 'category', 'campaign'])
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'brand' => $product->brand?->name,
                    'category' => $product->category?->name,
                    'campaign' => $product->campaign?->title,
                    'views_count' => $product->views_count,
                    'price_discount' => $product->price_discount,
                    'total_stock' => $product->total_stock,
                ];
            })
            ->toArray();
    }

    public function getLowStockProducts(int $threshold = 10): array
    {
        return Product::where('is_active', true)
            ->with(['variants', 'brand', 'category'])
            ->get()
            ->filter(function ($product) use ($threshold) {
                return $product->total_stock > 0 && $product->total_stock <= $threshold;
            })
            ->sortBy('total_stock')
            ->values()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'brand' => $product->brand?->name,
                    'category' => $product->category?->name,
                    'total_stock' => $product->total_stock,
                    'price_discount' => $product->price_discount,
                    'variants' => $product->variants->map(function ($variant) {
                        return [
                            'size' => $variant->size,
                            'color' => $variant->color,
                            'stock' => $variant->stock,
                        ];
                    }),
                ];
            })
            ->toArray();
    }

    public function getOutOfStockProducts(): array
    {
        return Product::where('is_active', true)
            ->with(['variants', 'brand', 'category'])
            ->get()
            ->filter(function ($product) {
                return $product->total_stock == 0;
            })
            ->values()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'brand' => $product->brand?->name,
                    'category' => $product->category?->name,
                    'total_stock' => $product->total_stock,
                    'price_discount' => $product->price_discount,
                ];
            })
            ->toArray();
    }

    public function getBestSellingProducts(int $limit = 10): array
    {
        return Product::select('products.*')
            ->withSum('orderItems as total_quantity_sold', 'quantity')
            ->having('total_quantity_sold', '>', 0)
            ->orderBy('total_quantity_sold', 'desc')
            ->limit($limit)
            ->with(['brand', 'category'])
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'brand' => $product->brand?->name,
                    'category' => $product->category?->name,
                    'quantity_sold' => $product->total_quantity_sold,
                    'price_discount' => $product->price_discount,
                    'total_stock' => $product->total_stock,
                ];
            })
            ->toArray();
    }

    public function getWorstPerformingProducts(int $limit = 10): array
    {
        return Product::where('is_active', true)
            ->where('views_count', '>', 0)
            ->with(['brand', 'category'])
            ->withCount('orderItems')
            ->having('order_items_count', '=', 0)
            ->orderBy('views_count', 'desc')
            ->limit($limit)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'brand' => $product->brand?->name,
                    'category' => $product->category?->name,
                    'views_count' => $product->views_count,
                    'orders_count' => $product->order_items_count,
                    'price_discount' => $product->price_discount,
                    'conversion_rate' => 0,
                ];
            })
            ->toArray();
    }

    protected function getLowStockCount(int $threshold = 10): int
    {
        return Product::where('is_active', true)
            ->with('variants')
            ->get()
            ->filter(function ($product) use ($threshold) {
                return $product->total_stock > 0 && $product->total_stock <= $threshold;
            })
            ->count();
    }

    protected function getOutOfStockCount(): int
    {
        return Product::where('is_active', true)
            ->with('variants')
            ->get()
            ->filter(function ($product) {
                return $product->total_stock == 0;
            })
            ->count();
    }
}

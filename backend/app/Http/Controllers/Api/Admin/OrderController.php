<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index(Request $request): JsonResponse
    {
        $query = Order::with(['user', 'items']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->has('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(50);

        return response()->json([
            'success' => true,
            'data' => [
                'orders' => $orders->items(),
                'pagination' => [
                    'total' => $orders->total(),
                    'current_page' => $orders->currentPage(),
                    'last_page' => $orders->lastPage(),
                ],
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $order = Order::with(['user', 'items.product', 'items.variant'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => ['order' => $order],
        ]);
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:PENDING,CONFIRMED,PROCESSING,SHIPPED,DELIVERED,CANCELLED,REFUNDED',
        ]);

        try {
            $order = Order::findOrFail($id);

            if ($order->status === 'CANCELLED' || $order->status === 'DELIVERED') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot update status of a cancelled or delivered order',
                ], 400);
            }

            $order = $this->orderService->updateOrderStatus($id, $request->status);

            $message = match($request->status) {
                'CONFIRMED' => 'Order confirmed successfully',
                'PROCESSING' => 'Order is being processed',
                'SHIPPED' => 'Order marked as shipped',
                'DELIVERED' => 'Order marked as delivered. Payment status automatically set to PAID for COD orders.',
                'CANCELLED' => 'Order cancelled',
                'REFUNDED' => 'Order refunded',
                default => 'Order status updated successfully'
            };

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => ['order' => $order],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function markAsShipped(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'tracking_number' => 'nullable|string|max:255',
        ]);

        try {
            $order = Order::findOrFail($id);

            if ($order->status !== 'CONFIRMED' && $order->status !== 'PROCESSING') {
                return response()->json([
                    'success' => false,
                    'message' => 'Order must be confirmed or processing before shipping',
                ], 400);
            }

            $order = $this->orderService->updateOrderStatus($id, 'SHIPPED');

            if ($request->has('tracking_number')) {
                $order->update(['payment_transaction_id' => $request->tracking_number]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Order marked as shipped successfully',
                'data' => ['order' => $order],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function markAsDelivered(int $id): JsonResponse
    {
        try {
            $order = Order::findOrFail($id);

            if ($order->status !== 'SHIPPED') {
                return response()->json([
                    'success' => false,
                    'message' => 'Order must be shipped before marking as delivered',
                ], 400);
            }

            $order = $this->orderService->updateOrderStatus($id, 'DELIVERED');

            return response()->json([
                'success' => true,
                'message' => 'Order marked as delivered. Payment automatically marked as PAID for COD orders.',
                'data' => [
                    'order' => $order,
                    'payment_collected' => $order->payment_method === 'COD',
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function updatePaymentStatus(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'payment_status' => 'required|in:PENDING,PAID,FAILED,REFUNDED',
            'payment_transaction_id' => 'nullable|string',
        ]);

        $order = Order::findOrFail($id);
        $order->update($request->only(['payment_status', 'payment_transaction_id']));

        return response()->json([
            'success' => true,
            'message' => 'Payment status updated successfully',
            'data' => ['order' => $order],
        ]);
    }

    public function statistics(): JsonResponse
    {
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'PENDING')->count(),
            'confirmed_orders' => Order::where('status', 'CONFIRMED')->count(),
            'processing_orders' => Order::where('status', 'PROCESSING')->count(),
            'shipped_orders' => Order::where('status', 'SHIPPED')->count(),
            'delivered_orders' => Order::where('status', 'DELIVERED')->count(),
            'cancelled_orders' => Order::where('status', 'CANCELLED')->count(),
            'total_revenue' => Order::where('payment_status', 'PAID')->sum('total'),
            'pending_revenue' => Order::where('payment_status', 'PENDING')->sum('total'),
            'cod_orders' => Order::where('payment_method', 'COD')->count(),
            'cod_pending_payment' => Order::where('payment_method', 'COD')
                ->where('payment_status', 'PENDING')
                ->count(),
            'cod_collected' => Order::where('payment_method', 'COD')
                ->where('payment_status', 'PAID')
                ->sum('total'),
        ];

        return response()->json([
            'success' => true,
            'data' => ['statistics' => $stats],
        ]);
    }

    public function codOrders(Request $request): JsonResponse
    {
        $query = Order::with(['user', 'items'])
            ->where('payment_method', 'COD');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(50);

        return response()->json([
            'success' => true,
            'data' => [
                'orders' => $orders->items(),
                'pagination' => [
                    'total' => $orders->total(),
                    'current_page' => $orders->currentPage(),
                    'last_page' => $orders->lastPage(),
                ],
            ],
        ]);
    }
}

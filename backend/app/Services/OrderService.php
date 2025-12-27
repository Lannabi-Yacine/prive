<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\CartItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class OrderService
{
    protected $cartService;
    protected $notificationService;

    public function __construct(CartService $cartService, NotificationService $notificationService)
    {
        $this->cartService = $cartService;
        $this->notificationService = $notificationService;
    }

    public function getUserOrders(User $user): Collection
    {
        return Order::where('user_id', $user->id)
            ->with(['items.product', 'items.variant'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getOrderById(User $user, int $orderId): ?Order
    {
        return Order::where('user_id', $user->id)
            ->where('id', $orderId)
            ->with(['items.product', 'items.variant'])
            ->first();
    }

    public function createOrderFromCart(User $user, array $data): Order
    {
        return DB::transaction(function () use ($user, $data) {
            $cartItems = $this->cartService->getUserCart($user);

            if ($cartItems->isEmpty()) {
                throw new \Exception('Cart is empty');
            }

            foreach ($cartItems as $cartItem) {
                if ($cartItem->variant && $cartItem->variant->stock < $cartItem->quantity) {
                    throw new \Exception("Insufficient stock for {$cartItem->product->name}");
                }
            }

            $totals = $this->cartService->getCartTotal($user);

            $paymentMethod = strtoupper($data['payment_method'] ?? 'COD');

            if (!in_array($paymentMethod, ['COD', 'CASH_ON_DELIVERY'])) {
                throw new \Exception('Only Cash on Delivery (COD) payment method is supported');
            }

            $order = Order::create([
                'user_id' => $user->id,
                'subtotal' => $totals['subtotal'],
                'tax' => $totals['tax'],
                'shipping' => $totals['shipping'],
                'discount' => 0,
                'total' => $totals['total'],
                'status' => 'PENDING',
                'payment_status' => 'PENDING',
                'payment_method' => 'COD',
                'shipping_address' => $data['shipping_address'] ?? null,
                'billing_address' => $data['billing_address'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($cartItems as $cartItem) {
                $price = $cartItem->variant
                    ? $cartItem->variant->getFinalPriceAttribute()
                    : $cartItem->product->price_discount;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'product_variant_id' => $cartItem->product_variant_id,
                    'product_name' => $cartItem->product->name,
                    'product_sku' => $cartItem->product->sku,
                    'variant_size' => $cartItem->variant->size ?? null,
                    'variant_color' => $cartItem->variant->color ?? null,
                    'price' => $price,
                    'quantity' => $cartItem->quantity,
                    'subtotal' => $price * $cartItem->quantity,
                ]);

                if ($cartItem->variant) {
                    $cartItem->variant->decrementStock($cartItem->quantity);
                }
            }

            $this->cartService->clearCart($user);

            $order->load(['items.product', 'items.variant']);

            try {
                $this->notificationService->sendOrderNotification(
                    $user,
                    $order->order_number,
                    'CONFIRMED'
                );
            } catch (\Exception $e) {
                \Log::error('Failed to send order creation notification: ' . $e->getMessage());
            }

            return $order;
        });
    }

    public function updateOrderStatus(int $orderId, string $status): Order
    {
        $order = Order::findOrFail($orderId);

        $order->status = $status;

        switch ($status) {
            case 'CONFIRMED':
                $order->confirmed_at = now();
                break;
            case 'SHIPPED':
                $order->shipped_at = now();
                break;
            case 'DELIVERED':
                $order->delivered_at = now();
                if ($order->payment_method === 'COD' && $order->payment_status === 'PENDING') {
                    $order->payment_status = 'PAID';
                    $order->payment_transaction_id = 'COD-' . $order->order_number;
                }
                break;
        }

        $order->save();

        $order->load('user');

        try {
            $this->notificationService->sendOrderNotification(
                $order->user,
                $order->order_number,
                $status
            );
        } catch (\Exception $e) {
            \Log::error('Failed to send order status notification: ' . $e->getMessage());
        }

        return $order;
    }

    public function cancelOrder(User $user, int $orderId): Order
    {
        return DB::transaction(function () use ($user, $orderId) {
            $order = Order::where('user_id', $user->id)
                ->where('id', $orderId)
                ->firstOrFail();

            if (!$order->isPending()) {
                throw new \Exception('Order cannot be cancelled');
            }

            foreach ($order->items as $item) {
                if ($item->variant) {
                    $item->variant->incrementStock($item->quantity);
                }
            }

            $order->status = 'CANCELLED';
            $order->save();

            try {
                $this->notificationService->sendOrderNotification(
                    $user,
                    $order->order_number,
                    'CANCELLED'
                );
            } catch (\Exception $e) {
                \Log::error('Failed to send order cancellation notification: ' . $e->getMessage());
            }

            return $order;
        });
    }
}

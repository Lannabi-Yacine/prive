<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Collection;

class CartService
{
    public function getUserCart(User $user): Collection
    {
        return CartItem::where('user_id', $user->id)
            ->with(['product.brand', 'product.campaign', 'variant'])
            ->get();
    }

    public function addToCart(User $user, int $productId, ?int $variantId = null, int $quantity = 1): CartItem
    {
        $product = Product::findOrFail($productId);

        if ($variantId) {
            $variant = ProductVariant::findOrFail($variantId);

            if ($variant->product_id !== $productId) {
                throw new \Exception('Variant does not belong to this product');
            }

            if ($variant->stock < $quantity) {
                throw new \Exception('Insufficient stock');
            }
        }

        $cartItem = CartItem::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->where('product_variant_id', $variantId)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            $cartItem = CartItem::create([
                'user_id' => $user->id,
                'product_id' => $productId,
                'product_variant_id' => $variantId,
                'quantity' => $quantity,
            ]);
        }

        $cartItem->load(['product.brand', 'variant']);

        return $cartItem;
    }

    public function updateCartItem(User $user, int $cartItemId, int $quantity): CartItem
    {
        $cartItem = CartItem::where('user_id', $user->id)
            ->where('id', $cartItemId)
            ->firstOrFail();

        if ($quantity <= 0) {
            throw new \Exception('Quantity must be greater than 0');
        }

        if ($cartItem->variant && $cartItem->variant->stock < $quantity) {
            throw new \Exception('Insufficient stock');
        }

        $cartItem->quantity = $quantity;
        $cartItem->save();

        return $cartItem;
    }

    public function removeFromCart(User $user, int $cartItemId): bool
    {
        $cartItem = CartItem::where('user_id', $user->id)
            ->where('id', $cartItemId)
            ->firstOrFail();

        return $cartItem->delete();
    }

    public function clearCart(User $user): bool
    {
        return CartItem::where('user_id', $user->id)->delete() > 0;
    }

    public function getCartTotal(User $user): array
    {
        $cartItems = $this->getUserCart($user);

        $subtotal = $cartItems->sum(function ($item) {
            return $item->subtotal;
        });

        $itemCount = $cartItems->sum('quantity');

        return [
            'subtotal' => $subtotal,
            'tax' => $subtotal * 0.1,
            'shipping' => $subtotal > 100 ? 0 : 10,
            'total' => $subtotal + ($subtotal * 0.1) + ($subtotal > 100 ? 0 : 10),
            'item_count' => $itemCount,
        ];
    }
}

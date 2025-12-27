<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $cartItems = $this->cartService->getUserCart($user);
        $totals = $this->cartService->getCartTotal($user);

        return response()->json([
            'success' => true,
            'data' => [
                'cart_items' => $cartItems,
                'totals' => $totals,
            ],
        ]);
    }

    public function add(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'product_variant_id' => 'nullable|integer|exists:product_variants,id',
            'quantity' => 'sometimes|integer|min:1',
        ]);

        try {
            $user = $request->user();
            $cartItem = $this->cartService->addToCart(
                $user,
                $request->product_id,
                $request->product_variant_id,
                $request->quantity ?? 1
            );

            return response()->json([
                'success' => true,
                'message' => 'Product added to cart',
                'data' => [
                    'cart_item' => $cartItem,
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function update(Request $request, int $cartItemId): JsonResponse
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            $user = $request->user();
            $cartItem = $this->cartService->updateCartItem(
                $user,
                $cartItemId,
                $request->quantity
            );

            return response()->json([
                'success' => true,
                'message' => 'Cart item updated',
                'data' => [
                    'cart_item' => $cartItem,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function remove(Request $request, int $cartItemId): JsonResponse
    {
        try {
            $user = $request->user();
            $this->cartService->removeFromCart($user, $cartItemId);

            return response()->json([
                'success' => true,
                'message' => 'Product removed from cart',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function clear(Request $request): JsonResponse
    {
        $user = $request->user();
        $this->cartService->clearCart($user);

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared',
        ]);
    }
}

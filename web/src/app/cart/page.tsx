'use client';

import { useEffect, useState } from 'react';
import { useRouter } from 'next/navigation';
import Link from 'next/link';
import ProtectedRoute from '@/components/ProtectedRoute';
import Header from '@/components/Header';
import Footer from '@/components/Footer';
import { cartApi } from '@/lib/api/cart';
import { CartItem } from '@/lib/api/types';

export default function CartPage() {
  const router = useRouter();
  const [cartItems, setCartItems] = useState<CartItem[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [updatingItemId, setUpdatingItemId] = useState<number | null>(null);

  useEffect(() => {
    loadCart();
  }, []);

  const loadCart = async () => {
    try {
      setLoading(true);
      const response = await cartApi.getCart();
      if (response.success && response.data) {
        setCartItems(response.data.items);
      }
    } catch (err) {
      console.error('Failed to load cart:', err);
      setError('Failed to load cart');
    } finally {
      setLoading(false);
    }
  };

  const updateQuantity = async (itemId: number, newQuantity: number) => {
    if (newQuantity < 1) return;

    try {
      setUpdatingItemId(itemId);
      await cartApi.updateQuantity(itemId, newQuantity);
      setCartItems((items) =>
        items.map((item) =>
          item.id === itemId ? { ...item, quantity: newQuantity } : item
        )
      );
    } catch (err) {
      console.error('Failed to update quantity:', err);
      alert('Failed to update quantity');
    } finally {
      setUpdatingItemId(null);
    }
  };

  const removeItem = async (itemId: number) => {
    if (!confirm('Remove this item from cart?')) return;

    try {
      setUpdatingItemId(itemId);
      await cartApi.removeItem(itemId);
      setCartItems((items) => items.filter((item) => item.id !== itemId));
    } catch (err) {
      console.error('Failed to remove item:', err);
      alert('Failed to remove item');
    } finally {
      setUpdatingItemId(null);
    }
  };

  const clearCart = async () => {
    if (!confirm('Clear all items from cart?')) return;

    try {
      setLoading(true);
      await cartApi.clearCart();
      setCartItems([]);
    } catch (err) {
      console.error('Failed to clear cart:', err);
      alert('Failed to clear cart');
    } finally {
      setLoading(false);
    }
  };

  const calculateSubtotal = () => {
    return cartItems.reduce(
      (total, item) => total + parseFloat(item.price) * item.quantity,
      0
    );
  };

  const calculateTotal = () => {
    return calculateSubtotal();
  };

  if (loading) {
    return (
      <ProtectedRoute>
        <div className="min-h-screen flex flex-col">
          <Header />
          <div className="flex-grow flex items-center justify-center">
            <div className="text-center">
              <div className="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600"></div>
              <p className="mt-4 text-gray-600">Loading cart...</p>
            </div>
          </div>
          <Footer />
        </div>
      </ProtectedRoute>
    );
  }

  return (
    <ProtectedRoute>
      <div className="min-h-screen flex flex-col bg-gray-50">
        <Header />

        <main className="flex-grow py-8">
          <div className="container mx-auto px-4 sm:px-6 lg:px-8">
            <div className="flex items-center justify-between mb-8">
              <h1 className="text-3xl font-bold text-gray-900">Shopping Cart</h1>
              {cartItems.length > 0 && (
                <button
                  onClick={clearCart}
                  className="text-red-600 hover:text-red-700 font-medium text-sm"
                >
                  Clear Cart
                </button>
              )}
            </div>

            {error && (
              <div className="bg-red-50 border border-red-200 rounded-lg p-4 text-red-600 mb-6">
                {error}
              </div>
            )}

            {cartItems.length === 0 ? (
              <div className="bg-white rounded-xl shadow-md p-12 text-center">
                <svg
                  className="mx-auto h-24 w-24 text-gray-400 mb-4"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    strokeWidth={1.5}
                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"
                  />
                </svg>
                <h2 className="text-2xl font-bold text-gray-900 mb-2">
                  Your cart is empty
                </h2>
                <p className="text-gray-600 mb-6">
                  Add some products to get started!
                </p>
                <Link href="/products" className="btn-primary inline-block">
                  Browse Products
                </Link>
              </div>
            ) : (
              <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div className="lg:col-span-2">
                  <div className="bg-white rounded-xl shadow-md overflow-hidden">
                    {cartItems.map((item) => (
                      <div
                        key={item.id}
                        className="p-6 border-b last:border-b-0 hover:bg-gray-50 transition-colors"
                      >
                        <div className="flex gap-4">
                          <Link
                            href={`/products/${item.product?.slug || ''}`}
                            className="flex-shrink-0"
                          >
                            <img
                              src={
                                item.product?.images && item.product.images[0]
                                  ? item.product.images[0]
                                  : '/placeholder-product.jpg'
                              }
                              alt={item.product?.name || 'Product'}
                              className="w-24 h-24 object-cover rounded-lg"
                            />
                          </Link>

                          <div className="flex-grow">
                            <Link
                              href={`/products/${item.product?.slug || ''}`}
                              className="font-semibold text-gray-900 hover:text-primary-600 mb-1 block"
                            >
                              {item.product?.name}
                            </Link>

                            {item.product?.brand && (
                              <p className="text-sm text-gray-500">
                                {item.product.brand.name}
                              </p>
                            )}

                            {item.variant && (
                              <p className="text-sm text-gray-600 mt-1">
                                {item.variant.size && `Size: ${item.variant.size}`}
                                {item.variant.size && item.variant.color && ' • '}
                                {item.variant.color && `Color: ${item.variant.color}`}
                              </p>
                            )}

                            <div className="flex items-center justify-between mt-4">
                              <div className="flex items-center gap-3">
                                <button
                                  onClick={() =>
                                    updateQuantity(item.id, item.quantity - 1)
                                  }
                                  disabled={
                                    updatingItemId === item.id || item.quantity <= 1
                                  }
                                  className="w-8 h-8 rounded-lg border-2 border-gray-300 hover:border-gray-400 flex items-center justify-center font-bold disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                  -
                                </button>
                                <span className="text-lg font-semibold w-8 text-center">
                                  {item.quantity}
                                </span>
                                <button
                                  onClick={() =>
                                    updateQuantity(item.id, item.quantity + 1)
                                  }
                                  disabled={updatingItemId === item.id}
                                  className="w-8 h-8 rounded-lg border-2 border-gray-300 hover:border-gray-400 flex items-center justify-center font-bold disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                  +
                                </button>
                              </div>

                              <div className="text-right">
                                <p className="text-xl font-bold text-primary-600">
                                  ${(parseFloat(item.price) * item.quantity).toFixed(2)}
                                </p>
                                <p className="text-sm text-gray-500">
                                  ${parseFloat(item.price).toFixed(2)} each
                                </p>
                              </div>
                            </div>
                          </div>

                          <button
                            onClick={() => removeItem(item.id)}
                            disabled={updatingItemId === item.id}
                            className="flex-shrink-0 text-red-600 hover:text-red-700 disabled:opacity-50"
                          >
                            <svg
                              className="h-6 w-6"
                              fill="none"
                              stroke="currentColor"
                              viewBox="0 0 24 24"
                            >
                              <path
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                strokeWidth={2}
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                              />
                            </svg>
                          </button>
                        </div>
                      </div>
                    ))}
                  </div>
                </div>

                <div className="lg:col-span-1">
                  <div className="bg-white rounded-xl shadow-md p-6 sticky top-24">
                    <h2 className="text-xl font-bold text-gray-900 mb-4">
                      Order Summary
                    </h2>

                    <div className="space-y-3 mb-6">
                      <div className="flex justify-between text-gray-600">
                        <span>Subtotal ({cartItems.length} items)</span>
                        <span>${calculateSubtotal().toFixed(2)}</span>
                      </div>
                      <div className="flex justify-between text-gray-600">
                        <span>Shipping</span>
                        <span className="text-green-600">FREE</span>
                      </div>
                      <div className="border-t pt-3 flex justify-between text-lg font-bold text-gray-900">
                        <span>Total</span>
                        <span className="text-primary-600">
                          ${calculateTotal().toFixed(2)}
                        </span>
                      </div>
                    </div>

                    <button
                      onClick={() => router.push('/checkout')}
                      className="w-full btn-primary py-3 text-lg mb-3"
                    >
                      Proceed to Checkout
                    </button>

                    <Link
                      href="/products"
                      className="block text-center text-primary-600 hover:text-primary-700 font-medium"
                    >
                      Continue Shopping
                    </Link>

                    <div className="mt-6 pt-6 border-t">
                      <h3 className="font-semibold text-gray-900 mb-2">
                        Payment Methods
                      </h3>
                      <div className="flex items-center gap-2 text-sm text-gray-600">
                        <svg
                          className="h-5 w-5 text-green-600"
                          fill="none"
                          stroke="currentColor"
                          viewBox="0 0 24 24"
                        >
                          <path
                            strokeLinecap="round"
                            strokeLinejoin="round"
                            strokeWidth={2}
                            d="M5 13l4 4L19 7"
                          />
                        </svg>
                        Cash on Delivery (COD)
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            )}
          </div>
        </main>

        <Footer />
      </div>
    </ProtectedRoute>
  );
}

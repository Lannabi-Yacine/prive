'use client';

import { useEffect, useState } from 'react';
import { useRouter } from 'next/navigation';
import Link from 'next/link';
import ProtectedRoute from '@/components/ProtectedRoute';
import Header from '@/components/Header';
import Footer from '@/components/Footer';
import { cartApi } from '@/lib/api/cart';
import { ordersApi } from '@/lib/api/orders';
import { CartItem } from '@/lib/api/types';

export default function CheckoutPage() {
  const router = useRouter();
  const [cartItems, setCartItems] = useState<CartItem[]>([]);
  const [loading, setLoading] = useState(true);
  const [submitting, setSubmitting] = useState(false);
  const [error, setError] = useState('');

  const [formData, setFormData] = useState({
    shipping_address: '',
    shipping_city: '',
    shipping_phone: '',
    notes: '',
  });

  const [formErrors, setFormErrors] = useState({
    shipping_address: '',
    shipping_city: '',
    shipping_phone: '',
  });

  useEffect(() => {
    loadCart();
  }, []);

  const loadCart = async () => {
    try {
      setLoading(true);
      const response = await cartApi.getCart();
      if (response.success && response.data) {
        if (response.data.items.length === 0) {
          router.push('/cart');
          return;
        }
        setCartItems(response.data.items);
      }
    } catch (err) {
      console.error('Failed to load cart:', err);
      setError('Failed to load cart');
    } finally {
      setLoading(false);
    }
  };

  const validateForm = () => {
    const errors = {
      shipping_address: '',
      shipping_city: '',
      shipping_phone: '',
    };

    if (!formData.shipping_address.trim()) {
      errors.shipping_address = 'Shipping address is required';
    }

    if (!formData.shipping_city.trim()) {
      errors.shipping_city = 'City is required';
    }

    if (!formData.shipping_phone.trim()) {
      errors.shipping_phone = 'Phone number is required';
    } else if (!/^\+?[\d\s-()]+$/.test(formData.shipping_phone)) {
      errors.shipping_phone = 'Invalid phone number format';
    }

    setFormErrors(errors);
    return !errors.shipping_address && !errors.shipping_city && !errors.shipping_phone;
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();

    if (!validateForm()) {
      return;
    }

    try {
      setSubmitting(true);
      const response = await ordersApi.createOrder(formData);

      if (response.success && response.data) {
        router.push(`/orders/${response.data.order.id}?success=true`);
      }
    } catch (err: any) {
      console.error('Failed to create order:', err);
      setError(err.response?.data?.message || 'Failed to place order');
    } finally {
      setSubmitting(false);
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
              <p className="mt-4 text-gray-600">Loading checkout...</p>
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
            <div className="mb-8">
              <Link
                href="/cart"
                className="text-primary-600 hover:text-primary-700 font-medium"
              >
                ← Back to Cart
              </Link>
            </div>

            <h1 className="text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

            {error && (
              <div className="bg-red-50 border border-red-200 rounded-lg p-4 text-red-600 mb-6">
                {error}
              </div>
            )}

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
              <div className="lg:col-span-2">
                <form onSubmit={handleSubmit} className="space-y-6">
                  <div className="bg-white rounded-xl shadow-md p-6">
                    <h2 className="text-xl font-bold text-gray-900 mb-6">
                      Shipping Information
                    </h2>

                    <div className="space-y-4">
                      <div>
                        <label className="block text-sm font-medium text-gray-700 mb-2">
                          Full Address *
                        </label>
                        <textarea
                          value={formData.shipping_address}
                          onChange={(e) =>
                            setFormData({ ...formData, shipping_address: e.target.value })
                          }
                          rows={3}
                          className={`w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent ${
                            formErrors.shipping_address
                              ? 'border-red-300'
                              : 'border-gray-300'
                          }`}
                          placeholder="Street address, apartment, suite, etc."
                        />
                        {formErrors.shipping_address && (
                          <p className="text-red-600 text-sm mt-1">
                            {formErrors.shipping_address}
                          </p>
                        )}
                      </div>

                      <div>
                        <label className="block text-sm font-medium text-gray-700 mb-2">
                          City *
                        </label>
                        <input
                          type="text"
                          value={formData.shipping_city}
                          onChange={(e) =>
                            setFormData({ ...formData, shipping_city: e.target.value })
                          }
                          className={`w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent ${
                            formErrors.shipping_city
                              ? 'border-red-300'
                              : 'border-gray-300'
                          }`}
                          placeholder="Enter your city"
                        />
                        {formErrors.shipping_city && (
                          <p className="text-red-600 text-sm mt-1">
                            {formErrors.shipping_city}
                          </p>
                        )}
                      </div>

                      <div>
                        <label className="block text-sm font-medium text-gray-700 mb-2">
                          Phone Number *
                        </label>
                        <input
                          type="tel"
                          value={formData.shipping_phone}
                          onChange={(e) =>
                            setFormData({ ...formData, shipping_phone: e.target.value })
                          }
                          className={`w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent ${
                            formErrors.shipping_phone
                              ? 'border-red-300'
                              : 'border-gray-300'
                          }`}
                          placeholder="+1234567890"
                        />
                        {formErrors.shipping_phone && (
                          <p className="text-red-600 text-sm mt-1">
                            {formErrors.shipping_phone}
                          </p>
                        )}
                      </div>

                      <div>
                        <label className="block text-sm font-medium text-gray-700 mb-2">
                          Order Notes (Optional)
                        </label>
                        <textarea
                          value={formData.notes}
                          onChange={(e) =>
                            setFormData({ ...formData, notes: e.target.value })
                          }
                          rows={3}
                          className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                          placeholder="Any special instructions for your order?"
                        />
                      </div>
                    </div>
                  </div>

                  <div className="bg-white rounded-xl shadow-md p-6">
                    <h2 className="text-xl font-bold text-gray-900 mb-4">
                      Payment Method
                    </h2>
                    <div className="flex items-center gap-3 p-4 border-2 border-primary-600 rounded-lg bg-primary-50">
                      <svg
                        className="h-6 w-6 text-primary-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          strokeLinecap="round"
                          strokeLinejoin="round"
                          strokeWidth={2}
                          d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"
                        />
                      </svg>
                      <div>
                        <p className="font-semibold text-gray-900">Cash on Delivery</p>
                        <p className="text-sm text-gray-600">
                          Pay when you receive your order
                        </p>
                      </div>
                    </div>
                  </div>
                </form>
              </div>

              <div className="lg:col-span-1">
                <div className="bg-white rounded-xl shadow-md p-6 sticky top-24">
                  <h2 className="text-xl font-bold text-gray-900 mb-4">
                    Order Summary
                  </h2>

                  <div className="space-y-3 mb-6 max-h-96 overflow-y-auto">
                    {cartItems.map((item) => (
                      <div key={item.id} className="flex gap-3 pb-3 border-b">
                        <img
                          src={
                            item.product?.images && item.product.images[0]
                              ? item.product.images[0]
                              : '/placeholder-product.jpg'
                          }
                          alt={item.product?.name || 'Product'}
                          className="w-16 h-16 object-cover rounded"
                        />
                        <div className="flex-grow">
                          <p className="font-medium text-sm text-gray-900 line-clamp-2">
                            {item.product?.name}
                          </p>
                          <p className="text-xs text-gray-500">Qty: {item.quantity}</p>
                          <p className="text-sm font-semibold text-primary-600">
                            ${(parseFloat(item.price) * item.quantity).toFixed(2)}
                          </p>
                        </div>
                      </div>
                    ))}
                  </div>

                  <div className="space-y-3 mb-6 pt-4 border-t">
                    <div className="flex justify-between text-gray-600">
                      <span>Subtotal</span>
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
                    onClick={handleSubmit}
                    disabled={submitting}
                    className="w-full btn-primary py-3 text-lg disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    {submitting ? 'Placing Order...' : 'Place Order'}
                  </button>

                  <p className="text-xs text-gray-500 text-center mt-4">
                    By placing this order, you agree to our terms and conditions
                  </p>
                </div>
              </div>
            </div>
          </div>
        </main>

        <Footer />
      </div>
    </ProtectedRoute>
  );
}

'use client';

import { useEffect, useState } from 'react';
import Link from 'next/link';
import ProtectedRoute from '@/components/ProtectedRoute';
import Header from '@/components/Header';
import Footer from '@/components/Footer';
import { wishlistApi, WishlistItem } from '@/lib/api/wishlist';
import { cartApi } from '@/lib/api/cart';

export default function WishlistPage() {
  const [wishlist, setWishlist] = useState<WishlistItem[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [removingId, setRemovingId] = useState<number | null>(null);
  const [addingToCartId, setAddingToCartId] = useState<number | null>(null);

  useEffect(() => {
    loadWishlist();
  }, []);

  const loadWishlist = async () => {
    try {
      setLoading(true);
      const response = await wishlistApi.getAll();
      if (response.success && response.data) {
        setWishlist(response.data.items);
      }
    } catch (err) {
      console.error('Failed to load wishlist:', err);
      setError('Failed to load wishlist');
    } finally {
      setLoading(false);
    }
  };

  const removeFromWishlist = async (productId: number) => {
    if (!confirm('Remove this item from wishlist?')) return;

    try {
      setRemovingId(productId);
      await wishlistApi.remove(productId);
      setWishlist((items) => items.filter((item) => item.product_id !== productId));
    } catch (err) {
      console.error('Failed to remove from wishlist:', err);
      alert('Failed to remove from wishlist');
    } finally {
      setRemovingId(null);
    }
  };

  const addToCart = async (productId: number) => {
    try {
      setAddingToCartId(productId);
      await cartApi.addToCart({
        product_id: productId,
        quantity: 1,
      });
      alert('Added to cart!');
    } catch (err) {
      console.error('Failed to add to cart:', err);
      alert('Failed to add to cart');
    } finally {
      setAddingToCartId(null);
    }
  };

  if (loading) {
    return (
      <ProtectedRoute>
        <div className="min-h-screen flex flex-col">
          <Header />
          <div className="flex-grow flex items-center justify-center">
            <div className="text-center">
              <div className="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600"></div>
              <p className="mt-4 text-gray-600">Loading wishlist...</p>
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
            <h1 className="text-3xl font-bold text-gray-900 mb-8">My Wishlist</h1>

            {error && (
              <div className="bg-red-50 border border-red-200 rounded-lg p-4 text-red-600 mb-6">
                {error}
              </div>
            )}

            {wishlist.length === 0 ? (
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
                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"
                  />
                </svg>
                <h2 className="text-2xl font-bold text-gray-900 mb-2">
                  Your wishlist is empty
                </h2>
                <p className="text-gray-600 mb-6">
                  Save your favorite products to buy later!
                </p>
                <Link href="/products" className="btn-primary inline-block">
                  Browse Products
                </Link>
              </div>
            ) : (
              <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                {wishlist.map((item) => (
                  <div
                    key={item.id}
                    className="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow"
                  >
                    <Link href={`/products/${item.product?.slug || ''}`} className="block">
                      <div className="aspect-square relative bg-gray-100">
                        <img
                          src={
                            item.product?.images && item.product.images[0]
                              ? item.product.images[0]
                              : '/placeholder-product.jpg'
                          }
                          alt={item.product?.name || 'Product'}
                          className="w-full h-full object-cover"
                        />
                        {item.product?.campaign && (
                          <div className="absolute top-2 left-2 bg-red-600 text-white px-2 py-1 rounded text-xs font-semibold">
                            SALE
                          </div>
                        )}
                      </div>
                    </Link>

                    <div className="p-4">
                      <Link href={`/products/${item.product?.slug || ''}`}>
                        <h3 className="font-semibold text-gray-900 mb-1 hover:text-primary-600 line-clamp-2">
                          {item.product?.name}
                        </h3>
                      </Link>

                      {item.product?.brand && (
                        <p className="text-sm text-gray-500 mb-2">{item.product.brand.name}</p>
                      )}

                      <div className="flex items-center gap-2 mb-3">
                        {item.product?.campaign ? (
                          <>
                            <span className="text-lg font-bold text-red-600">
                              ${item.product.price_discount}
                            </span>
                            <span className="text-sm text-gray-500 line-through">
                              ${item.product.price_original}
                            </span>
                          </>
                        ) : (
                          <span className="text-lg font-bold text-gray-900">
                            ${item.product?.price_discount || item.product?.price_original}
                          </span>
                        )}
                      </div>

                      <div className="flex gap-2">
                        <button
                          onClick={() => addToCart(item.product_id)}
                          disabled={addingToCartId === item.product_id}
                          className="flex-1 px-3 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors text-sm font-medium disabled:opacity-50"
                        >
                          {addingToCartId === item.product_id
                            ? 'Adding...'
                            : 'Add to Cart'}
                        </button>
                        <button
                          onClick={() => removeFromWishlist(item.product_id)}
                          disabled={removingId === item.product_id}
                          className="px-3 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 transition-colors disabled:opacity-50"
                        >
                          <svg
                            className="h-5 w-5"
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
                  </div>
                ))}
              </div>
            )}
          </div>
        </main>

        <Footer />
      </div>
    </ProtectedRoute>
  );
}

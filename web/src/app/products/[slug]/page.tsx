'use client';

import { useEffect, useState } from 'react';
import { useParams, useRouter } from 'next/navigation';
import Link from 'next/link';
import ProtectedRoute from '@/components/ProtectedRoute';
import Header from '@/components/Header';
import Footer from '@/components/Footer';
import ProductCard from '@/components/ProductCard';
import { productsApi } from '@/lib/api/products';
import { cartApi } from '@/lib/api/cart';
import { Product, ProductVariant } from '@/lib/api/types';

export default function ProductDetailPage() {
  const params = useParams();
  const router = useRouter();
  const slug = params.slug as string;

  const [product, setProduct] = useState<Product | null>(null);
  const [relatedProducts, setRelatedProducts] = useState<Product[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [selectedImage, setSelectedImage] = useState(0);
  const [selectedVariant, setSelectedVariant] = useState<ProductVariant | null>(null);
  const [quantity, setQuantity] = useState(1);
  const [addingToCart, setAddingToCart] = useState(false);

  useEffect(() => {
    loadProductDetails();
  }, [slug]);

  const loadProductDetails = async () => {
    try {
      setLoading(true);
      const allProducts = await productsApi.getAll();

      if (allProducts.success && allProducts.data) {
        const foundProduct = allProducts.data.products.find(p => p.slug === slug);

        if (!foundProduct) {
          setError('Product not found');
          return;
        }

        const response = await productsApi.getById(foundProduct.id);

        if (response.success && response.data) {
          setProduct(response.data.product);
          setRelatedProducts(response.data.related_products);

          if (response.data.product.variants && response.data.product.variants.length > 0) {
            setSelectedVariant(response.data.product.variants[0]);
          }
        }
      }
    } catch (err) {
      console.error('Failed to load product details:', err);
      setError('Failed to load product details');
    } finally {
      setLoading(false);
    }
  };

  const handleAddToCart = async () => {
    if (!product) return;

    try {
      setAddingToCart(true);
      await cartApi.addToCart({
        product_id: product.id,
        variant_id: selectedVariant?.id,
        quantity,
      });

      alert('Product added to cart!');
    } catch (err) {
      console.error('Failed to add to cart:', err);
      alert('Failed to add to cart');
    } finally {
      setAddingToCart(false);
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
              <p className="mt-4 text-gray-600">Loading product...</p>
            </div>
          </div>
          <Footer />
        </div>
      </ProtectedRoute>
    );
  }

  if (error || !product) {
    return (
      <ProtectedRoute>
        <div className="min-h-screen flex flex-col">
          <Header />
          <div className="flex-grow flex items-center justify-center">
            <div className="text-center">
              <p className="text-red-600 mb-4">{error || 'Product not found'}</p>
              <Link href="/products" className="btn-primary">
                Back to Products
              </Link>
            </div>
          </div>
          <Footer />
        </div>
      </ProtectedRoute>
    );
  }

  const mainImage = product.images && product.images.length > 0
    ? product.images[selectedImage]
    : '/placeholder-product.jpg';

  const hasVariants = product.variants && product.variants.length > 0;
  const totalStock = hasVariants && product.variants
    ? product.variants.reduce((sum, v) => sum + v.stock, 0)
    : 0;
  const isOutOfStock = hasVariants && totalStock === 0;
  const currentStock = selectedVariant?.stock || 0;

  return (
    <ProtectedRoute>
      <div className="min-h-screen flex flex-col bg-gray-50">
        <Header />

        <main className="flex-grow py-8">
          <div className="container mx-auto px-4 sm:px-6 lg:px-8">
            <div className="mb-6">
              <Link
                href="/products"
                className="text-primary-600 hover:text-primary-700 font-medium"
              >
                ← Back to Products
              </Link>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
              <div>
                <div className="bg-white rounded-xl shadow-md p-4 mb-4">
                  <div className="aspect-square relative overflow-hidden rounded-lg bg-gray-100">
                    <img
                      src={mainImage}
                      alt={product.name}
                      className="w-full h-full object-cover"
                    />
                    {product.discount_percentage > 0 && (
                      <div className="absolute top-4 right-4 bg-red-600 text-white px-4 py-2 rounded-full text-sm font-bold">
                        -{product.discount_percentage}%
                      </div>
                    )}
                  </div>
                </div>

                {product.images && product.images.length > 1 && (
                  <div className="grid grid-cols-4 gap-2">
                    {product.images.map((image, index) => (
                      <button
                        key={index}
                        onClick={() => setSelectedImage(index)}
                        className={`aspect-square rounded-lg overflow-hidden border-2 transition-colors ${
                          selectedImage === index
                            ? 'border-primary-600'
                            : 'border-gray-200 hover:border-gray-300'
                        }`}
                      >
                        <img
                          src={image}
                          alt={`${product.name} ${index + 1}`}
                          className="w-full h-full object-cover"
                        />
                      </button>
                    ))}
                  </div>
                )}
              </div>

              <div className="bg-white rounded-xl shadow-md p-6">
                {product.brand && (
                  <p className="text-sm text-gray-500 uppercase tracking-wide mb-2">
                    {product.brand.name}
                  </p>
                )}

                <h1 className="text-3xl font-bold text-gray-900 mb-4">
                  {product.name}
                </h1>

                {product.category && (
                  <span className="inline-block px-3 py-1 bg-gray-100 text-gray-600 text-sm rounded-full mb-4">
                    {product.category.name}
                  </span>
                )}

                <div className="flex items-baseline gap-3 mb-6">
                  <span className="text-4xl font-bold text-primary-600">
                    ${parseFloat(product.price_discount).toFixed(2)}
                  </span>
                  {parseFloat(product.price_original) > parseFloat(product.price_discount) && (
                    <span className="text-xl text-gray-500 line-through">
                      ${parseFloat(product.price_original).toFixed(2)}
                    </span>
                  )}
                </div>

                <div className="border-t border-b py-4 mb-6">
                  <p className="text-gray-700 leading-relaxed">
                    {product.description}
                  </p>
                </div>

                {product.features && (
                  <div className="mb-6">
                    <h3 className="font-semibold text-gray-900 mb-2">Features:</h3>
                    <p className="text-gray-700 whitespace-pre-line">
                      {product.features}
                    </p>
                  </div>
                )}

                {hasVariants && product.variants && (
                  <div className="mb-6">
                    <h3 className="font-semibold text-gray-900 mb-3">Select Variant:</h3>
                    <div className="flex flex-wrap gap-2">
                      {product.variants.map((variant) => (
                        <button
                          key={variant.id}
                          onClick={() => setSelectedVariant(variant)}
                          disabled={variant.stock === 0}
                          className={`px-4 py-2 border-2 rounded-lg font-medium transition-colors ${
                            selectedVariant?.id === variant.id
                              ? 'border-primary-600 bg-primary-50 text-primary-600'
                              : variant.stock === 0
                              ? 'border-gray-200 bg-gray-100 text-gray-400 cursor-not-allowed'
                              : 'border-gray-200 hover:border-gray-300'
                          }`}
                        >
                          {variant.size && variant.color
                            ? `${variant.size} / ${variant.color}`
                            : variant.size || variant.color}
                          {variant.stock === 0 && ' (Out of Stock)'}
                        </button>
                      ))}
                    </div>
                  </div>
                )}

                {!isOutOfStock && (
                  <div className="mb-6">
                    <h3 className="font-semibold text-gray-900 mb-3">Quantity:</h3>
                    <div className="flex items-center gap-3">
                      <button
                        onClick={() => setQuantity(Math.max(1, quantity - 1))}
                        className="w-10 h-10 rounded-lg border-2 border-gray-300 hover:border-gray-400 flex items-center justify-center font-bold"
                      >
                        -
                      </button>
                      <span className="text-xl font-semibold w-12 text-center">
                        {quantity}
                      </span>
                      <button
                        onClick={() => setQuantity(Math.min(currentStock || 99, quantity + 1))}
                        className="w-10 h-10 rounded-lg border-2 border-gray-300 hover:border-gray-400 flex items-center justify-center font-bold"
                      >
                        +
                      </button>
                      <span className="text-sm text-gray-500 ml-2">
                        {currentStock} available
                      </span>
                    </div>
                  </div>
                )}

                {isOutOfStock ? (
                  <div className="bg-red-50 border border-red-200 rounded-lg p-4 text-center">
                    <p className="text-red-600 font-semibold">Out of Stock</p>
                  </div>
                ) : (
                  <button
                    onClick={handleAddToCart}
                    disabled={addingToCart || !selectedVariant}
                    className="w-full btn-primary py-4 text-lg"
                  >
                    {addingToCart ? 'Adding to Cart...' : 'Add to Cart'}
                  </button>
                )}

                <div className="mt-6 space-y-2 text-sm text-gray-600">
                  <p>SKU: {product.sku}</p>
                  <p>{product.views_count} views</p>
                </div>
              </div>
            </div>

            {relatedProducts.length > 0 && (
              <section>
                <h2 className="text-3xl font-bold text-gray-900 mb-6">
                  Related Products
                </h2>
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                  {relatedProducts.map((relatedProduct) => (
                    <ProductCard key={relatedProduct.id} product={relatedProduct} />
                  ))}
                </div>
              </section>
            )}
          </div>
        </main>

        <Footer />
      </div>
    </ProtectedRoute>
  );
}

import Link from 'next/link';
import { Product } from '@/lib/api/types';

interface ProductCardProps {
  product: Product;
}

export default function ProductCard({ product }: ProductCardProps) {
  const mainImage = product.images && product.images.length > 0
    ? product.images[0]
    : '/placeholder-product.jpg';

  const hasVariants = product.variants && product.variants.length > 0;
  const totalStock = hasVariants && product.variants
    ? product.variants.reduce((sum, v) => sum + v.stock, 0)
    : 0;
  const isOutOfStock = hasVariants && totalStock === 0;

  return (
    <Link href={`/products/${product.slug}`}>
      <div className="group bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden">
        <div className="relative h-64 overflow-hidden bg-gray-100">
          <img
            src={mainImage}
            alt={product.name}
            className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
          />
          {product.is_featured && (
            <div className="absolute top-3 left-3 bg-primary-600 text-white px-3 py-1 rounded-full text-xs font-bold">
              FEATURED
            </div>
          )}
          {product.discount_percentage > 0 && (
            <div className="absolute top-3 right-3 bg-red-600 text-white px-3 py-1 rounded-full text-xs font-bold">
              -{product.discount_percentage}%
            </div>
          )}
          {isOutOfStock && (
            <div className="absolute inset-0 bg-black bg-opacity-60 flex items-center justify-center">
              <span className="text-white text-lg font-bold">OUT OF STOCK</span>
            </div>
          )}
        </div>

        <div className="p-4">
          {product.brand && (
            <p className="text-xs text-gray-500 uppercase tracking-wide mb-1">
              {product.brand.name}
            </p>
          )}
          <h3 className="text-lg font-semibold text-gray-900 mb-2 line-clamp-2 group-hover:text-primary-600 transition-colors">
            {product.name}
          </h3>

          {product.category && (
            <span className="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded mb-3">
              {product.category.name}
            </span>
          )}

          <div className="flex items-baseline gap-2 mb-2">
            <span className="text-2xl font-bold text-primary-600">
              ${parseFloat(product.price_discount).toFixed(2)}
            </span>
            {parseFloat(product.price_original) > parseFloat(product.price_discount) && (
              <span className="text-sm text-gray-500 line-through">
                ${parseFloat(product.price_original).toFixed(2)}
              </span>
            )}
          </div>

          <div className="flex items-center justify-between text-xs text-gray-500">
            <span>{product.views_count} views</span>
            {hasVariants && (
              <span>{totalStock > 0 ? `${totalStock} in stock` : 'Out of stock'}</span>
            )}
          </div>
        </div>
      </div>
    </Link>
  );
}

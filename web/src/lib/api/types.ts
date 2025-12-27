export interface ApiResponse<T = unknown> {
  success: boolean;
  data?: T;
  message?: string;
}

export interface User {
  id: string;
  firebase_uid: string;
  email: string;
  display_name: string | null;
  phone_number: string | null;
  role: 'USER' | 'ADMIN';
  is_active: boolean;
  created_at: string;
  updated_at: string;
}

export interface Campaign {
  id: number;
  title: string;
  description: string;
  start_date: string;
  end_date: string;
  banner_image: string;
  status: 'DRAFT' | 'ACTIVE' | 'ENDED';
  is_special: boolean;
  created_at: string;
  updated_at: string;
}

export interface Product {
  id: number;
  campaign_id: number;
  brand_id: number;
  category_id: number;
  name: string;
  slug: string;
  sku: string;
  description: string;
  features: string | null;
  price_original: string;
  price_discount: string;
  discount_percentage: number;
  images: string[];
  is_featured: boolean;
  is_active: boolean;
  views_count: number;
  created_at: string;
  updated_at: string;
  brand?: Brand;
  category?: Category;
  campaign?: Campaign;
  variants?: ProductVariant[];
}

export interface ProductVariant {
  id: number;
  product_id: number;
  size: string | null;
  color: string | null;
  stock: number;
  created_at: string;
  updated_at: string;
}

export interface Brand {
  id: number;
  name: string;
  slug: string;
  logo: string | null;
  is_active: boolean;
  created_at: string;
  updated_at: string;
}

export interface Category {
  id: number;
  name: string;
  slug: string;
  icon: string | null;
  is_active: boolean;
  created_at: string;
  updated_at: string;
}

export interface CartItem {
  id: number;
  user_id: number;
  product_id: number;
  variant_id: number | null;
  quantity: number;
  price: string;
  created_at: string;
  updated_at: string;
  product?: Product;
  variant?: ProductVariant;
}

export interface Order {
  id: number;
  user_id: number;
  order_number: string;
  status: 'PENDING' | 'CONFIRMED' | 'PROCESSING' | 'SHIPPED' | 'DELIVERED' | 'CANCELLED' | 'REFUNDED';
  payment_method: 'COD';
  payment_status: 'PENDING' | 'PAID' | 'FAILED' | 'REFUNDED';
  subtotal: string;
  discount: string;
  total: string;
  shipping_address: string;
  shipping_city: string;
  shipping_phone: string;
  notes: string | null;
  created_at: string;
  updated_at: string;
  items?: OrderItem[];
}

export interface OrderItem {
  id: number;
  order_id: number;
  product_id: number;
  variant_id: number | null;
  quantity: number;
  price: string;
  created_at: string;
  updated_at: string;
  product?: Product;
  variant?: ProductVariant;
}

export interface PaginationMeta {
  total: number;
  per_page: number;
  current_page: number;
  last_page: number;
  from: number | null;
  to: number | null;
}

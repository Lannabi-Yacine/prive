import apiClient from './client';
import { ApiResponse, Product, PaginationMeta } from './types';

export interface ProductFilters {
  campaign_id?: number;
  brand_id?: number;
  category_id?: number;
  is_featured?: boolean;
  search?: string;
  sort?: 'price_asc' | 'price_desc' | 'popular' | 'newest';
  per_page?: number;
}

export const productsApi = {
  getAll: async (
    filters?: ProductFilters
  ): Promise<ApiResponse<{ products: Product[]; pagination: PaginationMeta }>> => {
    const response = await apiClient.get('/products', { params: filters });
    return response.data;
  },

  getFeatured: async (): Promise<ApiResponse<{ products: Product[] }>> => {
    const response = await apiClient.get('/products/featured');
    return response.data;
  },

  getById: async (
    id: number
  ): Promise<ApiResponse<{ product: Product; related_products: Product[] }>> => {
    const response = await apiClient.get(`/products/${id}`);
    return response.data;
  },
};

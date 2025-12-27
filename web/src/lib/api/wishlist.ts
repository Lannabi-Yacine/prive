import apiClient from './client';
import { ApiResponse, Product } from './types';

export interface WishlistItem {
  id: number;
  user_id: number;
  product_id: number;
  product?: Product;
  created_at: string;
}

export const wishlistApi = {
  getAll: async (): Promise<ApiResponse<{ items: WishlistItem[] }>> => {
    const response = await apiClient.get('/wishlist');
    return response.data;
  },

  add: async (product_id: number): Promise<ApiResponse<{ item: WishlistItem }>> => {
    const response = await apiClient.post('/wishlist', { product_id });
    return response.data;
  },

  remove: async (product_id: number): Promise<ApiResponse> => {
    const response = await apiClient.delete(`/wishlist/${product_id}`);
    return response.data;
  },

  check: async (product_id: number): Promise<ApiResponse<{ in_wishlist: boolean }>> => {
    const response = await apiClient.get(`/wishlist/check/${product_id}`);
    return response.data;
  },
};

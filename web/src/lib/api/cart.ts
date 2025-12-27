import apiClient from './client';
import { ApiResponse, CartItem } from './types';

export interface AddToCartRequest {
  product_id: number;
  variant_id?: number;
  quantity: number;
}

export const cartApi = {
  getCart: async (): Promise<ApiResponse<{ items: CartItem[]; total: string }>> => {
    const response = await apiClient.get('/cart');
    return response.data;
  },

  addToCart: async (data: AddToCartRequest): Promise<ApiResponse<{ item: CartItem }>> => {
    const response = await apiClient.post('/cart/add', data);
    return response.data;
  },

  updateQuantity: async (
    itemId: number,
    quantity: number
  ): Promise<ApiResponse<{ item: CartItem }>> => {
    const response = await apiClient.put(`/cart/${itemId}`, { quantity });
    return response.data;
  },

  removeItem: async (itemId: number): Promise<ApiResponse> => {
    const response = await apiClient.delete(`/cart/${itemId}`);
    return response.data;
  },

  clearCart: async (): Promise<ApiResponse> => {
    const response = await apiClient.delete('/cart');
    return response.data;
  },
};

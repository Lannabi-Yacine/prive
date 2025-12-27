import apiClient from './client';
import { ApiResponse, Order, PaginationMeta } from './types';

export interface CreateOrderRequest {
  shipping_address: string;
  shipping_city: string;
  shipping_phone: string;
  notes?: string;
}

export const ordersApi = {
  createOrder: async (data: CreateOrderRequest): Promise<ApiResponse<{ order: Order }>> => {
    const response = await apiClient.post('/orders', data);
    return response.data;
  },

  getOrders: async (): Promise<
    ApiResponse<{ orders: Order[]; pagination: PaginationMeta }>
  > => {
    const response = await apiClient.get('/orders');
    return response.data;
  },

  getOrderById: async (id: number): Promise<ApiResponse<{ order: Order }>> => {
    const response = await apiClient.get(`/orders/${id}`);
    return response.data;
  },

  cancelOrder: async (id: number): Promise<ApiResponse> => {
    const response = await apiClient.post(`/orders/${id}/cancel`);
    return response.data;
  },
};

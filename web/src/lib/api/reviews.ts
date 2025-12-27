import apiClient from './client';
import { ApiResponse, User } from './types';

export interface Review {
  id: number;
  user_id: number;
  product_id: number;
  order_id: number;
  rating: number;
  comment: string;
  user?: User;
  created_at: string;
  updated_at: string;
}

export interface CreateReviewRequest {
  product_id: number;
  order_id: number;
  rating: number;
  comment: string;
}

export const reviewsApi = {
  getProductReviews: async (
    productId: number
  ): Promise<ApiResponse<{ reviews: Review[]; average_rating: number; total_reviews: number }>> => {
    const response = await apiClient.get(`/products/${productId}/reviews`);
    return response.data;
  },

  create: async (data: CreateReviewRequest): Promise<ApiResponse<{ review: Review }>> => {
    const response = await apiClient.post('/reviews', data);
    return response.data;
  },

  update: async (
    id: number,
    data: { rating: number; comment: string }
  ): Promise<ApiResponse<{ review: Review }>> => {
    const response = await apiClient.put(`/reviews/${id}`, data);
    return response.data;
  },

  delete: async (id: number): Promise<ApiResponse> => {
    const response = await apiClient.delete(`/reviews/${id}`);
    return response.data;
  },
};

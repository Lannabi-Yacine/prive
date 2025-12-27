import apiClient from './client';
import { ApiResponse, Campaign, PaginationMeta } from './types';

export const campaignsApi = {
  getAll: async (): Promise<
    ApiResponse<{ campaigns: Campaign[]; pagination: PaginationMeta }>
  > => {
    const response = await apiClient.get('/campaigns');
    return response.data;
  },

  getSpecial: async (): Promise<ApiResponse<{ campaigns: Campaign[] }>> => {
    const response = await apiClient.get('/campaigns/special');
    return response.data;
  },

  getUpcoming: async (): Promise<ApiResponse<{ campaigns: Campaign[] }>> => {
    const response = await apiClient.get('/campaigns/upcoming');
    return response.data;
  },

  getById: async (id: number): Promise<ApiResponse<{ campaign: Campaign }>> => {
    const response = await apiClient.get(`/campaigns/${id}`);
    return response.data;
  },
};

import apiClient from './client';
import { ApiResponse } from './types';

export interface Address {
  id: number;
  user_id: number;
  label: string;
  address: string;
  city: string;
  phone: string;
  is_default: boolean;
  created_at: string;
  updated_at: string;
}

export interface CreateAddressRequest {
  label: string;
  address: string;
  city: string;
  phone: string;
  is_default?: boolean;
}

export const addressesApi = {
  getAll: async (): Promise<ApiResponse<{ addresses: Address[] }>> => {
    const response = await apiClient.get('/addresses');
    return response.data;
  },

  create: async (data: CreateAddressRequest): Promise<ApiResponse<{ address: Address }>> => {
    const response = await apiClient.post('/addresses', data);
    return response.data;
  },

  update: async (
    id: number,
    data: Partial<CreateAddressRequest>
  ): Promise<ApiResponse<{ address: Address }>> => {
    const response = await apiClient.put(`/addresses/${id}`, data);
    return response.data;
  },

  delete: async (id: number): Promise<ApiResponse> => {
    const response = await apiClient.delete(`/addresses/${id}`);
    return response.data;
  },

  setDefault: async (id: number): Promise<ApiResponse<{ address: Address }>> => {
    const response = await apiClient.post(`/addresses/${id}/set-default`);
    return response.data;
  },
};

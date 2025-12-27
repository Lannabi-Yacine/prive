import apiClient from './client';
import { ApiResponse, User } from './types';

export interface LoginData {
  firebase_uid: string;
  email: string;
  display_name?: string;
}

export const authApi = {
  login: async (data: LoginData): Promise<ApiResponse<{ user: User }>> => {
    const response = await apiClient.post('/auth/login', data);
    return response.data;
  },

  getProfile: async (): Promise<ApiResponse<{ user: User }>> => {
    const response = await apiClient.get('/auth/profile');
    return response.data;
  },

  updateProfile: async (data: {
    display_name?: string;
    phone_number?: string;
  }): Promise<ApiResponse<{ user: User }>> => {
    const response = await apiClient.put('/auth/profile', data);
    return response.data;
  },
};

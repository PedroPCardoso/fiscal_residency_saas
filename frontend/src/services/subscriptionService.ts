import { api } from './api';
import type {
  Subscription,
  Plan,
  ApiResponse,
} from '@/types';

export const subscriptionService = {
  async getAll(): Promise<Subscription[]> {
    const response = await api.get<ApiResponse<Subscription[]>>('/subscriptions');
    if (response.data.success && response.data.data) {
      return response.data.data;
    }
    return [];
  },

  async getActive(): Promise<Subscription | null> {
    const response = await api.get<ApiResponse<Subscription>>('/subscriptions/active');
    if (response.data.success && response.data.data) {
      return response.data.data;
    }
    return null;
  },

  async create(plan: string): Promise<{ subscription: Subscription; client_secret: string }> {
    const response = await api.post<ApiResponse<{ subscription: Subscription; client_secret: string }>>(
      '/subscriptions',
      { plan }
    );
    if (response.data.success && response.data.data) {
      return response.data.data;
    }
    throw new Error(response.data.message || 'Erro ao criar assinatura');
  },

  async cancel(id: number): Promise<void> {
    const response = await api.post<ApiResponse>(`/subscriptions/${id}/cancel`);
    if (!response.data.success) {
      throw new Error(response.data.message || 'Erro ao cancelar assinatura');
    }
  },

  async getPlans(): Promise<Record<string, Plan>> {
    const response = await api.get<ApiResponse<Record<string, Plan>>>('/subscriptions/plans');
    if (response.data.success && response.data.data) {
      return response.data.data;
    }
    return {};
  },
};

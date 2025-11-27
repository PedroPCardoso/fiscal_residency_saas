import { api } from './api';
import type {
  TaxCalculation,
  ApiResponse,
} from '@/types';

export interface TaxCalculationRequest {
  current_country: string;
  target_country: string;
  income: number;
}

export const taxService = {
  async getAll(): Promise<TaxCalculation[]> {
    const response = await api.get<ApiResponse<TaxCalculation[]>>('/tax-calculator');
    if (response.data.success && response.data.data) {
      return response.data.data;
    }
    return [];
  },

  async calculate(data: TaxCalculationRequest): Promise<TaxCalculation> {
    const response = await api.post<ApiResponse<TaxCalculation>>('/tax-calculator/calculate', data);
    if (response.data.success && response.data.data) {
      return response.data.data;
    }
    throw new Error(response.data.message || 'Erro ao calcular impostos');
  },

  async getById(id: number): Promise<TaxCalculation> {
    const response = await api.get<ApiResponse<TaxCalculation>>(`/tax-calculator/${id}`);
    if (response.data.success && response.data.data) {
      return response.data.data;
    }
    throw new Error('Cálculo não encontrado');
  },

  async getCountries(): Promise<string[]> {
    const response = await api.get<ApiResponse<string[]>>('/tax-calculator/countries');
    if (response.data.success && response.data.data) {
      return response.data.data;
    }
    return [];
  },

  async delete(id: number): Promise<void> {
    const response = await api.delete<ApiResponse>(`/tax-calculator/${id}`);
    if (!response.data.success) {
      throw new Error(response.data.message || 'Erro ao excluir cálculo');
    }
  },
};

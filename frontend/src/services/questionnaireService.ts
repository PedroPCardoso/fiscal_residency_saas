import { api } from './api';
import type {
  Questionnaire,
  QuestionnaireData,
  ApiResponse,
} from '@/types';

export const questionnaireService = {
  async getAll(): Promise<Questionnaire[]> {
    const response = await api.get<ApiResponse<Questionnaire[]>>('/questionnaires');
    if (response.data.success && response.data.data) {
      return response.data.data;
    }
    return [];
  },

  async create(data: QuestionnaireData): Promise<Questionnaire> {
    const response = await api.post<ApiResponse<Questionnaire>>('/questionnaires', { data });
    if (response.data.success && response.data.data) {
      return response.data.data;
    }
    throw new Error(response.data.message || 'Erro ao criar questionário');
  },

  async getById(id: number): Promise<Questionnaire> {
    const response = await api.get<ApiResponse<Questionnaire>>(`/questionnaires/${id}`);
    if (response.data.success && response.data.data) {
      return response.data.data;
    }
    throw new Error('Questionário não encontrado');
  },

  async analyze(id: number): Promise<Questionnaire> {
    const response = await api.post<ApiResponse<Questionnaire>>(`/questionnaires/${id}/analyze`);
    if (response.data.success && response.data.data) {
      return response.data.data;
    }
    throw new Error(response.data.message || 'Erro ao analisar questionário');
  },

  async delete(id: number): Promise<void> {
    const response = await api.delete<ApiResponse>(`/questionnaires/${id}`);
    if (!response.data.success) {
      throw new Error(response.data.message || 'Erro ao excluir questionário');
    }
  },
};

import { api } from './api';
import type {
  Roadmap,
  ApiResponse,
} from '@/types';

export const roadmapService = {
  async getAll(): Promise<Roadmap[]> {
    const response = await api.get<ApiResponse<Roadmap[]>>('/roadmaps');
    if (response.data.success && response.data.data) {
      return response.data.data;
    }
    return [];
  },

  async generateFromQuestionnaire(questionnaireId: number): Promise<Roadmap> {
    const response = await api.post<ApiResponse<Roadmap>>('/roadmaps/generate-from-questionnaire', {
      questionnaire_id: questionnaireId,
    });
    if (response.data.success && response.data.data) {
      return response.data.data;
    }
    throw new Error(response.data.message || 'Erro ao gerar roadmap');
  },

  async generateFromData(data: Record<string, any>): Promise<Roadmap> {
    const response = await api.post<ApiResponse<Roadmap>>('/roadmaps/generate-from-data', { data });
    if (response.data.success && response.data.data) {
      return response.data.data;
    }
    throw new Error(response.data.message || 'Erro ao gerar roadmap');
  },

  async getById(id: number): Promise<Roadmap> {
    const response = await api.get<ApiResponse<Roadmap>>(`/roadmaps/${id}`);
    if (response.data.success && response.data.data) {
      return response.data.data;
    }
    throw new Error('Roadmap não encontrado');
  },

  async delete(id: number): Promise<void> {
    const response = await api.delete<ApiResponse>(`/roadmaps/${id}`);
    if (!response.data.success) {
      throw new Error(response.data.message || 'Erro ao excluir roadmap');
    }
  },
};

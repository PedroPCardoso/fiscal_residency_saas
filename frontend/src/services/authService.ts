import { api } from './api';
import type {
  LoginCredentials,
  RegisterData,
  AuthResponse,
  ApiResponse,
  User,
} from '@/types';

export const authService = {
  async register(data: RegisterData): Promise<AuthResponse> {
    const response = await api.post<ApiResponse<AuthResponse>>('/auth/register', data);
    if (response.data.success && response.data.data) {
      const { token, user } = response.data.data;
      localStorage.setItem('auth_token', token);
      return response.data.data;
    }
    throw new Error(response.data.message || 'Erro ao registrar');
  },

  async login(credentials: LoginCredentials): Promise<AuthResponse> {
    const response = await api.post<ApiResponse<AuthResponse>>('/auth/login', credentials);
    if (response.data.success && response.data.data) {
      const { token, user } = response.data.data;
      localStorage.setItem('auth_token', token);
      return response.data.data;
    }
    throw new Error(response.data.message || 'Erro ao fazer login');
  },

  async logout(): Promise<void> {
    try {
      await api.post('/auth/logout');
    } finally {
      localStorage.removeItem('auth_token');
    }
  },

  async me(): Promise<User> {
    const response = await api.get<ApiResponse<{ user: User }>>('/auth/me');
    if (response.data.success && response.data.data) {
      return response.data.data.user;
    }
    throw new Error('Erro ao obter dados do usuário');
  },

  isAuthenticated(): boolean {
    return !!localStorage.getItem('auth_token');
  },
};

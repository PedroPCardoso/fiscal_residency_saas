import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import { authService } from '@/services/authService';
import type { User, LoginCredentials, RegisterData } from '@/types';

export const useAuthStore = defineStore('auth', () => {
  const user = ref<User | null>(null);
  const loading = ref(false);
  const error = ref<string | null>(null);

  const isAuthenticated = computed(() => {
    return !!user.value && authService.isAuthenticated();
  });

  const isPremium = computed(() => {
    return user.value?.subscription_tier === 'premium' || user.value?.subscription_tier === 'pro';
  });

  const isPro = computed(() => {
    return user.value?.subscription_tier === 'pro';
  });

  async function register(data: RegisterData) {
    loading.value = true;
    error.value = null;
    try {
      const response = await authService.register(data);
      user.value = response.user;
      return true;
    } catch (err: any) {
      error.value = err.message || 'Erro ao registrar';
      return false;
    } finally {
      loading.value = false;
    }
  }

  async function login(credentials: LoginCredentials) {
    loading.value = true;
    error.value = null;
    try {
      const response = await authService.login(credentials);
      user.value = response.user;
      return true;
    } catch (err: any) {
      error.value = err.message || 'Erro ao fazer login';
      return false;
    } finally {
      loading.value = false;
    }
  }

  async function logout() {
    loading.value = true;
    error.value = null;
    try {
      await authService.logout();
      user.value = null;
    } catch (err: any) {
      error.value = err.message || 'Erro ao fazer logout';
    } finally {
      loading.value = false;
    }
  }

  async function fetchUser() {
    if (!authService.isAuthenticated()) {
      return;
    }
    
    loading.value = true;
    error.value = null;
    try {
      user.value = await authService.me();
    } catch (err: any) {
      error.value = err.message || 'Erro ao buscar dados do usuário';
      user.value = null;
    } finally {
      loading.value = false;
    }
  }

  return {
    user,
    loading,
    error,
    isAuthenticated,
    isPremium,
    isPro,
    register,
    login,
    logout,
    fetchUser,
  };
});

<template>
  <nav class="bg-white shadow-lg">
    <div class="container mx-auto px-4">
      <div class="flex justify-between items-center py-4">
        <div class="flex items-center space-x-4">
          <router-link to="/dashboard" class="text-2xl font-bold text-blue-600">
            Fiscal Residency SaaS
          </router-link>
        </div>

        <div class="flex items-center space-x-6">
          <router-link
            to="/dashboard"
            class="text-gray-700 hover:text-blue-600 transition"
          >
            Dashboard
          </router-link>
          <router-link
            to="/questionnaire"
            class="text-gray-700 hover:text-blue-600 transition"
          >
            Questionário
          </router-link>
          <router-link
            to="/tax-calculator"
            class="text-gray-700 hover:text-blue-600 transition"
          >
            Calculadora
          </router-link>
          <router-link
            v-if="authStore.isPremium"
            to="/roadmap"
            class="text-gray-700 hover:text-blue-600 transition"
          >
            Roadmap
          </router-link>
          <router-link
            to="/subscriptions"
            class="text-gray-700 hover:text-blue-600 transition"
          >
            Planos
          </router-link>

          <div class="flex items-center space-x-4">
            <span class="text-sm text-gray-600">
              {{ authStore.user?.name }}
              <span class="ml-2 px-2 py-1 text-xs rounded-full" :class="subscriptionClass">
                {{ authStore.user?.subscription_tier }}
              </span>
            </span>
            <button
              @click="handleLogout"
              class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition"
            >
              Sair
            </button>
          </div>
        </div>
      </div>
    </div>
  </nav>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/authStore';

const router = useRouter();
const authStore = useAuthStore();

const subscriptionClass = computed(() => {
  const tier = authStore.user?.subscription_tier;
  if (tier === 'pro') return 'bg-purple-200 text-purple-800';
  if (tier === 'premium') return 'bg-blue-200 text-blue-800';
  return 'bg-gray-200 text-gray-800';
});

const handleLogout = async () => {
  await authStore.logout();
  router.push('/login');
};
</script>

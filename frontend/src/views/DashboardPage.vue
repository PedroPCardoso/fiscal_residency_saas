<template>
  <div>
    <h1 class="text-4xl font-bold mb-8">Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
      <div class="bg-white p-6 rounded-lg shadow-lg">
        <h3 class="text-lg font-semibold text-gray-600 mb-2">Questionários</h3>
        <p class="text-3xl font-bold text-blue-600">{{ stats.questionnaires }}</p>
      </div>

      <div class="bg-white p-6 rounded-lg shadow-lg">
        <h3 class="text-lg font-semibold text-gray-600 mb-2">Cálculos</h3>
        <p class="text-3xl font-bold text-green-600">{{ stats.calculations }}</p>
      </div>

      <div class="bg-white p-6 rounded-lg shadow-lg">
        <h3 class="text-lg font-semibold text-gray-600 mb-2">Roadmaps</h3>
        <p class="text-3xl font-bold text-purple-600">{{ stats.roadmaps }}</p>
      </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-lg mb-8">
      <h2 class="text-2xl font-bold mb-4">Ações Rápidas</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <router-link
          to="/questionnaire"
          class="p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition text-center"
        >
          <div class="text-3xl mb-2">📋</div>
          <p class="font-semibold">Novo Questionário</p>
        </router-link>

        <router-link
          to="/tax-calculator"
          class="p-4 bg-green-50 rounded-lg hover:bg-green-100 transition text-center"
        >
          <div class="text-3xl mb-2">📊</div>
          <p class="font-semibold">Calcular Impostos</p>
        </router-link>

        <router-link
          v-if="authStore.isPremium"
          to="/roadmap"
          class="p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition text-center"
        >
          <div class="text-3xl mb-2">🗺️</div>
          <p class="font-semibold">Gerar Roadmap</p>
        </router-link>

        <router-link
          to="/subscriptions"
          class="p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition text-center"
        >
          <div class="text-3xl mb-2">💎</div>
          <p class="font-semibold">Upgrade de Plano</p>
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useAuthStore } from '@/stores/authStore';
import { questionnaireService } from '@/services/questionnaireService';
import { taxService } from '@/services/taxService';
import { roadmapService } from '@/services/roadmapService';

const authStore = useAuthStore();

const stats = ref({
  questionnaires: 0,
  calculations: 0,
  roadmaps: 0,
});

onMounted(async () => {
  try {
    const [questionnaires, calculations, roadmaps] = await Promise.all([
      questionnaireService.getAll(),
      taxService.getAll(),
      roadmapService.getAll(),
    ]);

    stats.value = {
      questionnaires: questionnaires.length,
      calculations: calculations.length,
      roadmaps: roadmaps.length,
    };
  } catch (error) {
    console.error('Error loading stats:', error);
  }
});
</script>

<template>
  <div class="max-w-4xl mx-auto">
    <h1 class="text-4xl font-bold mb-8">Roadmap Personalizado</h1>

    <div class="bg-white p-8 rounded-lg shadow-lg mb-8">
      <h2 class="text-2xl font-bold mb-4">Gerar Novo Roadmap</h2>
      <p class="text-gray-600 mb-4">
        Gere um roadmap personalizado baseado no seu questionário ou dados customizados.
      </p>

      <div class="space-y-4">
        <button
          @click="generateFromLatestQuestionnaire"
          :disabled="loading"
          class="w-full py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition disabled:opacity-50"
        >
          {{ loading ? 'Gerando...' : 'Gerar do Último Questionário' }}
        </button>

        <button
          v-if="authStore.isPro"
          @click="showCustomForm = !showCustomForm"
          class="w-full py-3 bg-purple-600 text-white rounded-lg font-semibold hover:bg-purple-700 transition"
        >
          {{ showCustomForm ? 'Ocultar' : 'Gerar Roadmap Customizado' }}
        </button>
      </div>
    </div>

    <div v-if="roadmaps.length > 0" class="space-y-6">
      <h2 class="text-2xl font-bold">Seus Roadmaps</h2>
      <div v-for="roadmap in roadmaps" :key="roadmap.id" class="bg-white p-6 rounded-lg shadow-lg">
        <div class="flex justify-between items-start mb-4">
          <p class="text-sm text-gray-500">Criado em: {{ new Date(roadmap.created_at).toLocaleDateString() }}</p>
          <button
            @click="deleteRoadmap(roadmap.id)"
            class="text-red-600 hover:text-red-800"
          >
            Excluir
          </button>
        </div>
        <div class="prose max-w-none whitespace-pre-wrap">
          {{ roadmap.content }}
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { roadmapService } from '@/services/roadmapService';
import { questionnaireService } from '@/services/questionnaireService';
import { useAuthStore } from '@/stores/authStore';
import type { Roadmap } from '@/types';

const authStore = useAuthStore();
const loading = ref(false);
const roadmaps = ref<Roadmap[]>([]);
const showCustomForm = ref(false);

onMounted(async () => {
  await loadRoadmaps();
});

const loadRoadmaps = async () => {
  try {
    roadmaps.value = await roadmapService.getAll();
  } catch (error) {
    console.error('Error loading roadmaps:', error);
  }
};

const generateFromLatestQuestionnaire = async () => {
  loading.value = true;
  try {
    const questionnaires = await questionnaireService.getAll();
    if (questionnaires.length === 0) {
      alert('Você precisa criar um questionário primeiro!');
      return;
    }

    const latest = questionnaires[0];
    await roadmapService.generateFromQuestionnaire(latest.id);
    await loadRoadmaps();
    alert('Roadmap gerado com sucesso!');
  } catch (error: any) {
    alert(error.message || 'Erro ao gerar roadmap');
  } finally {
    loading.value = false;
  }
};

const deleteRoadmap = async (id: number) => {
  if (!confirm('Tem certeza que deseja excluir este roadmap?')) return;
  
  try {
    await roadmapService.delete(id);
    await loadRoadmaps();
  } catch (error: any) {
    alert(error.message || 'Erro ao excluir roadmap');
  }
};
</script>

<template>
  <div class="max-w-3xl mx-auto">
    <h1 class="text-4xl font-bold mb-8">Questionário de Perfil Fiscal</h1>

    <div v-if="success" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
      Questionário criado com sucesso! Deseja analisar com IA?
      <button
        @click="analyzeQuestionnaire"
        class="ml-4 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700"
      >
        Analisar com IA
      </button>
    </div>

    <form @submit.prevent="handleSubmit" class="bg-white p-8 rounded-lg shadow-lg">
      <div class="mb-6">
        <label class="block text-gray-700 font-semibold mb-2">País Atual *</label>
        <input
          v-model="form.current_country"
          type="text"
          required
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          placeholder="Brasil"
        />
      </div>

      <div class="mb-6">
        <label class="block text-gray-700 font-semibold mb-2">Renda Anual (USD) *</label>
        <input
          v-model.number="form.annual_income"
          type="number"
          required
          min="0"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          placeholder="100000"
        />
      </div>

      <div class="mb-6">
        <label class="block text-gray-700 font-semibold mb-2">Patrimônio (USD)</label>
        <input
          v-model.number="form.assets"
          type="number"
          min="0"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          placeholder="500000"
        />
      </div>

      <div class="mb-6">
        <label class="block text-gray-700 font-semibold mb-2">Profissão</label>
        <input
          v-model="form.profession"
          type="text"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          placeholder="Desenvolvedor"
        />
      </div>

      <div class="mb-6">
        <label class="block text-gray-700 font-semibold mb-2">Situação Familiar</label>
        <select
          v-model="form.family_status"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
          <option value="">Selecione...</option>
          <option value="single">Solteiro(a)</option>
          <option value="married">Casado(a)</option>
          <option value="married_with_children">Casado(a) com filhos</option>
        </select>
      </div>

      <div class="mb-6">
        <label class="block text-gray-700 font-semibold mb-2">Países de Interesse</label>
        <input
          v-model="targetCountriesInput"
          type="text"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          placeholder="Portugal, Dubai, Paraguai (separados por vírgula)"
        />
      </div>

      <div class="mb-6">
        <label class="block text-gray-700 font-semibold mb-2">Prazo para Mudança</label>
        <select
          v-model="form.move_timeframe"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
          <option value="">Selecione...</option>
          <option value="0-6months">0-6 meses</option>
          <option value="6-12months">6-12 meses</option>
          <option value="1-2years">1-2 anos</option>
          <option value="2+years">Mais de 2 anos</option>
        </select>
      </div>

      <button
        type="submit"
        :disabled="loading"
        class="w-full py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition disabled:opacity-50"
      >
        {{ loading ? 'Enviando...' : 'Enviar Questionário' }}
      </button>
    </form>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, computed } from 'vue';
import { questionnaireService } from '@/services/questionnaireService';
import type { QuestionnaireData } from '@/types';

const loading = ref(false);
const success = ref(false);
const lastQuestionnaireId = ref<number | null>(null);

const form = reactive<QuestionnaireData>({
  current_country: '',
  annual_income: 0,
  assets: 0,
  profession: '',
  family_status: '',
  target_countries: [],
  move_timeframe: '',
  priorities: [],
});

const targetCountriesInput = ref('');

const handleSubmit = async () => {
  loading.value = true;
  success.value = false;
  try {
    // Parse target countries
    if (targetCountriesInput.value) {
      form.target_countries = targetCountriesInput.value.split(',').map(c => c.trim());
    }

    const questionnaire = await questionnaireService.create(form);
    lastQuestionnaireId.value = questionnaire.id;
    success.value = true;
    
    // Reset form
    Object.keys(form).forEach(key => {
      if (typeof form[key] === 'number') {
        form[key] = 0;
      } else if (Array.isArray(form[key])) {
        form[key] = [];
      } else {
        form[key] = '';
      }
    });
    targetCountriesInput.value = '';
  } catch (error: any) {
    alert(error.message || 'Erro ao criar questionário');
  } finally {
    loading.value = false;
  }
};

const analyzeQuestionnaire = async () => {
  if (!lastQuestionnaireId.value) return;
  
  loading.value = true;
  try {
    await questionnaireService.analyze(lastQuestionnaireId.value);
    alert('Análise realizada com sucesso!');
    success.value = false;
  } catch (error: any) {
    alert(error.message || 'Erro ao analisar questionário');
  } finally {
    loading.value = false;
  }
};
</script>

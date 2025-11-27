<template>
  <div class="max-w-5xl mx-auto">
    <h1 class="text-4xl font-bold mb-8">Calculadora de Impostos</h1>

    <div class="bg-white p-8 rounded-lg shadow-lg mb-8">
      <form @submit.prevent="handleCalculate" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label class="block text-gray-700 font-semibold mb-2">País Atual</label>
          <select
            v-model="form.current_country"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="">Selecione...</option>
            <option v-for="country in countries" :key="country" :value="country">
              {{ country }}
            </option>
          </select>
        </div>

        <div>
          <label class="block text-gray-700 font-semibold mb-2">País Alvo</label>
          <select
            v-model="form.target_country"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="">Selecione...</option>
            <option v-for="country in countries" :key="country" :value="country">
              {{ country }}
            </option>
          </select>
        </div>

        <div>
          <label class="block text-gray-700 font-semibold mb-2">Renda Anual (USD)</label>
          <input
            v-model.number="form.income"
            type="number"
            required
            min="0"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>

        <div class="md:col-span-3">
          <button
            type="submit"
            :disabled="loading"
            class="w-full py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition disabled:opacity-50"
          >
            {{ loading ? 'Calculando...' : 'Calcular' }}
          </button>
        </div>
      </form>
    </div>

    <div v-if="result" class="bg-white p-8 rounded-lg shadow-lg">
      <h2 class="text-2xl font-bold mb-6">Resultados</h2>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="border-2 border-gray-300 rounded-lg p-6">
          <h3 class="text-xl font-bold mb-4">{{ result.results.current_country.country }}</h3>
          <div class="space-y-2">
            <p><span class="font-semibold">Renda Bruta:</span> ${{ result.results.current_country.gross_income.toLocaleString() }}</p>
            <p><span class="font-semibold">Total de Impostos:</span> ${{ result.results.current_country.total_tax.toLocaleString() }}</p>
            <p><span class="font-semibold">Renda Líquida:</span> ${{ result.results.current_country.net_income.toLocaleString() }}</p>
            <p><span class="font-semibold">Taxa Efetiva:</span> {{ result.results.current_country.effective_rate }}%</p>
          </div>
        </div>

        <div class="border-2 border-green-500 rounded-lg p-6">
          <h3 class="text-xl font-bold mb-4">{{ result.results.target_country.country }}</h3>
          <div class="space-y-2">
            <p><span class="font-semibold">Renda Bruta:</span> ${{ result.results.target_country.gross_income.toLocaleString() }}</p>
            <p><span class="font-semibold">Total de Impostos:</span> ${{ result.results.target_country.total_tax.toLocaleString() }}</p>
            <p><span class="font-semibold">Renda Líquida:</span> ${{ result.results.target_country.net_income.toLocaleString() }}</p>
            <p><span class="font-semibold">Taxa Efetiva:</span> {{ result.results.target_country.effective_rate }}%</p>
          </div>
        </div>
      </div>

      <div class="bg-green-50 border-2 border-green-500 rounded-lg p-6">
        <h3 class="text-xl font-bold mb-4">Economia Total</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
          <div>
            <p class="text-gray-600 mb-1">Economia em Impostos</p>
            <p class="text-3xl font-bold text-green-600">
              ${{ result.results.comparison.tax_savings.toLocaleString() }}
            </p>
          </div>
          <div>
            <p class="text-gray-600 mb-1">Percentual de Economia</p>
            <p class="text-3xl font-bold text-green-600">
              {{ result.results.comparison.savings_percentage.toFixed(2) }}%
            </p>
          </div>
          <div>
            <p class="text-gray-600 mb-1">Aumento Renda Líquida</p>
            <p class="text-3xl font-bold text-green-600">
              ${{ result.results.comparison.net_income_increase.toLocaleString() }}
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue';
import { taxService, type TaxCalculationRequest } from '@/services/taxService';
import type { TaxCalculation } from '@/types';

const loading = ref(false);
const countries = ref<string[]>([]);
const result = ref<TaxCalculation | null>(null);

const form = reactive<TaxCalculationRequest>({
  current_country: '',
  target_country: '',
  income: 0,
});

onMounted(async () => {
  countries.value = await taxService.getCountries();
});

const handleCalculate = async () => {
  loading.value = true;
  try {
    result.value = await taxService.calculate(form);
  } catch (error: any) {
    alert(error.message || 'Erro ao calcular impostos');
  } finally {
    loading.value = false;
  }
};
</script>

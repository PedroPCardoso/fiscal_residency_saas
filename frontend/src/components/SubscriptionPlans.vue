<template>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div
      v-for="(plan, key) in plans"
      :key="key"
      class="bg-white rounded-lg shadow-lg p-6 border-2"
      :class="{
        'border-blue-500': key === 'premium',
        'border-purple-500': key === 'pro',
        'border-gray-300': key === 'free',
      }"
    >
      <div class="text-center">
        <h3 class="text-2xl font-bold mb-2 capitalize">{{ key }}</h3>
        <div class="text-4xl font-bold mb-4">
          ${{ (plan.price / 100).toFixed(2) }}
          <span class="text-sm text-gray-600">/mês</span>
        </div>
      </div>

      <div class="space-y-3 mb-6">
        <div v-if="key === 'free'" class="space-y-2">
          <p class="flex items-center">
            <span class="text-green-500 mr-2">✓</span>
            Calculadora de impostos básica
          </p>
          <p class="flex items-center">
            <span class="text-green-500 mr-2">✓</span>
            Até 3 cálculos por mês
          </p>
        </div>

        <div v-if="key === 'premium'" class="space-y-2">
          <p class="flex items-center">
            <span class="text-green-500 mr-2">✓</span>
            Tudo do Free
          </p>
          <p class="flex items-center">
            <span class="text-green-500 mr-2">✓</span>
            Análise com IA
          </p>
          <p class="flex items-center">
            <span class="text-green-500 mr-2">✓</span>
            Roadmap personalizado
          </p>
          <p class="flex items-center">
            <span class="text-green-500 mr-2">✓</span>
            Cálculos ilimitados
          </p>
        </div>

        <div v-if="key === 'pro'" class="space-y-2">
          <p class="flex items-center">
            <span class="text-green-500 mr-2">✓</span>
            Tudo do Premium
          </p>
          <p class="flex items-center">
            <span class="text-green-500 mr-2">✓</span>
            Roadmaps customizados
          </p>
          <p class="flex items-center">
            <span class="text-green-500 mr-2">✓</span>
            Suporte prioritário
          </p>
          <p class="flex items-center">
            <span class="text-green-500 mr-2">✓</span>
            Consultoria personalizada
          </p>
        </div>
      </div>

      <button
        @click="$emit('select-plan', key)"
        :disabled="loading || currentPlan === key"
        class="w-full py-3 px-6 rounded-lg font-semibold transition"
        :class="{
          'bg-blue-600 text-white hover:bg-blue-700': key === 'premium',
          'bg-purple-600 text-white hover:bg-purple-700': key === 'pro',
          'bg-gray-600 text-white hover:bg-gray-700': key === 'free',
          'opacity-50 cursor-not-allowed': loading || currentPlan === key,
        }"
      >
        {{ currentPlan === key ? 'Plano Atual' : key === 'free' ? 'Gratuito' : 'Assinar' }}
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { Plan } from '@/types';

defineProps<{
  plans: Record<string, Plan>;
  loading?: boolean;
  currentPlan?: string;
}>();

defineEmits<{
  'select-plan': [plan: string];
}>();
</script>

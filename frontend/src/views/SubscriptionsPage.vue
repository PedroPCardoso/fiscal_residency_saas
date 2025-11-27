<template>
  <div class="max-w-6xl mx-auto">
    <h1 class="text-4xl font-bold mb-4 text-center">Escolha Seu Plano</h1>
    <p class="text-xl text-gray-600 mb-12 text-center">
      Desbloqueie todo o potencial da plataforma
    </p>

    <LoadingSpinner v-if="loading" />

    <SubscriptionPlans
      v-else
      :plans="plans"
      :current-plan="authStore.user?.subscription_tier"
      :loading="subscribing"
      @select-plan="handleSelectPlan"
    />

    <div v-if="activeSubscription" class="mt-12 bg-white p-6 rounded-lg shadow-lg">
      <h2 class="text-2xl font-bold mb-4">Sua Assinatura Atual</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <p class="text-gray-600">Plano:</p>
          <p class="text-xl font-bold capitalize">{{ activeSubscription.plan }}</p>
        </div>
        <div>
          <p class="text-gray-600">Status:</p>
          <p class="text-xl font-bold capitalize">{{ activeSubscription.status }}</p>
        </div>
      </div>

      <button
        v-if="activeSubscription.plan !== 'free'"
        @click="cancelSubscription"
        :disabled="subscribing"
        class="mt-6 px-6 py-3 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition disabled:opacity-50"
      >
        {{ subscribing ? 'Cancelando...' : 'Cancelar Assinatura' }}
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { subscriptionService } from '@/services/subscriptionService';
import { useAuthStore } from '@/stores/authStore';
import SubscriptionPlans from '@/components/SubscriptionPlans.vue';
import LoadingSpinner from '@/components/LoadingSpinner.vue';
import type { Subscription, Plan } from '@/types';

const authStore = useAuthStore();
const loading = ref(true);
const subscribing = ref(false);
const plans = ref<Record<string, Plan>>({});
const activeSubscription = ref<Subscription | null>(null);

onMounted(async () => {
  try {
    [plans.value, activeSubscription.value] = await Promise.all([
      subscriptionService.getPlans(),
      subscriptionService.getActive(),
    ]);
  } catch (error) {
    console.error('Error loading subscriptions:', error);
  } finally {
    loading.value = false;
  }
});

const handleSelectPlan = async (plan: string) => {
  if (plan === 'free') {
    alert('Você já está no plano gratuito!');
    return;
  }

  if (!confirm(`Deseja assinar o plano ${plan}?`)) return;

  subscribing.value = true;
  try {
    const result = await subscriptionService.create(plan);
    alert('Assinatura criada com sucesso! Redirecionando para pagamento...');
    // Here you would typically redirect to Stripe Checkout
    // or handle the payment with Stripe Elements
    await authStore.fetchUser();
    activeSubscription.value = result.subscription;
  } catch (error: any) {
    alert(error.message || 'Erro ao criar assinatura');
  } finally {
    subscribing.value = false;
  }
};

const cancelSubscription = async () => {
  if (!activeSubscription.value) return;
  if (!confirm('Tem certeza que deseja cancelar sua assinatura?')) return;

  subscribing.value = true;
  try {
    await subscriptionService.cancel(activeSubscription.value.id);
    alert('Assinatura cancelada com sucesso!');
    await authStore.fetchUser();
    activeSubscription.value = null;
  } catch (error: any) {
    alert(error.message || 'Erro ao cancelar assinatura');
  } finally {
    subscribing.value = false;
  }
};
</script>

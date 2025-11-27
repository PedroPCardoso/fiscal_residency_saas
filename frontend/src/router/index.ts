import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/authStore';

const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/',
      name: 'home',
      component: () => import('@/views/HomePage.vue'),
    },
    {
      path: '/login',
      name: 'login',
      component: () => import('@/views/LoginPage.vue'),
      meta: { guest: true },
    },
    {
      path: '/register',
      name: 'register',
      component: () => import('@/views/RegisterPage.vue'),
      meta: { guest: true },
    },
    {
      path: '/dashboard',
      name: 'dashboard',
      component: () => import('@/views/DashboardPage.vue'),
      meta: { requiresAuth: true },
    },
    {
      path: '/questionnaire',
      name: 'questionnaire',
      component: () => import('@/views/QuestionnairePage.vue'),
      meta: { requiresAuth: true },
    },
    {
      path: '/tax-calculator',
      name: 'taxCalculator',
      component: () => import('@/views/TaxCalculatorPage.vue'),
      meta: { requiresAuth: true },
    },
    {
      path: '/roadmap',
      name: 'roadmap',
      component: () => import('@/views/RoadmapPage.vue'),
      meta: { requiresAuth: true, requiresPremium: true },
    },
    {
      path: '/subscriptions',
      name: 'subscriptions',
      component: () => import('@/views/SubscriptionsPage.vue'),
      meta: { requiresAuth: true },
    },
  ],
});

// Navigation guard
router.beforeEach(async (to, from, next) => {
  const authStore = useAuthStore();

  // Fetch user if authenticated but user data not loaded
  if (!authStore.user && authStore.isAuthenticated) {
    await authStore.fetchUser();
  }

  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next({ name: 'login' });
  } else if (to.meta.guest && authStore.isAuthenticated) {
    next({ name: 'dashboard' });
  } else if (to.meta.requiresPremium && !authStore.isPremium) {
    next({ name: 'subscriptions' });
  } else {
    next();
  }
});

export default router;

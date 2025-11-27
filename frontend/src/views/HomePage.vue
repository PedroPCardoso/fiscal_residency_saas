<template>
  <div class="flex flex-col items-center justify-center min-h-screen">
    <div class="text-center max-w-4xl px-4">
      <h1 class="text-5xl font-bold text-gray-900 mb-6">
        Planejamento de Residência Fiscal Inteligente
      </h1>
      <p class="text-xl text-gray-600 mb-8">
        Descubra os melhores países para sua residência fiscal e economize milhares em impostos.
        Powered by IA.
      </p>

      <div class="flex gap-4 justify-center">
        <router-link
          to="/register"
          class="px-8 py-4 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition text-lg"
        >
          Começar Gratuitamente
        </router-link>
        <router-link
          to="/login"
          class="px-8 py-4 bg-gray-200 text-gray-800 rounded-lg font-semibold hover:bg-gray-300 transition text-lg"
        >
          Login
        </router-link>
      </div>

      <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white p-6 rounded-lg shadow-lg">
          <div class="text-4xl mb-4">🤖</div>
          <h3 class="text-xl font-bold mb-2">Análise com IA</h3>
          <p class="text-gray-600">
            Nossa IA analisa seu perfil e recomenda os melhores países para sua situação.
          </p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-lg">
          <div class="text-4xl mb-4">📊</div>
          <h3 class="text-xl font-bold mb-2">Cálculo Preciso</h3>
          <p class="text-gray-600">
            Compare impostos entre países e veja quanto você pode economizar.
          </p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-lg">
          <div class="text-4xl mb-4">🗺️</div>
          <h3 class="text-xl font-bold mb-2">Roadmap Personalizado</h3>
          <p class="text-gray-600">
            Receba um plano passo a passo para realizar sua mudança fiscal.
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
// Home page
</script>

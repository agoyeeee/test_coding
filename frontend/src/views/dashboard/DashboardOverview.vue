<template>
  <div class="space-y-6">
    <!-- Welcome section -->
    <div class="bg-gradient-to-r from-emerald-500 to-teal-600 rounded-2xl p-6 md:p-8 text-white shadow-lg relative overflow-hidden">
      <!-- Background circles -->
      <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-white/10 rounded-full blur-xl"></div>
      <div class="absolute right-12 top-4 w-24 h-24 bg-white/15 rounded-full blur-xl"></div>
      
      <div class="relative z-10 max-w-xl">
        <h1 class="text-3xl font-extrabold tracking-tight md:text-4xl">Hello, {{ authStore.user?.name }}!</h1>
        <p class="mt-2 text-emerald-100 text-sm md:text-base leading-relaxed">
          Welcome to the StoreForge dashboard. You are currently logged in as a 
          <span class="font-bold underline capitalize">{{ authStore.user?.role }}</span>. 
          Use the quick links below to view catalogs or perform administrative tasks.
        </p>
      </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="border border-slate-200/80 rounded-2xl p-6 bg-slate-50 flex items-center gap-5 hover-card">
        <div class="bg-emerald-150 p-4 rounded-xl text-emerald-600">
          <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
          </svg>
        </div>
        <div>
          <p class="text-sm font-semibold text-slate-400">Total Products Catalogs</p>
          <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ totalProducts }}</h3>
        </div>
      </div>

      <div class="border border-slate-200/80 rounded-2xl p-6 bg-slate-50 flex items-center gap-5 hover-card">
        <div class="bg-sky-150 p-4 rounded-xl text-sky-600">
          <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
        </div>
        <div>
          <p class="text-sm font-semibold text-slate-400">Supported Categories</p>
          <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ totalCategories }}</h3>
        </div>
      </div>
    </div>

    <!-- Quick action layout -->
    <div class="border border-slate-150 rounded-2xl p-6 space-y-4">
      <h2 class="text-lg font-bold text-slate-800">Quick Operations</h2>
      <div class="flex flex-wrap gap-4">
        <router-link
          :to="{ name: 'ProductList' }"
          class="px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm transition-colors flex items-center gap-2"
        >
          Browse Products
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
          </svg>
        </router-link>

        <router-link
          v-if="authStore.isAdmin"
          :to="{ name: 'ProductCreate' }"
          class="px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm transition-colors flex items-center gap-2 shadow-lg shadow-emerald-600/10"
        >
          Add New Product
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useAuthStore } from '../../stores/auth';
import api from '../../services/api';

const authStore = useAuthStore();

const totalProducts = ref(0);
const totalCategories = ref(0);

onMounted(async () => {
  try {
    const productsRes = await api.get('/products');
    totalProducts.value = productsRes.data.meta?.total || productsRes.data.data?.length || 0;

    const categoriesRes = await api.get('/categories');
    totalCategories.value = categoriesRes.data.data?.length || 0;
  } catch (error) {
    console.error('Error fetching statistics:', error);
  }
});
</script>

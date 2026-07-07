<template>
  <div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center pb-4 border-b border-slate-100 flex-wrap gap-4">
      <div class="flex items-center gap-3">
        <router-link
          :to="{ name: 'ProductList' }"
          class="p-2 rounded-lg hover:bg-slate-100 text-slate-500 hover:text-slate-700 transition-colors"
        >
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
        </router-link>
        <div>
          <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Product Details</h1>
          <p class="text-xs text-slate-400">View detailed properties of the catalog item</p>
        </div>
      </div>

      <!-- Admin Actions -->
      <div v-if="authStore.isAdmin && product" class="flex gap-2">
        <router-link
          :to="{ name: 'ProductEdit', params: { id: product.id } }"
          class="px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold text-sm transition-colors flex items-center gap-1.5"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
          </svg>
          Edit Item
        </router-link>
        <button
          @click="showDeleteConfirm = true"
          class="px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-semibold text-sm transition-colors flex items-center gap-1.5"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
          </svg>
          Delete
        </button>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="flex flex-col items-center justify-center py-20 space-y-4">
      <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-emerald-600"></div>
      <p class="text-sm font-medium text-slate-400">Loading item information...</p>
    </div>

    <!-- Details Content -->
    <div v-else-if="product" class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <!-- Left: Image -->
      <div class="bg-slate-50 rounded-2xl overflow-hidden border border-slate-200/60 p-4 flex items-center justify-center min-h-[300px]">
        <img
          v-if="product.image"
          :src="product.image"
          :alt="product.name"
          class="max-h-80 w-full object-contain rounded-xl shadow-sm"
        />
        <div v-else class="text-slate-400 text-center space-y-2">
          <svg class="mx-auto w-16 h-16 opacity-40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
          <p class="text-xs font-semibold">No Image Available</p>
        </div>
      </div>

      <!-- Right: Meta -->
      <div class="space-y-6 flex flex-col justify-between">
        <div class="space-y-4">
          <span class="inline-block text-[10px] uppercase font-bold tracking-wider px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-500/10 rounded-full">
            {{ product.category?.name || 'Uncategorized' }}
          </span>

          <h2 class="text-3xl font-extrabold text-slate-900 leading-tight">
            {{ product.name }}
          </h2>

          <div class="text-3xl font-black text-slate-900">
            ${{ parseFloat(product.price).toFixed(2) }}
          </div>

          <div class="h-px bg-slate-100 my-4"></div>

          <div>
            <h4 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-2">Description</h4>
            <p class="text-slate-650 text-sm leading-relaxed whitespace-pre-line">
              {{ product.description }}
            </p>
          </div>
        </div>

        <div class="space-y-2 pt-6 border-t border-slate-100 text-xs text-slate-400">
          <div>Listed on: {{ formatDate(product.created_at) }}</div>
          <div>Last updated: {{ formatDate(product.updated_at) }}</div>
        </div>
      </div>
    </div>

    <!-- Deletion Confirmation Dialog -->
    <div v-if="showDeleteConfirm" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
      <div class="max-w-sm w-full bg-white rounded-2xl shadow-xl border border-slate-100 p-6 space-y-4 text-center">
        <div class="mx-auto w-12 h-12 bg-rose-50 text-rose-600 rounded-full flex items-center justify-center">
          <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
        </div>
        <div>
          <h3 class="text-lg font-bold text-slate-800">Delete Product?</h3>
          <p class="text-sm text-slate-400 mt-1">
            Are you sure you want to delete <span class="font-semibold text-slate-700">"{{ product.name }}"</span>? This action cannot be undone.
          </p>
        </div>
        <div class="grid grid-cols-2 gap-3 pt-2">
          <button
            @click="showDeleteConfirm = false"
            class="py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold text-sm rounded-xl transition-colors"
          >
            Cancel
          </button>
          <button
            @click="handleDelete"
            class="py-2.5 bg-rose-600 hover:bg-rose-500 text-white font-semibold text-sm rounded-xl transition-colors shadow-lg shadow-rose-600/10"
          >
            Delete
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuthStore } from '../../stores/auth';
import { useToastStore } from '../../stores/toast';
import api from '../../services/api';

const route = useRoute();
const router = useRouter();
const authStore = useAuthStore();
const toastStore = useToastStore();

const product = ref(null);
const loading = ref(false);
const showDeleteConfirm = ref(false);

const fetchProduct = async () => {
  loading.value = true;
  try {
    const response = await api.get(`/products/${route.params.id}`);
    product.value = response.data.data;
  } catch (error) {
    console.error(error);
    toastStore.error('Failed to load product details');
    router.push({ name: 'ProductList' });
  } finally {
    loading.value = false;
  }
};

const handleDelete = async () => {
  try {
    await api.delete(`/products/${product.value.id}`);
    toastStore.success('Product deleted successfully');
    router.push({ name: 'ProductList' });
  } catch (error) {
    toastStore.error(error.response?.data?.message || 'Failed to delete product');
  } finally {
    showDeleteConfirm.value = false;
  }
};

const formatDate = (dateString) => {
  if (!dateString) return '-';
  const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
  return new Date(dateString).toLocaleDateString(undefined, options);
};

onMounted(() => {
  fetchProduct();
});
</script>

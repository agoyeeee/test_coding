<template>
  <div class="space-y-6">
    <!-- Page Title Header -->
    <div class="flex justify-between items-center flex-wrap gap-4 pb-4 border-b border-slate-100">
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Product Catalog</h1>
        <p class="text-sm text-slate-400">Search, filter, and manage inventory items</p>
      </div>
      <router-link
        v-if="authStore.isAdmin"
        :to="{ name: 'ProductCreate' }"
        class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm transition-all shadow-md hover:shadow-lg shadow-emerald-600/10 flex items-center gap-2"
      >
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Add Product
      </router-link>
    </div>

    <!-- Filters Section -->
    <div class="bg-slate-50 border border-slate-200/60 rounded-2xl p-5 space-y-4">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Search bar -->
        <div>
          <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Search Name</label>
          <div class="relative">
            <input
              type="text"
              v-model="filters.search"
              @input="debounceFetch"
              placeholder="iPhone, Laptop..."
              class="w-full pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all text-slate-700"
            />
            <span class="absolute left-3 top-2.5 text-slate-400">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </span>
          </div>
        </div>

        <!-- Category Filter -->
        <div>
          <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Category</label>
          <select
            v-model="filters.category"
            @change="triggerFetch"
            class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all text-slate-700"
          >
            <option value="">All Categories</option>
            <option v-for="cat in categories" :key="cat.id" :value="cat.id">
              {{ cat.name }}
            </option>
          </select>
        </div>

        <!-- Price Range -->
        <div class="grid grid-cols-2 gap-2">
          <div>
            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Min Price</label>
            <input
              type="number"
              v-model="filters.min_price"
              @input="debounceFetch"
              placeholder="Min"
              class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all text-slate-700"
            />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Max Price</label>
            <input
              type="number"
              v-model="filters.max_price"
              @input="debounceFetch"
              placeholder="Max"
              class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all text-slate-700"
            />
          </div>
        </div>

        <!-- Sorting -->
        <div>
          <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Sort By</label>
          <select
            v-model="filters.sort"
            @change="triggerFetch"
            class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all text-slate-700"
          >
            <option value="newest">Newest</option>
            <option value="oldest">Oldest</option>
            <option value="lowest_price">Lowest Price</option>
            <option value="highest_price">Highest Price</option>
          </select>
        </div>
      </div>

      <!-- Reset button -->
      <div class="flex justify-end">
        <button
          @click="resetFilters"
          class="text-xs font-semibold text-slate-500 hover:text-slate-700 hover:underline transition-colors flex items-center gap-1.5"
        >
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
          </svg>
          Reset Filters
        </button>
      </div>
    </div>

    <!-- Loading Indicator -->
    <div v-if="loading" class="flex flex-col items-center justify-center py-20 space-y-4">
      <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-emerald-600"></div>
      <p class="text-sm font-medium text-slate-400 animate-pulse">Loading products...</p>
    </div>

    <!-- Empty State -->
    <div v-else-if="products.length === 0" class="flex flex-col items-center justify-center py-20 text-center space-y-4">
      <div class="text-slate-300">
        <svg class="mx-auto h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
        </svg>
      </div>
      <div>
        <h3 class="text-lg font-bold text-slate-800">No products found</h3>
        <p class="text-sm text-slate-400 mt-1">Try expanding your search query or adjusting your filters</p>
      </div>
    </div>

    <!-- Product Grid -->
    <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <div
        v-for="product in products"
        :key="product.id"
        class="border border-slate-200/80 rounded-2xl overflow-hidden hover-card flex flex-col h-full bg-white relative group"
      >
        <!-- Category Badge overlay -->
        <span class="absolute top-3 left-3 z-10 text-[10px] uppercase font-bold tracking-wider px-2.5 py-1 bg-white/90 backdrop-blur border border-slate-200 rounded-full shadow-sm text-slate-600">
          {{ product.category?.name || 'Uncategorized' }}
        </span>

        <!-- Product Image -->
        <div class="h-48 bg-slate-100 overflow-hidden relative flex-shrink-0">
          <img
            v-if="product.image"
            :src="product.image"
            :alt="product.name"
            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
          />
          <div v-else class="w-full h-full flex items-center justify-center text-slate-350 bg-slate-50 border-b border-slate-150">
            <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
          </div>
        </div>

        <!-- Description Box -->
        <div class="p-5 flex-grow flex flex-col">
          <div class="flex-grow">
            <h3 class="font-bold text-slate-800 text-lg line-clamp-1 group-hover:text-emerald-600 transition-colors">
              {{ product.name }}
            </h3>
            <p class="text-sm text-slate-400 mt-1.5 line-clamp-2 leading-relaxed">
              {{ product.description }}
            </p>
          </div>

          <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
            <span class="text-lg font-black text-slate-900">${{ parseFloat(product.price).toFixed(2) }}</span>
            
            <div class="flex items-center gap-2">
              <router-link
                :to="{ name: 'ProductDetail', params: { id: product.id } }"
                class="p-2 rounded-lg bg-slate-50 hover:bg-slate-100 text-slate-500 hover:text-slate-800 transition-colors"
                title="View details"
              >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
              </router-link>

              <template v-if="authStore.isAdmin">
                <router-link
                  :to="{ name: 'ProductEdit', params: { id: product.id } }"
                  class="p-2 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-600 hover:text-emerald-700 transition-colors"
                  title="Edit product"
                >
                  <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </router-link>
                
                <button
                  @click="confirmDelete(product)"
                  class="p-2 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 hover:text-rose-700 transition-colors"
                  title="Delete product"
                >
                  <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
              </template>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Pagination Footer -->
    <div v-if="products.length > 0 && meta" class="flex justify-between items-center pt-6 border-t border-slate-100 flex-wrap gap-4">
      <span class="text-sm text-slate-400">
        Showing {{ meta.from }} to {{ meta.to }} of {{ meta.total }} products
      </span>

      <div class="flex gap-2">
        <button
          @click="changePage(meta.current_page - 1)"
          :disabled="meta.current_page === 1"
          class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition-all disabled:opacity-40 disabled:cursor-not-allowed"
        >
          Previous
        </button>
        <button
          @click="changePage(meta.current_page + 1)"
          :disabled="meta.current_page === meta.last_page"
          class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition-all disabled:opacity-40 disabled:cursor-not-allowed"
        >
          Next
        </button>
      </div>
    </div>

    <!-- Reusable Deletion Modal Confirmation -->
    <div v-if="deletingProduct" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
      <div class="max-w-sm w-full bg-white rounded-2xl shadow-xl border border-slate-100 p-6 space-y-4 text-center transform scale-100 transition-all duration-300">
        <div class="mx-auto w-12 h-12 bg-rose-50 text-rose-600 rounded-full flex items-center justify-center">
          <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
          </svg>
        </div>
        <div>
          <h3 class="text-lg font-bold text-slate-800">Delete Product?</h3>
          <p class="text-sm text-slate-400 mt-1">
            Are you sure you want to delete <span class="font-semibold text-slate-700">"{{ deletingProduct.name }}"</span>? This action is permanent.
          </p>
        </div>
        <div class="grid grid-cols-2 gap-3 pt-2">
          <button
            @click="deletingProduct = null"
            class="py-2.5 bg-slate-100 hover:bg-slate-250 text-slate-600 font-semibold text-sm rounded-xl transition-colors"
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
import { ref, reactive, onMounted } from 'vue';
import { useAuthStore } from '../../stores/auth';
import { useToastStore } from '../../stores/toast';
import api from '../../services/api';

const authStore = useAuthStore();
const toastStore = useToastStore();

const products = ref([]);
const categories = ref([]);
const loading = ref(false);
const meta = ref(null);
const deletingProduct = ref(null);

const filters = reactive({
  search: '',
  category: '',
  min_price: '',
  max_price: '',
  sort: 'newest',
  page: 1,
});

let debounceTimeout = null;

const fetchProducts = async () => {
  loading.value = true;
  try {
    const params = {};
    if (filters.search) params.search = filters.search;
    if (filters.category) params.category = filters.category;
    if (filters.min_price) params.min_price = filters.min_price;
    if (filters.max_price) params.max_price = filters.max_price;
    if (filters.sort) params.sort = filters.sort;
    if (filters.page) params.page = filters.page;

    const response = await api.get('/products', { params });
    products.value = response.data.data;
    meta.value = response.data.meta;
  } catch (error) {
    console.error(error);
    toastStore.error('Failed to load products');
  } finally {
    loading.value = false;
  }
};

const fetchCategories = async () => {
  try {
    const response = await api.get('/categories');
    categories.value = response.data.data;
  } catch (error) {
    console.error(error);
  }
};

const triggerFetch = () => {
  filters.page = 1;
  fetchProducts();
};

const debounceFetch = () => {
  if (debounceTimeout) clearTimeout(debounceTimeout);
  debounceTimeout = setTimeout(() => {
    triggerFetch();
  }, 500);
};

const resetFilters = () => {
  filters.search = '';
  filters.category = '';
  filters.min_price = '';
  filters.max_price = '';
  filters.sort = 'newest';
  triggerFetch();
};

const changePage = (page) => {
  filters.page = page;
  fetchProducts();
};

const confirmDelete = (product) => {
  deletingProduct.value = product;
};

const handleDelete = async () => {
  if (!deletingProduct.value) return;
  try {
    await api.delete(`/products/${deletingProduct.value.id}`);
    toastStore.success('Product deleted successfully');
    fetchProducts();
  } catch (error) {
    toastStore.error(error.response?.data?.message || 'Failed to delete product');
  } finally {
    deletingProduct.value = null;
  }
};

onMounted(() => {
  fetchProducts();
  fetchCategories();
});
</script>

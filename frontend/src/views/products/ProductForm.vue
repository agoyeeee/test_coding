<template>
  <div class="max-w-2xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
      <router-link
        :to="{ name: 'ProductList' }"
        class="p-2 rounded-lg hover:bg-slate-100 text-slate-500 hover:text-slate-700 transition-colors"
      >
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
      </router-link>
      <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
          {{ isEdit ? 'Edit Product' : 'Add New Product' }}
        </h1>
        <p class="text-sm text-slate-400">
          {{ isEdit ? 'Modify existing catalog details' : 'List a new item in the database' }}
        </p>
      </div>
    </div>

    <!-- Loading state -->
    <div v-if="fetching" class="flex flex-col items-center justify-center py-20 space-y-4">
      <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-emerald-600"></div>
      <p class="text-sm font-medium text-slate-400">Fetching product details...</p>
    </div>

    <!-- Form -->
    <form v-else @submit.prevent="handleSubmit" class="space-y-6">
      <div v-if="error" class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-600 text-sm">
        {{ error }}
      </div>

      <div class="space-y-5">
        <!-- Name -->
        <div>
          <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Product Name</label>
          <input
            id="name"
            type="text"
            required
            v-model="form.name"
            class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all text-slate-700"
            placeholder="e.g. Mechanical Keyboard"
          />
          <span v-if="validationErrors.name" class="text-xs text-rose-500 mt-1 block">
            {{ validationErrors.name[0] }}
          </span>
        </div>

        <!-- Category -->
        <div>
          <label for="category" class="block text-sm font-semibold text-slate-700 mb-1.5">Category</label>
          <select
            id="category"
            required
            v-model="form.category_id"
            class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all text-slate-700"
          >
            <option value="">Select a Category</option>
            <option v-for="cat in categories" :key="cat.id" :value="cat.id">
              {{ cat.name }}
            </option>
          </select>
          <span v-if="validationErrors.category_id" class="text-xs text-rose-500 mt-1 block">
            {{ validationErrors.category_id[0] }}
          </span>
        </div>

        <!-- Price -->
        <div>
          <label for="price" class="block text-sm font-semibold text-slate-700 mb-1.5">Price ($)</label>
          <input
            id="price"
            type="number"
            step="0.01"
            required
            v-model="form.price"
            class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all text-slate-700"
            placeholder="0.00"
          />
          <span v-if="validationErrors.price" class="text-xs text-rose-500 mt-1 block">
            {{ validationErrors.price[0] }}
          </span>
        </div>

        <!-- Description -->
        <div>
          <label for="description" class="block text-sm font-semibold text-slate-700 mb-1.5">Description</label>
          <textarea
            id="description"
            rows="4"
            required
            v-model="form.description"
            class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all text-slate-700"
            placeholder="Write detailed features and product descriptions..."
          ></textarea>
          <span v-if="validationErrors.description" class="text-xs text-rose-500 mt-1 block">
            {{ validationErrors.description[0] }}
          </span>
        </div>

        <!-- Image Upload -->
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Product Image</label>
          
          <div class="flex flex-col sm:flex-row items-center gap-4">
            <!-- Current Image preview or placeholder -->
            <div class="w-32 h-32 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center flex-shrink-0">
              <img
                v-if="imagePreview"
                :src="imagePreview"
                class="w-full h-full object-cover"
              />
              <span v-else class="text-slate-400">
                <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
              </span>
            </div>

            <!-- Upload controls -->
            <div class="flex-grow w-full">
              <input
                type="file"
                id="image"
                @change="handleImageChange"
                accept="image/*"
                class="hidden"
              />
              <label
                for="image"
                class="inline-block px-4 py-2.5 rounded-xl border border-slate-300 hover:border-slate-400 text-sm font-semibold text-slate-700 bg-white hover:bg-slate-50 transition-colors cursor-pointer"
              >
                Choose Image File
              </label>
              <p class="text-xs text-slate-450 mt-1.5">
                PNG, JPG, JPEG, or WEBP. Max size 2MB.
              </p>
              <span v-if="validationErrors.image" class="text-xs text-rose-500 mt-1 block">
                {{ validationErrors.image[0] }}
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Actions -->
      <div class="flex justify-end gap-3 pt-6 border-t border-slate-100">
        <router-link
          :to="{ name: 'ProductList' }"
          class="px-5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-600 font-semibold text-sm transition-colors"
        >
          Cancel
        </router-link>
        <button
          type="submit"
          :disabled="submitting"
          class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm transition-colors flex items-center gap-2 shadow-lg shadow-emerald-600/15 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <svg v-if="submitting" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          {{ submitting ? 'Saving...' : 'Save Product' }}
        </button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useToastStore } from '../../stores/toast';
import api from '../../services/api';

const route = useRoute();
const router = useRouter();
const toastStore = useToastStore();

const isEdit = ref(false);
const fetching = ref(false);
const submitting = ref(false);
const categories = ref([]);
const error = ref('');
const validationErrors = ref({});

const form = reactive({
  name: '',
  description: '',
  price: '',
  category_id: '',
});

const imageFile = ref(null);
const imagePreview = ref('');

const fetchCategories = async () => {
  try {
    const response = await api.get('/categories');
    categories.value = response.data.data;
  } catch (err) {
    console.error(err);
  }
};

const fetchProduct = async () => {
  fetching.value = true;
  try {
    const response = await api.get(`/products/${route.params.id}`);
    const product = response.data.data;
    
    form.name = product.name;
    form.description = product.description;
    form.price = product.price;
    form.category_id = product.category_id;
    imagePreview.value = product.image;
  } catch (err) {
    console.error(err);
    toastStore.error('Failed to load product information');
    router.push({ name: 'ProductList' });
  } finally {
    fetching.value = false;
  }
};

const handleImageChange = (e) => {
  const file = e.target.files[0];
  if (!file) return;

  imageFile.value = file;
  
  // Set up preview
  const reader = new FileReader();
  reader.onload = (event) => {
    imagePreview.value = event.target.result;
  };
  reader.readAsDataURL(file);
};

const handleSubmit = async () => {
  submitting.value = true;
  error.value = '';
  validationErrors.value = {};

  const formData = new FormData();
  formData.append('name', form.name);
  formData.append('description', form.description);
  formData.append('price', form.price);
  formData.append('category_id', form.category_id);
  
  if (imageFile.value) {
    formData.append('image', imageFile.value);
  }

  try {
    if (isEdit.value) {
      // Use standard Laravel technique for PUT multipart uploads
      formData.append('_method', 'PUT');
      await api.post(`/products/${route.params.id}`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      });
      toastStore.success('Product updated successfully!');
    } else {
      await api.post('/products', formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      });
      toastStore.success('Product created successfully!');
    }
    router.push({ name: 'ProductList' });
  } catch (err) {
    if (err.response?.status === 422) {
      validationErrors.value = err.response.data.errors || {};
      error.value = 'Validation failed. Please check the fields below.';
    } else {
      error.value = err.response?.data?.message || 'Failed to save product details.';
    }
    toastStore.error(error.value);
  } finally {
    submitting.value = false;
  }
};

onMounted(() => {
  fetchCategories();
  if (route.name === 'ProductEdit') {
    isEdit.value = true;
    fetchProduct();
  }
});
</script>

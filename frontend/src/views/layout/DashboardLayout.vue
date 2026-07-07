<template>
  <div class="min-h-screen bg-slate-50 flex flex-col">
    <!-- Navbar Header -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
          <!-- Logo & brand -->
          <div class="flex items-center gap-3">
            <div class="bg-emerald-600 text-white p-2 rounded-xl">
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
              </svg>
            </div>
            <span class="text-xl font-bold tracking-tight text-slate-900">
              Store<span class="text-emerald-600">Forge</span>
            </span>
          </div>

          <!-- Desktop user profile and logout -->
          <div class="hidden sm:flex items-center gap-4">
            <div class="text-right">
              <p class="text-sm font-semibold text-slate-800">{{ authStore.user?.name }}</p>
              <p class="text-xs text-slate-400 capitalize">{{ authStore.user?.role }}</p>
            </div>
            <div class="h-8 w-px bg-slate-200"></div>
            <button
              @click="handleLogout"
              class="flex items-center gap-2 text-sm text-slate-500 hover:text-rose-600 transition-colors font-medium py-2 px-3 rounded-lg hover:bg-rose-50"
            >
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
              </svg>
              Sign Out
            </button>
          </div>

          <!-- Mobile menu button -->
          <div class="sm:hidden flex items-center">
            <button
              @click="mobileMenuOpen = !mobileMenuOpen"
              class="text-slate-500 hover:text-slate-800 p-2 rounded-lg hover:bg-slate-100 transition-colors"
            >
              <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path v-if="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Mobile navigation drawer -->
      <div v-show="mobileMenuOpen" class="sm:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-3">
        <div class="pb-3 border-b border-slate-150">
          <p class="text-sm font-semibold text-slate-800">{{ authStore.user?.name }}</p>
          <p class="text-xs text-slate-400 capitalize">{{ authStore.user?.role }}</p>
        </div>
        <router-link
          :to="{ name: 'Dashboard' }"
          @click="mobileMenuOpen = false"
          class="block py-2 px-3 rounded-lg text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900"
          active-class="bg-emerald-50 text-emerald-700 font-semibold"
        >
          Dashboard Overview
        </router-link>
        <router-link
          :to="{ name: 'ProductList' }"
          @click="mobileMenuOpen = false"
          class="block py-2 px-3 rounded-lg text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900"
          active-class="bg-emerald-50 text-emerald-700 font-semibold"
        >
          Product Catalog
        </router-link>
        <button
          @click="handleLogout"
          class="w-full text-left py-2 px-3 rounded-lg text-sm text-rose-600 hover:bg-rose-50 flex items-center gap-2"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
          </svg>
          Sign Out
        </button>
      </div>
    </header>

    <!-- Content Body Grid -->
    <div class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col md:flex-row gap-8">
      <!-- Sidebar navigation (desktop) -->
      <aside class="hidden md:block w-64 flex-shrink-0">
        <nav class="space-y-1">
          <router-link
            :to="{ name: 'Dashboard' }"
            class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors"
            active-class="bg-emerald-600 text-white hover:bg-emerald-600 hover:text-white"
          >
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z" />
            </svg>
            Overview
          </router-link>
          <router-link
            :to="{ name: 'ProductList' }"
            class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors"
            active-class="bg-emerald-600 text-white hover:bg-emerald-600 hover:text-white"
          >
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            Product Catalog
          </router-link>
        </nav>
      </aside>

      <!-- Main route output -->
      <main class="flex-grow bg-white border border-slate-200/60 rounded-2xl shadow-sm p-6 relative overflow-hidden">
        <router-view />
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../../stores/auth';
import { useToastStore } from '../../stores/toast';

const mobileMenuOpen = ref(false);
const authStore = useAuthStore();
const toastStore = useToastStore();
const router = useRouter();

const handleLogout = async () => {
  try {
    await authStore.logout();
    toastStore.success('Logged out successfully');
    router.push({ name: 'Login' });
  } catch (error) {
    toastStore.error('Logout failed');
  }
};
</script>

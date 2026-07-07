<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-emerald-950 px-4 py-12 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 glass rounded-2xl p-8 shadow-2xl relative overflow-hidden">
      <!-- Background highlights -->
      <div class="absolute -top-10 -right-10 w-40 h-40 bg-emerald-500/20 rounded-full blur-3xl"></div>
      <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-sky-500/20 rounded-full blur-3xl"></div>

      <div class="relative z-10">
        <div class="flex flex-col items-center justify-center">
          <div class="bg-emerald-500 text-white p-3 rounded-2xl shadow-lg shadow-emerald-500/30">
            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
          </div>
          <h2 class="mt-6 text-center text-3xl font-extrabold text-white">Create Account</h2>
          <p class="mt-2 text-center text-sm text-slate-300">
            Register to start browsing or managing products
          </p>
        </div>

        <form class="mt-8 space-y-4" @submit.prevent="handleRegister">
          <div v-if="error" class="p-4 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-300 text-sm">
            {{ error }}
          </div>

          <div class="space-y-4">
            <div>
              <label for="name" class="block text-sm font-medium text-slate-300 mb-1">Full Name</label>
              <input
                id="name"
                name="name"
                type="text"
                required
                v-model="name"
                class="block w-full px-4 py-3 rounded-xl bg-slate-900/50 border border-slate-700/50 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all text-sm"
                placeholder="John Doe"
              />
              <span v-if="validationErrors.name" class="text-xs text-rose-400 mt-1 block">
                {{ validationErrors.name[0] }}
              </span>
            </div>

            <div>
              <label for="email" class="block text-sm font-medium text-slate-300 mb-1">Email Address</label>
              <input
                id="email"
                name="email"
                type="email"
                required
                v-model="email"
                class="block w-full px-4 py-3 rounded-xl bg-slate-900/50 border border-slate-700/50 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all text-sm"
                placeholder="you@example.com"
              />
              <span v-if="validationErrors.email" class="text-xs text-rose-400 mt-1 block">
                {{ validationErrors.email[0] }}
              </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="password" class="block text-sm font-medium text-slate-300 mb-1">Password</label>
                <input
                  id="password"
                  name="password"
                  type="password"
                  required
                  v-model="password"
                  class="block w-full px-4 py-3 rounded-xl bg-slate-900/50 border border-slate-700/50 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all text-sm"
                  placeholder="••••••••"
                />
              </div>

              <div>
                <label for="password-confirm" class="block text-sm font-medium text-slate-300 mb-1">Confirm Password</label>
                <input
                  id="password-confirm"
                  name="password_confirmation"
                  type="password"
                  required
                  v-model="passwordConfirmation"
                  class="block w-full px-4 py-3 rounded-xl bg-slate-900/50 border border-slate-700/50 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all text-sm"
                  placeholder="••••••••"
                />
              </div>
            </div>
            <span v-if="validationErrors.password" class="text-xs text-rose-400 block">
              {{ validationErrors.password[0] }}
            </span>

            <div>
              <label for="role" class="block text-sm font-medium text-slate-300 mb-1">Register As</label>
              <select
                id="role"
                v-model="role"
                class="block w-full px-4 py-3 rounded-xl bg-slate-900/50 border border-slate-700/50 text-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all text-sm"
              >
                <option value="user">Normal User (View Products Only)</option>
                <option value="admin">Administrator (Full CRUD Privileges)</option>
              </select>
            </div>
          </div>

          <div class="pt-2">
            <button
              type="submit"
              :disabled="loading"
              class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-semibold rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-all shadow-lg shadow-emerald-600/30 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <span v-if="loading" class="absolute left-0 edit-0 flex items-center pl-3">
                <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
              </span>
              {{ loading ? 'Creating account...' : 'Create Account' }}
            </button>
          </div>
        </form>

        <div class="mt-6 text-center">
          <p class="text-sm text-slate-400">
            Already have an account?
            <router-link :to="{ name: 'Login' }" class="font-medium text-emerald-400 hover:text-emerald-300 transition-colors">
              Sign in instead
            </router-link>
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../../stores/auth';
import { useToastStore } from '../../stores/toast';
import api from '../../services/api';

const name = ref('');
const email = ref('');
const password = ref('');
const passwordConfirmation = ref('');
const role = ref('user');
const loading = ref(false);
const error = ref('');
const validationErrors = ref({});

const authStore = useAuthStore();
const toastStore = useToastStore();
const router = useRouter();

const handleRegister = async () => {
  loading.value = true;
  error.value = '';
  validationErrors.value = {};
  
  try {
    // Post to register endpoint with explicit fields including role
    const response = await api.post('/register', {
      name: name.value,
      email: email.value,
      password: password.value,
      password_confirmation: passwordConfirmation.value,
      role: role.value
    });

    const { user, token } = response.data.data;
    authStore.user = user;
    authStore.token = token;
    localStorage.setItem('user', JSON.stringify(user));
    localStorage.setItem('token', token);

    toastStore.success('Account created successfully!');
    router.push({ name: 'Dashboard' });
  } catch (err) {
    if (err.response?.status === 422) {
      validationErrors.value = err.response.data.errors || {};
      error.value = 'Validation failed. Please correct the fields below.';
    } else {
      error.value = err.response?.data?.message || 'Registration failed.';
    }
    toastStore.error(error.value);
  } finally {
    loading.value = false;
  }
};
</script>

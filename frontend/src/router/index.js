import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '../stores/auth';

import Login from '../views/auth/Login.vue';
import Register from '../views/auth/Register.vue';
import DashboardLayout from '../views/layout/DashboardLayout.vue';
import DashboardOverview from '../views/dashboard/DashboardOverview.vue';
import ProductList from '../views/products/ProductList.vue';
import ProductForm from '../views/products/ProductForm.vue';
import ProductDetail from '../views/products/ProductDetail.vue';

const routes = [
  {
    path: '/login',
    name: 'Login',
    component: Login,
    meta: { requiresGuest: true },
  },
  {
    path: '/register',
    name: 'Register',
    component: Register,
    meta: { requiresGuest: true },
  },
  {
    path: '/',
    component: DashboardLayout,
    meta: { requiresAuth: true },
    children: [
      {
        path: '',
        redirect: { name: 'Dashboard' }
      },
      {
        path: 'dashboard',
        name: 'Dashboard',
        component: DashboardOverview,
      },
      {
        path: 'products',
        name: 'ProductList',
        component: ProductList,
      },
      {
        path: 'products/create',
        name: 'ProductCreate',
        component: ProductForm,
        meta: { requiresAdmin: true },
      },
      {
        path: 'products/:id/edit',
        name: 'ProductEdit',
        component: ProductForm,
        meta: { requiresAdmin: true },
      },
      {
        path: 'products/:id',
        name: 'ProductDetail',
        component: ProductDetail,
      }
    ]
  },
  {
    path: '/:pathMatch(.*)*',
    redirect: '/'
  }
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach(async (to, from, next) => {
  const authStore = useAuthStore();

  // Route requires authentication
  if (to.matched.some(record => record.meta.requiresAuth)) {
    if (!authStore.isAuthenticated) {
      return next({ name: 'Login' });
    }
    
    // Route requires admin role
    if (to.matched.some(record => record.meta.requiresAdmin)) {
      if (!authStore.isAdmin) {
        // Not admin, redirect to general dashboard
        return next({ name: 'Dashboard' });
      }
    }
  }

  // Route requires guest (unauthenticated)
  if (to.matched.some(record => record.meta.requiresGuest)) {
    if (authStore.isAuthenticated) {
      return next({ name: 'Dashboard' });
    }
  }

  next();
});

export default router;

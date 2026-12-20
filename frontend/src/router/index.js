import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/login',
      name: 'login',
      component: () => import('../views/LoginView.vue')
    },
    {
      path: '/',
      name: 'dashboard',
      component: () => import('../views/DashboardView.vue'),
      meta: { requiresAuth: true, role: 'admin' }
    },
    {
      path: '/pos',
      name: 'pos',
      component: () => import('../views/PosView.vue'),
      meta: { requiresAuth: true }
    },
    {
      path: '/products',
      name: 'products',
      component: () => import('../views/ProductsView.vue'),
      meta: { requiresAuth: true, role: 'admin' }
    },
    {
      path: '/categories',
      name: 'categories',
      component: () => import('../views/CategoriesView.vue'),
      meta: { requiresAuth: true, role: 'admin' }
    },
    {
      path: '/inventory',
      name: 'inventory',
      component: () => import('../views/InventoryView.vue'),
      meta: { requiresAuth: true, role: 'admin' }
    },
    {
      path: '/transactions',
      name: 'transactions',
      component: () => import('../views/TransactionHistoryView.vue'),
      meta: { requiresAuth: true, role: 'admin' }
    },
    {
      path: '/deliveries',
      name: 'deliveries',
      component: () => import('../views/DeliveriesView.vue'),
      meta: { requiresAuth: true, title: 'Tracking Delivery' }
    },
    {
      path: '/reports/daily',
      name: 'daily-report',
      component: () => import('@/views/reports/DailyReportView.vue'),
      meta: { requiresAuth: true, title: 'Laporan Harian' }
    },
    {
      path: '/reports/financial',
      name: 'financial-report',
      component: () => import('@/views/reports/FinancialReportView.vue'),
      meta: { requiresAuth: true, role: 'admin', title: 'Laporan Keuangan' }
    },
    {
      path: '/users',
      name: 'users',
      component: () => import('../views/UsersView.vue'),
      meta: { requiresAuth: true, role: 'admin' }
    }
  ]
})

router.beforeEach((to, from, next) => {
  const authStore = useAuthStore()
  
  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next({ name: 'login' })
  } else if (to.meta.role && authStore.user?.role !== to.meta.role) {
    next({ name: 'pos' }) // Fallback for cashiers
  } else {
    next()
  }
})

export default router

import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import LoginView from '@/views/LoginView.vue'
import DashboardView from '@/views/DashboardView.vue'
import CustomersView from '@/views/CustomersView.vue'
import ShipmentsView from '@/views/ShipmentsView.vue'
import InvoicesView from '@/views/InvoicesView.vue'
import AnalyticsView from '@/views/AnalyticsView.vue'

export const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/login', name: 'login', component: LoginView, meta: { public: true } },
    { path: '/', name: 'dashboard', component: DashboardView },
    { path: '/customers', name: 'customers', component: CustomersView },
    { path: '/shipments', name: 'shipments', component: ShipmentsView },
    { path: '/invoices', name: 'invoices', component: InvoicesView },
    { path: '/analytics', name: 'analytics', component: AnalyticsView }
  ],
})

router.beforeEach(async (to) => {
  const auth = useAuthStore()

  if (to.meta.public) return true
  if (auth.isAuthed) return true

  // try restoring from localStorage before redirecting
  auth.restore()
  if (auth.isAuthed) return true

  return { name: 'login' }
})


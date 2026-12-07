import { createRouter, createWebHistory } from 'vue-router'
import { useSgtcStore } from '../stores/sgtcStore'

import LoginView from '../views/LoginView.vue'
import DashboardView from '../views/DashboardView.vue'
import PosView from '../views/PosView.vue'
import ClientesView from '../views/ClientesView.vue'
import ProductosView from '../views/ProductosView.vue'
import InventarioView from '../views/InventarioView.vue'
import ComprasView from '../views/ComprasView.vue'
import ReportesView from '../views/ReportesView.vue'

const routes = [
  { path: '/login', name: 'login', component: LoginView },
  { path: '/', name: 'dashboard', component: DashboardView, meta: { requiresAuth: true } },
  { path: '/pos', name: 'pos', component: PosView, meta: { requiresAuth: true } },
  { path: '/clientes', name: 'clientes', component: ClientesView, meta: { requiresAuth: true } },
  { path: '/productos', name: 'productos', component: ProductosView, meta: { requiresAuth: true } },
  { path: '/inventario', name: 'inventario', component: InventarioView, meta: { requiresAuth: true } },
  { path: '/compras', name: 'compras', component: ComprasView, meta: { requiresAuth: true } },
  { path: '/reportes', name: 'reportes', component: ReportesView, meta: { requiresAuth: true } },
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

router.beforeEach((to) => {
  const store = useSgtcStore()
  if (to.meta.requiresAuth && !store.user) {
    return { name: 'login' }
  }
  if (to.name === 'login' && store.user) {
    return { name: 'dashboard' }
  }
})

export default router

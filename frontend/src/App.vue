<script setup>
import { useRouter, useRoute } from 'vue-router'
import { useSgtcStore } from './stores/sgtcStore'

const store = useSgtcStore()
const router = useRouter()
const route = useRoute()

const navItems = [
  { to: '/', label: 'Dashboard & KPIs', mod: 'M07' },
  { to: '/pos', label: 'Punto de Venta POS', mod: 'M05/M08' },
  { to: '/clientes', label: 'Clientes (Sprint 1)', mod: 'M02' },
  { to: '/productos', label: 'Productos & Promos', mod: 'M03/M08' },
  { to: '/inventario', label: 'Inventario, FEFO & Kardex', mod: 'M04' },
  { to: '/compras', label: 'Proveedores & Compras', mod: 'M06' },
  { to: '/reportes', label: 'Reportes & Exportar', mod: 'M07' },
]

const salir = () => {
  store.logout()
  router.push('/login')
}
</script>

<template>
  <div v-if="!store.user">
    <router-view />
  </div>
  <div v-else class="min-h-screen flex flex-col md:flex-row">
    <aside class="w-full md:w-64 bg-rose-950 text-rose-50 flex flex-col justify-between p-4 shrink-0">
      <div>
        <div class="pb-4 mb-4 border-b border-rose-800">
          <span class="text-xs uppercase tracking-widest text-rose-300 font-semibold">SYAR / SGTC</span>
          <h1 class="text-lg font-bold text-white">Tienda Catherine's</h1>
          <p class="text-xs text-rose-300 mt-0.5">CodeIgniter 4 + Vue 3 + MySQL</p>
        </div>
        <nav class="space-y-1">
          <router-link
            v-for="item in navItems"
            :key="item.to"
            :to="item.to"
            class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm transition"
            :class="route.path === item.to ? 'bg-rose-700 text-white font-semibold' : 'text-rose-200 hover:bg-rose-900'"
          >
            <span>{{ item.label }}</span>
            <span class="text-[10px] px-1.5 py-0.5 rounded bg-rose-900/80 text-rose-200">{{ item.mod }}</span>
          </router-link>
        </nav>
      </div>
      <div class="pt-4 border-t border-rose-800 text-xs">
        <p class="text-rose-200 font-medium">{{ store.user.NombreUsuario }}</p>
        <p class="text-rose-400 mb-3">{{ store.user.Correo }}</p>
        <button @click="salir" class="w-full py-2 rounded-lg bg-rose-800 hover:bg-rose-700 text-white font-medium">
          Cerrar Sesión (RF-1.3)
        </button>
      </div>
    </aside>
    <main class="flex-1 p-5 md:p-8 overflow-y-auto">
      <router-view />
    </main>
  </div>
</template>

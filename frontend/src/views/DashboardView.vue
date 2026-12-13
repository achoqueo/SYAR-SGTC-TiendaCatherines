<script setup>
import { computed } from 'vue'
import { useSgtcStore } from '../stores/sgtcStore'

const store = useSgtcStore()

const totalVentas = computed(() => store.ventas.reduce((acc, v) => acc + Number(v.Total), 0))
const valorInventario = computed(() => store.productos.filter(p => p.Activo).reduce((acc, p) => acc + (p.Stock * p.CostoUnitario), 0))
const stockCritico = computed(() => store.productos.filter(p => p.Activo && p.Stock <= p.StockMinimo))
</script>

<template>
  <div class="space-y-6">
    <div>
      <h2 class="text-2xl font-bold text-slate-900">Panel Administrativo (RF-1.33)</h2>
      <p class="text-sm text-slate-500">Resumen operativo en tiempo real — Tienda Catherine's (S/ Soles)</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-white p-5 rounded-xl border border-slate-200">
        <p class="text-xs font-semibold text-slate-500 uppercase">Ingresos por Ventas</p>
        <p class="text-2xl font-bold text-rose-700 mt-1">S/ {{ totalVentas.toFixed(2) }}</p>
        <p class="text-xs text-slate-400 mt-1">{{ store.ventas.length }} comprobantes emitidos</p>
      </div>
      <div class="bg-white p-5 rounded-xl border border-slate-200">
        <p class="text-xs font-semibold text-slate-500 uppercase">Valorización Inventario</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">S/ {{ valorInventario.toFixed(2) }}</p>
        <p class="text-xs text-slate-400 mt-1">Costo económico en almacén (RF-1.23)</p>
      </div>
      <div class="bg-white p-5 rounded-xl border border-slate-200">
        <p class="text-xs font-semibold text-slate-500 uppercase">Clientes Registrados</p>
        <p class="text-2xl font-bold text-emerald-700 mt-1">{{ store.clientes.length }}</p>
        <p class="text-xs text-slate-400 mt-1">Sprint 1 HU-005 activo</p>
      </div>
      <div class="bg-white p-5 rounded-xl border border-slate-200">
        <p class="text-xs font-semibold text-slate-500 uppercase">Alertas Stock Crítico</p>
        <p class="text-2xl font-bold text-amber-600 mt-1">{{ stockCritico.length }}</p>
        <p class="text-xs text-slate-400 mt-1">Productos bajo mínimo (RF-1.20)</p>
      </div>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200">
      <h3 class="font-bold text-slate-800 mb-3">Estado del Proyecto (README / Sprint 1 & 8 Paquetes UML)</h3>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-900">
          <strong>Sprint 1 Verificado:</strong> HU-005 (RF-05) Registrador Cliente implementado con Clean Code (`ClienteService.php`) y pruebas unitarias (`ClienteServiceTest.php`).
        </div>
        <div class="p-3 rounded-lg bg-slate-100 border border-slate-200 text-slate-800">
          <strong>Arquitectura:</strong> PHP >= 8.1 / CodeIgniter 4 + Vue.js 3 + MySQL 8.0 (16 tablas `SGT_` y 39 Requerimientos Funcionales).
        </div>
      </div>
    </div>
  </div>
</template>

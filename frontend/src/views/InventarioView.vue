<script setup>
import { ref } from 'vue'
import { useSgtcStore } from '../stores/sgtcStore'

const store = useSgtcStore()
const ajuste = ref({ IdProducto: 1, TipoMovimiento: 'ENTRADA', Cantidad: 5, Motivo: 'Reposición de anaquel' })

const registrarMovimiento = () => {
  const prod = store.productos.find(p => p.IdProducto === Number(ajuste.value.IdProducto))
  if (!prod) return
  if (ajuste.value.TipoMovimiento === 'ENTRADA') {
    prod.Stock += Number(ajuste.value.Cantidad)
  } else {
    prod.Stock = Math.max(0, prod.Stock - Number(ajuste.value.Cantidad))
  }
  store.kardex.unshift({
    IdMovimiento: Date.now(),
    IdProducto: prod.IdProducto,
    ProductoNombre: prod.Nombre,
    TipoMovimiento: ajuste.value.TipoMovimiento,
    Cantidad: ajuste.value.Cantidad,
    SaldoResultante: prod.Stock,
    Motivo: ajuste.value.Motivo,
    Fecha: new Date().toISOString().slice(0, 16).replace('T', ' ')
  })
  store.persist()
}
</script>

<template>
  <div class="space-y-6">
    <div>
      <span class="text-xs font-bold uppercase text-rose-700">Módulo 04 · RF-1.18 a RF-1.23</span>
      <h2 class="text-2xl font-bold text-slate-900">Inventario, Lotes FEFO y Kardex</h2>
    </div>

    <form @submit.prevent="registrarMovimiento" class="bg-white p-5 rounded-xl border border-slate-200 grid grid-cols-1 md:grid-cols-4 gap-3">
      <select v-model="ajuste.IdProducto" class="border rounded-lg px-3 py-2 text-sm">
        <option v-for="p in store.productos" :key="p.IdProducto" :value="p.IdProducto">{{ p.Nombre }} (Stock: {{ p.Stock }})</option>
      </select>
      <select v-model="ajuste.TipoMovimiento" class="border rounded-lg px-3 py-2 text-sm">
        <option value="ENTRADA">ENTRADA (+)</option>
        <option value="SALIDA">SALIDA (-)</option>
      </select>
      <input v-model.number="ajuste.Cantidad" type="number" min="1" required class="border rounded-lg px-3 py-2 text-sm" />
      <button type="submit" class="bg-rose-700 text-white font-semibold rounded-lg py-2 text-sm">Registrar en Kardex (RF-1.21)</button>
    </form>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div class="bg-white p-5 rounded-xl border border-slate-200">
        <h3 class="font-bold text-slate-800 mb-3">Lotes y Vencimientos FEFO (RF-1.22)</h3>
        <table class="w-full text-xs text-left">
          <thead class="bg-slate-100 uppercase">
            <tr><th class="p-2">Lote</th><th class="p-2">Producto ID</th><th class="p-2">Vencimiento</th><th class="p-2">Saldo</th></tr>
          </thead>
          <tbody class="divide-y">
            <tr v-for="l in store.lotes" :key="l.IdLote">
              <td class="p-2 font-mono">{{ l.CodigoLote }}</td>
              <td class="p-2">#{{ l.IdProducto }}</td>
              <td class="p-2 font-semibold text-amber-700">{{ l.FechaVencimiento }}</td>
              <td class="p-2">{{ l.Cantidad }} unid.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="bg-white p-5 rounded-xl border border-slate-200">
        <h3 class="font-bold text-slate-800 mb-3">Historial de Movimientos Kardex (RF-1.21)</h3>
        <div class="space-y-2 max-h-64 overflow-y-auto text-xs">
          <div v-for="k in store.kardex" :key="k.IdMovimiento" class="p-2.5 border rounded-lg flex justify-between items-center">
            <div>
              <p class="font-semibold">{{ k.ProductoNombre }}</p>
              <p class="text-slate-500">{{ k.Motivo }} · {{ k.Fecha }}</p>
            </div>
            <span :class="k.TipoMovimiento === 'ENTRADA' ? 'text-emerald-700' : 'text-rose-700'" class="font-bold">
              {{ k.TipoMovimiento === 'ENTRADA' ? '+' : '-' }}{{ k.Cantidad }} (Saldo: {{ k.SaldoResultante }})
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

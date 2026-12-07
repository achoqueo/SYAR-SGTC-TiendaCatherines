<script setup>
import { ref } from 'vue'
import { useSgtcStore } from '../stores/sgtcStore'

const store = useSgtcStore()
const nuevoProd = ref({
  CodigoSKU: '', Nombre: '', IdCategoria: 1, IdMarca: 1, Precio: 0, CostoUnitario: 0, Stock: 10, StockMinimo: 5, Descripcion: ''
})
const nuevaPromo = ref({
  Nombre: '', TipoAplicacion: 'PRODUCTO', IdReferencia: 1, PorcentajeDescuento: 10, FechaInicio: '2026-01-01', FechaFin: '2027-12-31'
})

const agregarProducto = () => {
  const cat = store.categorias.find(c => c.IdCategoria === Number(nuevoProd.value.IdCategoria))
  const mar = store.marcas.find(m => m.IdMarca === Number(nuevoProd.value.IdMarca))
  store.productos.unshift({
    IdProducto: Date.now(),
    ...nuevoProd.value,
    CategoriaNombre: cat?.Nombre || 'General',
    MarcaNombre: mar?.Nombre || 'Marca',
    Activo: 1
  })
  store.persist()
  nuevoProd.value = { CodigoSKU: '', Nombre: '', IdCategoria: 1, IdMarca: 1, Precio: 0, CostoUnitario: 0, Stock: 10, StockMinimo: 5, Descripcion: '' }
}

const desactivarProducto = (p) => {
  p.Activo = 0
  store.persist()
}

const agregarPromo = () => {
  store.promociones.unshift({ IdPromocion: Date.now(), ...nuevaPromo.value, Activo: 1 })
  store.persist()
  nuevaPromo.value = { Nombre: '', TipoAplicacion: 'PRODUCTO', IdReferencia: 1, PorcentajeDescuento: 10, FechaInicio: '2026-01-01', FechaFin: '2027-12-31' }
}
</script>

<template>
  <div class="space-y-6">
    <div>
      <span class="text-xs font-bold uppercase text-rose-700">Módulo 03 & 08 · RF-1.10 a RF-1.17 & RF-1.38</span>
      <h2 class="text-2xl font-bold text-slate-900">Catálogo de Productos y Promociones</h2>
    </div>

    <form @submit.prevent="agregarProducto" class="bg-white p-5 rounded-xl border border-slate-200 grid grid-cols-1 md:grid-cols-4 gap-3">
      <input v-model="nuevoProd.CodigoSKU" placeholder="SKU (ej. CAT-010) *" required class="border rounded-lg px-3 py-2 text-sm" />
      <input v-model="nuevoProd.Nombre" placeholder="Nombre del Producto *" required class="border rounded-lg px-3 py-2 text-sm md:col-span-2" />
      <select v-model="nuevoProd.IdCategoria" class="border rounded-lg px-3 py-2 text-sm">
        <option v-for="c in store.categorias" :key="c.IdCategoria" :value="c.IdCategoria">{{ c.Nombre }}</option>
      </select>
      <select v-model="nuevoProd.IdMarca" class="border rounded-lg px-3 py-2 text-sm">
        <option v-for="m in store.marcas" :key="m.IdMarca" :value="m.IdMarca">{{ m.Nombre }}</option>
      </select>
      <input v-model.number="nuevoProd.Precio" type="number" step="0.01" placeholder="Precio Venta (S/)" required class="border rounded-lg px-3 py-2 text-sm" />
      <input v-model.number="nuevoProd.CostoUnitario" type="number" step="0.01" placeholder="Costo Unitario (S/)" required class="border rounded-lg px-3 py-2 text-sm" />
      <input v-model.number="nuevoProd.Stock" type="number" placeholder="Stock Inicial" required class="border rounded-lg px-3 py-2 text-sm" />
      <button type="submit" class="bg-rose-700 text-white font-semibold rounded-lg py-2 text-sm md:col-span-4">
        Registrar Producto en Catálogo (RF-1.10)
      </button>
    </form>

    <div class="bg-white p-5 rounded-xl border border-slate-200 overflow-x-auto">
      <table class="w-full text-sm text-left">
        <thead class="bg-slate-100 text-xs uppercase text-slate-600">
          <tr>
            <th class="p-3">SKU</th>
            <th class="p-3">Producto</th>
            <th class="p-3">Categoría / Marca</th>
            <th class="p-3">Precio</th>
            <th class="p-3">Stock</th>
            <th class="p-3">Estado</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          <tr v-for="p in store.productos.filter(x => x.Activo)" :key="p.IdProducto">
            <td class="p-3 font-mono text-xs">{{ p.CodigoSKU }}</td>
            <td class="p-3 font-semibold">{{ p.Nombre }}</td>
            <td class="p-3 text-slate-500">{{ p.CategoriaNombre }} · {{ p.MarcaNombre }}</td>
            <td class="p-3 font-semibold text-rose-700">S/ {{ Number(p.Precio).toFixed(2) }}</td>
            <td class="p-3">{{ p.Stock }} unid.</td>
            <td class="p-3">
              <button @click="desactivarProducto(p)" class="text-xs text-rose-600 hover:underline">Desactivar (RF-1.12)</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200 space-y-4">
      <h3 class="font-bold text-slate-800">Campañas y Descuentos Vigentes (RF-1.17 & RF-1.38)</h3>
      <form @submit.prevent="agregarPromo" class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <input v-model="nuevaPromo.Nombre" placeholder="Nombre campaña" required class="border rounded-lg px-3 py-2 text-sm" />
        <select v-model="nuevaPromo.TipoAplicacion" class="border rounded-lg px-3 py-2 text-sm">
          <option value="PRODUCTO">Por Producto</option>
          <option value="CATEGORIA">Por Categoría</option>
          <option value="MARCA">Por Marca</option>
        </select>
        <input v-model.number="nuevaPromo.PorcentajeDescuento" type="number" min="1" max="90" placeholder="% Descuento" required class="border rounded-lg px-3 py-2 text-sm" />
        <button type="submit" class="bg-slate-900 text-white rounded-lg py-2 text-sm font-semibold">Crear Promoción</button>
      </form>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div v-for="pr in store.promociones" :key="pr.IdPromocion" class="p-3 border rounded-lg bg-rose-50/50 flex justify-between items-center text-sm">
          <div>
            <p class="font-bold text-rose-900">{{ pr.Nombre }}</p>
            <p class="text-xs text-slate-500">Aplica a: {{ pr.TipoAplicacion }} (ID {{ pr.IdReferencia }}) · Hasta {{ pr.FechaFin }}</p>
          </div>
          <span class="px-2.5 py-1 rounded-full bg-rose-700 text-white font-bold text-xs">-{{ pr.PorcentajeDescuento }}%</span>
        </div>
      </div>
    </div>
  </div>
</template>

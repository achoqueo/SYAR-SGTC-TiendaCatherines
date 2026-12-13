<script setup>
import { ref } from 'vue'
import { useSgtcStore } from '../stores/sgtcStore'

const store = useSgtcStore()
const compraForm = ref({ IdProveedor: 1, NumeroComprobante: 'F002-00145', IdProducto: 1, Cantidad: 12, PrecioCosto: 13.50 })

const registrarCompra = () => {
  const prod = store.productos.find(p => p.IdProducto === Number(compraForm.value.IdProducto))
  const prov = store.proveedores.find(pr => pr.IdProveedor === Number(compraForm.value.IdProveedor))
  if (!prod) return

  prod.Stock += Number(compraForm.value.Cantidad)
  prod.CostoUnitario = Number(compraForm.value.PrecioCosto)

  store.kardex.unshift({
    IdMovimiento: Date.now(),
    IdProducto: prod.IdProducto,
    ProductoNombre: prod.Nombre,
    TipoMovimiento: 'ENTRADA',
    Cantidad: Number(compraForm.value.Cantidad),
    SaldoResultante: prod.Stock,
    Motivo: `Compra Proveedor ${compraForm.value.NumeroComprobante}`,
    Fecha: new Date().toISOString().slice(0, 16).replace('T', ' ')
  })

  store.compras.unshift({
    IdOrdenCompra: Date.now(),
    RazonSocial: prov?.RazonSocial || 'Proveedor',
    NumeroComprobante: compraForm.value.NumeroComprobante,
    Producto: prod.Nombre,
    Cantidad: compraForm.value.Cantidad,
    Total: Number(compraForm.value.Cantidad) * Number(compraForm.value.PrecioCosto),
    Fecha: new Date().toISOString().slice(0, 10)
  })
  store.persist()
}
</script>

<template>
  <div class="space-y-6">
    <div>
      <span class="text-xs font-bold uppercase text-rose-700">Módulo 06 · RF-1.30 a RF-1.32</span>
      <h2 class="text-2xl font-bold text-slate-900">Proveedores y Órdenes de Compra</h2>
    </div>

    <form @submit.prevent="registrarCompra" class="bg-white p-5 rounded-xl border border-slate-200 grid grid-cols-1 md:grid-cols-5 gap-3">
      <select v-model="compraForm.IdProveedor" class="border rounded-lg px-3 py-2 text-sm">
        <option v-for="pr in store.proveedores" :key="pr.IdProveedor" :value="pr.IdProveedor">{{ pr.RazonSocial }}</option>
      </select>
      <input v-model="compraForm.NumeroComprobante" placeholder="Factura Proveedor" required class="border rounded-lg px-3 py-2 text-sm" />
      <select v-model="compraForm.IdProducto" class="border rounded-lg px-3 py-2 text-sm">
        <option v-for="p in store.productos" :key="p.IdProducto" :value="p.IdProducto">{{ p.Nombre }}</option>
      </select>
      <input v-model.number="compraForm.Cantidad" type="number" min="1" placeholder="Cantidad" required class="border rounded-lg px-3 py-2 text-sm" />
      <button type="submit" class="bg-rose-700 text-white font-semibold rounded-lg py-2 text-sm">Registrar Compra (+Stock)</button>
    </form>

    <div class="bg-white p-5 rounded-xl border border-slate-200">
      <h3 class="font-bold text-slate-800 mb-3">Directorio de Proveedores (RF-1.30)</h3>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
        <div v-for="pr in store.proveedores" :key="pr.IdProveedor" class="p-3 border rounded-lg">
          <p class="font-bold">{{ pr.RazonSocial }}</p>
          <p class="text-xs text-slate-500">RUC: {{ pr.Ruc }} · Tel: {{ pr.Telefono }} · {{ pr.Correo }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

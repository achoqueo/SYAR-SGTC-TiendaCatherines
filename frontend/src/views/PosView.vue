<script setup>
import { ref, computed } from 'vue'
import { useSgtcStore } from '../stores/sgtcStore'

const store = useSgtcStore()
const carrito = ref([])
const idCliente = ref(1)
const tipoComprobante = ref('BOLETA')
const metodoPago = ref('Yape')
const montoRecibido = ref(0)
const ultimoTicket = ref(null)

const agregarAlCarrito = (prod) => {
  if (prod.Stock <= 0) return
  const descPct = store.obtenerDescuentoProducto(prod)
  const existente = carrito.value.find(i => i.IdProducto === prod.IdProducto)
  if (existente) {
    if (existente.Cantidad < prod.Stock) existente.Cantidad++
  } else {
    carrito.value.push({
      IdProducto: prod.IdProducto,
      Nombre: prod.Nombre,
      PrecioUnitario: Number(prod.Precio),
      DescuentoPct: descPct,
      Cantidad: 1
    })
  }
}

const totales = computed(() => {
  let bruto = 0
  let descuento = 0
  carrito.value.forEach(item => {
    const linea = item.PrecioUnitario * item.Cantidad
    const desc = linea * (item.DescuentoPct / 100)
    bruto += linea
    descuento += desc
  })
  const total = bruto - descuento
  const subtotal = total / 1.18
  const igv = total - subtotal
  return { bruto, descuento, subtotal, igv, total }
})

const confirmarVenta = () => {
  if (!carrito.value.length) return
  const cliente = store.clientes.find(c => c.IdCliente === Number(idCliente.value))
  const prefijo = tipoComprobante.value === 'FACTURA' ? 'F001' : 'B001'
  const serie = `${prefijo}-${String(store.ventas.length + 1).padStart(6, '0')}`

  carrito.value.forEach(item => {
    const prod = store.productos.find(p => p.IdProducto === item.IdProducto)
    if (prod) {
      prod.Stock = Math.max(0, prod.Stock - item.Cantidad)
      store.kardex.unshift({
        IdMovimiento: Date.now() + Math.random(),
        IdProducto: prod.IdProducto,
        ProductoNombre: prod.Nombre,
        TipoMovimiento: 'SALIDA',
        Cantidad: item.Cantidad,
        SaldoResultante: prod.Stock,
        Motivo: `Venta POS ${serie}`,
        Fecha: new Date().toISOString().slice(0, 16).replace('T', ' ')
      })
    }
  })

  const venta = {
    IdVenta: Date.now(),
    NumeroSerie: serie,
    TipoComprobante: tipoComprobante.value,
    IdCliente: cliente?.IdCliente || null,
    ClienteNombre: cliente ? `${cliente.Nombres} ${cliente.Apellidos}` : 'Cliente General',
    NumeroDocumento: cliente?.NumeroDocumento || '00000000',
    Fecha: new Date().toISOString().slice(0, 16).replace('T', ' '),
    Subtotal: totales.value.subtotal,
    DescuentoTotal: totales.value.descuento,
    Igv: totales.value.igv,
    Total: totales.value.total,
    MetodosPago: `${metodoPago.value} (S/ ${totales.value.total.toFixed(2)})`,
    Items: carrito.value.map(i => ({ ...i }))
  }

  store.ventas.unshift(venta)
  ultimoTicket.value = venta
  carrito.value = []
  store.persist()
}
</script>

<template>
  <div class="space-y-6">
    <div>
      <span class="text-xs font-bold uppercase text-rose-700">Módulo 05 & 08 · RF-1.24 a RF-1.29 & RF-1.39</span>
      <h2 class="text-2xl font-bold text-slate-900">Punto de Venta (POS) — Tienda Catherine's</h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div
          v-for="p in store.productos.filter(x => x.Activo)"
          :key="p.IdProducto"
          @click="agregarAlCarrito(p)"
          class="bg-white p-4 rounded-xl border border-slate-200 hover:border-rose-500 cursor-pointer transition flex flex-col justify-between"
        >
          <div>
            <div class="flex justify-between items-start">
              <span class="text-[11px] font-mono text-slate-400">{{ p.CodigoSKU }}</span>
              <span v-if="store.obtenerDescuentoProducto(p) > 0" class="px-2 py-0.5 rounded bg-rose-100 text-rose-800 text-[10px] font-bold">
                -{{ store.obtenerDescuentoProducto(p) }}% PROMO
              </span>
            </div>
            <h3 class="font-bold text-slate-900 mt-1">{{ p.Nombre }}</h3>
            <p class="text-xs text-slate-500">{{ p.MarcaNombre }} · Stock: {{ p.Stock }}</p>
          </div>
          <p class="text-lg font-bold text-rose-700 mt-3">S/ {{ Number(p.Precio).toFixed(2) }}</p>
        </div>
      </div>

      <div class="bg-white p-5 rounded-xl border border-slate-200 space-y-4">
        <h3 class="font-bold text-slate-900 border-b pb-2">Detalle de Venta</h3>

        <div class="grid grid-cols-2 gap-2">
          <select v-model="tipoComprobante" class="border rounded-lg px-2.5 py-2 text-xs font-semibold">
            <option value="BOLETA">BOLETA</option>
            <option value="FACTURA">FACTURA</option>
            <option value="TICKET">TICKET</option>
          </select>
          <select v-model="metodoPago" class="border rounded-lg px-2.5 py-2 text-xs font-semibold">
            <option value="Yape">Yape</option>
            <option value="Plin">Plin</option>
            <option value="Efectivo">Efectivo</option>
            <option value="Tarjeta">Tarjeta</option>
          </select>
        </div>

        <select v-model="idCliente" class="w-full border rounded-lg px-3 py-2 text-xs">
          <option v-for="c in store.clientes" :key="c.IdCliente" :value="c.IdCliente">
            {{ c.TipoDocumento }} {{ c.NumeroDocumento }} — {{ c.Nombres }} {{ c.Apellidos }}
          </option>
        </select>

        <div class="space-y-2 max-h-48 overflow-y-auto text-xs border-y py-2">
          <p v-if="!carrito.length" class="text-slate-400 text-center py-4">Selecciona productos del catálogo</p>
          <div v-for="(item, idx) in carrito" :key="item.IdProducto" class="flex justify-between items-center">
            <div>
              <p class="font-semibold">{{ item.Nombre }}</p>
              <p class="text-slate-500">{{ item.Cantidad }} x S/ {{ item.PrecioUnitario.toFixed(2) }} <span v-if="item.DescuentoPct">(-{{ item.DescuentoPct }}%)</span></p>
            </div>
            <button @click="carrito.splice(idx, 1)" class="text-rose-600 font-bold">✕</button>
          </div>
        </div>

        <div class="space-y-1 text-xs">
          <div class="flex justify-between"><span>Op. Gravada:</span><span>S/ {{ totales.subtotal.toFixed(2) }}</span></div>
          <div class="flex justify-between text-emerald-700"><span>Descuentos (RF-1.39):</span><span>- S/ {{ totales.descuento.toFixed(2) }}</span></div>
          <div class="flex justify-between"><span>IGV (18%):</span><span>S/ {{ totales.igv.toFixed(2) }}</span></div>
          <div class="flex justify-between text-base font-bold text-slate-900 pt-2 border-t">
            <span>TOTAL A PAGAR:</span><span>S/ {{ totales.total.toFixed(2) }}</span>
          </div>
        </div>

        <button @click="confirmarVenta" :disabled="!carrito.length" class="w-full bg-rose-700 disabled:bg-slate-300 text-white font-bold py-2.5 rounded-lg text-sm">
          Emitir Comprobante y Descontar Stock
        </button>

        <div v-if="ultimoTicket" class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-xs text-emerald-900">
          <strong>Comprobante {{ ultimoTicket.NumeroSerie }} generado</strong><br />
          Cliente: {{ ultimoTicket.ClienteNombre }} · Total: S/ {{ ultimoTicket.Total.toFixed(2) }}
        </div>
      </div>
    </div>
  </div>
</template>

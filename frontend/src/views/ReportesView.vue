<script setup>
import { useSgtcStore } from '../stores/sgtcStore'

const store = useSgtcStore()

const exportarCsv = () => {
  const encabezados = ['Serie,Comprobante,Cliente,Fecha,Subtotal,IGV,Total,MetodoPago']
  const filas = store.ventas.map(v =>
    `${v.NumeroSerie},${v.TipoComprobante},"${v.ClienteNombre}",${v.Fecha},${v.Subtotal.toFixed(2)},${v.Igv.toFixed(2)},${v.Total.toFixed(2)},"${v.MetodosPago}"`
  )
  const blob = new Blob([encabezados.concat(filas).join('\n')], { type: 'text/csv;charset=utf-8;' })
  const url = URL.createObjectURL(blob)
  const a = document.createElement('a')
  a.href = url
  a.download = 'Reporte_Ventas_Catherines.csv'
  a.click()
}

const imprimirPdf = () => window.print()
</script>

<template>
  <div class="space-y-6">
    <div class="flex flex-wrap justify-between items-center gap-3">
      <div>
        <span class="text-xs font-bold uppercase text-rose-700">Módulo 07 · RF-1.34 a RF-1.37</span>
        <h2 class="text-2xl font-bold text-slate-900">Reportes Administrativos y Exportación</h2>
      </div>
      <div class="flex gap-2">
        <button @click="exportarCsv" class="bg-emerald-700 text-white px-4 py-2 rounded-lg text-xs font-bold">
          Exportar Excel / CSV (RF-1.37)
        </button>
        <button @click="imprimirPdf" class="bg-slate-900 text-white px-4 py-2 rounded-lg text-xs font-bold">
          Imprimir / PDF (RF-1.37)
        </button>
      </div>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200 overflow-x-auto">
      <h3 class="font-bold text-slate-800 mb-3">Consolidado de Ventas Emitidas (RF-1.34)</h3>
      <table class="w-full text-sm text-left">
        <thead class="bg-slate-100 text-xs uppercase">
          <tr>
            <th class="p-3">Serie</th>
            <th class="p-3">Cliente</th>
            <th class="p-3">Fecha</th>
            <th class="p-3">Pago</th>
            <th class="p-3">Total (S/)</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          <tr v-for="v in store.ventas" :key="v.IdVenta">
            <td class="p-3 font-mono font-bold">{{ v.NumeroSerie }}</td>
            <td class="p-3">{{ v.ClienteNombre }}</td>
            <td class="p-3 text-slate-500">{{ v.Fecha }}</td>
            <td class="p-3">{{ v.MetodosPago }}</td>
            <td class="p-3 font-bold text-rose-700">S/ {{ Number(v.Total).toFixed(2) }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

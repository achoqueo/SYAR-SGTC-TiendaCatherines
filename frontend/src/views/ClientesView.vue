<script setup>
import { ref, computed } from 'vue'
import { useSgtcStore } from '../stores/sgtcStore'
import api from '../services/api'

const store = useSgtcStore()
const busqueda = ref('')
const feedback = ref({ type: '', text: '' })
const editandoId = ref(null)

const form = ref({
  TipoDocumento: 'DNI',
  NumeroDocumento: '',
  Nombres: '',
  Apellidos: '',
  Telefono: '',
  Correo: '',
  Direccion: ''
})

const clientesFiltrados = computed(() => {
  const q = busqueda.value.toLowerCase().trim()
  if (!q) return store.clientes
  return store.clientes.filter(c =>
    `${c.Nombres} ${c.Apellidos} ${c.NumeroDocumento} ${c.Telefono} ${c.Correo || ''}`.toLowerCase().includes(q)
  )
})

const guardarCliente = async () => {
  feedback.value = { type: '', text: '' }
  const doc = form.value.NumeroDocumento.trim()

  if (form.value.TipoDocumento === 'DNI' && !/^\d{8}$/.test(doc)) {
    feedback.value = { type: 'err', text: 'El DNI debe contener exactamente 8 dígitos.' }
    return
  }
  if (form.value.TipoDocumento === 'RUC' && !/^\d{11}$/.test(doc)) {
    feedback.value = { type: 'err', text: 'El RUC debe contener exactamente 11 dígitos.' }
    return
  }

  const duplicado = store.clientes.some(c => c.NumeroDocumento === doc && c.IdCliente !== editandoId.value)
  if (duplicado) {
    feedback.value = { type: 'err', text: 'Error al registrar cliente: el documento ya se encuentra registrado.' }
    return
  }

  try {
    if (editandoId.value) {
      await api.put(`/clientes/${editandoId.value}`, form.value).catch(() => {})
      const idx = store.clientes.findIndex(c => c.IdCliente === editandoId.value)
      if (idx !== -1) store.clientes[idx] = { ...store.clientes[idx], ...form.value }
      feedback.value = { type: 'ok', text: 'Cliente actualizado correctamente (RF-1.6).' }
      editandoId.value = null
    } else {
      await api.post('/clientes', form.value).catch(() => {})
      store.clientes.unshift({
        IdCliente: Date.now(),
        ...form.value,
        Activo: 1
      })
      feedback.value = { type: 'ok', text: 'Cliente registrado exitosamente (HU-005 / RF-1.5).' }
    }
    store.persist()
    form.value = { TipoDocumento: 'DNI', NumeroDocumento: '', Nombres: '', Apellidos: '', Telefono: '', Correo: '', Direccion: '' }
  } catch (e) {
    feedback.value = { type: 'err', text: e.message }
  }
}

const editar = (c) => {
  editandoId.value = c.IdCliente
  form.value = { ...c }
}
</script>

<template>
  <div class="space-y-6">
    <div>
      <span class="text-xs font-bold uppercase text-rose-700">Módulo 02 · RF-1.5 a RF-1.9 · Sprint 1 HU-005</span>
      <h2 class="text-2xl font-bold text-slate-900">Gestión de Clientes</h2>
    </div>

    <form @submit.prevent="guardarCliente" class="bg-white p-5 rounded-xl border border-slate-200 grid grid-cols-1 md:grid-cols-3 gap-3">
      <select v-model="form.TipoDocumento" class="border rounded-lg px-3 py-2 text-sm">
        <option value="DNI">DNI (8 dígitos)</option>
        <option value="RUC">RUC (11 dígitos)</option>
        <option value="CE">Carnet Extranjería</option>
      </select>
      <input v-model="form.NumeroDocumento" placeholder="Número de Documento *" required class="border rounded-lg px-3 py-2 text-sm" />
      <input v-model="form.Nombres" placeholder="Nombres *" required class="border rounded-lg px-3 py-2 text-sm" />
      <input v-model="form.Apellidos" placeholder="Apellidos *" required class="border rounded-lg px-3 py-2 text-sm" />
      <input v-model="form.Telefono" placeholder="Teléfono *" required class="border rounded-lg px-3 py-2 text-sm" />
      <input v-model="form.Correo" type="email" placeholder="Correo electrónico" class="border rounded-lg px-3 py-2 text-sm" />
      <input v-model="form.Direccion" placeholder="Dirección" class="border rounded-lg px-3 py-2 text-sm md:col-span-2" />
      <button type="submit" class="bg-rose-700 hover:bg-rose-800 text-white font-semibold rounded-lg py-2 text-sm">
        {{ editandoId ? 'Actualizar Cliente' : 'Registrar Cliente' }}
      </button>
    </form>

    <p v-if="feedback.text" :class="feedback.type === 'ok' ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : 'text-rose-700 bg-rose-50 border-rose-200'" class="p-3 rounded-lg border text-sm font-medium">
      {{ feedback.text }}
    </p>

    <div class="bg-white p-5 rounded-xl border border-slate-200">
      <input v-model="busqueda" placeholder="Buscar cliente por DNI, RUC, nombre, teléfono o correo (RF-1.7)..." class="w-full border rounded-lg px-3 py-2 text-sm mb-4" />
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
          <thead class="bg-slate-100 text-slate-600 text-xs uppercase">
            <tr>
              <th class="p-3">Documento</th>
              <th class="p-3">Cliente</th>
              <th class="p-3">Teléfono</th>
              <th class="p-3">Correo</th>
              <th class="p-3">Acción</th>
            </tr>
          </thead>
          <tbody class="divide-y">
            <tr v-for="c in clientesFiltrados" :key="c.IdCliente">
              <td class="p-3 font-medium">{{ c.TipoDocumento }} {{ c.NumeroDocumento }}</td>
              <td class="p-3">{{ c.Nombres }} {{ c.Apellidos }}</td>
              <td class="p-3">{{ c.Telefono }}</td>
              <td class="p-3">{{ c.Correo || '—' }}</td>
              <td class="p-3">
                <button @click="editar(c)" class="text-rose-700 hover:underline font-medium text-xs">Editar</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

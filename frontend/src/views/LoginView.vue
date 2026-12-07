<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useSgtcStore } from '../stores/sgtcStore'

const store = useSgtcStore()
const router = useRouter()

const usuario = ref('admin_catherine')
const contrasena = ref('Catherine2026!')
const error = ref('')
const recoveryCode = ref('')
const recoveryMsg = ref('')

const ingresar = async () => {
  error.value = ''
  try {
    await store.login(usuario.value, contrasena.value)
    router.push('/')
  } catch (e) {
    error.value = e.message
  }
}

const recuperarClave = () => {
  recoveryCode.value = String(Math.floor(100000 + Math.random() * 900000))
  recoveryMsg.value = `RF-1.4: Código temporal enviado a admin@catherines.pe -> ${recoveryCode.value}`
}
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-rose-950 via-rose-900 to-slate-900 p-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-8">
      <span class="text-xs font-bold uppercase tracking-wider text-rose-700">Módulo 01 · RF-1.1 a RF-1.4</span>
      <h1 class="text-2xl font-bold text-slate-900 mt-1">Tienda Catherine's</h1>
      <p class="text-sm text-slate-500 mb-6">Sistema de Gestión Interna (SYAR / SGTC)</p>

      <form @submit.prevent="ingresar" class="space-y-4">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Usuario</label>
          <input v-model="usuario" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Contraseña</label>
          <input v-model="contrasena" type="password" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm" />
        </div>
        <p v-if="error" class="text-xs text-rose-600 font-medium">{{ error }}</p>
        <button type="submit" class="w-full bg-rose-700 hover:bg-rose-800 text-white font-semibold py-2.5 rounded-lg text-sm">
          Iniciar Sesión
        </button>
      </form>

      <div class="mt-5 pt-4 border-t border-slate-100 flex justify-between items-center text-xs">
        <button @click="recuperarClave" class="text-rose-700 hover:underline font-medium">
          ¿Olvidaste tu contraseña? (RF-1.4)
        </button>
        <span class="text-slate-400">JWT Auth</span>
      </div>
      <p v-if="recoveryMsg" class="mt-3 p-2.5 rounded bg-amber-50 border border-amber-200 text-amber-800 text-xs">
        {{ recoveryMsg }}
      </p>
    </div>
  </div>
</template>

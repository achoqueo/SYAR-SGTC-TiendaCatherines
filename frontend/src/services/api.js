import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8080/api/v1',
  headers: { 'Content-Type': 'application/json' },
  timeout: 4000
})

api.interceptors.request.use((config) => {
  const token = localStorage.getItem('sgtc_jwt')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

export default api

import axios from 'axios'

const baseURL = (import.meta.env.VITE_API_BASE_URL || 'https://clipstream-api.politesea-9c359552.italynorth.azurecontainerapps.io').replace(/\/+$/, '')
const prefix = (import.meta.env.VITE_API_PREFIX || '/api').replace(/^\/?/, '/').replace(/\/+$/, '')
// console.log('API base URL:', import.meta.env.VITE_API_BASE_URL + import.meta.env.VITE_API_PREFIX)
// console.log('API base URL:', baseURL + prefix)
export const api = axios.create({
  baseURL: `${baseURL}${prefix}`,
  timeout: 30000,
  headers: { Accept: 'application/json' }
})

api.interceptors.request.use((config) => {
  const token = localStorage.getItem('clipstream_token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

api.interceptors.response.use(
  response => response,
  error => {
    const status = error?.response?.status
    if (status === 401) {
      localStorage.removeItem('clipstream_token')
      localStorage.removeItem('clipstream_user')
      window.dispatchEvent(new CustomEvent('clipstream:auth-expired'))
    }
    return Promise.reject(error)
  }
)

export function unwrap(response) {
  return response?.data?.data ?? response?.data
}

export function getErrorMessage(error) {
  const data = error?.response?.data
  if (data?.errors) return Object.values(data.errors).flat().join(' ')
  return data?.message || error?.message || 'Something went wrong. Please try again.'
}
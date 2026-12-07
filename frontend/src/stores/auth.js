import { computed, reactive } from 'vue'
import { getCurrentUser } from '../api/auth'

const state = reactive({
  token: localStorage.getItem('clipstream_token') || '',
  user: JSON.parse(localStorage.getItem('clipstream_user') || 'null'),
  ready: false
})

export const authState = state
export const isAuthenticated = computed(() => Boolean(state.token))

export function setSession(payload) {
  const token = payload?.token || payload?.access_token || payload?.data?.token
  const user = payload?.user || payload?.data?.user || null
  if (token) {
    state.token = token
    localStorage.setItem('clipstream_token', token)
  }
  if (user) {
    state.user = user
    localStorage.setItem('clipstream_user', JSON.stringify(user))
  }
}

export function clearSession() {
  state.token = ''
  state.user = null
  localStorage.removeItem('clipstream_token')
  localStorage.removeItem('clipstream_user')
}

export async function hydrateSession() {
  if (!state.token) { state.ready = true; return }
  try {
    const user = await getCurrentUser()
    state.user = user?.user || user
    localStorage.setItem('clipstream_user', JSON.stringify(state.user))
  } catch {
    clearSession()
  } finally {
    state.ready = true
  }
}

window.addEventListener('clipstream:auth-expired', clearSession)
import { api, unwrap } from './http'

// POST /register
export const register = async (payload) => unwrap(await api.post('/register', payload))
// POST /login (service included for API completeness; no login screen is exposed in this frontend)
export const login = async (payload) => unwrap(await api.post('/login', payload))
// POST /logout
export const logout = async () => unwrap(await api.post('/logout'))
// GET /user
export const getCurrentUser = async () => unwrap(await api.get('/user'))
// POST /forgot-password
export const forgotPassword = async (payload) => unwrap(await api.post('/forgot-password', payload))
// POST /reset-password
export const resetPassword = async (payload) => unwrap(await api.post('/reset-password', payload))
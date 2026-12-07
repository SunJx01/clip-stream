import { api, unwrap } from './http'

// GET /users/{id}
export const getUser = async (id) => unwrap(await api.get(`/users/${id}`))
// PUT /users/profile
export const updateProfile = async (payload) => unwrap(await api.put('/users/profile', payload))
// GET /users/{id}/videos
export const getUserVideos = async (id, params = {}) => unwrap(await api.get(`/users/${id}/videos`, { params }))
// GET /users/{id}/followers
export const getFollowers = async (id, params = {}) => unwrap(await api.get(`/users/${id}/followers`, { params }))
// GET /users/{id}/following
export const getUserFollowing = async (id, params = {}) => unwrap(await api.get(`/users/${id}/following`, { params }))
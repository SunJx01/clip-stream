import { api, unwrap } from './http'

// POST /users/{id}/follow
export const followUser = async (id) => unwrap(await api.post(`/users/${id}/follow`))
// DELETE /users/{id}/follow
export const unfollowUser = async (id) => unwrap(await api.delete(`/users/${id}/follow`))
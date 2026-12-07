import { api, unwrap } from './http'

// POST /videos/{id}/like
export const likeVideo = async (id) => unwrap(await api.post(`/videos/${id}/like`))
// DELETE /videos/{id}/like
export const unlikeVideo = async (id) => unwrap(await api.delete(`/videos/${id}/like`))
// GET /videos/{id}/likes
export const getVideoLikes = async (id, params = {}) => unwrap(await api.get(`/videos/${id}/likes`, { params }))
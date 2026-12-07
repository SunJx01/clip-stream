import { api, unwrap } from './http'

// POST /videos/{id}/save
export const saveVideo = async (id) => unwrap(await api.post(`/videos/${id}/save`))
// DELETE /videos/{id}/save
export const unsaveVideo = async (id) => unwrap(await api.delete(`/videos/${id}/save`))
// GET /user/saved-videos
export const getSavedVideos = async (params = {}) => unwrap(await api.get('/user/saved-videos', { params }))
import { api, unwrap } from './http'

// GET /videos? page, per_page, category, sort
export const getVideos = async (params = {}) => unwrap(await api.get('/videos', { params }))
// GET /videos/{id}
export const getVideo = async (id) => unwrap(await api.get(`/videos/${id}`))
// POST /videos (multipart/form-data)
export const uploadVideo = async (formData, onUploadProgress) => unwrap(await api.post('/videos', formData, {
  headers: { 'Content-Type': 'multipart/form-data' }, onUploadProgress
}))
// PUT /videos/{id}
export const updateVideo = async (id, payload) => unwrap(await api.put(`/videos/${id}`, payload))
// DELETE /videos/{id}
export const deleteVideo = async (id) => unwrap(await api.delete(`/videos/${id}`))
// GET /videos/trending
export const getTrendingVideos = async (params = {}) => unwrap(await api.get('/videos/trending', { params }))
// GET /videos/following
export const getFollowingVideos = async (params = {}) => unwrap(await api.get('/videos/following', { params }))
// GET /videos/search?q=
export const searchVideos = async (q, params = {}) => unwrap(await api.get('/videos/search', { params: { q, ...params } }))
// POST /videos/{id}/view
export const recordVideoView = async (id) => unwrap(await api.post(`/videos/${id}/view`))
// GET /videos/{id}/stream
export const getVideoStream = async (id) => unwrap(await api.get(`/videos/${id}/stream`))
// GET /videos/{id}/thumbnail
export const getVideoThumbnail = async (id) => unwrap(await api.get(`/videos/${id}/thumbnail`))
// POST /videos/{id}/process
export const processVideo = async (id, payload = {}) => unwrap(await api.post(`/videos/${id}/process`, payload))
// GET /videos/{id}/processing-status
export const getVideoProcessingStatus = async (id) => unwrap(await api.get(`/videos/${id}/processing-status`))
import { api, unwrap } from './http'

// GET /videos/{id}/comments
export const getComments = async (videoId, params = {}) => unwrap(await api.get(`/videos/${videoId}/comments`, { params }))
// POST /videos/{id}/comments
export const createComment = async (videoId, payload) => unwrap(await api.post(`/videos/${videoId}/comments`, payload))
// PUT /comments/{id}
export const updateComment = async (commentId, payload) => unwrap(await api.put(`/comments/${commentId}`, payload))
// DELETE /comments/{id}
export const deleteComment = async (commentId) => unwrap(await api.delete(`/comments/${commentId}`))
<script setup>
import { ref } from 'vue'
import { uploadVideo } from '../api'
import { isAuthenticated } from '../stores/auth'
import { useRouter } from 'vue-router'
import { getErrorMessage } from '../api/http'
const router = useRouter(), file = ref(null), caption = ref(''), description = ref(''), category = ref('Lifestyle')
const loading = ref(false), error = ref(''), success = ref('')
function pickFile(e) { file.value = e.target.files?.[0] || null }
async function submit() {
 if (!isAuthenticated.value) return router.push('/signup')
 if (!file.value) { error.value = 'Choose a video file first.'; return }
 const data = new FormData()
 data.append('video', file.value); data.append('caption', caption.value); data.append('description', description.value); data.append('category', category.value)
 loading.value = true; error.value = ''; success.value = ''
 try { await uploadVideo(data); success.value = 'Your clip was uploaded.'; file.value = null; caption.value = ''; description.value = '' }
 catch(e) { error.value = getErrorMessage(e) } finally { loading.value = false }
}
</script>
<template><div class="page-heading"><div><span class="eyebrow">MAKE SOMETHING GREAT</span><h1>Upload<span class="accent-dot">.</span></h1><p>Share a moment with the ClipStream community.</p></div></div><div v-if="!isAuthenticated" class="empty-card"><h2>Ready to create?</h2><p>Create an account before uploading your first clip.</p><button class="primary-button" @click="router.push('/signup')">Sign up to upload</button></div><form v-else class="upload-card" @submit.prevent="submit"><label class="drop-zone"><input type="file" accept="video/*" @change="pickFile"/><span class="upload-symbol">＋</span><strong>{{ file?.name || 'Choose a video to upload' }}</strong><small>MP4, MOV or WebM · select a file from your device</small></label><label>Caption<input v-model="caption" maxlength="150" placeholder="Give your clip a title"/></label><label>Description<textarea v-model="description" rows="3" placeholder="What's happening in this clip?"></textarea></label><label>Category<select v-model="category"><option>Lifestyle</option><option>Technology</option><option>Education</option><option>Travel</option><option>Food</option><option>Entertainment</option><option>Sports</option></select></label><p v-if="error" class="inline-error">{{ error }}</p><p v-if="success" class="success-message">{{ success }}</p><button class="primary-button" :disabled="loading">{{ loading ? 'Uploading…' : 'Publish clip' }}</button></form></template>
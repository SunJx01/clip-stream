<script setup>
import { onMounted, ref } from 'vue'
import { getSavedVideos } from '../api'
import { isAuthenticated } from '../stores/auth'
import { useRouter } from 'vue-router'
import VideoFeed from '../components/VideoFeed.vue'
import { getErrorMessage } from '../api/http'
const videos = ref([]), loading = ref(true), error = ref('')
const router = useRouter()
onMounted(async () => {
 if (!isAuthenticated.value) { loading.value = false; return }
 try { const r = await getSavedVideos(); videos.value = Array.isArray(r) ? r : (r?.data || r?.videos || []) }
 catch(e) { error.value = getErrorMessage(e) } finally { loading.value = false }
})
</script>
<template><div class="page-heading"><div><span class="eyebrow">KEEP THE GOOD ONES</span><h1>Saved<span class="accent-dot">.</span></h1><p>Your personal collection of clips.</p></div></div><div v-if="!isAuthenticated" class="empty-card"><h2>Save clips for later</h2><p>Sign up to keep your favourite videos in one place.</p><button class="primary-button" @click="router.push('/signup')">Create account</button></div><p v-else-if="error" class="inline-error">{{ error }}</p><VideoFeed v-else :videos="videos" :loading="loading" empty-text="You haven't saved any videos yet."/></template>
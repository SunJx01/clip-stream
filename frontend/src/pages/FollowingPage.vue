<script setup>
import { onMounted, ref } from 'vue'
import { getFollowingVideos } from '../api'
import { isAuthenticated } from '../stores/auth'
import { useRouter } from 'vue-router'
import VideoFeed from '../components/VideoFeed.vue'
import { getErrorMessage } from '../api/http'
const videos = ref([]), loading = ref(true), error = ref('')
const router = useRouter()
onMounted(async () => {
 if (!isAuthenticated.value) { loading.value = false; return }
 try { const r = await getFollowingVideos(); videos.value = Array.isArray(r) ? r : (r?.data || r?.videos || []) }
 catch(e) { error.value = getErrorMessage(e) } finally { loading.value = false }
})
</script>
<template><div class="page-heading"><div><span class="eyebrow">YOUR COMMUNITY</span><h1>Following<span class="accent-dot">.</span></h1><p>Clips from the people you follow.</p></div></div><div v-if="!isAuthenticated" class="empty-card"><h2>Your feed starts here</h2><p>Create an account to follow creators and build your own feed.</p><button class="primary-button" @click="router.push('/signup')">Create account</button></div><p v-else-if="error" class="inline-error">{{ error }}</p><VideoFeed v-else :videos="videos" :loading="loading" empty-text="No clips from followed creators yet."/></template>
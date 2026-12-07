<script setup>
import { onMounted, ref } from 'vue'
import { getVideos } from '../api'
import VideoFeed from '../components/VideoFeed.vue'
import { getErrorMessage } from '../api/http'
const videos = ref([]), loading = ref(true), error = ref('')
onMounted(async () => {
  try { const r = await getVideos({ per_page: 20 }); videos.value = Array.isArray(r) ? r : (r?.data || r?.videos || []) }
  catch (e) { error.value = getErrorMessage(e) } finally { loading.value = false }
})
</script>
<template><div class="page-heading"><div><span class="eyebrow">YOUR DAILY DOSE</span><h1>For you<span class="accent-dot">.</span></h1><p>A fresh stream of ideas, moments and stories.</p></div><span class="keyboard-chip">↑ ↓ to navigate</span></div><p v-if="error" class="inline-error">{{ error }} — check your API URL and backend.</p><VideoFeed :videos="videos" :loading="loading" empty-text="No clips found. Upload the first one."/></template>
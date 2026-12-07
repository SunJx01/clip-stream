<script setup>
import { ref, watch } from 'vue'
import { searchVideos, getTrendingVideos } from '../api'
import VideoFeed from '../components/VideoFeed.vue'
import { getErrorMessage } from '../api/http'
const query = ref(''), videos = ref([]), loading = ref(true), error = ref('')
async function load() {
  loading.value = true; error.value = ''
  try {
    const r = query.value.trim() ? await searchVideos(query.value) : await getTrendingVideos()
    videos.value = Array.isArray(r) ? r : (r?.data || r?.videos || [])
  } catch (e) { error.value = getErrorMessage(e) } finally { loading.value = false }
}
let timer
watch(query, () => { clearTimeout(timer); timer = setTimeout(load, 350) })
load()
</script>
<template><div class="page-heading"><div><span class="eyebrow">FIND YOUR NEXT FAVOURITE</span><h1>Discover<span class="accent-dot">.</span></h1><p>Search creators, topics and trending clips.</p></div></div><div class="search-wrap"><span>⌕</span><input v-model="query" placeholder="Search videos…" /></div><p v-if="error" class="inline-error">{{ error }}</p><VideoFeed :videos="videos" :loading="loading" empty-text="Nothing here yet. Try another search."/></template>
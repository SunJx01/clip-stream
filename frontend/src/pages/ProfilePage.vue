<script setup>
import { computed, onMounted, ref } from 'vue'
import { getCurrentUser, getUser, getUserVideos, updateProfile } from '../api'
import { authState, isAuthenticated } from '../stores/auth'
import { useRoute, useRouter } from 'vue-router'
import VideoFeed from '../components/VideoFeed.vue'
import { getErrorMessage } from '../api/http'
const route = useRoute(), router = useRouter()
const profile = ref(null), videos = ref([]), loading = ref(true), error = ref('')
const isOwn = computed(() => !route.params.id || String(route.params.id) === String(authState.user?.id))
onMounted(async () => {
 try {
  if (!isAuthenticated.value && !route.params.id) { loading.value = false; return }
  profile.value = route.params.id ? await getUser(route.params.id) : (authState.user || await getCurrentUser())
  profile.value = profile.value?.user || profile.value
  const id = route.params.id || profile.value?.id
  if (id) { const r = await getUserVideos(id); videos.value = Array.isArray(r) ? r : (r?.data || r?.videos || []) }
 } catch(e) { error.value = getErrorMessage(e) } finally { loading.value = false }
})
</script>
<template><div class="page-heading"><div><span class="eyebrow">YOUR CLIPSTREAM IDENTITY</span><h1>Profile<span class="accent-dot">.</span></h1></div></div><div v-if="!isAuthenticated && !route.params.id" class="empty-card"><h2>Your creator profile</h2><p>Sign up to create your profile and publish videos.</p><button class="primary-button" @click="router.push('/signup')">Create account</button></div><template v-else><div class="profile-card"><div class="profile-avatar">{{ (profile?.name || 'C').slice(0,1).toUpperCase() }}</div><div><h2>{{ profile?.name || 'ClipStream creator' }}</h2><p>@{{ profile?.username || 'creator' }}</p><small>{{ profile?.bio || 'Sharing moments on ClipStream.' }}</small></div></div><p v-if="error" class="inline-error">{{ error }}</p><VideoFeed :videos="videos" :loading="loading" empty-text="This creator hasn't posted any clips yet."/></template></template>
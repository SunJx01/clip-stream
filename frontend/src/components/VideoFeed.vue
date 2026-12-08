<script setup>
import { onMounted, onUnmounted, ref, watch } from 'vue'
import { Heart, MessageCircle, Bookmark, Volume2, VolumeX, Play, Pause, Share2 } from 'lucide-vue-next'
import { likeVideo, unlikeVideo, saveVideo, unsaveVideo, recordVideoView, getComments, createComment } from '../api'
import { isAuthenticated, authState } from '../stores/auth'
import { useRouter } from 'vue-router'
import { getErrorMessage } from '../api/http'

const props = defineProps({ videos: { type: Array, default: () => [] }, loading: Boolean, emptyText: { type: String, default: 'No videos yet.' } })
const emit = defineEmits(['refresh'])
const router = useRouter()
const activeIndex = ref(0)
const muted = ref(true)
const paused = ref(false)
const commentsOpen = ref(false)
const comments = ref([])
const commentText = ref('')
const commentVideo = ref(null)
const error = ref('')
let observer

function askSignup() { router.push('/signup') }
function onScroll(event) {
  const el = event.target
  const index = Math.round(el.scrollTop / el.clientHeight)
  if (index !== activeIndex.value) {
    activeIndex.value = index
    const video = props.videos[index]
    if (video?.id) recordVideoView(video.id).catch(() => {})
  }
}
function setupObserver() {
  const videos = document.querySelectorAll('.reel-video')
  observer?.disconnect()
  if (!videos.length) return
  observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      const v = entry.target
      if (entry.isIntersecting) v.play?.().catch(() => {})
      else v.pause?.()
    })
  }, { threshold: 0.65 })
  videos.forEach(v => observer.observe(v))
}
watch(() => props.videos, () => setTimeout(setupObserver, 80), { deep: true })
onMounted(() => setTimeout(setupObserver, 100))
onUnmounted(() => observer?.disconnect())

function move(direction) {
  const feed = document.querySelector('.reel-feed')
  if (!feed) return
  feed.scrollBy({ top: direction * feed.clientHeight, behavior: 'smooth' })
}
function keyHandler(e) {
  if (['INPUT','TEXTAREA'].includes(document.activeElement?.tagName)) return
  if (e.key === 'ArrowDown') { e.preventDefault(); move(1) }
  if (e.key === 'ArrowUp') { e.preventDefault(); move(-1) }
}
onMounted(() => window.addEventListener('keydown', keyHandler))
onUnmounted(() => window.removeEventListener('keydown', keyHandler))

async function toggleLike(video) {
  if (!isAuthenticated.value) return askSignup()
  try {
    if (video.is_liked) { await unlikeVideo(video.id); video.is_liked = false; video.likes_count = Math.max(0, (video.likes_count || 1) - 1) }
    else { await likeVideo(video.id); video.is_liked = true; video.likes_count = (video.likes_count || 0) + 1 }
  } catch (e) { error.value = getErrorMessage(e) }
}
async function toggleSave(video) {
  if (!isAuthenticated.value) return askSignup()
  try {
    if (video.is_saved) { await unsaveVideo(video.id); video.is_saved = false }
    else { await saveVideo(video.id); video.is_saved = true }
  } catch (e) { error.value = getErrorMessage(e) }
}
async function openComments(video) {
  if (!isAuthenticated.value) return askSignup()
  commentVideo.value = video
  commentsOpen.value = true
  try {
    const result = await getComments(video.id)
    comments.value = Array.isArray(result) ? result : (result?.data || [])
  } catch (e) { error.value = getErrorMessage(e) }
}
async function sendComment() {
  if (!commentText.value.trim() || !commentVideo.value) return
  try {
    const result = await createComment(commentVideo.value.id, { body: commentText.value.trim(), comment: commentText.value.trim() })
    comments.value.push(result?.comment || result)
    commentText.value = ''
  } catch (e) { error.value = getErrorMessage(e) }
}
function share(video) {
  const url = `${window.location.origin}/?video=${video.id}`
  if (navigator.share) navigator.share({ title: 'ClipStream', url }).catch(() => {})
  else navigator.clipboard?.writeText(url)
}
</script>

<template>
  <div v-if="error" class="toast-error" @click="error = ''">{{ error }} ×</div>
  <div v-if="loading" class="loading-state">Loading videos…</div>
  <div v-else-if="!videos.length" class="empty-state">{{ emptyText }}</div>
  <div v-else class="reel-feed" @scroll.passive="onScroll">
    <article v-for="(video, index) in videos" :key="video.id || index" class="reel">
      <video v-if="video.video_url || video.stream_url" class="reel-video" :src="video.video_url || video.stream_url"
        :poster="video.thumbnail_url || video.thumbnail" :muted="muted" loop playsinline controlslist="nodownload"></video>
      <img v-else class="reel-poster" :src="video.thumbnail_url || video.thumbnail || 'https://images.unsplash.com/photo-1519608487953-e999c86e7455?w=900'" alt="Video preview"/>
      <div class="reel-shade"></div>
      <div class="reel-topline"><span class="live-pill">● CLIPSTREAM</span><span>{{ index + 1 }} / {{ videos.length }}</span></div>
      <div class="reel-copy">
        <div class="creator-line"><div class="avatar">{{ (video.user?.name || video.creator || 'C').slice(0,1).toUpperCase() }}</div><strong>@{{ video.user?.username || video.username || 'creator' }}</strong><span v-if="video.category" class="category-tag">{{ video.category.name }}</span></div>
        <h2>{{ video.caption || video.title || 'Untitled clip' }}</h2>
        <p>{{ video.description || 'Discover something new on ClipStream.' }}</p>
        <small>▶ {{ Number(video.views_count || video.views || 0).toLocaleString() }} views</small>
      </div>
      <div class="reel-actions">
        <button v-if="isAuthenticated" class="action-button" @click="toggleLike(video)" :class="{ active: video.is_liked }"><Heart :fill="video.is_liked ? 'currentColor' : 'none'"/><b>{{ video.likes_count || 0 }}</b></button>
        <button v-if="isAuthenticated" class="action-button" @click="openComments(video)"><MessageCircle/><b>{{ video.comments_count || 0 }}</b></button>
        <button class="action-button" @click="toggleSave(video)" :class="{ active: video.is_saved }"><Bookmark :fill="video.is_saved ? 'currentColor' : 'none'"/><b>Save</b></button>
        <button class="action-button" @click="muted = !muted"><VolumeX v-if="muted"/><Volume2 v-else/><b>{{ muted ? 'Muted' : 'Sound' }}</b></button>
        <button class="action-button" @click="share(video)"><Share2/><b>Share</b></button>
      </div>
      <!-- <div class="reel-controls">
        <button @click="move(-1)" aria-label="Previous video">↑</button>
        <button @click="move(1)" aria-label="Next video">↓</button>
      </div> -->
    </article>
  </div>
  <div class="keyboard-hint">Scroll to explore <kbd>↑</kbd><kbd>↓</kbd> or use your mouse wheel</div>

  <div v-if="commentsOpen" class="modal-backdrop" @click.self="commentsOpen = false">
    <section class="comments-panel">
      <div class="modal-heading"><h3>Comments</h3><button @click="commentsOpen = false">✕</button></div>
      <div class="comments-list">
        <div v-for="c in comments" :key="c.id || c.created_at" class="comment"><b>{{ c.user?.name || c.username || 'User' }}</b><p>{{ c.body || c.comment }}</p></div>
        <p v-if="!comments.length" class="muted">Be the first to comment.</p>
      </div>
      <form class="comment-form" @submit.prevent="sendComment"><input v-model="commentText" placeholder="Add a comment…" /><button type="submit">Send</button></form>
    </section>
  </div>
</template>
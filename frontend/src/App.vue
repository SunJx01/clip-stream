<script setup>
import { onMounted } from 'vue'
import { RouterLink, RouterView, useRoute } from 'vue-router'
import { Home, Compass, Users, Bookmark, PlusSquare, UserCircle, Clapperboard } from 'lucide-vue-next'
import { authState, hydrateSession } from './stores/auth'
import { logout } from './api/auth'
import { clearSession } from './stores/auth'
import { getErrorMessage } from './api/http'

const route = useRoute()
onMounted(hydrateSession)
async function signOut() {
  try { await logout() } catch (e) { console.warn(getErrorMessage(e)) }
  clearSession()
}
</script>

<template>
  <div class="app-shell">
    <header class="topbar">
      <RouterLink to="/" class="brand"><span class="brand-mark"><Clapperboard :size="21"/></span>clipstream</RouterLink>
      <div class="top-actions">
        <span v-if="authState.user" class="welcome">Hi, {{ authState.user.name || 'creator' }}</span>
        <RouterLink v-if="!authState.token" to="/signup" class="signup-link">Sign up <span>↗</span></RouterLink>
        <button v-else class="text-button" @click="signOut">Sign out</button>
      </div>
    </header>
    <aside class="sidebar">
      <nav>
        <RouterLink to="/" class="nav-item"><Home :size="19"/> For you</RouterLink>
        <RouterLink to="/discover" class="nav-item"><Compass :size="19"/> Discover</RouterLink>
        <!-- <RouterLink to="/following" class="nav-item"><Users :size="19"/> Following</RouterLink> -->
        <RouterLink to="/saved" class="nav-item"><Bookmark :size="19"/> Saved</RouterLink>
        <RouterLink to="/upload" class="nav-item"><PlusSquare :size="19"/> Upload</RouterLink>
        <RouterLink to="/profile" class="nav-item"><UserCircle :size="19"/> Profile</RouterLink>
      </nav>
      <div class="sidebar-bottom">
        <p>Short videos. Big ideas.</p>
        <small>ClipStream · MSc Cloud App</small>
      </div>
    </aside>
    <main class="main-content" :class="{ 'signup-main': route.path === '/signup' }">
      <RouterView/>
    </main>
    <nav class="mobile-nav">
      <RouterLink to="/"><Home/></RouterLink><RouterLink to="/discover"><Compass/></RouterLink>
      <RouterLink to="/upload"><PlusSquare/></RouterLink><RouterLink to="/saved"><Bookmark/></RouterLink>
      <RouterLink to="/profile"><UserCircle/></RouterLink>
    </nav>
  </div>
</template>
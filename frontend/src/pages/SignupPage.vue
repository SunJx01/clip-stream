<script setup>
import { ref } from 'vue'
import { register } from '../api'
import { setSession } from '../stores/auth'
import { useRouter } from 'vue-router'
import { getErrorMessage } from '../api/http'
const router = useRouter()
const name = ref(''), username = ref(''), email = ref(''), password = ref(''), confirmation = ref('')
const loading = ref(false), error = ref('')
async function submit() {
 error.value = ''
 if (password.value !== confirmation.value) { error.value = 'Passwords do not match.'; return }
 loading.value = true
 try {
  const result = await register({ name: name.value, username: username.value, email: email.value, password: password.value, password_confirmation: confirmation.value })
  setSession(result)
  router.push('/')
 } catch(e) { error.value = getErrorMessage(e) } finally { loading.value = false }
}
</script>
<template><div class="signup-layout"><div class="signup-art"><div class="art-orbit orbit-one"></div><div class="art-orbit orbit-two"></div><span class="eyebrow">JOIN THE MOMENT</span><h1>Your world.<br/><span>In motion.</span></h1><p>Discover creators, share your perspective and find your next favourite thing.</p><div class="art-stat"><strong>01</strong><span>Make your mark</span><strong>02</strong><span>Find your people</span></div></div><form class="signup-card" @submit.prevent="submit"><span class="eyebrow">GET STARTED</span><h2>Create your account</h2><p class="muted">A few details and you're in.</p><label>Full name<input v-model="name" required autocomplete="name" placeholder="Your name"/></label><label>Username<input v-model="username" required autocomplete="username" placeholder="Choose a username"/></label><label>Email address<input v-model="email" required type="email" autocomplete="email" placeholder="you@example.com"/></label><label>Password<input v-model="password" required type="password" minlength="8" autocomplete="new-password" placeholder="At least 8 characters"/></label><label>Confirm password<input v-model="confirmation" required type="password" autocomplete="new-password" placeholder="Enter password again"/></label><p v-if="error" class="inline-error">{{ error }}</p><button class="primary-button full-width" :disabled="loading">{{ loading ? 'Creating account…' : 'Create account' }}</button><small class="signup-note">By creating an account, you agree to use ClipStream responsibly.</small></form></div></template>
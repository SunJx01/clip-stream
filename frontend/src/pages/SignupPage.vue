
<script setup>
import { ref } from 'vue'
import { register, login } from '../api'
import { setSession } from '../stores/auth'
import { useRouter } from 'vue-router'
import { getErrorMessage } from '../api/http'

const router = useRouter()

const isLogin = ref(false)

const name = ref('')
const username = ref('')
const email = ref('')
const password = ref('')
const confirmation = ref('')

const loading = ref(false)
const error = ref('')

function switchMode() {
  isLogin.value = !isLogin.value
  error.value = ''
  password.value = ''
  confirmation.value = ''
}

async function submit() {
  error.value = ''

  if (!email.value || !password.value) {
    error.value = 'Please enter your email and password.'
    return
  }

  if (!isLogin.value && password.value !== confirmation.value) {
    error.value = 'Passwords do not match.'
    return
  }

  loading.value = true

  try {
    let result

    if (isLogin.value) {
      result = await login({
        email: email.value,
        password: password.value
      })
    } else {
      result = await register({
        name: name.value,
        username: username.value,
        email: email.value,
        password: password.value,
        password_confirmation: confirmation.value
      })
    }

    setSession(result)
    router.push('/')
  } catch (e) {
    error.value = getErrorMessage(e)
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="signup-layout">

    <div class="signup-art">
      <div class="art-orbit orbit-one"></div>
      <div class="art-orbit orbit-two"></div>

      <span class="eyebrow">CLIPSTREAM COMMUNITY</span>

      <h1>
        Your world.<br />
        <span>In motion.</span>
      </h1>

      <p>
        Discover creators, share your perspective
        and find your next favourite thing.
      </p>

      <div class="art-stat">
        <strong>01</strong>
        <span>Make your mark</span>
        <strong>02</strong>
        <span>Find your people</span>
      </div>
    </div>

    <form class="signup-card" @submit.prevent="submit">

      <span class="eyebrow">
        {{ isLogin ? 'WELCOME BACK' : 'GET STARTED' }}
      </span>

      <h2>
        {{ isLogin ? 'Sign in to ClipStream' : 'Create your account' }}
      </h2>

      <p class="muted">
        {{
          isLogin
            ? 'Continue where you left off.'
            : 'A few details and you are in.'
        }}
      </p>

      <!-- Registration fields -->
      <template v-if="!isLogin">

        <label>
          Full name
          <input
            v-model="name"
            required
            autocomplete="name"
            placeholder="Your name"
          />
        </label>

        <label>
          Username
          <input
            v-model="username"
            required
            autocomplete="username"
            placeholder="Choose a username"
          />
        </label>

      </template>

      <!-- Shared email field -->
      <label>
        Email address
        <input
          v-model="email"
          required
          type="email"
          autocomplete="email"
          placeholder="you@example.com"
        />
      </label>

      <!-- Shared password field -->
      <label>
        Password
        <input
          v-model="password"
          required
          type="password"
          :minlength="isLogin ? undefined : 8"
          :autocomplete="isLogin ? 'current-password' : 'new-password'"
          placeholder="Enter your password"
        />
      </label>

      <!-- Registration confirmation -->
      <label v-if="!isLogin">
        Confirm password
        <input
          v-model="confirmation"
          required
          type="password"
          autocomplete="new-password"
          placeholder="Enter password again"
        />
      </label>

      <p v-if="error" class="inline-error">
        {{ error }}
      </p>

      <button
        class="primary-button full-width"
        type="submit"
        :disabled="loading"
      >
        {{
          loading
            ? (isLogin ? 'Signing in…' : 'Creating account…')
            : (isLogin ? 'Sign in' : 'Create account')
        }}
      </button>

      <small v-if="!isLogin" class="signup-note">
        By creating an account, you agree to use ClipStream responsibly.
      </small>

      <div class="auth-switch">
        <span class="muted">
          {{ isLogin ? "Don't have an account?" : 'Already have an account?' }}
        </span>

        <button
          type="button"
          class="text-button"
          @click="switchMode"
        >
          {{ isLogin ? 'Create account' : 'Sign in' }}
        </button>
      </div>

    </form>
  </div>
</template>

<style scoped>
.auth-switch {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 6px;
  margin-top: 22px;
  flex-wrap: wrap;
}

.text-button {
  background: none;
  border: none;
  color: #6366f1;
  font-weight: 600;
  cursor: pointer;
  font-size: inherit;
}

.text-button:hover {
  text-decoration: underline;
}
</style>
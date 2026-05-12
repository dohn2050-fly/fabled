<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useStore } from 'vuex'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const router = useRouter()
const store = useStore()

const email = ref('admin@fabledops.test')
const password = ref('password')

async function onSubmit() {
  try {
    await auth.login(email.value, password.value)
    store.dispatch('toast', { type: 'success', message: 'Welcome back!' })
    await router.push({ name: 'dashboard' })
  } catch {
    store.dispatch('toast', { type: 'error', message: auth.error || 'Login failed' })
  }
}
</script>

<template>
  <div class="mx-auto max-w-md">
    <div class="rounded-xl border bg-white p-6 shadow-sm">
      <h1 class="text-lg font-semibold">Sign in</h1>
      <p class="mt-1 text-sm text-slate-600">
        Uses Laravel Sanctum token auth against <code class="rounded bg-slate-100 px-1">/api/auth/login</code>.
      </p>

      <form class="mt-5 space-y-4" @submit.prevent="onSubmit">
        <div>
          <label class="block text-sm font-medium text-slate-700">Email</label>
          <input v-model="email" class="mt-1 w-full rounded-md border-slate-300" type="email" />
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700">Password</label>
          <input v-model="password" class="mt-1 w-full rounded-md border-slate-300" type="password" />
        </div>

        <button
          class="w-full rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 disabled:opacity-60"
          type="submit"
          :disabled="auth.loading"
        >
          {{ auth.loading ? 'Signing in…' : 'Sign in' }}
        </button>
      </form>
    </div>
  </div>
</template>


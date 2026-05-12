<script setup lang="ts">
import { computed } from 'vue'
import { useStore } from 'vuex'
import { useAuthStore } from '@/stores/auth'
import { useRoute, useRouter } from 'vue-router'

const auth = useAuthStore()
const store = useStore()
const route = useRoute()
const router = useRouter()

const isLogin = computed(() => route.name === 'login')
const toasts = computed(() => (store.state as any).toasts as any[])

async function onLogout() {
  await auth.logout()
  await router.push({ name: 'login' })
  store.dispatch('toast', { type: 'info', message: 'Signed out' })
}
</script>

<template>
  <div class="min-h-screen">
    <div v-if="!isLogin" class="border-b bg-white">
      <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
        <div class="flex items-center gap-4">
          <div class="font-semibold">FabledOps</div>
          <nav class="flex items-center gap-3 text-sm text-slate-600">
            <RouterLink class="hover:text-slate-900" to="/">Dashboard</RouterLink>
            <RouterLink class="hover:text-slate-900" to="/customers">Customers</RouterLink>
            <RouterLink class="hover:text-slate-900" to="/shipments">Shipments</RouterLink>
            <RouterLink class="hover:text-slate-900" to="/invoices">Invoices</RouterLink>
            <RouterLink class="hover:text-slate-900" to="/analytics">Analytics</RouterLink>
          </nav>
        </div>
        <div class="flex items-center gap-3">
          <div class="text-sm text-slate-600">{{ auth.user?.email }}</div>
          <button
            class="rounded-md border px-3 py-1.5 text-sm hover:bg-slate-50"
            type="button"
            @click="onLogout"
          >
            Logout
          </button>
        </div>
      </div>
    </div>

    <main class="mx-auto max-w-6xl px-4 py-6">
      <RouterView />
    </main>

    <div class="fixed bottom-4 right-4 space-y-2">
      <div
        v-for="t in toasts"
        :key="t.id"
        class="w-80 rounded-lg border bg-white px-3 py-2 text-sm shadow-sm"
        :class="{
          'border-sky-200': t.type === 'info',
          'border-emerald-200': t.type === 'success',
          'border-rose-200': t.type === 'error',
        }"
      >
        <div class="font-medium capitalize">{{ t.type }}</div>
        <div class="text-slate-700">{{ t.message }}</div>
      </div>
    </div>
  </div>
</template>


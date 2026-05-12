<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { api } from '@/lib/api'

type Overview = {
  shipments_this_month: number
  revenue_ytd_cents: number
  on_time_last_90_days_pct: number
}

const loading = ref(true)
const overview = ref<Overview | null>(null)

function money(cents: number) {
  return new Intl.NumberFormat('en-CA', { style: 'currency', currency: 'CAD' }).format(cents / 100)
}

onMounted(async () => {
  loading.value = true
  const res = await api.get('/analytics/overview')
  overview.value = res.data
  loading.value = false
})
</script>

<template>
  <div>
    <h1 class="text-xl font-semibold">Dashboard</h1>
    <p class="mt-1 text-sm text-slate-600">Quick KPIs backed by aggregated SQL queries.</p>

    <div v-if="loading" class="mt-6 text-sm text-slate-600">Loading…</div>

    <div v-else class="mt-6 grid gap-4 sm:grid-cols-3">
      <div class="rounded-xl border bg-white p-4 shadow-sm">
        <div class="text-sm text-slate-600">Shipments this month</div>
        <div class="mt-2 text-2xl font-semibold">{{ overview?.shipments_this_month ?? 0 }}</div>
      </div>
      <div class="rounded-xl border bg-white p-4 shadow-sm">
        <div class="text-sm text-slate-600">Revenue YTD</div>
        <div class="mt-2 text-2xl font-semibold">{{ money(overview?.revenue_ytd_cents ?? 0) }}</div>
      </div>
      <div class="rounded-xl border bg-white p-4 shadow-sm">
        <div class="text-sm text-slate-600">On-time last 90 days</div>
        <div class="mt-2 text-2xl font-semibold">{{ overview?.on_time_last_90_days_pct ?? 0 }}%</div>
      </div>
    </div>
  </div>
</template>


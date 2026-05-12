<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { api } from '@/lib/api'

type RevenuePoint = { month: string; billed_total_cents: number; paid_total_cents: number }
type RevenueRes = { from: string; to: string; series: RevenuePoint[] }
type OnTimeCustomer = { customer_id: number; customer_name: string; delivered_count: number; on_time_count: number; on_time_pct: number }
type OnTimeRes = { from: string; to: string; on_time_pct: number; worst_10_customers: OnTimeCustomer[] }

const loading = ref(true)
const revenue = ref<RevenueRes | null>(null)
const onTime = ref<OnTimeRes | null>(null)

function money(cents: number) {
  return new Intl.NumberFormat('en-CA', { style: 'currency', currency: 'CAD' }).format(cents / 100)
}

onMounted(async () => {
  loading.value = true
  const [rev, ot] = await Promise.all([api.get('/analytics/revenue', { params: { months: 12 } }), api.get('/analytics/on-time', { params: { days: 90 } })])
  revenue.value = rev.data
  onTime.value = ot.data
  loading.value = false
})
</script>

<template>
  <div>
    <h1 class="text-xl font-semibold">Analytics</h1>
    <p class="mt-1 text-sm text-slate-600">SQL aggregates + joins + group-by (see backend `AnalyticsController`).</p>

    <div v-if="loading" class="mt-6 text-sm text-slate-600">Loading…</div>

    <div v-else class="mt-6 grid gap-6 lg:grid-cols-2">
      <div class="rounded-xl border bg-white p-4 shadow-sm">
        <div class="flex items-baseline justify-between">
          <div class="font-semibold">Revenue (last 12 months)</div>
          <div class="text-xs text-slate-500">{{ revenue?.from }} → {{ revenue?.to }}</div>
        </div>
        <div class="mt-4 overflow-hidden rounded-lg border">
          <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
              <tr>
                <th class="px-3 py-2 font-medium">Month</th>
                <th class="px-3 py-2 text-right font-medium">Billed</th>
                <th class="px-3 py-2 text-right font-medium">Paid</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="p in revenue?.series ?? []" :key="p.month" class="border-t">
                <td class="px-3 py-2">{{ p.month }}</td>
                <td class="px-3 py-2 text-right font-medium">{{ money(p.billed_total_cents) }}</td>
                <td class="px-3 py-2 text-right font-medium">{{ money(p.paid_total_cents) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="rounded-xl border bg-white p-4 shadow-sm">
        <div class="flex items-baseline justify-between">
          <div class="font-semibold">On-time performance</div>
          <div class="text-xs text-slate-500">Last 90 days: {{ onTime?.on_time_pct ?? 0 }}%</div>
        </div>
        <div class="mt-4 text-sm text-slate-700">
          Worst customers (min 3 delivered shipments):
        </div>
        <div class="mt-3 overflow-hidden rounded-lg border">
          <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-slate-600">
              <tr>
                <th class="px-3 py-2 font-medium">Customer</th>
                <th class="px-3 py-2 text-right font-medium">Delivered</th>
                <th class="px-3 py-2 text-right font-medium">On-time</th>
                <th class="px-3 py-2 text-right font-medium">%</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="c in onTime?.worst_10_customers ?? []" :key="c.customer_id" class="border-t">
                <td class="px-3 py-2">{{ c.customer_name }}</td>
                <td class="px-3 py-2 text-right">{{ c.delivered_count }}</td>
                <td class="px-3 py-2 text-right">{{ c.on_time_count }}</td>
                <td class="px-3 py-2 text-right font-medium">{{ c.on_time_pct }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>


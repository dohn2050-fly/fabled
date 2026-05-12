<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { api } from '@/lib/api'

type Shipment = {
  id: number
  reference: string
  status: 'planned' | 'in_transit' | 'delivered' | 'cancelled'
  origin: { city: string; province: string }
  destination: { city: string; province: string }
  scheduled_pickup_at: string | null
  scheduled_dropoff_at: string | null
  delivered_at: string | null
  customer?: { id: number; name: string }
}

const loading = ref(true)
const rows = ref<Shipment[]>([])
const status = ref<'all' | Shipment['status']>('all')

const filtered = computed(() => (status.value === 'all' ? rows.value : rows.value.filter((r) => r.status === status.value)))

async function load() {
  loading.value = true
  const res = await api.get('/shipments', { params: { per_page: 50 } })
  rows.value = res.data.data
  loading.value = false
}

onMounted(load)

function statusPill(s: Shipment['status']) {
  if (s === 'delivered') return 'bg-emerald-50 text-emerald-700 border-emerald-200'
  if (s === 'in_transit') return 'bg-sky-50 text-sky-700 border-sky-200'
  if (s === 'cancelled') return 'bg-rose-50 text-rose-700 border-rose-200'
  return 'bg-slate-50 text-slate-700 border-slate-200'
}
</script>

<template>
  <div>
    <div class="flex items-start justify-between gap-4">
      <div>
        <h1 class="text-xl font-semibold">Shipments</h1>
        <p class="mt-1 text-sm text-slate-600">API filters + relational loads (customer/vehicle).</p>
      </div>
      <div class="flex items-center gap-3">
        <select v-model="status" class="rounded-md border-slate-300">
          <option value="all">All statuses</option>
          <option value="planned">Planned</option>
          <option value="in_transit">In transit</option>
          <option value="delivered">Delivered</option>
          <option value="cancelled">Cancelled</option>
        </select>
        <button class="rounded-md border px-3 py-2 text-sm hover:bg-white" @click="load">Refresh</button>
      </div>
    </div>

    <div v-if="loading" class="mt-6 text-sm text-slate-600">Loading…</div>

    <div v-else class="mt-6 overflow-hidden rounded-xl border bg-white shadow-sm">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-slate-600">
          <tr>
            <th class="px-4 py-3 font-medium">Reference</th>
            <th class="px-4 py-3 font-medium">Customer</th>
            <th class="px-4 py-3 font-medium">Route</th>
            <th class="px-4 py-3 font-medium">Status</th>
            <th class="px-4 py-3 font-medium">Scheduled</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="s in filtered" :key="s.id" class="border-t">
            <td class="px-4 py-3 font-medium text-slate-900">{{ s.reference }}</td>
            <td class="px-4 py-3 text-slate-700">{{ s.customer?.name ?? '—' }}</td>
            <td class="px-4 py-3 text-slate-700">
              {{ s.origin.city }}, {{ s.origin.province }} → {{ s.destination.city }}, {{ s.destination.province }}
            </td>
            <td class="px-4 py-3">
              <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-xs" :class="statusPill(s.status)">
                {{ s.status }}
              </span>
            </td>
            <td class="px-4 py-3 text-slate-700">
              <div>PU: {{ s.scheduled_pickup_at ?? '—' }}</div>
              <div>DO: {{ s.scheduled_dropoff_at ?? '—' }}</div>
            </td>
          </tr>
        </tbody>
      </table>
      <div v-if="filtered.length === 0" class="p-6 text-sm text-slate-600">No shipments match.</div>
    </div>
  </div>
</template>


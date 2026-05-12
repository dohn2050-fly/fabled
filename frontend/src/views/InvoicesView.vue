<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { api } from '@/lib/api'

type Invoice = {
  id: number
  number: string
  issued_on: string
  due_on: string
  status: 'draft' | 'sent' | 'paid' | 'overdue' | 'void'
  total_cents: number
  customer?: { id: number; name: string }
}

const loading = ref(true)
const rows = ref<Invoice[]>([])
const status = ref<'all' | Invoice['status']>('all')

const filtered = computed(() => (status.value === 'all' ? rows.value : rows.value.filter((r) => r.status === status.value)))

function money(cents: number) {
  return new Intl.NumberFormat('en-CA', { style: 'currency', currency: 'CAD' }).format(cents / 100)
}

function pill(s: Invoice['status']) {
  if (s === 'paid') return 'bg-emerald-50 text-emerald-700 border-emerald-200'
  if (s === 'overdue') return 'bg-rose-50 text-rose-700 border-rose-200'
  if (s === 'void') return 'bg-slate-50 text-slate-700 border-slate-200'
  return 'bg-sky-50 text-sky-700 border-sky-200'
}

async function load() {
  loading.value = true
  const res = await api.get('/invoices', { params: { per_page: 50 } })
  rows.value = res.data.data
  loading.value = false
}

onMounted(load)
</script>

<template>
  <div>
    <div class="flex items-start justify-between gap-4">
      <div>
        <h1 class="text-xl font-semibold">Invoices</h1>
        <p class="mt-1 text-sm text-slate-600">Pagination + status filtering + totals.</p>
      </div>
      <div class="flex items-center gap-3">
        <select v-model="status" class="rounded-md border-slate-300">
          <option value="all">All statuses</option>
          <option value="sent">Sent</option>
          <option value="paid">Paid</option>
          <option value="overdue">Overdue</option>
          <option value="void">Void</option>
        </select>
        <button class="rounded-md border px-3 py-2 text-sm hover:bg-white" @click="load">Refresh</button>
      </div>
    </div>

    <div v-if="loading" class="mt-6 text-sm text-slate-600">Loading…</div>

    <div v-else class="mt-6 overflow-hidden rounded-xl border bg-white shadow-sm">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-slate-600">
          <tr>
            <th class="px-4 py-3 font-medium">Number</th>
            <th class="px-4 py-3 font-medium">Customer</th>
            <th class="px-4 py-3 font-medium">Issued</th>
            <th class="px-4 py-3 font-medium">Due</th>
            <th class="px-4 py-3 font-medium">Status</th>
            <th class="px-4 py-3 text-right font-medium">Total</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="i in filtered" :key="i.id" class="border-t">
            <td class="px-4 py-3 font-medium text-slate-900">{{ i.number }}</td>
            <td class="px-4 py-3 text-slate-700">{{ i.customer?.name ?? '—' }}</td>
            <td class="px-4 py-3 text-slate-700">{{ i.issued_on }}</td>
            <td class="px-4 py-3 text-slate-700">{{ i.due_on }}</td>
            <td class="px-4 py-3">
              <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-xs" :class="pill(i.status)">
                {{ i.status }}
              </span>
            </td>
            <td class="px-4 py-3 text-right font-medium">{{ money(i.total_cents) }}</td>
          </tr>
        </tbody>
      </table>
      <div v-if="filtered.length === 0" class="p-6 text-sm text-slate-600">No invoices match.</div>
    </div>
  </div>
</template>


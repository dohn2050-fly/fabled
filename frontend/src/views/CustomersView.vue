<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { api } from '@/lib/api'
import { useStore } from 'vuex'

type Customer = {
  id: number
  name: string
  industry: string | null
  email: string | null
  city: string | null
  province: string | null
  status: 'active' | 'on_hold' | 'inactive'
  shipments_count?: number
  invoices_count?: number
}

const store = useStore()
const loading = ref(true)
const customers = ref<Customer[]>([])
const search = ref('')
const status = ref<'all' | Customer['status']>('all')

const filtered = computed(() => {
  const s = search.value.trim().toLowerCase()
  return customers.value.filter((c) => {
    const statusOk = status.value === 'all' ? true : c.status === status.value
    const searchOk = !s ? true : c.name.toLowerCase().includes(s) || (c.email ?? '').toLowerCase().includes(s)
    return statusOk && searchOk
  })
})

async function load() {
  loading.value = true
  const res = await api.get('/customers', { params: { per_page: 50 } })
  customers.value = res.data.data
  loading.value = false
}

onMounted(load)

function statusBadge(s: Customer['status']) {
  if (s === 'active') return 'bg-emerald-50 text-emerald-700 border-emerald-200'
  if (s === 'on_hold') return 'bg-amber-50 text-amber-700 border-amber-200'
  return 'bg-slate-50 text-slate-700 border-slate-200'
}

async function deleteCustomer(id: number) {
  if (!confirm('Delete customer?')) return
  await api.delete(`/customers/${id}`)
  store.dispatch('toast', { type: 'success', message: 'Customer deleted' })
  await load()
}
</script>

<template>
  <div>
    <div class="flex items-start justify-between gap-4">
      <div>
        <h1 class="text-xl font-semibold">Customers</h1>
        <p class="mt-1 text-sm text-slate-600">CRUD + search + status filtering.</p>
      </div>
    </div>

    <div class="mt-5 flex flex-wrap items-center gap-3">
      <input v-model="search" class="w-72 rounded-md border-slate-300" placeholder="Search name/email…" />
      <select v-model="status" class="rounded-md border-slate-300">
        <option value="all">All</option>
        <option value="active">Active</option>
        <option value="on_hold">On hold</option>
        <option value="inactive">Inactive</option>
      </select>
      <button class="rounded-md border px-3 py-2 text-sm hover:bg-white" type="button" @click="load">
        Refresh
      </button>
    </div>

    <div v-if="loading" class="mt-6 text-sm text-slate-600">Loading…</div>

    <div v-else class="mt-6 overflow-hidden rounded-xl border bg-white shadow-sm">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-slate-600">
          <tr>
            <th class="px-4 py-3 font-medium">Name</th>
            <th class="px-4 py-3 font-medium">Industry</th>
            <th class="px-4 py-3 font-medium">Location</th>
            <th class="px-4 py-3 font-medium">Status</th>
            <th class="px-4 py-3 font-medium">Activity</th>
            <th class="px-4 py-3 font-medium"></th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="c in filtered" :key="c.id" class="border-t">
            <td class="px-4 py-3">
              <div class="font-medium text-slate-900">{{ c.name }}</div>
              <div class="text-slate-600">{{ c.email }}</div>
            </td>
            <td class="px-4 py-3 text-slate-700">{{ c.industry ?? '—' }}</td>
            <td class="px-4 py-3 text-slate-700">{{ c.city ?? '—' }} {{ c.province ?? '' }}</td>
            <td class="px-4 py-3">
              <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-xs" :class="statusBadge(c.status)">
                {{ c.status }}
              </span>
            </td>
            <td class="px-4 py-3 text-slate-700">
              {{ c.shipments_count ?? 0 }} shipments · {{ c.invoices_count ?? 0 }} invoices
            </td>
            <td class="px-4 py-3 text-right">
              <button class="rounded-md border px-2.5 py-1.5 text-xs hover:bg-slate-50" @click="deleteCustomer(c.id)">
                Delete
              </button>
            </td>
          </tr>
        </tbody>
      </table>
      <div v-if="filtered.length === 0" class="p-6 text-sm text-slate-600">No customers match.</div>
    </div>
  </div>
</template>


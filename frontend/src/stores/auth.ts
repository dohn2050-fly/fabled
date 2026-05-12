import { defineStore } from 'pinia'
import { api } from '@/lib/api'

type User = { id: number; name: string; email: string }

export const useAuthStore = defineStore('auth', {
  state: () => ({
    token: '' as string,
    user: null as User | null,
    loading: false as boolean,
    error: '' as string,
  }),
  getters: {
    isAuthed: (s) => Boolean(s.token && s.user),
  },
  actions: {
    restore() {
      const token = localStorage.getItem('auth.token') ?? ''
      const userRaw = localStorage.getItem('auth.user')
      const user = userRaw ? (JSON.parse(userRaw) as User) : null
      this.token = token
      this.user = user
    },
    persist() {
      localStorage.setItem('auth.token', this.token)
      localStorage.setItem('auth.user', JSON.stringify(this.user))
    },
    clear() {
      this.token = ''
      this.user = null
      this.error = ''
      localStorage.removeItem('auth.token')
      localStorage.removeItem('auth.user')
    },
    async login(email: string, password: string) {
      this.loading = true
      this.error = ''
      try {
        const res = await api.post('/auth/login', { email, password, device_name: 'frontend' })
        this.token = res.data.token
        this.user = res.data.user
        this.persist()
      } catch (e: any) {
        this.error = e?.response?.data?.message ?? 'Login failed'
        this.clear()
        throw e
      } finally {
        this.loading = false
      }
    },
    async logout() {
      try {
        await api.post('/auth/logout')
      } finally {
        this.clear()
      }
    },
  },
})


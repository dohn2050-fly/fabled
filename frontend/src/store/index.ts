import { createStore } from 'vuex'

// Small "legacy" Vuex module to demonstrate Vuex experience alongside Pinia.
export const store = createStore({
  state: () => ({
    toasts: [] as Array<{ id: string; type: 'info' | 'success' | 'error'; message: string }>,
  }),
  mutations: {
    pushToast(state, toast: { id: string; type: 'info' | 'success' | 'error'; message: string }) {
      state.toasts.push(toast)
    },
    removeToast(state, id: string) {
      state.toasts = state.toasts.filter((t) => t.id !== id)
    },
    clearToasts(state) {
      state.toasts = []
    },
  },
  actions: {
    toast({ commit }, payload: { type: 'info' | 'success' | 'error'; message: string; ttlMs?: number }) {
      const id = `${Date.now()}-${Math.random().toString(16).slice(2)}`
      commit('pushToast', { id, type: payload.type, message: payload.message })
      const ttl = payload.ttlMs ?? 3500
      window.setTimeout(() => commit('removeToast', id), ttl)
    },
  },
})


import { defineStore } from 'pinia'
import { api } from '../lib/api'
import { http } from '../lib/http'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    loading: false,
    error: null,
  }),

  actions: {
    async fetchMe() {
      try {
        const res = await api.get('/me')
        this.user = res.data.user
      } catch {
        this.user = null
      }
    },

    async login(payload) {
      this.loading = true
      this.error = null
      try {
        await http.get('/sanctum/csrf-cookie')
        const res = await http.post('/login', payload)
        this.user = res.data.user
        await this.fetchMe()
        return true
      } catch (e) {
        this.error = e?.response?.data?.message || 'Login failed'
        return false
      } finally {
        this.loading = false
      }
    },

    async logout() {
      try {
        await http.post('/logout')
      } finally {
        this.user = null
      }
    },
  },
})

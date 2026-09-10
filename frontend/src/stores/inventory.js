import { defineStore } from 'pinia'
import api from '../services/api'

export const useInventoryStore = defineStore('inventory', {
  state: () => ({
    stocks: [],
    logs: [],
    isLoading: false
  }),
  actions: {
    async fetchInventory(params = {}) {
      this.isLoading = true
      try {
        const res = await api.get('/inventory', { params })
        this.stocks = res.data
      } catch (error) {
        console.error('Failed to fetch inventory:', error)
      } finally {
        this.isLoading = false
      }
    },
    async adjustStock(payload) {
      try {
        const res = await api.post('/inventory/adjust', payload)
        return res.data
      } catch (error) {
        throw error
      }
    },
    async fetchLogs(params = {}) {
      this.isLoading = true
      try {
        const res = await api.get('/inventory/logs', { params })
        this.logs = res.data
      } catch (error) {
        console.error('Failed to fetch inventory logs:', error)
      } finally {
        this.isLoading = false
      }
    }
  }
})

import { defineStore } from 'pinia'
import api from '@/services/api'

export const useReportStore = defineStore('report', {
  state: () => ({
    daily: {
      date: '',
      summary: null,
      transactions: []
    },
    financial: {
      dateRange: null,
      summary: null,
      dailyBreakdown: []
    },
    isLoading: false,
    error: null
  }),

  actions: {
    async fetchDaily(date = '', cashierId = '') {
      this.isLoading = true
      this.error = null
      try {
        const params = new URLSearchParams()
        if (date) params.append('date', date)
        if (cashierId) params.append('cashier_id', cashierId)

        const res = await api.get(`/reports/daily?${params.toString()}`)
        this.daily = res.data
      } catch (err) {
        this.error = err.response?.data?.error || 'Gagal memuat laporan harian'
      } finally {
        this.isLoading = false
      }
    },

    async fetchFinancial(dateFrom = '', dateTo = '') {
      this.isLoading = true
      this.error = null
      try {
        const params = new URLSearchParams()
        if (dateFrom) params.append('date_from', dateFrom)
        if (dateTo) params.append('date_to', dateTo)

        const res = await api.get(`/reports/financial?${params.toString()}`)
        this.financial = res.data
      } catch (err) {
        this.error = err.response?.data?.error || 'Gagal memuat laporan keuangan'
      } finally {
        this.isLoading = false
      }
    }
  }
})

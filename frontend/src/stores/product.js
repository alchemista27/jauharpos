import { defineStore } from 'pinia'
import api from '../services/api'

export const useProductStore = defineStore('product', {
  state: () => ({
    products: [],
    categories: [],
    isLoading: false
  }),
  getters: {
    getCategoryName: (state) => (id) => {
      const cat = state.categories.find(c => c.id === id)
      return cat ? cat.name : 'Unknown'
    }
  },
  actions: {
    async fetchCategories() {
      try {
        const res = await api.get('/categories')
        this.categories = res.data
      } catch (error) {
        console.error('Failed to fetch categories:', error)
      }
    },
    async fetchProducts(params = {}) {
      this.isLoading = true
      try {
        const res = await api.get('/products', { params })
        this.products = res.data
      } catch (error) {
        console.error('Failed to fetch products:', error)
      } finally {
        this.isLoading = false
      }
    }
  }
})

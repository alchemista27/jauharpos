import { defineStore } from 'pinia'
import api from '../services/api'

export const useCartStore = defineStore('cart', {
  state: () => ({
    items: [],
    isProcessing: false
  }),
  getters: {
    totalAmount: (state) => {
      return state.items.reduce((sum, item) => sum + item.subtotal, 0)
    },
    itemCount: (state) => {
      return state.items.reduce((sum, item) => sum + item.quantity, 0)
    }
  },
  actions: {
    addItem(product) {
      const existing = this.items.find(i => i.product_id === product.id)
      if (existing) {
        existing.quantity += 1
        existing.subtotal = existing.quantity * existing.price
      } else {
        this.items.push({
          product_id: product.id,
          name: product.name,
          price: Number(product.selling_price),
          quantity: 1,
          subtotal: Number(product.selling_price)
        })
      }
    },
    updateQuantity(productId, quantity) {
      const item = this.items.find(i => i.product_id === productId)
      if (item) {
        if (quantity <= 0) {
          this.removeItem(productId)
        } else {
          item.quantity = quantity
          item.subtotal = quantity * item.price
        }
      }
    },
    removeItem(productId) {
      this.items = this.items.filter(i => i.product_id !== productId)
    },
    clearCart() {
      this.items = []
    },
    async checkout(paymentMethod, amountPaid = null) {
      if (this.items.length === 0) throw new Error('Cart is empty')
      
      this.isProcessing = true
      try {
        const payload = {
          items: this.items,
          payment_method: paymentMethod,
          amount_paid: amountPaid === null ? this.totalAmount : Number(amountPaid)
        }
        const res = await api.post('/transactions', payload)
        this.clearCart()
        return res.data
      } catch (error) {
        throw error
      } finally {
        this.isProcessing = false
      }
    }
  }
})

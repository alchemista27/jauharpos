import { defineStore } from 'pinia'
export const useInventoryStore = defineStore('inventory', { state: () => ({ stocks: [] }) })

<template>
  <aside class="w-sidebar bg-primary text-neutral flex flex-col h-full shadow-lg">
    <div class="h-16 flex items-center justify-center font-display font-bold text-h4 tracking-wider border-b border-secondary">
      JAUHAR POS
    </div>
    <nav class="flex-1 p-4 space-y-2 font-label text-label-md">
      <router-link to="/" class="block px-4 py-3 rounded-md hover:bg-secondary transition-colors">Dashboard</router-link>
      <router-link to="/pos" class="block px-4 py-3 rounded-md hover:bg-secondary transition-colors">POS</router-link>
      <div v-if="authStore.isAdmin">
        <div class="text-label-caps text-secondary px-4 mt-6 mb-2">MANAGEMENT</div>
        <router-link to="/products" class="block px-4 py-3 rounded-md hover:bg-secondary transition-colors">Products</router-link>
        <router-link to="/categories" class="block px-4 py-3 rounded-md hover:bg-secondary transition-colors">Categories</router-link>
        <router-link to="/inventory" class="block px-4 py-3 rounded-md hover:bg-secondary transition-colors">Inventory</router-link>
        
        <div class="text-label-caps text-secondary px-4 mt-6 mb-2">REPORTS</div>
        <router-link to="/reports/daily" class="block px-4 py-3 rounded-md hover:bg-secondary transition-colors">Daily Report</router-link>
        <router-link to="/reports/financial" class="block px-4 py-3 rounded-md hover:bg-secondary transition-colors">Financial Report</router-link>
        
        <div class="text-label-caps text-secondary px-4 mt-6 mb-2">SYSTEM</div>
        <router-link to="/users" class="block px-4 py-3 rounded-md hover:bg-secondary transition-colors">Users</router-link>
      </div>
      <div v-else>
        <div class="text-label-caps text-secondary px-4 mt-6 mb-2">REPORTS</div>
        <router-link to="/reports/daily" class="block px-4 py-3 rounded-md hover:bg-secondary transition-colors">My Daily Report</router-link>
      </div>
    </nav>
  </aside>
</template>
<script setup>
import { useAuthStore } from '@/stores/auth'
const authStore = useAuthStore()
</script>

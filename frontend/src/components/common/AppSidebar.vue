<template>
  <aside class="w-sidebar bg-primary text-neutral flex flex-col h-full shadow-sm z-20">
    <div class="h-16 flex items-center justify-center border-b border-secondary/30">
      <h1 class="font-display text-h3 font-bold tracking-wide">Jauhar<span class="text-tertiary">POS</span></h1>
    </div>
    
    <nav class="flex-1 overflow-y-auto py-4 space-y-1 font-label">
      <router-link to="/" class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors" active-class="bg-secondary/40 border-r-4 border-tertiary">
        <span class="material-icons-outlined mr-3 text-[20px]">dashboard</span> Dashboard
      </router-link>
      <router-link to="/pos" class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors" active-class="bg-secondary/40 border-r-4 border-tertiary">
        <span class="material-icons-outlined mr-3 text-[20px]">point_of_sale</span> POS Kasir
      </router-link>
      <router-link to="/deliveries" class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors" active-class="bg-secondary/40 border-r-4 border-tertiary">
        <span class="material-icons-outlined mr-3 text-[20px]">local_shipping</span> Tracking Delivery
      </router-link>
      
      <div v-if="authStore.isAdmin" class="mt-6 mb-2">
        <div class="px-6 mb-2 text-label-caps text-secondary uppercase tracking-wider">Management</div>
        <router-link to="/products" class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors" active-class="bg-secondary/40 border-r-4 border-tertiary">
          <span class="material-icons-outlined mr-3 text-[20px]">inventory_2</span> Products
        </router-link>
        <router-link to="/categories" class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors" active-class="bg-secondary/40 border-r-4 border-tertiary">
          <span class="material-icons-outlined mr-3 text-[20px]">category</span> Categories
        </router-link>
        <router-link to="/inventory" class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors" active-class="bg-secondary/40 border-r-4 border-tertiary">
          <span class="material-icons-outlined mr-3 text-[20px]">warehouse</span> Inventory
        </router-link>
        <router-link to="/transactions" class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors" active-class="bg-secondary/40 border-r-4 border-tertiary">
          <span class="material-icons-outlined mr-3 text-[20px]">receipt_long</span> Riwayat Penjualan
        </router-link>
        
        <div class="px-6 mt-6 mb-2 text-label-caps text-secondary uppercase tracking-wider">Reports</div>
        <router-link to="/reports/daily" class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors" active-class="bg-secondary/40 border-r-4 border-tertiary">
          <span class="material-icons-outlined mr-3 text-[20px]">analytics</span> Laporan Harian
        </router-link>
        <router-link to="/reports/financial" class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors" active-class="bg-secondary/40 border-r-4 border-tertiary">
          <span class="material-icons-outlined mr-3 text-[20px]">account_balance</span> Laporan Keuangan
        </router-link>

        <div class="px-6 mt-6 mb-2 text-label-caps text-secondary uppercase tracking-wider">System</div>
        <router-link to="/users" class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors" active-class="bg-secondary/40 border-r-4 border-tertiary">
          <span class="material-icons-outlined mr-3 text-[20px]">people</span> Users
        </router-link>
      </div>
      
      <div v-else class="mt-6 mb-2">
        <div class="px-6 mt-6 mb-2 text-label-caps text-secondary uppercase tracking-wider">Reports</div>
        <router-link to="/reports/daily" class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors" active-class="bg-secondary/40 border-r-4 border-tertiary">
          <span class="material-icons-outlined mr-3 text-[20px]">analytics</span> Laporan Harian
        </router-link>
      </div>
    </nav>
    
    <div class="p-4 border-t border-secondary/30 text-center">
      <div class="text-label-caps text-secondary mb-1">Logged in as</div>
      <div class="font-body text-body-sm font-bold truncate mb-3">{{ authStore.user?.full_name }}</div>
      <button @click="logout" class="w-full bg-secondary/20 hover:bg-red-500/80 py-2 rounded-sm text-label-caps transition-colors">
        LOGOUT
      </button>
    </div>
  </aside>
</template>

<script setup>
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'

const authStore = useAuthStore()
const router = useRouter()

const logout = () => {
  authStore.logout()
  router.push('/login')
}
</script>

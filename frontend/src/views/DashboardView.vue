<template>
  <div class="space-y-6">
    <div class="flex justify-between items-center">
      <h2 class="font-display font-bold text-h3 text-primary">Dashboard Admin</h2>
    </div>

    <!-- Analytics Widget -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Top Selling Menus -->
      <div class="bg-surface rounded-md border border-border p-6 shadow-sm">
        <div class="flex justify-between items-center mb-4">
          <h3 class="font-display font-bold text-h4 text-primary">Analisa Menu Paling Laku</h3>
          <span class="text-xs font-label text-secondary bg-neutral px-2 py-1 rounded-sm">31 Hari Terakhir</span>
        </div>
        
        <div v-if="isLoading" class="flex justify-center py-10">
          <span class="material-icons-outlined animate-spin text-tertiary text-4xl">refresh</span>
        </div>
        <div v-else-if="topMenus.length === 0" class="text-center py-10 text-secondary font-body text-sm">
          Belum ada data penjualan.
        </div>
        <div v-else class="space-y-3">
          <div v-for="(item, index) in topMenus" :key="index" class="flex items-center justify-between p-3 bg-neutral/50 rounded-sm">
            <div class="flex items-center space-x-3">
              <div class="w-8 h-8 flex items-center justify-center rounded-full bg-primary text-on-tertiary font-label text-sm font-bold">
                {{ index + 1 }}
              </div>
              <div>
                <div class="font-body font-medium text-primary">{{ item.product_name }}</div>
                <div class="font-label text-xs text-secondary">Terjual: {{ item.total_sold }} porsi</div>
              </div>
            </div>
            <div class="font-display font-bold text-tertiary">
              Rp {{ Number(item.total_revenue).toLocaleString('id-ID') }}
            </div>
          </div>
        </div>
      </div>
      
      <!-- Quick Actions -->
      <div class="bg-surface rounded-md border border-border p-6 shadow-sm">
        <h3 class="font-display font-bold text-h4 text-primary mb-4">Aksi Cepat</h3>
        <div class="grid grid-cols-2 gap-4">
          <router-link to="/pos" class="flex flex-col items-center justify-center p-6 bg-neutral rounded-sm hover:bg-tertiary hover:text-white transition-colors text-primary border border-border group cursor-pointer">
            <span class="material-icons-outlined text-4xl mb-2 group-hover:scale-110 transition-transform">point_of_sale</span>
            <span class="font-label font-bold text-sm">Buka Kasir</span>
          </router-link>
          <router-link to="/products" class="flex flex-col items-center justify-center p-6 bg-neutral rounded-sm hover:bg-tertiary hover:text-white transition-colors text-primary border border-border group cursor-pointer">
            <span class="material-icons-outlined text-4xl mb-2 group-hover:scale-110 transition-transform">inventory_2</span>
            <span class="font-label font-bold text-sm">Kelola Produk</span>
          </router-link>
          <router-link to="/reports/daily" class="flex flex-col items-center justify-center p-6 bg-neutral rounded-sm hover:bg-tertiary hover:text-white transition-colors text-primary border border-border group cursor-pointer">
            <span class="material-icons-outlined text-4xl mb-2 group-hover:scale-110 transition-transform">analytics</span>
            <span class="font-label font-bold text-sm">Laporan Harian</span>
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/services/api'

const topMenus = ref([])
const isLoading = ref(false)

const fetchTopMenus = async () => {
  isLoading.value = true
  try {
    const res = await api.get('/analytics/top-menus')
    topMenus.value = res.data
  } catch (error) {
    console.error('Failed to fetch top menus', error)
  } finally {
    isLoading.value = false
  }
}

onMounted(() => {
  fetchTopMenus()
})
</script>

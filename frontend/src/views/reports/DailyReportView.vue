<template>
  <div class="space-y-6">
    <div class="flex flex-col md:flex-row md:justify-between md:items-end gap-4">
      <div>
        <h2 class="font-display font-bold text-xl sm:text-h3 text-primary">Laporan Harian Kasir</h2>
        <p class="font-body text-secondary text-sm">Menampilkan ringkasan pendapatan dan transaksi per hari.</p>
      </div>

      <div class="flex flex-col sm:flex-row gap-3">
        <div v-if="authStore.isAdmin">
          <label class="block font-label text-label-caps text-secondary mb-1">Pilih Kasir</label>
          <select v-model="selectedCashier" @change="fetchData" class="w-full sm:w-auto bg-surface text-primary border border-border rounded-sm px-3 py-2 outline-none focus:border-tertiary font-body text-sm">
            <option value="">Semua Kasir</option>
            <option v-for="user in users" :key="user.id" :value="user.id">{{ user.full_name }}</option>
          </select>
        </div>
        <div>
          <label class="block font-label text-label-caps text-secondary mb-1">Pilih Tanggal</label>
          <input type="date" v-model="selectedDate" @change="fetchData" class="w-full sm:w-auto bg-surface text-primary border border-border rounded-sm px-3 py-2 outline-none focus:border-tertiary font-body text-sm">
        </div>
      </div>
    </div>

    <div v-if="reportStore.isLoading" class="flex justify-center py-10">
      <span class="material-icons-outlined animate-spin text-tertiary text-4xl">refresh</span>
    </div>
    <div v-else-if="reportStore.error" class="bg-red-50 text-red-600 p-4 border border-red-200 rounded-sm font-body">
      {{ reportStore.error }}
    </div>
    <div v-else-if="reportStore.daily.summary">
      <!-- Summary Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
        <div class="bg-surface rounded-sm border border-border p-4">
          <div class="font-label text-label-caps text-secondary mb-1">TRANSAKSI SUKSES</div>
          <div class="font-display font-bold text-xl sm:text-2xl text-primary tabular-nums">{{ reportStore.daily.summary.total_transactions }}</div>
          <div class="text-xs text-secondary mt-1">
            <span v-if="reportStore.daily.summary.voided_count > 0" class="text-red-500 font-medium">
              +{{ reportStore.daily.summary.voided_count }} Dibatalkan (Void)
            </span>
            <span v-else>Tidak ada pembatalan</span>
          </div>
        </div>
        <div class="bg-surface rounded-sm border border-border p-4">
          <div class="font-label text-label-caps text-secondary mb-1">PENDAPATAN KOTOR</div>
          <div class="font-display font-bold text-xl sm:text-2xl text-primary tabular-nums break-words">Rp {{ Number(reportStore.daily.summary.gross_revenue).toLocaleString('id-ID') }}</div>
        </div>
        <div v-if="authStore.isAdmin" class="bg-surface rounded-sm border border-border p-4">
          <div class="font-label text-label-caps text-secondary mb-1">TOTAL HPP (MODAL)</div>
          <div class="font-display font-bold text-xl sm:text-2xl text-primary tabular-nums break-words">Rp {{ Number(reportStore.daily.summary.total_cogs).toLocaleString('id-ID') }}</div>
        </div>
        <div v-if="authStore.isAdmin" class="rounded-sm border p-4 bg-tertiary/5 border-tertiary/20">
          <div class="font-label text-label-caps mb-1 text-tertiary">KEUNTUNGAN KOTOR</div>
          <div class="font-display font-bold text-xl sm:text-2xl text-tertiary tabular-nums break-words">Rp {{ Number(reportStore.daily.summary.gross_profit).toLocaleString('id-ID') }}</div>
        </div>
      </div>

      <!-- Transaction Table -->
      <div class="bg-surface border border-border rounded-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-border bg-neutral">
          <h3 class="font-label font-bold text-sm text-primary">Daftar Transaksi ({{ reportStore.daily.date }})</h3>
        </div>
        <DataTable :columns="columns" :data="reportStore.daily.transactions">
          <template #created_at="{ item }">
            {{ new Date(item.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) }}
          </template>
          <template #invoice_number="{ item }">
            <span class="font-label font-bold" :class="item.status === 'voided' ? 'text-secondary line-through' : 'text-primary'">
              {{ item.invoice_number }}
            </span>
          </template>
          <template #total_amount="{ item }">
            <span class="font-bold" :class="item.status === 'voided' ? 'text-secondary line-through' : 'text-green-700'">
              Rp {{ Number(item.total_amount).toLocaleString('id-ID') }}
            </span>
          </template>
          <template #payment_method="{ item }">
            <span class="uppercase text-xs font-label">{{ item.payment_method }}</span>
          </template>
          <template #status="{ item }">
            <span v-if="item.status === 'completed'" class="text-green-600 text-xs font-bold uppercase">Sukses</span>
            <span v-else class="text-red-500 text-xs font-bold uppercase">Void</span>
          </template>
        </DataTable>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useReportStore } from '@/stores/report'
import { useAuthStore } from '@/stores/auth'
import api from '@/services/api'
import DataTable from '@/components/common/DataTable.vue'

const reportStore = useReportStore()
const authStore = useAuthStore()

const today = new Date().toISOString().split('T')[0]
const selectedDate = ref(today)
const selectedCashier = ref('')
const users = ref([])

const columns = [
  { key: 'created_at', label: 'Waktu' },
  { key: 'invoice_number', label: 'No. Invoice' },
  { key: 'cashier_name', label: 'Kasir' },
  { key: 'payment_method', label: 'Pembayaran' },
  { key: 'total_amount', label: 'Total (Rp)' },
  { key: 'status', label: 'Status' }
]

const fetchUsers = async () => {
  if (!authStore.isAdmin) return
  try {
    const res = await api.get('/users')
    users.value = res.data
  } catch (error) {
    console.error('Failed to fetch users', error)
  }
}

const fetchData = () => {
  reportStore.fetchDaily(selectedDate.value, selectedCashier.value)
}

onMounted(() => {
  fetchUsers()
  fetchData()
})
</script>

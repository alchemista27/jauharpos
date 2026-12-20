<template>
  <div class="space-y-6">
    <div class="flex flex-col md:flex-row md:justify-between md:items-end gap-4">
      <div>
        <h2 class="font-display font-bold text-xl sm:text-h3 text-primary">Laporan Keuangan</h2>
        <p class="font-body text-secondary text-sm">Agregasi pendapatan, HPP, dan laba dalam rentang waktu.</p>
      </div>

      <div class="flex flex-col sm:flex-row gap-3">
        <div>
          <label class="block font-label text-label-caps text-secondary mb-1">Dari Tanggal</label>
          <input type="date" v-model="dateFrom" @change="fetchData" class="w-full sm:w-auto bg-surface text-primary border border-border rounded-sm px-3 py-2 outline-none focus:border-tertiary font-body text-sm">
        </div>
        <div>
          <label class="block font-label text-label-caps text-secondary mb-1">Sampai Tanggal</label>
          <input type="date" v-model="dateTo" @change="fetchData" class="w-full sm:w-auto bg-surface text-primary border border-border rounded-sm px-3 py-2 outline-none focus:border-tertiary font-body text-sm">
        </div>
      </div>
    </div>

    <div v-if="reportStore.isLoading" class="flex justify-center py-10">
      <span class="material-icons-outlined animate-spin text-tertiary text-4xl">refresh</span>
    </div>
    <div v-else-if="reportStore.error" class="bg-red-50 text-red-600 p-4 border border-red-200 rounded-sm font-body">
      {{ reportStore.error }}
    </div>
    <div v-else-if="reportStore.financial.summary">
      <!-- Summary Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
        <div class="bg-surface rounded-sm border border-border p-4">
          <div class="font-label text-label-caps text-secondary mb-1">PENDAPATAN KOTOR</div>
          <div class="font-display font-bold text-xl sm:text-2xl text-primary tabular-nums break-words">Rp {{ Number(reportStore.financial.summary.revenue).toLocaleString('id-ID') }}</div>
          <div class="text-xs text-secondary mt-1">Dari {{ reportStore.financial.summary.total_transactions }} transaksi</div>
        </div>
        <div class="bg-surface rounded-sm border border-border p-4">
          <div class="font-label text-label-caps text-secondary mb-1">TOTAL HPP (MODAL)</div>
          <div class="font-display font-bold text-xl sm:text-2xl text-primary tabular-nums break-words">Rp {{ Number(reportStore.financial.summary.cogs).toLocaleString('id-ID') }}</div>
        </div>
        <div class="rounded-sm border p-4 bg-tertiary/5 border-tertiary/20">
          <div class="font-label text-label-caps mb-1 text-tertiary">KEUNTUNGAN (LABA)</div>
          <div class="font-display font-bold text-xl sm:text-2xl text-tertiary tabular-nums break-words">Rp {{ Number(reportStore.financial.summary.profit).toLocaleString('id-ID') }}</div>
        </div>
        <div class="bg-surface rounded-sm border border-border p-4">
          <div class="font-label text-label-caps text-secondary mb-1">PROFIT MARGIN</div>
          <div class="font-display font-bold text-xl sm:text-2xl text-primary tabular-nums">{{ reportStore.financial.summary.margin_percentage }}%</div>
        </div>
      </div>

      <!-- Daily Breakdown Table -->
      <div class="bg-surface border border-border rounded-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-border bg-neutral">
          <h3 class="font-label font-bold text-sm text-primary">Rekapitulasi Harian</h3>
        </div>
        <DataTable :columns="columns" :data="reportStore.financial.dailyBreakdown">
          <template #date="{ item }">
            <span class="font-bold">{{ item.date }}</span>
          </template>
          <template #revenue="{ item }">
            Rp {{ Number(item.revenue).toLocaleString('id-ID') }}
          </template>
          <template #cogs="{ item }">
            Rp {{ Number(item.cogs).toLocaleString('id-ID') }}
          </template>
          <template #profit="{ item }">
            <span class="font-bold text-green-700">Rp {{ Number(item.profit).toLocaleString('id-ID') }}</span>
          </template>
        </DataTable>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useReportStore } from '@/stores/report'
import DataTable from '@/components/common/DataTable.vue'

const reportStore = useReportStore()

const now = new Date()
const firstDay = new Date(now.getFullYear(), now.getMonth(), 1).toISOString().split('T')[0]
const lastDay = new Date(now.getFullYear(), now.getMonth() + 1, 0).toISOString().split('T')[0]

const dateFrom = ref(firstDay)
const dateTo = ref(lastDay)

const columns = [
  { key: 'date', label: 'Tanggal' },
  { key: 'transaction_count', label: 'Jml. Transaksi' },
  { key: 'revenue', label: 'Pendapatan' },
  { key: 'cogs', label: 'HPP' },
  { key: 'profit', label: 'Keuntungan' }
]

const fetchData = () => {
  reportStore.fetchFinancial(dateFrom.value, dateTo.value)
}

onMounted(() => {
  fetchData()
})
</script>

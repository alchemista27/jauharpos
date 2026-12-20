<template>
  <div class="space-y-6">
    <div class="flex flex-wrap justify-between items-center gap-3">
      <h2 class="font-display font-bold text-xl sm:text-h3 text-primary">Riwayat Penjualan (31 Hari)</h2>
      <button @click="fetchTransactions" class="text-tertiary hover:underline text-sm flex items-center font-label shrink-0">
        <span class="material-icons-outlined text-[16px] mr-1">refresh</span> Refresh
      </button>
    </div>

    <div v-if="isLoading" class="flex justify-center py-10">
      <span class="material-icons-outlined animate-spin text-tertiary text-4xl">refresh</span>
    </div>
    <div v-else-if="transactions.length === 0" class="text-center py-10 text-secondary font-body">
      Belum ada transaksi dalam 31 hari terakhir.
    </div>
    <DataTable v-else :columns="columns" :data="transactions">
      <template #created_at="{ item }">
        {{ new Date(item.created_at).toLocaleString('id-ID') }}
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
        <span class="px-2 py-1 text-xs rounded-sm bg-neutral border border-border uppercase font-label">
          {{ item.payment_method }}
        </span>
      </template>
      <template #status="{ item }">
        <span v-if="item.status === 'completed'" class="px-2 py-1 text-xs rounded-sm bg-green-100 text-green-800 font-label font-bold">
          Sukses
        </span>
        <span v-else-if="item.status === 'voided'" class="px-2 py-1 text-xs rounded-sm bg-red-100 text-red-800 font-label font-bold">
          Dibatalkan
        </span>
      </template>
      <template #actions="{ item }">
        <div class="flex items-center gap-3 whitespace-nowrap">
          <button @click="openReceipt(item.invoice_number)" class="text-tertiary hover:text-primary transition-colors text-sm font-label flex items-center py-1" title="Cetak Struk">
            <span class="material-icons-outlined text-[18px] mr-1">receipt</span> Cetak
          </button>
          <button v-if="authStore.isAdmin && item.status === 'completed'" @click="confirmVoid(item)" class="text-red-500 hover:text-red-700 transition-colors text-sm font-label flex items-center py-1" title="Batalkan Transaksi">
            <span class="material-icons-outlined text-[18px] mr-1">cancel</span> Void
          </button>
        </div>
      </template>
    </DataTable>

    <ReceiptModal 
      :isOpen="isReceiptOpen" 
      :invoiceNumber="selectedInvoice" 
      @close="isReceiptOpen = false" 
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/services/api'
import { useAuthStore } from '@/stores/auth'
import DataTable from '@/components/common/DataTable.vue'
import ReceiptModal from '@/components/pos/ReceiptModal.vue'

const authStore = useAuthStore()
const transactions = ref([])
const isLoading = ref(false)

const isReceiptOpen = ref(false)
const selectedInvoice = ref('')

const columns = [
  { key: 'created_at', label: 'Waktu' },
  { key: 'invoice_number', label: 'No. Invoice' },
  { key: 'cashier_name', label: 'Kasir' },
  { key: 'payment_method', label: 'Pembayaran' },
  { key: 'total_amount', label: 'Total' },
  { key: 'status', label: 'Status' },
  { key: 'actions', label: 'Aksi' }
]

const fetchTransactions = async () => {
  isLoading.value = true
  try {
    const res = await api.get('/transactions')
    transactions.value = res.data
  } catch (error) {
    console.error('Failed to fetch transactions', error)
  } finally {
    isLoading.value = false
  }
}

const openReceipt = (invoice) => {
  selectedInvoice.value = invoice
  isReceiptOpen.value = true
}

const confirmVoid = async (transaction) => {
  if (confirm(`PERINGATAN!\n\nApakah Anda yakin ingin membatalkan (VOID) transaksi ${transaction.invoice_number}?\n\nStok barang akan otomatis dikembalikan. Aksi ini tidak dapat dibatalkan.`)) {
    try {
      await api.put(`/transactions/${transaction.id}/void`)
      alert('Transaksi berhasil dibatalkan.')
      fetchTransactions()
    } catch (error) {
      alert(error.response?.data?.error || 'Gagal membatalkan transaksi.')
    }
  }
}

onMounted(() => {
  fetchTransactions()
})
</script>

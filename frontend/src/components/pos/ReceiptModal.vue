<template>
  <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-primary/50 print:bg-white print:static print:inset-auto print:block print:w-full print:p-0">
    <div class="bg-surface w-full max-w-sm max-h-[90dvh] overflow-y-auto p-4 sm:p-6 rounded-md relative shadow-lg print:shadow-none print:rounded-none print:max-w-none print:h-auto print:p-0">
      
      <!-- Action Buttons (Hidden on Print) -->
      <div class="flex justify-between items-center mb-6 print:hidden">
        <h3 class="font-display font-bold text-h4 text-primary">Struk Transaksi</h3>
        <div class="flex space-x-2">
          <button @click="printReceipt" class="p-2 bg-neutral text-primary hover:bg-border rounded-sm transition-colors">
            <span class="material-icons-outlined text-[20px]">print</span>
          </button>
          <button @click="$emit('close')" class="p-2 text-secondary hover:text-primary transition-colors">
            <span class="material-icons-outlined text-[20px]">close</span>
          </button>
        </div>
      </div>

      <!-- Receipt Content -->
      <div v-if="isLoading" class="text-center py-10 text-secondary print:hidden">
        Loading...
      </div>
      <div v-else-if="transaction" class="font-body text-body-sm text-primary" id="printable-receipt">
        <div class="text-center mb-6">
          <h2 class="font-display font-bold text-xl uppercase tracking-widest mb-1">JAUHAR POS</h2>
          <p class="text-xs">Jl. Contoh Alamat No. 123</p>
          <p class="text-xs">Telp: 0812-3456-7890</p>
        </div>

        <div class="border-t border-b border-primary border-dashed py-2 mb-4 text-xs font-label">
          <div class="flex justify-between">
            <span>No: {{ transaction.invoice_number }}</span>
            <span>{{ formatDate(transaction.created_at) }}</span>
          </div>
          <div class="flex justify-between mt-1">
            <span>Kasir: {{ transaction.cashier_name || '-' }}</span>
            <span v-if="transaction.status === 'voided'" class="font-bold text-red-600 uppercase">** VOID **</span>
          </div>
        </div>

        <div class="space-y-3 mb-4">
          <div v-for="item in transaction.items" :key="item.id" class="text-sm">
            <div class="font-medium">{{ item.product_name }}</div>
            <div class="flex justify-between text-xs mt-1">
              <span>{{ item.quantity }} x {{ Number(item.unit_price).toLocaleString('id-ID') }}</span>
              <span class="font-bold">{{ Number(item.subtotal).toLocaleString('id-ID') }}</span>
            </div>
          </div>
        </div>

        <div class="border-t border-primary border-dashed pt-2 space-y-1 text-sm">
          <div class="flex justify-between font-bold text-base mt-2">
            <span>TOTAL</span>
            <span>Rp {{ Number(transaction.total_amount).toLocaleString('id-ID') }}</span>
          </div>
          <div class="flex justify-between text-xs mt-2">
            <span class="uppercase">{{ transaction.payment_method }}</span>
            <span>Rp {{ Number(transaction.amount_paid || transaction.total_amount).toLocaleString('id-ID') }}</span>
          </div>
          <div v-if="Number(transaction.change_due) > 0" class="flex justify-between text-xs">
            <span>KEMBALIAN</span>
            <span>Rp {{ Number(transaction.change_due).toLocaleString('id-ID') }}</span>
          </div>
        </div>

        <div class="text-center mt-8 text-xs font-label">
          <p>Terima kasih atas kunjungan Anda!</p>
          <p class="mt-1 text-[10px]">Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</p>
        </div>
      </div>
      <div v-else class="text-center py-10 text-red-500 font-label print:hidden">
        Gagal memuat detail transaksi.
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import api from '@/services/api'

const props = defineProps({
  isOpen: Boolean,
  invoiceNumber: String
})
const emit = defineEmits(['close'])

const transaction = ref(null)
const isLoading = ref(false)

const fetchTransaction = async () => {
  if (!props.invoiceNumber) return
  
  isLoading.value = true
  try {
    const res = await api.get(`/transactions/${props.invoiceNumber}`)
    transaction.value = res.data
  } catch (error) {
    console.error('Failed to fetch transaction details:', error)
    transaction.value = null
  } finally {
    isLoading.value = false
  }
}

const formatDate = (dateStr) => {
  const d = new Date(dateStr)
  return d.toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' }) + ' ' + 
         d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
}

const printReceipt = () => {
  window.print()
}

watch(() => props.isOpen, (newVal) => {
  if (newVal) {
    fetchTransaction()
  } else {
    transaction.value = null
  }
})
</script>

<style>
@media print {
  body * {
    visibility: hidden;
  }
  #printable-receipt, #printable-receipt * {
    visibility: visible;
  }
  #printable-receipt {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    margin: 0;
    padding: 0;
  }
  /* Optimization for 58mm/80mm thermal printers */
  @page {
    margin: 0;
  }
}
</style>

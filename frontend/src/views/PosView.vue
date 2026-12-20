<template>
  <div class="h-[calc(100vh-8rem)] flex space-x-6">
    <!-- Left: Product Selection -->
    <div class="flex-1 flex flex-col bg-surface rounded-md border border-border shadow-sm overflow-hidden">
      <!-- Search -->
      <div class="p-4 border-b border-border">
        <input v-model="searchQuery" @input="debounceSearch" type="text" placeholder="Cari Nama Produk atau SKU..." class="w-full bg-neutral text-primary border border-border rounded-sm px-4 py-3 outline-none focus:border-tertiary text-body-md font-body">
      </div>

      <!-- Product Grid -->
      <div class="flex-1 overflow-y-auto p-4 bg-neutral/30">
        <div v-if="productStore.isLoading" class="flex justify-center py-10">
          <span class="material-icons-outlined animate-spin text-tertiary text-4xl">refresh</span>
        </div>
        <div v-else-if="productStore.products.length === 0" class="text-center py-10 text-secondary font-body">
          Tidak ada produk yang ditemukan.
        </div>
        <div v-else class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
          <div 
            v-for="product in productStore.products" 
            :key="product.id"
            @click="addToCart(product)"
            class="bg-surface border border-border rounded-md p-4 cursor-pointer hover:border-tertiary hover:shadow-md transition-all flex flex-col justify-between min-h-[120px]"
          >
            <div>
              <div class="font-label text-label-caps text-secondary mb-1">{{ product.sku }}</div>
              <div class="font-body text-body-md font-medium text-primary line-clamp-2">{{ product.name }}</div>
            </div>
            <div class="mt-4 flex justify-between items-end">
              <div class="font-display text-lg font-bold text-tertiary">
                Rp {{ Number(product.selling_price).toLocaleString('id-ID') }}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Right: Cart -->
    <div class="w-96 flex flex-col bg-surface rounded-md border border-border shadow-sm overflow-hidden">
      <div class="p-4 border-b border-border flex justify-between items-center bg-primary text-on-tertiary">
        <h3 class="font-display font-bold text-h4">Keranjang</h3>
        <span class="bg-tertiary text-on-tertiary rounded-full px-2 py-1 text-xs font-bold">{{ cartStore.itemCount }} item</span>
      </div>

      <!-- Cart Items -->
      <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-neutral/10">
        <div v-if="cartStore.items.length === 0" class="text-center py-10 text-secondary font-body text-sm">
          Keranjang belanja masih kosong.
        </div>
        <div v-else v-for="item in cartStore.items" :key="item.product_id" class="flex flex-col border-b border-border pb-3">
          <div class="flex justify-between items-start mb-2">
            <div class="font-body text-body-md font-medium text-primary">{{ item.name }}</div>
            <button @click="cartStore.removeItem(item.product_id)" class="text-secondary hover:text-red-500">
              <span class="material-icons-outlined text-[18px]">close</span>
            </button>
          </div>
          <div class="flex justify-between items-center">
            <div class="font-display font-bold text-primary">Rp {{ item.price.toLocaleString('id-ID') }}</div>
            <div class="flex items-center space-x-2">
              <button @click="cartStore.updateQuantity(item.product_id, item.quantity - 1)" class="w-7 h-7 bg-neutral border border-border rounded-sm flex items-center justify-center hover:bg-border text-primary">-</button>
              <span class="w-8 text-center font-body text-sm">{{ item.quantity }}</span>
              <button @click="cartStore.updateQuantity(item.product_id, item.quantity + 1)" class="w-7 h-7 bg-neutral border border-border rounded-sm flex items-center justify-center hover:bg-border text-primary">+</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Cart Footer -->
      <div class="p-4 border-t border-border bg-surface">
        <div class="flex justify-between items-center mb-4">
          <span class="font-body text-body-lg text-secondary">Total</span>
          <span class="font-display text-h3 font-bold text-primary">Rp {{ cartStore.totalAmount.toLocaleString('id-ID') }}</span>
        </div>
        <button 
          @click="openPaymentModal"
          :disabled="cartStore.items.length === 0"
          class="w-full bg-tertiary text-on-tertiary py-3 rounded-md font-label text-label-md hover:brightness-90 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
        >
          Bayar Sekarang
        </button>
      </div>
    </div>

    <!-- Payment Modal -->
    <Modal :isOpen="isPaymentModalOpen" title="Pembayaran" @close="isPaymentModalOpen = false">
      <div class="mb-6 text-center">
        <div class="font-body text-secondary mb-1">Total Tagihan</div>
        <div class="font-display text-h2 font-bold text-primary">Rp {{ cartStore.totalAmount.toLocaleString('id-ID') }}</div>
      </div>
      
      <div class="space-y-4">
        <div>
          <label class="block font-label text-label-md text-primary mb-2">Metode Pembayaran</label>
          <div class="grid grid-cols-3 gap-3">
            <button 
              @click="paymentMethod = 'cash'" 
              class="py-2 px-3 border rounded-sm font-label text-sm transition-all"
              :class="paymentMethod === 'cash' ? 'border-tertiary bg-tertiary/10 text-tertiary' : 'border-border text-secondary'"
            >Tunai</button>
            <button 
              @click="paymentMethod = 'qris'" 
              class="py-2 px-3 border rounded-sm font-label text-sm transition-all"
              :class="paymentMethod === 'qris' ? 'border-tertiary bg-tertiary/10 text-tertiary' : 'border-border text-secondary'"
            >QRIS</button>
            <button 
              @click="paymentMethod = 'card'" 
              class="py-2 px-3 border rounded-sm font-label text-sm transition-all"
              :class="paymentMethod === 'card' ? 'border-tertiary bg-tertiary/10 text-tertiary' : 'border-border text-secondary'"
            >Kartu</button>
          </div>
        </div>

        <div v-if="paymentMethod === 'cash'">
          <label class="block font-label text-label-md text-primary mb-1">Nominal Diterima (Rp)</label>
          <input v-model="amountPaid" type="number" class="w-full bg-surface text-primary border border-border rounded-sm px-3 py-3 outline-none focus:border-tertiary text-lg font-bold">
          
          <div v-if="changeDue >= 0" class="mt-3 p-3 bg-green-50 border border-green-200 rounded-sm flex justify-between">
            <span class="font-body text-green-700">Kembalian</span>
            <span class="font-display font-bold text-green-800">Rp {{ changeDue.toLocaleString('id-ID') }}</span>
          </div>
          <div v-else-if="amountPaid > 0" class="mt-3 p-3 bg-red-50 border border-red-200 rounded-sm text-red-600 text-sm">
            Nominal kurang Rp {{ Math.abs(changeDue).toLocaleString('id-ID') }}
          </div>
        </div>

        <div class="pt-4 border-t border-border flex justify-end space-x-3">
          <button @click="isPaymentModalOpen = false" class="px-4 py-2 text-secondary font-label text-label-md">Batal</button>
          <button 
            @click="processPayment" 
            :disabled="cartStore.isProcessing || (paymentMethod === 'cash' && changeDue < 0)"
            class="bg-primary text-on-tertiary px-6 py-2 rounded-sm font-label text-label-md hover:bg-secondary transition-all disabled:opacity-50"
          >
            {{ cartStore.isProcessing ? 'Memproses...' : 'Selesaikan Transaksi' }}
          </button>
        </div>
      </div>
    </Modal>

    <ReceiptModal 
      :isOpen="isReceiptModalOpen" 
      :invoiceNumber="completedInvoice" 
      @close="isReceiptModalOpen = false" 
    />

    <Toast :show="toast.show" :type="toast.type" :title="toast.title" :message="toast.message" @close="toast.show = false" />
  </div>
</template>

<script setup>
import { ref, onMounted, computed, reactive } from 'vue'
import { useProductStore } from '@/stores/product'
import { useCartStore } from '@/stores/cart'
import Modal from '@/components/common/Modal.vue'
import Toast from '@/components/common/Toast.vue'
import ReceiptModal from '@/components/pos/ReceiptModal.vue'

const productStore = useProductStore()
const cartStore = useCartStore()

const searchQuery = ref('')
let searchTimeout = null

const isPaymentModalOpen = ref(false)
const isReceiptModalOpen = ref(false)
const completedInvoice = ref('')

const paymentMethod = ref('cash')
const amountPaid = ref(0)
const toast = reactive({ show: false, type: 'info', title: '', message: '' })

const fetchProducts = () => {
  productStore.fetchProducts({ search: searchQuery.value })
}

const debounceSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    fetchProducts()
  }, 300)
}

const addToCart = (product) => {
  cartStore.addItem(product)
}

const openPaymentModal = () => {
  paymentMethod.value = 'cash'
  amountPaid.value = cartStore.totalAmount
  isPaymentModalOpen.value = true
}

const changeDue = computed(() => {
  if (!amountPaid.value) return -cartStore.totalAmount
  return Number(amountPaid.value) - cartStore.totalAmount
})

const processPayment = async () => {
  try {
    const paid = paymentMethod.value === 'cash' ? amountPaid.value : cartStore.totalAmount
    const res = await cartStore.checkout(paymentMethod.value, paid)
    isPaymentModalOpen.value = false
    completedInvoice.value = res.invoice_number
    isReceiptModalOpen.value = true
  } catch (error) {
    const msg = error.response?.data?.error || 'Gagal memproses transaksi.'
    showToast('error', 'Gagal', msg)
  }
}

const showToast = (type, title, message) => {
  toast.type = type
  toast.title = title
  toast.message = message
  toast.show = true
  setTimeout(() => { toast.show = false }, 4000)
}

onMounted(() => {
  fetchProducts()
})
</script>

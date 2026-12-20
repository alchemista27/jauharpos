<template>
  <div class="flex flex-col lg:flex-row gap-4 lg:gap-6 min-h-0 lg:h-[calc(100dvh-7rem)] pb-24 lg:pb-0">
    <!-- Left: Product Selection -->
    <div class="flex-1 min-w-0 flex flex-col bg-surface rounded-md border border-border shadow-sm overflow-hidden">
      <!-- Search -->
      <div class="p-3 sm:p-4 border-b border-border shrink-0">
        <input
          v-model="searchQuery"
          @input="debounceSearch"
          type="text"
          placeholder="Cari Nama Produk atau SKU..."
          class="w-full bg-neutral text-primary border border-border rounded-sm px-3.5 sm:px-4 py-2.5 sm:py-3 outline-none focus:border-tertiary text-body-md font-body"
        >
      </div>

      <!-- Product Grid -->
      <div class="flex-1 overflow-y-auto p-3 sm:p-4 bg-neutral/30">
        <div v-if="productStore.isLoading" class="flex justify-center py-10">
          <span class="material-icons-outlined animate-spin text-tertiary text-4xl">refresh</span>
        </div>
        <div v-else-if="productStore.products.length === 0" class="text-center py-10 text-secondary font-body">
          Tidak ada produk yang ditemukan.
        </div>
        <div v-else class="grid grid-cols-1 min-[360px]:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-2.5 sm:gap-4">
          <div
            v-for="product in productStore.products"
            :key="product.id"
            @click="addToCart(product)"
            class="bg-surface border border-border rounded-md p-3 sm:p-4 cursor-pointer hover:border-tertiary hover:shadow-md active:scale-[0.98] transition-all flex flex-col justify-between min-h-[104px] sm:min-h-[120px] min-w-0"
          >
            <div>
              <div class="font-label text-label-caps text-secondary mb-1 truncate">{{ product.sku }}</div>
              <div class="font-body text-body-sm sm:text-body-md font-medium text-primary line-clamp-2 break-words">{{ product.name }}</div>
            </div>
            <div class="mt-3 sm:mt-4 flex justify-between items-end">
              <div class="font-display text-base sm:text-lg font-bold text-tertiary whitespace-nowrap">
                Rp {{ Number(product.selling_price).toLocaleString('id-ID') }}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Right: Cart (Desktop inline) -->
    <div class="hidden lg:flex lg:w-80 xl:w-96 shrink-0 flex-col bg-surface rounded-md border border-border shadow-sm overflow-hidden">
      <div class="p-4 border-b border-border flex justify-between items-center bg-primary text-on-tertiary shrink-0">
        <h3 class="font-display font-bold text-h4">Keranjang</h3>
        <span class="bg-tertiary text-on-tertiary rounded-full px-2 py-1 text-xs font-bold">{{ cartStore.itemCount }} item</span>
      </div>

      <!-- Cart Items -->
      <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-neutral/10">
        <div v-if="cartStore.items.length === 0" class="text-center py-10 text-secondary font-body text-sm">
          Keranjang belanja masih kosong.
        </div>
        <div v-else v-for="item in cartStore.items" :key="item.product_id" class="flex flex-col border-b border-border pb-3">
          <div class="flex justify-between items-start gap-2 mb-2">
            <div class="font-body text-body-md font-medium text-primary min-w-0 break-words">{{ item.name }}</div>
            <button @click="cartStore.removeItem(item.product_id)" class="text-secondary hover:text-red-500 shrink-0 p-0.5" aria-label="Hapus item">
              <span class="material-icons-outlined text-[18px]">close</span>
            </button>
          </div>
          <div class="flex justify-between items-center gap-2">
            <div class="font-display font-bold text-primary whitespace-nowrap">Rp {{ item.price.toLocaleString('id-ID') }}</div>
            <div class="flex items-center gap-2 shrink-0">
              <button @click="cartStore.updateQuantity(item.product_id, item.quantity - 1)" class="w-8 h-8 bg-neutral border border-border rounded-sm flex items-center justify-center hover:bg-border text-primary">-</button>
              <span class="w-7 text-center font-body text-sm tabular-nums">{{ item.quantity }}</span>
              <button @click="cartStore.updateQuantity(item.product_id, item.quantity + 1)" class="w-8 h-8 bg-neutral border border-border rounded-sm flex items-center justify-center hover:bg-border text-primary">+</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Cart Footer -->
      <div class="p-4 border-t border-border bg-surface shrink-0">
        <div class="flex justify-between items-center mb-4">
          <span class="font-body text-body-lg text-secondary">Total</span>
          <span class="font-display text-h3 font-bold text-primary tabular-nums whitespace-nowrap">Rp {{ cartStore.totalAmount.toLocaleString('id-ID') }}</span>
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

    <!-- Mobile Sticky Bottom Cart Bar -->
    <div class="fixed inset-x-0 bottom-0 z-20 lg:hidden bg-primary text-on-tertiary px-4 py-3 border-t border-secondary/30 shadow-lg">
      <div class="flex items-center justify-between gap-3">
        <button
          type="button"
          class="flex items-center gap-3 min-w-0 flex-1 text-left"
          @click="isMobileCartOpen = true"
        >
          <span class="bg-tertiary text-on-tertiary rounded-full min-w-[28px] h-7 px-2 flex items-center justify-center text-xs font-bold shrink-0">
            {{ cartStore.itemCount }}
          </span>
          <div class="min-w-0">
            <div class="font-label text-[11px] uppercase tracking-wider text-neutral/70 leading-tight">Keranjang</div>
            <div class="font-display font-bold text-base leading-tight tabular-nums truncate">
              Rp {{ cartStore.totalAmount.toLocaleString('id-ID') }}
            </div>
          </div>
        </button>
        <button
          type="button"
          class="bg-tertiary text-on-tertiary px-4 py-2.5 rounded-md font-label text-label-md whitespace-nowrap shrink-0 hover:brightness-90 transition-all flex items-center gap-1.5"
          @click="isMobileCartOpen = true"
        >
          <span class="material-icons-outlined text-[18px]">shopping_cart</span>
          Lihat
        </button>
      </div>
    </div>

    <!-- Mobile Slide-up Cart Drawer -->
    <Transition
      enter-active-class="transition-opacity duration-200 ease-out"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition-opacity duration-150 ease-in"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="isMobileCartOpen"
        class="fixed inset-0 z-30 bg-primary/50 backdrop-blur-[1px] lg:hidden"
        @click="isMobileCartOpen = false"
      ></div>
    </Transition>
    <Transition
      enter-active-class="transition-transform duration-200 ease-out"
      enter-from-class="translate-y-full"
      enter-to-class="translate-y-0"
      leave-active-class="transition-transform duration-150 ease-in"
      leave-from-class="translate-y-0"
      leave-to-class="translate-y-full"
    >
      <div
        v-if="isMobileCartOpen"
        class="fixed inset-x-0 bottom-0 z-40 max-h-[82dvh] flex flex-col bg-surface rounded-t-xl border-t border-border shadow-2xl lg:hidden overflow-hidden"
      >
        <div class="px-4 py-3.5 border-b border-border flex justify-between items-center bg-primary text-on-tertiary shrink-0">
          <div class="flex items-center gap-2.5">
            <h3 class="font-display font-bold text-h4">Keranjang</h3>
            <span class="bg-tertiary text-on-tertiary rounded-full px-2 py-0.5 text-xs font-bold">{{ cartStore.itemCount }} item</span>
          </div>
          <button
            type="button"
            class="h-9 w-9 flex items-center justify-center rounded-md text-neutral/80 hover:bg-secondary/20 hover:text-neutral"
            aria-label="Tutup keranjang"
            @click="isMobileCartOpen = false"
          >
            <span class="material-icons-outlined text-[20px]">close</span>
          </button>
        </div>

        <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-neutral/10">
          <div v-if="cartStore.items.length === 0" class="text-center py-10 text-secondary font-body text-sm">
            Keranjang belanja masih kosong.
          </div>
          <div v-else v-for="item in cartStore.items" :key="item.product_id" class="flex flex-col border-b border-border pb-3">
            <div class="flex justify-between items-start gap-2 mb-2">
              <div class="font-body text-body-md font-medium text-primary min-w-0 break-words">{{ item.name }}</div>
              <button @click="cartStore.removeItem(item.product_id)" class="text-secondary hover:text-red-500 shrink-0 p-1" aria-label="Hapus item">
                <span class="material-icons-outlined text-[18px]">close</span>
              </button>
            </div>
            <div class="flex justify-between items-center gap-2">
              <div class="font-display font-bold text-primary whitespace-nowrap">Rp {{ item.price.toLocaleString('id-ID') }}</div>
              <div class="flex items-center gap-2 shrink-0">
                <button @click="cartStore.updateQuantity(item.product_id, item.quantity - 1)" class="w-9 h-9 bg-neutral border border-border rounded-sm flex items-center justify-center hover:bg-border text-primary text-lg">-</button>
                <span class="w-8 text-center font-body text-sm tabular-nums">{{ item.quantity }}</span>
                <button @click="cartStore.updateQuantity(item.product_id, item.quantity + 1)" class="w-9 h-9 bg-neutral border border-border rounded-sm flex items-center justify-center hover:bg-border text-primary text-lg">+</button>
              </div>
            </div>
          </div>
        </div>

        <div class="p-4 border-t border-border bg-surface shrink-0">
          <div class="flex justify-between items-center mb-3">
            <span class="font-body text-body-md text-secondary">Total</span>
            <span class="font-display text-xl font-bold text-primary tabular-nums whitespace-nowrap">Rp {{ cartStore.totalAmount.toLocaleString('id-ID') }}</span>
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
    </Transition>

    <!-- Payment Modal -->
    <Modal :isOpen="isPaymentModalOpen" title="Pembayaran" @close="isPaymentModalOpen = false">
      <div class="mb-6 text-center">
        <div class="font-body text-secondary mb-1">Total Tagihan</div>
        <div class="font-display text-h3 sm:text-h2 font-bold text-primary tabular-nums">Rp {{ cartStore.totalAmount.toLocaleString('id-ID') }}</div>
      </div>

      <div class="space-y-4">
        <div>
          <label class="block font-label text-label-md text-primary mb-2">Metode Pembayaran</label>
          <div class="grid grid-cols-3 gap-2 sm:gap-3">
            <button
              @click="paymentMethod = 'cash'"
              class="py-2.5 px-2 sm:px-3 border rounded-sm font-label text-sm transition-all"
              :class="paymentMethod === 'cash' ? 'border-tertiary bg-tertiary/10 text-tertiary' : 'border-border text-secondary'"
            >Tunai</button>
            <button
              @click="paymentMethod = 'qris'"
              class="py-2.5 px-2 sm:px-3 border rounded-sm font-label text-sm transition-all"
              :class="paymentMethod === 'qris' ? 'border-tertiary bg-tertiary/10 text-tertiary' : 'border-border text-secondary'"
            >QRIS</button>
            <button
              @click="paymentMethod = 'card'"
              class="py-2.5 px-2 sm:px-3 border rounded-sm font-label text-sm transition-all"
              :class="paymentMethod === 'card' ? 'border-tertiary bg-tertiary/10 text-tertiary' : 'border-border text-secondary'"
            >Kartu</button>
          </div>
        </div>

        <div v-if="paymentMethod === 'cash'">
          <label class="block font-label text-label-md text-primary mb-1">Nominal Diterima (Rp)</label>
          <input v-model="amountPaid" type="number" class="w-full bg-surface text-primary border border-border rounded-sm px-3 py-3 outline-none focus:border-tertiary text-lg font-bold">

          <div v-if="changeDue >= 0" class="mt-3 p-3 bg-green-50 border border-green-200 rounded-sm flex justify-between gap-2">
            <span class="font-body text-green-700">Kembalian</span>
            <span class="font-display font-bold text-green-800 tabular-nums whitespace-nowrap">Rp {{ changeDue.toLocaleString('id-ID') }}</span>
          </div>
          <div v-else-if="amountPaid > 0" class="mt-3 p-3 bg-red-50 border border-red-200 rounded-sm text-red-600 text-sm">
            Nominal kurang Rp {{ Math.abs(changeDue).toLocaleString('id-ID') }}
          </div>
        </div>

        <div class="pt-4 border-t border-border flex flex-col-reverse sm:flex-row sm:justify-end gap-2 sm:gap-3">
          <button @click="isPaymentModalOpen = false" class="px-4 py-2.5 sm:py-2 text-secondary font-label text-label-md">Batal</button>
          <button
            @click="processPayment"
            :disabled="cartStore.isProcessing || (paymentMethod === 'cash' && changeDue < 0)"
            class="bg-primary text-on-tertiary px-6 py-2.5 sm:py-2 rounded-sm font-label text-label-md hover:bg-secondary transition-all disabled:opacity-50"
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

const isMobileCartOpen = ref(false)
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
  isMobileCartOpen.value = false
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

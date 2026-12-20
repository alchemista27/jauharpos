<template>
  <div class="space-y-6">
    <div class="flex flex-wrap justify-between items-center gap-3">
      <h2 class="font-display font-bold text-xl sm:text-h3 text-primary">Manajemen Stok (Inventory)</h2>
    </div>

    <!-- Tabs -->
    <div class="flex gap-4 sm:gap-6 border-b border-border overflow-x-auto">
      <button
        @click="activeTab = 'stocks'"
        class="pb-3 font-label text-label-lg transition-colors border-b-2 whitespace-nowrap shrink-0"
        :class="activeTab === 'stocks' ? 'border-tertiary text-tertiary' : 'border-transparent text-secondary hover:text-primary'"
      >
        Stok Saat Ini
      </button>
      <button
        @click="activeTab = 'logs'"
        class="pb-3 font-label text-label-lg transition-colors border-b-2 whitespace-nowrap shrink-0"
        :class="activeTab === 'logs' ? 'border-tertiary text-tertiary' : 'border-transparent text-secondary hover:text-primary'"
      >
        Riwayat Penyesuaian
      </button>
    </div>

    <!-- STOCKS TAB -->
    <div v-if="activeTab === 'stocks'" class="space-y-4">
      <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4 bg-surface p-3 sm:p-4 rounded-md border border-border">
        <div class="flex-1 min-w-0">
          <input v-model="searchQuery" @input="debounceSearch" type="text" placeholder="Cari SKU atau Nama Produk..." class="w-full bg-white text-primary border border-border rounded-sm px-3 py-2 outline-none focus:border-tertiary">
        </div>
        <div class="flex items-center space-x-2 shrink-0">
          <input type="checkbox" id="low_stock" v-model="filterLowStock" @change="fetchInventory" class="w-4 h-4 text-tertiary border-border rounded focus:ring-tertiary">
          <label for="low_stock" class="font-label text-label-md text-primary cursor-pointer whitespace-nowrap">Hanya Stok Menipis</label>
        </div>
      </div>

      <div v-if="inventoryStore.isLoading" class="flex justify-center py-10">
        <span class="material-icons-outlined animate-spin text-tertiary text-4xl">refresh</span>
      </div>
      <DataTable v-else :columns="stockColumns" :data="inventoryStore.stocks">
        <template #stock_quantity="{ item }">
          <div class="flex items-center space-x-2">
            <span class="font-bold" :class="item.stock_quantity <= item.low_stock_threshold ? 'text-red-600' : 'text-primary'">
              {{ item.stock_quantity }} {{ item.unit }}
            </span>
            <span v-if="item.stock_quantity <= item.low_stock_threshold" class="material-icons-outlined text-red-600 text-[16px]" title="Stok Menipis">warning</span>
          </div>
        </template>
        <template #actions="{ item }">
          <button @click="openAdjustModal(item)" class="bg-surface border border-tertiary text-tertiary hover:bg-tertiary hover:text-white transition-colors px-3 py-1.5 rounded-sm text-sm font-medium flex items-center whitespace-nowrap">
            <span class="material-icons-outlined text-[16px] mr-1">edit_square</span> Sesuaikan
          </button>
        </template>
      </DataTable>
    </div>

    <!-- LOGS TAB -->
    <div v-else-if="activeTab === 'logs'" class="space-y-4">
      <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 mb-4">
        <p class="text-secondary text-sm">Menampilkan riwayat penyesuaian stok terbaru (maksimal 100).</p>
        <button @click="fetchLogs" class="text-tertiary hover:underline text-sm flex items-center shrink-0 self-start sm:self-auto">
          <span class="material-icons-outlined text-[16px] mr-1">refresh</span> Refresh
        </button>
      </div>

      <div v-if="inventoryStore.isLoading" class="flex justify-center py-10">
        <span class="material-icons-outlined animate-spin text-tertiary text-4xl">refresh</span>
      </div>
      <DataTable v-else :columns="logColumns" :data="inventoryStore.logs">
        <template #created_at="{ item }">
          {{ new Date(item.created_at).toLocaleString('id-ID') }}
        </template>
        <template #adjustment_type="{ item }">
          <span :class="badgeClass(item.adjustment_type)" class="px-2 py-1 text-xs rounded-sm font-medium">
            {{ formatType(item.adjustment_type) }}
          </span>
        </template>
        <template #quantity_change="{ item }">
          <span class="font-bold" :class="item.quantity_change > 0 ? 'text-green-600' : 'text-red-600'">
            {{ item.quantity_change > 0 ? '+' : '' }}{{ item.quantity_change }}
          </span>
        </template>
        <template #stock_before="{ item }">
          {{ item.stock_before }} &rarr; {{ item.stock_after }}
        </template>
      </DataTable>
    </div>

    <!-- Adjustment Modal -->
    <Modal :isOpen="isAdjustModalOpen" title="Penyesuaian Stok" @close="isAdjustModalOpen = false">
      <div v-if="selectedItem" class="mb-4 p-3 bg-gray-50 border border-border rounded-sm">
        <div class="text-sm text-secondary">Produk</div>
        <div class="font-bold text-primary">{{ selectedItem.sku }} - {{ selectedItem.product_name }}</div>
        <div class="mt-2 text-sm text-secondary">Stok Saat Ini</div>
        <div class="font-bold text-lg text-primary">{{ selectedItem.stock_quantity }} {{ selectedItem.unit }}</div>
      </div>

      <form @submit.prevent="submitAdjustment" class="space-y-4">
        <div>
          <label class="block font-label text-label-md text-primary mb-1">Tipe Penyesuaian</label>
          <select v-model="form.adjustment_type" required class="w-full bg-surface text-primary border border-border rounded-sm px-3 py-2 outline-none focus:border-tertiary">
            <option value="restock">Tambah Stok (Restock)</option>
            <option value="damage">Barang Rusak (Damage)</option>
            <option value="correction">Koreksi (Correction)</option>
            <option value="return">Retur (Return)</option>
            <option value="other">Lainnya</option>
          </select>
        </div>

        <div>
          <label class="block font-label text-label-md text-primary mb-1">
            Jumlah <span class="text-xs font-normal text-secondary">(Gunakan minus (-) untuk mengurangi)</span>
          </label>
          <input v-model="form.quantity_change" type="number" required class="w-full bg-surface text-primary border border-border rounded-sm px-3 py-2 outline-none focus:border-tertiary">
          <p v-if="projectedStock < 0" class="text-red-600 text-xs mt-1">Error: Penyesuaian akan membuat stok menjadi minus ({{ projectedStock }}).</p>
          <p v-else-if="form.quantity_change" class="text-green-600 text-xs mt-1">Stok akhir akan menjadi: {{ projectedStock }}</p>
        </div>

        <div>
          <label class="block font-label text-label-md text-primary mb-1">Keterangan / Alasan</label>
          <textarea v-model="form.notes" rows="2" class="w-full bg-surface text-primary border border-border rounded-sm px-3 py-2 outline-none focus:border-tertiary" placeholder="Contoh: Barang kadaluarsa, salah hitung stok..."></textarea>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end pt-4 gap-2 sm:gap-3">
          <button type="button" @click="isAdjustModalOpen = false" class="bg-transparent border border-tertiary text-tertiary px-4 py-2.5 sm:py-2 rounded-sm hover:bg-tertiary/10 font-label text-label-md">Batal</button>
          <button type="submit" class="bg-tertiary text-on-tertiary px-4 py-2.5 sm:py-2 rounded-sm hover:brightness-90 font-label text-label-md" :disabled="isSaving || projectedStock < 0 || !form.quantity_change || form.quantity_change == 0">
            {{ isSaving ? 'Menyimpan...' : 'Simpan Penyesuaian' }}
          </button>
        </div>
      </form>
    </Modal>

    <Toast :show="toast.show" :type="toast.type" :title="toast.title" :message="toast.message" @close="toast.show = false" />
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, computed, watch } from 'vue'
import { useInventoryStore } from '@/stores/inventory'
import DataTable from '@/components/common/DataTable.vue'
import Modal from '@/components/common/Modal.vue'
import Toast from '@/components/common/Toast.vue'

const inventoryStore = useInventoryStore()

const activeTab = ref('stocks')

// Stocks State
const stockColumns = [
  { key: 'sku', label: 'SKU' },
  { key: 'product_name', label: 'Nama Produk' },
  { key: 'stock_quantity', label: 'Stok Saat Ini' },
  { key: 'low_stock_threshold', label: 'Batas Minimum' },
  { key: 'actions', label: 'Aksi' }
]
const searchQuery = ref('')
const filterLowStock = ref(false)
let searchTimeout = null

// Logs State
const logColumns = [
  { key: 'created_at', label: 'Waktu' },
  { key: 'product_name', label: 'Produk' },
  { key: 'adjustment_type', label: 'Tipe' },
  { key: 'quantity_change', label: 'Perubahan' },
  { key: 'stock_before', label: 'Sisa Stok' },
  { key: 'user_name', label: 'Oleh' },
  { key: 'notes', label: 'Keterangan' }
]

// Modal State
const isAdjustModalOpen = ref(false)
const selectedItem = ref(null)
const isSaving = ref(false)
const form = reactive({
  adjustment_type: 'restock',
  quantity_change: '',
  notes: ''
})

const projectedStock = computed(() => {
  if (!selectedItem.value || !form.quantity_change) return 0
  return Number(selectedItem.value.stock_quantity) + Number(form.quantity_change)
})

const toast = reactive({ show: false, type: 'info', title: '', message: '' })

// Methods
const fetchInventory = () => {
  inventoryStore.fetchInventory({
    search: searchQuery.value,
    low_stock: filterLowStock.value
  })
}

const debounceSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    fetchInventory()
  }, 300)
}

const fetchLogs = () => {
  inventoryStore.fetchLogs()
}

const openAdjustModal = (item) => {
  selectedItem.value = item
  form.adjustment_type = 'restock'
  form.quantity_change = ''
  form.notes = ''
  isAdjustModalOpen.value = true
}

const submitAdjustment = async () => {
  if (projectedStock.value < 0) return

  isSaving.value = true
  try {
    await inventoryStore.adjustStock({
      product_id: selectedItem.value.product_id,
      adjustment_type: form.adjustment_type,
      quantity_change: form.quantity_change,
      notes: form.notes
    })
    
    showToast('success', 'Berhasil', 'Stok berhasil disesuaikan.')
    isAdjustModalOpen.value = false
    fetchInventory()
    
    // Refresh logs in background so it's ready when tab is switched
    fetchLogs()
  } catch (error) {
    const msg = error.response?.data?.messages?.error || error.response?.data?.error || 'Gagal menyesuaikan stok.'
    showToast('error', 'Gagal', typeof msg === 'object' ? Object.values(msg)[0] : msg)
  } finally {
    isSaving.value = false
  }
}

const showToast = (type, title, message) => {
  toast.type = type
  toast.title = title
  toast.message = message
  toast.show = true
  setTimeout(() => { toast.show = false }, 3000)
}

const badgeClass = (type) => {
  const map = {
    'initial': 'bg-blue-100 text-blue-800',
    'restock': 'bg-green-100 text-green-800',
    'damage': 'bg-red-100 text-red-800',
    'correction': 'bg-yellow-100 text-yellow-800',
    'return': 'bg-purple-100 text-purple-800',
    'sale': 'bg-gray-100 text-gray-800',
    'other': 'bg-gray-100 text-gray-800'
  }
  return map[type] || map['other']
}

const formatType = (type) => {
  const map = {
    'initial': 'Inisial',
    'restock': 'Restock',
    'damage': 'Rusak',
    'correction': 'Koreksi',
    'return': 'Retur',
    'sale': 'Penjualan',
    'other': 'Lainnya'
  }
  return map[type] || type
}

// Watchers
watch(activeTab, (newVal) => {
  if (newVal === 'logs' && inventoryStore.logs.length === 0) {
    fetchLogs()
  }
})

// Lifecycle
onMounted(() => {
  fetchInventory()
})
</script>

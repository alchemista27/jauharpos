<template>
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
      <h2 class="font-display font-bold text-xl sm:text-h3 text-primary">Manajemen Produk</h2>
      <button @click="openModal('create')" class="w-full sm:w-auto bg-tertiary text-on-tertiary font-label text-label-md rounded-sm px-4 py-2.5 sm:py-2 hover:brightness-90 transition-all flex items-center justify-center whitespace-nowrap">
        <span class="material-icons-outlined text-[18px] mr-1">add</span> Tambah Produk
      </button>
    </div>

    <!-- Filters -->
    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 bg-surface p-3 sm:p-4 rounded-md border border-border">
      <div class="flex-1 min-w-0">
        <input v-model="searchQuery" @input="debounceSearch" type="text" placeholder="Cari SKU atau Nama Produk..." class="w-full bg-white text-primary border border-border rounded-sm px-3 py-2 outline-none focus:border-tertiary">
      </div>
      <div class="w-full sm:w-64 shrink-0">
        <select v-model="selectedCategory" @change="fetchProducts" class="w-full bg-white text-primary border border-border rounded-sm px-3 py-2 outline-none focus:border-tertiary">
          <option value="">Semua Kategori</option>
          <option v-for="cat in productStore.categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
        </select>
      </div>
    </div>

    <!-- Data Table -->
    <div v-if="productStore.isLoading" class="flex justify-center py-10">
      <span class="material-icons-outlined animate-spin text-tertiary text-4xl">refresh</span>
    </div>
    <DataTable v-else :columns="columns" :data="productStore.products">
      <template #cost_price="{ item }">
        Rp {{ Number(item.cost_price).toLocaleString('id-ID') }}
      </template>
      <template #selling_price="{ item }">
        Rp {{ Number(item.selling_price).toLocaleString('id-ID') }}
      </template>
      <template #stock_quantity="{ item }">
        <span :class="{'text-red-600 font-bold': item.stock_quantity <= item.low_stock_threshold}">
          {{ item.stock_quantity }} {{ item.unit }}
        </span>
      </template>
      <template #actions="{ item }">
        <div class="flex items-center gap-1 whitespace-nowrap">
          <button @click="openModal('edit', item)" class="p-1.5 rounded-sm text-secondary hover:text-tertiary hover:bg-neutral" aria-label="Edit produk">
            <span class="material-icons-outlined text-[18px]">edit</span>
          </button>
          <button @click="confirmDelete(item)" class="p-1.5 rounded-sm text-secondary hover:text-red-600 hover:bg-neutral" aria-label="Hapus produk">
            <span class="material-icons-outlined text-[18px]">delete</span>
          </button>
        </div>
      </template>
    </DataTable>

    <!-- Create/Edit Modal -->
    <Modal :isOpen="isModalOpen" :title="modalMode === 'create' ? 'Tambah Produk' : 'Edit Produk'" @close="isModalOpen = false">
      <form @submit.prevent="saveProduct" class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block font-label text-label-md text-primary mb-1">SKU</label>
            <input v-model="form.sku" type="text" required class="w-full bg-surface text-primary border border-border rounded-sm px-3 py-2 outline-none focus:border-tertiary" placeholder="Cth: PRD-001">
          </div>
          <div>
            <label class="block font-label text-label-md text-primary mb-1">Barcode <span class="text-xs text-secondary font-normal">(Opsional)</span></label>
            <input v-model="form.barcode" type="text" class="w-full bg-surface text-primary border border-border rounded-sm px-3 py-2 outline-none focus:border-tertiary">
          </div>
        </div>

        <div>
          <label class="block font-label text-label-md text-primary mb-1">Nama Produk</label>
          <input v-model="form.name" type="text" required class="w-full bg-surface text-primary border border-border rounded-sm px-3 py-2 outline-none focus:border-tertiary">
        </div>

        <div>
          <label class="block font-label text-label-md text-primary mb-1">Kategori</label>
          <select v-model="form.category_id" required class="w-full bg-surface text-primary border border-border rounded-sm px-3 py-2 outline-none focus:border-tertiary">
            <option value="" disabled>Pilih Kategori</option>
            <option v-for="cat in productStore.categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
          </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block font-label text-label-md text-primary mb-1">Harga Modal (Rp)</label>
            <input v-model="form.cost_price" type="number" min="0" required class="w-full bg-surface text-primary border border-border rounded-sm px-3 py-2 outline-none focus:border-tertiary">
          </div>
          <div>
            <label class="block font-label text-label-md text-primary mb-1">Harga Jual (Rp)</label>
            <input v-model="form.selling_price" type="number" min="0" required class="w-full bg-surface text-primary border border-border rounded-sm px-3 py-2 outline-none focus:border-tertiary">
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block font-label text-label-md text-primary mb-1">Satuan</label>
            <input v-model="form.unit" type="text" required class="w-full bg-surface text-primary border border-border rounded-sm px-3 py-2 outline-none focus:border-tertiary" placeholder="Cth: pcs, kg, box">
          </div>
          <div v-if="modalMode === 'create'">
            <label class="block font-label text-label-md text-primary mb-1">Stok Awal</label>
            <input v-model="form.initial_stock" type="number" min="0" required class="w-full bg-surface text-primary border border-border rounded-sm px-3 py-2 outline-none focus:border-tertiary">
          </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end pt-4 gap-2 sm:gap-3">
          <button type="button" @click="isModalOpen = false" class="bg-transparent border border-tertiary text-tertiary px-4 py-2.5 sm:py-2 rounded-sm hover:bg-tertiary/10 font-label text-label-md">Batal</button>
          <button type="submit" class="bg-tertiary text-on-tertiary px-4 py-2.5 sm:py-2 rounded-sm hover:brightness-90 font-label text-label-md" :disabled="isSaving">{{ isSaving ? 'Menyimpan...' : 'Simpan' }}</button>
        </div>
      </form>
    </Modal>

    <!-- Delete Confirmation Modal -->
    <Modal :isOpen="isDeleteOpen" title="Konfirmasi Hapus" @close="isDeleteOpen = false">
      <p>Apakah Anda yakin ingin menghapus produk <strong>{{ selectedProduct?.name }}</strong>?</p>
      <p class="text-sm text-secondary mt-2">Produk tidak akan benar-benar dihapus dari database untuk menjaga riwayat transaksi, namun akan disembunyikan dari katalog.</p>
      <div class="flex flex-col-reverse sm:flex-row sm:justify-end pt-6 gap-2 sm:gap-3">
        <button @click="isDeleteOpen = false" class="bg-transparent border border-secondary text-secondary px-4 py-2.5 sm:py-2 rounded-sm font-label text-label-md">Batal</button>
        <button @click="deleteProduct" class="bg-transparent border border-red-600 text-red-600 px-4 py-2.5 sm:py-2 rounded-sm hover:bg-red-50 font-label text-label-md" :disabled="isSaving">Ya, Hapus</button>
      </div>
    </Modal>

    <Toast :show="toast.show" :type="toast.type" :title="toast.title" :message="toast.message" @close="toast.show = false" />
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { useProductStore } from '@/stores/product'
import api from '@/services/api'
import DataTable from '@/components/common/DataTable.vue'
import Modal from '@/components/common/Modal.vue'
import Toast from '@/components/common/Toast.vue'

const productStore = useProductStore()

const columns = [
  { key: 'sku', label: 'SKU' },
  { key: 'name', label: 'Nama Produk' },
  { key: 'category_name', label: 'Kategori' },
  { key: 'cost_price', label: 'Modal' },
  { key: 'selling_price', label: 'Harga Jual' },
  { key: 'stock_quantity', label: 'Stok' },
  { key: 'actions', label: 'Aksi' }
]

const searchQuery = ref('')
const selectedCategory = ref('')
let searchTimeout = null

const isModalOpen = ref(false)
const isDeleteOpen = ref(false)
const modalMode = ref('create')
const isSaving = ref(false)
const selectedProduct = ref(null)

const toast = reactive({ show: false, type: 'info', title: '', message: '' })

const defaultForm = { sku: '', barcode: '', name: '', category_id: '', cost_price: 0, selling_price: 0, unit: 'pcs', initial_stock: 0 }
const form = reactive({ ...defaultForm })

const fetchProducts = () => {
  productStore.fetchProducts({
    search: searchQuery.value,
    category_id: selectedCategory.value
  })
}

const debounceSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    fetchProducts()
  }, 300)
}

const openModal = (mode, product = null) => {
  modalMode.value = mode
  if (mode === 'edit' && product) {
    selectedProduct.value = product
    Object.assign(form, {
      sku: product.sku,
      barcode: product.barcode,
      name: product.name,
      category_id: product.category_id,
      cost_price: product.cost_price,
      selling_price: product.selling_price,
      unit: product.unit
    })
  } else {
    Object.assign(form, defaultForm)
  }
  isModalOpen.value = true
}

const saveProduct = async () => {
  isSaving.value = true
  try {
    if (modalMode.value === 'create') {
      await api.post('/products', form)
      showToast('success', 'Berhasil', 'Produk baru telah ditambahkan beserta stok awalnya.')
    } else {
      const data = { ...form }
      delete data.initial_stock
      await api.put(`/products/${selectedProduct.value.id}`, data)
      showToast('success', 'Berhasil', 'Data produk telah diperbarui.')
    }
    isModalOpen.value = false
    fetchProducts()
  } catch (error) {
    const msg = error.response?.data?.messages?.error || error.response?.data?.error || 'Gagal menyimpan data.'
    showToast('error', 'Gagal', typeof msg === 'object' ? Object.values(msg)[0] : msg)
  } finally {
    isSaving.value = false
  }
}

const confirmDelete = (product) => {
  selectedProduct.value = product
  isDeleteOpen.value = true
}

const deleteProduct = async () => {
  isSaving.value = true
  try {
    await api.delete(`/products/${selectedProduct.value.id}`)
    showToast('success', 'Berhasil', 'Produk telah disembunyikan/dihapus.')
    isDeleteOpen.value = false
    fetchProducts()
  } catch (error) {
    showToast('error', 'Gagal', error.response?.data?.error || 'Gagal menghapus produk.')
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

onMounted(() => {
  productStore.fetchCategories()
  fetchProducts()
})
</script>

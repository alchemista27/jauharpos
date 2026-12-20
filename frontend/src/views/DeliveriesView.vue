<template>
  <div class="space-y-6">
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
      <div>
        <h2 class="font-display font-bold text-xl sm:text-h3 text-primary">Tracking Delivery</h2>
        <p class="font-body text-secondary text-sm">Pantau status pengiriman berdasarkan nomor tracking.</p>
      </div>
      <Button class="w-full sm:w-auto" @click="showForm = !showForm">{{ showForm ? 'Tutup Form' : 'Buat Delivery Order' }}</Button>
    </div>

    <form v-if="showForm" @submit.prevent="createDelivery" class="bg-surface border border-border rounded-md p-4 sm:p-5 grid grid-cols-1 md:grid-cols-2 gap-4">
      <Input v-model="form.customer_name" required placeholder="Nama pelanggan" />
      <Input v-model="form.customer_phone" placeholder="Nomor telepon" />
      <textarea v-model="form.delivery_address" required placeholder="Alamat pengiriman" class="bg-neutral text-primary border border-border rounded-sm px-3 py-2 md:col-span-2" rows="2"></textarea>
      <Input v-model="form.courier_name" placeholder="Nama kurir" />
      <Input v-model="form.scheduled_at" type="datetime-local" />
      <textarea v-model="form.notes" placeholder="Catatan" class="bg-neutral text-primary border border-border rounded-sm px-3 py-2 md:col-span-2" rows="2"></textarea>
      <Button type="submit" class="md:col-span-2">Simpan Delivery Order</Button>
    </form>

    <div class="flex flex-col md:flex-row gap-3">
      <input v-model="search" @input="fetchDeliveries" placeholder="Cari tracking atau pelanggan..." class="flex-1 min-w-0 bg-surface text-primary border border-border rounded-sm px-3 py-2">
      <select v-model="status" @change="fetchDeliveries" class="w-full md:w-auto bg-surface text-primary border border-border rounded-sm px-3 py-2">
        <option value="">Semua status</option>
        <option v-for="item in statuses" :key="item.value" :value="item.value">{{ item.label }}</option>
      </select>
    </div>

    <div v-if="error" class="bg-red-50 text-red-700 border border-red-200 rounded-sm p-3">{{ error }}</div>
    <DataTable :columns="columns" :data="deliveries">
      <template #tracking_number="{ item }"><span class="font-bold text-primary">{{ item.tracking_number }}</span></template>
      <template #status="{ item }">
        <select :value="item.status" @change="updateStatus(item, $event.target.value)" class="min-w-[120px] bg-neutral border border-border rounded-sm px-2 py-1 text-xs font-label">
          <option v-for="option in statuses" :key="option.value" :value="option.value">{{ option.label }}</option>
        </select>
      </template>
      <template #scheduled_at="{ item }">{{ formatDate(item.scheduled_at) }}</template>
      <template #created_at="{ item }">{{ formatDate(item.created_at) }}</template>
      <template #actions="{ item }"><button @click="showDetail(item)" class="text-tertiary hover:underline text-sm">Detail</button></template>
    </DataTable>

    <Modal :isOpen="!!detail" title="Detail Delivery" @close="detail = null">
      <div v-if="detail" class="space-y-3 text-sm text-primary">
        <div><span class="text-secondary">Tracking:</span> <strong>{{ detail.tracking_number }}</strong></div>
        <div><span class="text-secondary">Pelanggan:</span> {{ detail.customer_name }} — {{ detail.customer_phone || '-' }}</div>
        <div><span class="text-secondary">Alamat:</span> {{ detail.delivery_address }}</div>
        <div class="border-t border-border pt-3"><strong>Riwayat status</strong></div>
        <div v-for="history in detail.history" :key="history.id" class="border-l-2 border-tertiary pl-3">
          <div class="font-bold uppercase text-xs">{{ history.status }}</div>
          <div class="text-secondary text-xs">{{ formatDate(history.created_at) }} · {{ history.changed_by_name || '-' }}</div>
          <div>{{ history.notes || '' }}</div>
        </div>
      </div>
    </Modal>
  </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue'
import api from '@/services/api'
import DataTable from '@/components/common/DataTable.vue'
import Modal from '@/components/common/Modal.vue'
import Button from '@/components/ui/Button.vue'
import Input from '@/components/ui/Input.vue'

const deliveries = ref([])
const detail = ref(null)
const showForm = ref(false)
const search = ref('')
const status = ref('')
const error = ref('')
const form = reactive({ customer_name: '', customer_phone: '', delivery_address: '', courier_name: '', scheduled_at: '', notes: '' })
const statuses = [
  { value: 'pending', label: 'Menunggu' },
  { value: 'processing', label: 'Diproses' },
  { value: 'shipped', label: 'Dikirim' },
  { value: 'delivered', label: 'Selesai' },
  { value: 'cancelled', label: 'Dibatalkan' }
]
const columns = [
  { key: 'tracking_number', label: 'No. Tracking' }, { key: 'invoice_number', label: 'Invoice' },
  { key: 'customer_name', label: 'Pelanggan' }, { key: 'courier_name', label: 'Kurir' },
  { key: 'status', label: 'Status' }, { key: 'scheduled_at', label: 'Jadwal' },
  { key: 'created_at', label: 'Dibuat' }, { key: 'actions', label: 'Aksi' }
]

const formatDate = (value) => value ? new Date(value).toLocaleString('id-ID') : '-'
const fetchDeliveries = async () => {
  try {
    const res = await api.get('/deliveries', { params: { search: search.value, status: status.value } })
    deliveries.value = res.data
  } catch (e) { error.value = e.response?.data?.error || 'Gagal memuat delivery order.' }
}
const createDelivery = async () => {
  try {
    await api.post('/deliveries', form)
    Object.keys(form).forEach(key => { form[key] = '' })
    showForm.value = false
    await fetchDeliveries()
  } catch (e) { error.value = e.response?.data?.error || 'Gagal membuat delivery order.' }
}
const updateStatus = async (item, nextStatus) => {
  try {
    await api.put(`/deliveries/${item.id}/status`, { status: nextStatus })
    await fetchDeliveries()
  } catch (e) { error.value = e.response?.data?.error || 'Gagal memperbarui status.'; await fetchDeliveries() }
}
const showDetail = async (item) => {
  try { detail.value = (await api.get(`/deliveries/${item.id}`)).data } catch (e) { error.value = 'Gagal memuat detail delivery.' }
}
onMounted(fetchDeliveries)
</script>

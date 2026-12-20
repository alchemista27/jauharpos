<template>
  <!-- Mobile Backdrop -->
  <Transition
    enter-active-class="transition-opacity duration-200 ease-out"
    enter-from-class="opacity-0"
    enter-to-class="opacity-100"
    leave-active-class="transition-opacity duration-150 ease-in"
    leave-from-class="opacity-100"
    leave-to-class="opacity-0"
  >
    <div
      v-if="mobileOpen"
      class="fixed inset-0 z-30 bg-primary/50 backdrop-blur-[1px] lg:hidden"
      @click="emit('close')"
    ></div>
  </Transition>

  <aside
    class="fixed inset-y-0 left-0 z-40 w-sidebar bg-primary text-neutral flex flex-col h-full shadow-sm shrink-0 transition-all duration-200 ease-out lg:static lg:z-20 lg:translate-x-0"
    :class="[
      mobileOpen ? 'translate-x-0' : '-translate-x-full',
      collapsed ? 'lg:w-20' : 'lg:w-sidebar'
    ]"
  >
    <div class="h-16 flex items-center justify-between px-4 border-b border-secondary/30 shrink-0" :class="collapsed ? 'lg:justify-center lg:px-2' : 'lg:justify-center'">
      <h1 class="font-display text-h3 font-bold tracking-wide whitespace-nowrap">
        <span :class="collapsed ? 'lg:hidden' : ''">Jauhar<span class="text-tertiary">POS</span></span>
        <span v-if="collapsed" class="hidden lg:inline">J<span class="text-tertiary">P</span></span>
      </h1>
      <button
        type="button"
        class="h-9 w-9 flex items-center justify-center rounded-md text-neutral/80 hover:bg-secondary/20 hover:text-neutral lg:hidden"
        aria-label="Tutup menu"
        @click="emit('close')"
      >
        <span class="material-icons-outlined text-[20px]">close</span>
      </button>
    </div>

    <nav class="flex-1 overflow-y-auto py-4 space-y-1 font-label">
      <router-link
        to="/"
        exact-active-class="bg-secondary/40 border-r-4 border-tertiary"
        class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors"
        :class="collapsed ? 'lg:justify-center lg:px-0' : ''"
        :title="collapsed ? 'Dashboard' : undefined"
        @click="emit('close')"
      >
        <span class="material-icons-outlined text-[20px] shrink-0" :class="collapsed ? 'mr-3 lg:mr-0' : 'mr-3'">dashboard</span>
        <span class="truncate" :class="collapsed ? 'lg:hidden' : ''">Dashboard</span>
      </router-link>
      <router-link
        to="/pos"
        active-class="bg-secondary/40 border-r-4 border-tertiary"
        class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors"
        :class="collapsed ? 'lg:justify-center lg:px-0' : ''"
        :title="collapsed ? 'POS Kasir' : undefined"
        @click="emit('close')"
      >
        <span class="material-icons-outlined text-[20px] shrink-0" :class="collapsed ? 'mr-3 lg:mr-0' : 'mr-3'">point_of_sale</span>
        <span class="truncate" :class="collapsed ? 'lg:hidden' : ''">POS Kasir</span>
      </router-link>
      <router-link
        to="/deliveries"
        active-class="bg-secondary/40 border-r-4 border-tertiary"
        class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors"
        :class="collapsed ? 'lg:justify-center lg:px-0' : ''"
        :title="collapsed ? 'Tracking Delivery' : undefined"
        @click="emit('close')"
      >
        <span class="material-icons-outlined text-[20px] shrink-0" :class="collapsed ? 'mr-3 lg:mr-0' : 'mr-3'">local_shipping</span>
        <span class="truncate" :class="collapsed ? 'lg:hidden' : ''">Tracking Delivery</span>
      </router-link>

      <div v-if="authStore.isAdmin" class="mt-6 mb-2" :class="collapsed ? 'lg:mt-4 lg:pt-3 lg:border-t lg:border-secondary/20' : ''">
        <div class="px-6 mb-2 text-label-caps text-secondary uppercase tracking-wider" :class="collapsed ? 'lg:hidden' : ''">Management</div>
        <router-link
          to="/products"
          active-class="bg-secondary/40 border-r-4 border-tertiary"
          class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors"
          :class="collapsed ? 'lg:justify-center lg:px-0' : ''"
          :title="collapsed ? 'Products' : undefined"
          @click="emit('close')"
        >
          <span class="material-icons-outlined text-[20px] shrink-0" :class="collapsed ? 'mr-3 lg:mr-0' : 'mr-3'">inventory_2</span>
          <span class="truncate" :class="collapsed ? 'lg:hidden' : ''">Products</span>
        </router-link>
        <router-link
          to="/categories"
          active-class="bg-secondary/40 border-r-4 border-tertiary"
          class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors"
          :class="collapsed ? 'lg:justify-center lg:px-0' : ''"
          :title="collapsed ? 'Categories' : undefined"
          @click="emit('close')"
        >
          <span class="material-icons-outlined text-[20px] shrink-0" :class="collapsed ? 'mr-3 lg:mr-0' : 'mr-3'">category</span>
          <span class="truncate" :class="collapsed ? 'lg:hidden' : ''">Categories</span>
        </router-link>
        <router-link
          to="/inventory"
          active-class="bg-secondary/40 border-r-4 border-tertiary"
          class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors"
          :class="collapsed ? 'lg:justify-center lg:px-0' : ''"
          :title="collapsed ? 'Inventory' : undefined"
          @click="emit('close')"
        >
          <span class="material-icons-outlined text-[20px] shrink-0" :class="collapsed ? 'mr-3 lg:mr-0' : 'mr-3'">warehouse</span>
          <span class="truncate" :class="collapsed ? 'lg:hidden' : ''">Inventory</span>
        </router-link>
        <router-link
          to="/transactions"
          active-class="bg-secondary/40 border-r-4 border-tertiary"
          class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors"
          :class="collapsed ? 'lg:justify-center lg:px-0' : ''"
          :title="collapsed ? 'Riwayat Penjualan' : undefined"
          @click="emit('close')"
        >
          <span class="material-icons-outlined text-[20px] shrink-0" :class="collapsed ? 'mr-3 lg:mr-0' : 'mr-3'">receipt_long</span>
          <span class="truncate" :class="collapsed ? 'lg:hidden' : ''">Riwayat Penjualan</span>
        </router-link>

        <div class="px-6 mt-6 mb-2 text-label-caps text-secondary uppercase tracking-wider" :class="collapsed ? 'lg:hidden' : ''">Reports</div>
        <div v-if="collapsed" class="hidden lg:block my-3 mx-3 border-t border-secondary/20"></div>
        <router-link
          to="/reports/daily"
          active-class="bg-secondary/40 border-r-4 border-tertiary"
          class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors"
          :class="collapsed ? 'lg:justify-center lg:px-0' : ''"
          :title="collapsed ? 'Laporan Harian' : undefined"
          @click="emit('close')"
        >
          <span class="material-icons-outlined text-[20px] shrink-0" :class="collapsed ? 'mr-3 lg:mr-0' : 'mr-3'">analytics</span>
          <span class="truncate" :class="collapsed ? 'lg:hidden' : ''">Laporan Harian</span>
        </router-link>
        <router-link
          to="/reports/financial"
          active-class="bg-secondary/40 border-r-4 border-tertiary"
          class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors"
          :class="collapsed ? 'lg:justify-center lg:px-0' : ''"
          :title="collapsed ? 'Laporan Keuangan' : undefined"
          @click="emit('close')"
        >
          <span class="material-icons-outlined text-[20px] shrink-0" :class="collapsed ? 'mr-3 lg:mr-0' : 'mr-3'">account_balance</span>
          <span class="truncate" :class="collapsed ? 'lg:hidden' : ''">Laporan Keuangan</span>
        </router-link>

        <div class="px-6 mt-6 mb-2 text-label-caps text-secondary uppercase tracking-wider" :class="collapsed ? 'lg:hidden' : ''">System</div>
        <div v-if="collapsed" class="hidden lg:block my-3 mx-3 border-t border-secondary/20"></div>
        <router-link
          to="/users"
          active-class="bg-secondary/40 border-r-4 border-tertiary"
          class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors"
          :class="collapsed ? 'lg:justify-center lg:px-0' : ''"
          :title="collapsed ? 'Users' : undefined"
          @click="emit('close')"
        >
          <span class="material-icons-outlined text-[20px] shrink-0" :class="collapsed ? 'mr-3 lg:mr-0' : 'mr-3'">people</span>
          <span class="truncate" :class="collapsed ? 'lg:hidden' : ''">Users</span>
        </router-link>
      </div>

      <div v-else class="mt-6 mb-2" :class="collapsed ? 'lg:mt-4 lg:pt-3 lg:border-t lg:border-secondary/20' : ''">
        <div class="px-6 mt-6 mb-2 text-label-caps text-secondary uppercase tracking-wider" :class="collapsed ? 'lg:hidden' : ''">Reports</div>
        <router-link
          to="/reports/daily"
          active-class="bg-secondary/40 border-r-4 border-tertiary"
          class="flex items-center px-6 py-3 text-body-sm hover:bg-secondary/20 transition-colors"
          :class="collapsed ? 'lg:justify-center lg:px-0' : ''"
          :title="collapsed ? 'Laporan Harian' : undefined"
          @click="emit('close')"
        >
          <span class="material-icons-outlined text-[20px] shrink-0" :class="collapsed ? 'mr-3 lg:mr-0' : 'mr-3'">analytics</span>
          <span class="truncate" :class="collapsed ? 'lg:hidden' : ''">Laporan Harian</span>
        </router-link>
      </div>
    </nav>

    <div class="p-4 border-t border-secondary/30 text-center shrink-0" :class="collapsed ? 'lg:p-3' : ''">
      <div :class="collapsed ? 'lg:hidden' : ''">
        <div class="text-label-caps text-secondary mb-1">Logged in as</div>
        <div class="font-body text-body-sm font-bold truncate mb-3">{{ authStore.user?.full_name }}</div>
      </div>
      <button
        type="button"
        class="w-full bg-secondary/20 hover:bg-red-500/80 py-2 rounded-sm text-label-caps transition-colors flex items-center justify-center gap-2"
        :title="collapsed ? 'Logout' : undefined"
        @click="logout"
      >
        <span class="material-icons-outlined text-[18px]" :class="collapsed ? 'hidden lg:inline' : 'hidden'">logout</span>
        <span :class="collapsed ? 'lg:hidden' : ''">LOGOUT</span>
      </button>
    </div>
  </aside>
</template>

<script setup>
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'

defineProps({
  mobileOpen: { type: Boolean, default: false },
  collapsed: { type: Boolean, default: false }
})

const emit = defineEmits(['close'])

const authStore = useAuthStore()
const router = useRouter()

const logout = () => {
  emit('close')
  authStore.logout()
  router.push('/login')
}
</script>

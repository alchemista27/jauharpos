<template>
  <div class="flex h-dvh overflow-hidden bg-neutral text-primary">
    <AppSidebar
      v-if="authStore.isAuthenticated"
      :mobile-open="isMobileSidebarOpen"
      :collapsed="isDesktopSidebarCollapsed"
      @close="isMobileSidebarOpen = false"
    />
    <div class="flex-1 min-w-0 flex flex-col overflow-hidden">
      <AppHeader
        v-if="authStore.isAuthenticated"
        :sidebar-collapsed="isDesktopSidebarCollapsed"
        @toggle-sidebar="toggleSidebar"
      />
      <main class="flex-1 overflow-x-hidden overflow-y-auto bg-neutral p-4 md:p-6">
        <router-view />
      </main>
    </div>
  </div>
</template>

<script setup>
import { onMounted, onUnmounted, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import AppSidebar from '@/components/common/AppSidebar.vue'
import AppHeader from '@/components/common/AppHeader.vue'

const authStore = useAuthStore()
const route = useRoute()

const DESKTOP_BREAKPOINT = 1024
const isMobileSidebarOpen = ref(false)
const isDesktopSidebarCollapsed = ref(localStorage.getItem('sidebar_collapsed') === 'true')

const toggleSidebar = () => {
  if (window.innerWidth >= DESKTOP_BREAKPOINT) {
    isDesktopSidebarCollapsed.value = !isDesktopSidebarCollapsed.value
    localStorage.setItem('sidebar_collapsed', String(isDesktopSidebarCollapsed.value))
  } else {
    isMobileSidebarOpen.value = !isMobileSidebarOpen.value
  }
}

const handleKeydown = (e) => {
  if (e.key === 'Escape' && isMobileSidebarOpen.value) {
    isMobileSidebarOpen.value = false
  }
}

const handleResize = () => {
  if (window.innerWidth >= DESKTOP_BREAKPOINT && isMobileSidebarOpen.value) {
    isMobileSidebarOpen.value = false
  }
}

watch(() => route.fullPath, () => {
  isMobileSidebarOpen.value = false
})

onMounted(() => {
  if (authStore.isAuthenticated) {
    authStore.fetchProfile()
  }
  window.addEventListener('keydown', handleKeydown)
  window.addEventListener('resize', handleResize)
})

onUnmounted(() => {
  window.removeEventListener('keydown', handleKeydown)
  window.removeEventListener('resize', handleResize)
})
</script>

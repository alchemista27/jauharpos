<template>
  <div class="flex h-screen bg-neutral text-primary">
    <AppSidebar v-if="authStore.isAuthenticated" />
    <div class="flex-1 flex flex-col overflow-hidden">
      <AppHeader v-if="authStore.isAuthenticated" />
      <main class="flex-1 overflow-x-hidden overflow-y-auto bg-neutral p-6">
        <router-view />
      </main>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import AppSidebar from '@/components/common/AppSidebar.vue'
import AppHeader from '@/components/common/AppHeader.vue'

const authStore = useAuthStore()

onMounted(() => {
  if (authStore.isAuthenticated) {
    authStore.fetchProfile()
  }
})
</script>

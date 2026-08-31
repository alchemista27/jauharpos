<template>
  <header class="h-16 bg-surface border-b border-border flex items-center justify-between px-6 shadow-sm z-10">
    <div class="font-body text-body-lg font-medium text-primary">
      {{ $route.name ? $route.name.charAt(0).toUpperCase() + $route.name.slice(1) : '' }}
    </div>
    <div class="flex items-center space-x-4">
      <div class="text-sm">
        <span class="font-semibold">{{ authStore.user?.full_name }}</span>
        <span class="text-secondary ml-2 badge-neutral px-2 py-0.5 rounded-sm text-xs">{{ authStore.user?.role }}</span>
      </div>
      <button @click="logout" class="button-secondary p-2 flex items-center justify-center rounded-full hover:bg-neutral">
        <span class="material-icons-outlined text-[20px]">logout</span>
      </button>
    </div>
  </header>
</template>
<script setup>
import { useAuthStore } from '@/stores/auth'
import { useRouter, useRoute } from 'vue-router'

const authStore = useAuthStore()
const router = useRouter()
const route = useRoute()

const logout = () => {
  authStore.logout()
  router.push('/login')
}
</script>

<template>
  <div class="min-h-dvh bg-neutral flex items-center justify-center p-4">
    <div class="bg-surface border border-border rounded-lg shadow-lg w-full max-w-md p-5 sm:p-8">
      <div class="text-center mb-8">
        <h1 class="font-display font-bold text-h3 text-primary tracking-wide">JAUHAR POS</h1>
        <p class="font-body text-body-sm text-secondary mt-2">Masuk ke akun Anda</p>
      </div>

      <form @submit.prevent="handleLogin" class="space-y-6">
        <div>
          <label class="block font-label text-label-md text-primary mb-1">Username</label>
          <input 
            v-model="form.username" 
            type="text" 
            required
            class="w-full bg-surface text-primary border border-border rounded-sm px-3.5 py-2.5 font-body focus:border-tertiary focus:ring-2 focus:ring-tertiary/30 outline-none transition-all"
            placeholder="Masukkan username"
          >
        </div>

        <div>
          <label class="block font-label text-label-md text-primary mb-1">Password</label>
          <input 
            v-model="form.password" 
            type="password" 
            required
            class="w-full bg-surface text-primary border border-border rounded-sm px-3.5 py-2.5 font-body focus:border-tertiary focus:ring-2 focus:ring-tertiary/30 outline-none transition-all"
            placeholder="Masukkan password"
          >
        </div>

        <button 
          type="submit" 
          :disabled="isLoading"
          class="w-full bg-tertiary text-on-tertiary font-label text-label-md rounded-sm px-5 py-3 hover:brightness-90 transition-all disabled:opacity-50 flex justify-center items-center"
        >
          <span v-if="isLoading" class="material-icons-outlined animate-spin mr-2">refresh</span>
          {{ isLoading ? 'Memproses...' : 'Masuk' }}
        </button>
      </form>
    </div>
    
    <Toast 
      :show="toast.show" 
      :type="toast.type" 
      :title="toast.title" 
      :message="toast.message" 
      @close="toast.show = false"
    />
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import Toast from '@/components/common/Toast.vue'

const router = useRouter()
const authStore = useAuthStore()

const form = reactive({ username: '', password: '' })
const isLoading = ref(false)
const toast = reactive({ show: false, type: 'error', title: '', message: '' })

const handleLogin = async () => {
  isLoading.value = true
  toast.show = false
  
  try {
    await authStore.login(form.username, form.password)
    if (authStore.isAdmin) {
      router.push('/')
    } else {
      router.push('/pos')
    }
  } catch (error) {
    toast.title = 'Login Gagal'
    toast.message = typeof error === 'string' ? error : 'Terjadi kesalahan pada server'
    toast.type = 'error'
    toast.show = true
  } finally {
    isLoading.value = false
  }
}
</script>

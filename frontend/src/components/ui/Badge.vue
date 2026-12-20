<template>
  <span :class="cn('inline-flex items-center rounded-full border border-border px-2.5 py-0.5 text-xs font-semibold transition-colors', props.class)">
    <slot />
  </span>
</template>

<script setup>
import { cn } from '@/lib/utils'

const props = defineProps({ class: { type: String, default: '' } })
</script>

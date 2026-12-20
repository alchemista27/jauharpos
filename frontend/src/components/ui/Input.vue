<template>
  <input v-bind="$attrs" :value="props.modelValue" @input="emit('update:modelValue', $event.target.value)" :class="cn('flex h-10 w-full rounded-md border border-border bg-surface px-3 py-2 text-sm text-primary outline-none placeholder:text-secondary focus-visible:ring-2 focus-visible:ring-tertiary disabled:cursor-not-allowed disabled:opacity-50', props.class)">
</template>

<script setup>
import { cn } from '@/lib/utils'

const props = defineProps({ class: { type: String, default: '' }, modelValue: { type: [String, Number], default: '' } })
const emit = defineEmits(['update:modelValue'])
</script>

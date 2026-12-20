<template>
  <button :type="type" :disabled="disabled" :class="classes">
    <slot />
  </button>
</template>

<script setup>
import { computed } from 'vue'
import { cva } from 'class-variance-authority'
import { cn } from '@/lib/utils'

const props = defineProps({
  type: { type: String, default: 'button' },
  variant: { type: String, default: 'default' },
  size: { type: String, default: 'default' },
  disabled: Boolean,
  class: { type: String, default: '' }
})

const buttonVariants = cva('inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-tertiary disabled:pointer-events-none disabled:opacity-50', {
  variants: {
    variant: {
      default: 'bg-tertiary text-white hover:bg-tertiary/90',
      secondary: 'bg-secondary text-white hover:bg-secondary/90',
      outline: 'border border-border bg-surface text-primary hover:bg-neutral',
      ghost: 'text-secondary hover:bg-neutral hover:text-primary',
      destructive: 'bg-red-600 text-white hover:bg-red-700'
    },
    size: {
      default: 'h-10 px-4 py-2',
      sm: 'h-9 rounded-md px-3',
      lg: 'h-11 rounded-md px-8',
      icon: 'h-10 w-10'
    }
  },
  defaultVariants: { variant: 'default', size: 'default' }
})

const classes = computed(() => cn(buttonVariants({ variant: props.variant, size: props.size }), props.class))
</script>

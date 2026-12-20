<template>
  <div class="w-full max-w-full overflow-x-auto bg-surface border border-border rounded-md shadow-sm">
    <table class="min-w-full w-full text-left border-collapse">
      <thead>
        <tr class="bg-neutral/50 border-b border-border text-label-caps text-secondary uppercase font-label">
          <th v-for="col in columns" :key="col.key" class="py-2.5 px-3 sm:py-3 sm:px-4 whitespace-nowrap">{{ col.label }}</th>
        </tr>
      </thead>
      <tbody class="font-body text-body-sm">
        <tr v-if="!data || data.length === 0">
          <td :colspan="columns.length" class="py-8 px-4 text-center text-secondary">
            Belum ada data.
          </td>
        </tr>
        <tr v-else v-for="row in data" :key="row.id" class="border-b border-border last:border-b-0 hover:bg-neutral/50 transition-colors">
          <td v-for="col in columns" :key="col.key" class="py-2.5 px-3 sm:py-3 sm:px-4 whitespace-nowrap">
            <slot :name="col.key" :item="row">{{ row[col.key] }}</slot>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
<script setup>
defineProps({
  columns: { type: Array, required: true },
  data: { type: Array, required: true }
})
</script>

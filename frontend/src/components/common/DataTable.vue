<template>
  <div class="overflow-x-auto bg-surface border border-border rounded-md shadow-sm">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="bg-neutral/50 border-b border-border text-label-caps text-secondary uppercase font-label">
          <th v-for="col in columns" :key="col.key" class="py-3 px-4">{{ col.label }}</th>
        </tr>
      </thead>
      <tbody class="font-body text-body-sm">
        <tr v-for="row in data" :key="row.id" class="border-b border-border hover:bg-neutral/50 transition-colors">
          <td v-for="col in columns" :key="col.key" class="py-3 px-4">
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

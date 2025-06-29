<template>
  <div class="flex gap-4 overflow-x-auto p-4">
    <Column
        v-for="column in columns"
        :key="column.id"
        :column="column"
    />
  </div>
</template>

<script setup>
import Column from './Column.vue'

defineProps({
  columns: Array
})
</script>

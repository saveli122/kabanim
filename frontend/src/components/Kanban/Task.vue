<template>
  <div class="bg-gray-700 p-3 rounded mb-2 shadow hover:bg-gray-600
  transition cursor-pointer">
    {{ task }}
  </div>
</template>

<script setup>
defineProps({
  task: String
})
</script>

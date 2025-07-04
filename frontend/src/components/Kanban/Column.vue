<template>
  <div class="bg-gray-500 p-4 rounded-lg shadow">
    <h2 class="text-xl font-semibold mb-4">{{ title }}</h2>
    <slot />
  </div>
</template>

<script setup>
defineProps({
  title: String
})
</script>

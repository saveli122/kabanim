<template>
  <div class="bg-white shadow rounded p-2 cursor-grab">
    {{ task.title }}
  </div>
</template>

<script setup>
defineProps({
  task: Object
})
</script>

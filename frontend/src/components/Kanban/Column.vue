<template>
  <div class="bg-gray-200 p-4 rounded min-w-[250px]">
    <h3 class="font-bold mb-4">{{ column.name }}</h3>

    <Draggable
        v-model="localTasks"
        group="tasks"
        item-key="id"
        class="space-y-2"
        :clone="cloneTask"
    >
      <template #item="{ element }">
        <Task :task="element" />
      </template>
      <template #header />
    </Draggable>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import Draggable from 'vuedraggable'
import Task from './Task.vue'

const props = defineProps({
  column: Object
})

const localTasks = ref([...props.column.tasks])

watch(localTasks, (newVal) => {
  props.column.tasks.splice(0, props.column.tasks.length, ...newVal)
})

function cloneTask(task) {
  return { ...task }
}
</script>

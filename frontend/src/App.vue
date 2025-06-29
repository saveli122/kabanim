<template>
  <Board :columns="columns" />
</template>

<script setup>
import { ref } from 'vue'
import Board from './components/Kanban/Board.vue'

const columns = ref([
  {
    id: 1,
    name: 'Backlog',
    tasks: [
      { id: 101, title: 'Настроить проект' },
      { id: 102, title: 'Создать компоненты' }
    ]
  },
  {
    id: 2,
    name: 'In Progress',
    tasks: [{id: 103, title: 'Drag&Drop'}]
  },
  {
    id: 3,
    name: 'Done',
    tasks: []
  }
])
</script>

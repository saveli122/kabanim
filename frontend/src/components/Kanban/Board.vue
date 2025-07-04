<template>
  <div class="grid grid-cols-1 md:grid-cols-4 gap-4 p-4 bg-gray-900 min-h-[50vh]
  text-white">
    <Column title="Бэклог">
    <Task task="Сделать структуру проекта" />
    <Task task="Настроить Tailwind" />
    </Column>
    <Column title="В работе" />
    <Column title="Тестирование" />
    <Column title="Готово" />
  </div>
</template>

<script setup>

import Column from './Column.vue';
import Task from "./Task.vue";

</script>

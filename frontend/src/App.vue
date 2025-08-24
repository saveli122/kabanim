<template>

</template>

<script setup>
//import Board from './components/Kanban/Board.vue'
import axios from 'axios';

axios.defaults.baseURL = "http://localhost:8080";
axios.defaults.withCredentials = true;
axios.defaults.withXSRFToken = true;
axios.defaults.headers.common["Accept"] = "application/json";


await axios.get("/sanctum/csrf-cookie");

await axios.post('/api/login', { email:'demo@example.com', password:'Demo12345'});


const me = await axios.get("/api/me");
console.log(me.data);

// Выход
await axios.post("/api/logout");


</script>

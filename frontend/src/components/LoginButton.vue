<template>
  <div>
    <button
        class="px-4 py-2 bg-blue-500 text-white rounded"
        @click="showLogin = true"
    >
      Войти
    </button>

    <div
        v-if="showLogin"
        class="fixed inset-0  bg-opacity-50 flex items-center justify-center"
    >
      <div class="bg-white p-6 rounded-lg w-96">
        <h2 class="text-xl text-black mb-4">Авторизация</h2>
        <form @submit.prevent="login">
          <div class="mb-3">
            <label class="block mb-1 text-black">Email</label>
            <input
                v-model="email"
                type="email"
                class="w-full border px-2 py-1 rounded border-blue-600 text-black"
                required
            />
          </div>
          <div class="mb-3">
            <label class="block mb-1 text-black">Пароль</label>
            <input
                v-model="password"
                type="password"
                class="w-full border px-2 py-1 rounded border-blue-600 text-black"
                required
            />
          </div>
          <div class="flex justify-end gap-2">
            <button
                type="button"
                class="px-3 py-1 border rounded bg-blue-600"
                @click="showLogin = false"
            >
              Отмена
            </button>
            <button
                type="submit"
                class="px-3 py-1 bg-blue-600 text-white rounded"
            >
              Войти
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from "vue"
import axios from "axios"

const showLogin = ref(false)
const email = ref("")
const password = ref("")

axios.defaults.withCredentials = true;
axios.defaults.withXSRFToken = true;
axios.defaults.headers.common["Accept"] = "application/json";

//todo Вынеси ссылки
axios.get("http://localhost:8080/sanctum/csrf-cookie");
const login = async () => {
  try {
    const { data } = await axios.post("http://localhost:8080/api/login", {
      email: email.value,
      password: password.value,
    })
    localStorage.setItem("token", data.token)
    showLogin.value = false
    alert("Успешный вход!")
  } catch (error) {
    alert("Ошибка авторизации")
  }
}
</script>

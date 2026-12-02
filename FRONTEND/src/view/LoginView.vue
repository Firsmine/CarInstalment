<script setup>
import { ref } from "vue";
import { useAuthStore } from "../stores/auth";

const authStore = useAuthStore();
const id_card_number = ref("");
const password = ref("");
const errorMessage = ref("");
const loading = ref(false);

async function handleLogin() {
  errorMessage.value = "";
  loading.value = true;

  try {
    await authStore.login(id_card_number.value, password.value);
  } catch {
    errorMessage.value = "Login failed. Email or password is incorrect";
  } finally {
    loading.value = false;
  }
}
</script>

<template>
  <main>
    <!-- S: Header -->
    <header class="jumbotron">
      <div class="container text-center">
        <h1 class="display-4">Installment Cars</h1>
      </div>
    </header>
    <!-- E: Header -->

    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-6">
          <form class="card card-default">
            <div class="card-header">
              <h4 class="mb-0">Login</h4>
            </div>
            <form @submit.prevent="handleLogin" class="card-body">
              <div class="form-group row align-items-center">
                <div class="col-4 text-right">ID Card Number</div>
                <div class="col-8">
                  <input
                    v-model="id_card_number"
                    type="text"
                    class="form-control"
                  />
                </div>
              </div>
              <div class="form-group row align-items-center">
                <div class="col-4 text-right">Password</div>
                <div class="col-8">
                  <input
                    v-model="password"
                    type="password"
                    class="form-control"
                  />
                </div>
              </div>
              <div v-if="errorMessage">
                {{ errorMessage }}
              </div>
              <div class="form-group row align-items-center mt-4">
                <div class="col-4"></div>
                <div class="col-8">
                  <button class="btn btn-primary" type="submit">
                    {{ loading ? "Logging in" : "Login" }}
                  </button>
                </div>
              </div>
            </form>
          </form>
        </div>
      </div>
    </div>
  </main>
</template>

<script setup>
import { ref } from "vue";
import { useAuthStore } from "../stores/auth";
import { useRouter } from "vue-router";

const router = useRouter();
const authStore = useAuthStore();
const isLoggingOut = ref(false);
const { user, isLoggedIn } = authStore;

async function handleAuthClick() {
  if (!isLoggedIn.value) {
    router.push({ name: "login" });
    return;
  }

  isLoggingOut.value = true;
  try {
    await authStore.logout();
  } catch {
    console.error("Logout failed", error);
    alert(error.response?.data?.message || "Failed to logout");
  } finally {
    isLoggingOut.value = false;
  }
}
</script>
<template>
  <!-- navbar regis n validation -->
  <!-- <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-primary">
    <div class="container">
      <RouterLink to="/dashboard" class="navbar-brand" href="#"
        >Installment Cars</RouterLink
      >
      <button
        class="navbar-toggler"
        type="button"
        data-toggle="collapse"
        data-target="#navbarsExampleDefault"
        aria-controls="navbarsExampleDefault"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarsExampleDefault">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <a class="nav-link" href="#">Login</a>
          </li>
        </ul>
      </div>
    </div>
  </nav> -->

  <!-- main nav -->
  <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-primary">
    <div class="container">
      <RouterLink to="/dashboard" class="navbar-brand" href="#"
        >Installment Cars</RouterLink
      >
      <button
        class="navbar-toggler"
        type="button"
        data-toggle="collapse"
        data-target="#navbarsExampleDefault"
        aria-controls="navbarsExampleDefault"
        aria-expanded="false"
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarsExampleDefault">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <a class="nav-link" href="#">{{ user?.name || "guest" }}</a>
          </li>
          <li class="nav-item">
            <button
              class="nav-link"
              type="button"
              @click="handleAuthClick"
              :disabled="isLoggingOut"
            >
              {{
                !isLoggedIn
                  ? "Login"
                  : isLoggingOut
                    ? "Logging out..."
                    : "Logout"
              }}
            </button>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</template>

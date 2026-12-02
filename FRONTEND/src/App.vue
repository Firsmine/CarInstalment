<script setup>
import NavBar from "./components/NavBar.vue";
import Footer from "./components/Footer.vue";
import { RouterView } from "vue-router";
</script>

<template>
  <div class="container">
    <NavBar />
    <div class="main">
      <RouterView />
    </div>
    <Footer />
  </div>
</template>

<style scoped></style>

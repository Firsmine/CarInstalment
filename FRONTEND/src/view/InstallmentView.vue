<script setup>
import { onMounted } from "vue";
import { useRouter } from "vue-router";
import { useInstalmentStore } from "../stores/instalment";

const router = useRouter();
const { installments, loading, error, getInstalment } = useInstalmentStore();

onMounted(async () => {
  try {
    await getInstalment();
    console.log("Installments:", installments.value);
  } catch (err) {
    console.error("Failed to load installments:", err);
  }
});
function goToDetail(id) {
  console.log("Clicked ID:", id);
  if (id == null) {
    console.error("Installment ID is missing!");
    return;
  }
  router.push({
    name: "installmentDetail",
    params: { id: id },
  });
}
</script>
<template>
  <main>
    <!-- S: Header -->
    <header class="jumbotron">
      <div class="container">
        <h1 class="display-4">Cars</h1>
      </div>
    </header>
    <!-- E: Header -->

    <div class="container mb-5">
      <div class="section-header mb-4">
        <h4 class="section-title text-muted font-weight-normal">
          List of Cars
        </h4>
      </div>

      <!-- <div v-if="loading">Loading installments...</div> -->
      <!-- Error -->
      <!-- <div v-else-if="error" class="alert alert-danger">
        {{ instalmentStore.error }}
      </div> -->
      <!-- Empty -->
      <!-- <div
        v-else-if="installments.length === 0"
        class="alert alert-info"
      >
        No installments available.
      </div> -->

      <div class="section-body">
        <article v-for="item in installments" :key="item.id" class="spot">
          <div class="row">
            <div class="col-5">
              <h5 class="text-primary">{{ item.cars }}</h5>
              <span class="text-muted">{{ item.description }}</span>
            </div>
            <div class="col-4">
              <h5>Available Month</h5>
              <span
                v-for="month in item.available_month"
                :key="month.month"
                class="text-muted"
                >{{ month.month }} Months
              </span>
            </div>
            <div class="col-3">
              <button
                @click="goToDetail(item.id)"
                class="btn btn-danger btn-lg btn-block"
              >
                Detail
              </button>
            </div>
          </div>
        </article>
        <!-- <article class="spot unavailable">
          <div class="row">
            <div class="col-5">
              <h5 class="text-primary">Nissan Livina</h5>
              <span class="text-muted">Family Cars for everyone</span>
            </div>
            <div class="col-4">
              <h5>Available Month</h5>
              <span class="text-muted">12 Months, 24 Months</span>
            </div>
            <div class="col-3">
              <div class="bg-success text-white p-2">
                Vacancies have been submitted
              </div>
            </div>
          </div>
        </article>

        <article class="spot unavailable">
          <div class="row">
            <div class="col-5">
              <h5 class="text-primary">Toyota FT 86</h5>
              <span class="text-muted">Toyota FT 86 car is the best</span>
            </div>
            <div class="col-4">
              <h5>Available Month</h5>
              <span class="text-muted">12 Months, 24 Months, 48 Months</span>
            </div>
            <div class="col-3">
              <button class="btn btn-danger btn-lg btn-block">Detail</button>
            </div>
          </div>
        </article> -->
      </div>
    </div>
  </main>
</template>

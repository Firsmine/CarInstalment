<script setup>
import { ref, onMounted, computed } from "vue";
import { useRouter, useRoute } from "vue-router";
import { useInstalmentStore } from "../stores/instalment";
import { useApplicationStore } from "../stores/application";

const router = useRouter();
const route = useRoute();
const { installmentDetail, getInstalmentDetail } = useInstalmentStore();
const applicationStore = useApplicationStore();
const id = Number(route.params.id);
const errorMessage = ref("");
const loading = ref(false);
const form = ref({
  installment_id: id,
  months: "",
  notes: "",
});
const selectedMonth = computed(() => {
  return installmentDetail.value?.available_month?.find(
    (month) => Number(month.month) === Number(form.value.months),
  );
});

onMounted(async () => {
  loading.value = true;
  errorMessage.value = "";
  try {
    await getInstalmentDetail(id);
  } catch (err) {
    errorMessage.value =
      err.response?.data?.message || "Failed to get instalment detail";
  } finally {
    loading.value = false;
  }
});

async function handleCreateApplication() {
  errorMessage.value = "";
  if (!form.value.months) {
    errorMessage.value = "Please select an installment month.";
    return;
  }
  loading.value = true;
  try {
    await applicationStore.createApplication(form.value);
    router.push("/dashboard");
  } catch (err) {
    errorMessage.value =
      err.response?.data?.message || "Create application failed";
    throw err;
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
        <div>
          <h1 class="display-4">
            {{ installmentDetail?.cars || "Installmwnt Detail" }}
          </h1>
          <span class="text-muted">Brand : {{ installmentDetail?.cars }}</span>
        </div>
      </div>
    </header>
    <!-- E: Header -->

    <div class="container">
      <div v-if="loading">Loading installment details...</div>

      <div v-else-if="errorMessage" class="alert alert-danger">
        {{ errorMessage }}
      </div>

      <div v-else-if="installmentDetail">
        <div class="row mb-3">
          <div class="col-md-12">
            <div class="form-group">
              <h3>Description</h3>
              {{ installmentDetail.description }}
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <h3>
                Price :
                <span class="badge badge-primary"
                  >Rp.
                  {{
                    Number(installmentDetail.price).toLocaleString("id-ID")
                  }}</span
                >
              </h3>
            </div>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-12">
            <div class="form-group">
              <h3>Select Months</h3>
              <select v-model="form.months" name="months" class="form-control">
                <option value="" disabled>Choose installment duration</option>
                <option
                  v-for="month in installmentDetail.available_month"
                  :key="month.id"
                  :value="month.month"
                >
                  {{ month.month }} Months
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <h3>
                Nominal/Month :
                <span class="badge badge-primary">{{
                  selectedMonth
                    ? "Rp. " +
                      Number(selectedMonth.nominal).toLocaleString("id-ID")
                    : "Select a month first"
                }}</span>
              </h3>
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <div class="d-flex align-items-center mb-3">
                <label class="mr-3 mb-0">Notes</label>
              </div>
              <textarea
                v-model="form.notes"
                class="form-control"
                cols="30"
                rows="6"
                placeholder="Explain why your installment should be approved"
              ></textarea>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group">
              <div class="d-flex align-items-center mb-3">
                <button
                  @click="handleCreateApplication"
                  type="submit"
                  class="btn btn-primary btn-lg"
                  :disabled="loading"
                >
                  {{ loading ? "Applying..." : "Apply" }}
                </button>
              </div>
              <div v-if="errorMessage">
                {{ errorMessage }}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
</template>

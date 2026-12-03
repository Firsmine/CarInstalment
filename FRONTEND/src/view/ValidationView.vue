<script setup>
import { ref } from "vue";
import { useValidationStore } from "../stores/validation";
import { useRouter } from "vue-router";

const router = useRouter();
const validationStore = useValidationStore();
const errorMessage = ref("");
const loading = ref(false);
const form = ref({
  job: "",
  job_description: "",
  income: "",
  reason_accept: "",
});

async function handleCreateValidation() {
  errorMessage.value = "";
  loading.value = true;

  try {
    const response = await validationStore.createValidation(form.value);
    router.push("/dashboard");
  } catch (err) {
    errorMessage.value =
      err.response?.data?.message || "Create validation failed";
  } finally {
    loading.value = false;
  }
}
</script>

<template>
  <main>
    <!-- S: Header -->
    <header class="jumbotron">
      <div class="container">
        <h1 class="display-4">Request Data Validation</h1>
      </div>
    </header>
    <!-- E: Header -->

    <div class="container">
      <form @submit.prevent="handleCreateValidation">
        <div class="row mb-4">
          <div class="col-md-6">
            <div class="form-group">
              <div class="d-flex align-items-center mb-3">
                <label class="mr-3 mb-0">Are you working?</label>
                <select class="form-control-sm">
                  <option value="yes">Yes, I have</option>
                  <option value="no">No</option>
                </select>
              </div>
              <input
                v-model="form.job"
                type="text"
                placeholder="Your Job"
                class="form-control mt-2 mb-2"
              />
              <textarea
                v-model="form.job_description"
                class="form-control"
                cols="30"
                rows="5"
                placeholder="describe what you do in your job"
              ></textarea>
              <input
                v-model="form.income"
                type="number"
                placeholder="Income (Rp)"
                class="form-control mt-2"
              />
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group">
              <div class="d-flex align-items-center mb-3">
                <label class="mr-3 mb-0">Reason Accepted</label>
              </div>
              <textarea
                v-model="form.reason_accept"
                class="form-control"
                cols="30"
                rows="6"
                placeholder="Explain why you should be accepted"
              ></textarea>
            </div>
          </div>
        </div>

        <button class="btn btn-primary" type="submit" :disabled="loading">
          {{ loading ? "Sending Request" : "Send Request" }}
        </button>
        <div v-if="errorMessage">
          {{ errorMessage }}
        </div>
      </form>
    </div>
  </main>
</template>

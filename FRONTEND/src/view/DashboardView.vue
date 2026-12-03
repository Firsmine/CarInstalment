<script setup>
import { ref, onMounted } from "vue";
import { useValidationStore } from "../stores/validation";
import { useApplicationStore } from "../stores/application";

// const validationStore = useValidationStore();
// const applicationStore = useApplicationStore();
const errorMessage = ref("");
const loading = ref(false);
const {
  applications,
  getApplication,
  error: applicationError,
} = useApplicationStore();
const {
  validations,
  getValidation,
  error: validationError,
} = useValidationStore();

onMounted(async () => {
  loading.value = true;
  try {
    await Promise.all([getValidation(), getApplication()]);
  } catch (err) {
    errorMessage.value = errorMessage.value =
      err.response?.data?.message ||
      validationError.value ||
      applicationError.value ||
      "Failed to load dashboard";
    console.error("dashboard error", err);
  } finally {
    loading.value = false;
  }
});
</script>

<template>
  <main>
    <!-- S: Header -->
    <header class="jumbotron">
      <div class="container">
        <h1 class="display-4">Dashboard</h1>
      </div>
    </header>
    <!-- E: Header -->

    <div class="container">
      <!-- S: Data Validation Section -->
      <section class="validation-section mb-5">
        <div class="section-header mb-3">
          <h4 class="section-title text-muted">My Data Validation</h4>
        </div>
        <div class="row">
          <!-- S: Link to Request Data Validation -->
          <div class="col-md-4">
            <div class="card card-default">
              <div class="card-header">
                <h5 class="mb-0">Data Validation</h5>
              </div>
              <div class="card-body">
                <RouterLink to="/validations" class="btn btn-primary btn-block"
                  >+ Request validation</RouterLink
                >
              </div>
            </div>
          </div>
          <!-- E: Link to Request Data Validation -->

          <!-- S: Society Data Validation Box (Pending) -->
          <div
            v-for="validation in validations"
            :key="validation.id"
            class="col-md-4"
          >
            <div class="card card-default">
              <div class="card-header border-0">
                <h5 class="mb-0">Data Validation</h5>
              </div>
              <div class="card-body p-0">
                <table class="table table-striped mb-0">
                  <tr>
                    <th>Status</th>
                    <td>
                      <span class="badge badge-info">{{
                        validation.status
                      }}</span>
                    </td>
                  </tr>
                  <tr>
                    <th>Job</th>
                    <td class="text-muted">{{ validation.job || "-" }}</td>
                  </tr>
                  <tr>
                    <th>Income/Month</th>
                    <td class="text-muted">
                      Rp. {{ validation.income || "-" }}
                    </td>
                  </tr>
                  <tr>
                    <th>Validator</th>
                    <td class="text-muted">
                      {{ validation.validator || "-" }}
                    </td>
                  </tr>
                  <tr>
                    <th>Validator Notes</th>
                    <td class="text-muted">
                      {{ validation.validator_notes || "-" }}
                    </td>
                  </tr>
                </table>
              </div>
            </div>
          </div>
          <!-- E: Society Data Validation Box (Pending) -->

          <!-- S: Society Data Validation Box (Accepted) -->
          <!-- <div class="col-md-4">
            <div class="card card-default">
              <div class="card-header border-0">
                <h5 class="mb-0">Data Validation</h5>
              </div>
              <div class="card-body p-0">
                <table class="table table-striped mb-0">
                  <tr>
                    <th>Status</th>
                    <td><span class="badge badge-success">Accepted</span></td>
                  </tr>
                  <tr>
                    <th>Job</th>
                    <td class="text-muted">Programmer</td>
                  </tr>
                  <tr>
                    <th>Income/Month</th>
                    <td class="text-muted">Rp. 3.000.000</td>
                  </tr>
                  <tr>
                    <th>Validator</th>
                    <td class="text-muted">Usman M.Ti</td>
                  </tr>
                  <tr>
                    <th>Validator Notes</th>
                    <td class="text-muted">siap kerja</td>
                  </tr>
                </table>
              </div>
            </div>
          </div> -->
          <!-- E: Society Data Validation Box (Accepted) -->
        </div>
      </section>
      <!-- E: Data Validation Section -->

      <!-- S: List Job Seekers Section -->
      <section class="validation-section mb-5">
        <div class="section-header mb-3">
          <div class="row">
            <div class="col-md-8">
              <h4 class="section-title text-muted">My Installment Cars</h4>
            </div>
            <div class="col-md-4">
              <RouterLink
                to="/installments"
                class="btn btn-primary btn-lg btn-block"
                >+ Add Installment Cars</RouterLink
              >
            </div>
          </div>
        </div>
        <div class="section-body">
          <div class="row mb-4">
            <!-- S: Installment Cars info -->
            <div class="col-md-12">
              <div class="alert alert-warning">
                Your validation must be approved by validator to Installment
                Cars.
              </div>
            </div>
            <!-- E: Installment Cars info -->

            <!-- S: Installment Cars Box (Registered) -->
            <div
              v-for="application in applications"
              :key="application.id"
              class="col-md-6"
            >
              <div class="card card-default">
                <div class="card-header border-0">
                  <h5 class="mb-0">
                    {{ application.car || "Unknown Car" }}
                  </h5>
                </div>
                <div class="card-body p-0">
                  <table class="table table-striped mb-0">
                    <tr>
                      <th>Description</th>
                      <td class="text-muted">
                        {{ application.description }}
                      </td>
                    </tr>
                    <tr>
                      <th>Price</th>
                      <td class="text-muted">
                        Rp. {{ application.price ?? "-" }}
                      </td>
                    </tr>
                    <tr>
                      <th>Installment</th>
                      <td class="text-muted">
                        {{ application.application?.month }} Months
                        <span class="badge badge-info">{{
                          application.application.apply_status
                        }}</span>
                      </td>
                    </tr>
                    <tr>
                      <th>Apply Date</th>
                      <td class="text-muted">
                        {{ application.application?.date }}
                      </td>
                    </tr>
                    <tr>
                      <th>Notes</th>
                      <td class="text-muted">
                        {{ application.application?.notes }}
                      </td>
                    </tr>
                  </table>
                </div>
              </div>
            </div>
            <!-- S: Installment Cars Box (Registered) -->
            <!-- S: Installment Cars Box (Registered) -->
            <!-- <div class="col-md-6">
              <div class="card card-default">
                <div class="card-header border-0">
                  <h5 class="mb-0">Nissan Livina</h5>
                </div>
                <div class="card-body p-0">
                  <table class="table table-striped mb-0">
                    <tr>
                      <th>Description</th>
                      <td class="text-muted">Family Cars for everyone</td>
                    </tr>
                    <tr>
                      <th>Price</th>
                      <td class="text-muted">Rp. 275.000.000</td>
                    </tr>
                    <tr>
                      <th>Installment</th>
                      <td class="text-muted">
                        24 Months
                        <span class="badge badge-success">Accepted</span>
                      </td>
                    </tr>
                    <tr>
                      <th>Apply Date</th>
                      <td class="text-muted">Desember 12, 2024</td>
                    </tr>
                    <tr>
                      <th>Notes</th>
                      <td class="text-muted">I want this one too.</td>
                    </tr>
                  </table>
                </div>
              </div>
            </div> -->
            <!-- S: Installment Cars Box (Registered) -->
          </div>
        </div>
      </section>
    </div>
  </main>
</template>

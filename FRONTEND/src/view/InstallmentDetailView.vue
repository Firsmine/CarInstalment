<template>
  <main>
    <NavBar />
    <!-- S: Header -->
    <header class="jumbotron">
      <div class="container text-center">
        <div>
          <h1 class="display-4">Toyota FT 86</h1>
          <span class="text-muted">Brand : Toyota</span>
        </div>
      </div>
    </header>
    <!-- E: Header -->

    <div class="container">
      <div class="row mb-3">
        <div class="col-md-12">
          <div class="form-group">
            <h3>Description</h3>
            Toyota FT 86 car is the best
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            <h3>
              Price : <span class="badge badge-primary">Rp. 900.000.000</span>
            </h3>
          </div>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-12">
          <div class="form-group">
            <h3>Select Months</h3>
            <select name="months" class="form-control">
              <option value="">12 Months</option>
              <option value="">24 Months</option>
              <option value="">48 Months</option>
              <option value="">50 Months</option>
              <option value="">55 Months</option>
            </select>
          </div>
        </div>
        <div class="col-md-12">
          <div class="form-group">
            <h3>
              Nominal/Month :
              <span class="badge badge-primary">Rp. 10.000.000</span>
            </h3>
          </div>
        </div>

        <div class="col-md-12">
          <div class="form-group">
            <div class="d-flex align-items-center mb-3">
              <label class="mr-3 mb-0">Notes</label>
            </div>
            <textarea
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
              <button class="btn btn-primary btn-lg">Apply</button>
            </div>
          </div>
        </div>
      </div>
    </div>
    <Footer />
  </main>
</template>
<script setup>
import Footer from "../components/Footer.vue";
import NavBar from "../components/NavBar.vue";
</script>

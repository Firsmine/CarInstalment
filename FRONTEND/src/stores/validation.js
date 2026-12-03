import { ref } from "vue";
import api from "../services/api";

const validations = ref([]);
const loading = ref(false);
const error = ref(null);

async function getValidation() {
  loading.value = true;
  error.value = null;
  try {
    const response = await api.get("/validations");
    validations.value = response.data.data.validation;
  } catch (err) {
    error.value =
      err.response?.data?.message || "Failed to get data validation";
    throw err;
  } finally {
    loading.value = false;
  }
}

async function createValidation(form) {
  loading.value = true;
  error.value = null;
  try {
    const response = await api.post("/validations", form);
    return response.data;
  } catch (err) {
    error.value = err.response?.data?.message || "Failed to make validation";
    throw err;
  } finally {
    loading.value = false;
  }
}

export function useValidationStore() {
  return {
    validations,
    loading,
    error,
    getValidation,
    createValidation,
  };
}

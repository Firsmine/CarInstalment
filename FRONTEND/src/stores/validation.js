import { ref } from "vue";
import api from "../services/api";

const validation = ref([]);
const loading = ref(false);
const error = red(null);

async function getValidation() {
  loading.value = true;
  error.value = null;
  try {
    const response = await api.get("/validation");
    validation.value = response.data;
  } catch (err) {
    error.value =
      err.response?.data?.message || "Failed to get data validation";
  } finally {
    loading.value = false;
  }
}

async function createValidation(form) {
  loading.value = true;
  error.value = "";
  try {
    const response = api.post("/validation", form);
    return response.data;
  } catch (err) {
    err.response?.data?.message || "Failed to make validation";
  } finally {
    loading.value = false;
  }
}

export function useValidationStore() {
  return {
    validation,
    loading,
    error,
    getValidation,
    createValidation,
  };
}

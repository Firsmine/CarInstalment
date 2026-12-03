import { ref } from "vue";
import api from "../services/api";

const applications = ref([]);
const loading = ref(false);
const error = ref(null);

async function getApplication() {
  loading.value = true;
  error.value = null;
  try {
    const response = await api.get("/applications");
    applications.value = response.data.data.installment;
  } catch (err) {
    error.value =
      err.response?.data?.message || "Failed to get application data";
    throw err;
  } finally {
    loading.value = false;
  }
}
async function createApplication(form) {
  loading.value = true;
  error.value = "";
  try {
    const response = await api.post("/applications", form);
    return response.data;
  } catch (err) {
    err.response?.data?.message || "Failed to create application";
    throw err;
  } finally {
    loading.value = false;
  }
}

export function useApplicationStore() {
  return {
    applications,
    loading,
    error,
    getApplication,
    createApplication,
  };
}

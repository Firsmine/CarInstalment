import { ref } from "vue";
import api from "../services/api";

const application = ref([]);
const loading = ref(false);
const error = ref(null);

async function getApplication() {
  loading.value = true;
  error.value = null;
  try {
    const response = await api.get("/applications");
    application.value = response.data;
  } catch (err) {
    error.value =
      err.response?.data?.message || "Failed to get application data";
  } finally {
    loading.value = false;
  }
}
async function createApplication(form) {
  loading.value = true;
  error.value = "";
  try {
    const response = api.post("/applications", form);
    return response.data;
  } catch (err) {
    err.response?.data?.message || "Failed to create application";
  } finally {
    loading.value = false;
  }
}

export function useApplicationStore() {
  return {
    application,
    loading,
    error,
    getApplication,
    createApplication,
  };
}

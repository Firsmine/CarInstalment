import { ref } from "vue";
import api from "../services/api";

const installment = ref([]);
const loading = ref(false);
const error = ref(null);

async function getInstalment() {
  loading.value = true;
  error.value = "";
  try {
    const response = await api.get("/installments");
    installment.value = response.data;
  } catch (err) {
    error.value =
      err.response?.data?.message || "Failed to get car installments";
  } finally {
    loading.value = false;
  }
}

async function getInstalmentDetail(id) {
  loading.value = true;
  error.value = "";
  try {
    const response = await api.get(`/installments/${id}`);
    installment.value = response.data;
  } catch (err) {
    error.value =
      err.response?.data?.message || "Failed to get car installment detail";
  } finally {
    loading.value = false;
  }
}

export function useInstalmentStore() {
  return {
    installment,
    loading,
    error,
    getInstalment,
    getInstalmentDetail,
  };
}

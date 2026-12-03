import { ref } from "vue";
import api from "../services/api";

const installments = ref([]);
const installmentDetail = ref(null);
const loading = ref(false);
const error = ref(null);

async function getInstalment() {
  loading.value = true;
  error.value = "";
  try {
    const response = await api.get("/instalment_cars");
    installments.value = response.data.data;
  } catch (err) {
    error.value =
      err.response?.data?.message || "Failed to get car installments";
    throw err;
  } finally {
    loading.value = false;
  }
}

async function getInstalmentDetail(id) {
  loading.value = true;
  error.value = "";
  try {
    const response = await api.get(`/instalment_cars/${id}`);
    installmentDetail.value = response.data.data;
  } catch (err) {
    error.value =
      err.response?.data?.message || "Failed to get car installment detail";
    throw err;
  } finally {
    loading.value = false;
  }
}

export function useInstalmentStore() {
  return {
    installments,
    installmentDetail,
    loading,
    error,
    getInstalment,
    getInstalmentDetail,
  };
}

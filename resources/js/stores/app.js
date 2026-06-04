import { defineStore } from 'pinia';
import { ref } from 'vue';
import axios from 'axios';

const API_URL = '/api';

export const useAppStore = defineStore('app', () => {
  const products = ref([]);
  const accounts = ref([]);
  const loading = ref(false);
  const error = ref(null);

  // Fetch all products
  const fetchProducts = async () => {
    loading.value = true;
    try {
      const response = await axios.get(`${API_URL}/products`);
      products.value = response.data;
      error.value = null;
    } catch (err) {
      error.value = err.message;
    } finally {
      loading.value = false;
    }
  };

  // Fetch all accounts
  const fetchAccounts = async () => {
    loading.value = true;
    try {
      const response = await axios.get(`${API_URL}/accounts`);
      accounts.value = response.data;
      error.value = null;
    } catch (err) {
      error.value = err.message;
    } finally {
      loading.value = false;
    }
  };

  // Create product
  const createProduct = async (data) => {
    try {
      const response = await axios.post(`${API_URL}/products`, data);
      products.value.push(response.data);
      error.value = null;
      return response.data;
    } catch (err) {
      error.value = err.message;
      throw err;
    }
  };

  // Update product
  const updateProduct = async (id, data) => {
    try {
      const response = await axios.put(`${API_URL}/products/${id}`, data);
      // update local list
      const idx = products.value.findIndex((p) => p.id === id);
      if (idx !== -1) products.value[idx] = response.data;
      error.value = null;
      return response.data;
    } catch (err) {
      error.value = err.message;
      throw err;
    }
  };

  // Delete product
  const deleteProduct = async (id) => {
    try {
      await axios.delete(`${API_URL}/products/${id}`);
      products.value = products.value.filter((p) => p.id !== id);
      error.value = null;
      return true;
    } catch (err) {
      error.value = err.message;
      throw err;
    }
  };

  // Create account
  const createAccount = async (data) => {
    try {
      const response = await axios.post(`${API_URL}/accounts`, data);
      accounts.value.push(response.data);
      error.value = null;
      return response.data;
    } catch (err) {
      error.value = err.message;
      throw err;
    }
  };

  // Add transaction
  const addTransaction = async (accountId, data) => {
    try {
      const response = await axios.post(`${API_URL}/accounts/${accountId}/transactions`, data);
      // Refresh accounts to get updated balance
      await fetchAccounts();
      error.value = null;
      return response.data;
    } catch (err) {
      error.value = err.message;
      throw err;
    }
  };

  return {
    products,
    accounts,
    loading,
    error,
    fetchProducts,
    fetchAccounts,
    createProduct,
    updateProduct,
    deleteProduct,
    createAccount,
    addTransaction,
  };
});

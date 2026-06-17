import { defineStore } from 'pinia';
import { ref } from 'vue';
import axios from 'axios';

const API_URL = '/api';

export const useAppStore = defineStore('app', () => {
  const products = ref([]);
  const users = ref([]);
  const accounts = ref([]);
  const loading = ref(false);
  const error = ref(null);


  const fetchProducts = async (silent = false) => {
    if (!silent) loading.value = true;
    try {
      const response = await axios.get(`${API_URL}/products`);
      products.value = response.data;
      error.value = null;
    } catch (err) {
      error.value = err.message;
    } finally {
      if (!silent) loading.value = false;
    }
  };


  const fetchAccounts = async (silent = false) => {
    if (!silent) loading.value = true;
    try {
      const response = await axios.get(`${API_URL}/accounts`);
      accounts.value = response.data;
      error.value = null;
    } catch (err) {
      error.value = err.message;
    } finally {
      if (!silent) loading.value = false;
    }
  };

  const fetchUsers = async (silent = false) => {
    if (!silent) loading.value = true;
    try {
      const response = await axios.get(`${API_URL}/users`);
      users.value = response.data;
      error.value = null;
    } catch (err) {
      error.value = err.message;
    } finally {
      if (!silent) loading.value = false;
    }
  };

  const dashboardChart = ref({ labels: null, sales: [] });

  const fetchDashboard = async (silent = false) => {
    if (!silent) loading.value = true;
    try {
      const response = await axios.get(`${API_URL}/dashboard`);
      products.value = response.data.products;
      accounts.value = response.data.accounts;
      dashboardChart.value = response.data.chartData;
      error.value = null;
    } catch (err) {
      error.value = err.message;
    } finally {
      if (!silent) loading.value = false;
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

  const updateProduct = async (id, data) => {
    try {
      let response;

      if (data instanceof FormData) {
        data.append('_method', 'PUT');
        response = await axios.post(`${API_URL}/products/${id}`, data);
      } else {
        response = await axios.put(`${API_URL}/products/${id}`, data);
      }

      const idx = products.value.findIndex((p) => p.id === id);
      if (idx !== -1) products.value[idx] = response.data;
      error.value = null;
      return response.data;
    } catch (err) {
      error.value = err.message;
      throw err;
    }
  };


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

  // Users
  const createUser = async (data) => {
    try {
      let response;
      if (data instanceof FormData) {
        response = await axios.post(`${API_URL}/users`, data);
      } else {
        response = await axios.post(`${API_URL}/users`, data);
      }
      users.value.push(response.data);
      error.value = null;
      return response.data;
    } catch (err) {
      error.value = err.message;
      throw err;
    }
  };

  const updateUser = async (id, data) => {
    try {
      let response;
      if (data instanceof FormData) {
        data.append('_method', 'PUT');
        response = await axios.post(`${API_URL}/users/${id}`, data);
      } else {
        response = await axios.put(`${API_URL}/users/${id}`, data);
      }
      const idx = users.value.findIndex((u) => u.id === id);
      if (idx !== -1) users.value[idx] = response.data;
      error.value = null;
      return response.data;
    } catch (err) {
      error.value = err.message;
      throw err;
    }
  };

  const deleteUser = async (id) => {
    try {
      await axios.delete(`${API_URL}/users/${id}`);
      users.value = users.value.filter((u) => u.id !== id);
      error.value = null;
      return true;
    } catch (err) {
      error.value = err.message;
      throw err;
    }
  };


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
    users,
    accounts,
    dashboardChart,
    loading,
    error,
    fetchProducts,
    fetchAccounts,
    fetchUsers,
    fetchDashboard,
    createProduct,
    updateProduct,
    deleteProduct,
    createAccount,
    addTransaction,
    createUser,
    updateUser,
    deleteUser,
  };
});

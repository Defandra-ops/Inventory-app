<template>
  <div>
    <h2 class="text-3xl font-bold text-gray-800 mb-6">My Wallet</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="card-surface p-6 rounded-3xl shadow-lg">
        <h3 class="text-xl font-semibold text-gray-700 mb-4">Account Balance</h3>
        <p class="text-4xl font-bold text-blue-600">{{ totalBalance }}</p>
        <p class="text-sm text-gray-500 mt-2">Total across all accounts</p>
      </div>
      <div class="card-surface p-6 rounded-3xl shadow-lg">
        <h3 class="text-xl font-semibold text-gray-700 mb-4">Total Accounts</h3>
        <p class="text-4xl font-bold text-green-600">{{ accounts.length }}</p>
        <p class="text-sm text-gray-500 mt-2">Active accounts</p>
      </div>
    </div>
    <div class="mt-8">
      <div class="card-surface p-6 rounded-3xl shadow-lg">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Account Details</h3>
        <div v-if="accounts.length" class="space-y-4">
          <div v-for="account in accounts" :key="account.id" class="border-l-4 border-blue-500 pl-4 py-2">
            <p class="font-semibold text-gray-700">{{ account.name }}</p>
            <p class="text-2xl font-bold text-blue-600">${{ account.balance }}</p>
          </div>
        </div>
        <p v-else class="text-gray-500">No accounts found</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const accounts = ref([]);
const totalBalance = ref(0);

onMounted(async () => {
  try {
    const response = await axios.get('/api/accounts');
    accounts.value = response.data.data || response.data;
    totalBalance.value = accounts.value.reduce((sum, acc) => sum + (acc.balance || 0), 0);
  } catch (error) {
    console.error('Failed to fetch accounts:', error);
  }
});
</script>

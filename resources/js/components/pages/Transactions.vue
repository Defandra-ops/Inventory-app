<template>
  <div>
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Transactions</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
      <div class="card-surface p-6 rounded-3xl shadow-lg">
        <h3 class="text-sm font-semibold text-gray-500 mb-2">Total Transactions</h3>
        <p class="text-4xl font-bold text-blue-600">{{ transactions.length }}</p>
      </div>
      <div class="card-surface p-6 rounded-3xl shadow-lg">
        <h3 class="text-sm font-semibold text-gray-500 mb-2">Total Income</h3>
        <p class="text-4xl font-bold text-green-600">${{ totalIncome }}</p>
      </div>
      <div class="card-surface p-6 rounded-3xl shadow-lg">
        <h3 class="text-sm font-semibold text-gray-500 mb-2">Total Expenses</h3>
        <p class="text-4xl font-bold text-red-600">${{ totalExpenses }}</p>
      </div>
    </div>

    <div class="card-surface p-6 rounded-3xl shadow-lg">
      <h3 class="text-lg font-semibold text-gray-700 mb-4">Recent Transactions</h3>
      <div v-if="transactions.length" class="space-y-3">
        <div v-for="transaction in transactions" :key="transaction.id" class="flex justify-between items-center border-b pb-3">
          <div>
            <p class="font-semibold text-gray-700">{{ transaction.account?.name }} - {{ transaction.description }}</p>
            <p class="text-sm text-gray-500">{{ formatDate(transaction.created_at) }}</p>
          </div>
          <p :class="transaction.type === 'credit' ? 'text-green-600 font-bold' : 'text-red-600 font-bold'">
            {{ transaction.type === 'credit' ? '+' : '-' }}${{ transaction.amount }}
          </p>
        </div>
      </div>
      <p v-else class="text-gray-500">No transactions found</p>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';

const transactions = ref([]);
const totalIncome = computed(() => transactions.value.reduce((sum, t) => sum + (t.type === 'credit' ? t.amount : 0), 0));
const totalExpenses = computed(() => transactions.value.reduce((sum, t) => sum + (t.type === 'debit' ? t.amount : 0), 0));

const formatDate = (date) => {
  return new Date(date).toLocaleDateString();
};

onMounted(async () => {
  try {
    const response = await axios.get('/api/dashboard/transactions');
    transactions.value = response.data.data || response.data;
  } catch (error) {
    console.error('Failed to fetch transactions:', error);
  }
});
</script>

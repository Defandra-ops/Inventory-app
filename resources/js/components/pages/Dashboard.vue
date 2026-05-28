<template>
  <div>
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Dashboard</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="card-surface p-6 rounded-3xl shadow-lg">
        <h3 class="text-xl font-semibold text-gray-700 mb-2">Total Products</h3>
        <p class="text-4xl font-bold text-blue-600">{{ store.products.length }}</p>
      </div>
      <div class="card-surface p-6 rounded-3xl shadow-lg">
        <h3 class="text-xl font-semibold text-gray-700 mb-2">Total Accounts</h3>
        <p class="text-4xl font-bold text-green-600">{{ store.accounts.length }}</p>
      </div>
    </div>
    <div class="mt-8">
      <SalesChart />
    </div>
    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="card-surface p-6 rounded-3xl shadow-lg">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Recent Products</h3>
        <div v-if="store.products.length" class="space-y-2">
          <div v-for="product in store.products.slice(0, 5)" :key="product.id" class="text-sm text-gray-600">
            <p>{{ product.name }} - ${{ product.price }} (Qty: {{ product.quantity }})</p>
          </div>
        </div>
        <p v-else class="text-gray-500">No products yet</p>
      </div>
      <div class="card-surface p-6 rounded-3xl shadow-lg">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Account Balances</h3>
        <div v-if="store.accounts.length" class="space-y-2">
          <div v-for="account in store.accounts" :key="account.id" class="text-sm text-gray-600">
            <p>{{ account.name }} - ${{ account.balance }}</p>
          </div>
        </div>
        <p v-else class="text-gray-500">No accounts yet</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useAppStore } from '../../stores/app';
import { onMounted } from 'vue';
import SalesChart from '../charts/SalesChart.vue';

const store = useAppStore();

onMounted(async () => {
  await store.fetchProducts();
  await store.fetchAccounts();
});
</script>

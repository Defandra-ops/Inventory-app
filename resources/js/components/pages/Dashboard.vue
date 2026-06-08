<template>
  <div>
    <div class="mb-8">
      <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
        <div>
          <h2 class="text-3xl font-bold">Dashboard</h2>
          <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">A unified view of inventory and finance performance.</p>
        </div>
        <div class="flex flex-wrap gap-3">
          <button class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">Today</button>
          <button class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">This Week</button>
          <button class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">This Month</button>
        </div>
      </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-4">
      <div class="card-surface p-6 rounded-3xl shadow-lg bg-rose-50 border-rose-100 text-slate-900 dark:bg-rose-900/20 dark:border-rose-8 dark:text-white">
        <div class="flex items-start justify-between gap-4">
          <div>
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Products</p>
            <p class="mt-3 text-3xl font-bold text-sky-600 dark:text-sky-400">{{ store.products.length }}</p>
          </div>
          <div class="rounded-2xl bg-sky-100 p-3 text-sky-600 dark:bg-sky-900/20">
            <i class="fa-solid fa-boxes"></i>
          </div>
        </div>
      </div>

      <div class="card-surface p-6 rounded-3xl shadow-lg bg-cyan-50 border-cyan-100 text-slate-900 dark:bg-cyan-900/20 dark:border-cyan-600 dark:text-white">
        <div class="flex items-start justify-between gap-4">
          <div>
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Stock</p>
            <p class="mt-3 text-3xl font-bold text-cyan-600 dark:text-cyan-400">{{ totalStock }}</p>
          </div>
          <div class="rounded-2xl bg-cyan-100 p-3 text-cyan-600 dark:bg-cyan-900/20">
            <i class="fa-solid fa-layer-group"></i>
          </div>
        </div>
      </div>

      <div class="card-surface p-6 rounded-3xl shadow-lg bg-emerald-50 border-emerald-100 text-slate-900 dark:bg-emerald-900/20 dark:border-emerald-600 dark:text-white">
        <div class="flex items-start justify-between gap-4">
          <div>
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Value</p>
            <p class="mt-3 text-3xl font-bold text-emerald-600 dark:text-emerald-400">${{ formattedRevenue }}</p>
          </div>
          <div class="rounded-2xl bg-emerald-100 p-3 text-emerald-600 dark:bg-emerald-900/20">
            <i class="fa-solid fa-dollar-sign"></i>
          </div>
        </div>
      </div>

      <div class="card-surface p-6 rounded-3xl shadow-lg bg-violet-50 border-violet-100 text-slate-900 dark:bg-violet-900/20 dark:border-violet-600 dark:text-white">
        <div class="flex items-start justify-between gap-4">
          <div>
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Active Accounts</p>
            <p class="mt-3 text-3xl font-bold text-violet-600 dark:text-violet-400">{{ store.accounts.length }}</p>
          </div>
          <div class="rounded-2xl bg-violet-100 p-3 text-violet-600 dark:bg-violet-900/20">
            <i class="fa-solid fa-building-columns"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-3">
      <div class="xl:col-span-2 space-y-6">
        <SalesChart />
        <ProductStockChart />
      </div>
      <div class="space-y-6">
        <div class="card-surface p-6 rounded-3xl shadow-lg">
          <h3 class="text-lg font-semibold mb-4">Inventory Status</h3>
          <div class="space-y-4">
            <div class="flex items-center justify-between rounded-2xl bg-sky-50 p-4 dark:bg-slate-900">
              <div>
                <p class="text-sm text-slate-600 dark:text-slate-300">Low stock items</p>
                <p class="mt-1 text-xl font-semibold text-orange-600 dark:text-orange-400">{{ lowStockCount }}</p>
              </div>
              <div class="rounded-2xl bg-orange-100 p-3 text-orange-600 dark:bg-orange-900/20">
                <i class="fa-solid fa-triangle-exclamation"></i>
              </div>
            </div>
            <div class="flex items-center justify-between rounded-2xl bg-emerald-50 p-4 dark:bg-slate-900">
              <div>
                <p class="text-sm text-slate-600 dark:text-slate-300">Warehouse value</p>
                <p class="mt-1 text-xl font-semibold text-emerald-600 dark:text-emerald-400">${{ formattedRevenue }}</p>
              </div>
              <div class="rounded-2xl bg-emerald-100 p-3 text-emerald-600 dark:bg-emerald-900/20">
                <i class="fa-solid fa-warehouse"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="card-surface p-6 rounded-3xl shadow-lg">
          <h3 class="text-lg font-semibold mb-4">Recent Inventory</h3>
          <div class="space-y-3">
            <div v-for="product in recentProducts" :key="product.id" class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-900">
              <div class="flex items-center justify-between gap-4">
                <div>
                  <p class="font-semibold text-slate-800 dark:text-slate-100">{{ product.name }}</p>
                  <p class="text-sm text-slate-500 dark:text-slate-400">Qty: {{ product.quantity }}</p>
                </div>
                <span class="text-sm font-semibold text-cyan-600 dark:text-cyan-400">${{ product.price }}</span>
              </div>
            </div>
            <div v-if="!store.products.length" class="text-sm text-slate-500">No recent inventory items available.</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useAppStore } from '../../stores/app';
import { computed, onMounted, onUnmounted } from 'vue';
import SalesChart from '../charts/SalesChart.vue';
import ProductStockChart from '../charts/ProductStockChart.vue';

const store = useAppStore();
let refreshTimeout = null;

const refreshDashboard = async () => {
  await store.fetchDashboard(true);
};

const scheduleRefresh = () => {
  refreshTimeout = setTimeout(async () => {
    await refreshDashboard();
    scheduleRefresh();
  }, 5000);
};

const totalStock = computed(() =>
  store.products.reduce((sum, item) => sum + Number(item.quantity || 0), 0)
);

const totalRevenue = computed(() =>
  store.products.reduce((sum, item) => sum + Number(item.price || 0) * Number(item.quantity || 0), 0)
);

const formattedRevenue = computed(() => totalRevenue.value.toLocaleString());

const lowStockCount = computed(() =>
  store.products.filter((item) => Number(item.quantity || 0) <= 5).length
);

const recentProducts = computed(() => store.products.slice(-3).reverse());

onMounted(async () => {
  await refreshDashboard();
  scheduleRefresh();
});

onUnmounted(() => {
  if (refreshTimeout) clearTimeout(refreshTimeout);
});
</script>

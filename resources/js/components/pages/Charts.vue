<template>
  <div>
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Charts & Analytics</h2>
    <div class="grid grid-cols-1 gap-6">
      <div class="card-surface p-6 rounded-3xl shadow-lg">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Sales Trends</h3>
        <p class="text-gray-500">Chart visualization would display here</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="card-surface p-6 rounded-3xl shadow-lg">
          <h3 class="text-lg font-semibold text-gray-700 mb-4">Revenue by Category</h3>
          <div class="space-y-3">
            <div class="flex justify-between">
              <span class="text-gray-600">Electronics</span>
              <span class="font-semibold">$12,500</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-600">Software</span>
              <span class="font-semibold">$8,750</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-600">Services</span>
              <span class="font-semibold">$15,200</span>
            </div>
          </div>
        </div>
        <div class="card-surface p-6 rounded-3xl shadow-lg">
          <h3 class="text-lg font-semibold text-gray-700 mb-4">Top Accounts</h3>
          <div class="space-y-3">
            <div class="flex justify-between">
              <span class="text-gray-600">Main Account</span>
              <span class="font-semibold text-blue-600">$45,000</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-600">Savings Account</span>
              <span class="font-semibold text-green-600">$28,500</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-600">Investment Account</span>
              <span class="font-semibold text-purple-600">$62,100</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
</script>

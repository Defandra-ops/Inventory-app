<template>
  <div>
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Invoices</h2>
    <div class="card-surface p-6 rounded-3xl shadow-lg">
      <h3 class="text-lg font-semibold text-gray-700 mb-4">Recent Invoices</h3>
      <div class="space-y-4">
        <div class="border-b pb-4">
          <div class="flex justify-between items-center">
            <div>
              <p class="font-semibold text-gray-700">Invoice #INV-001</p>
              <p class="text-sm text-gray-500">May 20, 2026</p>
            </div>
            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">Paid</span>
          </div>
          <p class="text-lg font-bold text-gray-800 mt-2">$1,250.00</p>
        </div>
        <div class="border-b pb-4">
          <div class="flex justify-between items-center">
            <div>
              <p class="font-semibold text-gray-700">Invoice #INV-002</p>
              <p class="text-sm text-gray-500">May 15, 2026</p>
            </div>
            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm">Pending</span>
          </div>
          <p class="text-lg font-bold text-gray-800 mt-2">$875.50</p>
        </div>
        <div class="border-b pb-4">
          <div class="flex justify-between items-center">
            <div>
              <p class="font-semibold text-gray-700">Invoice #INV-003</p>
              <p class="text-sm text-gray-500">May 10, 2026</p>
            </div>
            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">Paid</span>
          </div>
          <p class="text-lg font-bold text-gray-800 mt-2">$2,100.00</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
</script>

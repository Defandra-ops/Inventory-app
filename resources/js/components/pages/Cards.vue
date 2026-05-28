<template>
  <div>
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Cards Center</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="card-surface-accent p-8 rounded-3xl shadow-2xl text-white">
        <p class="text-sm text-slate-300">Card Number</p>
        <p class="text-2xl font-bold mt-4 tracking-widest">4532 •••• •••• 2156</p>
        <div class="flex justify-between items-end mt-8">
          <div>
            <p class="text-xs text-slate-300">Card Holder</p>
            <p class="text-lg font-semibold text-white">Franklin Doe</p>
          </div>
          <div>
            <p class="text-xs text-slate-300">Valid Thru</p>
            <p class="text-lg font-semibold text-white">12/26</p>
          </div>
        </div>
      </div>

      <div class="card-surface p-6 rounded-3xl shadow-2xl">
        <h3 class="text-lg font-semibold text-slate-100 mb-4">Card Details</h3>
        <div class="space-y-3">
          <div>
            <p class="text-sm text-slate-400">Card Status</p>
            <p class="font-semibold text-slate-100">Active</p>
          </div>
          <div>
            <p class="text-sm text-slate-400">Credit Limit</p>
            <p class="font-semibold text-slate-100">$10,000</p>
          </div>
          <div>
            <p class="text-sm text-slate-400">Available Balance</p>
            <p class="font-semibold text-emerald-400">$6,750</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
</script>

<template>
  <div>
    <div class="mb-8">
      <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
        <div>
          <h2 class="text-3xl font-bold">Inventory Reports</h2>
          <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Track product additions and removals across different time periods.</p>
        </div>
        <div class="flex gap-3">
          <button @click="downloadCsv" type="button" class="rounded-full border px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-600 inline-flex items-center gap-2" style="background-color:#16a34a !important;border-color:#15803d !important;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4">
              <path d="M6 2H14L18 6V22H6V2Z" fill="white"/>
              <path d="M14 2V6H18" fill="#059669"/>
              <path d="M8 16H10L11.5 12.75L13 16H15L12.25 10L15 6H13L11.5 9.25L10 6H8L10.75 10L8 16Z" fill="white"/>
            </svg>
            Download Excel
          </button>
          <button @click="downloadPdf" type="button" class="rounded-full border px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-600 inline-flex items-center gap-2" style="background-color:#ef4444 !important;border-color:#dc2626 !important;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4">
              <path d="M6 2H14L18 6V22H6V2Z" fill="white"/>
              <path d="M14 2V6H18" fill="#dc2626"/>
              <path d="M8 16H16V18H8V16Z" fill="white"/>
              <path d="M8 6H12V12H8V6Z" fill="#f87171"/>
            </svg>
            Download PDF
          </button>
        </div>
      </div>
    </div>

    <div v-if="loading" class="text-center py-12">
      <p class="text-slate-500 dark:text-slate-400">Loading reports...</p>
    </div>

    <div v-else-if="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
      {{ error }}
    </div>

    <div v-else class="space-y-6">
      <div id="reports-export" class="sr-only"></div>
      <div class="grid gap-6 lg:grid-cols-3">
        <div class="card-surface p-6 rounded-3xl shadow-lg">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Daily Report</h3>
            <div class="rounded-2xl bg-blue-100 p-3 text-blue-600 dark:bg-blue-900/20">
              <i class="fa-solid fa-calendar-day"></i>
            </div>
          </div>

          <div class="space-y-4">
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/10 dark:to-blue-800/10 p-4 rounded-2xl">
              <p class="text-sm font-semibold text-slate-600 dark:text-slate-300 mb-3">Today</p>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <p class="text-xs text-slate-500 dark:text-slate-400">Added</p>
                  <p class="text-2xl font-bold text-green-600 dark:text-green-400">+{{ reports.daily.today.added }}</p>
                </div>
                <div>
                  <p class="text-xs text-slate-500 dark:text-slate-400">Removed</p>
                  <p class="text-2xl font-bold text-red-600 dark:text-red-400">-{{ reports.daily.today.removed }}</p>
                </div>
              </div>
              <div class="mt-2 pt-2 border-t border-blue-200 dark:border-blue-700">
                <p class="text-xs text-slate-500 dark:text-slate-400">Net Change</p>
                <p class="text-lg font-semibold" :class="reports.daily.today.net >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'">
                  {{ reports.daily.today.net >= 0 ? '+' : '' }}{{ reports.daily.today.net }}
                </p>
              </div>

              <div class="mt-3">
                <p class="text-sm font-semibold mb-2">Items Added</p>
                <ul class="space-y-1 max-h-36 overflow-auto text-sm">
                  <li v-if="!reports.daily.today.itemsAdded || reports.daily.today.itemsAdded.length === 0" class="text-slate-500">No items added today</li>
                  <li v-for="item in reports.daily.today.itemsAdded" :key="item.product_id" class="flex justify-between">
                    <span>{{ item.name }} <small class="text-xs text-slate-400">{{ item.sku }}</small></span>
                    <span class="font-semibold text-green-600">+{{ item.qty }}</span>
                  </li>
                </ul>
              </div>

              <div class="mt-3">
                <p class="text-sm font-semibold mb-2">Items Removed</p>
                <ul class="space-y-1 max-h-36 overflow-auto text-sm">
                  <li v-if="!reports.daily.today.itemsRemoved || reports.daily.today.itemsRemoved.length === 0" class="text-slate-500">No items removed today</li>
                  <li v-for="item in reports.daily.today.itemsRemoved" :key="'r-'+item.product_id" class="flex justify-between">
                    <span>{{ item.name }} <small class="text-xs text-slate-400">{{ item.sku }}</small></span>
                    <span class="font-semibold text-red-600">-{{ item.qty }}</span>
                  </li>
                </ul>
              </div>
            </div>

            <div class="bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-900 dark:to-slate-800 p-4 rounded-2xl">
              <p class="text-sm font-semibold text-slate-600 dark:text-slate-300 mb-3">Yesterday vs Today</p>
              <div class="space-y-2">
                <div class="flex items-center justify-between">
                  <span class="text-xs text-slate-500 dark:text-slate-400">Added Change</span>
                  <span :class="reports.daily.comparison.addedChange >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'" class="font-semibold">
                    {{ reports.daily.comparison.addedChange >= 0 ? '+' : '' }}{{ reports.daily.comparison.addedChange }}%
                  </span>
                </div>
                <div class="flex items-center justify-between">
                  <span class="text-xs text-slate-500 dark:text-slate-400">Removed Change</span>
                  <span :class="reports.daily.comparison.removedChange >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'" class="font-semibold">
                    {{ reports.daily.comparison.removedChange >= 0 ? '+' : '' }}{{ reports.daily.comparison.removedChange }}%
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="card-surface p-6 rounded-3xl shadow-lg">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Weekly Report</h3>
            <div class="rounded-2xl bg-purple-100 p-3 text-purple-600 dark:bg-purple-900/20">
              <i class="fa-solid fa-calendar-week"></i>
            </div>
          </div>

          <div class="space-y-4">
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/10 dark:to-purple-800/10 p-4 rounded-2xl">
              <p class="text-sm font-semibold text-slate-600 dark:text-slate-300 mb-3">This Week</p>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <p class="text-xs text-slate-500 dark:text-slate-400">Added</p>
                  <p class="text-2xl font-bold text-green-600 dark:text-green-400">+{{ reports.weekly.thisWeek.added }}</p>
                </div>
                <div>
                  <p class="text-xs text-slate-500 dark:text-slate-400">Removed</p>
                  <p class="text-2xl font-bold text-red-600 dark:text-red-400">-{{ reports.weekly.thisWeek.removed }}</p>
                </div>
              </div>
              <div class="mt-2 pt-2 border-t border-purple-200 dark:border-purple-700">
                <p class="text-xs text-slate-500 dark:text-slate-400">Net Change</p>
                <p class="text-lg font-semibold" :class="reports.weekly.thisWeek.net >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'">
                  {{ reports.weekly.thisWeek.net >= 0 ? '+' : '' }}{{ reports.weekly.thisWeek.net }}
                </p>
              </div>
              <div class="mt-3">
                <p class="text-sm font-semibold mb-2">Items Added</p>
                <ul class="space-y-1 max-h-36 overflow-auto text-sm">
                  <li v-if="!reports.weekly.thisWeek.itemsAdded || reports.weekly.thisWeek.itemsAdded.length === 0" class="text-slate-500">No items added this week</li>
                  <li v-for="item in reports.weekly.thisWeek.itemsAdded" :key="'w-'+item.product_id" class="flex justify-between">
                    <span>{{ item.name }} <small class="text-xs text-slate-400">{{ item.sku }}</small></span>
                    <span class="font-semibold text-green-600">+{{ item.qty }}</span>
                  </li>
                </ul>
              </div>

              <div class="mt-3">
                <p class="text-sm font-semibold mb-2">Items Removed</p>
                <ul class="space-y-1 max-h-36 overflow-auto text-sm">
                  <li v-if="!reports.weekly.thisWeek.itemsRemoved || reports.weekly.thisWeek.itemsRemoved.length === 0" class="text-slate-500">No items removed this week</li>
                  <li v-for="item in reports.weekly.thisWeek.itemsRemoved" :key="'wr-'+item.product_id" class="flex justify-between">
                    <span>{{ item.name }} <small class="text-xs text-slate-400">{{ item.sku }}</small></span>
                    <span class="font-semibold text-red-600">-{{ item.qty }}</span>
                  </li>
                </ul>
              </div>
            </div>

            <div class="bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-900 dark:to-slate-800 p-4 rounded-2xl">
              <p class="text-sm font-semibold text-slate-600 dark:text-slate-300 mb-3">Last Week vs This Week</p>
              <div class="space-y-2">
                <div class="flex items-center justify-between">
                  <span class="text-xs text-slate-500 dark:text-slate-400">Added Change</span>
                  <span :class="reports.weekly.comparison.addedChange >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'" class="font-semibold">
                    {{ reports.weekly.comparison.addedChange >= 0 ? '+' : '' }}{{ reports.weekly.comparison.addedChange }}%
                  </span>
                </div>
                <div class="flex items-center justify-between">
                  <span class="text-xs text-slate-500 dark:text-slate-400">Removed Change</span>
                  <span :class="reports.weekly.comparison.removedChange >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'" class="font-semibold">
                    {{ reports.weekly.comparison.removedChange >= 0 ? '+' : '' }}{{ reports.weekly.comparison.removedChange }}%
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Monthly Report -->
        <div class="card-surface p-6 rounded-3xl shadow-lg">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Monthly Report</h3>
            <div class="rounded-2xl bg-orange-100 p-3 text-orange-600 dark:bg-orange-900/20">
              <i class="fa-solid fa-calendar"></i>
            </div>
          </div>

          <div class="space-y-4">
            <div class="bg-gradient-to-br from-orange-50 to-orange-100 dark:from-orange-900/10 dark:to-orange-800/10 p-4 rounded-2xl">
              <p class="text-sm font-semibold text-slate-600 dark:text-slate-300 mb-3">This Month</p>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <p class="text-xs text-slate-500 dark:text-slate-400">Added</p>
                  <p class="text-2xl font-bold text-green-600 dark:text-green-400">+{{ reports.monthly.thisMonth.added }}</p>
                </div>
                <div>
                  <p class="text-xs text-slate-500 dark:text-slate-400">Removed</p>
                  <p class="text-2xl font-bold text-red-600 dark:text-red-400">-{{ reports.monthly.thisMonth.removed }}</p>
                </div>
              </div>
              <div class="mt-2 pt-2 border-t border-orange-200 dark:border-orange-700">
                <p class="text-xs text-slate-500 dark:text-slate-400">Net Change</p>
                <p class="text-lg font-semibold" :class="reports.monthly.thisMonth.net >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'">
                  {{ reports.monthly.thisMonth.net >= 0 ? '+' : '' }}{{ reports.monthly.thisMonth.net }}
                </p>
              </div>
              <div class="mt-3">
                <p class="text-sm font-semibold mb-2">Items Added</p>
                <ul class="space-y-1 max-h-36 overflow-auto text-sm">
                  <li v-if="!reports.monthly.thisMonth.itemsAdded || reports.monthly.thisMonth.itemsAdded.length === 0" class="text-slate-500">No items added this month</li>
                  <li v-for="item in reports.monthly.thisMonth.itemsAdded" :key="'m-'+item.product_id" class="flex justify-between">
                    <span>{{ item.name }} <small class="text-xs text-slate-400">{{ item.sku }}</small></span>
                    <span class="font-semibold text-green-600">+{{ item.qty }}</span>
                  </li>
                </ul>
              </div>

              <div class="mt-3">
                <p class="text-sm font-semibold mb-2">Items Removed</p>
                <ul class="space-y-1 max-h-36 overflow-auto text-sm">
                  <li v-if="!reports.monthly.thisMonth.itemsRemoved || reports.monthly.thisMonth.itemsRemoved.length === 0" class="text-slate-500">No items removed this month</li>
                  <li v-for="item in reports.monthly.thisMonth.itemsRemoved" :key="'mr-'+item.product_id" class="flex justify-between">
                    <span>{{ item.name }} <small class="text-xs text-slate-400">{{ item.sku }}</small></span>
                    <span class="font-semibold text-red-600">-{{ item.qty }}</span>
                  </li>
                </ul>
              </div>
            </div>
            <div class="bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-900 dark:to-slate-800 p-4 rounded-2xl">
              <p class="text-sm font-semibold text-slate-600 dark:text-slate-300 mb-3">Last Month vs This Month</p>
              <div class="space-y-2">
                <div class="flex items-center justify-between">
                  <span class="text-xs text-slate-500 dark:text-slate-400">Added Change</span>
                  <span :class="reports.monthly.comparison.addedChange >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'" class="font-semibold">
                    {{ reports.monthly.comparison.addedChange >= 0 ? '+' : '' }}{{ reports.monthly.comparison.addedChange }}%
                  </span>
                </div>
                <div class="flex items-center justify-between">
                  <span class="text-xs text-slate-500 dark:text-slate-400">Removed Change</span>
                  <span :class="reports.monthly.comparison.removedChange >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'" class="font-semibold">
                    {{ reports.monthly.comparison.removedChange >= 0 ? '+' : '' }}{{ reports.monthly.comparison.removedChange }}%
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card-surface p-6 rounded-3xl shadow-lg">
        <h3 class="text-lg font-semibold mb-4">Summary Comparison</h3>
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="border-b border-slate-200 dark:border-slate-700">
                <th class="text-left py-3 px-4 font-semibold text-slate-600 dark:text-slate-300">Period</th>
                <th class="text-right py-3 px-4 font-semibold text-slate-600 dark:text-slate-300">Added</th>
                <th class="text-right py-3 px-4 font-semibold text-slate-600 dark:text-slate-300">Removed</th>
                <th class="text-right py-3 px-4 font-semibold text-slate-600 dark:text-slate-300">Net Change</th>
                <th class="text-right py-3 px-4 font-semibold text-slate-600 dark:text-slate-300">Comparison</th>
              </tr>
            </thead>
            <tbody>
              <!-- Daily -->
              <tr class="border-b border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-900/50">
                <td class="py-3 px-4 font-semibold">Today</td>
                <td class="text-right py-3 px-4 text-green-600 dark:text-green-400">+{{ reports.daily.today.added }}</td>
                <td class="text-right py-3 px-4 text-red-600 dark:text-red-400">-{{ reports.daily.today.removed }}</td>
                <td class="text-right py-3 px-4 font-semibold" :class="reports.daily.today.net >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'">
                  {{ reports.daily.today.net >= 0 ? '+' : '' }}{{ reports.daily.today.net }}
                </td>
                <td class="text-right py-3 px-4">
                  <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold" :class="reports.daily.comparison.addedChange >= 0 ? 'bg-green-100 dark:bg-green-900/20 text-green-700 dark:text-green-300' : 'bg-red-100 dark:bg-red-900/20 text-red-700 dark:text-red-300'">
                    <i class="fa-solid" :class="reports.daily.comparison.addedChange >= 0 ? 'fa-arrow-up' : 'fa-arrow-down'"></i>
                    {{ reports.daily.comparison.addedChange >= 0 ? '+' : '' }}{{ reports.daily.comparison.addedChange }}%
                  </span>
                </td>
              </tr>

              <tr class="border-b border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-900/50">
                <td class="py-3 px-4 font-semibold">This Week</td>
                <td class="text-right py-3 px-4 text-green-600 dark:text-green-400">+{{ reports.weekly.thisWeek.added }}</td>
                <td class="text-right py-3 px-4 text-red-600 dark:text-red-400">-{{ reports.weekly.thisWeek.removed }}</td>
                <td class="text-right py-3 px-4 font-semibold" :class="reports.weekly.thisWeek.net >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'">
                  {{ reports.weekly.thisWeek.net >= 0 ? '+' : '' }}{{ reports.weekly.thisWeek.net }}
                </td>
                <td class="text-right py-3 px-4">
                  <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold" :class="reports.weekly.comparison.addedChange >= 0 ? 'bg-green-100 dark:bg-green-900/20 text-green-700 dark:text-green-300' : 'bg-red-100 dark:bg-red-900/20 text-red-700 dark:text-red-300'">
                    <i class="fa-solid" :class="reports.weekly.comparison.addedChange >= 0 ? 'fa-arrow-up' : 'fa-arrow-down'"></i>
                    {{ reports.weekly.comparison.addedChange >= 0 ? '+' : '' }}{{ reports.weekly.comparison.addedChange }}%
                  </span>
                </td>
              </tr>

              <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/50">
                <td class="py-3 px-4 font-semibold">This Month</td>
                <td class="text-right py-3 px-4 text-green-600 dark:text-green-400">+{{ reports.monthly.thisMonth.added }}</td>
                <td class="text-right py-3 px-4 text-red-600 dark:text-red-400">-{{ reports.monthly.thisMonth.removed }}</td>
                <td class="text-right py-3 px-4 font-semibold" :class="reports.monthly.thisMonth.net >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'">
                  {{ reports.monthly.thisMonth.net >= 0 ? '+' : '' }}{{ reports.monthly.thisMonth.net }}
                </td>
                <td class="text-right py-3 px-4">
                  <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold" :class="reports.monthly.comparison.addedChange >= 0 ? 'bg-green-100 dark:bg-green-900/20 text-green-700 dark:text-green-300' : 'bg-red-100 dark:bg-red-900/20 text-red-700 dark:text-red-300'">
                    <i class="fa-solid" :class="reports.monthly.comparison.addedChange >= 0 ? 'fa-arrow-up' : 'fa-arrow-down'"></i>
                    {{ reports.monthly.comparison.addedChange >= 0 ? '+' : '' }}{{ reports.monthly.comparison.addedChange }}%
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Reports',
  data() {
    return {
      reports: {
        daily: {
          today: { added: 0, removed: 0, net: 0 },
          yesterday: { added: 0, removed: 0, net: 0 },
          comparison: { addedChange: 0, removedChange: 0 },
        },
        weekly: {
          thisWeek: { added: 0, removed: 0, net: 0 },
          lastWeek: { added: 0, removed: 0, net: 0 },
          comparison: { addedChange: 0, removedChange: 0 },
        },
        monthly: {
          thisMonth: { added: 0, removed: 0, net: 0 },
          lastMonth: { added: 0, removed: 0, net: 0 },
          comparison: { addedChange: 0, removedChange: 0 },
        },
      },
      loading: true,
      error: null,
    };
  },
  mounted() {
    this.fetchReports();
  },
  methods: {
    async fetchReports() {
      try {
        this.loading = true;
        this.error = null;
        const response = await fetch('/api/dashboard/reports');
        if (!response.ok) {
          throw new Error('Failed to fetch reports');
        }
        this.reports = await response.json();
      } catch (err) {
        this.error = 'Error loading reports: ' + err.message;
        console.error(err);
      } finally {
        this.loading = false;
      }
    },
    downloadCsv() {
      window.location.href = '/api/dashboard/reports/export';
    },
    downloadPdf() {
      try {
        let html = `<h1>Inventory Reports - ${new Date().toLocaleDateString()}</h1>`;

        html += `<h2>Daily</h2>`;
        html += `<table style="border-collapse:collapse;width:100%;border:1px solid #ddd;margin-bottom:8px;"><tr><th style="border:1px solid #ddd;padding:8px;text-align:left">Metric</th><th style="border:1px solid #ddd;padding:8px;text-align:left">Value</th></tr>`;
        html += `<tr><td style="border:1px solid #ddd;padding:8px">Added</td><td style="border:1px solid #ddd;padding:8px">${this.reports.daily.today.added}</td></tr>`;
        html += `<tr><td style="border:1px solid #ddd;padding:8px">Removed</td><td style="border:1px solid #ddd;padding:8px">${this.reports.daily.today.removed}</td></tr>`;
        html += `<tr><td style="border:1px solid #ddd;padding:8px">Net</td><td style="border:1px solid #ddd;padding:8px">${this.reports.daily.today.net}</td></tr>`;
        html += `<tr><td style="border:1px solid #ddd;padding:8px">Total Products</td><td style="border:1px solid #ddd;padding:8px">${this.reports.daily.today.totalProducts ?? ''}</td></tr>`;
        html += `<tr><td style="border:1px solid #ddd;padding:8px">Total Stock</td><td style="border:1px solid #ddd;padding:8px">${this.reports.daily.today.totalStock ?? ''}</td></tr>`;
        html += `</table>`;

        html += `<h3>Items Added (Today)</h3>`;
        if (this.reports.daily.today.itemsAdded && this.reports.daily.today.itemsAdded.length) {
          html += `<table style="border-collapse:collapse;width:100%;border:1px solid #ddd;margin-bottom:8px;"><tr><th style="border:1px solid #ddd;padding:8px">Product</th><th style="border:1px solid #ddd;padding:8px">SKU</th><th style="border:1px solid #ddd;padding:8px">Qty</th></tr>`;
          this.reports.daily.today.itemsAdded.forEach(it => {
            html += `<tr><td style="border:1px solid #ddd;padding:8px">${it.name}</td><td style="border:1px solid #ddd;padding:8px">${it.sku}</td><td style="border:1px solid #ddd;padding:8px">+${it.qty}</td></tr>`;
          });
          html += `</table>`;
        } else {
          html += `<p>No items added today</p>`;
        }

        // Daily items removed
        html += `<h3>Items Removed (Today)</h3>`;
        if (this.reports.daily.today.itemsRemoved && this.reports.daily.today.itemsRemoved.length) {
          html += `<table style="border-collapse:collapse;width:100%;border:1px solid #ddd;margin-bottom:8px;"><tr><th style="border:1px solid #ddd;padding:8px">Product</th><th style="border:1px solid #ddd;padding:8px">SKU</th><th style="border:1px solid #ddd;padding:8px">Qty</th></tr>`;
          this.reports.daily.today.itemsRemoved.forEach(it => {
            html += `<tr><td style="border:1px solid #ddd;padding:8px">${it.name}</td><td style="border:1px solid #ddd;padding:8px">${it.sku}</td><td style="border:1px solid #ddd;padding:8px">-${it.qty}</td></tr>`;
          });
          html += `</table>`;
        } else {
          html += `<p>No items removed today</p>`;
        }

        html += `<h2>This Week</h2>`;
        html += `<table style="border-collapse:collapse;width:100%;border:1px solid #ddd;margin-bottom:8px;"><tr><th style="border:1px solid #ddd;padding:8px;text-align:left">Metric</th><th style="border:1px solid #ddd;padding:8px;text-align:left">Value</th></tr>`;
        html += `<tr><td style="border:1px solid #ddd;padding:8px">Added</td><td style="border:1px solid #ddd;padding:8px">${this.reports.weekly.thisWeek.added}</td></tr>`;
        html += `<tr><td style="border:1px solid #ddd;padding:8px">Removed</td><td style="border:1px solid #ddd;padding:8px">${this.reports.weekly.thisWeek.removed}</td></tr>`;
        html += `<tr><td style="border:1px solid #ddd;padding:8px">Net</td><td style="border:1px solid #ddd;padding:8px">${this.reports.weekly.thisWeek.net}</td></tr>`;
        html += `<tr><td style="border:1px solid #ddd;padding:8px">Total Products</td><td style="border:1px solid #ddd;padding:8px">${this.reports.weekly.thisWeek.totalProducts ?? ''}</td></tr>`;
        html += `<tr><td style="border:1px solid #ddd;padding:8px">Total Stock</td><td style="border:1px solid #ddd;padding:8px">${this.reports.weekly.thisWeek.totalStock ?? ''}</td></tr>`;
        html += `</table>`;

        html += `<h3>Items Added (This Week)</h3>`;
        if (this.reports.weekly.thisWeek.itemsAdded && this.reports.weekly.thisWeek.itemsAdded.length) {
          html += `<table style="border-collapse:collapse;width:100%;border:1px solid #ddd;margin-bottom:8px;"><tr><th style="border:1px solid #ddd;padding:8px">Product</th><th style="border:1px solid #ddd;padding:8px">SKU</th><th style="border:1px solid #ddd;padding:8px">Qty</th></tr>`;
          this.reports.weekly.thisWeek.itemsAdded.forEach(it => {
            html += `<tr><td style="border:1px solid #ddd;padding:8px">${it.name}</td><td style="border:1px solid #ddd;padding:8px">${it.sku}</td><td style="border:1px solid #ddd;padding:8px">+${it.qty}</td></tr>`;
          });
          html += `</table>`;
        } else {
          html += `<p>No items added this week</p>`;
        }

        html += `<h3>Items Removed (This Week)</h3>`;
        if (this.reports.weekly.thisWeek.itemsRemoved && this.reports.weekly.thisWeek.itemsRemoved.length) {
          html += `<table style="border-collapse:collapse;width:100%;border:1px solid #ddd;margin-bottom:8px;"><tr><th style="border:1px solid #ddd;padding:8px">Product</th><th style="border:1px solid #ddd;padding:8px">SKU</th><th style="border:1px solid #ddd;padding:8px">Qty</th></tr>`;
          this.reports.weekly.thisWeek.itemsRemoved.forEach(it => {
            html += `<tr><td style="border:1px solid #ddd;padding:8px">${it.name}</td><td style="border:1px solid #ddd;padding:8px">${it.sku}</td><td style="border:1px solid #ddd;padding:8px">-${it.qty}</td></tr>`;
          });
          html += `</table>`;
        } else {
          html += `<p>No items removed this week</p>`;
        }
        html += `<h2>This Month</h2>`;
        html += `<table style="border-collapse:collapse;width:100%;border:1px solid #ddd;margin-bottom:8px;"><tr><th style="border:1px solid #ddd;padding:8px;text-align:left">Metric</th><th style="border:1px solid #ddd;padding:8px;text-align:left">Value</th></tr>`;
        html += `<tr><td style="border:1px solid #ddd;padding:8px">Added</td><td style="border:1px solid #ddd;padding:8px">${this.reports.monthly.thisMonth.added}</td></tr>`;
        html += `<tr><td style="border:1px solid #ddd;padding:8px">Removed</td><td style="border:1px solid #ddd;padding:8px">${this.reports.monthly.thisMonth.removed}</td></tr>`;
        html += `<tr><td style="border:1px solid #ddd;padding:8px">Net</td><td style="border:1px solid #ddd;padding:8px">${this.reports.monthly.thisMonth.net}</td></tr>`;
        html += `<tr><td style="border:1px solid #ddd;padding:8px">Total Products</td><td style="border:1px solid #ddd;padding:8px">${this.reports.monthly.thisMonth.totalProducts ?? ''}</td></tr>`;
        html += `<tr><td style="border:1px solid #ddd;padding:8px">Total Stock</td><td style="border:1px solid #ddd;padding:8px">${this.reports.monthly.thisMonth.totalStock ?? ''}</td></tr>`;
        html += `</table>`;

        html += `<h3>Items Added (This Month)</h3>`;
        if (this.reports.monthly.thisMonth.itemsAdded && this.reports.monthly.thisMonth.itemsAdded.length) {
          html += `<table style="border-collapse:collapse;width:100%;border:1px solid #ddd;margin-bottom:8px;"><tr><th style="border:1px solid #ddd;padding:8px">Product</th><th style="border:1px solid #ddd;padding:8px">SKU</th><th style="border:1px solid #ddd;padding:8px">Qty</th></tr>`;
          this.reports.monthly.thisMonth.itemsAdded.forEach(it => {
            html += `<tr><td style="border:1px solid #ddd;padding:8px">${it.name}</td><td style="border:1px solid #ddd;padding:8px">${it.sku}</td><td style="border:1px solid #ddd;padding:8px">+${it.qty}</td></tr>`;
          });
          html += `</table>`;
        } else {
          html += `<p>No items added this month</p>`;
        }

        html += `<h3>Items Removed (This Month)</h3>`;
        if (this.reports.monthly.thisMonth.itemsRemoved && this.reports.monthly.thisMonth.itemsRemoved.length) {
          html += `<table style="border-collapse:collapse;width:100%;border:1px solid #ddd;margin-bottom:8px;"><tr><th style="border:1px solid #ddd;padding:8px">Product</th><th style="border:1px solid #ddd;padding:8px">SKU</th><th style="border:1px solid #ddd;padding:8px">Qty</th></tr>`;
          this.reports.monthly.thisMonth.itemsRemoved.forEach(it => {
            html += `<tr><td style="border:1px solid #ddd;padding:8px">${it.name}</td><td style="border:1px solid #ddd;padding:8px">${it.sku}</td><td style="border:1px solid #ddd;padding:8px">-${it.qty}</td></tr>`;
          });
          html += `</table>`;
        } else {
          html += `<p>No items removed this month</p>`;
        }

        const win = window.open('', '_blank', 'width=900,height=700');
        if (!win) {
          alert('Popup blocked. Please allow popups for this site to preview PDF.');
          return;
        }

        win.document.write('<!doctype html><html><head><title>Inventory Reports</title>');
        win.document.write('<meta charset="utf-8" /><meta name="viewport" content="width=device-width,initial-scale=1" />');
        win.document.write('<style>body{font-family:Arial,Helvetica,sans-serif;padding:20px;color:#111}h1,h2{margin:0 0 12px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #ddd;padding:8px;text-align:left}</style>');
        win.document.write('</head><body>');
        win.document.write(html);
        win.document.write('<div style="margin-top:18px"><button onclick="window.print()" style="padding:8px 12px;margin-right:8px">Print / Save as PDF</button><button onclick="window.close()" style="padding:8px 12px">Close</button></div>');
        win.document.write('</body></html>');
        win.document.close();
        win.focus();

      } catch (err) {
        console.error('PDF preview error', err);
        alert('Failed to open preview: ' + err.message);
      }
    }
  },
};
</script>

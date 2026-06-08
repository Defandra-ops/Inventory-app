<template>
  <div class="card-surface p-6 rounded-3xl shadow-lg">
    <h3 class="text-lg font-semibold">Monthly Sales</h3>
    <Line v-if="chartData.labels" :data="chartData" :options="chartOptions" />
    <div v-else class="text-center text-gray-500 py-8">Loading chart...</div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import { Chart as ChartJS, CategoryScale, LinearScale, PointElement, LineElement, Title, Tooltip, Legend } from 'chart.js';
import { Line } from 'vue-chartjs';
import { useAppStore } from '../../../js/stores/app';

ChartJS.register(CategoryScale, LinearScale, PointElement, LineElement, Title, Tooltip, Legend);

const store = useAppStore();

const chartData = ref({
  labels: null,
  datasets: []
});

const chartOptions = ref({
  responsive: true,
  maintainAspectRatio: true,
  plugins: {
    legend: {
      display: true,
      labels: {
        font: {
          size: 12,
        }
      }
    },
    title: {
      display: false,
    }
  },
  scales: {
    y: {
      beginAtZero: true,
      ticks: {
        callback: function(value) {
          return '$' + value.toLocaleString();
        }
      }
    }
  }
});

const updateChart = () => {
  if (!store.dashboardChart.labels) {
    chartData.value = {
      labels: null,
      datasets: []
    };
    return;
  }

  chartData.value = {
    labels: store.dashboardChart.labels,
    datasets: [
      {
        label: 'Sales',
        data: store.dashboardChart.sales,
        borderColor: '#3b82f6',
        backgroundColor: 'rgba(59, 130, 246, 0.1)',
        tension: 0.4,
        fill: true,
        pointBackgroundColor: '#3b82f6',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
      }
    ]
  };
};

onMounted(updateChart);

watch(
  () => store.dashboardChart,
  updateChart,
  { deep: true }
);
</script>

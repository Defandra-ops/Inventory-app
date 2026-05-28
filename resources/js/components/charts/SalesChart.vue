<template>
  <div class="card-surface p-6 rounded-3xl shadow-lg">
    <h3 class="text-lg font-semibold text-gray-700 mb-4">Monthly Sales</h3>
    <Line v-if="chartData.labels" :data="chartData" :options="chartOptions" />
    <div v-else class="text-center text-gray-500 py-8">Loading chart...</div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { Chart as ChartJS, CategoryScale, LinearScale, PointElement, LineElement, Title, Tooltip, Legend } from 'chart.js';
import { Line } from 'vue-chartjs';
import axios from 'axios';

ChartJS.register(CategoryScale, LinearScale, PointElement, LineElement, Title, Tooltip, Legend);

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

const fetchChartData = async () => {
  try {
    const response = await axios.get('/api/dashboard/chart-data');
    chartData.value = {
      labels: response.data.labels,
      datasets: [
        {
          label: 'Sales',
          data: response.data.sales,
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
  } catch (error) {
    console.error('Failed to fetch chart data:', error);
    // Fallback to dummy data
    chartData.value = {
      labels: ['January', 'February', 'March', 'April', 'May', 'June'],
      datasets: [
        {
          label: 'Sales',
          data: [12000, 19000, 15000, 25000, 22000, 30000],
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
  }
};

onMounted(() => {
  fetchChartData();
});
</script>

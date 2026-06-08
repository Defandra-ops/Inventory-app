<template>
  <div class="card-surface p-6 rounded-3xl shadow-lg">
    <h3 class="text-lg font-semibold">Product Stock</h3>
    <Bar v-if="chartData.labels" :data="chartData" :options="chartOptions" />
    <div v-else class="text-center text-gray-500 py-8">Loading chart...</div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import { Chart as ChartJS, CategoryScale, LinearScale, BarElement, Title, Tooltip, Legend } from 'chart.js';
import { Bar } from 'vue-chartjs';
import { useAppStore } from '../../../js/stores/app';

ChartJS.register(CategoryScale, LinearScale, BarElement, Title, Tooltip, Legend);

const store = useAppStore();

const colorPalette = [
  'rgba(59, 130, 246, 0.85)',
  'rgba(16, 185, 129, 0.85)',
  'rgba(234, 179, 8, 0.85)',
  'rgba(249, 115, 22, 0.85)',
  'rgba(168, 85, 247, 0.85)',
  'rgba(14, 165, 233, 0.85)',
  'rgba(239, 68, 68, 0.85)',
  'rgba(16, 185, 129, 0.65)',
  'rgba(129, 140, 248, 0.85)',
  'rgba(34, 197, 94, 0.85)'
];

const chartData = ref({ labels: null, datasets: [] });

const chartOptions = ref({
  responsive: true,
  maintainAspectRatio: true,
  plugins: {
    legend: { display: false },
    title: { display: false }
  },
  scales: {
    y: {
      beginAtZero: true,
      ticks: {
        color: '#64748b'
      },
      grid: {
        color: 'rgba(148, 163, 184, 0.15)'
      }
    },
    x: {
      ticks: {
        autoSkip: false,
        color: '#64748b'
      },
      grid: {
        display: false
      }
    }
  }
});

const fetchData = async () => {
  try {
    if (!store.products.length) await store.fetchProducts();

    const labels = store.products.map((p) =>
      p.name.length > 20 ? p.name.slice(0, 20) + '...' : p.name
    );

    const data = store.products.map((p) => Number(p.quantity || 0));
    const backgroundColor = store.products.map((_, index) =>
      colorPalette[index % colorPalette.length].replace(/0\.85\)$/, '0.25)')
    );
    const borderColor = store.products.map((_, index) => colorPalette[index % colorPalette.length]);

    chartData.value = {
      labels,
      datasets: [
        {
          label: 'Stock',
          data,
          backgroundColor,
          borderColor,
          borderWidth: 1,
          borderRadius: 6,
          barThickness: 30,
          maxBarThickness: 30
        }
      ]
    };
  } catch (error) {
    console.error('Failed to fetch product stock data:', error);
  }
};

const updateChart = async () => {
  await fetchData();
};

onMounted(updateChart);

watch(
  () => store.products,
  () => {
    if (store.products.length) {
      fetchData();
    }
  },
  { deep: true }
);
</script>

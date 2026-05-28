<template>
  <div>
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-3xl font-bold text-gray-800">Products</h2>
      <button @click="showForm = !showForm" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
        Add Product
      </button>
    </div>

    <div v-if="showForm" class="card-surface p-6 rounded-3xl shadow-lg mb-6">
      <h3 class="text-xl font-semibold mb-4">New Product</h3>
      <form @submit.prevent="submitProduct" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">Name</label>
          <input v-model="form.name" type="text" class="w-full px-3 py-2 border rounded-lg" required />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">SKU</label>
          <input v-model="form.sku" type="text" class="w-full px-3 py-2 border rounded-lg" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Price</label>
          <input v-model.number="form.price" type="number" step="0.01" class="w-full px-3 py-2 border rounded-lg" required />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Quantity</label>
          <input v-model.number="form.quantity" type="number" class="w-full px-3 py-2 border rounded-lg" required />
        </div>
        <div class="flex gap-2">
          <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Save</button>
          <button type="button" @click="showForm = false" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded">Cancel</button>
        </div>
      </form>
    </div>

    <div v-if="store.loading" class="text-center text-gray-600">Loading...</div>
    <div v-else-if="store.error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
      {{ store.error }}
    </div>
    <div v-else-if="store.products.length" class="card-surface rounded-3xl shadow-lg overflow-hidden">
      <table class="w-full">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Name</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">SKU</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Price</th>
            <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Quantity</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="product in store.products" :key="product.id" class="border-t hover:bg-gray-50">
            <td class="px-6 py-3 text-sm text-gray-700">{{ product.name }}</td>
            <td class="px-6 py-3 text-sm text-gray-700">{{ product.sku || '-' }}</td>
            <td class="px-6 py-3 text-sm text-gray-700">${{ product.price }}</td>
            <td class="px-6 py-3 text-sm text-gray-700">{{ product.quantity }}</td>
          </tr>
        </tbody>
      </table>
    </div>
    <div v-else class="card-surface p-6 rounded-3xl shadow-lg text-center text-slate-400">
      No products yet. Add one to get started!
    </div>
  </div>
</template>

<script setup>
import { useAppStore } from '../../stores/app';
import { onMounted, ref, reactive } from 'vue';

const store = useAppStore();
const showForm = ref(false);
const form = reactive({
  name: '',
  sku: '',
  price: 0,
  quantity: 0,
});

onMounted(async () => {
  await store.fetchProducts();
});

const submitProduct = async () => {
  try {
    await store.createProduct(form);
    form.name = '';
    form.sku = '';
    form.price = 0;
    form.quantity = 0;
    showForm.value = false;
  } catch (err) {
    console.error('Failed to create product:', err);
  }
};
</script>

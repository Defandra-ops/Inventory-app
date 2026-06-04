<template>
  <div>
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-3xl font-bold ">Warehouse Inventory</h2>
      <button @click="showForm = !showForm" class="bg-gradient-to-r from-pink-500 to-orange-400 hover:from-pink-600 hover:to-orange-500 text-white px-4 py-2 rounded">
        Add Product
      </button>
    </div>

    <div v-if="showForm" class="card-surface text-slate-900 dark:text-white p-6 rounded-3xl shadow-lg mb-6">
      <h3 class="text-xl font-bold mb-4 ">New Product</h3>
      <form @submit.prevent="submitProduct" class="space-y-4">
        <div>
          <label class="block text-sm font-semibold">Name</label>
          <input v-model="form.name" type="text" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-slate-900 dark:text-slate-100 bg-white dark:bg-slate-800" required />
        </div>
        <div>
          <label class="block text-sm font-semibold">SKU</label>
          <input v-model="form.sku" type="text" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-slate-900 dark:text-slate-100 bg-white dark:bg-slate-800" />
        </div>
        <div>
          <label class="block text-sm font-semibold ">Price</label>
          <input v-model.number="form.price" type="number" step="0.01" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-slate-900 dark:text-slate-100 bg-white dark:bg-slate-800" required />
        </div>
        <div>
          <label class="block text-sm font-semibold ">Quantity</label>
          <input v-model.number="form.quantity" type="number" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-slate-900 dark:text-slate-100 bg-white dark:bg-slate-800" required />
        </div>
        <div>
          <label class="block text-sm font-semibold">Image</label>
          <input @change="onImageChange" type="file" accept="image/*" class="w-full text-sm text-slate-900 dark:text-slate-100" />
          <p v-if="form.imageName" class="mt-2 text-xs text-slate-500 dark:text-slate-400">Current file: {{ form.imageName }}</p>
        </div>
        <div class="flex gap-2">
          <button type="submit" class="bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white px-4 py-2 rounded">{{ editingId ? 'Update' : 'Save' }}</button>
          <button type="button" @click="cancelEdit" class="bg-slate-300 hover:bg-slate-400 dark:bg-gray-600 dark:hover:bg-gray-500 text-slate-900 dark:text-white px-4 py-2 rounded">Cancel</button>
        </div>
      </form>
    </div>

    <div v-if="store.loading" class="text-center ">Loading...</div>
    <div v-else-if="store.error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
      {{ store.error }}
    </div>
    <div v-else-if="store.products.length" class="card-surface text-slate-900 dark:text-white rounded-3xl shadow-lg overflow-hidden">
      <table class="w-full">
        <thead class="bg-gradient-to-r from-indigo-600 to-violet-600 dark:from-slate-800 dark:to-slate-700 text-white">
          <tr>
            <th class="px-6 py-3 text-left text-sm font-semibold">Name</th>
            <th class="px-6 py-3 text-left text-sm font-semibold">SKU</th>
          <th class="px-6 py-3 text-left text-sm font-semibold">Image</th>
          <th class="px-6 py-3 text-left text-sm font-semibold">Price</th>
          <th class="px-6 py-3 text-left text-sm font-semibold">Quantity</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="product in store.products" :key="product.id" class="border-t bg-white dark:bg-slate-900 even:bg-slate-50 dark:even:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-800">
            <td class="px-6 py-3 text-sm text-slate-900 dark:text-white">{{ product.name }}</td>
            <td class="px-6 py-3 text-sm text-slate-900 dark:text-white">{{ product.sku || '-' }}</td>
            <td class="px-6 py-3 text-sm text-slate-900 dark:text-white">{{ product.image || '-' }}</td>
            <td class="px-6 py-3 text-sm text-slate-900 dark:text-white">${{ product.price }}</td>
            <td class="px-6 py-3 text-sm text-slate-900 dark:text-white flex items-center justify-between">
              <div>
                <span class="font-medium">{{ product.quantity }}</span>
              </div>
              <div class="flex items-center gap-2">
                <button @click.prevent="startEdit(product)" title="Edit" class="text-sky-600 hover:text-sky-800">
                  <i class="fa-solid fa-pen-to-square"></i>
                </button>
                <button @click.prevent="confirmDelete(product)" title="Delete" class="text-red-600 hover:text-red-800">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    <div v-else class="card-surface text-slate-900 dark:text-white p-6 rounded-3xl shadow-lg text-center">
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
  image: null,
  imageName: '',
});

const editingId = ref(null);

const startEdit = (product) => {
  editingId.value = product.id;
  form.name = product.name;
  form.sku = product.sku || '';
  form.price = product.price;
  form.quantity = product.quantity;
  form.image = null;
  form.imageName = product.image || '';
  showForm.value = true;
};

const cancelEdit = () => {
  editingId.value = null;
  form.name = '';
  form.sku = '';
  form.price = 0;
  form.quantity = 0;
  form.image = null;
  form.imageName = '';
  showForm.value = false;
};

onMounted(async () => {
  await store.fetchProducts();
});

const onImageChange = (event) => {
  const file = event.target.files[0] || null;
  form.image = file;
  form.imageName = file ? file.name : form.imageName;
};

const submitProduct = async () => {
  try {
    const payload = new FormData();
    payload.append('name', form.name);
    payload.append('sku', form.sku);
    payload.append('price', form.price);
    payload.append('quantity', form.quantity);
    if (form.image) {
      payload.append('image', form.image);
    }

    if (editingId.value) {
      await store.updateProduct(editingId.value, payload);
    } else {
      await store.createProduct(payload);
    }
    cancelEdit();
  } catch (err) {
    console.error('Failed to save product:', err);
  }
};

const confirmDelete = async (product) => {
  if (!confirm(`Delete product "${product.name}"? This action cannot be undone.`)) return;
  try {
    await store.deleteProduct(product.id);
  } catch (err) {
    console.error('Failed to delete product:', err);
  }
};
</script>

<template>
  <div>
    <transition name="fade">
      <div v-if="notification.visible" :class="['fixed top-6 right-6 z-50 max-w-sm rounded-3xl px-4 py-3 shadow-xl', notification.type === 'success' ? 'bg-emerald-500 text-white' : 'bg-red-500 text-white']">
        <div class="flex items-start justify-between gap-3">
          <div>
            <p class="text-sm font-semibold">{{ notification.message }}</p>
          </div>
          <button @click="notification.visible = false" class="text-white opacity-80 hover:opacity-100">✕</button>
        </div>
      </div>
    </transition>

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
          <label class="block text-sm font-semibold">Category</label>
          <select v-model="form.category" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-slate-900 dark:text-slate-100 bg-white dark:bg-slate-800">
            <option value="">Select category</option>
            <option value="Electronics">Electronics</option>
            <option value="Services">Services</option>
            <option value="Supplies">Supplies</option>
            <option value="Accessories">Accessories</option>
            <option value="Other">Other</option>
          </select>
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
          <div class="flex gap-2 items-center">
            <input ref="fileInput" @change="onImageChange" type="file" accept="image/*" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-slate-900 dark:text-slate-100 bg-white dark:bg-slate-800 dark:border-slate-600" />
            <button v-if="imagePreview || form.imageName" type="button" @click="openFormImagePreview" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded whitespace-nowrap flex items-center gap-2">
              <i class="fa-solid fa-image"></i>
              Preview
            </button>
            <button type="button" @click="triggerFileSelect" class="bg-slate-200 hover:bg-slate-300 text-slate-900 px-3 py-2 rounded whitespace-nowrap">
              Change
            </button>
          </div>
          <p v-if="form.imageName" class="mt-2 text-xs text-slate-500 dark:text-slate-400">File: {{ form.imageName }}</p>
        </div>
        <div>
          <label class="block text-sm font-semibold">Notes</label>
          <textarea v-model="form.notes" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-slate-900 dark:text-slate-100 bg-white dark:bg-slate-800 resize-none" rows="3" placeholder="Add notes about this product..."></textarea>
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
            <th class="px-6 py-3 text-left text-sm font-semibold">Category</th>
            <th class="px-6 py-3 text-left text-sm font-semibold">Image</th>
            <th class="px-6 py-3 text-left text-sm font-semibold">Price</th>
            <th class="px-6 py-3 text-left text-sm font-semibold">Quantity</th>
            <th class="px-6 py-3 text-left text-sm font-semibold">Notes</th>
            <th class="px-6 py-3 text-right text-sm font-semibold">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="product in store.products" :key="product.id" class="border-t bg-white dark:bg-slate-900 even:bg-slate-50 dark:even:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-800">
            <td class="px-6 py-3 text-sm text-slate-900 dark:text-white">{{ product.name }}</td>
            <td class="px-6 py-3 text-sm text-slate-900 dark:text-white">{{ product.sku || '-' }}</td>
            <td class="px-6 py-3 text-sm text-slate-900 dark:text-white">{{ product.category || '-' }}</td>
            <td class="px-6 py-3 text-sm text-slate-900 dark:text-white">
              <button v-if="product.image" 
                   type="button"
                   @click="openImagePreview(`/storage/products/${product.image}`)"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs flex items-center gap-1">
                <i class="fa-solid fa-image"></i>
                View
              </button>
              <span v-else>-</span>
            </td>
            <td class="px-6 py-3 text-sm text-slate-900 dark:text-white">${{ product.price }}</td>
            <td class="px-6 py-3 text-sm text-slate-900 dark:text-white">
              <span class="font-medium">{{ product.quantity }}</span>
            </td>
            <td class="px-6 py-3 text-sm text-slate-900 dark:text-white">
              <div class="max-w-xs">
                <p v-if="product.notes" class="text-slate-700 dark:text-slate-300 truncate" :title="product.notes">{{ product.notes }}</p>
                <p v-else class="text-slate-400 italic">-</p>
              </div>
            </td>
            <td class="px-6 py-3 text-sm text-right text-slate-900 dark:text-white">
              <div class="inline-flex items-center gap-2">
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
    
    <div v-if="selectedImage" @click="closeImagePreview" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 p-4">
      <div @click.stop class="relative bg-white dark:bg-slate-900 rounded-lg shadow-2xl max-w-2xl max-h-96">
        <button @click="closeImagePreview" class="absolute top-2 right-2 bg-gray-300 hover:bg-gray-400 dark:bg-slate-700 dark:hover:bg-slate-600 text-black dark:text-white rounded-full w-8 h-8 flex items-center justify-center">
          ✕
        </button>
        <img :src="selectedImage" alt="Preview" class="max-w-full max-h-96 rounded-lg" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { useAppStore } from '../../stores/app';
import { onMounted, ref, reactive } from 'vue';

const store = useAppStore();
const showForm = ref(false);
const imagePreview = ref(null);
const notification = reactive({
  message: '',
  type: 'success',
  visible: false,
});
let notificationTimer = null;

const form = reactive({
  name: '',
  sku: '',
  category: '',
  price: 0,
  quantity: 0,
  image: null,
  imageName: '',
  notes: '',
});

const editingId = ref(null);
const selectedImage = ref(null);

const showNotification = (message, type = 'success') => {
  notification.message = message;
  notification.type = type;
  notification.visible = true;
  if (notificationTimer) clearTimeout(notificationTimer);
  notificationTimer = setTimeout(() => {
    notification.visible = false;
  }, 3000);
};

const startEdit = (product) => {
  editingId.value = product.id;
  form.name = product.name;
  form.sku = product.sku || '';
  form.category = product.category || '';
  form.price = product.price;
  form.quantity = product.quantity;
  form.image = null;
  form.imageName = product.image || '';
  form.notes = product.notes || '';
  imagePreview.value = product.image ? `/storage/products/${product.image}` : null;
  showForm.value = true;
};

const cancelEdit = () => {
  editingId.value = null;
  form.name = '';
  form.sku = '';
  form.category = '';
  form.price = 0;
  form.quantity = 0;
  form.image = null;
  form.imageName = '';
  form.notes = '';
  imagePreview.value = null;
  showForm.value = false;
};

onMounted(async () => {
  await store.fetchProducts();
});

const onImageChange = (event) => {
  const file = event.target.files[0] || null;
  form.image = file;
  form.imageName = file ? file.name : form.imageName;
  if (file) {
    const reader = new FileReader();
    reader.onload = (e) => {
      imagePreview.value = e.target.result;
    };
    reader.readAsDataURL(file);
  } else {
    imagePreview.value = null;
  }
};

const fileInput = ref(null);

const triggerFileSelect = () => {
  if (fileInput.value) fileInput.value.click();
};

const submitProduct = async () => {
  try {
    const payload = new FormData();
    payload.append('name', form.name);
    payload.append('sku', form.sku);
    payload.append('category', form.category);
    payload.append('price', form.price);
    payload.append('quantity', form.quantity);
    payload.append('notes', form.notes);
    if (form.image) {
      payload.append('image', form.image);
    }

    if (editingId.value) {
      await store.updateProduct(editingId.value, payload);
      showNotification('Product updated successfully.');
    } else {
      await store.createProduct(payload);
      showNotification('Product added successfully.');
    }
    cancelEdit();
  } catch (err) {
    console.error('Failed to save product:', err);
    showNotification('Failed to save product. Please try again.', 'error');
  }
};

const confirmDelete = async (product) => {
  if (!confirm(`Delete product "${product.name}"? This action cannot be undone.`)) return;
  try {
    await store.deleteProduct(product.id);
    showNotification('Product deleted successfully.');
  } catch (err) {
    console.error('Failed to delete product:', err);
    showNotification('Failed to delete product. Please try again.', 'error');
  }
};

const openImagePreview = (imagePath) => {
  selectedImage.value = imagePath;
};

const closeImagePreview = () => {
  selectedImage.value = null;
};

const openFormImagePreview = () => {
  if (imagePreview.value) {
    selectedImage.value = imagePreview.value;
    return;
  }
  if (form.imageName) {
    selectedImage.value = `/storage/products/${form.imageName}`;
  }
};
</script>

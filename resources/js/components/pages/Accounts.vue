<template>
  <div>
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-3xl font-bold text-gray-800">User Accounts</h2>
      <button @click="showForm = !showForm" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
        Add User
      </button>
    </div>

    <div v-if="showForm" class="card-surface p-6 rounded-3xl shadow-lg mb-6">
      <h3 class="text-xl font-semibold mb-4">New User</h3>
      <form @submit.prevent="submitUser" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">Name</label>
          <input v-model="form.name" type="text" class="w-full px-3 py-2 border rounded-lg" required />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Email</label>
          <input v-model="form.email" type="email" class="w-full px-3 py-2 border rounded-lg" required />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Password</label>
          <input v-model="form.password" type="password" class="w-full px-3 py-2 border rounded-lg" :required="!editingId" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Role</label>
          <select v-model="form.role" class="w-full px-3 py-2 border rounded-lg">
            <option value="">Select role</option>
            <option value="admin">Admin</option>
            <option value="manager">Manager</option>
            <option value="user">User</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Permissions</label>
          <div class="relative">
            <button
              type="button"
              @click="showAuthorityMenu = !showAuthorityMenu"
              class="w-full px-3 py-2 border rounded-lg text-left bg-white flex items-center justify-between hover:bg-slate-50"
            >
              <span v-if="form.permissions.length > 0" class="text-sm">{{ form.permissions.length }} selected</span>
              <span v-else class="text-slate-500">Select permissions</span>
              <i class="fa-solid fa-chevron-down text-sm"></i>
            </button>
            <div
              v-if="showAuthorityMenu"
              class="absolute top-full left-0 right-0 mt-1 bg-white border rounded-lg shadow-lg z-10 p-3 space-y-2"
            >
              <div v-if="availablePermissions.length === 0" class="text-sm text-slate-500 p-2">
                Select a role first
              </div>
              <div v-for="perm in availablePermissions" :key="perm" class="flex items-center">
                <input
                  type="checkbox"
                  :id="`perm-${perm}`"
                  :value="perm"
                  v-model="form.permissions"
                  class="rounded"
                />
                <label :for="`perm-${perm}`" class="ml-2 text-sm cursor-pointer flex-1">{{ formatPermName(perm) }}</label>
              </div>
            </div>
          </div>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Photo</label>
          <div class="flex items-center gap-3">
            <input ref="photoInput" @change="onPhotoChange" type="file" accept="image/*" class="px-3 py-2 border rounded-lg" />
            <div v-if="photoPreview" class="w-12 h-12 rounded overflow-hidden">
              <img :src="photoPreview" class="w-full h-full object-cover" />
            </div>
          </div>
        </div>
        <div class="flex gap-2">
          <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">{{ editingId ? 'Update' : 'Save' }}</button>
          <button type="button" @click="cancelEdit" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded">Cancel</button>
        </div>
      </form>
    </div>

    <div v-if="store.loading" class="text-center text-gray-600">Loading...</div>
    <div v-else-if="store.error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
      {{ store.error }}
    </div>
    <div v-else-if="store.users.length" class="grid gap-6">
      <div v-for="user in store.users" :key="user.id" class="card-surface p-6 rounded-3xl shadow-lg flex items-center justify-between">
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-full overflow-hidden bg-slate-100">
            <img v-if="user.photo" :src="`/storage/avatars/${user.photo}`" class="w-full h-full object-cover" />
          </div>
          <div>
            <h3 class="text-lg font-semibold">{{ user.name }}</h3>
            <p class="text-sm text-slate-500">{{ user.email }}</p>
            <p class="text-sm text-slate-500 mb-2">Role: <span class="font-medium">{{ user.role || '-' }}</span></p>
            <div class="flex flex-wrap gap-1">
              <span v-if="!user.authority" class="text-xs text-slate-400">No permissions assigned</span>
              <span v-for="perm in (user.authority || '').split(',')" v-else :key="perm" class="inline-block text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded whitespace-nowrap">
                {{ formatPermName(perm.trim()) }}
              </span>
            </div>
          </div>
        </div>
        <div class="inline-flex items-center gap-2">
          <button @click.prevent="startEdit(user)" title="Edit" class="text-sky-600 hover:text-sky-800">
            <i class="fa-solid fa-pen-to-square"></i>
          </button>
          <button @click.prevent="confirmDelete(user)" title="Delete" class="text-red-600 hover:text-red-800">
            <i class="fa-solid fa-trash"></i>
          </button>
        </div>
      </div>
    </div>
    <div v-else class="card-surface p-6 rounded-3xl shadow-lg text-center text-slate-400">
      No users yet. Create one to get started!
    </div>

    
  </div>
</template>

<script setup>
import { useAppStore } from '../../stores/app';
import { onMounted, ref, reactive, computed, watch } from 'vue';

const store = useAppStore();
const showForm = ref(false);
const showAuthorityMenu = ref(false);
const editingId = ref(null);
const photoFile = ref(null);
const photoPreview = ref(null);

const rolePermissions = {
  admin: ['view_products', 'edit_products', 'delete_products', 'view_users', 'edit_users', 'delete_users', 'view_accounts', 'edit_accounts', 'view_reports', 'export_reports'],
  manager: ['view_products', 'edit_products', 'view_users', 'view_accounts', 'edit_accounts', 'view_reports', 'export_reports'],
  user: ['view_products', 'view_accounts'],
};

const availablePermissions = computed(() => {
  return rolePermissions[form.role] || [];
});

const formatPermName = (perm) => {
  return perm
    .split('_')
    .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
    .join(' ');
};

const form = reactive({
  name: '',
  email: '',
  password: '',
  role: '',
  permissions: [],
});

onMounted(async () => {
  await store.fetchUsers();
});

watch(() => form.role, (newRole) => {
  const validPerms = rolePermissions[newRole] || [];
  form.permissions = form.permissions.filter(p => validPerms.includes(p));
});

const onPhotoChange = (event) => {
  const file = event.target.files[0] || null;
  photoFile.value = file;
  if (file) {
    const reader = new FileReader();
    reader.onload = (e) => {
      photoPreview.value = e.target.result;
    };
    reader.readAsDataURL(file);
  } else {
    photoPreview.value = null;
  }
};

const submitUser = async () => {
  try {
    const payload = new FormData();
    payload.append('name', form.name);
    payload.append('email', form.email);
    if (form.password) payload.append('password', form.password);
    payload.append('role', form.role);
    payload.append('authority', form.permissions.join(','));
    if (photoFile.value) payload.append('photo', photoFile.value);

    if (editingId.value) {
      await store.updateUser(editingId.value, payload);
    } else {
      await store.createUser(payload);
    }

    await store.fetchUsers();
    cancelEdit();
    showAuthorityMenu.value = false;
  } catch (err) {
    console.error('Failed to save user:', err);
  }
};

const startEdit = (user) => {
  editingId.value = user.id;
  form.name = user.name;
  form.email = user.email;
  form.role = user.role || '';
  form.permissions = user.authority ? user.authority.split(',').map(p => p.trim()) : [];
  form.password = '';
  photoPreview.value = user.photo ? `/storage/avatars/${user.photo}` : null;
  showForm.value = true;
};

const cancelEdit = () => {
  editingId.value = null;
  form.name = '';
  form.email = '';
  form.password = '';
  form.role = '';
  form.permissions = [];
  photoFile.value = null;
  photoPreview.value = null;
  showForm.value = false;
  showAuthorityMenu.value = false;
};

const confirmDelete = async (user) => {
  if (!confirm(`Delete user "${user.name}"? This action cannot be undone.`)) return;
  try {
    await store.deleteUser(user.id);
    await store.fetchUsers();
  } catch (err) {
    console.error('Failed to delete user:', err);
  }
};
</script>

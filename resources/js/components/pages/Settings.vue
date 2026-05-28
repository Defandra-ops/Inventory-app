<template>
  <div>
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Settings</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="card-surface p-6 rounded-3xl shadow-lg">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Profile Settings</h3>
        <div class="space-y-4">
          <div>
            <label class="text-sm font-semibold text-gray-700">Full Name</label>
            <p class="mt-1 text-gray-600">Franklin Doe</p>
          </div>
          <div>
            <label class="text-sm font-semibold text-gray-700">Email</label>
            <p class="mt-1 text-gray-600">franklin@example.com</p>
          </div>
          <div>
            <label class="text-sm font-semibold text-gray-700">Phone</label>
            <p class="mt-1 text-gray-600">+1 (555) 123-4567</p>
          </div>
          <button class="mt-4 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            Edit Profile
          </button>
        </div>
      </div>

      <div class="card-surface p-6 rounded-3xl shadow-lg">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Security Settings</h3>
        <div class="space-y-4">
          <div>
            <label class="text-sm font-semibold text-gray-700">Password</label>
            <button class="mt-1 text-blue-600 hover:underline">Change Password</button>
          </div>
          <div>
            <label class="text-sm font-semibold text-gray-700">Two-Factor Authentication</label>
            <p class="mt-1 text-sm text-gray-600">Not enabled</p>
            <button class="mt-2 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
              Enable 2FA
            </button>
          </div>
        </div>
      </div>

      <div class="card-surface p-6 rounded-3xl shadow-lg col-span-1 md:col-span-2">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Notification Preferences</h3>
        <div class="space-y-3">
          <label class="flex items-center">
            <input type="checkbox" class="mr-3" checked />
            <span class="text-gray-700">Email notifications</span>
          </label>
          <label class="flex items-center">
            <input type="checkbox" class="mr-3" checked />
            <span class="text-gray-700">SMS alerts</span>
          </label>
          <label class="flex items-center">
            <input type="checkbox" class="mr-3" />
            <span class="text-gray-700">Marketing emails</span>
          </label>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
</script>

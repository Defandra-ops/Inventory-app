<template>
  <div>
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-3xl font-bold text-gray-800">Finance Accounts</h2>
      <button @click="showForm = !showForm" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
        Add Account
      </button>
    </div>

    <div v-if="showForm" class="card-surface p-6 rounded-3xl shadow-lg mb-6">
      <h3 class="text-xl font-semibold mb-4">New Account</h3>
      <form @submit.prevent="submitAccount" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">Account Name</label>
          <input v-model="form.name" type="text" class="w-full px-3 py-2 border rounded-lg" required />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Initial Balance</label>
          <input v-model.number="form.balance" type="number" step="0.01" class="w-full px-3 py-2 border rounded-lg" />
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
    <div v-else-if="store.accounts.length" class="grid gap-6">
      <div v-for="account in store.accounts" :key="account.id" class="card-surface p-6 rounded-3xl shadow-lg">
        <div class="flex justify-between items-start mb-4">
          <div>
            <h3 class="text-xl font-semibold text-gray-800">{{ account.name }}</h3>
            <p class="text-2xl font-bold text-green-600">${{ account.balance }}</p>
          </div>
          <button @click="selectAccount(account)" class="text-blue-600 hover:text-blue-800">Add Transaction</button>
        </div>
        <div v-if="account.transactions?.length" class="mt-4 border-t pt-4">
          <h4 class="text-sm font-semibold text-gray-700 mb-2">Recent Transactions</h4>
          <div class="space-y-1">
            <div v-for="(txn, idx) in account.transactions.slice(0, 3)" :key="idx" class="text-sm text-gray-600">
              <span :class="{ 'text-green-600': txn.type === 'credit', 'text-red-600': txn.type === 'debit' }">
                {{ txn.type === 'credit' ? '+' : '-' }}${{ txn.amount }}
              </span>
              <span v-if="txn.description" class="text-gray-500"> - {{ txn.description }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div v-else class="card-surface p-6 rounded-3xl shadow-lg text-center text-slate-400">
      No accounts yet. Create one to get started!
    </div>

    <div v-if="selectedAccount" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
      <div class="card-surface p-6 rounded-3xl shadow-lg max-w-md w-full">
        <h3 class="text-xl font-semibold mb-4">Add Transaction to {{ selectedAccount.name }}</h3>
        <form @submit.prevent="submitTransaction" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700">Type</label>
            <select v-model="txnForm.type" class="w-full px-3 py-2 border rounded-lg">
              <option value="credit">Credit</option>
              <option value="debit">Debit</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Amount</label>
            <input v-model.number="txnForm.amount" type="number" step="0.01" class="w-full px-3 py-2 border rounded-lg" required />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Description</label>
            <input v-model="txnForm.description" type="text" class="w-full px-3 py-2 border rounded-lg" />
          </div>
          <div class="flex gap-2">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Save</button>
            <button type="button" @click="selectedAccount = null" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded">Cancel</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useAppStore } from '../../stores/app';
import { onMounted, ref, reactive } from 'vue';

const store = useAppStore();
const showForm = ref(false);
const selectedAccount = ref(null);
const form = reactive({
  name: '',
  balance: 0,
});
const txnForm = reactive({
  type: 'credit',
  amount: 0,
  description: '',
});

onMounted(async () => {
  await store.fetchAccounts();
});

const submitAccount = async () => {
  try {
    await store.createAccount(form);
    form.name = '';
    form.balance = 0;
    showForm.value = false;
  } catch (err) {
    console.error('Failed to create account:', err);
  }
};

const selectAccount = (account) => {
  selectedAccount.value = account;
  txnForm.type = 'credit';
  txnForm.amount = 0;
  txnForm.description = '';
};

const submitTransaction = async () => {
  try {
    await store.addTransaction(selectedAccount.value.id, txnForm);
    selectedAccount.value = null;
    await store.fetchAccounts();
  } catch (err) {
    console.error('Failed to add transaction:', err);
  }
};
</script>

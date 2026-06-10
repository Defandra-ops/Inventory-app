import { createRouter, createWebHistory } from 'vue-router';
import Dashboard from '../components/pages/Dashboard.vue';
import Products from '../components/pages/Products.vue';
import Accounts from '../components/pages/Accounts.vue';
import Wallet from '../components/pages/Wallet.vue';
import Invoices from '../components/pages/Invoices.vue';
import Cards from '../components/pages/Cards.vue';
import Transactions from '../components/pages/Transactions.vue';
import Charts from '../components/pages/Charts.vue';
import Reports from '../components/pages/Reports.vue';
import Settings from '../components/pages/Settings.vue';

const routes = [
  { path: '/', component: Dashboard, name: 'dashboard' },
  { path: '/dashboard', component: Dashboard, name: 'dashboard-alt' },
  { path: '/wallet', component: Wallet, name: 'wallet' },
  { path: '/invoices', component: Invoices, name: 'invoices' },
  { path: '/cards', component: Cards, name: 'cards' },
  { path: '/transactions', component: Transactions, name: 'transactions' },
  { path: '/charts', component: Charts, name: 'charts' },
  { path: '/reports', component: Reports, name: 'reports' },
  { path: '/settings', component: Settings, name: 'settings' },
  { path: '/inventory', component: Products, name: 'inventory' },
  { path: '/products', component: Products },
  { path: '/accounts', component: Accounts },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;

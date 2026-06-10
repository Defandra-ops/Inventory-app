<template>
  <div :class="[themeClass, 'min-h-screen']">
    <header :class="[surfaceClass, 'border-b shadow-sm']">
      <div class="mx-auto flex max-w-7xl flex-col gap-4 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-4">
          
          <div>
            <p class="text-xs uppercase tracking-[0.35em] text-slate-500">Warehouse + Finance</p>
            <h1 :class="headingTextClass" class="text-2xl font-semibold">Inventory & Money Manager</h1>
          </div>
        </div>

        <div class="flex flex-1 items-center gap-4 px-4 py-2 sm:px-6 sm:py-0">
          <div class="relative w-full max-w-md">
            <input
              type="search"
              placeholder="Search here..."
              :class="inputClass"
            />
            <i class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-slate-400 fa-solid fa-magnifying-glass"></i>
          </div>
        </div>

        <div class="flex items-center gap-4">
          <button :class="toolbarButtonClass" class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold shadow-sm">
            <span class="inline-flex h-2.5 w-2.5 rounded-full bg-sky-500"></span>
            21
          </button>
          <button :class="toolbarIconButtonClass" class="rounded-full p-3 hover:bg-slate-700" title="Notifications">
            <i class="fa-solid fa-bell"></i>
          </button>
          <button :class="toolbarIconButtonClass" class="rounded-full p-3 hover:bg-slate-700" title="Messages">
            <i class="fa-solid fa-comments"></i>
          </button>
          <button
            @click="toggleTheme"
            :aria-pressed="theme.value === 'dark'"
            :class="toolbarIconButtonClass"
            class="rounded-full p-3 hover:bg-slate-700"
            title="Toggle theme"
          >
            <i v-if="theme.value === 'dark'" class="fa-solid fa-moon"></i>
            <i v-else class="fa-solid fa-sun"></i>
          </button>
          <div :class="badgeClass">
            <span class="h-8 w-8 rounded-full bg-slate-700"></span>
            Hello, Denki
          </div>
        </div>
      </div>
    </header>

    <div class="flex min-h-[calc(100vh-5rem)]">
      <aside :class="[asideClass, 'w-80 shrink-0 border-r px-5 py-6']">
        <div class="mb-8">
          <!-- <div class="mb-3 inline-flex items-center gap-2 rounded-2xl bg-sky-600 px-3 py-2 text-xs font-bold uppercase tracking-[0.35em] text-white">
            <span>•</span>
            Payment Admin
          </div> -->
          <h2 :class="headingTextClass" class="text-2xl font-semibold">Warehouse & Finance</h2>
          <p :class="subTextClass" class="mt-2 text-sm">Manage inventory and money in one unified cockpit.</p>
        </div>

        <nav :class="['space-y-2 text-sm', navTextClass]">
          <router-link
            to="/dashboard"
            :class="navLinkClass"
            :active-class="activeLinkClass"
          >
            <i class="fa-solid fa-home"></i>
            <span>Dashboard</span>
          </router-link>

          <router-link
            to="/inventory"
            :class="navLinkClass"
            :active-class="activeLinkClass"
          >
            <i class="fa-solid fa-warehouse"></i>
            <span>Inventory</span>
          </router-link>
          <router-link
            to="/wallet"
            :class="navLinkClass"
            :active-class="activeLinkClass"
          >
            <i class="fa-solid fa-briefcase"></i>
            <span>My Wallet</span>
          </router-link>
          <router-link
            to="/accounts"
            :class="navLinkClass"
            :active-class="activeLinkClass"
          >
            <i class="fa-solid fa-building-columns"></i>
            <span>Accounts</span>
          </router-link>
          <router-link
            to="/transactions"
            :class="navLinkClass"
            :active-class="activeLinkClass"
          >
            <i class="fa-solid fa-exchange-alt"></i>
            <span>Transactions</span>
          </router-link>
          <router-link
            to="/cards"
            :class="navLinkClass"
            :active-class="activeLinkClass"
          >
            <i class="fa-solid fa-credit-card"></i>
            <span>Cards Center</span>
          </router-link>
          <router-link
            to="/transactions"
            :class="navLinkClass"
            :active-class="activeLinkClass"
          >
            <i class="fa-solid fa-exchange-alt"></i>
            <span>Transactions</span>
          </router-link>
          <router-link
            to="/charts"
            :class="navLinkClass"
            :active-class="activeLinkClass"
          >
            <i class="fa-solid fa-chart-line"></i>
            <span>Charts</span>
          </router-link>
          <router-link
            to="/reports"
            :class="navLinkClass"
            :active-class="activeLinkClass"
          >
            <i class="fa-solid fa-file-lines"></i>
            <span>Reports</span>
          </router-link>
          <router-link
            to="/settings"
            :class="navLinkClass"
            :active-class="activeLinkClass"
          >
            <i class="fa-solid fa-cog"></i>
            <span>Settings</span>
          </router-link>
        </nav>
      </aside>

      <main :class="mainClass">
        <router-view />
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';

const openMenu = ref('transactions');
const theme = ref('dark');

const themeClass = computed(() => (theme.value === 'dark' ? 'bg-slate-900 text-slate-100' : 'bg-teal-50 text-slate-900'));

const asideClass = computed(() =>
  theme.value === 'dark'
    ? 'border-slate-800 bg-slate-950 text-slate-100'
    : 'border-slate-200 bg-white text-slate-900'
);

const surfaceClass = computed(() =>
  theme.value === 'dark'
    ? 'border-slate-800 bg-slate-950 text-slate-100'
    : 'border-slate-200 bg-white text-slate-900'
);

const mainClass = computed(() =>
  theme.value === 'dark'
    ? 'flex-1 p-6 bg-slate-900 text-slate-100'
    : 'flex-1 p-6 bg-teal-50 text-slate-900'
);

const navLinkClass = computed(() =>
  theme.value === 'dark'
    ? 'flex items-center gap-3 rounded-2xl border border-slate-700 bg-slate-800 px-4 py-3 font-semibold text-slate-100 transition hover:bg-slate-700'
    : 'flex items-center gap-3 rounded-2xl border border-slate-300 bg-slate-100 px-4 py-3 font-semibold text-slate-900 transition hover:bg-slate-200'
);

const activeLinkClass = computed(() =>
  theme.value === 'dark'
    ? 'border-sky-500 bg-sky-700 text-slate-100'
    : 'border-sky-500 bg-sky-100 text-slate-900'
);

const applyTheme = (t) => {
  const root = document.documentElement;
  if (t === 'dark') root.classList.add('dark');
  else root.classList.remove('dark');
};

onMounted(() => {
  const saved = localStorage.getItem('theme');
  theme.value = saved === 'light' ? 'light' : 'dark';
  applyTheme(theme.value);
});

const toggleTheme = () => {
  theme.value = theme.value === 'dark' ? 'light' : 'dark';
  localStorage.setItem('theme', theme.value);
  applyTheme(theme.value);
};

const toggleMenu = (menu) => {
  openMenu.value = openMenu.value === menu ? '' : menu;
};

const headingTextClass = computed(() =>
  theme.value === 'dark' ? 'text-slate-100' : 'text-slate-900'
);

const inputClass = computed(() =>
  theme.value === 'dark'
    ? 'w-full rounded-full border border-slate-700 bg-slate-800 px-4 py-3 pr-10 text-sm text-slate-100 focus:border-sky-400 focus:outline-none'
    : 'w-full rounded-full border border-slate-300 bg-white px-4 py-3 pr-10 text-sm text-slate-900 focus:border-sky-400 focus:outline-none'
);

const badgeClass = computed(() =>
  theme.value === 'dark'
    ? 'flex items-center gap-3 rounded-full bg-slate-950 px-4 py-2 text-sm font-semibold text-white'
    : 'flex items-center gap-3 rounded-full bg-teal-100 px-4 py-2 text-sm font-semibold text-slate-900'
);

const subTextClass = computed(() =>
  theme.value === 'dark' ? 'text-slate-400' : 'text-slate-500'
);

const navTextClass = computed(() =>
  theme.value === 'dark' ? 'text-slate-300' : 'text-slate-600'
);

const toolbarButtonClass = computed(() =>
  theme.value === 'dark'
    ? 'bg-slate-800 text-slate-100 hover:bg-slate-700'
    : 'bg-slate-100 text-slate-900 hover:bg-slate-200'
);

const toolbarIconButtonClass = computed(() =>
  theme.value === 'dark'
    ? 'bg-slate-800 text-slate-100 hover:bg-slate-700'
    : 'bg-slate-100 text-slate-900 hover:bg-slate-200'
);
</script>

<style>
</style>

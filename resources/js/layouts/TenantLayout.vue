<template>
  <div class="min-h-screen flex flex-col font-sans bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100 transition-all duration-300">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <!-- Logo & Brand -->
          <div class="flex items-center">
            <router-link to="/" class="flex-shrink-0 flex items-center gap-2 group">
              <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white font-bold text-lg shadow-lg group-hover:scale-105 transition-transform">
                {{ tenantName.charAt(0).toUpperCase() }}
              </div>
              <span class="font-bold text-xl tracking-tight text-gray-900 group-hover:text-indigo-600 transition-colors">
                {{ tenantName }}
              </span>
            </router-link>
          </div>

          <!-- Desktop Navigation -->
          <div class="hidden sm:flex sm:items-center sm:space-x-8">
            <router-link 
              to="/" 
              class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors relative py-2"
              active-class="text-indigo-600"
            >
              Home
              <span class="absolute bottom-0 left-0 w-full h-0.5 bg-indigo-600 transform scale-x-0 transition-transform duration-200" :class="{ 'scale-x-100': $route.path === '/' }"></span>
            </router-link>

            <router-link 
              to="/cart" 
              class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors flex items-center gap-1 group"
              active-class="text-indigo-600"
            >
              <span>Cart</span>
              <span v-if="cartStore.totalItems > 0" class="flex h-5 w-5 items-center justify-center rounded-full bg-indigo-600 text-[10px] font-bold text-white group-hover:bg-indigo-700 transition">
                {{ cartStore.totalItems }}
              </span>
            </router-link>

            <div class="h-6 w-px bg-gray-200 mx-2"></div>

            <template v-if="user">
                <router-link v-if="isAdmin" to="/dashboard" class="text-sm font-medium text-gray-500 hover:text-indigo-600 transition-colors">Dashboard</router-link>
                <div class="relative group ml-4">
                    <button class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-gray-900 focus:outline-none py-2">
                        <span>{{ user.name }}</span>
                        <svg class="w-4 h-4 text-gray-400 group-hover:text-gray-600 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                     <!-- Dropdown with bridge to prevent closing -->
                    <div class="absolute right-0 top-full pt-1 w-48 hidden group-hover:block z-50">
                        <div class="bg-white rounded-md shadow-lg py-1 ring-1 ring-black ring-opacity-5">
                            <div class="px-4 py-2 border-b border-gray-100">
                                <p class="text-xs text-gray-500">Signed in as</p>
                                <p class="text-sm font-medium text-gray-900 truncate">{{ user.email }}</p>
                            </div>
                            <router-link v-if="isAdmin" to="/products" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-indigo-600">Manage Products</router-link>
                            <button @click="logout" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Sign out</button>
                        </div>
                    </div>
                </div>
            </template>
            <template v-else>
               <router-link to="/login" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm hover:shadow-md transition-all">
                 Login
               </router-link>
            </template>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <transition name="fade" mode="out-in">
             <router-view></router-view>
        </transition>
      </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100">
      <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="flex items-center gap-2">
            <div class="w-6 h-6 bg-gray-200 rounded flex items-center justify-center text-gray-500 font-bold text-xs">
                {{ tenantName.charAt(0).toUpperCase() }}
            </div>
            <p class="text-center text-sm text-gray-400">&copy; {{ new Date().getFullYear() }} {{ tenantName }} Inc. All rights reserved.</p>
        </div>
        <div class="flex space-x-6">
            <a href="#" class="text-gray-400 hover:text-gray-500 transition-colors">Privacy</a>
            <a href="#" class="text-gray-400 hover:text-gray-500 transition-colors">Terms</a>
            <a href="#" class="text-gray-400 hover:text-gray-500 transition-colors">Support</a>
        </div>
      </div>
    </footer>
  </div>
</template>

<!--
  TenantLayout Component
  
  This component serves as the main layout for the tenant application.
  It includes the navigation bar, main content area with router view, and footer.
  It handles user authentication state for display in the navbar.
-->

<script setup>
import { ref, onMounted } from 'vue';
import { useCartStore } from '../stores/cart';
import { useAuthStore } from '../stores/auth';
import { storeToRefs } from 'pinia';

const tenantName = ref('My');
const cartStore = useCartStore();
const authStore = useAuthStore();
const { user, isAdmin } = storeToRefs(authStore);

// Methods wrapper for template
const logout = () => authStore.logout();

onMounted(async () => {
    if (window.tenant) {
        tenantName.value = window.tenant.id;
    }
    // getUser is handled in router/store, but calling here is safe/idempotent if needed
    if (!authStore.user) {
        await authStore.getUser();
    }
});
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>

<template>
  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 bg-white border-b border-gray-200">
          <h2 class="text-2xl font-bold mb-4">Admin Dashboard</h2>
          <p>You are logged in as: <strong>{{ user?.name }}</strong> ({{ user?.email }})</p>
          <div class="mt-6">
              <h3 class="text-lg font-semibold">Store Statistics</h3>
              <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                  <div class="bg-blue-50 p-4 rounded-lg">
                      <div class="text-blue-500 text-sm uppercase">Total Products</div>
                      <div class="text-2xl font-bold">0</div>
                  </div>
                  <div class="bg-green-50 p-4 rounded-lg">
                      <div class="text-green-500 text-sm uppercase">Total Orders</div>
                      <div class="text-2xl font-bold">0</div>
                  </div>
                  <div class="bg-yellow-50 p-4 rounded-lg">
                      <div class="text-yellow-500 text-sm uppercase">Revenue</div>
                      <div class="text-2xl font-bold">$0.00</div>
                  </div>
              </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<!--
  Dashboard Component
  
  Displays the admin dashboard with store statistics.
  This page is protected and requires admin authentication.
-->
<script setup>
import { onMounted } from 'vue';
import { useAuthStore } from '../stores/auth';
import { storeToRefs } from 'pinia';
import { useRouter } from 'vue-router';

const authStore = useAuthStore();
const { user } = storeToRefs(authStore);
const router = useRouter();

onMounted(async () => {
    // Auth check is now handled by router guard, but we can ensure data is loaded
    if (!authStore.user) {
        await authStore.getUser();
    }
});
</script>

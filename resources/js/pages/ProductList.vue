<template>
  <div class="py-6">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-2xl font-bold text-gray-900">Products</h2>
      <router-link to="/products/create" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-md transition duration-150">
        Add Product
      </router-link>
    </div>

    <div v-if="loading" class="text-center py-8">
      <p class="text-gray-500">Loading products...</p>
    </div>

    <div v-else-if="products.length === 0" class="text-center py-8 bg-gray-50 rounded-lg">
      <p class="text-gray-500">No products yet. Add your first product!</p>
    </div>

    <div v-else class="bg-white shadow overflow-hidden sm:rounded-md">
      <ul class="divide-y divide-gray-200">
        <li v-for="product in products" :key="product.id" class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
          <div class="flex items-center">
            <div class="w-16 h-16 bg-gray-200 rounded-md flex items-center justify-center mr-4">
              <img v-if="product.image" :src="product.image" :alt="product.name" class="w-full h-full object-cover rounded-md">
              <span v-else class="text-gray-400 text-xs">No Image</span>
            </div>
            <div>
              <h3 class="text-lg font-medium text-gray-900">{{ product.name }}</h3>
              <p class="text-sm text-gray-500">${{ product.price }} · Stock: {{ product.stock }}</p>
            </div>
          </div>
          <div class="flex items-center space-x-3">
            <router-link :to="`/products/${product.id}/edit`" class="text-indigo-600 hover:text-indigo-900 font-medium">Edit</router-link>
            <button @click="handleDelete(product.id)" class="text-red-600 hover:text-red-900 font-medium">Delete</button>
          </div>
        </li>
      </ul>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue';
import useProducts from '../composables/useProducts';

const { products, loading, getProducts, deleteProduct } = useProducts();

onMounted(() => {
  getProducts();
});

const handleDelete = async (id) => {
  if (confirm('Are you sure you want to delete this product?')) {
    await deleteProduct(id);
    await getProducts(); // Refresh list
  }
};
</script>

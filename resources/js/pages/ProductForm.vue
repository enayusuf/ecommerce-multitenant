<template>
  <div class="py-6">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">{{ isEdit ? 'Edit Product' : 'Add New Product' }}</h2>

    <form @submit.prevent="handleSubmit" class="bg-white shadow sm:rounded-lg p-6 max-w-2xl">
      <div class="space-y-6">
        <div>
          <label for="name" class="block text-sm font-medium text-gray-700">Product Name</label>
          <input type="text" id="name" v-model="form.name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm px-3 py-2 border">
          <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name[0] }}</p>
        </div>

        <div>
          <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
          <textarea id="description" v-model="form.description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm px-3 py-2 border"></textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label for="price" class="block text-sm font-medium text-gray-700">Price</label>
            <input type="number" id="price" v-model="form.price" step="0.01" min="0" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm px-3 py-2 border">
            <p v-if="errors.price" class="mt-1 text-sm text-red-600">{{ errors.price[0] }}</p>
          </div>

          <div>
            <label for="stock" class="block text-sm font-medium text-gray-700">Stock</label>
            <input type="number" id="stock" v-model="form.stock" min="0" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm px-3 py-2 border">
            <p v-if="errors.stock" class="mt-1 text-sm text-red-600">{{ errors.stock[0] }}</p>
          </div>
        </div>

        <div>
          <label for="image" class="block text-sm font-medium text-gray-700">Image URL</label>
          <input type="text" id="image" v-model="form.image" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm px-3 py-2 border">
        </div>

        <div class="flex items-center">
          <input type="checkbox" id="is_active" v-model="form.is_active" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
          <label for="is_active" class="ml-2 block text-sm text-gray-900">Active</label>
        </div>
      </div>

      <div class="mt-6 flex items-center justify-end space-x-3">
        <router-link to="/products" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-4 rounded-md transition duration-150">
          Cancel
        </router-link>
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-md transition duration-150">
          {{ isEdit ? 'Update Product' : 'Create Product' }}
        </button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { reactive, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import useProducts from '../composables/useProducts';

const route = useRoute();
const router = useRouter();
const { product, errors, getProduct, createProduct, updateProduct } = useProducts();

const isEdit = computed(() => !!route.params.id);

const form = reactive({
  name: '',
  description: '',
  price: 0,
  stock: 0,
  image: '',
  is_active: true,
});

onMounted(async () => {
  if (isEdit.value) {
    await getProduct(route.params.id);
    if (product.value) {
      Object.assign(form, product.value);
    }
  }
});

const handleSubmit = async () => {
  try {
    if (isEdit.value) {
      await updateProduct(route.params.id, form);
    } else {
      await createProduct(form);
    }
    router.push('/products');
  } catch (error) {
    // Errors are handled in composable
  }
};
</script>

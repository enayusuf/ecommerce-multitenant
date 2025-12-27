<template>
  <div>
    <!-- Hero Section -->
    <div class="relative bg-white rounded-3xl overflow-hidden shadow-2xl mb-12 transform hover:scale-[1.01] transition-transform duration-500">
      <div class="absolute inset-0">
        <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" alt="Shop Hero">
        <div class="absolute inset-0 bg-gradient-to-r from-gray-900/90 to-gray-900/20 mix-blend-multiply"></div>
      </div>
      <div class="relative max-w-7xl mx-auto py-24 px-4 sm:py-32 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl animate-fade-in-up">
          Welcome to <span class="text-indigo-400">{{ tenantName }}</span>
        </h1>
        <p class="mt-6 text-xl text-gray-300 max-w-3xl animate-fade-in-up delay-100">
          Discover our curated collection of premium products. Quality you can trust, styles you'll love.
        </p>
        <div class="mt-10 animate-fade-in-up delay-200">
            <a href="#products" class="inline-block bg-white border border-transparent rounded-full py-3 px-8 text-base font-medium text-indigo-900 hover:bg-gray-100 transition-all shadow-lg hover:shadow-xl">
                Shop Now
            </a>
        </div>
      </div>
    </div>

    <!-- Product Grid -->
    <div id="products" class="mb-12">
      <div class="flex items-center justify-between mb-8">
          <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Featured Products</h2>
          <div class="flex gap-2">
            <!-- Filter buttons simplified -->
             <button class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-full shadow-md">All</button>
             <button class="px-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-900">New Arrivals</button>
             <button class="px-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-900">Best Sellers</button>
          </div>
      </div>

      <div v-if="loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 animate-pulse">
         <div v-for="n in 4" :key="n" class="bg-gray-200 h-80 rounded-2xl"></div>
      </div>
      
      <div v-else-if="products.length === 0" class="text-center py-20 bg-white rounded-2xl shadow-sm border border-dashed border-gray-300">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2 2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
        </svg>
        <p class="mt-4 text-gray-500 text-lg">No products found.</p>
        <p class="text-gray-400 text-sm">Check back later for new arrivals.</p>
      </div>

      <div v-else class="grid grid-cols-1 gap-y-10 sm:grid-cols-2 gap-x-6 lg:grid-cols-3 xl:grid-cols-4 xl:gap-x-8">
        <div v-for="product in products" :key="product.id" class="group relative bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col h-full overflow-hidden border border-gray-100">
          <div class="relative w-full aspect-[4/5] bg-gray-100 overflow-hidden group-hover:opacity-100">
             <div class="absolute top-3 right-3 z-10">
                 <button class="p-2 bg-white/80 backdrop-blur rounded-full text-gray-400 hover:text-red-500 transition-colors shadow-sm">
                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                 </button>
             </div>
            <img v-if="product.image" :src="product.image" :alt="product.name" class="w-full h-full object-center object-cover group-hover:scale-110 transition-transform duration-500">
            <div v-else class="w-full h-full flex items-center justify-center text-gray-300 bg-gray-50">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            
            <!-- Quick Add Overlay -->
            <div class="absolute inset-x-0 bottom-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-in-out">
                <button @click.prevent="addToCart(product)" class="w-full bg-indigo-600 text-white py-3 rounded-xl font-semibold shadow-lg hover:bg-indigo-700 active:scale-95 transition-all text-sm flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    Add to Cart
                </button>
            </div>
          </div>
          
          <div class="p-5 flex-1 flex flex-col">
             <div class="flex-1">
                <p class="text-sm text-indigo-500 font-medium mb-1">New Arrival</p>
                <h3 class="text-lg font-bold text-gray-900 mb-1 group-hover:text-indigo-600 transition-colors">
                    {{ product.name }}
                </h3>
                <p class="text-sm text-gray-500 line-clamp-2 mb-3">{{ product.description || 'No description available' }}</p>
             </div>
             <div class="flex items-center justify-between mt-4">
                 <span class="text-xl font-bold text-gray-900">${{ product.price }}</span>
                 <div class="flex items-center text-xs text-gray-500">
                     <span class="w-2 h-2 rounded-full bg-green-500 mr-1"></span>
                     In Stock ({{ product.stock }})
                 </div>
             </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<!--
  Home Page Component
  
  The landing page of the tenant store. 
  Features a hero section and a grid of products fetched from the API.
-->
<script setup>
import { ref, onMounted } from 'vue';
import useProducts from '../composables/useProducts';
import { useCartStore } from '../stores/cart';

const tenantName = ref('My');
const { products, loading, getProducts } = useProducts();
const cartStore = useCartStore();

onMounted(async () => {
    if (window.tenant) {
        tenantName.value = window.tenant.id;
    }
    await getProducts();
});

const addToCart = (product) => {
    cartStore.addToCart(product);
    // Optional: Toast notification here logic
};
</script>

<style scoped>
.animate-fade-in-up {
    animation: fadeInUp 0.8s ease-out forwards;
}
.delay-100 { animation-delay: 0.1s; }
.delay-200 { animation-delay: 0.2s; }

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

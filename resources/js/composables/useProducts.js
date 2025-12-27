import { ref } from 'vue';
import axios from 'axios';

export default function useProducts() {
    const products = ref([]);
    const product = ref(null);
    const errors = ref({});
    const loading = ref(false);

    const getProducts = async () => {
        loading.value = true;
        try {
            const response = await axios.get('/api/products');
            products.value = response.data;
        } catch (error) {
            console.error('Failed to fetch products', error);
        } finally {
            loading.value = false;
        }
    };

    const getProduct = async (id) => {
        loading.value = true;
        try {
            const response = await axios.get(`/api/products/${id}`);
            product.value = response.data;
        } catch (error) {
            console.error('Failed to fetch product', error);
        } finally {
            loading.value = false;
        }
    };

    const createProduct = async (data) => {
        errors.value = {};
        try {
            await axios.get('/sanctum/csrf-cookie');
            const response = await axios.post('/api/products', data);
            return response.data;
        } catch (error) {
            if (error.response && error.response.status === 422) {
                errors.value = error.response.data.errors;
            }
            throw error;
        }
    };

    const updateProduct = async (id, data) => {
        errors.value = {};
        try {
            await axios.get('/sanctum/csrf-cookie');
            const response = await axios.put(`/api/products/${id}`, data);
            return response.data;
        } catch (error) {
            if (error.response && error.response.status === 422) {
                errors.value = error.response.data.errors;
            }
            throw error;
        }
    };

    const deleteProduct = async (id) => {
        try {
            await axios.get('/sanctum/csrf-cookie');
            await axios.delete(`/api/products/${id}`);
        } catch (error) {
            console.error('Failed to delete product', error);
            throw error;
        }
    };

    return {
        products,
        product,
        errors,
        loading,
        getProducts,
        getProduct,
        createProduct,
        updateProduct,
        deleteProduct,
    };
}

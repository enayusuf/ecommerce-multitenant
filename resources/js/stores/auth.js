import { defineStore } from 'pinia';
import axios from 'axios';
import router from '../router';

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: null,
        errors: {},
        loading: false,
    }),

    getters: {
        isAdmin: (state) => state.user?.roles?.some(role => role.name === 'admin') || false,
        isCustomer: (state) => state.user?.roles?.some(role => role.name === 'customer') || false,
        isAuthenticated: (state) => !!state.user,
    },

    actions: {
        async getUser() {
            this.loading = true;
            try {
                const response = await axios.get('/api/user');
                this.user = response.data;
            } catch (error) {
                this.user = null;
            } finally {
                this.loading = false;
            }
        },

        async login(credentials) {
            this.errors = {};
            this.loading = true;
            try {
                await axios.get('/sanctum/csrf-cookie');
                await axios.post('/login', credentials);
                await this.getUser();
                router.push('/');
            } catch (error) {
                if (error.response && error.response.status === 422) {
                    this.errors = error.response.data.errors;
                }
                throw error;
            } finally {
                this.loading = false;
            }
        },

        async logout() {
            try {
                await axios.post('/logout');
            } finally {
                this.user = null;
                router.push('/login');
            }
        },

        hasRole(roleName) {
            return this.user?.roles?.some(role => role.name === roleName) || false;
        }
    }
});

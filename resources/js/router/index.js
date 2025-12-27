import { createRouter, createWebHistory } from 'vue-router';
import TenantLayout from '../layouts/TenantLayout.vue';
import Home from '../pages/Home.vue';
import Login from '../pages/Login.vue';
import Dashboard from '../pages/Dashboard.vue';
import ProductList from '../pages/ProductList.vue';
import ProductForm from '../pages/ProductForm.vue';
import Cart from '../pages/Cart.vue';

const routes = [
    {
        path: '/',
        component: TenantLayout,
        children: [
            {
                path: '',
                name: 'Home',
                component: Home,
            },
            {
                path: 'cart',
                name: 'Cart',
                component: Cart,
            },
            {
                path: 'login',
                name: 'Login',
                component: Login,
            },
            {
                path: 'dashboard',
                name: 'Dashboard',
                component: Dashboard,
                meta: { requiresAuth: true, requiresAdmin: true },
            },
            {
                path: 'products',
                name: 'ProductList',
                component: ProductList,
                meta: { requiresAuth: true, requiresAdmin: true },
            },
            {
                path: 'products/create',
                name: 'ProductCreate',
                component: ProductForm,
                meta: { requiresAuth: true, requiresAdmin: true },
            },
            {
                path: 'products/:id/edit',
                name: 'ProductEdit',
                component: ProductForm,
                meta: { requiresAuth: true, requiresAdmin: true },
            },
        ],
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

// Navigation guard for authentication and authorization
router.beforeEach(async (to, from, next) => {
    // Import dynamically to avoid circular dependency if needed, 
    // though with Pinia it's usually safer than composables with router injection
    const { useAuthStore } = await import('../stores/auth');
    const authStore = useAuthStore();

    // Ensure user is loaded (try to fetch if not present)
    if (!authStore.user && !authStore.loading) {
        await authStore.getUser();
    }

    // Check if route requires authentication
    if (to.meta.requiresAuth && !authStore.user) {
        next({ name: 'Login', query: { redirect: to.fullPath } });
        return;
    }

    // Check if route requires admin role
    if (to.meta.requiresAdmin && authStore.user) {
        if (!authStore.isAdmin) {
            // Redirect non-admin users to home
            next({ name: 'Home' });
            return;
        }
    }

    next();
});

export default router;

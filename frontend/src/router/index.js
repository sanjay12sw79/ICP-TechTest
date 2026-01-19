import { createRouter, createWebHistory } from 'vue-router'
import ProductsView from '../views/ProductsView.vue'
import CartView from '../views/CartView.vue'
import LoginView from '../views/LoginView.vue'
import OrdersView from '../views/OrdersView.vue'
import { useAuthStore } from '../stores/auth'

export const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', redirect: '/login' },
    { path: '/login', component: LoginView },
    { path: '/products', component: ProductsView },
    { path: '/orders', component: OrdersView },
    { path: '/cart', component: CartView },
  ],
})

router.beforeEach(async (to) => {
  const auth = useAuthStore()

  // Always attempt to restore session if user is not known
  if (!auth.user) {
    await auth.fetchMe()
  }

  // If not authenticated and not on login page -> go login
  if (!auth.user && to.path !== '/login') {
    return '/login'
  }

  // If authenticated and trying to go to login -> go products
  if (auth.user && to.path === '/login') {
    return '/products'
  }
})
<script setup>
import { useRoute, useRouter, RouterLink, RouterView } from 'vue-router'
import { computed } from 'vue'
import { http } from './lib/http'
import { useCartStore } from './stores/cart'

const route = useRoute()
const router = useRouter()
const cart = useCartStore()

const cartCount = computed(() => cart.totalItems ?? 0)

const signOut = async () => {
  try {
    await http.post('/logout')
  } catch (_) {
    // ignore; still redirect
  } finally {
    router.replace('/login')
  }
}
</script>

<template>
  <div class="min-h-screen bg-gray-100 text-gray-900">
    <!-- Top bar (hide on login) -->
    <header v-if="route.path !== '/login'" class="bg-slate-900 text-white">
      <div class="max-w-6xl mx-auto px-6">
        <div class="h-14 flex items-center justify-between">
          <!-- Left nav -->
          <nav class="flex items-center gap-6 text-sm font-medium">
            <RouterLink
              to="/products"
              class="hover:text-white/90"
              :class="route.path.startsWith('/products') ? 'text-sky-400' : 'text-white/80'"
            >
              Product List
            </RouterLink>

            <RouterLink
              to="/orders"
              class="hover:text-white/90"
              :class="route.path.startsWith('/orders') ? 'text-sky-400' : 'text-white/80'"
            >
              My Orders
            </RouterLink>
          </nav>

          <!-- Right actions -->
          <div class="flex items-center gap-6 text-sm">
            <RouterLink
              to="/cart"
              class="hover:text-white/90"
              :class="route.path.startsWith('/cart') ? 'text-sky-400' : 'text-white/80'"
            >
              Cart ({{ cartCount }})
            </RouterLink>

            <button
              class="text-white/80 hover:text-white"
              @click="signOut"
            >
              Sign Out
            </button>
          </div>
        </div>
      </div>
    </header>

    <!-- Main: no padding on login, padded elsewhere -->
    <main :class="route.path === '/login' ? 'p-0' : 'max-w-6xl mx-auto p-6'">
      <RouterView />
    </main>
  </div>
</template>

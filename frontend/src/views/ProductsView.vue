<script setup>
import { computed } from 'vue'
import { useQuery } from '@tanstack/vue-query'
import { api } from '../lib/api'
import { useCartStore } from '../stores/cart'

const cart = useCartStore()

const { data, isLoading, isError, error, refetch } = useQuery({
  queryKey: ['products'],
  queryFn: async () => {
    const res = await api.get('/products')
    // Expecting either {data:[...]} or [...]
    return Array.isArray(res.data) ? res.data : (res.data.data ?? res.data)
  },
})

const products = computed(() => data.value ?? [])

function stockLabel(p) {
  const qty = Number(p.stock ?? 0)
  if (qty <= 0) return 'OUT OF STOCK'
  if (qty <= 5) return 'LOW STOCK'
  return 'IN STOCK'
}

function stockBadgeClass(p) {
  const qty = Number(p.stock ?? 0)
  if (qty <= 0) return 'bg-red-50 text-red-700 border-red-200'
  if (qty <= 5) return 'bg-yellow-50 text-yellow-800 border-yellow-200'
  return 'bg-green-50 text-green-700 border-green-200'
}

function canAdd(p) {
  return Number(p.stock ?? 0) > 0
}

function formatPrice(v) {
  const n = Number(v ?? 0)
  return n.toFixed(2)
}

function addToCart(p) {
  if (!canAdd(p)) return
  cart.add(p, 1) // assumes your cart store has add(product, qty)
}
</script>

<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <h1 class="text-lg font-semibold">Products</h1>

      
    </div>

    <!-- Loading / Error -->
    <div v-if="isLoading" class="bg-white border rounded-xl p-6">
      Loading products…
    </div>

    <div v-else-if="isError" class="bg-white border rounded-xl p-6">
      <div class="font-medium text-red-700">Failed to load products</div>
      <div class="text-sm text-gray-600 mt-1">
        {{ error?.response?.data?.message || error?.message || 'Unknown error' }}
      </div>
    </div>

    <!-- Grid -->
    <div
      v-else
      class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"
    >
      <article
        v-for="p in products"
        :key="p.id"
        class="bg-white border rounded-xl overflow-hidden shadow-sm"
      >
        <!-- Image placeholder -->
        <div class="p-4">
          <div class="bg-gray-100 border rounded-lg h-28 flex items-center justify-center">
            <!-- simple placeholder icon -->
            <svg
              class="w-16 h-16 text-gray-300"
              viewBox="0 0 24 24"
              fill="currentColor"
              aria-hidden="true"
            >
              <path
                d="M4 5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5zm2 0v14h12V5H6zm2.75 9.5 2.5-3.2a1 1 0 0 1 1.63-.03l1.87 2.35 1.05-1.24a1 1 0 0 1 1.56.04l1.14 1.52V18H8v-3.5zM9 9a2 2 0 1 1 4 0 2 2 0 0 1-4 0z"
              />
            </svg>
          </div>
        </div>

        <!-- Content -->
        <div class="px-4 pb-4 space-y-3">
          <!-- Badge -->
          <div class="flex">
            <span
              class="text-[10px] font-semibold tracking-wide px-2 py-1 rounded border"
              :class="stockBadgeClass(p)"
            >
              {{ stockLabel(p) }}
            </span>
          </div>

          <!-- Name + SKU -->
          <div class="space-y-1">
            <div class="text-sm font-semibold leading-snug">
              {{ p.name }}
            </div>
            <div class="text-xs text-gray-500">
              SKU: {{ p.sku }}
            </div>
          </div>

          <div class="border-t pt-3 flex items-end justify-between">
            <!-- Price -->
            <div class="text-lg font-bold">
              ${{ formatPrice(p.price) }}
            </div>

            <!-- (optional) tiny stock number -->
            <!-- <div class="text-xs text-gray-500">Qty: {{ p.stock }}</div> -->
          </div>

          <!-- Add to cart -->
          <button
            class="w-full rounded-md py-2 text-sm font-medium"
            :class="canAdd(p)
              ? 'bg-blue-600 text-white hover:bg-blue-700'
              : 'bg-gray-100 text-gray-400 cursor-not-allowed'"
            :disabled="!canAdd(p)"
            @click="addToCart(p)"
          >
            Add to cart
          </button>
        </div>
      </article>
    </div>
  </div>
</template>

<script setup>
import { useQuery } from '@tanstack/vue-query'
import { api } from '../lib/api'

const { data, isLoading, isError, error, refetch } = useQuery({
  queryKey: ['orders'],
  queryFn: async () => {
    const res = await api.get('/orders') // GET http://localhost:8000/api/orders
    return res.data
  },
})

const formatDate = (iso) => {
  if (!iso) return ''
  const d = new Date(iso)
  return d.toLocaleString()
}

const statusClass = (status) => {
  if (status === 'completed') return 'bg-green-50 border-green-200 text-green-800'
  if (status === 'pending') return 'bg-yellow-50 border-yellow-200 text-yellow-800'
  if (status === 'cancelled') return 'bg-red-50 border-red-200 text-red-800'
  return 'bg-gray-50 border-gray-200 text-gray-800'
}
</script>

<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between">
      <h1 class="text-xl font-semibold">My Orders</h1>

      <button
        class="border rounded-lg px-3 py-2 text-sm hover:bg-gray-50"
        @click="refetch()"
      >
        Refresh
      </button>
    </div>

    <!-- Loading -->
    <div v-if="isLoading" class="bg-white border rounded-xl p-6">
      Loading orders…
    </div>

    <!-- Error -->
    <div v-else-if="isError" class="bg-white border rounded-xl p-6">
      <div class="font-medium text-red-700">Failed to load orders</div>
      <div class="text-sm text-gray-600 mt-1">
        {{ error?.response?.data?.message || error?.message || 'Unknown error' }}
      </div>
      <div class="text-sm text-gray-600 mt-1">
        If this is 401, your session is not authenticated.
      </div>
    </div>

    <!-- Empty -->
    <div v-else-if="(data?.data?.length || 0) === 0" class="bg-white border rounded-xl p-6">
      <div class="font-medium">No orders yet.</div>
      <p class="text-sm text-gray-600 mt-1">
        Place an order from the cart and it will show here.
      </p>
    </div>

    <!-- List -->
    <div v-else class="space-y-3">
      <div
        v-for="o in data.data"
        :key="o.id"
        class="bg-white border rounded-xl p-4 space-y-3"
      >
        <div class="flex items-start justify-between gap-4">
          <div>
            <div class="font-semibold">Order #{{ o.id }}</div>
            <div class="text-sm text-gray-600">{{ formatDate(o.created_at) }}</div>
          </div>

          <div class="text-xs px-2 py-1 rounded-full border" :class="statusClass(o.status)">
            {{ o.status }}
          </div>
        </div>

        <div class="border-t pt-3 space-y-2">
          <div
            v-for="it in o.items"
            :key="it.product.id"
            class="flex items-center justify-between text-sm"
          >
            <div class="min-w-0">
              <div class="font-medium truncate">{{ it.product.name }}</div>
              <div class="text-xs text-gray-500">SKU: {{ it.product.sku }}</div>
            </div>

            <div class="flex items-center gap-4">
              <div class="text-gray-600">x{{ it.quantity }}</div>
              <div class="font-semibold">${{ it.product.price }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Pagination hint (if you paginate) -->
    <div v-if="data?.meta" class="text-xs text-gray-500">
      Page {{ data.meta.current_page }} of {{ data.meta.last_page }}
    </div>
  </div>
</template>

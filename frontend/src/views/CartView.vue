<script setup>
import { computed, ref } from 'vue'
import { useMutation } from '@tanstack/vue-query'
import { api } from '../lib/api'
import { useRouter } from 'vue-router'
import { useCartStore } from '../stores/cart'

const cart = useCartStore()
const router = useRouter()

/**
 * Expected cart item shape (adjust in adapter below if needed):
 * cart.items = [
 *   { product: {id,name,sku,price,stock}, quantity: number }
 * ]
 */
const items = computed(() => cart.items ?? [])

// --- helpers (same style as product page) ---
function stockLabel(p) {
  const qty = Number(p?.stock ?? 0)
  if (qty <= 0) return 'OUT OF STOCK'
  if (qty <= 5) return 'LOW STOCK'
  return 'IN STOCK'
}

function stockBadgeClass(p) {
  const qty = Number(p?.stock ?? 0)
  if (qty <= 0) return 'bg-red-50 text-red-700 border-red-200'
  if (qty <= 5) return 'bg-yellow-50 text-yellow-800 border-yellow-200'
  return 'bg-green-50 text-green-700 border-green-200'
}

function money(n) {
  return `$${Number(n ?? 0).toFixed(2)}`
}

// --- totals ---
const subtotal = computed(() =>
  items.value.reduce((sum, it) => sum + Number(it.product.price) * Number(it.quantity), 0)
)

// You can change GST logic here (AU GST 10% as in screenshot vibe)
const gst = computed(() => subtotal.value * 0.1)
const total = computed(() => subtotal.value + gst.value)

// --- quantity actions (adapt to your store) ---
function dec(it) {
  // prefer store methods if you have them
  if (cart.decrement) return cart.decrement(it.product.id)
  if (cart.updateQty) return cart.updateQty(it.product.id, Math.max(1, it.quantity - 1))
  // fallback direct mutation (works if store is reactive)
  it.quantity = Math.max(1, it.quantity - 1)
}

function inc(it) {
  // don't allow above stock if you want
  const max = Number(it.product.stock ?? 999999)
  const next = Math.min(max, it.quantity + 1)

  if (cart.increment) return cart.increment(it.product.id)
  if (cart.updateQty) return cart.updateQty(it.product.id, next)
  it.quantity = next
}

function setQty(it, v) {
  const n = Math.max(1, Number(v || 1))
  const max = Number(it.product.stock ?? 999999)
  const next = Math.min(max, n)

  if (cart.updateQty) return cart.updateQty(it.product.id, next)
  it.quantity = next
}

const canConfirm = computed(() => {
  if (items.value.length === 0) return false
  // block confirm if any item is out of stock or qty > stock
  return items.value.every((it) => {
    const stock = Number(it.product.stock ?? 0)
    return stock > 0 && Number(it.quantity) <= stock
  })
})

// --- create order (calls your backend POST /api/orders) ---
const placing = ref(false)

const placeOrderMutation = useMutation({
  mutationFn: async () => {
    const payload = {
      items: items.value.map((it) => ({
        product_id: it.product.id,
        quantity: Number(it.quantity),
      })),
    }
    const res = await api.post('/orders', payload)
    return res.data
  },
  onSuccess: () => {
    // clear cart (adapt to your store)
    if (cart.clear) cart.clear()
    router.push('/orders')
  },
   onError: (error) => {


    console.error('Order failed', error)
    alert(
      error?.response?.data?.message ||
      'Unable to place order. Please try again.'
    )
    cart.clear()
  },
})

async function confirmOrder() {
  if (!canConfirm.value) return
  placing.value = true
  try {
    await placeOrderMutation.mutateAsync()
  } finally {
    placing.value = false
  }
}
</script>

<template>
  <div class="space-y-4">
    <h1 class="text-2xl font-semibold">Cart</h1>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
      <!-- Left: table -->
      <div class="xl:col-span-8">
        <div class="bg-white border rounded-xl overflow-hidden">
          <!-- Table header -->
          <div class="px-6 py-4 border-b">
            <div class="grid grid-cols-12 text-xs font-semibold text-gray-500">
              <div class="col-span-2">IMAGE</div>
              <div class="col-span-6">PRODUCT</div>
              <div class="col-span-2 text-center">QUANTITY</div>
              <div class="col-span-2 text-right">PRICE</div>
            </div>
          </div>

          <!-- Empty -->
          <div v-if="items.length === 0" class="p-6 text-sm text-gray-600">
            Your cart is empty.
          </div>

          <!-- Rows -->
          <div v-else class="divide-y">
            <div
              v-for="it in items"
              :key="it.product.id"
              class="px-6 py-4"
            >
              <div class="grid grid-cols-12 gap-4 items-center">
                <!-- Image -->
                <div class="col-span-2">
                  <div class="bg-gray-100 border rounded-lg h-16 w-24 flex items-center justify-center">
                    <svg class="w-10 h-10 text-gray-300" viewBox="0 0 24 24" fill="currentColor">
                      <path
                        d="M4 5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5zm2 0v14h12V5H6zm2.75 9.5 2.5-3.2a1 1 0 0 1 1.63-.03l1.87 2.35 1.05-1.24a1 1 0 0 1 1.56.04l1.14 1.52V18H8v-3.5zM9 9a2 2 0 1 1 4 0 2 2 0 0 1-4 0z"
                      />
                    </svg>
                  </div>
                </div>

                <!-- Product -->
                <div class="col-span-6 space-y-1">
                  <div class="flex items-center gap-2">
                    <span
                      class="text-[10px] font-semibold tracking-wide px-2 py-1 rounded border"
                      :class="stockBadgeClass(it.product)"
                    >
                      {{ stockLabel(it.product) }}
                    </span>
                  </div>

                  <div class="font-semibold text-sm">
                    {{ it.product.name }}
                  </div>

                  <div class="text-xs text-gray-500">
                    SKU: {{ it.product.sku }}
                  </div>

                  <!-- stock warning -->
                  <div
                    v-if="Number(it.quantity) > Number(it.product.stock ?? 0)"
                    class="text-xs text-red-600"
                  >
                    Quantity exceeds available stock.
                  </div>
                </div>

                <!-- Quantity -->
                <div class="col-span-2 flex justify-center">
                  <div class="inline-flex items-center border rounded-md overflow-hidden">
                    <button
                      class="px-2 py-1 text-sm hover:bg-gray-50"
                      @click="dec(it)"
                      aria-label="decrease"
                    >
                      −
                    </button>

                    <input
                      class="w-10 text-center text-sm outline-none"
                      :value="it.quantity"
                      @input="setQty(it, $event.target.value)"
                    />

                    <button
                      class="px-2 py-1 text-sm hover:bg-gray-50"
                      @click="inc(it)"
                      aria-label="increase"
                    >
                      +
                    </button>
                  </div>
                </div>

                <!-- Price -->
                <div class="col-span-2 text-right font-semibold text-sm">
                  {{ money(it.product.price) }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right: summary -->
      <div class="xl:col-span-4">
        <div class="bg-white border rounded-xl p-5 space-y-4">
          <div class="font-semibold">Summary</div>

          <div class="space-y-2 text-sm">
            <div class="flex items-center justify-between text-gray-700">
              <span>Product Price</span>
              <span>{{ money(subtotal) }}</span>
            </div>

            <div class="flex items-center justify-between text-gray-700">
              <span>Subtotal</span>
              <span>{{ money(subtotal) }}</span>
            </div>

            <div class="flex items-center justify-between text-gray-700">
              <span>GST</span>
              <span>{{ money(gst) }}</span>
            </div>

            <div class="border-t pt-3 flex items-center justify-between font-semibold">
              <span>Total</span>
              <span>{{ money(total) }}</span>
            </div>
          </div>

          <button
            class="w-full rounded-md py-2 text-sm font-medium"
            :class="canConfirm && !placing
              ? 'bg-blue-600 text-white hover:bg-blue-700'
              : 'bg-gray-100 text-gray-400 cursor-not-allowed'"
            :disabled="!canConfirm || placing"
            @click="confirmOrder"
          >
            {{ placing ? 'Placing…' : 'Confirm Order' }}
          </button>

          <p v-if="!canConfirm && items.length" class="text-xs text-gray-500">
            Ensure all items are in stock and quantities don’t exceed stock.
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

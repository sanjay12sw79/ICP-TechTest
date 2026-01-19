import { defineStore } from 'pinia'

const KEY = 'ordering_cart_v1'

export const useCartStore = defineStore('cart', {
  state: () => ({
    items: JSON.parse(localStorage.getItem(KEY) || '[]'),
  }),

  getters: {
    totalItems: (s) => s.items.reduce((sum, i) => sum + i.quantity, 0),
  },

  actions: {
    save() {
      localStorage.setItem(KEY, JSON.stringify(this.items))
    },

    add(product) {
      const found = this.items.find(i => i.product.id === product.id)
      if (found) found.quantity += 1
      else this.items.push({ product, quantity: 1 })
      this.save()
    },

    setQty(productId, qty) {
      const item = this.items.find(i => i.product.id === productId)
      if (!item) return
      item.quantity = Math.max(1, qty)
      this.save()
    },

    remove(productId) {
      this.items = this.items.filter(i => i.product.id !== productId)
      this.save()
    },

    clear() {
      this.items = []
      this.save()
    },
  },
})

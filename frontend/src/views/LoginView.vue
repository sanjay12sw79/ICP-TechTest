<script setup>
import bgUrl from '../assets/login-bg.jpg'
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const router = useRouter()

const email = ref('')
const password = ref('')
const touched = ref(false)

/**
 * Simple email regex (good UX, not over-strict)
 */
const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/

const emailError = computed(() => {
  if (!touched.value) return null
  if (!email.value) return 'Email is required'
  if (!emailRegex.test(email.value)) return 'Please enter a valid email address'
  return null
})

const passwordError = computed(() => {
  if (!touched.value) return null
  if (!password.value) return 'Password is required'
  if (password.value.length < 6) return 'Password must be at least 6 characters'
  return null
})

const isValid = computed(() => !emailError.value && !passwordError.value)

const submit = async () => {
  touched.value = true
  if (!isValid.value) return

  const ok = await auth.login({
    email: email.value,
    password: password.value,
  })

  if (ok) router.push('/products')
}
</script>

<template>
  <div
    class="min-h-screen w-full flex items-center justify-center bg-cover bg-center relative"
    :style="{ backgroundImage: 'url(' + bgUrl + ')' }"
  >


    <!-- Login card -->
    <div class="relative z-10 w-full max-w-md">
      <div class="bg-white rounded-2xl shadow-xl p-8 space-y-6">
        <div class="text-left">
          <h6 class="font-semibold">Please Enter Your Login Details</h6>
        </div>

        <!-- Backend error -->
        <div
          v-if="auth.error"
          class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg px-4 py-3"
        >
          {{ auth.error }}
        </div>

        <div>
          <label class="text-sm font-medium block mb-1">UserName</label>
          <input
            v-model="email"
            type="email"
            placeholder="you@example.com"
            class="w-full border rounded-lg px-4 py-2 focus:outline-none"
            :class="emailError ? 'border-red-400' : 'focus:ring-2 focus:ring-black/20'"
            @blur="touched = true"
          />
          <p v-if="emailError" class="text-xs text-red-600 mt-1">
            {{ emailError }}
          </p>
        </div>

        <!-- Password -->
        <div>
          <label class="text-sm font-medium block mb-1">Password</label>
          <input
            v-model="password"
            type="password"
            placeholder="••••••••"
            class="w-full border rounded-lg px-4 py-2 focus:outline-none"
            :class="passwordError ? 'border-red-400' : 'focus:ring-2 focus:ring-black/20'"
            @blur="touched = true"
          />
          <p v-if="passwordError" class="text-xs text-red-600 mt-1">
            {{ passwordError }}
          </p>
        </div>

        <!-- Submit -->
        <button
          class="w-full rounded-lg px-4 py-2 font-medium text-white bg-black hover:bg-black/90 disabled:opacity-50"
          :disabled="!isValid || auth.loading"
          @click="submit"
        >
          {{ auth.loading ? 'Signing in…' : 'Login' }}
        </button>

        <div class="text-center text-xs text-gray-500">
          © {{ new Date().getFullYear() }} Ordering System
        </div>
      </div>
    </div>
  </div>
</template>

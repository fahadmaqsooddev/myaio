<template>
  <div class="w-full max-w-lg mx-auto mt-[200px]">
    <div class="text-center mb-8">
      <h2 class="text-4xl font-bold text-white mb-2">
        Enter <span class="text-purple-400">OTP</span>
      </h2>
      <p class="text-gray-400 text-sm">
        Please enter the OTP sent to {{ email }}
      </p>
    </div>

    <form @submit.prevent="$emit('submit')" class="space-y-4">
      <!-- OTP Input -->
      <div>
        <label for="otp" class="block text-gray-300 text-sm font-medium mb-2">One-Time Password</label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 -top-5 pl-6 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
            </svg>
          </div>
          <input
            type="text"
            id="otp"
            name="otp"
            :value="otpDisplay"
            @input="handleInput"
            placeholder="* * * * * *"
            maxlength="11"
            autocomplete="one-time-code"
            class="input-field w-full pl-10 pr-4 py-3 rounded-xl mb-3 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-200 text-center text-2xl tracking-widest"
            required
          />
        </div>
      </div>

      <!-- Submit Button -->
      <button
        type="submit"
        :disabled="loading || otp.length < 6"
        class="btn-gradient w-full text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed hover:shadow-lg hover:shadow-purple-500/25 group"
      >
        <span v-if="loading" class="inline-block animate-spin rounded-full h-5 w-5 border-b-2 border-white mr-3"></span>
        {{ loading ? "Creating Account..." : "Create Account" }}
        <svg v-if="!loading" class="ml-2 h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
        </svg>
      </button>

      <!-- Login Link -->
      <div class="text-center mt-6">
        <p class="text-gray-400 text-sm">
          Already have one?
          <router-link to="/login" class="text-blue-400 hover:text-blue-300 font-medium transition-colors duration-200">
            Sign In and roll
          </router-link>
        </p>
      </div>
    </form>
  </div>
</template>

<script>
import { computed } from "vue"

export default {
  name: "OtpVerification",
  props: {
    email: {
      type: String,
      required: true,
    },
    otp: {
      type: String,
      default: "",
    },
    loading: {
      type: Boolean,
      default: false,
    },
  },
  emits: ["submit", "update:otp"],
  setup(props, { emit }) {
    const otpDisplay = computed(() => props.otp.split("").join(" "))

    const handleInput = (event) => {
      let value = event.target.value.replace(/[^\d]/g, "")
      value = value.slice(0, 6)
      emit("update:otp", value)
      event.target.value = value.split("").join(" ")
    }

    return {
      otpDisplay,
      handleInput,
    }
  },
}
</script>

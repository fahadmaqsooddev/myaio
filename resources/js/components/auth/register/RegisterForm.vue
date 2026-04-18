<template>
  <div class="mt-[100px]">
    <div class="text-center mb-8">
      <h2 class="text-3xl font-bold text-white mb-2">
        Let's get you
        <span class="text-purple-400">started</span>
      </h2>
      <p class="text-gray-400 text-sm">
        Create your account and step into something better
      </p>
    </div>

    <form @submit.prevent="validateAndSubmit" class="space-y-5 max-w-lg mx-auto">
      <!-- Full Name -->
      <div>
        <label for="name" class="block text-gray-100 text-sm font-medium mb-2">Full Name</label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
          </div>
          <input
            type="text"
            id="name"
            name="name"
            :value="formData.name"
            @input="$emit('update:formData', { ...formData, name: $event.target.value })"
            @blur="validateField('name')"
            placeholder="Enter your full name"
            autocomplete="name"
            :class="[
              'input-field w-full pl-10 pr-4 py-3 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 transition-all duration-200',
              errors.name ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'focus:ring-purple-500 focus:border-purple-500'
            ]"
          />
        </div>
        <!-- Added error message for name -->
        <p v-if="errors.name" class="text-red-400 text-xs mt-1">{{ errors.name }}</p>
      </div>

      <!-- Email -->
      <div>
        <label for="email" class="block text-gray-100 text-sm font-medium mb-2">Email</label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
          </div>
          <input
            type="email"
            id="email"
            name="email"
            :value="formData.email"
            @input="$emit('update:formData', { ...formData, email: $event.target.value })"
            @blur="validateField('email')"
            placeholder="Enter your email"
            autocomplete="email"
            :class="[
              'input-field w-full pl-10 pr-4 py-3 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 transition-all duration-200',
              errors.email ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'focus:ring-purple-500 focus:border-purple-500'
            ]"
          />
        </div>
        <!-- Added error message for email -->
        <p v-if="errors.email" class="text-red-400 text-xs mt-1">{{ errors.email }}</p>
      </div>

      <!-- Password -->
      <div>
        <label for="password" class="block text-gray-100 text-sm font-medium mb-2">Password</label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
          </div>
          <input
            :type="showPassword ? 'text' : 'password'"
            id="password"
            name="password"
            :value="formData.password"
            @input="$emit('update:formData', { ...formData, password: $event.target.value })"
            @blur="validateField('password')"
            placeholder="••••••••"
            autocomplete="new-password"
            :class="[
              'input-field w-full pl-10 pr-12 py-3 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 transition-all duration-200',
              errors.password ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'focus:ring-purple-500 focus:border-purple-500'
            ]"
          />
          <button
            type="button"
            @click="$emit('toggle-password')"
            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-100 hover:text-purple-400 transition-colors duration-200"
          >
            <svg v-if="!showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
            <svg v-else class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21" />
            </svg>
          </button>
        </div>
        <!-- Added error message for password -->
        <p v-if="errors.password" class="text-red-400 text-xs mt-1">{{ errors.password }}</p>
      </div>

      <!-- Confirm Password -->
      <div>
        <label for="password_confirmation" class="block text-gray-100 text-sm font-medium mb-2">Confirm Password</label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
          </div>
          <input
            :type="showConfirmPassword ? 'text' : 'password'"
            id="password_confirmation"
            name="password_confirmation"
            :value="formData.password_confirmation"
            @input="$emit('update:formData', { ...formData, password_confirmation: $event.target.value })"
            @blur="validateField('password_confirmation')"
            placeholder="••••••••"
            autocomplete="new-password"
            :class="[
              'input-field w-full pl-10 pr-12 py-3 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 transition-all duration-200',
              errors.password_confirmation ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : 'focus:ring-purple-500 focus:border-purple-500'
            ]"
          />
          <button
            type="button"
            @click="$emit('toggle-confirm-password')"
            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-100 hover:text-purple-400 transition-colors duration-200"
          >
            <svg v-if="!showConfirmPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
            <svg v-else class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21" />
            </svg>
          </button>
        </div>
        <!-- Added error message for confirm password -->
        <p v-if="errors.password_confirmation" class="text-red-400 text-xs mt-1">{{ errors.password_confirmation }}</p>
      </div>

      <!-- Submit Button -->
      <button
        type="submit"
        :disabled="loading"
        class="btn-gradient w-full text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed hover:shadow-lg hover:shadow-purple-500/25 group"
      >
        <span v-if="loading" class="inline-block animate-spin rounded-full h-5 w-5 border-b-2 border-white mr-3"></span>
        {{ loading ? "Validating..." : "Continue" }}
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
import { reactive } from "vue"

export default {
  name: "RegisterForm",
  props: {
    formData: {
      type: Object,
      required: true,
    },
    loading: {
      type: Boolean,
      default: false,
    },
    showPassword: {
      type: Boolean,
      default: false,
    },
    showConfirmPassword: {
      type: Boolean,
      default: false,
    },
  },
  emits: ["submit", "update:formData", "toggle-password", "toggle-confirm-password"],
  setup(props, { emit }) {
    const errors = reactive({
      name: "",
      email: "",
      password: "",
      password_confirmation: "",
    })

    const isValidEmail = (email) => {
      const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/
      return emailRegex.test(email)
    }

    const validateField = (field) => {
      switch (field) {
        case "name":
          if (!props.formData.name?.trim()) {
            errors.name = "Full name is required"
          } else if (props.formData.name.trim().length < 2) {
            errors.name = "Name must be at least 2 characters"
          } else {
            errors.name = ""
          }
          break
        case "email":
          if (!props.formData.email?.trim()) {
            errors.email = "Email is required"
          } else if (!isValidEmail(props.formData.email.trim())) {
            errors.email = "Please enter a valid email (e.g., name@example.com)"
          } else {
            errors.email = ""
          }
          break
        case "password":
          if (!props.formData.password) {
            errors.password = "Password is required"
          } else if (props.formData.password.length < 8) {
            errors.password = "Password must be at least 8 characters"
          } else {
            errors.password = ""
          }
          // Also revalidate confirm password if it has a value
          if (props.formData.password_confirmation) {
            validateField("password_confirmation")
          }
          break
        case "password_confirmation":
          if (!props.formData.password_confirmation) {
            errors.password_confirmation = "Please confirm your password"
          } else if (props.formData.password_confirmation !== props.formData.password) {
            errors.password_confirmation = "Passwords do not match"
          } else {
            errors.password_confirmation = ""
          }
          break
      }
    }

    const validateAndSubmit = () => {
      // Validate all fields
      validateField("name")
      validateField("email")
      validateField("password")
      validateField("password_confirmation")

      // Check if any errors exist
      const hasErrors = Object.values(errors).some((error) => error !== "")
      
      if (!hasErrors) {
        emit("submit")
      }
    }

    return {
      errors,
      validateField,
      validateAndSubmit,
    }
  },
}
</script>

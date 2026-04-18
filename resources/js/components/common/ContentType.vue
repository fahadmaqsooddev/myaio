<template>
  <div class="relative">
    <label v-if="label" class="block text-sm font-medium text-gray-100 mb-2">
      {{ label }}
    </label>
    
    <div class="relative">
      <select
        :value="modelValue"
        @change="handleChange"
        :class="[
          'w-full px-4 py-3 bg-[#131327] rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm appearance-none cursor-pointer',
          'text-[#B0B0B0]  hover:border-gray-500 transition-colors duration-200',
          hasError ? 'border-red-500 focus:ring-red-500' : '',
          modelValue ? 'bg-[#131327] text-[#FFFFFF]' : 'bg-[#131327] text-[#B0B0B0]'
        ]"
        :disabled="disabled"
      >
        <option value="" disabled>{{ placeholder }}</option>
        <option
          v-for="option in options"
          :key="option.value"
          :value="option.value"
          class="bg-gray-700 text-gray-100"
        >
          {{ option.label }}
        </option>
      </select>
      
      <!-- Custom dropdown arrow -->
      <div class="absolute inset-y-0 right-3 flex items-center pr-3 pointer-events-none">
        <svg
          class="w-5 h-5 text-gray-400"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M19 9l-7 7-7-7"
          />
        </svg>
      </div>
    </div>
    
    <!-- Error message -->
    <p v-if="hasError && errorMessage" class="mt-2 text-sm text-red-500">
      {{ errorMessage }}
    </p>
  </div>
</template>

<script setup>
import { computed } from 'vue'

// Props
const props = defineProps({
  modelValue: {
    type: String,
    default: ''
  },
  label: {
    type: String,
    default: ''
  },
  placeholder: {
    type: String,
    default: 'Select content type'
  },
  hasError: {
    type: Boolean,
    default: false
  },
  errorMessage: {
    type: String,
    default: ''
  },
  disabled: {
    type: Boolean,
    default: false
  }
})

// Emits
const emit = defineEmits(['update:modelValue'])

// Content type options
const options = [
  { value: 'Web 2.0', label: 'Web 2.0' },
  { value: 'On-Page', label: 'On-Page Articles' },
  { value: 'Off-Page', label: 'Off-Page Blogs' },
  { value: 'Press Release', label: 'Press Release' }
]

// Methods
const handleChange = (event) => {
  emit('update:modelValue', event.target.value)
}
</script>

<style scoped>
/* Custom select styling for better appearance */
select {
  background-image: none;
}

select:focus {
  outline: none;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.5); /* Tailwind blue-500 with 50% opacity */
  border-color: #3B82F6; /* Optional: match border with blue-500 */
}

select:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

select option {
  background-color: #374151;
  color: #f3f4f6;
}

select option:hover {
  background-color: #4b5563;
}
</style>

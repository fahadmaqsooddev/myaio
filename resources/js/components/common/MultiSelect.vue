<template>
  <div class="relative">
    <!-- Selected Items Display -->
    <div
      @click="toggleDropdown"
      :class="[
        'w-full px-4 py-2 multi-select-input rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition-all cursor-pointer min-h-[48px] flex flex-wrap items-center gap-2',
        hasError ? 'border-red-500' : 'border-gray-600',
        isOpen ? 'ring-2 ring-blue-500 border-transparent' : '',
        props.customClass 
      ]"
    >
      <!-- Selected items as chips -->
      <div v-if="selectedItems.length > 0" class="flex flex-wrap gap-2 flex-1">
        <span
          v-for="item in selectedItems"
          :key="item.value"
          class="inline-flex items-center px-3 py-1 rounded-md text-sm bg-[#4B4B5554] text-white border-green-200"
        >
          {{ item.label }}
          <button
            type="button"
            @click.stop="removeItem(item.value)"
            class="ml-2 text-red-600 hover:text-red-800 transition-colors"
          >
            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
              <path
                fill-rule="evenodd"
                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                clip-rule="evenodd"
              />
            </svg>
          </button>
        </span>
      </div>
      
      <!-- Placeholder when no items selected -->
      <span v-else class="text-gray-500 flex-1">
        {{ userKeywords.length > 0 ? placeholder : 'No keywords available' }}
      </span>
      
      <!-- Dropdown arrow -->
      <svg
        class="w-5 h-5 text-gray-400 transition-transform duration-200"
        :class="{ 'transform rotate-180': isOpen }"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
      >
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
      </svg>
    </div>

    <!-- Dropdown Menu -->
    <div
      v-if="isOpen"
      class="absolute z-50 w-full mt-1 bg-[#131327] rounded-lg shadow-lg max-h-80 overflow-y-auto"
      style="border: .5px solid #B0B0B0;"
    >
      <!-- Search input -->
      <div v-if="searchable" class="p-3 bg-[#131327]">
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Search options..."
          class="w-full px-3 py-2 text-[#B0B0B0] bg-[#131327] text-sm rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none"
          @click.stop
        />
      </div>

      <!-- Options list -->
      <div class="py-1">
        <div
          v-for="option in filteredOptions"
          :key="option.value"
          @click="isKeywordValid(option.value) ? toggleOption(option) : null"
          class="px-3 py-2 text-sm transition-colors flex items-center justify-between hover:bg-[#2A2A3C] text-[#ffff] "
          :class="{
            'cursor-pointer hover:[#2A2A3C]': isKeywordValid(option.value),
            'cursor-not-allowed text-gray-400 opacity-50': !isKeywordValid(option.value)
          }"
        >
          <span>
            {{ option.label }}
            <span v-if="!isKeywordValid(option.value)" class="text-xs ml-2">(Too long)</span>
          </span>
          <svg
            v-if="isSelected(option.value)"
            class="w-4 h-4 text-green-600"
            fill="currentColor"
            viewBox="0 0 20 20"
          >
            <path
              fill-rule="evenodd"
              d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
              clip-rule="evenodd"
            />
          </svg>
        </div>
        
        <!-- No options found -->
        <div v-if="filteredOptions.length === 0" class="px-3 py-2 text-sm text-gray-500 text-center">
          <div v-if="searchQuery">
            No options found for "{{ searchQuery }}"
          </div>
          <div v-else-if="userKeywords.length === 0">
            No website keywords available
          </div>
          <div v-else>
            No options found
          </div>
        </div>
      </div>
    </div>

    <!-- Error message -->
    <p v-if="hasError" class="mt-2 text-sm text-red-500">
      {{ errorMessage }}
    </p>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue'

// Props
const props = defineProps({
  modelValue: {
    type: Array,
    default: () => []
  },
  options: {
    type: Array,
    default: () => []
  },
  placeholder: {
    type: String,
    default: 'Select options...'
  },
  searchable: {
    type: Boolean,
    default: true
  },
  maxSelections: {
    type: Number,
    default: null
  },
  hasError: {
    type: Boolean,
    default: false
  },
  errorMessage: {
    type: String,
    default: ''
  },
   customClass: {
    type: String,
    default: '' 
  }
})

// Emits
const emit = defineEmits(['update:modelValue'])

// Reactive data
const isOpen = ref(false)
const searchQuery = ref('')

// Get keywords from user's localStorage data
const getUserKeywords = () => {
  try {
    const userData = localStorage.getItem('user')
    if (userData) {
      const user = JSON.parse(userData)
      if (user.keywords && user.keywords.website_keywords) {
        let keywords = []
        
        // Handle both string and array formats
        if (typeof user.keywords.website_keywords === 'string') {
          // Parse comma-separated string
          keywords = user.keywords.website_keywords.split(',').map(k => k.trim())
        } else if (Array.isArray(user.keywords.website_keywords)) {
          // Handle array format (legacy)
          keywords = user.keywords.website_keywords.flatMap(item => 
            typeof item === 'string' ? item.split(',').map(k => k.trim()) : 
            (item.keyword ? item.keyword.split(',').map(k => k.trim()) : [])
          )
        }
                
        // Convert to options format and filter by word count
        return keywords
          .filter(k => k.length > 0)
          .map(k => ({
            value: k.toLowerCase(),
            label: k
          }))
          .filter(option => {
            // Filter out keywords with more than 6 words
            const wordCount = option.value.split(' ').length
            return wordCount <= 6
          })
      }
    }
  } catch (error) {
    console.error('Error parsing user keywords from localStorage:', error)
  }
  
  // Return empty array if no keywords found - no fallback data
  return []
}

// Dynamic keyword options from user data
const userKeywords = ref([])

// Use user keywords if no options provided
const availableOptions = computed(() => {
  return props.options.length > 0 ? props.options : userKeywords.value
})

// Computed properties
const selectedItems = computed(() => {
  return availableOptions.value.filter(option => 
    props.modelValue.includes(option.value) && isKeywordValid(option.value)
  )
})

const filteredOptions = computed(() => {
  if (!searchQuery.value) {
    return availableOptions.value
  }
  
  const query = searchQuery.value.toLowerCase()
  return availableOptions.value.filter(option =>
    option.label.toLowerCase().includes(query) ||
    option.value.toLowerCase().includes(query)
  )
})

// Methods
const isKeywordValid = (keyword) => {
  // Check if keyword has 6 words or less
  const wordCount = keyword.split(' ').length
  return wordCount <= 6
}

const toggleDropdown = () => {
  isOpen.value = !isOpen.value
  if (isOpen.value) {
    searchQuery.value = ''
  }
}

const toggleOption = (option) => {
  let newValue = [...props.modelValue]
  
  if (newValue.includes(option.value)) {
    // Remove if already selected
    newValue = newValue.filter(item => item !== option.value)
  } else {
    // Add if not selected, within max limit, and keyword is valid
    if ((!props.maxSelections || newValue.length < props.maxSelections) && isKeywordValid(option.value)) {
      newValue.push(option.value)
    }
  }
  
  emit('update:modelValue', newValue)
}

const removeItem = (value) => {
  const newValue = props.modelValue.filter(item => item !== value)
  emit('update:modelValue', newValue)
}

const isSelected = (value) => {
  return props.modelValue.includes(value)
}

// Close dropdown when clicking outside
const handleClickOutside = (event) => {
  if (!event.target.closest('.relative')) {
    isOpen.value = false
    searchQuery.value = ''
  }
}

// Watcher to filter out invalid keywords
watch(() => props.modelValue, (newValue) => {
  const validKeywords = newValue.filter(keyword => isKeywordValid(keyword))
  if (validKeywords.length !== newValue.length) {
    // Some keywords were invalid, emit the cleaned array
    emit('update:modelValue', validKeywords)
  }
}, { immediate: true })

// Watcher to reload keywords when localStorage changes
watch(() => {
  const userData = localStorage.getItem('user')
  return userData ? JSON.parse(userData).keywords?.website_keywords : null
}, (newKeywords) => {
  if (newKeywords) {
    userKeywords.value = getUserKeywords()
  }
}, { immediate: false })

// Lifecycle
onMounted(() => {
  document.addEventListener('click', handleClickOutside)
  // Load user keywords from localStorage
  userKeywords.value = getUserKeywords()
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>

<style scoped>
/* Custom scrollbar for dropdown */
.overflow-y-auto::-webkit-scrollbar {
  width: 6px;
}

.overflow-y-auto::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 1px;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 1px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}
.multi-select-input {
  border: .5px solid #B0B0B0; /* 1px light gray border */
  border-radius: 0.5rem;      /* rounded corners like Tailwind's rounded-lg */
  min-height: 48px;
  padding: 0.5rem 1rem;       /* matches px-4 py-2 */
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 0.5rem;
  cursor: pointer;
  transition: all 0.2s ease-in-out;
}

.multi-select-input:focus {
  outline: none;
  box-shadow: 0 0 0 2px #3B82F6; /* focus ring similar to Tailwind's ring-2 ring-blue-500 */
}

.multi-select-input.error {
  border-color: #EF4444; /* red for error */
}
</style>

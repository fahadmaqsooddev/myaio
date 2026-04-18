<!-- BusinessSelectionModal.vue -->
<template>
  <div 
    v-if="isVisible" 
    @click="handleOverlayClick" 
    class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
  >
    <!-- Modal Content -->
    <div 
      @click.stop 
      class="bg-white rounded-lg w-full max-w-6xl max-h-[80vh] overflow-hidden shadow-xl"
    >
      <!-- Modal Header -->
      <div class="flex items-center justify-between px-4 py-3">
        <h2 class="text-lg font-semibold text-gray-900">
          {{ businesses.length }} Google Businesses Found
        </h2>
        <button 
          @click="closeModal" 
          class="text-gray-400 hover:text-gray-600 transition-colors"
        >
          <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
          </svg>
        </button>
      </div>

      <!-- Search Bar -->
      <div class="px-4 py-2 bg-gray-50">
        <div class="relative">
          <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
            <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 512 512">
              <path d="M368 208A160 160 0 1 0 48 208a160 160 0 1 0 320 0zM337.1 371.1C301.7 399.2 256.8 416 208 416C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208c0 48.8-16.8 93.7-44.9 129.1L505 471c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0L337.1 371.1z"/>
            </svg>
          </div>
          <input 
            v-model="searchQuery"
            type="text" 
            :placeholder="searchPlaceholder"
            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-auto max-h-96">
        <table class="w-full">
          <thead class="bg-gray-50 sticky top-0">
            <tr>
              <th class="w-12 p-3 text-left">
                <input 
                  type="checkbox" 
                  v-model="selectAll"
                  @change="toggleSelectAll"
                  class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                />
              </th>
              <th class="p-3 text-left font-medium text-gray-900">BUSINESS</th>
              <th class="p-3 text-left font-medium text-gray-900">{{ rightColumnTitle }}</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr 
              v-for="business in filteredBusinesses" 
              :key="business.id"
              class="hover:bg-gray-50 transition-colors"
            >
              <td class="p-3">
                <input 
                  type="checkbox" 
                  v-model="business.selected"
                  @change="updateSelectAll"
                  class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                />
              </td>
              <td class="p-3">
                <div class="flex items-center space-x-2">
                  <div>
                    <div class="font-medium text-gray-900">{{ business.name }}</div>
                    <div v-if="business.address" class="text-sm text-gray-500">
                      {{ business.address }}
                    </div>
                  </div>
                  <a 
                    v-if="business.mapsUrl" 
                    :href="business.mapsUrl" 
                    target="_blank"
                    class="text-gray-400 hover:text-blue-600 transition-colors"
                  >
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 512 512">
                      <path d="M304 24c0 13.3 10.7 24 24 24l102.1 0L207 271c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l223-223L464 184c0 13.3 10.7 24 24 24s24-10.7 24-24l0-160c0-13.3-10.7-24-24-24L328 0c-13.3 0-24 10.7-24 24zM72 32C32.2 32 0 64.2 0 104L0 440c0 39.8 32.2 72 72 72l336 0c39.8 0 72-32.2 72-72l0-128c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 128c0 13.3-10.7 24-24 24L72 464c-13.3 0-24-10.7-24-24l0-336c0-13.3 10.7-24 24-24l128 0c13.3 0 24-10.7 24-24s-10.7-24-24-24L72 32z"/>
                    </svg>
                  </a>
                </div>
              </td>
              <td class="p-3">
                <slot name="rightColumn" :business="business"></slot>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Modal Footer -->
      <div class="flex items-center justify-between p-4 border-t bg-gray-50">
        <button 
          @click="handleSave"
          :disabled="selectedCount === 0"
          :class="[
            'px-4 py-2 rounded-lg',
            selectedCount === 0 
              ? 'bg-gray-200 text-gray-500 cursor-not-allowed'
              : 'bg-blue-600 text-white hover:bg-blue-700'
          ]"
        >
          {{ saveButtonText }} {{ selectedCount }} {{ selectedCount !== 1 ? 'business' : 'business' }}
        </button>
        
        <slot name="footerAction">
          <button 
            @click="handleConnect"
            class="flex items-center space-x-2 text-blue-600 hover:text-blue-800 transition-colors"
          >
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 448 512">
              <path d="M248 72c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 160L40 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l160 0 0 160c0 13.3 10.7 24 24 24s24-10.7 24-24l0-160 160 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-160 0 0-160z"/>
            </svg>
            <span>{{ connectButtonText }}</span>
          </button>
        </slot>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, watch } from 'vue'

export default {
  name: 'BusinessSelectionModal',
  props: {
    isVisible: {
      type: Boolean,
      default: false
    },
    businesses: {
      type: Array,
      default: () => []
    },
    searchPlaceholder: {
      type: String,
      default: 'Search...'
    },
    rightColumnTitle: {
      type: String,
      default: 'KNOWLEDGE GRAPH'
    },
    saveButtonText: {
      type: String,
      default: 'Save'
    },
    connectButtonText: {
      type: String,
      default: 'Connect Google Business Profile'
    },
    closeOnOverlayClick: {
      type: Boolean,
      default: true
    }
  },
  emits: ['close', 'save', 'connect'],
  setup(props, { emit }) {
    const searchQuery = ref('')
    const selectAll = ref(false)

    const filteredBusinesses = computed(() => {
      if (!searchQuery.value) return props.businesses
      return props.businesses.filter(business => 
        business.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
        (business.address && business.address.toLowerCase().includes(searchQuery.value.toLowerCase()))
      )
    })

    const selectedCount = computed(() => {
      return props.businesses.filter(business => business.selected).length
    })

    const toggleSelectAll = () => {
      props.businesses.forEach(business => {
        business.selected = selectAll.value
      })
    }

    const updateSelectAll = () => {
      const allSelected = props.businesses.every(business => business.selected)
      const noneSelected = props.businesses.every(business => !business.selected)
      
      if (allSelected) {
        selectAll.value = true
      } else if (noneSelected) {
        selectAll.value = false
      } else {
        selectAll.value = false
      }
    }

    const handleSave = () => {
      const selected = props.businesses.filter(business => business.selected)
      emit('save', selected)
    }

    const handleConnect = () => {
      emit('connect')
    }

    const closeModal = () => {
      emit('close')
    }

    const handleOverlayClick = () => {
      if (props.closeOnOverlayClick) {
        closeModal()
      }
    }

    // Reset search when modal closes
    watch(() => props.isVisible, (newVal) => {
      if (!newVal) {
        searchQuery.value = ''
      }
    })

    // Update selectAll when businesses change
    watch(() => props.businesses, updateSelectAll, { deep: true })

    return {
      searchQuery,
      selectAll,
      filteredBusinesses,
      selectedCount,
      toggleSelectAll,
      updateSelectAll,
      handleSave,
      handleConnect,
      closeModal,
      handleOverlayClick
    }
  }
}
</script>
<template>
  <div class="min-h-screen">
    <!-- Header Section -->
    <div class=" text-white px-8 py-12">
      <h1 class="text-3xl font-bold mb-4">Auto Respond to Reviews</h1>
      <p class="text-blue-100 text-lg mb-8 max-w-2xl">
        Our AI tool crafts personalized replies, ensuring each review receives the attention it deserves.
      </p>

      <!-- Business Selection and Auto Respond Toggle -->
      <div class="flex items-center justify-between">
        <div class="flex flex-col">
          <label class="text-sm font-medium mb-2">Business</label>
          <button @click="showBusinessModal"
            class="bg-white text-gray-900 rounded-lg px-4 py-3 flex items-center justify-between min-w-[400px] hover:bg-gray-50 transition-colors">
            <div class="flex items-center space-x-3">
              <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 384 512">
                <path
                  d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z" />
              </svg>
              <span class="font-medium">{{ selectedBusiness.name }}</span>
            </div>
            <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 320 512">
              <path
                d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
            </svg>
          </button>
        </div>
      </div>
      <!-- Auto Respond Toggle -->
      <div class="flex items-center space-x-3 opacity-50 cursor-not-allowed mt-4">
        <label class="relative inline-flex items-center">
          <input type="checkbox" v-model="autoRespond" disabled class="sr-only peer" />
          <div
            class="w-11 h-6 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600 opacity-50">
          </div>
        </label>
        <span class="text-white font-medium">Auto Respond: {{ autoRespond ? 'On' : 'Off' }}</span>
      </div>
    </div>

    <!-- Main Content Area -->
    <div class="px-8 py-6">
      <div class="bg-white rounded-lg shadow-sm">
        <!-- Controls Section -->
        <div class="px-6 py-4 border-b border-gray-200">
          <div class="flex items-center justify-between">
            <!-- Left Side Controls -->
            <div class="flex items-center space-x-6">
              <!-- Business Selector -->
              <BusinessDropdown
                v-model="selectedBusiness"
                :businesses="googleBusinesses"
                class="w-[100%]"
              />
              <!-- Search Bar -->
              <div class="relative">
                <div class="absolute inset-y-0  left-0 flex items-center pl-3 pointer-events-none">
                  <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 512 512">
                    <path
                      d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z" />
                  </svg>
                </div>
                <input v-model="searchTerm" type="text" placeholder="Name or Review"
                  class="w-80 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" />

              </div>
              <div class="text-xs text-gray-500 italic mt-1">
                Search term must be at least 3 characters long.
              </div>
            </div>

            <!-- Synchronize Reviews Button -->
            <div class="">
              <button @click="synchronizeReviews" disabled
                class="flex items-center space-x-2 bg-gray-100 text-gray-400 px-4 py-2 rounded-lg transition-colors cursor-not-allowed">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 512 512">
                  <path
                    d="M105.1 202.6c7.7-21.8 20.2-42.3 37.8-59.8c62.5-62.5 163.8-62.5 226.3 0L386.3 160H336c-17.7 0-32 14.3-32 32s14.3 32 32 32H463.5c0 0 0 0 0 0h.4c17.7 0 32-14.3 32-32V64c0-17.7-14.3-32-32-32s-32 14.3-32 32v51.2L414.4 97.6c-87.5-87.5-229.3-87.5-316.8 0C73.2 122 55.6 150.7 44.8 181.4c-5.9 16.7 2.9 34.9 19.5 40.8s34.9-2.9 40.8-19.5zM39 289.3c-5 1.5-9.8 4.2-13.7 8.2c-4 4-6.7 8.8-8.1 14c-.3 1.2-.6 2.5-.8 3.8c-.3 1.7-.4 3.4-.4 5.1V448c0 17.7 14.3 32 32 32s32-14.3 32-32V396.9l17.6 17.5 0 0c87.5 87.4 229.3 87.4 316.7 0c24.4-24.4 42.1-53.1 52.9-83.7c5.9-16.7-2.9-34.9-19.5-40.8s-34.9 2.9-40.8 19.5c-7.7 21.8-20.2 42.3-37.8 59.8c-62.5 62.5-163.8 62.5-226.3 0l-.1-.1L125.6 352H176c17.7 0 32-14.3 32-32s-14.3-32-32-32H48.4c-1.6 0-3.2 .1-4.8 .3s-3.1 .5-4.6 1z" />
                </svg>
                <span>Synchronize Reviews</span>
              </button>
            </div>
          </div>


        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50">
              <tr>
                <th
                  class="sticky left-0 bg-gray-50 px-6 py-3 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider w-24">
                  BUSINESS
                </th>
                <th
                  class="sticky left-24 bg-gray-50 px-6 py-3 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider w-40">
                  NAME
                </th>
                <th
                  class="sticky left-64 bg-gray-50 px-6 py-3 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider w-32">
                  RATING
                </th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider w-96">
                  REVIEW
                </th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider w-96">
                  REPLY
                </th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-900 uppercase tracking-wider w-44">
                  STATUS
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <!-- Reviews Data -->
              <tr v-for="review in paginatedReviews" :key="review.id" class="hover:bg-gray-50 transition-colors">
                <!-- Business -->
                <td class="sticky left-0 bg-white px-6 py-3 whitespace-nowrap text-sm font-medium text-gray-900">
                  {{ review.business }}
                </td>

                <!-- Name -->
                <td class="sticky left-24 bg-white px-6 py-3 whitespace-nowrap text-sm text-gray-900">
                  {{ review.name }}
                </td>

                <!-- Rating -->
                <td class="sticky left-64 bg-white px-6 py-3 whitespace-nowrap text-sm text-gray-900">
                  <div class="flex items-center space-x-1">
                    <template v-for="star in 5" :key="star">
                      <svg :class="[
                        'w-4 h-4',
                        star <= review.rating ? 'text-yellow-400' : 'text-gray-300'
                      ]" fill="currentColor" viewBox="0 0 20 20">
                        <path
                          d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                      </svg>
                    </template>
                    <span class="ml-2 text-sm text-gray-600">{{ review.rating }}</span>
                  </div>
                </td>

                <!-- Review -->
                <td class="px-6 py-3 text-sm text-gray-900">
                  <p class="line-clamp-3 max-w-md">{{ review.review }}</p>
                </td>

                <!-- Reply -->
                <td class="px-6 py-3 text-sm text-gray-900">
                  <div v-if="review.reply" class="max-w-md">
                    <p class="line-clamp-3">{{ review.reply }}</p>
                  </div>
                  <div v-else class="text-gray-400 italic">
                    No reply yet
                  </div>
                </td>

                <!-- Status -->
                <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-900">
                  <span :class="[
                    'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                    review.status === 'Replied' ? 'bg-green-100 text-green-800' : '',
                    review.status === 'Pending' ? 'bg-yellow-100 text-yellow-800' : '',
                    review.status === 'Unanswered' ? 'bg-red-100 text-red-800' : ''
                  ]">
                    {{ review.status }}
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- No Data State -->
        <div v-if="paginatedReviews.length === 0" class="flex flex-col items-center justify-center py-12">
          <div class="mb-4">
            <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
          </div>
          <p class="text-lg font-medium text-gray-500">No data</p>
        </div>

        <!-- Pagination -->
        <div class="flex items-center justify-between px-6 py-3 border-t border-gray-200">
          <div class="text-sm text-gray-500">
            {{ paginationInfo.startItem }} - {{ paginationInfo.endItem }} of {{ paginationInfo.totalItems }} results
            shown
          </div>

          <div class="flex items-center space-x-4">
            <!-- Page Navigation -->
            <div class="flex items-center space-x-2">
              <button @click="previousPage" :disabled="currentPage === 1"
                class="p-2 rounded-lg border border-gray-300 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 320 512">
                  <path
                    d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z" />
                </svg>
              </button>

              <span class="px-3 py-1 text-sm font-medium">{{ currentPage }}</span>

              <button @click="nextPage" :disabled="currentPage >= totalPages"
                class="p-2 rounded-lg border border-gray-300 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 320 512">
                  <path
                    d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z" />
                </svg>
              </button>
            </div>

            <!-- Items Per Page -->
            <div class="flex items-center space-x-2">
              <span class="text-sm text-gray-700">{{ itemsPerPage }}</span>
              <span class="text-sm text-gray-500">/ page</span>
              <div class="relative">
                <button @click="showPageSizeDropdown = !showPageSizeDropdown"
                  class="flex items-center space-x-1 text-gray-500 hover:text-gray-700">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 320 512">
                    <path
                      d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                  </svg>
                </button>

                <!-- Page Size Dropdown -->
                <div v-if="showPageSizeDropdown"
                  class="absolute bottom-full right-0 mb-2 w-20 bg-white rounded-md shadow-lg border border-gray-200 z-10">
                  <div class="py-1">
                    <button v-for="size in availablePageSizes" :key="size" @click="changePageSize(size)" :class="[
                      'block w-full text-left px-3 py-2 text-sm hover:bg-gray-50',
                      size === itemsPerPage ? 'bg-blue-50 text-blue-600' : 'text-gray-700'
                    ]">
                      {{ size }} / page
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Business Selection Modal -->
    <BusinessSelectionModal :isVisible="showModal" :businesses="googleBusinesses"
      searchPlaceholder="Search businesses..." rightColumnTitle="KNOWLEDGE GRAPH" saveButtonText="Save"
      connectButtonText="Connect Google Business Profile" @close="closeModal" @save="handleSaveBusinesses"
      @connect="handleConnectBusiness">
      <!-- Custom content for right column if needed -->
      <template #rightColumn="{ business }">
        <div class="text-gray-400 text-sm">
          <!-- Knowledge graph data would go here -->
        </div>
      </template>
    </BusinessSelectionModal>
  </div>
</template>

<script>
import { ref, computed, watch, onMounted } from 'vue'
import BusinessSelectionModal from './BusinessSelectionModal.vue'
import BusinessDropdown from '@/components/common/BusinessDropdown.vue'

export default {
  name: 'AutoRespondReviews',
  components: {
    BusinessDropdown,
    BusinessSelectionModal
  },
  setup() {
    const selectedBusiness = ref({ name: 'MY AIO', address: '633 W 5th St - Floor 26, Los Angeles, United States' })
    const searchTerm = ref('')
    const autoRespond = ref(false)
    const currentPage = ref(1)
    const itemsPerPage = ref(10)
    const showModal = ref(false)
    const showPageSizeDropdown = ref(false)

    const googleBusinesses = ref([
      {
        id: 1,
        name: 'MY AIO',
        address: '633 W 5th St - Floor 26, Los Angeles, United States',
        mapsUrl: 'https://maps.google.com/maps?cid=16217317781275241679',
        selected: false
      },
      {
        id: 2,
        name: 'Opulent Expedited Cleaning',
        address: '280 SW Clark St - Apt C101 - Issaquah, United States',
        mapsUrl: null,
        selected: false
      },
      {
        id: 3,
        name: 'Tech Solutions Inc',
        address: '1234 Main St, Seattle, United States',
        mapsUrl: 'https://maps.google.com/maps?cid=123456789',
        selected: false
      }
    ])

    // Sample reviews data
    const reviews = ref([])

    const availablePageSizes = ref([5, 10, 20, 50])

    const totalPages = computed(() => {
      return Math.ceil(filteredReviews.value.length / itemsPerPage.value) || 1
    })

    const filteredReviews = computed(() => {
      let filtered = reviews.value

      // Filter by search term
      if (searchTerm.value && searchTerm.value.length >= 3) {
        filtered = filtered.filter(review =>
          review.name.toLowerCase().includes(searchTerm.value.toLowerCase()) ||
          review.review.toLowerCase().includes(searchTerm.value.toLowerCase())
        )
      }

      // Filter by selected business
      if (selectedBusiness.value && selectedBusiness.value.name) {
        filtered = filtered.filter(review => review.business === selectedBusiness.value.name)
      }

      return filtered
    })

    const paginatedReviews = computed(() => {
      const startIndex = (currentPage.value - 1) * itemsPerPage.value
      const endIndex = startIndex + itemsPerPage.value
      return filteredReviews.value.slice(startIndex, endIndex)
    })

    const paginationInfo = computed(() => {
      const totalItems = filteredReviews.value.length
      const startItem = totalItems === 0 ? 0 : (currentPage.value - 1) * itemsPerPage.value + 1
      const endItem = Math.min(currentPage.value * itemsPerPage.value, totalItems)
      return {
        startItem,
        endItem,
        totalItems
      }
    })

    const showBusinessModal = () => {
      showModal.value = true
    }

    const closeModal = () => {
      showModal.value = false
    }

    const handleSaveBusinesses = (selectedBusinesses) => {
      console.log('Saving selected businesses:', selectedBusinesses)

      // Update the selected business if any businesses were selected
      if (selectedBusinesses.length > 0) {
        selectedBusiness.value = selectedBusinesses[0]
      }

      // Reset selections
      googleBusinesses.value.forEach(business => business.selected = false)
      closeModal()
    }

    const handleConnectBusiness = () => {
      console.log('Connecting Google Business Profile...')
    }

    const synchronizeReviews = () => {
      console.log('Synchronizing reviews...')
    }

    const previousPage = () => {
      if (currentPage.value > 1) {
        currentPage.value--
      }
    }

    const nextPage = () => {
      if (currentPage.value < totalPages.value) {
        currentPage.value++
      }
    }

    const changePageSize = (size) => {
      itemsPerPage.value = size
      currentPage.value = 1
      showPageSizeDropdown.value = false
    }

    // Watch for search term changes and reset pagination
    watch(searchTerm, () => {
      currentPage.value = 1
    })

    // Watch for business selection changes and reset pagination
    watch(selectedBusiness, () => {
      currentPage.value = 1
    })

    onMounted(async () => {
      try {
        const { data } = await axios.get('/api/local-seo/gbp-automation-reviews')
        reviews.value = data.data
      } catch (err) {
        console.error('Failed to load reviews:', err)
      }
    })


    return {
      selectedBusiness,
      searchTerm,
      autoRespond,
      currentPage,
      itemsPerPage,
      showModal,
      showPageSizeDropdown,
      googleBusinesses,
      reviews,
      availablePageSizes,
      totalPages,
      filteredReviews,
      paginatedReviews,
      paginationInfo,
      showBusinessModal,
      closeModal,
      handleSaveBusinesses,
      handleConnectBusiness,
      synchronizeReviews,
      previousPage,
      nextPage,
      changePageSize
    }
  }
}
</script>

<style scoped>
/* Line clamp for review content */
.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* Custom toggle switch styles */
.peer:checked+div {
  background-color: #3b82f6;
}

.peer:checked+div:after {
  transform: translateX(100%);
  border-color: white;
}

/* Sticky column shadows */
.sticky {
  box-shadow: 2px 0 5px -2px rgba(0, 0, 0, 0.1);
}
</style>
<template>
  <div class="min-h-screen  text-white">
    <!-- Header Section -->
    <div class="px-6 py-8">
      <h1 class="text-3xl font-bold text-white mb-2">Cloud Stacks</h1>
      <p class="text-gray-300 text-sm mb-8 max-w-2xl leading-relaxed">
        Create and index Cloud Stacks with precision and simplicity. This tool helps you
        build interconnected web properties that strengthen your online presence and
        improve search engine performance.
      </p>

      <button @click="showCloudStackModal = true"
        class="bg-blue-500 hover:bg-blue-700 text-white px-6 py-3 rounded-lg flex items-center gap-3 transition-colors duration-200 font-medium">
        Create Cloud Stacks (15 credits)
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512">
          <path
            d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z" />
        </svg>
      </button>

      <!-- Press Release Modal (repurposed for Cloud Stacks) -->
      <PressReleaseModal :is-visible="showCloudStackModal" :distribution-channels="cloudStackSites"
        :modal-title="'Create Cloud Stack'" @close="handleModalClose" @submit="handleCloudStackSubmit" />
    </div>

    <!-- Table Section -->
    <div class="px-6">
      <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Filter Section -->
        <div class="bg-gray-50 px-6 py-2 border-b border-gray-200">
          <div class="flex flex-col sm:flex-row gap-4">
            <!-- Target Page or Keyword Filter -->
            <div class="relative">
              <button @click="toggleSearchDropdown"
                class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-md bg-white text-gray-600 hover:bg-gray-50 transition-colors duration-200 min-w-[200px] justify-between">
                <div class="flex items-center gap-2">
                  <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 512 512">
                    <path
                      d="M384 208A176 176 0 1 0 32 208a176 176 0 1 0 352 0zM343.3 366C307 397.2 259.7 416 208 416C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208c0 51.7-18.8 99-50 135.3L507.3 484.7c6.2 6.2 6.2 16.4 0 22.6s-16.4 6.2-22.6 0L343.3 366z" />
                  </svg>
                  <span class="text-sm">Target page or keyword</span>
                </div>
                <svg class="w-4 h-4 text-gray-400 transition-transform duration-200"
                  :class="{ 'rotate-180': searchDropdownOpen }" fill="currentColor" viewBox="0 0 320 512">
                  <path
                    d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                </svg>
              </button>

              <!-- Search Dropdown -->
              <Transition name="fade">
                <div v-if="searchDropdownOpen"
                  class="absolute top-full left-0 right-0 mt-1 bg-white border border-gray-200 rounded-md shadow-lg z-10">
                  <div class="p-3">
                    <input v-model="searchTerm" type="text" placeholder="Search target pages or keywords..."
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900"
                      @input="handleSearch">
                  </div>
                </div>
              </Transition>
            </div>

            <!-- Status Filter -->
            <div class="relative">
              <button @click="toggleStatusDropdown"
                class="flex items-center gap-2 px-4 py-2 border border-gray-300 rounded-md bg-white text-gray-600 hover:bg-gray-50 transition-colors duration-200 min-w-[120px] justify-between">
                <span class="text-sm">{{ selectedStatus }}</span>
                <svg class="w-4 h-4 text-gray-400 transition-transform duration-200"
                  :class="{ 'rotate-180': statusDropdownOpen }" fill="currentColor" viewBox="0 0 320 512">
                  <path
                    d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                </svg>
              </button>

              <!-- Status Dropdown -->
              <Transition name="fade">
                <div v-if="statusDropdownOpen"
                  class="absolute top-full left-0 right-0 mt-1 bg-white border border-gray-200 rounded-md shadow-lg z-10">
                  <div class="py-1">
                    <button v-for="status in statusOptions" :key="status" @click="selectStatus(status)"
                      class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-150"
                      :class="{ 'bg-blue-50 text-blue-700': status === selectedStatus }">
                      {{ status }}
                    </button>
                  </div>
                </div>
              </Transition>
            </div>
          </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
          <!-- Desktop Table -->
          <div class="hidden md:block">
            <table class="w-full">
              <thead>
                <tr class="bg-gray-100 border-b border-gray-200">
                  <th class="text-left px-6 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    TARGET PAGE
                  </th>
                  <th class="text-left px-6 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    TARGET KEYWORD
                  </th>
                  <th class="text-left px-6 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    CLOUDS STACK STATUS
                  </th>
                  <th class="w-10 px-6 py-4"></th>
                </tr>
              </thead>
              <tbody class="bg-white">
                <tr v-for="(item, index) in paginatedCloudStacks" :key="index"
                  class="border-b border-gray-100 hover:bg-gray-50 transition-colors duration-150">
                  <td class="px-6 py-3">
                    <a :href="item.targetPage" target="_blank"
                      class="text-blue-600 hover:text-blue-800 underline text-sm">
                      {{ item.targetPage }}
                    </a>
                  </td>
                  <td class="px-6 py-3 text-gray-900 text-sm">
                    {{ item.targetKeyword }}
                  </td>
                  <td class="px-6 py-3">
                    <button @click="selectSites(item)"
                      class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md flex items-center gap-2 text-sm font-medium transition-colors duration-200">
                      <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path
                          d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                      </svg>
                      Select Sites
                      <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 320 512">
                        <path
                          d="M182.6 470.6c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-9.2-9.2-11.9-22.9-6.9-34.9s16.6-19.8 29.6-19.8l256 0c12.9 0 24.6 7.8 29.6 19.8s2.2 25.7-6.9 34.9l-128 128z" />
                      </svg>
                    </button>
                  </td>
                  <td class="px-6 py-3 text-right">
                    <button @click="showOptions(item)"
                      class="text-gray-400 hover:text-gray-600 p-1 rounded-full hover:bg-gray-100 transition-colors duration-200">
                      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 896 896">
                        <path
                          d="M456 231a56 56 0 10112 0 56 56 0 10-112 0zm0 280a56 56 0 10112 0 56 56 0 10-112 0zm0 280a56 56 0 10112 0 56 56 0 10-112 0z" />
                      </svg>
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Mobile View -->
          <div class="md:hidden">
            <div v-for="(item, index) in paginatedCloudStacks" :key="index"
              class="p-4 border-b border-gray-200 bg-white">
              <div class="space-y-3">
                <div>
                  <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Target Page</div>
                  <a :href="item.targetPage" target="_blank"
                    class="text-blue-600 hover:text-blue-800 underline text-sm break-all">
                    {{ item.targetPage }}
                  </a>
                </div>
                <div>
                  <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Target Keyword</div>
                  <div class="text-gray-900 text-sm">{{ item.targetKeyword }}</div>
                </div>
                <div class="flex items-center justify-between">
                  <button @click="selectSites(item)"
                    class="bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded-md flex items-center gap-2 text-sm font-medium transition-colors duration-200">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                      <path
                        d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                    </svg>
                    Select Sites
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 320 512">
                      <path
                        d="M182.6 470.6c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-9.2-9.2-11.9-22.9-6.9-34.9s16.6-19.8 29.6-19.8l256 0c12.9 0 24.6 7.8 29.6 19.8s2.2 25.7-6.9 34.9l-128 128z" />
                    </svg>
                  </button>
                  <button @click="showOptions(item)"
                    class="text-gray-400 hover:text-gray-600 p-2 rounded-full hover:bg-gray-100 transition-colors duration-200">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 896 896">
                      <path
                        d="M456 231a56 56 0 10112 0 56 56 0 10-112 0zm0 280a56 56 0 10112 0 56 56 0 10-112 0zm0 280a56 56 0 10112 0 56 56 0 10-112 0z" />
                    </svg>
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Empty State -->
          <div v-if="filteredCloudStacks.length === 0" class="text-center py-12 bg-white">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No cloud stacks found</h3>
            <p class="mt-1 text-sm text-gray-500">Try adjusting your search criteria or create a new cloud stack.</p>
          </div>
        </div>

        <!-- Pagination Footer -->
        <div class="bg-white px-6 py-4 border-t border-gray-200">
          <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="text-sm text-gray-500">
              {{ paginationText }}
            </div>

            <div class="flex items-center gap-2">
              <!-- Previous Button -->
              <button @click="previousPage" :disabled="currentPage === 1"
                class="p-2 text-gray-400 hover:text-gray-600 disabled:opacity-50 disabled:cursor-not-allowed transition-colors duration-200">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 896 896">
                  <path
                    d="M724 218.3V141c0-6.7-7.7-10.4-12.9-6.3L260.3 486.8a31.86 31.86 0 000 50.3l450.8 352.1c5.3 4.1 12.9.4 12.9-6.3v-77.3c0-4.9-2.3-9.6-6.1-12.6l-360-281 360-281.1c3.8-3 6.1-7.7 6.1-12.6z" />
                </svg>
              </button>

              <!-- Page Number -->
              <div class="bg-gray-900 text-white px-3 py-1 rounded text-sm font-medium">
                {{ currentPage }}
              </div>

              <!-- Next Button -->
              <button @click="nextPage" :disabled="currentPage >= totalPages"
                class="p-2 text-gray-400 hover:text-gray-600 disabled:opacity-50 disabled:cursor-not-allowed transition-colors duration-200">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 896 896">
                  <path
                    d="M765.7 486.8L314.9 134.7A7.97 7.97 0 00302 141v77.3c0 4.9 2.3 9.6 6.1 12.6l360 281.1-360 281.1c-3.9 3-6.1 7.7-6.1 12.6V883c0 6.7 7.7 10.4 12.9 6.3l450.8-352.1a31.96 31.96 0 000-50.4z" />
                </svg>
              </button>

              <!-- Items per page selector -->
              <select v-model="itemsPerPage" @change="handleItemsPerPageChange"
                class="ml-2 px-3 py-1 text-sm border border-gray-300 rounded bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="5">5 / page</option>
                <option value="10">10 / page</option>
                <option value="25">25 / page</option>
                <option value="50">50 / page</option>
              </select>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Simple Modal (kept for other buttons) -->
    <Teleport to="body">
      <Transition name="modal">
        <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
          <div class="bg-white rounded-lg p-6 max-w-md w-full transform transition-all duration-300">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ modalTitle }}</h3>
            <p class="text-gray-600 mb-4">{{ modalMessage }}</p>
            <div class="flex justify-end gap-2">
              <button @click="closeModal"
                class="px-4 py-2 text-gray-600 hover:text-gray-800 transition-colors duration-200">
                Cancel
              </button>
              <button @click="closeModal"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                OK
              </button>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import PressReleaseModal from './PressReleaseModal.vue'

// Reactive data
const searchDropdownOpen = ref(false)
const statusDropdownOpen = ref(false)
const searchTerm = ref('')
const selectedStatus = ref('Status')
const statusOptions = ['Status', 'All', 'Active', 'Pending', 'Completed', 'Failed']
const currentPage = ref(1)
const itemsPerPage = ref(10)
const showModal = ref(false)
const modalTitle = ref('')
const modalMessage = ref('')
const showCloudStackModal = ref(false)
const selectedCloudStackItem = ref(null)

// Cloud Stack Sites (repurposed as distribution channels for the modal)
const cloudStackSites = ref([
  { id: 'blogger', name: 'Blogger', description: 'Google\'s free blogging platform', reach: 50000, cost: 0 },
  { id: 'wordpress', name: 'WordPress.com', description: 'Popular content management system', reach: 75000, cost: 0 },
  { id: 'tumblr', name: 'Tumblr', description: 'Microblogging and social platform', reach: 30000, cost: 0 },
  { id: 'medium', name: 'Medium', description: 'Professional publishing platform', reach: 40000, cost: 0 },
  { id: 'weebly', name: 'Weebly', description: 'Drag-and-drop website builder', reach: 25000, cost: 0 },
  { id: 'wix', name: 'Wix', description: 'Cloud-based web development platform', reach: 35000, cost: 0 },
  { id: 'squarespace', name: 'Squarespace', description: 'Website builder and hosting service', reach: 45000, cost: 0 },
  { id: 'github', name: 'GitHub Pages', description: 'Static site hosting from GitHub', reach: 60000, cost: 0 },
  { id: 'netlify', name: 'Netlify', description: 'Modern web development platform', reach: 55000, cost: 0 }
])

// Sample data
const cloudStacks = ref([])

onMounted(async () => {
  try {
    const res = await axios.get('/api/authority-building/cloud-stacks')
    cloudStacks.value = res.data.data
  } catch (err) {
    console.error('Failed to load Cloud Stacks data', err)
  }
})

// Computed properties
const filteredCloudStacks = computed(() => {
  let filtered = cloudStacks.value

  // Filter by search term
  if (searchTerm.value) {
    filtered = filtered.filter(item =>
      item.targetPage.toLowerCase().includes(searchTerm.value.toLowerCase()) ||
      item.targetKeyword.toLowerCase().includes(searchTerm.value.toLowerCase())
    )
  }

  // Filter by status
  if (selectedStatus.value !== 'Status' && selectedStatus.value !== 'All') {
    filtered = filtered.filter(item => item.status === selectedStatus.value)
  }

  return filtered
})

const totalPages = computed(() => {
  return Math.ceil(filteredCloudStacks.value.length / itemsPerPage.value)
})

const paginatedCloudStacks = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value
  const end = start + itemsPerPage.value
  return filteredCloudStacks.value.slice(start, end)
})

const paginationText = computed(() => {
  if (filteredCloudStacks.value.length === 0) return '0 results shown'
  const start = (currentPage.value - 1) * itemsPerPage.value + 1
  const end = Math.min(start + itemsPerPage.value - 1, filteredCloudStacks.value.length)
  return `${start} - ${end} of ${filteredCloudStacks.value.length} results shown`
})

// Methods
const toggleSearchDropdown = () => {
  searchDropdownOpen.value = !searchDropdownOpen.value
  statusDropdownOpen.value = false
}

const toggleStatusDropdown = () => {
  statusDropdownOpen.value = !statusDropdownOpen.value
  searchDropdownOpen.value = false
}

const selectStatus = (status) => {
  selectedStatus.value = status
  statusDropdownOpen.value = false
  currentPage.value = 1
}

const handleSearch = () => {
  currentPage.value = 1
}

const selectSites = (item) => {
  // Store the selected item for context
  selectedCloudStackItem.value = item
  // Open the PressReleaseModal instead of the simple modal
  showCloudStackModal.value = true
}


const showModalDialog = (title, message) => {
  modalTitle.value = title
  modalMessage.value = message
  showModal.value = true
}

const closeModal = () => {
  showModal.value = false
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

const handleItemsPerPageChange = () => {
  currentPage.value = 1
}

const handleClickOutside = (e) => {
  if (!e.target.closest('.relative')) {
    searchDropdownOpen.value = false
    statusDropdownOpen.value = false
  }
}

// Modal event handlers
const handleModalClose = () => {
  showCloudStackModal.value = false
  selectedCloudStackItem.value = null
}

const getModalTitle = () => {
  if (selectedCloudStackItem.value) {
    return `Select Sites for ${selectedCloudStackItem.value.targetKeyword}`
  }
  return 'Create Cloud Stack'
}

const handleCloudStackSubmit = (submissionData) => {
  if (selectedCloudStackItem.value) {
    // Update existing item with selected sites
    selectedCloudStackItem.value.selectedSites = submissionData.selectedChannels
    selectedCloudStackItem.value.status = 'Completed'
    console.log('Sites selected for cloud stack:', selectedCloudStackItem.value, submissionData)
  } else {
    // Create new cloud stack
    const newId = Math.max(...cloudStacks.value.map(r => r.id || 0), 0) + 1
    cloudStacks.value.push({
      id: newId,
      targetPage: submissionData.targetUrl,
      targetKeyword: submissionData.targetKeywords,
      status: 'Active',
      selectedSites: submissionData.selectedChannels
    })
    console.log('Cloud Stack created:', submissionData)
  }

  showCloudStackModal.value = false
  selectedCloudStackItem.value = null
}

// Lifecycle
onMounted(() => {
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>

<style scoped>
/* Transitions */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.modal-enter-active,
.modal-leave-active {
  transition: all 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
  transform: scale(0.95);
}
</style>
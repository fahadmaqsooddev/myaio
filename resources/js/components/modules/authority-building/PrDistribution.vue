<!-- Main Press Release Component -->
<template>
  <div class="flex-1 overflow-hidden max-w-7xl mx-auto">
    <!-- Header Section -->
    <div class="px-6 py-4 max-w-4xl">
      <div class="flex items-center justify-between">
        <div>
          <div class="flex items-center mb-2">
            <h1 class="text-xl font-semibold text-gray-100">Press Release Distribution</h1>
          </div>
          <p class="text-sm text-gray-200 max-w-4xl leading-relaxed">
            Seamlessly distribute press releases to a wide network of media outlets, journalists, and online
            publications.
            Ensure broad coverage, helping brands maximize visibility and reach targeted audiences effectively.
          </p>
        </div>

      </div>
      <button @click="showAddModal = true"
        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-colors">
        <span>Add Press Release</span>
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512">
          <path
            d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z" />
        </svg>
      </button>
    </div>

    <!-- Content Container -->
    <div class="px-6 mt-5">
      <!-- Collapsible Section -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <!-- Collapse Content -->
        <div v-show="isExpanded" class="border-t border-gray-200">
          <div class="px-4 py-2">
            <!-- Filters -->
            <div class="flex items-center justify-between mb-4">
              <div class="flex items-center space-x-4">
                <!-- Search Filter -->
                <div class="relative">
                  <button @click="showSearchDropdown = !showSearchDropdown"
                    class="flex items-center space-x-2 px-3 py-2 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 512 512">
                      <path
                        d="M384 208A176 176 0 1 0 32 208a176 176 0 1 0 352 0zM343.3 366C307 397.2 259.7 416 208 416C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208c0 51.7-18.8 99-50 135.3L507.3 484.7c6.2 6.2 6.2 16.4 0 22.6s-16.4 6.2-22.6 0L343.3 366z" />
                    </svg>
                    <span class="text-sm text-gray-700">Target page or keyword</span>
                    <svg class="w-3 h-3 text-gray-500" fill="currentColor" viewBox="0 0 320 512">
                      <path
                        d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                    </svg>
                  </button>

                  <!-- Search Dropdown -->
                  <div v-if="showSearchDropdown" v-click-outside="() => showSearchDropdown = false"
                    class="absolute top-full left-0 mt-1 w-64 bg-white border border-gray-200 rounded-md shadow-lg z-10">
                    <div class="p-3">
                      <input v-model="searchQuery" type="text" placeholder="Search by page or keyword..."
                        class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                  </div>
                </div>

                <!-- Status Filter -->
                <div class="relative">
                  <button @click="showStatusDropdown = !showStatusDropdown"
                    class="flex items-center space-x-2 px-3 py-2 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                    <span class="text-sm text-gray-700">Status</span>
                    <svg class="w-3 h-3 text-gray-500" fill="currentColor" viewBox="0 0 320 512">
                      <path
                        d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                    </svg>
                  </button>

                  <!-- Status Dropdown -->
                  <div v-if="showStatusDropdown" v-click-outside="() => showStatusDropdown = false"
                    class="absolute top-full left-0 mt-1 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-10">
                    <div class="py-1">
                      <button @click="selectStatus('')" :class="{ 'bg-blue-50 text-blue-700': statusFilter === '' }"
                        class="w-full text-left px-3 py-2 text-sm hover:bg-gray-50 transition-colors">
                        All Statuses
                      </button>
                      <button @click="selectStatus('published')"
                        :class="{ 'bg-blue-50 text-blue-700': statusFilter === 'published' }"
                        class="w-full text-left px-3 py-2 text-sm hover:bg-gray-50 transition-colors">
                        Published
                      </button>
                      <button @click="selectStatus('draft')"
                        :class="{ 'bg-blue-50 text-blue-700': statusFilter === 'draft' }"
                        class="w-full text-left px-3 py-2 text-sm hover:bg-gray-50 transition-colors">
                        Draft
                      </button>
                      <button @click="selectStatus('pending')"
                        :class="{ 'bg-blue-50 text-blue-700': statusFilter === 'pending' }"
                        class="w-full text-left px-3 py-2 text-sm hover:bg-gray-50 transition-colors">
                        Pending
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Table -->
            <div class="overflow-hidden border border-gray-200 rounded-lg">
              <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                  <thead class="bg-gray-50">
                    <tr>
                      <th class="px-6 py-2 text-left">
                        <div class="text-xs font-medium text-gray-500 uppercase tracking-wider">TARGET PAGE</div>
                      </th>
                      <th class="px-6 py-2 text-left">
                        <div class="text-xs font-medium text-gray-500 uppercase tracking-wider">TARGET KEYWORD</div>
                      </th>
                      <th class="px-6 py-2 text-left">
                        <div class="text-xs font-medium text-gray-500 uppercase tracking-wider">PRESS RELEASE STATUS
                        </div>
                      </th>
                    </tr>
                  </thead>
                  <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="item in filteredData" :key="item.id" class="hover:bg-gray-50 transition-colors">
                      <td class="px-6 py-3">
                        <div class="text-sm text-blue-600 hover:text-blue-800 max-w-md truncate cursor-pointer"
                          @click="openUrl(item.targetPage)">
                          {{ item.targetPage }}
                        </div>
                      </td>
                      <td class="px-6 py-3">
                        <div class="text-sm text-gray-900 max-w-xs">
                          {{ item.targetKeywords }}
                        </div>
                      </td>
                      <td class="px-6 py-3">
                        <div class="flex items-center space-x-2">
                          <button @click="toggleStatus(item)" :class="getStatusButtonClass(item.status)"
                            class="inline-flex items-center space-x-1 px-3 py-1 rounded-full text-sm font-medium transition-colors">
                            <svg v-if="item.status === 'published'" class="w-4 h-4" fill="currentColor"
                              viewBox="0 0 512 512">
                              <path
                                d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z" />
                            </svg>
                            <svg v-else-if="item.status === 'draft'" class="w-4 h-4" fill="currentColor"
                              viewBox="0 0 512 512">
                              <path
                                d="M362.7 19.3L314.3 67.7 444.3 197.7l48.4-48.4c25-25 25-65.5 0-90.5L453.3 19.3c-25-25-65.5-25-90.5 0zm-71 71L58.6 323.5c-10.4 10.4-18 23.3-22.2 37.4L1 481.2C-1.5 489.7 .8 498.8 7 505s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L421.7 220.3 291.7 90.3z" />
                            </svg>
                            <svg v-else class="w-4 h-4" fill="currentColor" viewBox="0 0 512 512">
                              <path
                                d="M256 0C114.6 0 0 114.6 0 256s114.6 256 256 256s256-114.6 256-256S397.4 0 256 0zM256 448c-106 0-192-86-192-192s86-192 192-192s192 86 192 192S362 448 256 448zM256 336c-18 0-32-14-32-32s14-32 32-32s32 14 32 32S274 336 256 336zM256 288c13.3 0 24-10.7 24-24V136c0-13.3-10.7-24-24-24s-24 10.7-24 24V264C232 277.3 242.7 288 256 288z" />
                            </svg>
                            <span class="capitalize">{{ item.status }}</span>
                          </button>
                        </div>
                      </td>
                    </tr>
                    <tr v-if="filteredData.length === 0">
                      <td colspan="3" class="px-6 py-12 text-center">
                        <div class="text-gray-500">No press releases found</div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Pagination -->
            <div class="flex items-center justify-between mt-4">
              <div class="text-sm text-gray-700">
                {{ paginationText }}
              </div>
              <div class="flex items-center space-x-2">
                <!-- Previous Button -->
                <button @click="previousPage" :disabled="currentPage === 1"
                  :class="{ 'opacity-50 cursor-not-allowed': currentPage === 1 }"
                  class="px-3 py-1 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="64 64 896 896">
                    <path
                      d="M724 218.3V141c0-6.7-7.7-10.4-12.9-6.3L260.3 486.8a31.86 31.86 0 000 50.3l450.8 352.1c5.3 4.1 12.9.4 12.9-6.3v-77.3c0-4.9-2.3-9.6-6.1-12.6l-360-281 360-281.1c3.8-3 6.1-7.7 6.1-12.6z" />
                  </svg>
                </button>

                <!-- Page Numbers -->
                <button v-for="page in visiblePages" :key="page" @click="currentPage = page"
                  :class="{ 'bg-blue-600 text-white border-blue-600': page === currentPage }"
                  class="px-3 py-1 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                  {{ page }}
                </button>

                <!-- Next Button -->
                <button @click="nextPage" :disabled="currentPage === totalPages"
                  :class="{ 'opacity-50 cursor-not-allowed': currentPage === totalPages }"
                  class="px-3 py-1 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="64 64 896 896">
                    <path
                      d="M765.7 486.8L314.9 134.7A7.97 7.97 0 00302 141v77.3c0 4.9 2.3 9.6 6.1 12.6l360 281.1-360 281.1c-3.9 3-6.1 7.7-6.1 12.6V883c0 6.7 7.7 10.4 12.9 6.3l450.8-352.1a31.96 31.96 0 000-50.4z" />
                  </svg>
                </button>

                <!-- Page Size Selector -->
                <div class="relative">
                  <button @click="showPageSizeDropdown = !showPageSizeDropdown"
                    class="flex items-center space-x-1 px-3 py-1 border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                    <span class="text-sm">{{ pageSize }} / page</span>
                    <svg class="w-3 h-3" fill="currentColor" viewBox="64 64 896 896">
                      <path
                        d="M884 256h-75c-5.1 0-9.9 2.5-12.9 6.6L512 654.2 227.9 262.6c-3-4.1-7.8-6.6-12.9-6.6h-75c-6.5 0-10.3 7.4-6.5 12.7l352.6 486.1c12.8 17.6 39 17.6 51.7 0l352.6-486.1c3.9-5.3.1-12.7-6.4-12.7z" />
                    </svg>
                  </button>

                  <div v-if="showPageSizeDropdown" v-click-outside="() => showPageSizeDropdown = false"
                    class="absolute top-full right-0 mt-1 w-32 bg-white border border-gray-200 rounded-md shadow-lg z-10">
                    <div class="py-1">
                      <button v-for="size in pageSizeOptions" :key="size" @click="changePageSize(size)"
                        :class="{ 'bg-blue-50 text-blue-700': pageSize === size }"
                        class="w-full text-left px-3 py-2 text-sm hover:bg-gray-50 transition-colors">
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
    </div>

    <!-- Press Release Modal Component -->
    <PressReleaseModal :is-visible="showAddModal" :distribution-channels="distributionChannels"
      @close="handleModalClose" @submit="handlePressReleaseSubmit" />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import PressReleaseModal from './PressReleaseModal.vue'
import axios from 'axios'

// Reactive data
const isExpanded = ref(true)
const showSearchDropdown = ref(false)
const showStatusDropdown = ref(false)
const showPageSizeDropdown = ref(false)
const showAddModal = ref(false)
const searchQuery = ref('')
const statusFilter = ref('')
const currentPage = ref(1)
const pageSize = ref(10)
const pageSizeOptions = [5, 10, 20, 50]

// Distribution channels data
const distributionChannels = ref([
  { id: 'prweb', name: 'PRWeb', description: 'Premium press release distribution', reach: 50000, cost: 299 },
  { id: 'prnewswire', name: 'PR Newswire', description: 'Global news distribution network', reach: 100000, cost: 499 },
  { id: 'businesswire', name: 'Business Wire', description: 'Corporate news distribution', reach: 75000, cost: 399 },
  { id: 'einpresswire', name: 'EIN Presswire', description: 'Cost-effective distribution', reach: 25000, cost: 149 },
  { id: 'prlog', name: 'PRLog', description: 'Free press release distribution', reach: 10000, cost: 0 },
  { id: 'openpr', name: 'OpenPR', description: 'Open press release platform', reach: 15000, cost: 0 },
  { id: 'prfree', name: 'PRFree', description: 'Free PR distribution service', reach: 8000, cost: 0 },
  { id: 'prmac', name: 'PRMac', description: 'Mac and iOS focused PR', reach: 20000, cost: 99 },
  { id: 'reuters', name: 'Reuters', description: 'Global news agency', reach: 200000, cost: 799 }
])

// Sample data
const pressReleases = ref([])

onMounted(async () => {
  try {
    const prResp = await axios.get('/api/authority-building/pr-distribution')
    pressReleases.value = prResp.data.data

  } catch (err) {
    console.error('Failed to load press release data', err)
  }
})

// Computed properties
const filteredData = computed(() => {
  let filtered = pressReleases.value

  // Apply search filter
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase()
    filtered = filtered.filter(item =>
      item.targetPage.toLowerCase().includes(query) ||
      item.targetKeywords.toLowerCase().includes(query)
    )
  }

  // Apply status filter
  if (statusFilter.value) {
    filtered = filtered.filter(item => item.status === statusFilter.value)
  }

  // Apply pagination
  const start = (currentPage.value - 1) * pageSize.value
  const end = start + pageSize.value
  return filtered.slice(start, end)
})

const totalItems = computed(() => {
  let filtered = pressReleases.value

  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase()
    filtered = filtered.filter(item =>
      item.targetPage.toLowerCase().includes(query) ||
      item.targetKeywords.toLowerCase().includes(query)
    )
  }

  if (statusFilter.value) {
    filtered = filtered.filter(item => item.status === statusFilter.value)
  }

  return filtered.length
})

const totalPages = computed(() => Math.ceil(totalItems.value / pageSize.value))

const visiblePages = computed(() => {
  const pages = []
  const start = Math.max(1, currentPage.value - 2)
  const end = Math.min(totalPages.value, start + 4)

  for (let i = start; i <= end; i++) {
    pages.push(i)
  }
  return pages
})

const paginationText = computed(() => {
  const start = (currentPage.value - 1) * pageSize.value + 1
  const end = Math.min(currentPage.value * pageSize.value, totalItems.value)
  return `${start}-${end} of ${totalItems.value} results shown`
})

// Methods
const selectStatus = (status) => {
  statusFilter.value = status
  showStatusDropdown.value = false
  currentPage.value = 1
}

const getStatusButtonClass = (status) => {
  const baseClasses = 'inline-flex items-center space-x-1 px-3 py-1 rounded-full text-sm font-medium transition-colors cursor-pointer'

  switch (status) {
    case 'published':
      return baseClasses + ' bg-green-100 text-green-800 hover:bg-green-200'
    case 'draft':
      return baseClasses + ' bg-gray-100 text-gray-800 hover:bg-gray-200'
    case 'pending':
      return baseClasses + ' bg-yellow-100 text-yellow-800 hover:bg-yellow-200'
    default:
      return baseClasses + ' bg-gray-100 text-gray-800 hover:bg-gray-200'
  }
}

const toggleStatus = (item) => {
  const statuses = ['draft', 'pending', 'published']
  const currentIndex = statuses.indexOf(item.status)
  const nextIndex = (currentIndex + 1) % statuses.length
  item.status = statuses[nextIndex]
}

const openUrl = (url) => {
  window.open(url, '_blank')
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
  pageSize.value = size
  currentPage.value = 1
  showPageSizeDropdown.value = false
}

// Modal event handlers
const handleModalClose = () => {
  showAddModal.value = false
}

const handlePressReleaseSubmit = (submissionData) => {
  const newId = Math.max(...pressReleases.value.map(r => r.id), 0) + 1
  pressReleases.value.push({
    id: newId,
    targetPage: submissionData.targetUrl,
    targetKeywords: submissionData.targetKeywords,
    status: submissionData.status
  })

  showAddModal.value = false

  // Log the complete submission data for debugging
  console.log('Press release submitted:', submissionData)
}

// Click outside directive
const vClickOutside = {
  mounted(el, binding) {
    el.clickOutsideEvent = (event) => {
      if (!(el === event.target || el.contains(event.target))) {
        binding.value()
      }
    }
    document.addEventListener('click', el.clickOutsideEvent)
  },
  unmounted(el) {
    document.removeEventListener('click', el.clickOutsideEvent)
  }
}

onMounted(() => {
  // Any initialization code
})
</script>
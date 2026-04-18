<template>
  <div class="bg-white rounded-md">
    <!-- Search and Filter Section -->
    <div class="p-4 border-b border-gray-200 flex justify-between items-center">
      <!-- Search Input -->
      <div class="">
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
          </div>
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search by URL"
            class="w-full pl-10 pr-4 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
          />
        </div>
      </div>

      <!-- Filter Tabs -->
      <div class="flex gap-1">
        <button
          v-for="tab in filterTabs"
          :key="tab.key"
          @click="activeFilter = tab.key"
          :class="[
            'px-4 py-2 text-sm font-medium rounded-md transition-colors',
            activeFilter === tab.key
              ? 'bg-blue-100 text-blue-700 border border-blue-200'
              : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50'
          ]"
        >
          {{ tab.label }}
        </button>
      </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead class="bg-gray-50 border-b border-gray-200">
          <tr>
            <th
              v-for="column in columns"
              :key="column.key"
              @click="handleSort(column.key)"
              :class="[
                'px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition-colors',
                column.align === 'center' ? 'text-center' : '',
                column.align === 'right' ? 'text-right' : ''
              ]"
            >
              <div class="flex items-center gap-2" :class="column.align === 'center' ? 'justify-center' : column.align === 'right' ? 'justify-end' : ''">
                <span>{{ column.title }}</span>
                <div class="flex flex-col">
                  <svg 
                    :class="[
                      'w-3 h-3 transition-colors -mt-1',
                      sortConfig.key === column.key && sortConfig.direction === 'desc' 
                        ? 'text-blue-500' 
                        : 'text-gray-300'
                    ]"
                    fill="currentColor" viewBox="0 0 20 20"
                  >
                    <path d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z"/>
                  </svg>
                  <svg 
                    :class="[
                      'w-3 h-3 transition-colors',
                      sortConfig.key === column.key && sortConfig.direction === 'asc' 
                        ? 'text-blue-500' 
                        : 'text-gray-300'
                    ]"
                    fill="currentColor" viewBox="0 0 20 20"
                  >
                    <path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                  </svg>
                </div>
              </div>
            </th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr 
            v-for="(item, index) in paginatedData" 
            :key="index"
            class="hover:bg-gray-50 transition-colors"
          >
            <td class="px-4 py-4 text-sm text-blue-600 hover:text-blue-800 cursor-pointer">
              <div class="truncate max-w-xs">{{ item.pageUrl }}</div>
            </td>
            <td class="px-4 py-4 text-sm text-gray-900 text-center">
              {{ item.hits }}
            </td>
            <td class="px-4 py-4 text-sm text-gray-900 text-center">
              {{ item.responseTime }}
            </td>
            <td class="px-4 py-4 text-sm text-gray-900 text-center">
              {{ item.downloadSize }}
            </td>
            <td class="px-4 py-4 text-sm text-gray-900 text-right">
              {{ item.lastCrawl }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-between px-4 py-3 border-t border-gray-200">
      <div class="text-sm text-gray-700">
        {{ paginationInfo }}
      </div>
      <div class="flex items-center gap-2">
        <!-- Previous Button -->
        <button
          @click="currentPage--"
          :disabled="currentPage === 1"
          :class="[
            'px-3 py-2 text-sm border rounded-md transition-colors',
            currentPage === 1
              ? 'text-gray-400 border-gray-200 cursor-not-allowed'
              : 'text-gray-700 border-gray-300 hover:bg-gray-50'
          ]"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
          </svg>
        </button>

        <!-- Page Numbers -->
        <button
          v-for="page in visiblePages"
          :key="page"
          @click="currentPage = page"
          :class="[
            'px-3 py-2 text-sm border rounded-md transition-colors',
            currentPage === page
              ? 'bg-blue-500 text-white border-blue-500'
              : 'text-gray-700 border-gray-300 hover:bg-gray-50'
          ]"
        >
          {{ page }}
        </button>

        <!-- Next Button -->
        <button
          @click="currentPage++"
          :disabled="currentPage === totalPages"
          :class="[
            'px-3 py-2 text-sm border rounded-md transition-colors',
            currentPage === totalPages
              ? 'text-gray-400 border-gray-200 cursor-not-allowed'
              : 'text-gray-700 border-gray-300 hover:bg-gray-50'
          ]"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
          </svg>
        </button>

        <!-- Page Size Selector -->
        <select
          v-model="pageSize"
          class="ml-4 px-5 py-2 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        >
          <option value="5">5 / page</option>
          <option value="10">10 / page</option>
          <option value="20">20 / page</option>
        </select>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'

// Props
const props = defineProps({
  data: {
    type: Array,
    default: () => []
  }
})

// Emit events
const emit = defineEmits(['row-click', 'filter-change', 'search-change'])

// Sample data for showcase
const sampleData = {
  all: [
    {
      pageUrl: 'https://allcitycloset.com',
      hits: 26,
      responseTime: '-',
      downloadSize: '3.08 KB',
      lastCrawl: 'June 23, 2025'
    },
    {
      pageUrl: 'https://allcitycloset.com/contact-us',
      hits: 12,
      responseTime: '-',
      downloadSize: '2.74 KB',
      lastCrawl: 'June 22, 2025'
    }
  ],
  top: [
    {
      pageUrl: 'https://allcitycloset.com',
      hits: 26,
      responseTime: '-',
      downloadSize: '3.08 KB',
      lastCrawl: 'June 23, 2025'
    }
  ],
  uncrawled: [
    {
      pageUrl: 'https://allcitycloset.com/404-page',
      hits: 0,
      responseTime: 'N/A',
      downloadSize: '0 KB',
      lastCrawl: 'Never crawled'
    }
  ]
}

// Reactive data
const searchQuery = ref('')
const activeFilter = ref('all')
const currentPage = ref(1)
const pageSize = ref(10)

// Sort configuration
const sortConfig = ref({
  key: '',
  direction: 'asc'
})

// Filter tabs
const filterTabs = ref([
  { key: 'all', label: 'All Pages by Site Structure' },
  { key: 'top', label: 'Top Crawled Pages' },
  { key: 'uncrawled', label: 'Recently Uncrawled Pages' }
])

// Table columns
const columns = ref([
  { key: 'pageUrl', title: 'PAGE URL', align: 'left' },
  { key: 'hits', title: 'HITS', align: 'center' },
  { key: 'responseTime', title: 'RESPONSE TIME', align: 'center' },
  { key: 'downloadSize', title: 'DOWNLOAD SIZE', align: 'center' },
  { key: 'lastCrawl', title: 'LAST CRAWL', align: 'right' }
])

// Computed properties
const tableData = computed(() => {
  if (props.data.length > 0) {
    return props.data
  }
  // Return data based on active filter
  return sampleData[activeFilter.value] || sampleData.all
})

const filteredData = computed(() => {
  let data = [...tableData.value]
  
  // Apply search filter
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase()
    data = data.filter(item => 
      item.pageUrl.toLowerCase().includes(query)
    )
  }
  
  // Apply sorting
  if (sortConfig.value.key) {
    data.sort((a, b) => {
      const aVal = a[sortConfig.value.key]
      const bVal = b[sortConfig.value.key]
      
      let comparison = 0
      if (aVal > bVal) comparison = 1
      if (aVal < bVal) comparison = -1
      
      return sortConfig.value.direction === 'asc' ? comparison : -comparison
    })
  }
  
  return data
})

const totalPages = computed(() => {
  return Math.ceil(filteredData.value.length / pageSize.value)
})

const paginatedData = computed(() => {
  const start = (currentPage.value - 1) * pageSize.value
  const end = start + pageSize.value
  return filteredData.value.slice(start, end)
})

const visiblePages = computed(() => {
  const pages = []
  const start = Math.max(1, currentPage.value - 2)
  const end = Math.min(totalPages.value, start + 4)
  
  for (let i = start; i <= end; i++) {
    pages.push(i)
  }
  
  return pages
})

const paginationInfo = computed(() => {
  const start = (currentPage.value - 1) * pageSize.value + 1
  const end = Math.min(currentPage.value * pageSize.value, filteredData.value.length)
  return `${start}-${end} of ${filteredData.value.length} results shown`
})

// Methods
const handleSort = (key) => {
  if (sortConfig.value.key === key) {
    sortConfig.value.direction = sortConfig.value.direction === 'asc' ? 'desc' : 'asc'
  } else {
    sortConfig.value.key = key
    sortConfig.value.direction = 'asc'
  }
}

// Watchers
watch(searchQuery, (newVal) => {
  currentPage.value = 1
  emit('search-change', newVal)
})

watch(activeFilter, (newVal) => {
  currentPage.value = 1
  emit('filter-change', newVal)
})

watch(pageSize, () => {
  currentPage.value = 1
})
</script>

<style scoped>
/* Additional custom styles if needed */
</style>
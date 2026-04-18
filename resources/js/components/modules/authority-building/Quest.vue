<template>
  <div class="min-h-screen ">
    <!-- Header Section with Dark Background -->
    <div class=" text-white px-8 py-12 min-h-[400px]">
      <!-- Title -->
      <h1 class="text-4xl font-bold mb-6">QUEST</h1>

      <!-- Description -->
      <p class="text-gray-300 text-lg mb-8 max-w-2xl leading-relaxed">
        QUEST analyzes your query, extracts insights from relevant SERPs, and crafts precise questions with expert
        answers for impactful outreach campaigns
      </p>

      <!-- Search Form -->
      <form @submit.prevent="analyzeQuery" class="flex items-center space-x-4">
        <input v-model="queryInput" type="text" placeholder="Enter query"
          class="bg-white text-gray-900 px-4 py-3 rounded-lg border-0 focus:outline-none focus:ring-2 focus:ring-green-500 text-base"
          style="width: 400px;" />
        <button type="submit" :disabled="!queryInput.trim() || isAnalyzing"
          class="bg-green-500 hover:bg-green-600 disabled:opacity-50 disabled:cursor-not-allowed text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200">
          <span v-if="!isAnalyzing">Analyze query →</span>
          <span v-else>Analyzing...</span>
        </button>
      </form>
    </div>

    <!-- Content Section with Light Background -->
    <div class="bg-gray-50 min-h-screen px-8 py-8 ">
      <!-- Analytics Counter -->
      <div class="mb-2  mt-[-140px] ">
        <p class="text-gray-300 text-base">
          Analyzed: {{ queries.length }} {{ queries.length === 1 ? 'query' : 'query' }}
        </p>
      </div>

      <!-- Table Container -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden ">
        <!-- Filter Section -->
        <div class="px-6 py-3 border-b border-gray-200">
          <div class="relative inline-block">
            <button @click="toggleQueryFilter"
              class="flex items-center space-x-2 text-gray-500 hover:text-gray-700 transition-colors">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 512 512">
                <path
                  d="M384 208A176 176 0 1 0 32 208a176 176 0 1 0 352 0zM343.3 366C307 397.2 259.7 416 208 416C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208c0 51.7-18.8 99-50 135.3L507.3 484.7c6.2 6.2 6.2 16.4 0 22.6s-16.4 6.2-22.6 0L343.3 366z" />
              </svg>
              <span>Query</span>
              <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 320 512">
                <path
                  d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
              </svg>
            </button>

            <!-- Dropdown -->
            <div v-if="showQueryFilter"
              class="absolute top-full left-0 mt-2 w-64 bg-white rounded-lg shadow-lg border border-gray-200 z-10">
              <div class="p-3">
                <input v-model="queryFilter" type="text" placeholder="Filter queries..."
                  class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-green-500" />
              </div>
            </div>
          </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
              <tr>
                <th class="text-left py-2 px-6 font-medium text-gray-700 text-sm uppercase tracking-wide">
                  QUERY
                </th>
                <th class="text-left py-2 px-6 font-medium text-gray-700 text-sm uppercase tracking-wide">
                  STATUS
                </th>
                <th class="text-right py-2 px-6 font-medium text-gray-700 text-sm uppercase tracking-wide">
                  RESULTS
                </th>
                <th
                  class="text-right py-2 px-6 font-medium text-gray-700 text-sm uppercase tracking-wide cursor-pointer hover:bg-gray-100 transition-colors"
                  @click="toggleSort">
                  <div class="flex items-center justify-end space-x-1">
                    <span>DATE</span>
                    <div class="flex flex-col">
                      <svg class="w-3 h-3" :class="sortOrder === 'asc' ? 'text-green-500' : 'text-gray-400'"
                        fill="currentColor" viewBox="0 0 1024 1024">
                        <path
                          d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z" />
                      </svg>
                      <svg class="w-3 h-3" :class="sortOrder === 'desc' ? 'text-green-500' : 'text-gray-400'"
                        fill="currentColor" viewBox="0 0 1024 1024">
                        <path
                          d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z" />
                      </svg>
                    </div>
                  </div>
                </th>
                <th class="py-4 px-6"></th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <!-- Empty State -->
              <tr v-if="paginatedQueries.length === 0">
                <td colspan="5" class="py-16 text-center">
                  <div class="flex flex-col items-center space-y-4">
                    <!-- Empty State Icon -->
                    <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center">
                      <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                      </svg>
                    </div>
                    <p class="text-gray-500 font-medium">No data</p>
                  </div>
                </td>
              </tr>

              <!-- Data Rows -->
              <tr v-for="query in paginatedQueries" :key="query.id" class="hover:bg-gray-50 transition-colors">
                <td class="py-4 px-6">
                  <div class="text-gray-900 font-medium">{{ query.query }}</div>
                </td>
                <td class="py-4 px-6">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                    :class="getStatusClass(query.status)">
                    {{ query.status }}
                  </span>
                </td>
                <td class="py-4 px-6 text-right text-gray-900">
                  {{ query.results }}
                </td>
                <td class="py-4 px-6 text-right text-gray-500">
                  {{ formatDate(query.date) }}
                </td>
                <td class="py-4 px-6">
                  <div class="flex items-center justify-end space-x-2">
                    <button @click="viewResults(query)" class="text-green-600 hover:text-green-700 font-medium text-sm">
                      View
                    </button>
                    <button @click="deleteQuery(query.id)" class="text-red-500 hover:text-red-600 ml-4">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination Footer -->
        <div class="bg-white px-6 py-4 border-t border-gray-200 flex items-center justify-between">
          <div class="text-sm text-gray-500">
            {{ getPaginationText() }}
          </div>

          <div class="flex items-center space-x-2">
            <!-- Previous Button -->
            <button @click="previousPage" :disabled="currentPage === 1"
              class="p-2 text-gray-400 hover:text-gray-600 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
              </svg>
            </button>

            <!-- Page Number -->
            <div class="flex items-center space-x-1">
              <span class="px-3 py-1 text-sm font-medium text-gray-900 bg-gray-100 rounded">
                {{ currentPage }}
              </span>
            </div>

            <!-- Next Button -->
            <button @click="nextPage" :disabled="currentPage === totalPages"
              class="p-2 text-gray-400 hover:text-gray-600 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </button>

            <!-- Page Size Selector -->
            <select v-model="pageSize"
              class="ml-4 text-sm border border-gray-300 rounded px-4 py-1 bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500">
              <option value="10">10 / page</option>
              <option value="20">20 / page</option>
              <option value="50">50 / page</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- Results Modal -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
      @click="closeModal">
      <div class="bg-white rounded-lg p-2 max-w-2xl w-full mx-4 shadow-xl" @click.stop>
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-xl font-semibold text-gray-900">Query Results</h3>
          <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        <div v-if="selectedQuery" class="space-y-3">
          <div>
            <span class="text-sm font-medium text-gray-500">Query:</span>
            <p class="text-gray-900">{{ selectedQuery.query }}</p>
          </div>
          <div>
            <span class="text-sm font-medium text-gray-500">Status:</span>
            <p class="text-gray-900">{{ selectedQuery.status }}</p>
          </div>
          <div>
            <span class="text-sm font-medium text-gray-500">Results:</span>
            <p class="text-gray-900">{{ selectedQuery.results }}</p>
          </div>
          <div>
            <span class="text-sm font-medium text-gray-500">Date:</span>
            <p class="text-gray-900">{{ formatDate(selectedQuery.date) }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios'
import { ref, computed, onMounted, watch } from 'vue'

export default {
  name: 'QuestInterface',
  setup() {
    // Reactive data
    const queryInput = ref('')
    const isAnalyzing = ref(false)
    const queries = ref([])
    const queryFilter = ref('')
    const showQueryFilter = ref(false)
    const sortOrder = ref('desc')
    const currentPage = ref(1)
    const pageSize = ref(10)
    const showModal = ref(false)
    const selectedQuery = ref(null)


    onMounted(async () => {
      try {
        const res = await axios.get('/api/authority-building/llm-visibility')
        queries.value = res.data.data.map(q => ({
          ...q,
          date: new Date(q.date)
        }))
      } catch (err) {
        console.error('Failed to load queries', err)
        queries.value = []
      }
    })

    // Computed properties
    const filteredQueries = computed(() => {
      let filtered = [...queries.value]

      if (queryFilter.value) {
        filtered = filtered.filter(query =>
          query.query.toLowerCase().includes(queryFilter.value.toLowerCase())
        )
      }

      // Sort by date
      filtered.sort((a, b) => {
        if (sortOrder.value === 'desc') {
          return new Date(b.date) - new Date(a.date)
        }
        return new Date(a.date) - new Date(b.date)
      })

      return filtered
    })

    const totalPages = computed(() => {
      return Math.max(1, Math.ceil(filteredQueries.value.length / pageSize.value))
    })

    const paginatedQueries = computed(() => {
      const start = (currentPage.value - 1) * pageSize.value
      const end = start + pageSize.value
      return filteredQueries.value.slice(start, end)
    })

    // Methods
    const analyzeQuery = async () => {
      if (!queryInput.value.trim()) return

      isAnalyzing.value = true

      // Simulate API call
      await new Promise(resolve => setTimeout(resolve, 2000))

      const newQuery = {
        id: Date.now(),
        query: queryInput.value.trim(),
        status: 'Completed',
        results: Math.floor(Math.random() * 100) + 1,
        date: new Date()
      }

      queries.value.unshift(newQuery)
      queryInput.value = ''
      isAnalyzing.value = false
    }

    const toggleQueryFilter = () => {
      showQueryFilter.value = !showQueryFilter.value
    }

    const toggleSort = () => {
      sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc'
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

    const viewResults = (query) => {
      selectedQuery.value = query
      showModal.value = true
    }

    const closeModal = () => {
      showModal.value = false
      selectedQuery.value = null
    }

    const deleteQuery = (id) => {
      if (confirm('Are you sure you want to delete this query?')) {
        queries.value = queries.value.filter(query => query.id !== id)
      }
    }

    const getStatusClass = (status) => {
      switch (status) {
        case 'Completed':
          return 'bg-green-100 text-green-800'
        case 'In Progress':
          return 'bg-yellow-100 text-yellow-800'
        case 'Failed':
          return 'bg-red-100 text-red-800'
        default:
          return 'bg-gray-100 text-gray-800'
      }
    }

    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
      })
    }

    const getPaginationText = () => {
      if (filteredQueries.value.length === 0) {
        return '0-0 of 0 results shown'
      }
      const start = (currentPage.value - 1) * pageSize.value + 1
      const end = Math.min(currentPage.value * pageSize.value, filteredQueries.value.length)
      const total = filteredQueries.value.length
      return `${start}-${end} of ${total} results shown`
    }

    // Watch for page size changes
    watch(pageSize, () => {
      currentPage.value = 1
    })

    // Watch for filter changes
    watch(queryFilter, () => {
      currentPage.value = 1
    })

    // Close dropdown when clicking outside
    const handleClickOutside = (event) => {
      if (!event.target.closest('.relative')) {
        showQueryFilter.value = false
      }
    }

    onMounted(() => {
      document.addEventListener('click', handleClickOutside)
    })

    return {
      queryInput,
      isAnalyzing,
      queries,
      queryFilter,
      showQueryFilter,
      sortOrder,
      currentPage,
      pageSize,
      showModal,
      selectedQuery,
      filteredQueries,
      totalPages,
      paginatedQueries,
      analyzeQuery,
      toggleQueryFilter,
      toggleSort,
      previousPage,
      nextPage,
      viewResults,
      closeModal,
      deleteQuery,
      getStatusClass,
      formatDate,
      getPaginationText
    }
  }
}
</script>

<style scoped>
/* Custom styles are handled by Tailwind classes */
</style>
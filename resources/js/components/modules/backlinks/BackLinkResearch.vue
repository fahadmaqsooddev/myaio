<template>
  <div class="min-h-screen ">
    <!-- Header Section -->
    <div v-if="!selectedResult">
      <div class="py-4 md:py-8 min-h-[450px]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
          <!-- Info Banner -->
          <div
            class="bg-blue-200  rounded-lg p-3 md:p-4 mb-6 md:mb-8 flex flex-col sm:flex-row items-start sm:items-center">
            <div class="flex-shrink-0 mr-0 sm:mr-3 mb-2 sm:mb-0">
              <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                  clip-rule="evenodd" />
              </svg>
            </div>
            <div class="text-lg md:text-base tracking-wide text-gray-50">
              Use the Backlink Tab in the
              <a href="#" class="font-medium underline text-blue-700">Site Explorer</a>
              to access our larger, more up-to-date backlink database that's updated daily.
            </div>
          </div>

          <!-- Main Content Area -->
          <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start gap-6 lg:gap-8">
            <!-- Left Side - Form -->
            <div class="w-full lg:w-1/2 xl:w-3/5">
              <div class=" backdrop-blur-sm rounded-xl md:py-5  ">
                <h2 class="text-xl md:text-4xl font-bold text-white mb-3 md:mb-4">Backlink Research</h2>
                <p class="text-sm md:text-base text-gray-300 mb-4 md:mb-6">
                  See domain and page-level metrics for any website, URL or subdomain to
                  Identify Areas Of Opportunity for Increasing Traffic and Engagement.
                </p>

                <form @submit.prevent="handleSubmit" class="space-y-4">
                  <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                    <div class="flex-1">
                      <input v-model="searchUrl" type="text" placeholder="example.com"
                        class="w-full px-3 md:px-4 py-2.5 md:py-3 bg-gray-700/50 text-white rounded-lg border-none outline-none focus:border-none focus:outline-none focus:ring-0 appearance-none  text-sm md:text-base placeholder-gray-400" />
                    </div>
                    <div class="w-full sm:w-32">
                      <select v-model="searchMode"
                        class="w-full px-3 md:px-4 py-2.5 md:py-3 bg-gray-700/50 text-white rounded-lg border-none outline-none focus:border-none focus:outline-none focus:ring-0 appearance-none text-sm md:text-base cursor-pointer">
                        <option value="domain">Domain</option>
                        <option value="page">Page</option>
                        <option value="subdomain">Subdomain</option>
                      </select>
                    </div>
                  </div>

                  <button type="submit" :disabled="!searchUrl"
                    class="w-full bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 disabled:from-gray-600 disabled:to-gray-600 text-white font-medium py-2.5 md:py-3 px-4 md:px-6 rounded-lg transition-all duration-200 text-sm md:text-base shadow-lg hover:shadow-xl transform hover:scale-[1.02]">
                    <span v-if="!loading">Analyze</span>
                    <span v-else class="flex items-center justify-center">
                      <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                      </svg>
                      Analyzing...
                    </span>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Results Section or Website Preview -->
    <div class=" min-h-screen">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 md:py-8">
        <div v-if="!selectedResult">
          <!-- Search Filter -->
          <div class="bg-white shadow-sm p-3 md:p-4 mt-[-60px]">
            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
              <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="w-4 h-4 md:w-5 md:h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                  </svg>
                </div>
                <input v-model="searchFilter" type="text" placeholder="Search..."
                  class="w-full pl-9 md:pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm md:text-base" />
              </div>
              <div class="flex items-center justify-between sm:justify-end space-x-2 text-sm text-gray-600">
                <span>{{ filteredResults.length }} results</span>
                <div class="flex items-center space-x-2">
                  <button @click="toggleViewMode"
                    class="flex items-center space-x-1 text-blue-600 hover:text-blue-800 px-2 py-1 rounded">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path v-if="viewMode === 'table'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                      <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    <span class="hidden sm:inline">{{ viewMode === 'table' ? 'Cards' : 'Table' }}</span>
                  </button>
                </div>
              </div>
            </div>

            <!-- Responsive Table/Cards -->
            <div class=" shadow-sm overflow-hidden">
              <!-- Table View -->
              <div v-if="viewMode === 'table'" class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                  <thead class="bg-gray-50">
                    <tr>
                      <th
                        class="responsive-cell px-3 sm:px-4 lg:px-6 py-3 text-left text-xs font-bold text-gray-900 uppercase tracking-wider sticky left-0 bg-gray-50 z-10 min-w-[200px]">
                        URL
                      </th>
                      <th
                        class="responsive-cell px-3 sm:px-4 lg:px-6 py-3 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">
                        DA
                      </th>
                      <th
                        class="responsive-cell px-3 sm:px-4 lg:px-6 py-3 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">
                        PA
                      </th>
                      <th
                        class="responsive-cell px-3 sm:px-4 lg:px-6 py-3 text-left text-xs font-bold text-gray-900 uppercase tracking-wider hidden sm:table-cell">
                        Linking Domains
                      </th>
                      <th
                        class="responsive-cell px-3 sm:px-4 lg:px-6 py-3 text-left text-xs font-bold text-gray-900 uppercase tracking-wider hidden md:table-cell">
                        Linking Pages
                      </th>
                      <th
                        class="responsive-cell px-3 sm:px-4 lg:px-6 py-3 text-left text-xs font-bold text-gray-900 uppercase tracking-wider hidden lg:table-cell">
                        Searched On
                      </th>
                      <th
                        class="responsive-cell px-3 sm:px-4 lg:px-6 py-3 text-right text-xs font-bold text-gray-900 uppercase tracking-wider">
                        Actions
                      </th>
                    </tr>
                  </thead>
                  <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="(result, index) in filteredResults" :key="index" class="hover:bg-gray-50 transition-colors">
                      <!-- URL Column -->
                      <td class="responsive-cell px-3 sm:px-4 lg:px-6 py-4 sticky left-0 bg-white z-10">
                        <div class="min-w-0">
                          <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2">
                            <a :href="`https://${result.url}`" target="_blank"
                              class="text-blue-600 hover:text-blue-800 font-medium text-xs sm:text-sm truncate max-w-[150px] sm:max-w-[200px]">
                              {{ result.url }}
                            </a>
                            <span class="px-2 py-1 text-xs bg-gray-100 text-gray-600 rounded flex-shrink-0 w-fit">
                              {{ result.type }}
                            </span>
                          </div>
                          <!-- Mobile-only additional info -->
                          <div class="sm:hidden mt-2 grid grid-cols-2 gap-2 text-xs text-gray-500">
                            <div>Domains: {{ result.linkingDomains }}</div>
                            <div>Pages: {{ result.linkingPages }}</div>
                          </div>
                        </div>
                      </td>

                      <!-- DA Column -->
                      <td class="responsive-cell px-3 sm:px-4 lg:px-6 py-4">
                        <div class="flex items-center justify-center sm:justify-start">
                          <div class="relative w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12">
                            <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                              <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                fill="none" stroke="#e5e7eb" stroke-width="2" />
                              <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                fill="none" :stroke="getDaColor(result.da)" stroke-width="2"
                                :stroke-dasharray="`${result.da}, 100`" />
                            </svg>
                            <div class="absolute inset-0 flex items-center justify-center">
                              <span class="text-xs font-medium text-gray-900">{{ result.da }}</span>
                            </div>
                          </div>
                        </div>
                      </td>

                      <!-- PA Column -->
                      <td class="responsive-cell px-3 sm:px-4 lg:px-6 py-4">
                        <div class="flex items-center justify-center sm:justify-start">
                          <div class="relative w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12">
                            <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                              <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                fill="none" stroke="#e5e7eb" stroke-width="2" />
                              <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                fill="none" :stroke="getPaColor(result.pa)" stroke-width="2"
                                :stroke-dasharray="`${result.pa}, 100`" />
                            </svg>
                            <div class="absolute inset-0 flex items-center justify-center">
                              <span class="text-xs font-medium text-gray-900">{{ result.pa }}</span>
                            </div>
                          </div>
                        </div>
                      </td>

                      <!-- Linking Domains (Hidden on small screens) -->
                      <td class="responsive-cell px-3 sm:px-4 lg:px-6 py-4 text-sm text-gray-900 hidden sm:table-cell">
                        {{ result.linkingDomains }}
                      </td>

                      <!-- Linking Pages (Hidden on medium and smaller screens) -->
                      <td class="responsive-cell px-3 sm:px-4 lg:px-6 py-4 text-sm text-gray-900 hidden md:table-cell">
                        {{ result.linkingPages }}
                      </td>

                      <!-- Searched On (Hidden on large and smaller screens) -->
                      <td class="responsive-cell px-3 sm:px-4 lg:px-6 py-4 text-sm text-gray-900 hidden lg:table-cell">
                        <div>
                          <div>{{ result.searchedOn.date }}</div>
                          <div class="text-xs text-gray-500">{{ result.searchedOn.time }}</div>
                        </div>
                      </td>

                      <!-- Actions -->
                      <td class="responsive-cell px-3 sm:px-4 lg:px-6 py-4 text-right">
                        <div class="flex items-center justify-end space-x-1 sm:space-x-2">
                          <button @click="openPreview(result)"
                            class="text-blue-600 hover:text-blue-800 bg-transparent hover:bg-blue-50 px-2 sm:px-3 py-1 rounded transition-colors duration-200 text-xs sm:text-sm">
                            View
                          </button>
                          <div class="relative">
                            <button @click="toggleDropdown(index)"
                              class="text-gray-400 hover:text-gray-600 p-1 rounded-full hover:bg-gray-100 transition-colors duration-200">
                              <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                  d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                              </svg>
                            </button>
                            <div v-if="activeDropdown === index"
                              class="absolute right-0 mt-2 w-36 sm:w-48 bg-white rounded-md shadow-lg z-20 border border-gray-200">
                              <div class="py-1">
                                <a href="#"
                                  class="block px-4 py-2 text-xs sm:text-sm text-gray-700 hover:bg-gray-100">Export Data</a>
                                <a href="#" class="block px-4 py-2 text-xs sm:text-sm text-gray-700 hover:bg-gray-100">Add
                                  to List</a>
                                <a href="#" class="block px-4 py-2 text-xs sm:text-sm text-gray-700 hover:bg-gray-100">View
                                  History</a>
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <!-- Card View -->
              <div v-else class="p-4 space-y-4">
                <div v-for="(result, index) in filteredResults" :key="index"
                  class="bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition-colors">
                  <div class="flex items-start justify-between mb-3">
                    <div class="flex-1 min-w-0">
                      <div class="flex items-center mb-2">
                        <a :href="`https://${result.url}`" target="_blank"
                          class="text-blue-600 hover:text-blue-800 font-medium text-sm truncate">
                          {{ result.url }}
                        </a>
                        <span class="ml-2 px-2 py-1 text-xs bg-white text-gray-600 rounded flex-shrink-0">
                          {{ result.type }}
                        </span>
                      </div>
                    </div>
                    <button @click="toggleDropdown(index)"
                      class="text-gray-400 hover:text-gray-600 p-1 rounded-full hover:bg-white transition-colors duration-200 flex-shrink-0">
                      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path
                          d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                      </svg>
                    </button>
                  </div>

                  <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-3">
                    <div class="text-center">
                      <div class="text-xs text-gray-500 mb-1">DA</div>
                      <div class="relative w-12 h-12 mx-auto">
                        <svg class="w-12 h-12 transform -rotate-90" viewBox="0 0 36 36">
                          <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                            fill="none" stroke="#e5e7eb" stroke-width="2" />
                          <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                            fill="none" :stroke="getDaColor(result.da)" stroke-width="2"
                            :stroke-dasharray="`${result.da}, 100`" />
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                          <span class="text-xs font-medium text-gray-900">{{ result.da }}</span>
                        </div>
                      </div>
                    </div>

                    <div class="text-center">
                      <div class="text-xs text-gray-500 mb-1">PA</div>
                      <div class="relative w-12 h-12 mx-auto">
                        <svg class="w-12 h-12 transform -rotate-90" viewBox="0 0 36 36">
                          <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                            fill="none" stroke="#e5e7eb" stroke-width="2" />
                          <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                            fill="none" :stroke="getPaColor(result.pa)" stroke-width="2"
                            :stroke-dasharray="`${result.pa}, 100`" />
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                          <span class="text-xs font-medium text-gray-900">{{ result.pa }}</span>
                        </div>
                      </div>
                    </div>

                    <div class="text-center">
                      <div class="text-gray-500 text-xs">Linking Domains</div>
                      <div class="font-medium">{{ result.linkingDomains }}</div>
                    </div>

                    <div class="text-center">
                      <div class="text-gray-500 text-xs">Linking Pages</div>
                      <div class="font-medium">{{ result.linkingPages }}</div>
                    </div>
                  </div>

                  <div class="flex items-center justify-between pt-3 border-t border-gray-200">
                    <div class="text-xs text-gray-500">
                      {{ result.searchedOn.date }} {{ result.searchedOn.time }}
                    </div>
                    <button @click="openPreview(result)"
                      class="text-blue-600 hover:text-blue-800 bg-transparent hover:bg-blue-50 px-3 py-1 rounded text-sm transition-colors duration-200">
                      View
                    </button>
                  </div>

                  <!-- Dropdown for cards -->
                  <div v-if="activeDropdown === index" class="mt-3 pt-3 border-t border-gray-200">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                      <button class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-white rounded">Export
                        Data</button>
                      <button class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-white rounded">Add to
                        List</button>
                      <button class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-white rounded">View
                        History</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div v-else>
          <WebsitePreview :result="selectedResult" @back="closePreview" />
        </div>

        <!-- Loading State -->
        <div v-if="loading && results.length === 0" class="text-center py-8">
          <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-orange-500"></div>
          <p class="mt-2 text-gray-600">Analyzing backlinks...</p>
        </div>

        <!-- Empty State -->
        <div v-if="!loading && results.length === 0" class="text-center py-12">
          <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900">No backlinks found</h3>
          <p class="mt-1 text-sm text-gray-500">Enter a domain above to start analyzing backlinks.</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios'
import WebsitePreview from './WebsitePreview.vue'

export default {
  name: 'BacklinkResearchTool',
  components: { WebsitePreview },
  data() {
    return {
      searchUrl: '',
      searchMode: 'domain',
      searchFilter: '',
      loading: false,
      activeDropdown: null,
      viewMode: 'table', // 'table' or 'cards'
      results: [],
      selectedResult: null
    }
  },
  computed: {
    filteredResults() {
      if (!this.searchFilter) return this.results

      return this.results.filter(result =>
        result.url.toLowerCase().includes(this.searchFilter.toLowerCase())
      )
    },

    averageDA() {
      if (this.results.length === 0) return 0
      const sum = this.results.reduce((acc, result) => acc + result.da, 0)
      return Math.round(sum / this.results.length)
    },

    totalLinks() {
      return this.results.reduce((acc, result) => {
        const links = typeof result.linkingPages === 'string'
          ? parseFloat(result.linkingPages.replace('K', '')) * 1000
          : result.linkingPages
        return acc + links
      }, 0).toLocaleString()
    }
  },
  methods: {
    async fetchResults() {
      this.loading = true;
      try {
        const { data } = await axios.get('/api/backlinks/backlinks-research');
        this.results = data.data.results;
        this.averageDA = data.data.averageDA;
        this.totalLinks = data.data.totalLinks.toLocaleString();
      } catch (err) {
        console.error('Error loading backlinks:', err);
      } finally {
        this.loading = false;
      }
    },

    handleSubmit() {
      this.fetchResults();
    },

    toggleViewMode() {
      this.viewMode = this.viewMode === 'table' ? 'cards' : 'table'
      this.activeDropdown = null
    },

    getDaColor(da) {
      if (da >= 70) return '#10b981' // green
      if (da >= 50) return '#f59e0b' // yellow
      if (da >= 30) return '#ef4444' // red
      return '#6b7280' // gray
    },

    getPaColor(pa) {
      if (pa >= 70) return '#10b981' // green
      if (pa >= 50) return '#f59e0b' // yellow
      if (pa >= 30) return '#ef4444' // red
      return '#6b7280' // gray
    },

    viewDetails(result) {
      alert(`Viewing details for: ${result.url}`)
      // Implement detailed view logic
    },

    toggleDropdown(index) {
      this.activeDropdown = this.activeDropdown === index ? null : index
    },

    openPreview(result) {
      this.selectedResult = result;
    },
    closePreview() {
      this.selectedResult = null;
    }
  },

  mounted() {
    this.fetchResults();

    // Close dropdowns when clicking outside
    document.addEventListener('click', (e) => {
      if (!e.target.closest('.relative')) {
        this.activeDropdown = null
      }
    })
  }
}
</script>

<style scoped>
/* Responsive table cells */
.responsive-cell {
  @apply transition-all duration-200;
}

/* Ensure proper column sizing */
table {
  table-layout: auto;
}

/* Smooth scrolling for mobile */
.overflow-x-auto {
  -webkit-overflow-scrolling: touch;
  scrollbar-width: thin;
  scrollbar-color: #cbd5e1 #f1f5f9;
}

.overflow-x-auto::-webkit-scrollbar {
  height: 6px;
}

.overflow-x-auto::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

/* Ensure sticky elements work properly */
.sticky {
  position: sticky;
  z-index: 10;
}

/* Better mobile text sizing */
@media (max-width: 640px) {
  .min-h-screen {
    min-height: 100vh;
    min-height: -webkit-fill-available;
  }
}

/* Enhanced animations */
.transform {
  transition: transform 0.2s ease-in-out;
}

.hover\:scale-\[1\.02\]:hover {
  transform: scale(1.02);
}
</style>
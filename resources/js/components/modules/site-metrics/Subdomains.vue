<template>
  <OverlappingContentWrapper header-style="pb-32 pt-1 px-5" content-style="pb-52 px-5" header-bg="bg-[#0B0B1F]" contentBg="bg-[#0B0B1F]">
    <template #header>
      <!-- Header Section with Search -->
      <div class="">
        <SiteMetricsSearch
          v-model:domain="searchForm.domain"
          v-model:country="searchForm.country"
          :consumed="searchForm.used"
          :total="searchForm.quota"
          @search="handleSearch"
          :input-editable="false"
        />
      </div>
    </template>
    <template #content>
      <!-- Main Content Area (No Card) -->
      <div class="max-w-screen-2xl mx-auto flex flex-col gap-6 mt-10">
        <!-- Tabs Section -->
        <TabsSwitch v-model:activeTab="activeTab" :tabs="allTabs"/>
        <!-- Filter Section -->
        <div class="flex items-center gap-3">
        
        
        </div>

        <!-- Content Section -->
        <div class="bg-[#16162A] rounded-lg shadow p-6">
          <!-- Error State -->
          <div v-if="error" class="flex justify-center items-center py-8">
            <div class="text-red-600">
              <svg class="w-6 h-6 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
              </svg>
              <p class="text-sm">{{ error }}</p>
              <button 
                @click="fetchSubdomainsData" 
                class="mt-2 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm"
              >
                Retry
              </button>
            </div>
          </div>

          <!-- Main Content -->
          <div v-else>
            <!-- Stats and Export -->
            <div class="flex justify-between items-center mb-4">
              <div class="text-sm text-gray-100">
                <template v-if="loading">
                  <div class="shimmer h-4 w-32 rounded"></div>
                </template>
                <template v-else>
                  {{ activeTab === 'organic' ? 'Organic' : 'Paid' }} Subdomains: <span class="font-medium">{{
                    currentStats.total }}</span>
                </template>
              </div>
              
              <div class="flex items-center gap-3">
                <!-- Recrawl Button -->
                <button 
                  v-if="lastFetched"
                  @click="recrawlData"
                  :disabled="loading"
                  class="text-gray-100 hover:text-gray-700 text-sm disabled:opacity-50 flex items-center gap-1 transition-colors"
                  :title="getRefreshTooltip()">
                  <svg class="w-5 h-5" :class="{ 'animate-spin': loading }" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" />
                  </svg>
                  <span class="text-sm">{{ getRefreshButtonText() }}</span>
                </button>

                <!-- Export Button -->
                <button
                  @click="exportData"
                  :disabled="!currentRows.length || loading"
                  class="flex items-center gap-2 px-4 py-2 text-gray-100 rounded-lg border !border-gray-800 text-sm font-semibold hover:bg-gray-800 disabled:opacity-50 disabled:cursor-not-allowed">
                  <span class="inline-block w-4 h-4">
                    <svg viewBox="0 0 448 512" class="w-4 h-4" fill="currentColor" aria-hidden="true">
                      <path d="M241 7c-9.4-9.4-24.6-9.4-33.9 0L79 135c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l87-87L200 328c0 13.3 10.7 24 24 24s24-10.7 24-24l0-246.1 87 87c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L241 7zM48 344c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 80c0 48.6 39.4 88 88 88l272 0c48.6 0 88-39.4 88-88l0-80c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 80c0 22.1-17.9 40-40 40L88 464c-22.1 0-40-17.9-40-40l0-80z"/>
                    </svg>
                  </span>
                  Export
                </button>
              </div>
            </div>
            
            <!-- DataTable Container -->
            <div class="datatable-container">
              <div v-if="loading" class="table-shimmer">
                <div class="shimmer-table-header">
                  <div class="shimmer-header-row">
                    <div class="shimmer h-4 w-24 rounded"></div>
                    <div class="shimmer h-4 w-16 rounded"></div>
                    <div class="shimmer h-4 w-20 rounded"></div>
                    <div class="shimmer h-4 w-16 rounded"></div>
                  </div>
                </div>
                
                <!-- Table Body Shimmer -->
                <div class="shimmer-table-body">
                  <div v-for="i in 10" :key="i" class="shimmer-body-row">
                    <div class="shimmer h-4 w-40 rounded"></div>
                    <div class="shimmer h-4 w-16 rounded"></div>
                    <div class="shimmer h-4 w-12 rounded"></div>
                    <div class="shimmer h-4 w-14 rounded"></div>
                  </div>
                </div>
                
                <!-- Pagination Shimmer -->
                <div class="shimmer-pagination">
                  <div class="shimmer h-4 w-24 rounded"></div>
                  <div class="flex gap-2">
                    <div class="shimmer h-8 w-16 rounded"></div>
                    <div class="shimmer h-8 w-8 rounded"></div>
                    <div class="shimmer h-8 w-8 rounded"></div>
                    <div class="shimmer h-8 w-16 rounded"></div>
                  </div>
                </div>
              </div>
              
              <!-- Actual DataTable -->
              <div v-else>
                <div v-if="activeTab === 'organic'">
                  <DataTable ref="organicDataTable" :data="organicRows" :columns="columns" :options="dataTableOptions"
                    class="display w-full  " />
                </div>
                <div v-else-if="activeTab === 'paid'">
                  <DataTable ref="paidDataTable" :data="paidRows" :columns="columns" :options="dataTableOptions"
                    class="display w-full" />
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>
  </OverlappingContentWrapper>
</template>

<script setup>
import { ref, computed, onMounted, nextTick, watch } from 'vue'
import axios from 'axios'
import TabsSwitch from '../../common/TabsSwitch.vue'
import OverlappingContentWrapper from '../../common/OverlappingContentWrapper.vue'
import SiteMetricsSearch from './SiteMetricsSearch.vue'
import { useSubdomainsStore } from '../../../store/subdomains'
// import { getDomainFromProjectData } from '../../../utils/projectData'

const subdomainsStore = useSubdomainsStore()
import { useAuthStore } from '@/store/auth'
const authStore = useAuthStore()

const allTabs = [{key:'organic' , name: 'Organic Subdomains'}, {key:'paid' , name: 'Paid Subdomains'}]
const activeTab = ref('organic')
const extractDomain = (url = '') => {
  let d = (url || '').replace(/^https?:\/\//, '').replace(/^www\./, '')
  d = d.split('/')[0].split(':')[0]
  return d.toLowerCase()
}
// Search form data
const searchForm = ref({
   domain: extractDomain(authStore?.user?.project_url) || 'https://demo2.myaiosamplewebs.com',
  country : {name: 'United States', iso2: 'US', dialCode: '+1', flag: '��'},
  queryType:"Domain",
})
const selectedMonth = ref(null)

// DataTable refs
const organicDataTable = ref(null)
const paidDataTable = ref(null)


// Computed properties from store
const loading = computed(() => subdomainsStore.isLoading)
const error = computed(() => subdomainsStore.error)
const organicStats = computed(() => subdomainsStore.organicData.stats)
const paidStats = computed(() => subdomainsStore.paidData.stats)
const organicRows = computed(() => subdomainsStore.organicData.rows)
const paidRows = computed(() => subdomainsStore.paidData.rows)
const lastFetched = computed(() => subdomainsStore.lastFetched)
const hasValidData = computed(() => subdomainsStore.hasValidData)

// Helper function to check authentication
const isAuthenticated = () => {
  const token = localStorage.getItem('token')
  return token && token.trim() !== ''
}

// Helper function to format numbers
const formatNumber = (num) => {
  if (num === null || num === undefined) return '-'
  return Number(num).toLocaleString()
}

// Helper function to format percentage
const formatPercentage = (num) => {
  if (num === null || num === undefined) return '-'
  return `${Number(num).toFixed(2)}%`
}

// Refresh button helpers
const getRefreshTooltip = () => {
  if (!lastFetched.value) return 'Fetch latest subdomains data'
  return `Last fetched: ${new Date(lastFetched.value).toLocaleString()}`
}

const getRefreshButtonText = () => loading.value ? 'Refreshing…' : 'Recrawl'

// API Methods
const fetchSubdomainsData = async (forceRefresh = false) => {
  subdomainsStore.setLoading(true)
  subdomainsStore.clearError()

  const token = localStorage.getItem('token')
  console.log('Using token:', token ? 'Token found' : 'No token')

  try {
    // Check if we should use cached data (unless forcing refresh)
    if (!forceRefresh && hasValidData.value && 
        !subdomainsStore.shouldRefetchData(searchForm.value.domain, searchForm.value.country, selectedMonth.value)) {
      console.log('Using cached subdomains data')
      subdomainsStore.setLoading(false)
      await nextTick()
      refreshDataTables()
      return
    }

    const payload = {
      domain: searchForm.value.domain || 'podium.com',
      limit_pages: 1000,
      include_both: true,
      debug: true,
      location_code: 2840,
      language_name: 'English',
      user_id: authStore.user?.id 
    }

    // Add month filter if selected
    if (selectedMonth.value) {
      payload.month = formatDateForAPI(selectedMonth.value)
    }

    console.log('API Payload:', payload)

    const response = await axios.post(`/api/site_metrics/subdomains`, payload, {
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
        'Content-Type': 'application/json'
      },
    })

    const data = response.data
    console.log('API Response:', data)

    // Store data in Pinia store
    subdomainsStore.setSubdomainsData(
      data, 
      searchForm.value.domain, 
      searchForm.value.country, 
      selectedMonth.value
    )
    // Refresh DataTable after data update
    await nextTick()
    refreshDataTables()

  } catch (err) {
    console.error('Error fetching subdomains data:', err)
    
    let errorMessage = 'An unexpected error occurred. Please try again.'
    
    if (err.code === 'ECONNABORTED') {
      errorMessage = 'Request timeout. Please try again.'
    } else if (err.response) {
      const status = err.response.status
      const message = err.response.data?.message || err.response.data?.error || 'Server error'
      errorMessage = `Error ${status}: ${message}`
      
      // Handle specific error codes
      if (status === 401) {
        errorMessage = 'Authentication failed. Please log in again.'
      } else if (status === 403) {
        errorMessage = 'Access denied. Insufficient permissions.'
      } else if (status === 429) {
        errorMessage = 'Rate limit exceeded. Please try again later.'
      }
    } else if (err.request) {
      errorMessage = 'Network error. Please check your connection.'
    }

    subdomainsStore.setError(errorMessage)
  } finally {
    subdomainsStore.setLoading(false)
  }
}

// Force refresh (recrawl) function
const recrawlData = async () => {
  console.log('Force refreshing subdomains data...')
  await fetchSubdomainsData(true) 
}

// Helper function to format date for API
const formatDateForAPI = (date) => {
  if (!date) return null
  return `${date.year}-${String(date.month).padStart(2, '0')}`
}

// Export functionality
const exportData = () => {
  if (!currentRows.value.length) return

  const csvContent = convertToCSV(currentRows.value)
  const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' })
  const link = document.createElement('a')
  
  if (link.download !== undefined) {
    const url = URL.createObjectURL(blob)
    link.setAttribute('href', url)
    link.setAttribute('download', `${searchForm.value.domain}_${activeTab.value}_subdomains.csv`)
    link.style.visibility = 'hidden'
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
  }
}

// Convert data to CSV format
const convertToCSV = (data) => {
  if (!data.length) return ''
  
  const headers = ['Subdomain', 'Traffic', 'Traffic Share %', 'Keywords', 'Pages']
  const csvRows = [headers.join(',')]
  
  data.forEach(row => {
    const values = [
      `"${row.subdomain || ''}"`,
      row.traffic || 0,
      row.trafficShare || 0,
      row.keywords || 0,
      row.pages || 0
    ]
    csvRows.push(values.join(','))
  })
  
  return csvRows.join('\n')
}

// Refresh DataTables
const refreshDataTables = () => {
  setTimeout(() => {
    try {
      if (organicDataTable.value?.dt) {
        organicDataTable.value.dt.clear().rows.add(organicRows.value).draw()
      }
      if (paidDataTable.value?.dt) {
        paidDataTable.value.dt.clear().rows.add(paidRows.value).draw()
      }
    } catch (err) {
      console.warn('DataTable refresh error:', err)
    }
  }, 100)
}

// No data SVG
const noDataSVG = `
  <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 60px 0;">
    <svg style="margin-bottom: 16px;" width="64" height="41" viewBox="0 0 64 41" xmlns="http://www.w3.org/2000/svg">
      <g transform="translate(0 1)" fill="none" fill-rule="evenodd">
        <ellipse cx="32" cy="33" rx="32" ry="7" fill="#2d3748"></ellipse>
        <g fill-rule="nonzero" fill="#4a5568">
          <path d="M55 12.76L44.854 1.258C44.367.474 43.656 0 42.907 0H21.093c-.749 0-1.46.474-1.947 1.257L9 12.761V22h46v-9.24z"></path>
          <path d="M41.613 15.931c0-1.605.994-2.93 2.227-2.931H55v18.137C55 33.26 53.68 35 52.05 35h-40.1C10.32 35 9 33.259 9 31.137V13h11.16c1.233 0 2.227 1.323 2.227 2.928v.022c0 1.605 1.005 2.901 2.237 2.901h14.752c1.232 0 2.237-1.308 2.237-2.913v-.007z"></path>
        </g>
      </g>
    </svg>
    <div style="color: #a0aec0; font-size: 16px;">No data</div>
  </div>
`

// DataTable options
const dataTableOptions = {
  searching: false,
  dom: 'rtip',
  pageLength: 10,
  responsive: true,
  lengthChange: false,
  language: {
    emptyTable: noDataSVG,
    zeroRecords: noDataSVG,
    paginate: {
      next: 'Next Page',
      previous: 'Prev'
    },
    info: '_START_-_END_ results',
    lengthMenu: ""
  },
  order: [[1, 'desc']] 
}

// DataTable columns
const columns = [
  {
    title: 'SUBDOMAINS',
    data: 'subdomain',
    render: function (data, type, row) {
      if (!data) return '-'
      return `<a href="https://${data}" target="_blank" class="text-blue-600 hover:underline">${data}</a>`
    }
  },
  {
    title: 'TRAFFIC',
    data: 'traffic',
    className: 'text-right',
    render: function (data, type, row) {
      if (type === 'display') {
        return formatNumber(data)
      }
      return data || 0
    }
  },
  {
    title: 'TRAFFIC SHARE',
    data: 'trafficShare',
    className: 'text-right',
    render: function (data, type, row) {
      if (type === 'display') {
        return formatPercentage(data)
      }
      return data || 0
    }
  },
  {
    title: 'KEYWORDS',
    data: 'keywords',
    className: 'text-right',
    render: function (data, type, row) {
      if (type === 'display') {
        return formatNumber(data)
      }
      return data || 0
    }
  }
]

// Computed properties
const currentStats = computed(() =>
  activeTab.value === 'organic' ? organicStats.value : paidStats.value
)

const currentRows = computed(() =>
  activeTab.value === 'organic' ? organicRows.value : paidRows.value
)

const getCurrentDataTable = (tab) => {
  return tab === 'organic' ? organicDataTable.value : paidDataTable.value
}

// Event handlers
const handleSearch = async () => {
  console.log('Searching with:', searchForm.value)
  await fetchSubdomainsData(false)
}

const handleMonthChange = async () => {
  console.log('Month changed:', selectedMonth.value)
  await fetchSubdomainsData(false) 
}

// Watchers
watch(activeTab, tab => {
  console.log('Tab switched to:', tab)
  setTimeout(() => {
    const activeTable = getCurrentDataTable(tab)
    if (activeTable?.dt) {
      try {
        activeTable.dt.draw()
      } catch (error) {
        console.error('Tab switch error:', error)
      }
    }
  }, 100)
})

// Lifecycle hooks
onMounted(async () => {
  
  const hasStoredData = subdomainsStore.loadFromLocalStorage()
  if (!isAuthenticated()) {
    subdomainsStore.setError('Authentication required. Please log in to view subdomains data.')
    console.warn('No authentication token found')
    return
  }
  
  if (hasStoredData && hasValidData.value && 
      !subdomainsStore.shouldRefetchData(searchForm.value.domain, searchForm.value.country, selectedMonth.value)) {
    console.log('Using cached data from localStorage')
    await nextTick()
    refreshDataTables()
  } else {
    await fetchSubdomainsData(false)
  }
})

</script>

<style scoped>
/* DataTable custom styling */
:deep(.datatable-container) {
  overflow: hidden;
}

:deep(.datatable-container table) {
  width: 100%;
  font-size: 0.875rem;
}

:deep(.datatable-container table.dataTable thead) {
  background-color: transparent !important;
  background: transparent !important;
}

:deep(.datatable-container table.dataTable thead th) {
  background-color: transparent !important;
  background: transparent !important;
  background-image: none !important;
  padding: 0.75rem 1rem;
  font-size: 0.75rem;
  font-weight: 500;
  color: #ffffff !important; 
  text-transform: uppercase;
  letter-spacing: 0.05em;
  text-align: left;
}

:deep(.datatable-container table.dataTable thead th.sorting),
:deep(.datatable-container table.dataTable thead th.sorting_asc),
:deep(.datatable-container table.dataTable thead th.sorting_desc),
:deep(.datatable-container table.dataTable thead th.sorting_asc_disabled),
:deep(.datatable-container table.dataTable thead th.sorting_desc_disabled) {
  background-color: transparent !important;
  background: transparent !important;
}
:deep(.datatable-container table.dataTable tbody tr:hover),
:deep(.datatable-container table.dataTable.hover tbody tr:hover),
:deep(.datatable-container table.dataTable.display tbody tr:hover) {
  background-color: transparent !important;
}
:deep(.datatable-container tbody tr) {
  border-bottom: 1px solid #374151;
  background-color: #18182C;
}


:deep(.datatable-container tbody td),
:deep(.datatable-container tbody td *),
:deep(.datatable-container tbody td.sorting_1),
:deep(.datatable-container tbody td.dt-type-numeric) {
  color: #ffffff !important;
}

:deep(.datatable-container .dataTables_wrapper) {
  padding: 0;
}

:deep(.datatable-container .dataTables_info) {
  font-size: 0.875rem;
  color: #9ca3af;
  padding: 1rem 0;
}

:deep(.datatable-container .dataTables_paginate) {
  display: flex;
  justify-content: flex-end;
  align-items: center;
  gap: 0.5rem;
  padding: 1rem 0;
}

:deep(.datatable-container .dataTables_paginate .paginate_button) {
  padding: 0.25rem 0.75rem;
  font-size: 0.875rem;
  color: #fff;
  border-radius: 0.375rem;
  transition: all 0.2s;
}

:deep(.datatable-container .dataTables_paginate .paginate_button:hover) {
  background-color: #374151;
}

:deep(.datatable-container .dataTables_paginate .paginate_button.current) {
  background-color: #4B5563;
  color: white;
}

:deep(.datatable-container .dataTables_paginate .paginate_button.disabled) {
  color: white !important;
  cursor: not-allowed;
}

/* Flag icons support */
.fi {
  width: 16px;
  height: 12px;
  display: inline-block;
  background-size: cover;
}

/* Beautiful Flowing Shimmer Effect - Single Color */
@keyframes shimmer-wave {
  0% { transform: translateX(-100%); }
  100% { transform: translateX(100%); }
}

.shimmer {
  position: relative;
  overflow: hidden;
  background-color: #d1d5db;
}

.shimmer:before {
  content: '';
  position: absolute; 
  top: 0; 
  left: 0; 
  width: 100%; 
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.6), transparent);
  animation: shimmer-wave 1.8s infinite ease-in-out;
}

/* Table Shimmer Layout */
.table-shimmer {
  width: 100%;
}

.shimmer-table-header {
  background-color: #18182C;
  padding: 0.75rem 1rem;
  border-radius: 0.5rem 0.5rem 0 0;
}

.shimmer-header-row {
  display: grid;
  grid-template-columns: 2fr 1fr 1.2fr 1fr;
  gap: 1rem;
  align-items: center;
}

.shimmer-table-body {
  background-color: #18182C;
}

.shimmer-body-row {
  display: grid;
  grid-template-columns: 2fr 1fr 1.2fr 1fr;
  gap: 1rem;
  align-items: center;
  padding: 1rem;
  border-bottom: 1px solid #f3f4f6;
}

.shimmer-body-row:last-child {
  border-bottom: none;
}

.shimmer-pagination {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem;
  background-color: #18182C;
  border-top: none;
  border-radius: 0 0 0.5rem 0.5rem;
}

/* Responsive shimmer */
@media (max-width: 768px) {
  .shimmer-header-row,
  .shimmer-body-row {
    grid-template-columns: 1fr;
    gap: 0.5rem;
  }
  
  .shimmer-pagination {
    flex-direction: column;
    gap: 1rem;
  }
}
</style>
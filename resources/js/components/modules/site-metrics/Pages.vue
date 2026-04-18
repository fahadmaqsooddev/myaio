<template>
  <OverlappingContentWrapper header-style="pb-52 pt-1 px-5" content-style="pb-52 px-5" header-bg="bg-[#0B0B1F]" contentBg="bg-[#0B0B1F]">
    <template #header>
      <SiteMetricsSearch
        v-model:domain="page.domain"
        v-model:country="page.country"
        :consumed="page.used"
        :total="page.quota"
        @search="handleSearch"
        :input-editable="false"
      />
    </template>

    <template #content>
      <div class="max-w-screen-2xl mx-auto flex flex-col gap-6 -mt-10">
           <!-- Tabs + Active tab label -->
           <div class="mb-4 flex items-center justify-between gap-3">
            <TabsSwitch
  v-model:activeTab="activeTab"
  :tabs="allTabs"
/>
          </div>
        <!-- Error -->
        <div v-if="error" class="bg-[#16162A] rounded-lg shadow p-6">
          <div class="text-center py-10">
            <div class="text-red-500 mb-2">
              <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-100 mb-2">Error Loading Data</h3>
            <p class="text-gray-600 mb-4">{{ error }}</p>
            <button @click="fetchData" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-medium">
              Try Again
            </button>
            
          </div>
          
        </div>
        

        <!-- Main -->
        <div v-else class="bg-[#16162A] rounded-lg shadow p-6">
          <!-- Top row -->
          <div class="flex justify-between items-center mb-2">
            <p class="text-sm text-gray-100">
              All {{ activeTab }} pages:
              <span class="font-medium">
                {{ loading ? '—' : filteredRows.length.toLocaleString() }}
              </span>
            </p>
            <div class="flex gap-3">
              <button 
                  v-if="lastFetched"
                  @click="recrawlData"
                  :disabled="loading"
                  class="text-gray-100 hover:text-gray-700 text-sm disabled:opacity-50 flex items-center gap-1 transition-colors mr-2"
                  :title="getRefreshTooltip()">
                  <svg class="w-5 h-5" :class="{ 'animate-spin': loading }" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" />
                  </svg>
                  <span class="text-sm">{{ getRefreshButtonText() }}</span>
                </button>
            <button
              class="text-gray-100 px-4 py-2 rounded-lg border border-gray-300 text-sm font-semibold flex items-center gap-2 hover:bg-gray-500 disabled:opacity-50"
              :disabled="loading || !filteredRows.length"
              @click="exportRows"
            >
              <span class="inline-block w-4 h-4">
                <svg viewBox="0 0 448 512" class="w-4 h-4" fill="currentColor" aria-hidden="true">
                  <path d="M241 7c-9.4-9.4-24.6-9.4-33.9 0L79 135c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l87-87L200 328c0 13.3 10.7 24 24 24s24-10.7 24-24l0-246.1 87 87c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L241 7zM48 344c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 80c0 48.6 39.4 88 88 88l272 0c48.6 0 88-39.4 88-88l0-80c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 80c0 22.1-17.9 40-40 40L88 464c-22.1 0-40-17.9-40-40l0-80z"/>
                </svg>
              </span>
              <span>Export</span>
            </button>
     
</div>
          </div>

          <!-- Filters -->
          <div class="flex items-center gap-2 mb-4 flex-wrap bg-[#16162A]">
            <FilterPopover
              :filter-value="urlApplied?.query"
              title="Page URL"
              :icon="searchIcon"
              color="rgb(127,78,173)"
              @clear="clearUrl"
              v-model="openUrl"
            >
              <TextMatchFilter
                v-model="urlApplied"
                :options="urlOptions"
                accent="purple"
                @apply="openUrl = false"
              />
            </FilterPopover>

           

            <FilterPopover
              :filter-value="trafficPerApplied?.label"
              title="Traffic %"
              color="rgb(127,78,173)"
              @clear="clearTrafficPer"
              v-model="openTrafficPer"
            >
              <NumberRangeFilter
                v-model="trafficPerApplied"
                :min="0"
                :max="100"
                :step="1"
                label="Custom range (0–100)"
                apply-button-class="bg-purple-500 hover:bg-purple-600"
                @applied="openTrafficPer = false"
              />
            </FilterPopover>
          </div>

          <!-- Data area with shimmer -->
          <div class="datatable-container min-h-[420px]">
            <!-- SHIMMER while loading -->
            <div v-if="loading" class="table-shimmer table-shimmer--center">
              <!-- Header skeleton -->
              <div class="shimmer-table-header">
                <div class="shimmer-header-row">
                  <div class="shimmer h-4 w-40 rounded"></div> <!-- URL -->
                  <div class="shimmer h-4 w-24 rounded"></div>
                  <div class="shimmer h-4 w-24 rounded"></div>
                  <div class="shimmer h-4 w-20 rounded"></div>
                </div>
              </div>
              <!-- Body skeleton (10 rows) -->
              <div class="shimmer-table-body">
                <div v-for="i in 10" :key="i" class="shimmer-body-row">
                  <div class="shimmer h-4 w-64 rounded"></div> <!-- URL -->
                  <div class="shimmer h-4 w-16 rounded"></div>
                  <div class="shimmer h-4 w-16 rounded"></div>
                  <div class="shimmer h-4 w-20 rounded"></div>
                </div>
              </div>
              <!-- Pagination skeleton -->
              <div class="shimmer-pagination">
                <div class="shimmer h-4 w-28 rounded"></div>
                <div class="flex gap-2">
                  <div class="shimmer h-8 w-16 rounded"></div>
                  <div class="shimmer h-8 w-8 rounded"></div>
                  <div class="shimmer h-8 w-8 rounded"></div>
                  <div class="shimmer h-8 w-16 rounded"></div>
                </div>
              </div>
            </div>

            <!-- REAL TABLE when not loading -->
            <div v-else>
              <Pagination :items="filteredRows" v-slot="{ paged }" :show-page-size-dropdown="true" :page-size-options="[10,25,50]">
                <div class="overflow-x-auto">
                  <table class="w-full text-sm">
                    <thead>
                      <tr
                        class="text-xs text-gray-200 font-extrabold uppercase select-none bg-[#18182C] [&_th:first-child]:rounded-l-md [&_th:last-child]:rounded-r-md">
                        <!-- URL (left) -->
                        <th class="py-3 px-4 font-medium">URL</th>

                        <!-- Organic -->
                        <template v-if="activeTab==='organic'">
                          <th class="py-3 px-4 font-medium text-center cursor-pointer whitespace-nowrap"
                              :title="sortTitle('organic_keywords')"
                              @click="toggleSort('organic_keywords')">
                            Organic Keywords <SortArrow :dir="sortedKey==='organic_keywords' ? sortDir : null"/>
                          </th>
                          <th class="py-3 px-4 font-medium text-center cursor-pointer whitespace-nowrap"
                              :title="sortTitle('paid_keywords')"
                              @click="toggleSort('paid_keywords')">
                            Paid Keywords <SortArrow :dir="sortedKey==='paid_keywords' ? sortDir : null"/>
                          </th>
                          <th class="py-3 px-4 font-medium text-center cursor-pointer whitespace-nowrap"
                              :title="sortTitle('traffic')"
                              @click="toggleSort('traffic')">
                            Traffic <SortArrow :dir="sortedKey==='traffic' ? sortDir : null"/>
                          </th>
                        </template>

                        <!-- Paid -->
                        <template v-else>
                          <th class="py-3 px-4 font-medium text-center cursor-pointer whitespace-nowrap"
                              :title="sortTitle('paid_keywords')"
                              @click="toggleSort('paid_keywords')">
                            Paid Keywords <SortArrow :dir="sortedKey==='paid_keywords' ? sortDir : null"/>
                          </th>
                          <th class="py-3 px-4 font-medium text-center cursor-pointer whitespace-nowrap"
                              :title="sortTitle('ads_keywords_count')"
                              @click="toggleSort('ads_keywords_count')">
                            Ads Keywords <SortArrow :dir="sortedKey==='ads_keywords_count' ? sortDir : null"/>
                          </th>
                          <th class="py-3 px-4 font-medium text-center cursor-pointer whitespace-nowrap"
                              :title="sortTitle('traffic_paid')"
                              @click="toggleSort('traffic_paid')">
                            Traffic <SortArrow :dir="sortedKey==='traffic_paid' ? sortDir : null"/>
                          </th>
                        </template>
                      </tr>
                    </thead>

                    <tbody class="bg-[#16162A]">
                      <tr v-for="row in paged" :key="row.url" class="border-b !border-gray-800">
                        <!-- URL (left) -->
                        <td class="py-4 px-4 flex flex-start">
                          <a :href="row.url" target="_blank" rel="noreferrer" class="text-blue-600 hover:underline">
                            {{ row.url }}
                          </a>
                        </td>

                        <!-- Organic rows -->
                        <template v-if="activeTab==='organic'">
                          <td class="py-4 px-4 text-center text-gray-100">{{ fmt(row.organic_keywords) }}</td>
                          <td class="py-4 px-4 text-center text-gray-100">{{ fmt(row.paid_keywords) }}</td>
                          <td class="py-4 px-4 text-center">
                            <span class="text-blue-500 font-medium">{{ fmt(row.traffic) }}</span>
                            <span v-if="row.trafficPct != null" class="text-xs text-gray-100 ml-1">
                              {{ row.trafficPct.toFixed(2) }}%
                            </span>
                          </td>
                        </template>

                        <!-- Paid rows -->
                        <template v-else>
                          <td class="py-4 px-4 text-center text-gray-100">{{ fmt(row.paid_keywords) }}</td>
                          <td class="py-4 px-4 text-center text-gray-100">{{ fmt(row.ads_keywords_count) }}</td>
                          <td class="py-4 px-4 text-center">
                            <span class="text-blue-500 font-medium">{{ fmt(row.traffic_paid) }}</span>
                            <span v-if="row.trafficPct != null" class="text-xs text-gray-100 ml-1">
                              {{ row.trafficPct.toFixed(2) }}%
                            </span>
                          </td>
                        </template>
                      </tr>

                      <tr v-if="!paged.length">
                        <td :colspan="4" class="py-10 text-center text-gray-100">No results</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </Pagination>
            </div>
          </div>
        </div>
      </div>
    </template>
  </OverlappingContentWrapper>
</template>


<script setup>
import { ref, reactive, computed, onMounted, watch, nextTick } from 'vue'
import axios from 'axios'
import OverlappingContentWrapper from '../../common/OverlappingContentWrapper.vue'
import SiteMetricsSearch from './SiteMetricsSearch.vue'
import Pagination from '../../common/Pagination.vue'
import TabsSwitch from '../../common/TabsSwitch.vue'
import FilterPopover from '../../common/FilterPopover.vue'
import TextMatchFilter from '../../common/TextMatchFilter.vue'
import NumberRangeFilter from '../../common/NumberRangeFilter.vue'
import { textMatches, rangeMatches } from '../../../../utils/filters'
import { usePagesStore } from '../../../store/pages'
import { getDomainFromProjectData } from '../../../utils/projectData'

const pagesStore = usePagesStore() // NEW
import { useAuthStore } from '@/store/auth'
const authStore = useAuthStore()

const searchIcon = `
  <svg viewBox="0 0 512 512" fill="currentColor" aria-hidden="true">
    <path d="M384 208A176 176 0 1 0 32 208a176 176 0 1 0 352 0zM343.3 366C307 397.2 259.7 416 208 416C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208c0 51.7-18.8 99-50 135.3L507.3 484.7c6.2 6.2 6.2 16.4 0 22.6s-16.4 6.2-22.6 0L343.3 366z"/>
  </svg>`

const SortArrow = {
  props: { dir: { type: String, default: null } },
  template: `
    <span class="align-middle ml-1 inline-flex flex-col">
      <svg :class="dir==='asc' ? 'text-blue-600' : 'text-gray-400'" viewBox="0 0 320 512" class="block w-4 h-4" fill="currentColor"><path d="M31.3 352l128-128 128 128H31.3z"/></svg>
      <svg :class="dir==='desc' ? 'text-blue-600' : 'text-gray-400'" viewBox="0 0 320 512" class="block w-4 h-4 -mt-2" fill="currentColor"><path d="M31.3 192l128 128 128-128H31.3z"/></svg>
    </span>`
}

/* --- State / Store bindings --- */
const loading = computed(() => pagesStore.isLoading) // CHANGED
const error = computed(() => pagesStore.error)       // CHANGED
const lastFetched = computed(() => pagesStore.lastFetched) // NEW


// domain is derived via shared util
const extractDomain = (url = '') => {
  let d = (url || '').replace(/^https?:\/\//, '').replace(/^www\./, '')
  d = d.split('/')[0].split(':')[0]
  return d.toLowerCase()
}
const page = reactive({
  domain: extractDomain(authStore?.user?.project_url) || 'podium.com',
  country : {name: 'United States', iso2: 'US', dialCode: '+1', flag: '🇺🇸'},
  domainType: 'Domain',
  used: 122,
  quota: 500
})

const allTabs = [
  { key: 'organic', name: 'Organic Pages' },
  { key: 'paid', name: 'Paid Pages' }
]
const activeTab = ref('organic')

watch(activeTab, (newTab) => {
  if (newTab === 'paid' && ['organic_keywords'].includes(sortedKey.value)) {
    sortedKey.value = 'traffic_paid'
    sortDir.value = 'desc'
  }
  if (newTab === 'organic' && ['traffic_paid'].includes(sortedKey.value)) {
    sortedKey.value = 'traffic'
    sortDir.value = 'desc'
  }
})

/* --- Auth helpers --- */
function isAuthenticated () {
  try { return !!localStorage.getItem('token') } catch { return false }
}
function authHeaders () {
  try {
    const t = localStorage.getItem('token')
    return t ? { Authorization: `Bearer ${t}` } : {}
  } catch { return {} }
}

/* --- Fetch + Cache --- */
const fetchData = async (force = false) => { // CHANGED
  pagesStore.setLoading(true)
  pagesStore.clearError()

  try {
    if (!isAuthenticated()) {
      pagesStore.setError('Please log in to access this feature.')
      return
    }

    // Use cache if valid & same params (unless force)
    if (!force && pagesStore.hasValidData &&
        !pagesStore.shouldRefetchData(page.domain, page.country, null)) {
      // cached data is already in the store
      return
    }

    const payload = {
       user_id: authStore.user?.id,
      domain: page.domain,
      limit: 50,
      include_both: true,
      include_paid_ads_keywords: true,
      ads_keywords_per_page: 50,
      include_paid_keywords_detail: true,
      paid_intent_pages: 10,
      paid_keywords_per_page: 200,
    }

    const res = await axios.post('/api/site_metrics/pages', payload, { headers: authHeaders() })
    pagesStore.setPagesData(res.data, page.domain, page.country, null) // normalize + persist
  } catch (err) {
    console.error('API Error:', err)
    if (err.response?.status === 401) {
      pagesStore.setError('Authentication failed. Please log in again.')
      localStorage.removeItem('token')
    } else if (err.response?.status === 403) {
      pagesStore.setError("Access forbidden. You don't have permission to access this resource.")
    } else if (err.response?.status === 422) {
      pagesStore.setError('Invalid request data. Please check your input.')
    } else if (err.response?.status >= 500) {
      pagesStore.setError('Server error. Please try again later.')
    } else {
      pagesStore.setError(err.response?.data?.message || err.message || 'Failed to load data')
    }
  } finally {
    pagesStore.setLoading(false)
  }
}

const handleSearch = ({ domain, country, domainType }) => {
  page.domain = domain
  page.country = country
  if (domainType) page.domainType = domainType
  fetchData(false) // use cache if valid
}

/* --- Recrawl (bypass cache) --- */
const recrawlData = async () => { // NEW
  await fetchData(true)
}
const getRefreshTooltip = () => { // NEW
  if (!lastFetched.value) return 'Fetch latest pages data'
  return `Last fetched: ${new Date(lastFetched.value).toLocaleString()}`
}
const getRefreshButtonText = () => (loading.value ? 'Refreshing…' : 'Recrawl') // NEW

/* --- Filters --- */
const openUrl = ref(false)
const urlApplied = ref({ mode: '', query: '' })
const urlOptions = [
  { value: 'contains', label: 'Contains', requiresQuery: true },
  { value: 'word', label: 'Word match', requiresQuery: true },
  { value: 'exact', label: 'Exact match', requiresQuery: true },
  { value: 'begins', label: 'Begins with', requiresQuery: true },
  { value: 'ends', label: 'Ends with', requiresQuery: true },
  { value: 'not_contains', label: 'Does not contain', requiresQuery: true }
]
function clearUrl () { urlApplied.value.mode = ''; urlApplied.value.query = '' }

const openTraffic = ref(false)
const trafficApplied = ref(null)
const openTrafficPer = ref(false)
const trafficPerApplied = ref(null)
function clearTrafficPer () { trafficPerApplied.value = null }

/* --- Sorting --- */
const sortedKey = ref('traffic')
const sortDir = ref('desc')
function sortTitle (key) {
  if (sortedKey.value !== key) return 'Click to sort ascending'
  return sortDir.value === 'asc' ? 'Click to sort descending' : 'Cancel sorting'
}
function toggleSort (key) {
  if (sortedKey.value !== key) { sortedKey.value = key; sortDir.value = 'asc'; return }
  if (sortDir.value === 'asc') { sortDir.value = 'desc'; return }
  sortedKey.value = null
  sortDir.value = null
}

/* --- Rows from store --- */
const organicRows = computed(() => pagesStore.organic.rows) // NEW
const paidRows = computed(() => pagesStore.paid.rows)       // NEW
const baseRows = computed(() => activeTab.value === 'organic' ? organicRows.value : paidRows.value) // CHANGED

/* --- Filtered + Sorted --- */
const filteredRows = computed(() => {
  const rows = baseRows.value

  const out = rows.filter(r => {
    // guard: only apply URL filter when both mode & query are set
    const { mode, query } = urlApplied.value || {}
    if (mode && query && !textMatches(r.url, mode, query)) return false

    // traffic vs traffic_paid depending on tab
    const trafficValue = activeTab.value === 'organic' ? r.traffic : r.traffic_paid
    if (trafficApplied.value && !rangeMatches(Number(trafficValue ?? -1), trafficApplied.value)) return false

    if (trafficPerApplied.value && !rangeMatches(Number(r.trafficPct ?? -1), trafficPerApplied.value)) return false
    return true
  })

  if (!sortedKey.value || !sortDir.value) return out
  const dir = sortDir.value === 'asc' ? 1 : -1
  const key = sortedKey.value
  return [...out].sort((a, b) => (Number(a?.[key] ?? 0) - Number(b?.[key] ?? 0)) * dir)
})

/* --- Utils --- */
function fmt (n) { return n == null ? '' : Number(n).toLocaleString() }

/* --- Export --- */
function exportRows () {
  const rows = filteredRows.value
  const headers = activeTab.value === 'organic'
    ? ['URL', 'Organic Keywords', 'Paid Keywords', 'Traffic', 'Traffic %']
    : ['URL', 'Paid Keywords', 'Ads Keywords', 'Traffic (Paid)', 'Traffic %']

  const data = rows.map(r => activeTab.value === 'organic'
    ? [r.url, r.organic_keywords ?? '', r.paid_keywords ?? '', r.traffic ?? '', r.trafficPct != null ? r.trafficPct.toFixed(2) : '']
    : [r.url, r.paid_keywords ?? '', r.ads_keywords_count ?? '', r.traffic_paid ?? '', r.trafficPct != null ? r.trafficPct.toFixed(2) : '']
  )

  const csv = [headers, ...data]
    .map(row => row.map(cell => `"${String(cell ?? '').replace(/"/g, '""')}"`).join(','))
    .join('\n')

  const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' })
  const url = URL.createObjectURL(blob)
  const a = document.createElement('a')
  a.href = url
  a.download = `${activeTab.value}-pages.csv`
  a.click()
  URL.revokeObjectURL(url)
}

/* --- Lifecycle --- */
onMounted(async () => {
  const domainFromLS = getDomainFromProjectData(page.domain)
  if (domainFromLS && domainFromLS !== page.domain) {
    page.domain = domainFromLS
  }
  const hadCache = pagesStore.loadFromLocalStorage()
  if (hadCache && pagesStore.hasValidData &&
      !pagesStore.shouldRefetchData(page.domain, page.country, null)) {
    // use cache
    await nextTick()
  } else {
    await fetchData(false)
  }
})
</script>

<style scoped>
tbody td {
   vertical-align: middle; 
  }
/* --- Shimmer core --- */
@keyframes shimmer-wave { 0% { transform: translateX(-100%);} 100% { transform: translateX(100%);} }
.shimmer { position: relative; overflow: hidden; background-color: #e5e7eb; }
.shimmer:before {
  content: '';
  position: absolute; inset: 0;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.65), transparent);
  animation: shimmer-wave 1.8s infinite ease-in-out;
}

/* --- Layout around data area --- */
.datatable-container { display: flex; flex-direction: column; }
.table-shimmer--center { flex: 1; display: flex; flex-direction: column; justify-content: center; }

/* --- Shimmer scaffolding --- */
.shimmer-table-header { background-color: #16162A; padding: 0.75rem 1rem; border-radius: 0.5rem 0.5rem 0 0; }
.shimmer-header-row {
  display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 1rem; align-items: center;
}

.shimmer-table-body { background-color: #131327;  }
.shimmer-body-row {
  display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 1rem; align-items: center;
  padding: 1rem; border-bottom: 1px solid #f3f4f6;
}
.shimmer-body-row:last-child { border-bottom: none; }

.shimmer-pagination {
  display: flex; justify-content: space-between; align-items: center;
  padding: 1rem; border-top: none;
  border-radius: 0 0 0.5rem 0.5rem;
}

/* Center table horizontally; keep numeric cells right-aligned */
table { margin-left: auto; margin-right: auto; }
tbody td { vertical-align: middle; text-align: center; }
tbody td.text-right, td .text-right { text-align: right !important; }

/* Responsive shimmer stacks */
@media (max-width: 768px) {
  .shimmer-header-row, .shimmer-body-row { grid-template-columns: 1fr; gap: 0.5rem; }
  .shimmer-pagination { flex-direction: column; gap: 1rem; }
}
</style>  

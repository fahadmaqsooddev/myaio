<template>
    <!-- Keep result/detail routes working -->
    <KeywordResearchResult
    v-if="selectedKeyword"
    :keyword="selectedKeyword"
    @back="selectedKeyword = null"
  />

 
  <KeywordResearchDetail
    v-else-if="selectedDetailList!=null"
    v-model:list="selectedDetailList"
    @back="handleBackFromDetail"
    @keyword-clicked="handleKeywordClick"
  />

  <OverlappingContentWrapper v-else header-style="px-5" content-style=" px-5" class="bg-[#0B0B1F]">
    <template #header>
      <SiteMetricsSearch
        :consumed="state.form.used"
        :total="state.form.total"
        label="Quota:"
        :show-country-selector="false"
      />
      <!-- Main Keyword Magic Tool Page -->
      <div class="pb-10 ">
        <!-- Hero Title -->
        <h1 class="text-3xl font-semibold mb-2 text-white">Keyword Magic Tool</h1>
        <p class="text-[#e8e8e8] leading-relaxed">
          Simplify keyword research with Search Volume, CPCs, Keyword Difficulty
          <br />
          and other essential metrics
        </p>
        <!-- Search bar -->
        <div
          class="mt-8 w-full lg:w-3/4 xl:w-1/2 flex flex-col md:flex-row items-stretch md:justify-center md:gap-3 space-y-4 md:space-y-0"
        >
          <input
            v-model="keyword"
            type="text"
            placeholder="Enter a keyword like 'Garden Tools'"
            class="flex-1 h-12 px-4 rounded-lg border border-gray-200 bg-transparent text-white focus:outline-none focus:ring-2 focus:ring-orange-400 text-base shadow-sm"
            @keyup.enter="onSearch"
          />

          <div class="relative">
            <CountrySelector
              v-model="country"
              :preferredCountries="['US', 'CA', 'GB']"
              :defaultCountry="'US'"
              :enabledFlags="false"
              :enabledCountryCode="false"
              :open="countryDropdownOpen"
              @update:open="countryDropdownOpen = $event"
              class="w-40"
              height-class="h-[48px]"
            />
          </div>
          <button
            type="button"
            :disabled="isSearching"
            class="h-12 px-8 rounded-lg bg-gradient-to-r from-[#2297FC] to-[#8448C8] !disabled:opacity-100  disabled:opacity-50 font-semibold flex items-center justify-center text-base shadow-sm"
            @click="onSearch"
          >
            <svg
              class="w-5 h-5 mr-2"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
              viewBox="0 0 24 24"
              stroke-linecap="round"
              stroke-linejoin="round"
            >
              <circle cx="11" cy="11" r="8" />
              <line x1="21" y1="21" x2="16.65" y2="16.65" />
            </svg>
            Search
          </button>
        </div>
        <div v-if="keywordError" class="mt-3">
          <p v-if="keywordError" class="text-red-500 text-xs mt-1">
            {{ keywordError }}
          </p>
        </div>
      </div>
    </template>

    <template #content>
      <!-- History table -->
      <div class="bg-[#131327] rounded-lg border-gray-900 border-t-0 overflow-hidden mb-5 ">
        <!-- Search Input - Inside Table Area -->
        <div class="customSearchAndSortContainer_SszDn my-3 mx-4">
          <div class="searchAndSort_KfNrd" style="border: none; border-radius: 8px 8px 0 0;">
            <div class="ant-row searchAndSortInner_RqBIW flex justify-end gap-2">
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                  </svg>
                </div>
                <input
                  v-model="historySearch"
                  type="text"
                  placeholder="Search..."
                  class="pl-8 w-full md:w-64 py-2 border border-[#515151] bg-[#131327] text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-sm"
                />
              </div>
            </div>
          </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto scrollbar-thin">
          <table class="min-w-full divide-y border-[#2E2F40]">
            <thead class="bg-[#18182C]">
              <tr>
                <th class="px-6 py-2 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Keywords History</th>
                <th class="px-6 py-2 text-center text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Search Date</th>
                <th class="px-6 py-2 text-right text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-[#131327] divide-y divide-gray-900">
              <tr
                v-for="(item, idx) in paginatedHistory"
                :key="item.keyword"
                class="hover:bg-[#2A2A3C] cursor-pointer transition"
              >
                <td class="px-6 py-2">
                  <div class="flex items-center gap-2">
                    <span :class="`fi fi-${item.country}`"></span>
                    <span class="text-sm text-[#FFFFFF]">{{ item.keyword }}</span>
                  </div>
                </td>
                <td class="px-6 py-2 text-center">
                  <span class="text-sm text-[#FFFFFF]">{{ item.date }}</span>
                </td>
                <td class="px-6 py-2 text-right" @click.stop>
                  <div class="flex items-center justify-end gap-2">
                    <button
                      class="bg-[#2B82F7] text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors"
                      @click="viewKeyword(item)"
                    >
                      View
                    </button>
                    <div class="relative">
                      <button
                        @click.stop="toggleDropdown(idx)"
                        class="p-2 text-gray-400 hover:text-gray-200 transition-colors"
                      >
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                          <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                          <path d="M10 4a2 2 0 100-4 2 2 0 000 4z" />
                          <path d="M10 20a2 2 0 100-4 2 2 0 000 4z" />
                        </svg>
                      </button>
                      <div
                        :id="`dropdown-${idx}`"
                        class="hidden absolute flex flex-col right-0 top-[-70px] w-48 bg-[#18182C] border border-gray-700 rounded-lg shadow-lg z-10"
                      >
                        <button
                          @click.stop="deleteHistory(item); toggleDropdown(idx)"
                          class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 flex items-center gap-2"
                        >
                          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                          </svg>
                          Delete
                        </button>
                      </div>
                    </div>
                  </div>
                </td>
              </tr>

              <!-- Empty State -->
              <tr v-if="paginatedHistory.length === 0">
                <td colspan="3" class="px-6 py-12">
                  <div class="flex flex-col items-center">
                    <svg class="w-16 h-16 text-gray-600 mb-4" fill="currentColor" viewBox="0 0 64 41">
                      <g transform="translate(0 1)" fill="none" fill-rule="evenodd">
                        <ellipse class="fill-gray-700" cx="32" cy="33" rx="32" ry="7" />
                        <g class="fill-gray-600" fill-rule="nonzero">
                          <path d="M55 12.76L44.854 1.258C44.367.474 43.656 0 42.907 0H21.093c-.749 0-1.46.474-1.947 1.257L9 12.761V22h46v-9.24z" />
                          <path d="M41.613 15.931c0-1.605.994-2.93 2.227-2.931H55v18.137C55 33.26 53.68 35 52.05 35h-40.1C10.32 35 9 33.259 9 31.137V13h11.16c1.233 0 2.227 1.323 2.227 2.928v.022c0 1.605 1.005 2.901 2.237 2.901h14.752c1.232 0 2.237-1.308 2.237-2.913v-.007z" />
                        </g>
                      </g>
                    </svg>
                    <p class="text-gray-500">No data</p>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="paginationContainer_tVixD">
          <div class="flex flex-col md:flex-row justify-between items-center w-full px-2 py-4 gap-3">
            <!-- Total results info -->
            <span class="ant-pagination-total-text text-[#A3A4A4] text-xs">
              {{ start }}–{{ end }} of {{ filteredHistory.length }} results shown
            </span>

            <!-- Pagination controls -->
            <ul class="ant-pagination pagination_owuk8 flex items-center space-x-1" v-if="totalPages > 1">
              <!-- Previous Button -->
              <li class="ant-pagination-prev" :class="{ 'opacity-50 pointer-events-none': currentPage === 1 }">
                <button class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C] text-gray-400"
                        @click="goToPage(currentPage - 1)">
                  <svg viewBox="64 64 896 896" width="14" height="14" fill="currentColor">
                    <path d="M724 218.3V141c0-6.7-7.7-10.4-12.9-6.3L260.3 486.8a31.86 31.86 0 000 50.3l450.8 352.1c5.3 4.1 12.9.4 12.9-6.3v-77.3c0-4.9-2.3-9.6-6.1-12.6l-360-281 360-281.1c3.8-3 6.1-7.7 6.1-12.6z"></path>
                  </svg>
                </button>
              </li>

              <!-- Page Numbers -->
              <li v-for="page in visiblePages" :key="page"
                  class="ant-pagination-item cursor-pointer text-sm px-2 py-1 rounded"
                  :class="{
                    'bg-[#2B82F7] text-white': page === currentPage,
                    'text-gray-400 hover:bg-[#2A2A3C]': page !== currentPage,
                    'pointer-events-none': page === '...'
                  }"
                  @click="page !== '...' && goToPage(page)">
                {{ page }}
              </li>

              <!-- Next Button -->
              <li class="ant-pagination-next"
                  :class="{ 'opacity-50 pointer-events-none': currentPage === totalPages }">
                <button class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C] text-gray-400"
                        @click="goToPage(currentPage + 1)">
                  <svg viewBox="64 64 896 896" width="14" height="14" fill="currentColor">
                    <path d="M765.7 486.8L314.9 134.7A7.97 7.97 0 00302 141v77.3c0 4.9 2.3 9.6 6.1 12.6l360 281.1-360 281.1c-3.9 3-6.1 7.7-6.1 12.6V883c0 6.7 7.7 10.4 12.9 6.3l450.8-352.1a31.96 31.96 0 000-50.4z"></path>
                  </svg>
                </button>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </template>
  </OverlappingContentWrapper>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, reactive, provide } from 'vue'
import axios from 'axios'
import CountrySelector from '@/components/common/CountrySelector.vue'
import OverlappingContentWrapper from '../../common/OverlappingContentWrapper.vue'
import SiteMetricsSearch from '../site-metrics/SiteMetricsSearch.vue'
import { useNotificationStore } from '../../../store/notification'
import KeywordResearchDetail from './KeywordResearchDetail.vue'
import KeywordResearchResult from './keywordResearchResult/KeywordResearchResult.vue';

// Quota (optional UI)
const quotaUsed = ref(0)
const quotaTotal = 5000
const quotaPercent = computed(() => (quotaUsed.value / quotaTotal) * 100)

// Basic state
const state = reactive({
  form: {
    used: 11,
    total: 50
  }
})

// 🧩 Detail view state
const selectedDetailId = ref(null)
const tempHistoryList = ref(null)
const tempListData = ref(null)
const selectedKeyword = ref(null)
const apiData = ref({ country: { iso2: 'US' } })

const keywordResearchData = ref(null);
const isLoadingKeywordData = ref(false);
provide('keywordResearchData', keywordResearchData);
provide('isLoadingKeywordData', isLoadingKeywordData);

function handleBackFromDetail() {
  selectedDetailId.value = null
}

function handleKeywordClick(keyword, fetchedData = null) {
  console.log(keyword, fetchedData)
  selectedKeyword.value = keyword;
  if (fetchedData) {
    keywordResearchData.value = fetchedData;
    isLoadingKeywordData.value = false;
  } else {
    fetchSingleKeywordData(keyword);
  }
}

async function fetchSingleKeywordData(keyword, country) {
  try {
    isLoadingKeywordData.value = true;
    keywordResearchData.value = null;
    const response = await axios.post('/api/keywords/fetch-data', {
      keywords: keyword,
      country: country || apiData.country?.iso2 || 'US'
    }, {
      headers: { 'Authorization': `Bearer ${getAuthToken()}` }
    });
    if (response.data.success) {
      keywordResearchData.value = response.data.data?.[0] || response.data.data;
    } else {
      notificationStore.error(response.data.message || 'Failed to fetch keyword data');
      selectedKeyword.value = null;
    }
  } catch (e) {
    console.error('Single keyword fetch failed', e);
    notificationStore.error('Failed to load keyword data');
    selectedKeyword.value = null;
  } finally {
    isLoadingKeywordData.value = false;
  }
}

const selectedDetailList = computed({
  get: () => {
    if (typeof selectedDetailId.value === 'string' && selectedDetailId.value.startsWith('history-')) {
      return tempHistoryList.value
    }
    if (typeof selectedDetailId.value === 'string' && selectedDetailId.value.startsWith('list-')) {
      return tempListData.value
    }
    return null
  },
  set: (next) => {
    if (next == null) {
      selectedDetailId.value = null
      tempHistoryList.value = null
      tempListData.value = null
      return
    }
    // ✅ JS-friendly runtime check (no TS cast)
    if (next && next.isHistoryView) {
      if (typeof selectedDetailId.value === 'string' && selectedDetailId.value.startsWith('history-')) {
        tempHistoryList.value = next
      } else if (typeof selectedDetailId.value === 'string' && selectedDetailId.value.startsWith('list-')) {
        tempListData.value = next
      }
    }
  }
})

// State management
const showResults = ref(false)
const currentKeyword = ref('')
const notificationStore = useNotificationStore()

const getAuthToken = () => localStorage.getItem('token') || ''

// Main page - Search fields
const keyword = ref('')
const country = ref({ iso2: 'US', name: 'United States', flag: '🇺🇸', dialCode: '+1' })
const countryDropdownOpen = ref(false)

// Main page - History
const historySearch = ref('')
const history = ref([])
const menuOpenIndex = ref(null)

// Results page - Search
const searchKeyword = ref('')
const selectedCountry = ref({ iso2: 'US', name: 'United States', flag: '🇺🇸', dialCode: '+1' })
const selectedCountryDropdownOpen = ref(false)

// Results page - Filters
const filters = ref([
  { key: 'include', label: 'Include' },
  { key: 'exclude', label: 'Exclude' },
  { key: 'historical', label: 'Historical Search Volume' },
  { key: 'cpc', label: 'CPC' },
  { key: 'ppcd', label: 'PPCD' }
])
const activeFilters = ref([])

// Results page - Keyword terms
const keywordTerms = ref([
  { term: 'pressure', volume: 110 },
  { term: 'washing', volume: 110 },
  { term: 'mesa', volume: 110 },
  { term: 'az', volume: 110 }
])

// Results page - Results
const keywordResults = ref([])
const resultsLoading = ref(false)

async function fetchKeywordResults() {
  resultsLoading.value = true
  try {
    const resp = await axios.get('/api/keywords/history/view-keyword', {
      headers: {
        Authorization: `Bearer ${getAuthToken()}`
      }
    })
    keywordResults.value = resp.data.data
  } catch (err) {
    console.error('Failed loading results:', err)
  } finally {
    resultsLoading.value = false
  }
}

// Results page - Selection and pagination
const selectedKeywords = ref([])
const currentPage = ref(1)
const pageSize = ref(20)

// Pagination state
const perPage = ref(10)

// Computed properties
const filteredHistory = computed(() => {
  if (!historySearch.value) return history.value
  return history.value.filter((h) =>
    h.keyword.toLowerCase().includes(historySearch.value.toLowerCase())
  )
})

// Pagination computed properties
const totalPages = computed(() => {
  return Math.ceil(filteredHistory.value.length / perPage.value)
})

const paginatedHistory = computed(() => {
  const start = (currentPage.value - 1) * perPage.value
  const end = start + perPage.value
  return filteredHistory.value.slice(start, end)
})

const start = computed(() => {
  if (filteredHistory.value.length === 0) return 0
  return (currentPage.value - 1) * perPage.value + 1
})

const end = computed(() => {
  if (filteredHistory.value.length === 0) return 0
  return Math.min(currentPage.value * perPage.value, filteredHistory.value.length)
})

const visiblePages = computed(() => {
  const total = totalPages.value
  const current = currentPage.value
  const delta = 1 // how many pages around the current one

  if (total <= 5) {
    // if total pages small, show all
    return Array.from({ length: total }, (_, i) => i + 1)
  }

  const pages = []
  // Always show first page
  pages.push(1)

  // Show current page and neighbors
  for (let i = Math.max(2, current - delta); i <= Math.min(total - 1, current + delta); i++) {
    pages.push(i)
  }

  // Always show last page
  if (total > 1) {
    pages.push(total)
  }

  // Add ellipsis where needed
  const result = []
  let prev = 0
  for (const page of pages) {
    if (page - prev > 1) {
      result.push('...')
    }
    result.push(page)
    prev = page
  }

  return [...new Set(result.filter(Boolean))] // remove duplicates
})

const allSelected = computed(
  () => keywordResults.value.length > 0 && selectedKeywords.value.length === keywordResults.value.length
)

const keywordError = ref('')
const keywordArray = ref([])
const isSearching = ref(false)


function isValidKeyword(text) {
  // Must be non-empty, only letters/numbers/spaces, at least one letter
  const regex = /^[A-Za-z0-9\s]+$/
  return regex.test(text) && /[A-Za-z]/.test(text)
}

async function onSearch() {
  keywordError.value = ''

  if (!keyword.value || !keyword.value.trim()) {
    keywordError.value = 'Keyword is required'
    return
  }

  if (!isValidKeyword(keyword.value.trim())) {
    keywordError.value = 'Keyword must contain valid letters or numbers'
    return
  }

  currentKeyword.value = keyword.value.trim()
  showResults.value = true
  isSearching.value = true

  try {
    await axios.post(
      '/api/keywords/keywords-history-store',
      {
        keyword: keyword.value.trim(),
        country_code: country.value.iso2,
        location: country.value.name
      },
      {
        headers: {
          Authorization: `Bearer ${getAuthToken()}`
        }
      }
    )

    await fetchHistory()
    keyword.value = ''

    notificationStore.success('Keyword added!', 2000)
  } catch (err) {
    console.error('Failed to save search history:', err)
    notificationStore.error('Failed to add keyword', 5000)
  }
  finally {
    isSearching.value = false
  }
}

async function viewKeyword(item) {
  currentKeyword.value = item.keyword
  
  selectedDetailId.value = `history-${item.id}`
  keywordArray.value = [currentKeyword.value]
  selectedDetailList.value = {
    id: `history-${item.id}`,
    name: `List: ${item.keyword}`,
    country: item.country || 'US',
    keywords: 1,
    query: [currentKeyword.value],
    searchResults: keywordArray.value.map((item) => ({ keyword: item })),
    keyword_magic_id: item.id, // Pass the keyword_magic_id
    isHistoryView: true
  }
}

async function deleteHistory(item) {
  if (!confirm(`Are you sure you want to delete "${item.keyword}"?`)) return

  try {
    await axios.delete(`/api/keywords/history/${item.id}`, {
      headers: {
        Authorization: `Bearer ${getAuthToken()}`
      }
    })
    history.value = history.value.filter((h) => h.id !== item.id)

    // Adjust pagination if current page is now empty
    const totalItems = history.value.length
    const totalPages = Math.ceil(totalItems / pageSize.value)

    if (currentPage.value > totalPages) {
      currentPage.value = totalPages || 1 // fallback to 1 if no records left
    }

    notificationStore.success('Keyword deleted!', 2000)
  } catch (err) {
    console.error('Failed to delete history:', err)
    notificationStore.error('Failed to delete keyword', 5000)
  }
}

function updateKeywordTerms(searchTerm) {
  keywordTerms.value = searchTerm
    .split(' ')
    .filter((t) => t)
    .map((t) => ({ term: t, volume: 110 }))
}

// Results page methods
function goBack() {
  showResults.value = false
  keyword.value = ''
}

function searchKeywords({ domain, country, domainType }) {
  if (searchKeyword.value.trim()) {
    currentKeyword.value = searchKeyword.value.trim()
    updateKeywordTerms(searchKeyword.value.trim())
    fetchKeywordResults()
  }
}

function toggleFilter(filterKey) {
  const idx = activeFilters.value.indexOf(filterKey)
  if (idx > -1) activeFilters.value.splice(idx, 1)
  else activeFilters.value.push(filterKey)
}

function toggleSelectAll() {
  if (allSelected.value) selectedKeywords.value = []
  else selectedKeywords.value = keywordResults.value.map((k) => k.keyword)
}

async function fetchHistory() {
  try {
    const resp = await axios.get('/api/keywords/history', {
      headers: {
        Authorization: `Bearer ${getAuthToken()}`
      }
    })
    history.value = resp.data.data
  } catch (err) {
    console.error('Failed to load history:', err)
  }
}

// Pagination function
const goToPage = (page) => {
  if (page < 1 || page > totalPages.value) return
  currentPage.value = page
}

// Toggle dropdown function
const toggleDropdown = (id) => {
  const dropdown = document.getElementById(`dropdown-${id}`)
  if (dropdown) {
    // Close all other dropdowns first
    document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
      if (el.id !== `dropdown-${id}`) {
        el.classList.add('hidden')
      }
    })
    dropdown.classList.toggle('hidden')
  }
}

// Click outside to close dropdowns
const handleClickOutside = (event) => {
  if (!event.target.closest('.relative')) {
    // Close all dropdowns
    document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
      el.classList.add('hidden')
    })
  }
}

onMounted(() => {
  fetchHistory()
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>

<style scoped>
/* Custom scrollbar styling */
.scrollbar-thin::-webkit-scrollbar {
  height: 6px;
}

.scrollbar-thin::-webkit-scrollbar-track {
  background: #1a1a2e;
  border-radius: 3px;
}

.scrollbar-thin::-webkit-scrollbar-thumb {
  background: #4a5568;
  border-radius: 3px;
}

.scrollbar-thin::-webkit-scrollbar-thumb:hover {
  background: #5a6578;
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.15s;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.keyword-magic-page {
  font-family: system-ui, -apple-system, sans-serif;
}

/* Pagination styles */
.paginationContainer_tVixD {
  background: #131327;
  border-top: 1px solid #2E2F40;
}

.ant-pagination-item-link {
  color: #A3A4A4;
}

.ant-pagination-item-link:hover {
  color: #FFFFFF;
}

/* Table row transition */
tbody tr {
  transition: background-color 0.15s ease;
}
</style>

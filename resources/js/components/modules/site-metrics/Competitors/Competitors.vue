  <template>
  <div class="min-h-screen px-5 pt-1">
    <div class="flex flex-col gap-4">
      <!-- Search -->
      <SiteMetricsSearch
        v-model:domain="metrics.domain"
        v-model:country="metrics.country"
        :consumed="metrics.used"
        :total="metrics.quota"
        @search="handleSearch"
        :input-editable="false"
      />

      <!-- Loading Shimmer -->
      <div v-if="loading" class="text-white rounded-lg p-6">
        <div class="flex justify-between items-start mb-6">
          <div>
            <div class="shimmer h-8 w-64 rounded mb-2"></div>
            <div class="shimmer h-4 w-48 rounded"></div>
          </div>
          <div class="shimmer h-10 w-32 rounded"></div>
        </div>

        <!-- KPI Cards Shimmer -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
          <div v-for="i in 3" :key="i" class="bg-[#131327] rounded-lg p-4">
            <div class="flex items-center justify-between">
              <div class="flex-1">
                <div class="shimmer h-4 w-20 rounded mb-2"></div>
                <div class="shimmer h-8 w-24 rounded"></div>
              </div>
              <div class="shimmer w-12 h-12 rounded-lg"></div>
            </div>
          </div>
        </div>

        <!-- Bubble Chart Shimmer -->
        <div class="mb-6">
          <div class="flex justify-between items-center mb-4">
            <div class="shimmer h-6 w-48 rounded"></div>
            <div class="shimmer h-4 w-40 rounded"></div>
          </div>
          <div class="h-80 bg-[#131327] rounded-lg p-4">
            <div class="shimmer h-full w-full rounded"></div>
          </div>
        </div>
      </div>

      <!-- Table Shimmer -->
      <div v-if="loading" class="w-full mx-auto px-6">
        <div class="bg-[#131327] rounded-lg shadow mt-2">
          <div class="p-6">
            <div class="flex justify-between items-center mb-4">
              <div class="shimmer h-6 w-64 rounded"></div>
              <div class="shimmer h-10 w-24 rounded"></div>
            </div>
          </div>

          <div class="p-6">
            <div class="rounded-lg">
              <!-- Table Header Shimmer -->
              <div class="bg-[#18182C] p-3 flex gap-4 mb-2">
                <div class="shimmer h-4 w-1/4 rounded"></div>
                <div class="shimmer h-4 w-1/6 rounded"></div>
                <div class="shimmer h-4 w-1/6 rounded"></div>
                <div class="shimmer h-4 w-1/6 rounded"></div>
                <div class="shimmer h-4 w-1/6 rounded"></div>
                <div class="shimmer h-4 w-1/6 rounded"></div>
              </div>

              <!-- Table Rows Shimmer -->
              <div v-for="i in 10" :key="i" class="p-3 flex gap-4 border-b border-gray-800">
                <div class="shimmer h-4 w-1/4 rounded"></div>
                <div class="shimmer h-4 w-1/6 rounded"></div>
                <div class="shimmer h-4 w-1/6 rounded"></div>
                <div class="shimmer h-4 w-1/6 rounded"></div>
                <div class="shimmer h-4 w-1/6 rounded"></div>
                <div class="shimmer h-4 w-1/6 rounded"></div>
              </div>

              <!-- Pagination Shimmer -->
              <div class="flex items-center justify-between px-4 py-3 bg-[#18182C] rounded-b-lg mt-2">
                <div class="flex gap-2">
                  <div class="shimmer h-8 w-16 rounded"></div>
                  <div class="shimmer h-8 w-16 rounded"></div>
                  <div class="shimmer h-4 w-32 rounded"></div>
                </div>
                <div class="shimmer h-10 w-24 rounded"></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Error -->
      <div v-else-if="error" class="bg-red-900 text-white rounded-lg p-6">
        <div class="flex items-center">
          <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
            <path
              fill-rule="evenodd"
              d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
              clip-rule="evenodd"
            />
          </svg>
          <div>
            <h3 class="font-semibold">Error loading data</h3>
            <p class="text-red-200">{{ error }}</p>
            <button @click="loadCompetitorsData" class="mt-2 bg-red-600 hover:bg-red-700 px-4 py-2 rounded text-sm">
              Retry
            </button>
          </div>
        </div>
      </div>

      <!-- Overview -->
      <div v-else class="text-white rounded-lg p-6">
        <div class="flex justify-between items-start mb-6">
          <div>
            <h2 class="text-2xl font-bold mb-2">Competitors Analysis</h2>
             <p class="text-gray-400">Analyzing competitors for {{ extractDomain(metrics.domain) }}</p>
          </div>
          <div class="flex items-center space-x-2">
            <button
              class="bg-purple-600 text-white px-4 py-2 rounded-lg text-sm font-semibold flex items-center space-x-2"
              @click="exportCsv()"
              :disabled="exporting || competitorsData.length === 0"
              title="Export current page as CSV"
            >
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path
                  fill-rule="evenodd"
                  d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z"
                  clip-rule="evenodd"
                />
              </svg>
              <span>{{ exporting ? 'Exporting…' : 'Export Report' }}</span>
            </button>
          </div>
        </div>

        <!-- KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          <div class="bg-[#131327] rounded-lg p-4">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm text-gray-400">Competitors</p>
                <p class="text-2xl font-bold">{{ formatNumber(pagination.total) }}</p>
              </div>
              <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path
                    fill-rule="evenodd"
                    d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                    clip-rule="evenodd"
                  />
                </svg>
              </div>
            </div>
          </div>

          <div class="bg-[#131327] rounded-lg p-4">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm text-gray-400">Keywords</p>
                <p class="text-2xl font-bold">{{ formatNumber(organicMetrics.keywords) }}</p>
              </div>
              <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                </svg>
              </div>
            </div>
          </div>

          <div class="bg-[#131327] rounded-lg p-4">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm text-gray-400">Traffic</p>
                <p class="text-2xl font-bold">{{ formatNumber(organicMetrics.traffic) }}</p>
              </div>
              <div class="w-12 h-12 bg-orange-500 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 100-2H3zm11.707 4.707a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Bubble Chart -->
      <div v-if="!loading && !error" class="text-white p-6 rounded-lg">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-lg font-semibold">Competitors Overview</h3>
          <span class="text-sm text-gray-400">Bubble size represents traffic volume</span>
        </div>
        <div class="h-80 bg-[#131327] rounded-lg p-4">
          <BubbleChart :chart-data="chartData" />
        </div>
      </div>
    </div>

    <!-- Table Section -->
    <div v-if="!loading && !error" class="max-w-screen-3xl mx-auto px-6">
      <div class="bg-[#131327] rounded-lg shadow mt-2">
        <!-- Header / controls -->
        <div class="p-6">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <h3 class="text-lg font-semibold text-gray-300">
              All Organic Competitors: {{ formatNumber(pagination.total) }}
            </h3>

            <div class="flex items-center gap-3">
              <button
                class="bg-gray-100 hover:bg-gray-800 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold flex items-center space-x-2 transition-colors"
                @click="exportCsv()"
                :disabled="exporting || competitorsData.length === 0"
                title="Export current page as CSV"
              >
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                  <path
                    fill-rule="evenodd"
                    d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z"
                    clip-rule="evenodd"
                  />
                </svg>
                <span>{{ exporting ? 'Exporting…' : 'Export' }}</span>
              </button>
            </div>
          </div>
        </div>

        <!-- Sticky header + scrollable body -->
        <div class="p-6">
          <div class="rounded-lg">
            <div class="max-h-[480px] overflow-y-auto">
              <table class="w-full text-sm table-fixed">
                <colgroup>
                  <col class="w-[28%]" />
                  <col class="w-[14%]" />
                  <col class="w-[14%]" />
                  <col class="w-[14%]" />
                  <col class="w-[15%]" />
                  <col class="w-[15%]" />
                </colgroup>

                <thead class="sticky top-0 z-10 bg-[#18182C]">
                  <tr class="text-left text-xs uppercase">
                    <th class="py-3 px-4 font-semibold text-gray-300">Domain</th>
                    <th class="py-3 px-4 font-semibold text-gray-300">Competition (%)</th>
                    <th class="py-3 px-4 font-semibold text-gray-300">Common Keywords</th>
                    <th class="py-3 px-4 font-semibold text-gray-300">SE Keywords</th>
                    <th class="py-3 px-4 font-semibold text-gray-300">Traffic</th>
                    <th class="py-3 px-4 font-semibold text-gray-300">Traffic Cost</th>
                  </tr>
                </thead>

                <tbody>
                  <tr
                    class="border-b !border-gray-800 hover:!bg-gray-800 transition-colors cursor-pointer"
                    v-for="competitor in competitorsData"
                    :key="competitor.domain"
                  >
                    <td class="py-3 px-4 text-blue-600 hover:text-blue-500 flex items-center">
                      <img
                        :src="competitor.favicon"
                        :alt="`${competitor.domain} favicon`"
                        class="w-4 h-4 mr-2"
                        @error="handleFaviconError"
                      />
                      <a :href="`https://${competitor.domain}`" target="_blank" class="hover:underline">
                        {{ competitor.domain }}
                      </a>
                      <svg class="w-4 h-4 ml-1 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M11 3a1 1 0 100 2h2.586l-6.293 6.293a1 1 0 101.414 1.414L15 6.414V9a1 1 0 102 0V4a1 1 0 00-1-1h-5z" />
                        <path d="M5 5a2 2 0 00-2 2v8a2 2 0 002 2h8a2 2 0 002-2v-3a1 1 0 10-2 0v3H5V7h3a1 1 0 000-2H5z" />
                      </svg>
                    </td>

                    <td class="py-3 px-4">
                      <div class="flex items-center">
                        <div class="w-24 h-2 bg-gray-200 rounded-full mr-2">
                          <div
                            class="h-2 bg-blue-500 rounded-full"
                            :style="{ width: toPercent(competitor.competition_level) }"
                          ></div>
                        </div>
                        <span class="text-gray-300">{{ toPercent(competitor.competition_level) }}</span>
                      </div>
                    </td>

                    <td class="py-3 px-4 text-gray-300">{{ formatNumber(competitor.common_keywords) }}</td>
                    <td class="py-3 px-4 text-gray-300">{{ formatNumber(competitor.se_keywords) }}</td>
                    <td class="py-3 px-4 text-gray-300">{{ formatNumber(competitor.traffic) }}</td>
                    <td class="py-3 px-4 text-gray-300">${{ formatNumber(competitor.traffic_cost) }}</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Pagination footer -->
            <div class="flex items-center justify-between px-4 py-3 bg-[#18182C] rounded-b-lg">
              <div class="flex items-center gap-2">
                <button
                  class="inline-flex items-center px-3 py-1 rounded border border-gray-300 bg-white text-gray-700 disabled:opacity-50"
                  :disabled="!hasPrevPage || loading"
                  @click="changePage(1)"
                  aria-label="First page"
                  title="First page"
                >
                  <span class="text-lg leading-none">«</span>
                </button>

                <button
                  class="inline-flex items-center px-3 py-1 rounded border border-gray-300 bg-white text-gray-700 disabled:opacity-50"
                  :disabled="!hasPrevPage || loading"
                  @click="changePage(pagination.page - 1)"
                  aria-label="Previous page"
                  title="Previous page"
                >
                  Prev
                </button>

                <span class="text-sm text-gray-600 ml-2">
                  {{ startIndex }}–{{ endIndex }} results
                </span>
              </div>

              <button
                class="px-4 py-2 rounded bg-gray-900 text-white hover:bg-black disabled:opacity-50"
                :disabled="!hasNextPage || loading"
                @click="changePage(pagination.page + 1)"
                aria-label="Next page"
                title="Next page"
              >
                Next Page
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import axios from 'axios'
import BubbleChart from './BubbleChart.vue'
import SiteMetricsSearch from '../SiteMetricsSearch.vue'
import { useAuthStore } from '@/store/auth'
const authStore = useAuthStore()

const metrics = reactive({
  domain: authStore?.user?.project_url || 'podium.com',
  country: { name: 'United States', iso2: 'US', dialCode: '+1', flag: '🇺🇸' },
  queryType: 'Domain',
  used: 122,
  quota: 500
})

const loading = ref(false)
const exporting = ref(false)
const error = ref(null)
const apiResponse = ref(null)

const pagination = reactive({
  page: 1,
  limit: 100,
  total: 0
})

const organicMetrics = computed(() => {
  return apiResponse.value?.organic?.metrics || { keywords: 0, traffic: 0, traffic_cost: 0 }
})

const competitorsData = computed(() => {
  return apiResponse.value?.organic?.competitors || []
})

const chartData = computed(() => {
  if (!competitorsData.value.length) return []
  return competitorsData.value.slice(0, 6).map((c) => ({
    website: `https://${c.domain}`,
    organic_traffic: c.traffic,
    organic_keyword: c.se_keywords,
    cost: c.traffic_cost,
    common_keywords: c.common_keywords
  }))
})

const totalPages = computed(() =>
  Math.max(1, Math.ceil((pagination.total || 0) / pagination.limit) || 1)
)

const startIndex = computed(() => (pagination.page - 1) * pagination.limit + 1)

const endIndex = computed(() => {
  if (pagination.total && pagination.total > 0) {
    return Math.min(pagination.page * pagination.limit, pagination.total)
  }
  const count = competitorsData.value.length || 0
  return Math.max(startIndex.value - 1 + count, startIndex.value - 1)
})

const hasPrevPage = computed(() => pagination.page > 1)

const hasNextPage = computed(() => {
  if (pagination.total && pagination.total > 0) {
    return pagination.page < totalPages.value
  }
  return (competitorsData.value?.length || 0) >= pagination.limit
})

const extractDomain = (url = '') => {
  let d = (url || '').replace(/^https?:\/\//, '').replace(/^www\./, '')
  d = d.split('/')[0].split(':')[0]
  return d.toLowerCase()
}

const cacheKey = (domain, iso2) => `competitors_${extractDomain(domain)}_${(iso2 || 'US').toUpperCase()}`

const handleSearch = ({ domain, country, queryType }) => {
  metrics.domain = domain
  metrics.country = country
  metrics.queryType = queryType
  pagination.page = 1
  loadCompetitorsData()
}

const changePage = (newPage) => {
  if (newPage < 1) return
  if (pagination.total && pagination.total > 0 && newPage > totalPages.value) return
  pagination.page = newPage
  loadCompetitorsData()
}

const loadCompetitorsData = async () => {
  loading.value = true
  error.value = null
  
  try {
    let forceRefresh = false
    try {
      const params = new URLSearchParams(window.location.search)
      forceRefresh = params.get('refresh') === '1'
    } catch (_) {}

    const cleanDomain = extractDomain(metrics.domain)
    const key = cacheKey(cleanDomain, metrics.country?.iso2 || 'US')
    if (forceRefresh) {
      localStorage.removeItem(key)
      localStorage.removeItem(`${key}_timestamp`)
    }
    const currentPage = pagination.page || 1
    const cachedByKey = (forceRefresh || currentPage > 1) ? null : localStorage.getItem(key)
    const cacheTimestamp = (forceRefresh || currentPage > 1) ? null : localStorage.getItem(`${key}_timestamp`)
    const oneHour = 60 * 60 * 1000

    if (cachedByKey && cacheTimestamp && (Date.now() - parseInt(cacheTimestamp)) < oneHour) {
      const parsedData = JSON.parse(cachedByKey)
      const allCompetitors = parsedData?.organic?.competitors || []

      const start = (pagination.page - 1) * pagination.limit
      const end = start + pagination.limit
      const paginatedCompetitors = allCompetitors.slice(start, end)

      apiResponse.value = {
        ...parsedData,
        organic: {
          ...parsedData.organic,
          competitors: paginatedCompetitors
        }
      }

      pagination.total = allCompetitors.length
      loading.value = false
      return
    }

    const fullCachedData = localStorage.getItem('fullCompetitorsData')
    if (fullCachedData && cacheTimestamp && (Date.now() - parseInt(cacheTimestamp)) < oneHour) {
      const parsedData = JSON.parse(fullCachedData)
      const allCompetitors = parsedData?.organic?.competitors || []
      const start = (pagination.page - 1) * pagination.limit
      const end = start + pagination.limit
      const paginatedCompetitors = allCompetitors.slice(start, end)
      apiResponse.value = {
        ...parsedData,
        organic: {
          ...parsedData.organic,
          competitors: paginatedCompetitors
        }
      }
      pagination.total = allCompetitors.length
      loading.value = false
      return
    }

    const token = localStorage.getItem('token')
    const payload = {
      domain: extractDomain(metrics.domain),
      se: getSearchEngine(metrics.country?.iso2 || 'US'),
      size: pagination.limit,
      page: currentPage,
      debug: false,
      user_id: authStore.user?.id
    }

    const res = await axios.post('/api/site_metrics/competitors', payload, {
      headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token}` }
    })

    if (currentPage === 1) {
      localStorage.setItem(key, JSON.stringify(res.data))
      localStorage.setItem(`${key}_timestamp`, Date.now().toString())
      localStorage.setItem('fullCompetitorsData', JSON.stringify(res.data))
    }

    apiResponse.value = res.data
    pagination.total =
      (res.data?.pagination?.total ??
       res.data?.organic?.total ??
       res.data?.organic?.competitors_total ??
       (res.data?.organic?.competitors?.length || 0))

  } catch (e) {
    error.value = e.response?.data?.message || e.message || 'Failed to load data'
  } finally {
    loading.value = false
  }
}

const exportCsv = async () => {
  try {
    exporting.value = true
    const headers = [
      'Domain',
      'Competition (%)',
      'Common Keywords',
      'SE Keywords',
      'Traffic',
      'Traffic Cost'
    ]

    const toCsvValue = (v) => {
      const s = v === null || v === undefined ? '' : String(v)
      return `"${s.replace(/"/g, '""')}"`
    }

    const rows = competitorsData.value.map((c) => [
      c.domain,
      `${clampPercent(c.competition_level)}%`,
      c.common_keywords ?? 0,
      c.se_keywords ?? 0,
      c.traffic ?? 0,
      c.traffic_cost ?? 0
    ])

    const csv =
      '\uFEFF' +
      [headers, ...rows].map((row) => row.map(toCsvValue).join(',')).join('\n')

    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' })
    const url = URL.createObjectURL(blob)
    const file = `competitors_${(metrics.domain || '')
      .replace(/^https?:\/\//, '')
      .replace(/[^a-z0-9._-]/gi, '_')}_page${pagination.page}_rows${rows.length}.csv`

    const a = document.createElement('a')
    a.href = url
    a.download = file
    document.body.appendChild(a)
    a.click()
    document.body.removeChild(a)
    URL.revokeObjectURL(url)
  } finally {
    exporting.value = false
  }
}

const formatNumber = (num) => {
  if (!num && num !== 0) return '0'
  if (num >= 1_000_000) return (num / 1_000_000).toFixed(1) + 'M'
  if (num >= 1_000) return (num / 1_000).toFixed(1) + 'K'
  return Number(num).toLocaleString()
}

const clampPercent = (val) => {
  const n = Number(val) || 0
  return Math.max(0, Math.min(100, n))
}
const toPercent = (val) => `${clampPercent(val)}%`

const getSearchEngine = (countryCode) => {
  const map = {
    US: 'g_us', GB: 'g_uk', CA: 'g_ca', AU: 'g_au', DE: 'g_de', FR: 'g_fr', ES: 'g_es', IT: 'g_it',
    NL: 'g_nl', SE: 'g_se', DK: 'g_dk', NO: 'g_no', FI: 'g_fi', BR: 'g_br', MX: 'g_mx', AR: 'g_ar',
    IN: 'g_in', SG: 'g_sg', MY: 'g_my', TH: 'g_th', ID: 'g_id', PH: 'g_ph', VN: 'g_vn', JP: 'g_jp',
    KR: 'g_kr', TW: 'g_tw', HK: 'g_hk', CN: 'g_cn', ZA: 'g_za', EG: 'g_eg', KE: 'g_ke', NG: 'g_ng',
    RU: 'g_ru', UA: 'g_ua', PL: 'g_pl', CZ: 'g_cz', HU: 'g_hu', RO: 'g_ro', GR: 'g_gr', PT: 'g_pt',
    TR: 'g_tr', IL: 'g_il', AE: 'g_ae', SA: 'g_sa'
  }
  return map[countryCode] || 'g_us'
}

const handleFaviconError = (e) => {
  e.target.style.display = 'none'
}

onMounted(() => {
  loadCompetitorsData()
})
</script>

<style scoped>
/* Shimmer animation */
@keyframes shimmer-wave {
  0% { transform: translateX(-100%); }
  100% { transform: translateX(100%); }
}

.shimmer {
  position: relative;
  overflow: hidden;
  background-color: #374151;
}

.shimmer:before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
  animation: shimmer-wave 1.8s infinite ease-in-out;
}
</style>
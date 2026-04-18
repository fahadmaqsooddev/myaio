<template>
  <OverlappingContentWrapper header-style="pb-52 pt-1 px-5" content-style="pb-52 px-5" header-bg="bg-[#0B0B1F]" contentBg="bg-[#0B0B1F]">
    <template #header>
        <SiteMetricsSearch
          v-model:domain="keyword.searchForm.domain"
          v-model:country="keyword.searchForm.country"
          :consumed="keyword.searchForm.used"
          :total="keyword.searchForm.quota"
          @search="handleSearch"
          :input-editable="false"
        />

        <TabsSwitch v-model:activeTab="keywordType" :tabs="allKeywords"/>

        <!-- Custom Stats Grid -->
        <div>
          <!-- Main Stats Row -->
          <div class="grid grid-cols-5 gap-4 ">
            <div class="text-center p-4 bg-[#131327] rounded-lg">
              <div class="text-sm text-gray-400 mb-1">Total Keywords</div>
              <div class="text-2xl font-bold text-white">
                {{ formatNumber(keyword.stats.organic.keywords) }}
              </div>
            </div>
            <div class="text-center p-4 bg-[#131327] rounded-lg">
              <div class="text-sm text-gray-400 mb-1">Organic Traffic</div>
              <div class="text-2xl font-bold text-white">
                {{ formatNumber(keyword.stats.organic.traffic) }}
              </div>
            </div>
        <div class="text-center p-4 bg-[#131327] rounded-lg">
  <div class="text-sm text-gray-400 mb-1">Traffic Value</div>
  <div class="text-2xl font-bold text-[#41EC23]">
    ${{ Math.round(keyword.stats.organic.trafficCost) }}
  </div>
</div>
          </div>
          
        </div>
    
        <!-- Graph Section with Loading State -->
        <div class="relative">
          <!-- Graph Loading Overlay -->
          <div v-if="loading" class="absolute inset-0 bg-[#131327] backdrop-blur-sm rounded-lg z-10 flex items-center justify-center">
            <div class="flex flex-col items-center gap-3">
              <svg class="w-8 h-8 animate-spin text-blue-500" viewBox="0 0 24 24" fill="none">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <span class="text-sm text-gray-300">Loading graph data...</span>
            </div>
          </div>
          
          <GraphPanel
  :graphs="keyword.graphTypes"
  :type="keywordType"
  :height="240"
  :enable-year-filter="true"
  :periods="graphFilterYear"
  :default-period="''"
  :style="{ backgroundColor: '#151529' }"
/>
        </div>
    </template>
    <template #content>
      <!-- Table Section -->
      <div class="max-w-screen-2xl mx-auto flex flex-col gap-4 h-full bg-[#16162A] ">
        <div class="flex items-center justify-between px-4 pt-2">
          <div class="text-md text-gray-100">
            All {{ keywordType }} keywords: <b>{{ loading ? '—' : activeRows.length }} shown</b>
          </div>
          <button
            class="text-gray-400 px-3 py-1.5 rounded-lg border border-gray-300 text-sm font-semibold flex items-center gap-2  disabled:opacity-50"
            :disabled="loading"
            @click="handleRefresh"
          >
            <svg class="w-4 h-4" :class="{ 'animate-spin': loading }" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" />
            </svg>
            <span>{{ loading ? 'Refreshing…' : 'Recrawl' }}</span>
          </button>
        </div>

        <!-- Shimmer Loading State -->
        <div v-if="loading" class="bg-[#16162A] rounded-lg shadow">
       
          <div class="p-6">
            <div class=" rounded-lg">
              <div class="max-h-[700px] overflow-y-auto">
                <div class="shimmer-table-header  ">
                  <div class="shimmer-header-row grid grid-cols-5 gap-4">
                    <div class="shimmer h-4 w-48 rounded"></div>
                    <div class="shimmer h-4 w-24 rounded"></div>
                    <div class="shimmer h-4 w-24 rounded"></div>
                    <div class="shimmer h-4 w-24 rounded"></div>
                    <div class="shimmer h-4 w-24 rounded"></div>
                  </div>
                </div>
                <div class="shimmer-table-body">
                  <div v-for="i in 15" :key="i" class="shimmer-body-row grid grid-cols-5 gap-4 p-4 border-b border-gray-200">
                    <div class="shimmer h-4 w-72 rounded"></div>
                    <div class="shimmer h-4 w-16 rounded"></div>
                    <div class="shimmer h-4 w-16 rounded"></div>
                    <div class="shimmer h-4 w-16 rounded"></div>
                    <div class="shimmer h-4 w-16 rounded"></div>
                  </div>
                </div>
              </div>
              <div class="shimmer-pagination flex items-center justify-between px-4 py-3  rounded-b-lg">
                <div class="shimmer h-4 w-28 rounded"></div>
                <div class="shimmer h-8 w-20 rounded"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Table Container with Fixed Height and Scroll -->
        <div v-else class="bg-[#16162A] rounded-lg shadow ">
          <!-- Table Header -->
        

          <!-- Table with Fixed Height -->
          <div class="">
            <div class=" rounded-lg">
              <div class="max-h-[700px] overflow-y-auto overflow-x-auto border-none">
                <OrganicKeywordTable
                  :rows="activeRows"
                  :show-pagination="false"
                  class="h-full min-w-full"  
                
                />
              </div>

              <!-- Pagination Footer -->
              <div v-if="activeRows.length > 0" class="flex items-center justify-between px-4 py-3 bg-[#16162A] rounded-b-lg">
                <div class="flex items-center gap-2">
                  <button
                    class="inline-flex items-center px-3 py-1 rounded  bg-white text-gray-700 disabled:opacity-50"
                    :disabled="currentPage <= 1 || loading"
                    @click="handlePreviousPage"
                    aria-label="Previous page"
                    title="Previous page"
                  >
                    Prev
                  </button>

                  <span class="text-sm text-gray-600 ml-2">
                    Page {{ currentPage }} • {{ activeRows.length }} keywords
                  </span>
                </div>

                <button
                  class="px-4 py-2 rounded bg-gray-800 text-white hover:bg-black disabled:opacity-50 cursor-pointer"
                  :disabled="loading || activeRows.length < 100"
                  @click="handleNextPage"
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
  </template>
  </OverlappingContentWrapper>
</template>

<script setup>
import { ref, onMounted, reactive, computed } from 'vue'
import axios from 'axios'
import OverlappingContentWrapper from '../../common/OverlappingContentWrapper.vue'
import SiteMetricsSearch from './SiteMetricsSearch.vue'
import OrganicKeywordTable from './OrganicKeywordTable.vue'
import TabsSwitch from '../../common/TabsSwitch.vue'
import {  buildOptionsFromList, chartTypes } from '../../../../utils/helper'
import GraphPanel from '../../common/GraphPanel.vue'
import { useAuthStore } from '@/store/auth'
const authStore = useAuthStore()

/* ──────────────────────────────────────────────────────────────
   Inline cache + domain normalizer (no external file)
────────────────────────────────────────────────────────────── */
const TTL_MS = 60 * 60 * 1000 // 1h

const extractDomain = (url = '') => {
  let d = (url || '').replace(/^https?:\/\//, '').replace(/^www\./, '')
  d = d.split('/')[0].split(':')[0]
  return d.toLowerCase()
}
const cacheKey = (domain, iso2) =>
  `keywords_${extractDomain(domain)}_${(iso2 || 'US').toUpperCase()}`

const SiteMetricsCache = {
  set({ domain, iso2, payload }) {
    const k = cacheKey(domain, iso2)
    localStorage.setItem(k, JSON.stringify(payload))
    localStorage.setItem(`${k}_timestamp`, Date.now().toString())
    localStorage.setItem(`${k}_domain`, extractDomain(domain))
    // canonical blob used by your Overview too
    localStorage.setItem('fullKeywordsData', JSON.stringify(payload))
  },
  get({ domain, iso2 }) {
    const k = cacheKey(domain, iso2)
    const ts = localStorage.getItem(`${k}_timestamp`)
    if (!ts) return null
    if (Date.now() - parseInt(ts, 10) > TTL_MS) return null

    const byKey = localStorage.getItem(k)
    if (byKey) return JSON.parse(byKey)

    const full = localStorage.getItem('fullKeywordsData')
    if (full) return JSON.parse(full)

    return null
  },
  clear({ domain, iso2 }) {
    const k = cacheKey(domain, iso2)
    localStorage.removeItem(k)
    localStorage.removeItem(`${k}_timestamp`)
    localStorage.removeItem(`${k}_domain`)
    localStorage.removeItem('fullKeywordsData')
  }
}

/* ────────────────────────────────────────────────────────────── */

const keyword = reactive({
  searchForm: {
    domain: extractDomain(authStore?.user?.project_url) || 'podium.com',
    country: { name: 'United States', iso2: 'US', dialCode: '+1', flag: '🇺🇸' },
    domainTypeOptions: ['Domain', 'Subdomain', 'URL', 'Prefix'],
    domainType: 'Domain',
    used: 122,
    quota: 500
  },
  allKeywords: ['organic'],
  graphTypes: [
    {
      type: 'organic',
      graphs: [
        { id: 'position', type: chartTypes.stack_bar, name: 'Organic Keyword Position History', record: [] },
       
      ]
    }
  ],
  stats: {
    organic: {
      keywords: 0, traffic: 0, trafficCost: 0,
      top3: 0, top4to10: 0, top11to20: 0, top21to50: 0, top51to100: 0
    }
  }
})

// State
const loading = ref(false)
const error = ref(null)
const apiResponse = ref(null)
const currentPage = ref(1)

// Computed
const organicRows = computed(() => mapRows(apiResponse.value?.organic || []))
const activeRows = computed(() => organicRows.value)

function formatNumber(v) {
  const n = Number(v || 0)
  if (n >= 1_000_000) return (n / 1_000_000).toFixed(1).replace('.0', '') + 'M'
  if (n >= 1_000) return (n / 1_000).toFixed(1).replace('.0', '') + 'K'
  return n.toString()
}
function formatSearchIntent(intents) {
  if (!intents) return []
  const arr = Array.isArray(intents) ? intents : [intents]
  return arr.filter(Boolean).map(i => String(i).charAt(0).toUpperCase())
}
function formatSearchIntentWithColors(intents) {
  if (!intents) return []
  const intentColors = {
    I: { bg: 'bg-blue-100', text: 'text-blue-800' },    
    C: { bg: 'bg-green-100', text: 'text-green-800' },   
    N: { bg: 'bg-purple-100', text: 'text-purple-800' }, 
    T: { bg: 'bg-orange-100', text: 'text-orange-800' }  
  }
  const arr = Array.isArray(intents) ? intents : [intents]
  return arr.filter(Boolean).map(i => {
    const letter = String(i).charAt(0).toUpperCase()
    const colors = intentColors[letter] || { bg: 'bg-gray-100', text: 'text-gray-800' }
    return { letter, bgClass: colors.bg, textClass: colors.text }
  })
}
function mapRows(rows) {
  return rows.map((r, idx) => ({
    id: idx + 1,
    Keyword: r.keyword,
    SearchIntent: formatSearchIntent(r.intents || r.intent),
    SearchIntentDisplay: formatSearchIntentWithColors(r.intents || r.intent),
    Curr: r.position ?? null,
    Traffic: formatNumber(r.traffic),
    MonthlySVolume: formatNumber(r.volume),
    CPC: Number(r.cpc || 0).toFixed(1),
    KD: r.kd ?? null,
    URL: r.url || ''
  }))
}

const getSearchEngine = (code) => {
  const map = {
    US:'g_us',GB:'g_uk',CA:'g_ca',AU:'g_au',DE:'g_de',FR:'g_fr',ES:'g_es',IT:'g_it',
    NL:'g_nl',SE:'g_se',DK:'g_dk',NO:'g_no',FI:'g_fi',BR:'g_br',MX:'g_mx',AR:'g_ar',
    IN:'g_in',SG:'g_sg',MY:'g_my',TH:'g_th',ID:'g_id',PH:'g_ph',VN:'g_vn',JP:'g_jp',
    KR:'g_kr',TW:'g_tw',HK:'g_hk',CN:'g_cn',ZA:'g_za',EG:'g_eg',KE:'g_ke',NG:'g_ng',
    RU:'g_ru',UA:'g_ua',PL:'g_pl',CZ:'g_cz',HU:'g_hu',RO:'g_ro',GR:'g_gr',PT:'g_pt',
    TR:'g_tr',IL:'g_il',AE:'g_ae',SA:'g_sa'
  }
  return map[code] || 'g_us'
}

const updatePositionGraphData = (m) => {
  const d = new Date().toISOString().split('T')[0]
  const positionGraph = keyword.graphTypes.find(g => g.type === 'organic')?.graphs.find(g => g.id === 'position')
  if (!positionGraph) return
  positionGraph.record = [
    { label: 'Top 1-3',        color: '#fbbf24', data: [{ x: d, y: Number(m.top3 || 0) }] },
    { label: 'Position 4 - 10',color: '#f87171', data: [{ x: d, y: Number(m['top4-10'] || 0) }] },
    { label: 'Position 11 - 20',color:'#fb7185', data: [{ x: d, y: Number(m['top11-20'] || 0) }] },
    { label: 'Position 21 - 50',color:'#60a5fa', data: [{ x: d, y: Number(m['top21-50'] || 0) }] },
    { label: 'Position 51 - 100',color:'#6366f1',data: [{ x: d, y: Number(m['top51-100'] || 0) }] }
  ]
}

/* Try cache (Overview already wrote it). If fresh, hydrate UI instantly. */
const loadFromCacheIfFresh = () => {
  const domain = extractDomain(keyword.searchForm.domain)
  const iso2 = keyword.searchForm.country?.iso2 || 'US'
  const cached = SiteMetricsCache.get({ domain, iso2 })
  if (!cached) return false

  apiResponse.value = cached
  const m = cached.metrics || {}
  keyword.stats.organic.keywords = Number(m.organicKeywords || 0)
  keyword.stats.organic.traffic = Number(m.organicTraffic || 0)
  keyword.stats.organic.trafficCost = Number(m.organicTrafficCost || 0)
  keyword.stats.organic.top3 = Number(m.top3 || 0)
  keyword.stats.organic.top4to10 = Number(m['top4-10'] || 0)
  keyword.stats.organic.top11to20 = Number(m['top11-20'] || 0)
  keyword.stats.organic.top21to50 = Number(m['top21-50'] || 0)
  keyword.stats.organic.top51to100 = Number(m['top51-100'] || 0)
  updatePositionGraphData(m)
  return true
}

/* Fetch with pagination; only cache page 1 to stay aligned with Overview */
const fetchKeywords = async (page = 1, size = 1000, force = false) => {
  loading.value = true
  error.value = null
  try {
    if (!force && page === 1) {
      if (loadFromCacheIfFresh()) { loading.value = false; return }
    }

    const token = localStorage.getItem('token')
    const cleanDomain = extractDomain(keyword.searchForm.domain)
    const payload = {
      domain: cleanDomain,
      se: getSearchEngine(keyword.searchForm.country?.iso2 || 'US'),
      page, size,
       user_id: authStore.user?.id
    }
    const res = await axios.post('/api/site_metrics/get_keywords', payload, {
      headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token}` }
    })
    apiResponse.value = res.data

    if (page === 1) {
      SiteMetricsCache.set({ domain: cleanDomain, iso2: keyword.searchForm.country?.iso2 || 'US', payload: res.data })
      const m = res.data.metrics || {}
      keyword.stats.organic.keywords = Number(m.organicKeywords || 0)
      keyword.stats.organic.traffic = Number(m.organicTraffic || 0)
      keyword.stats.organic.trafficCost = Number(m.organicTrafficCost || 0)
      keyword.stats.organic.top3 = Number(m.top3 || 0)
      keyword.stats.organic.top4to10 = Number(m['top4-10'] || 0)
      keyword.stats.organic.top11to20 = Number(m['top11-20'] || 0)
      keyword.stats.organic.top21to50 = Number(m['top21-50'] || 0)
      keyword.stats.organic.top51to100 = Number(m['top51-100'] || 0)
      updatePositionGraphData(m)
    }
  } catch (e) {
    error.value = e.response?.data?.message || e.message || 'Failed to fetch keywords'
    console.error('Error fetching keywords:', e)
  } finally {
    loading.value = false
  }
}

const handleSearch = async ({ domain, country, domainType }, force = false) => {
  const clean = extractDomain(domain)
  keyword.searchForm.domain = clean
  keyword.searchForm.country = country
  keyword.searchForm.domainType = domainType
  currentPage.value = 1
  await fetchKeywords(1, 100, force)
}

const handleRefresh = async () => {
  const domain = extractDomain(keyword.searchForm.domain)
  const iso2 = keyword.searchForm.country?.iso2 || 'US'
  SiteMetricsCache.clear({ domain, iso2 })
  await fetchKeywords(currentPage.value, 100, true)
}
const handleNextPage = async () => {
  currentPage.value += 1
  await fetchKeywords(currentPage.value, 100)
}
const handlePreviousPage = async () => {
  if (currentPage.value > 1) {
    currentPage.value -= 1
    await fetchKeywords(currentPage.value, 100)
  }
}

// Setup
const allKeywords = buildOptionsFromList(keyword.allKeywords, 'Keywords')
const keywordType = ref(allKeywords[0]?.key ?? null)
const graphFilterYear = ['1M', '3M', '6M', '1Y', '2Y', '5Y']

onMounted(async () => {
  if (loadFromCacheIfFresh()) return
  await handleSearch({
    domain: keyword.searchForm.domain,
    country: keyword.searchForm.country,
    domainType: keyword.searchForm.domainType
  })
})
</script>

<style scoped>
@keyframes shimmer-wave { 0% { transform: translateX(-100%);} 100% { transform: translateX(100%);} }
.shimmer { position: relative; overflow: hidden; background-color: #e5e7eb; }
.shimmer:before { content: ''; position: absolute; inset: 0; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.65), transparent); animation: shimmer-wave 1.8s infinite ease-in-out; }

/* Shimmer styles for new table structure */
.shimmer-table-header { background-color: #16162A;}
.shimmer-header-row { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr 1fr; gap: 1rem; align-items: center; }
.shimmer-table-body {  background-color: #16162A;}
.shimmer-body-row { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr 1fr; gap: 1rem; align-items: center; }
.shimmer-pagination { display: flex; justify-content: space-between; align-items: center; }

/* URL word wrap utility classes */
:deep(.url-cell) {
  max-width: 300px;
  word-wrap: break-word;
  word-break: break-all;
  white-space: normal;
  overflow-wrap: break-word;
  hyphens: auto;
}

:deep(.url-link) {
  color: #3b82f6;
  text-decoration: underline;
  transition: color 0.2s ease;
}

:deep(.url-link:hover) {
  color: #1d4ed8;
}

/* Checkbox styles */
:deep(input[type="checkbox"]:indeterminate) {
  background-color: #3b82f6;
  border-color: #3b82f6;
}

@media (max-width: 768px) { 
  .shimmer-header-row, .shimmer-body-row { grid-template-columns: 1fr; gap: 0.5rem; } 
  .shimmer-pagination { flex-direction: column; gap: 1rem; }
  
  /* Make position stats responsive */
  .grid-cols-5 {
    grid-template-columns: repeat(2, 1fr);
    gap: 0.5rem;
  }
  .grid-cols-5 > div:last-child {
    grid-column: 1 / -1;
  }
}

@media (max-width: 640px) {
  .grid-cols-3 {
    grid-template-columns: 1fr;
    gap: 0.5rem;
  }
}
</style>
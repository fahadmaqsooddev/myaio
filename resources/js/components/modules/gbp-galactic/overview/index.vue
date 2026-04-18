<script setup>
import { ref, nextTick, watch, reactive, computed } from "vue";
import BusinessAssistant from "./BusinessAssistant.vue";
import Calendar from "./Calendar.vue";
import Tasks from "./Tasks.vue";
import BusinessDataOptimizations from "./BusinessDataOptimizations.vue";
import HeatMap from "./heatMap.vue";
import BaseHoverTooltip from "../../../common/BaseHoverTooltip.vue"
// import CircularProgress from "../../../svg/circularProgress.vue";
import StarRatingDisplay from "../../../svg/StarRatingDisplay.vue";
import RefreshIcon from "../../../svg/RefreshIcon.vue";
import StatusDot from '../../../svg/StatusDot.vue';
import OverlappingContentWrapper from "../../../common/OverlappingContentWrapper.vue";
import TitleWithStatus from "../../../common/TitleWithStatus.vue";
import InfoCard from "./InfoCard.vue";
import CustomGoogleMap from "../../../common/CustomGoogleMap.vue";
import ToggleSwitch from "../../../common/toogleSwitch.vue";
import GoogleMapPreview from "../../../common/GoogleMapPreview.vue";
import ExportReportModal from "./ExportReportModal.vue";
import { useRouter } from "vue-router";
import { useBusinessStore } from "../../../../store/useBusinessStore";
import { onMounted, onUnmounted } from "vue";
import GoogleMapLink from '../../../common/GoogleMapLink.vue'
import { useAuthStore } from '@/store/auth';
import { useUiStore } from '@/store/ui';
import axios from 'axios'
import GoogleBusinessPickerModal from "@/components/modules/gbp-galactic/GoogleBusinessPickerModal.vue";
import { useRoute } from 'vue-router';
import Notification from '@/components/common/Notification.vue'
import VueApexCharts from 'vue3-apexcharts'




// ================= charts data ==================//

const startDate = ref('')
const endDate = ref('')

const trendY = ref({
  impressions: [],
  websiteClicks: [],
  callClicks: [],
  directionRequests: [],
})


const filteredTrendSeries2 = computed(() => {
  const n = dateTicks.value.length

  const pad = (arr, len) => {
    if (!Array.isArray(arr) || arr.length === 0) return Array(len).fill(0)
    return Array.from({ length: len }, (_, i) => arr[i] ?? arr[arr.length - 1])
  }

  return [
    { name: 'Call Clicks', data: pad(trendY.value.callClicks, n) },
    { name: 'Direction Requests', data: pad(trendY.value.directionRequests, n) },
  ]
})


const trendOptions2 = computed(() => {
  const base = trendOptions.value
  return {
    ...base,
    colors: ['#16a34a', '#f59e0b'],
    stroke: { ...base.stroke, curve: 'straight', width: 3 },
    markers: { size: 3, hover: { size: 3 } },
  }
})

const trendOptionsBounded2 = computed(() => {
  const base = trendOptions2.value
  return {
    ...base,
    xaxis: { ...(base.xaxis || {}), categories: dateTicks.value },
    noData: {
      text: isChartsLoading.value ? 'Loading…' : 'No data',
      align: 'center',
      verticalAlign: 'middle',
      style: { color: '#9CA3AF' },
    },
  }
})




function isoUTC(date) {
  return date.toISOString().slice(0, 10)
}

function todayUTC() {
  const now = new Date()
  return new Date(Date.UTC(
    now.getUTCFullYear(), now.getUTCMonth(), now.getUTCDate()
  ))
}

function addMonthsClampUTC(date, months) {
  const y = date.getUTCFullYear()
  const m = date.getUTCMonth() + months
  const d = date.getUTCDate()

  const firstOfTarget = new Date(Date.UTC(y, m, 1))
  const lastDay = new Date(Date.UTC(
    firstOfTarget.getUTCFullYear(), firstOfTarget.getUTCMonth() + 1, 0
  )).getUTCDate()

  const day = Math.min(d, lastDay)
  return new Date(Date.UTC(
    firstOfTarget.getUTCFullYear(), firstOfTarget.getUTCMonth(), day
  ))
}


const defaultEndUTC = todayUTC()
const defaultStartUTC = addMonthsClampUTC(defaultEndUTC, -1)

const effectiveStartISO = computed(() => startDate.value || isoUTC(defaultStartUTC))
const effectiveEndISO = computed(() => endDate.value || isoUTC(defaultEndUTC))



const filteredTrendSeries = computed(() => {
  const n = dateTicks.value.length
  if (!n) return [
    { name: 'Business Impression Desktop Search', data: [] }, { name: 'Website Clicks', data: [] },
  ]

  const pad = (arr, len) => {
    if (!Array.isArray(arr) || arr.length === 0) return Array(len).fill(0)
    return Array.from({ length: len }, (_, i) => arr[i] ?? arr[arr.length - 1])
  }

  return [
    { name: 'Business Impression Desktop Search', data: pad(trendY.value.impressions, n) }, { name: 'Website Clicks', data: pad(trendY.value.websiteClicks, n) },
  ]
})


const trendOptions = ref({
  chart: {
    type: 'line',
    height: 280,
    background: 'transparent',
    foreColor: '#B0B0B0',

    toolbar: { show: false },
    zoom: { enabled: false },
    pan: { enabled: false },
    selection: { enabled: false },
    animations: { enabled: false },
    events: {
      beforeZoom: (e) => { if (e && e.preventDefault) e.preventDefault() },
      scrolled: () => { },
      selection: () => { },
      dataPointSelection: () => { },
      markerClick: () => { },
    },
  },

  grid: {
    borderColor: 'rgba(255,255,255,0.08)',
    strokeDashArray: 4,
    yaxis: { lines: { show: true } },
  },

  states: {
    normal: { filter: { type: 'none' } },
    hover: { filter: { type: 'none' } },
    active: { allowMultipleDataPointsSelection: false, filter: { type: 'none' } },
  },

  dataLabels: { enabled: false },
  colors: ['#214fb7', '#2bb0ff'],
  stroke: { curve: 'smooth', width: 3 },
  markers: { size: 0, hover: { size: 0 } },

  legend: {
    position: 'top',
    horizontalAlign: 'left',
    labels: { colors: '#E5E7EB' },
    markers: { radius: 12 },
  },

  tooltip: {
    shared: true,
    followCursor: true,
    intersect: false,
    x: { format: 'dd MMM yyyy' },
  },

  xaxis: {
    type: 'datetime',
    labels: { format: 'MMM dd', style: { colors: '#9CA3AF' } },
    axisBorder: { color: 'rgba(255,255,255,0.12)' },
    axisTicks: { color: 'rgba(255,255,255,0.12)' },
    crosshairs: { show: false },
    tooltip: { enabled: false },
  },

  yaxis: {
    labels: { style: { colors: '#9CA3AF' } },
  },
})


// automate gmb
const isAutomateGmb = ref(false)
const isAutomateModalOpen = ref(false)


const boolish = (v) =>
  v === true || v === 1 || v === '1' || String(v).toLowerCase() === 'true'


const automateGmbToggle = computed({
  get: () => isAutomateGmb.value,
  set: async (next) => {
    if (next === isAutomateGmb.value || isSavingAutomate.value) return
    if (next) {
      isAutomateModalOpen.value = true
    } else {
      await setAutomateGmb(false)
    }
  }
})

function closeAutomateModal() {
  isAutomateModalOpen.value = false
  isAutomateGmb.value = false
}

const isSavingAutomate = ref(false)

async function setAutomateGmb(next) {
  try {
    isSavingAutomate.value = true
    const payload = {
      user_id: authStore.user?.id,
      gmb_automate: String(!!next),
    }
    const response = await axios.post('/api/google/gmb-automate', payload, {
      headers: {
        Authorization: `Bearer ${authStore.token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
    })

    const serverVal = response?.data?.data?.gmb_automate
    const normalized = boolish(serverVal ?? next)
    isAutomateGmb.value = normalized
    authStore.updateGmbAutomateStatus(normalized)
    showNotification(`Automate GMB ${next ? 'enabled' : 'disabled'}`, 'success')
  } catch (err) {
    console.error('Automate GMB update failed:', err)
    isAutomateGmb.value = !next
    showNotification('Failed to update Automate GMB', 'error')
  } finally {
    isSavingAutomate.value = false
  }
}

async function confirmAutomateGmb() {
  await setAutomateGmb(true)
  isAutomateModalOpen.value = false
}

function cancelAutomateGmb() {
  isAutomateModalOpen.value = false
  isAutomateGmb.value = false
}





const trendOptionsBounded = computed(() => {
  const base = trendOptions.value
  return {
    ...base,
    xaxis: { ...(base.xaxis || {}), categories: dateTicks.value },
    noData: {
      text: isChartsLoading.value ? 'Loading…' : 'No data',
      align: 'center',
      verticalAlign: 'middle',
      style: { color: '#9CA3AF' },
    },
  }
})

function buildDateRangeUTC(startStr, endStr) {
  if (!startStr || !endStr) return []
  const s = new Date(startStr + 'T00:00:00Z')
  const e = new Date(endStr + 'T00:00:00Z')
  const from = s <= e ? s : e
  const to = s <= e ? e : s

  const out = []
  const cur = new Date(from)
  while (cur <= to) {
    out.push(new Date(cur))
    cur.setUTCDate(cur.getUTCDate() + 1)
  }
  return out
}

const dateTicks = computed(() => {
  const days = buildDateRangeUTC(effectiveStartISO.value, effectiveEndISO.value)
  return days.map(d => d.getTime())
})


// ================= historical trends data ==================//


//=================== gbp score ===========================//
// --- Gauge constants/helpers ---
const gaugeSize = 224
const gaugeStroke = 16
const gaugeCx = gaugeSize / 2
const gaugeCy = gaugeSize / 2
const gaugeRadius = computed(() => gaugeCx - gaugeStroke)

const gaugePathD = computed(() =>
  `M ${gaugeCx - gaugeRadius.value} ${gaugeCy} A ${gaugeRadius.value} ${gaugeRadius.value} 0 1 1 ${gaugeCx + gaugeRadius.value} ${gaugeCy}`
)

const gaugeDashValue = computed(() => {
  const v = Number(gbpOverviewData.stats.gbpScore) || 0
  return Math.max(0, Math.min(100, v))
})




const authStore = useAuthStore();
const uiStore = useUiStore();
const isSidebarOpen = computed(() => uiStore.isSidebarOpen)

// Responsive behavior for GBP data cards: when sidebar is open and width < 1100,
// switch container to flex-col stacking; otherwise use responsive grid.
const windowWidth = ref(typeof window !== 'undefined' ? window.innerWidth : 0)
const gbpCardsContainerClass = computed(() => {
  if (isSidebarOpen.value && windowWidth.value < 1100) {
    return 'w-full flex flex-col gap-2'
  }
  return 'w-full grid grid-cols-1  xl:grid-cols-2 gap-2'
})

console.log('isSidebarOpen:', isSidebarOpen.value)
watch(isSidebarOpen, (val) => {
  console.log('isSidebarOpen changed:', val)
})

const isTogglingGBP = ref(false)

const gbpToggle = computed({
  get: () => isGbpConnected.value,
  set: async (next) => {
    if (next === isGbpConnected.value || isTogglingGBP.value) return
    if (next) {
      openModal()
    } else {
      try {
        isTogglingGBP.value = true
        await disconnectGBP()
      } finally {
        isTogglingGBP.value = false
      }
    }
  }
})

const isGbpConnected = computed(() =>
  authStore.user?.gbp_connected === true || authStore.user?.gbp_connected === 1
);


const notification = reactive({
  show: false,
  message: "",
  type: "info",
})


const showNotification = (message, type = "info") => {
  notification.message = message
  notification.type = type
  notification.show = true
}

const closeNotification = () => {
  notification.show = false
}



const disconnectGBP = async () => {
  try {
    const response = await axios.delete(
      '/api/gbp/disconnect',
      {
        headers: {
          Authorization: `Bearer ${authStore.token}`,
          'Content-Type': 'application/json',
          Accept: 'application/json'
        }
      }
    )
    if (response?.data?.success) {
      authStore.updateGbpConnectedStatus(false)
      showNotification('GBP disconnected successfully', 'success')

      localStorage.removeItem('gbp_access_token');
      if (businessStore.clearGBPSelection) {
        businessStore.clearGBPSelection();
      } else {
        businessStore.clearCurrentBusiness();
        businessStore.clearAllBusinesses();
      }
      isGBPMenuOpen.value = false
      console.log('GBP disconnected successfully')
    } else {
      console.warn('GBP disconnect did not return success:', response?.data)
    }
  } catch (error) {
    console.error('Error disconnecting GBP:', error)
  }
}

//============================== gbp connection==========================//
const route = useRoute()
const showModal = ref(false);
function openModal() { showModal.value = true }
function closeModal() {
  showModal.value = false
}// Optional: if your modal expects v-model like in the other file
const projects = ref([]);


const fetchGBPAccessToken = async () => {
  if (!authStore.user?.gbp_connected) {
    console.log('GBP not connected, skipping token fetch');
    return;
  }
  try {
    const userId = authStore.user?.id;
    if (!userId) {
      console.error('User ID not found');
      return;
    }
    const response = await fetch(`/api/gbp/get-access/${userId}`, {
      method: 'GET',
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`,
        'Content-Type': 'application/json'
      }
    });
    if (!response.ok) throw new Error(`Failed to fetch GBP access token: ${response.statusText}`);
    const data = await response.json();

    const accessToken = data?.access_token;
    localStorage.setItem('gbp_access_token', accessToken);

    const rawLocationId = data?.location_id;
    const accountId = data?.account_id;
    if (!accessToken || !rawLocationId) {
      console.error('Missing access_token or location_id in response:', data);
      return;
    }

    const locationId = rawLocationId
    const accountIdNorm = accountId


    const readMask = [
      'name', 'languageCode', 'storeCode', 'title', 'phoneNumbers', 'categories',
      'storefrontAddress', 'websiteUri', 'regularHours', 'specialHours', 'serviceArea',
      'labels', 'adWordsLocationExtensions', 'latlng', 'openInfo', 'metadata', 'profile',
      'relationshipData', 'moreHours', 'serviceItems'
    ].join(',');

    const url = `https://mybusinessbusinessinformation.googleapis.com/v1/${locationId}?readMask=${encodeURIComponent(readMask)}`;
    const locRes = await fetch(url, {
      headers: { Authorization: `Bearer ${accessToken}`, 'Content-Type': 'application/json' }
    });
    if (!locRes.ok) throw new Error(`GBP location fetch failed: HTTP ${locRes.status}`);
    const locationPayload = await locRes.json();

    const enriched = {
      ...locationPayload,
      _gbpAccountId: accountIdNorm || null,
      _gbpAccountName: null,
      _gbpAccount: accountIdNorm ? { name: accountIdNorm, accountName: null } : null,
    };

    businessStore.addBusinesses([enriched]);
  } catch (error) {
    console.error('Error in fetchGBPAccessToken flow:', error);
  }
};

// ================= remove filters====================//
const hasDateFilters = computed(() => !!startDate.value || !!endDate.value)

function resetDateFilters() {
  startDate.value = ''
  endDate.value = ''
}



const totalKeywords = computed(() => {
  return heatmapRows.value.length
})

const averageRank = computed(() => {
  if (heatmapRows.value.length === 0) return '0'

  const validRanks = heatmapRows.value
    .filter(row => row.avgRank !== null && row.avgRank !== undefined)

  if (validRanks.length === 0) return 'NR'

  const sum = validRanks.reduce((acc, row) => acc + row.avgRank, 0)
  const avg = sum / validRanks.length

  if (avg === 0) return '0'

  return avg.toFixed(1)
})

// 🔥 Heatmap state
const heatmapRows = ref([])
const isHeatmapLoading = ref(false)

const fetchHeatmapKeywords = async () => {
  if (!isGbpConnected.value) return;
  try {
    const profileId = authStore?.user?.profile_id
    if (!profileId) return
    isHeatmapLoading.value = true
    const { data } = await axios.get(`/api/seo-heatmap/profile/${profileId}/keywords`, {
      headers: {
        Authorization: `Bearer ${authStore.token}`,
        Accept: 'application/json'
      }
    })
    if (data?.success && Array.isArray(data?.data)) {
      // normalize into rows the HeatMap component expects
      heatmapRows.value = data.data.map(item => {
        const run = item?.run_data || {}
        const summary = run?.summary || {}
        return {
          id: item.id,
          keyword: item.keyword,
          avgRank: summary?.avg_rank ?? null,
          lastUpdate: run?.end_date || run?.start_date || null,
          status: run?.status || 'unknown',
          gridSize: item?.grid_size || '3x3',
          points: Array.isArray(run?.grid_points) ? run.grid_points : [],
        }
      })
    } else {
      heatmapRows.value = []
    }
  } catch (e) {
    console.error('fetchHeatmapKeywords error:', e)
    heatmapRows.value = []
  } finally {
    isHeatmapLoading.value = false
  }
}


const searchQuery = ref("");
const showResults = ref(false);
const router = useRouter()
const businessStore = useBusinessStore()
const isLoadingStats = ref(false);
const isGbpScoreLoading = ref(false)
const isMetricsLoading = ref(false)
const isLoadingGBPData = ref(false)
const isChartsLoading = ref(false)


function ymdToUTCms(d) {
  if (!d) return null
  return Date.UTC(d.year, (d.month ?? 1) - 1, d.day ?? 1)
}


function extractMetricSeries(dailyMetricTimeSeries, metricName, ticksMs) {
  const series = dailyMetricTimeSeries?.find(m => m.dailyMetric === metricName)
  const map = new Map()

  if (series?.timeSeries?.datedValues?.length) {
    for (const dv of series.timeSeries.datedValues) {
      const t = ymdToUTCms(dv.date)
      map.set(t, Number(dv.value ?? 0))
    }
  }

  return ticksMs.map(ms => map.get(ms) ?? 0)
}



const metricsCounts = reactive({
  totalImpressions: 0,
  websiteClicks: 0,
  callClicks: 0,
  directionRequests: 0,

  desktopSearch: 0,
  mobileSearch: 0,
  desktopMaps: 0,
  mobileMaps: 0,
})


function computeTotalsFromCounts(counts = {}) {
  const dSearch = Number(counts.BUSINESS_IMPRESSIONS_DESKTOP_SEARCH || 0)
  const mSearch = Number(counts.BUSINESS_IMPRESSIONS_MOBILE_SEARCH || 0)
  const dMaps = Number(counts.BUSINESS_IMPRESSIONS_DESKTOP_MAPS || 0)
  const mMaps = Number(counts.BUSINESS_IMPRESSIONS_MOBILE_MAPS || 0)

  metricsCounts.desktopSearch = dSearch
  metricsCounts.mobileSearch = mSearch
  metricsCounts.desktopMaps = dMaps
  metricsCounts.mobileMaps = mMaps

  metricsCounts.websiteClicks = Number(counts.WEBSITE_CLICKS || 0)
  metricsCounts.callClicks = Number(counts.CALL_CLICKS || 0)
  metricsCounts.directionRequests = Number(counts.BUSINESS_DIRECTION_REQUESTS || 0)
  metricsCounts.totalImpressions = dSearch + mSearch + dMaps + mMaps
}


const firstBusiness = computed(() => {
  if (businessStore.businesses.length > 0) return businessStore.businesses[0]
  return {}
})

const pageHeader = reactive({
  business: {
    name: authStore.user.business_name,
    verified: false
  }
})


const headerTitle = computed(() => firstBusiness.value?.title || pageHeader.business.name)
const headerAddress = computed(() => formatBusinessAddress(firstBusiness.value))
const headerVerified = computed(() => {
  const fb = firstBusiness.value || {}
  const metaStatus = fb?.metadata?.verification?.status
  if (metaStatus) return metaStatus === 'VERIFIED'
  if (typeof fb?.verified === 'boolean') return fb.verified
  return pageHeader.business.verified
})

function formatBusinessAddress(business) {
  if (!business || !business.storefrontAddress) return authStore?.user.business_address
  const addr = business.storefrontAddress
  const parts = []
  if (addr.addressLines && addr.addressLines.length > 0) parts.push(...addr.addressLines)
  if (addr.locality) parts.push(addr.locality)
  if (addr.administrativeArea) parts.push(addr.administrativeArea)
  if (addr.postalCode) parts.push(addr.postalCode)
  if (addr.regionCode) parts.push(addr.regionCode)
  return parts.length > 0 ? parts.join(', ') : '---'
}

async function fetchOverViewData() {
  if (!isGbpConnected.value) return;
  try {
    isLoadingStats.value = true;
    const fb = firstBusiness.value || {}
    const accountId = fb._gbpAccountId
    const locationId = fb.name

    const token = localStorage.getItem('token')

    const res = await fetch(`/api/google/${accountId}/${locationId}/stats`, {
      headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token}`, }
    })
    if (!res.ok) {
      const t = await res.text()
      throw new Error(t || `HTTP ${res.status}`)
    }

    const { success, data } = await res.json()
    if (!success || !data) throw new Error('Invalid stats response')

    gbpOverviewData.stats.rating = Math.round(((data.average_rating ?? 0) + Number.EPSILON) * 10) / 10
    gbpOverviewData.stats.reviews = data.total_reviews ?? 0
    gbpOverviewData.stats.posts = data.total_posts ?? 0
    gbpOverviewData.stats.qas = data.total_questions ?? 0
    gbpOverviewData.stats.gbpScore = data.gbp_score ?? 0
  } catch (e) {
    console.error('fetchOverViewData error:', e)
  } finally {
    isLoadingStats.value = false;
    isGbpScoreLoading.value = false
  }
}

watch(firstBusiness, (biz) => {
  if (isGbpConnected.value && biz && biz._gbpAccountId && biz.name) {
    isGbpScoreLoading.value = true
    fetchOverViewData()
    fetchGBPDetails()
    fetchHeatmapKeywords()
    fetchBusinessMetrics()
  }
}, { immediate: true })

async function refreshAllBusinessData() {
  if (!isGbpConnected.value || !firstBusiness.value?.name) return

  try {
    isGbpScoreLoading.value = true
    isLoadingStats.value = true
    isHeatmapLoading.value = true
    isMetricsLoading.value = true
    isChartsLoading.value = true

    await Promise.all([
      fetchOverViewData(),
      fetchGBPDetails(),
      fetchHeatmapKeywords(),
      fetchBusinessMetrics()
    ])
  } catch (error) {
    console.error('Error refreshing business data:', error)
  }
}

// function onSearchInput() {
//   showResults.value = searchQuery.value.length >= 3;
// }


const gbpOverviewData = reactive({
  name: "",
  verified: false,
  address: "",
  description: "",
  stats: {
    gbpScore: 0,
    rating: '',
    reviews: '--',
    posts: '--',
    qas: '--',
  },
  details: {
    keywords: 0,
    citations: 0,
    unanswered: 0,
    postsScheduled: 0,
    qasScheduled: 0
  },
  actions: {
    exportReport: false,
  },
  dataLock: false,
  map: {
    location: "",
    googleMapEmbed: false
  },
  projectTile: {
    name: "",
    url: "",
    logo: "",
  },
  tasks: [],
  aiAutomationSchedule: {
    checked: {
      posts: false,
      replies: false,
      qas: false
    },
    scheduledDays: [],
    selectedDate: new Date()
  },
  googleBusinessInfo: {
    media: [],
    name: "",
    description: "",
    category: "",
    services: [],
    attributes: null,
    address: null,
    openingDate: null,
    openHours: {},
    specialHours: null,
    bookingLink: null,
    websiteURL: null,
    phoneNumber: "",
    socialLinks: {
      instagram: null,
      youtube: null,
      linkedin: null,
      facebook: null,
      twitter: null,
      tiktok: null,
      pinterest: null
    },
    actions: {
      refreshOptimizationTips: {
        lastRefreshedAt: null,
        tooltip: "Last refreshed",
      },
      pullLatestData: {
        lastPulledAt: null,
        tooltip: "Last pulled",
      },
      deployAllChanges: {
        deployPendingChanges: [],
      }
    }
  },
});


const gbpApiData = ref(null)

async function fetchGBPDetails() {
  if (!isGbpConnected.value) return;
  try {
    isLoadingGBPData.value = true
    const token = localStorage.getItem('gbp_access_token')
    if (!token) {
      console.error('No GBP access token found')
      return
    }

    const fb = firstBusiness.value || {}
    const locationId = fb.name?.split('/')[1]
    if (!locationId) {
      console.error('No valid location ID found')
      return
    }

    const url = `https://mybusinessbusinessinformation.googleapis.com/v1/locations/${locationId}?readMask=name,phoneNumbers,profile,regularHours,relationshipData,serviceArea,serviceItems,storeCode,storefrontAddress,title,websiteUri,metadata,openInfo,latlng,adWordsLocationExtensions,labels,languageCode`

    const response = await fetch(url, {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      }
    })
    console.log("the response",response)

    if (!response.ok) {
      throw new Error(`HTTP ${response.status}`)
    }

    const data = await response.json()
    gbpApiData.value = data

    // Update gbpOverviewData with fetched data
    if (data.title) {
      gbpOverviewData.name = data.title
    }
    if (data.profile?.description) {
      gbpOverviewData.description = data.profile.description
    }


  } catch (error) {
    console.error('Failed to fetch GBP details:', error)
  } finally {
    isLoadingGBPData.value = false
  }
}

// Helper function to format hours
const formatHours = (time) => {
  const hRaw = time?.hours
  const mRaw = time?.minutes

  const hasH = Number.isFinite(hRaw)
  const hasM = Number.isFinite(mRaw)

  // null / undefined / {} => show zero
  if (!hasH && !hasM) return '00:00'

  let h = hasH ? hRaw : 0
  let m = hasM ? mRaw : 0

  // ✅ normalize Google's 24:00 to 00:00
  if (h === 24 && m === 0) h = 0

  return `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`
}

// Helper function to get today's hours
const getTodayHours = () => {
  if (!gbpApiData?.value?.regularHours?.periods) return 'Closed'

  const days = ['SUNDAY', 'MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY']
  const today = days[new Date().getDay()]

  const todayPeriod = gbpApiData?.value.regularHours.periods.find(p => p.openDay === today)

  if (!todayPeriod) return 'Closed'

  return `${formatHours(todayPeriod.openTime)} - ${formatHours(todayPeriod.closeTime)}`
}

// function onUpdateTask(updatedTask) {
//   gbpOverviewData.tasks = gbpOverviewData.tasks.map(task =>
//     task.label === updatedTask.label ? { ...task, ...updatedTask } : task
//   )
// }
// const switchCheckColor = "bg-green-500"
// const switchUnCheckColor = "bg-red-500"
// watch(() => gbpOverviewData.dataLock, (val) => {
//   //cal api
// })
// watch(() => gbpOverviewData.aiAutomationSchedule, (val) => {
//   //
// }, { deep: true })

const isExportModal = ref(false)
const changeExportModal = (val) => {
  isExportModal.value = val
}
const generateReport = (range) => {
  console.log("range ", range);
}
const pendingTasks = computed(() => gbpOverviewData.tasks.filter(task => task.completedOn == null))
console.log("pendingTasks ", pendingTasks.value);

const openReviews = () => {
  router.push('/dashboard/gbp-galactic/reviews')
}

const openPosts = () => {
  router.push('/dashboard/gbp-galactic/posts')
}

const openQA = () => {
  router.push('/dashboard/gbp-galactic/QAs')
}


const websiteUri = computed(() => {
  const raw = gbpApiData.value?.websiteUri?.trim()
  if (!raw) return null
  return /^https?:\/\//i.test(raw) ? raw : `https://${raw}`
})


// Pretty labels for days
const DAY_LABEL = {
  MONDAY: 'Monday',
  TUESDAY: 'Tuesday',
  WEDNESDAY: 'Wednesday',
  THURSDAY: 'Thursday',
  FRIDAY: 'Friday',
  SATURDAY: 'Saturday',
  SUNDAY: 'Sunday',
}

// Always build a 7-row schedule in Monday→Sunday order
const orderedHours = computed(() => {
  const periods = gbpApiData.value?.regularHours?.periods ?? []
  const byDay = {}
  for (const p of periods) byDay[p.openDay] = p

  const order = ['MONDAY', 'TUESDAY', 'WEDNESDAY', 'THURSDAY', 'FRIDAY', 'SATURDAY', 'SUNDAY']
  return order.map(day => {
    const p = byDay[day]
    return {
      dayLabel: DAY_LABEL[day],
      display: p ? `${formatHours(p.openTime)} - ${formatHours(p.closeTime)}` : 'Closed',
    }
  })


})

// ---------- Google Platform & Devices (Donut) ----------
const formatNum = (n) => (Number(n) || 0).toLocaleString();

const platformBreakdown = computed(() => ([
  {
    label: 'Google Search - Desktop',
    key: 'desktopSearch',
    color: '#6D4AFF',
    value: Number(metricsCounts.desktopSearch || 0),
  },
  {
    label: 'Google Maps - Desktop',
    key: 'desktopMaps',
    color: '#22C55E',
    value: Number(metricsCounts.desktopMaps || 0),
  },
  {
    label: 'Google Maps - Mobile',
    key: 'mobileMaps',
    color: '#EF4444',
    value: Number(metricsCounts.mobileMaps || 0),
  },
  {
    label: 'Google Search - Mobile',
    key: 'mobileSearch',
    color: '#F59E0B',
    value: Number(metricsCounts.mobileSearch || 0),
  },
]));

const totalViews = computed(() => Number(metricsCounts.totalImpressions || 0));

const donutSeries = computed(() => platformBreakdown.value.map(i => i.value));

const donutOptions = computed(() => ({
  chart: {
    type: 'donut',
    background: 'transparent',
    toolbar: { show: false },
    animations: { enabled: false },
  },
  labels: platformBreakdown.value.map(i => i.label),
  colors: platformBreakdown.value.map(i => i.color),
  legend: { show: false },
  dataLabels: { enabled: false },
  stroke: { width: 0 },
  plotOptions: {
    pie: {
      donut: { size: '72%', labels: { show: false } },
      expandOnClick: false,
    },
  },
  tooltip: {
    theme: 'dark',
    y: {
      formatter: (val) => formatNum(val),
      title: { formatter: () => '' },
    },
  },
}));

const percentOfTotal = (val) => {
  const t = totalViews.value || 0;
  if (!t) return '0%';
  return `${Math.round((val / t) * 100)}%`;
};



// ===== Google Business Metrics  ====== //

async function fetchBusinessMetrics() {
  if (!isGbpConnected.value) return

  const fb = firstBusiness.value || {}
  const rawName = fb?.name || ''
  const locationId = rawName.includes('/') ? rawName.split('/')[1] : rawName
  if (!locationId) return

  try {
    isMetricsLoading.value = true
    isChartsLoading.value = true

    const payload = {
      user_id: authStore.user?.id,
      location_id: locationId,
      start_date: effectiveStartISO.value,
      end_date: effectiveEndISO.value
    }

    const res = await fetch('/api/google/business/metrics', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Authorization: `Bearer ${authStore.token}`,
      },
      body: JSON.stringify(payload)
    })

    const json = await res.json()
    computeTotalsFromCounts(json?.counts || {})

    const dailyMetricTimeSeries =
      json?.data?.multiDailyMetricTimeSeries?.[0]?.dailyMetricTimeSeries ?? []
    const ticks = dateTicks.value

    trendY.value.impressions = extractMetricSeries(
      dailyMetricTimeSeries,
      'BUSINESS_IMPRESSIONS_DESKTOP_SEARCH',
      ticks
    ).map((v, i) =>
      v + extractMetricSeries(dailyMetricTimeSeries, 'BUSINESS_IMPRESSIONS_MOBILE_SEARCH', ticks)[i]
      + extractMetricSeries(dailyMetricTimeSeries, 'BUSINESS_IMPRESSIONS_DESKTOP_MAPS', ticks)[i]
      + extractMetricSeries(dailyMetricTimeSeries, 'BUSINESS_IMPRESSIONS_MOBILE_MAPS', ticks)[i]
    )

    trendY.value.websiteClicks = extractMetricSeries(
      dailyMetricTimeSeries,
      'WEBSITE_CLICKS',
      ticks
    )

    trendY.value.callClicks = extractMetricSeries(
      dailyMetricTimeSeries,
      'CALL_CLICKS',
      ticks
    )

    trendY.value.directionRequests = extractMetricSeries(
      dailyMetricTimeSeries,
      'BUSINESS_DIRECTION_REQUESTS',
      ticks
    )


  } catch (err) {
    trendY.value.impressions = []
    trendY.value.clicks = []
    trendY.value.directionRequests = []
    console.error('❌ metrics error', err)
  } finally {
    isMetricsLoading.value = false
    isChartsLoading.value = false
  }
}


watch([startDate, endDate], ([s, e], [ps, pe]) => {
  if (s && e && e !== pe) {
    fetchBusinessMetrics()
  }
})



const featuresAfterConnect = [
  'GBP Score & Performance Metrics',
  'Create & Schedule Posts',
  'Manage Customer Reviews & Replies',
  'Answer Questions & Moderate Q&As',
  'Local SEO Heatmap Analysis',
  'Business Working Hours',
  'KML File Generation & Export',
  'Historical Trends & Analytics',
  'Business Information Management',
  'Operating Hours & Service Areas',
  'Photo & Media Library Access',
  'Automated Response Templates',
  'Competitor Ranking Insights'
]

// watch(
//   () => authStore.user?.gbp_automate,
//   (val) => { isAutomateGmb.value = boolish(val) },
//   { immediate: false }
// )


onMounted(() => {
  businessStore.loadFromCache()
  if (firstBusiness.value?.name) {
    refreshAllBusinessData()
  }


  isAutomateGmb.value = boolish(authStore.user?.gbp_automate)

  // Handle GBP auth errors from redirect (?error=insufficient_permissions)
  const err = typeof route.query?.error === 'string' ? route.query.error.toLowerCase() : ''
  if (err && err.includes('insufficient_permissions')) {

    showNotification('Insufficient permissions to access google business profile. Please connect again.', 'error')
    const newQuery = { ...route.query }
    delete newQuery.error
    if (Object.keys(newQuery).length === 0) {
      router.replace({ path: route.path })
    } else {
      router.replace({ path: route.path, query: newQuery })
    }
    return
  }

  fetchGBPAccessToken();

  if (route.query.gbp === 'connected') {
    fetchGBPAccessToken();

    if (authStore.updateGbpConnectedStatus) {
      authStore.updateGbpConnectedStatus(true);
    }

    openModal();
    const newQuery = { ...route.query };
    delete newQuery.gbp;
    if (Object.keys(newQuery).length === 0) {
      router.push({ path: route.path });
    } else {
      router.push({ path: route.path, query: newQuery });
    }
  }


  function boolish(v) {
    return v === true || v === 1 || v === '1' || String(v).toLowerCase() === 'true'
  }

});

// Track viewport width for GBP cards container
function onResize() { windowWidth.value = window.innerWidth }
onMounted(() => window.addEventListener('resize', onResize))
onUnmounted(() => window.removeEventListener('resize', onResize))
</script>

<template>
  <OverlappingContentWrapper header-bg="bg-[#0B0B1F]" content-bg="bg-[#0B0B1F]" padding-bottom="pb-40">

    <template v-if="!isGbpConnected" #header>
      <div class="relative overflow-hidden rounded-2xl border-1 border-[#2A2B4A] bg-[#131327] p-8 shadow-2xl">
        <!-- Background decoration -->

        <div class="relative flex flex-col items-start justify-between gap-6">
          <div class="flex-1 flex items-start justify-between w-full">
            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between w-full gap-6">
              <!-- Icon and heading -->
              <div class="flex items-center gap-3 mb-3">
                <div class="p-2 bg-[#2d6cca]/10 rounded-lg">
                  <svg class="w-6 h-6 text-[#2d6cca]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                  </svg>
                </div>
                <h2 class="text-white text-2xl font-bold">Connect your Google Business Profile</h2>
              </div>
              <!-- CTA Button -->
              <div class="shrink-0  -gap-2">
                <button
                  class="group relative inline-flex items-center gap-2.5 px-7 py-3.5 bg-gradient-to-r from-[#2d6cca] to-[#2563eb] text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200"
                  @click="openModal">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M13 10V3L4 14h7v7l9-11h-7z" />
                  </svg>
                  <span>Connect Google Business</span>
                  <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                  </svg>
                </button>
              </div>

            </div>
          </div>

          <p class="text-[#A8A9C0] text-base leading-relaxed mb-6 max-w-2xl">
            Unlock powerful insights and management tools by connecting your GBP account. Get real-time analytics,
            manage reviews, and optimize your online presence.
          </p>
          <!-- Features grid -->
          <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3 w-full">
            <div v-for="item in featuresAfterConnect" :key="item"
              class="flex items-start gap-3 p-3 rounded-lg bg-white/[0.02] border-1 border-white/[0.05] hover:bg-white/[0.04] transition-colors">
              <div class="mt-0.5 p-1 bg-[#8B5CF6]/10 rounded">
                <svg class="w-4 h-4 text-[#8B5CF6]" viewBox="0 0 24 24" fill="none">
                  <path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
              </div>
              <span class="text-[#E5E6F0] text-sm font-medium mt-0.5">{{ item }}</span>
            </div>
          </div>


        </div>


      </div>
    </template>
    <!-- Header Section -->
    <template v-else #header>
      <!-- 🔔 Connection banner -->
      <div v-if="!isGbpConnected"
        class="mb-4 rounded-lg border border-yellow-300 bg-yellow-50 text-yellow-900 px-4 py-3 flex items-center justify-between">
        <div class="text-sm ">
          You need to connect your Google Business Profile to see data here.
        </div>
      </div>
      <!-- Match Overview header style -->
      <div class="flex flex-col xl:flex-row justify-between items-start xl:items-center gap-3">

        <div class="flex-1">
          <!-- <GoogleMapLink :address="headerAddress" /> -->
          <TitleWithStatus :is-verified="headerVerified" :title="headerTitle" />
          <div class="text-[#B0B0B0] text-base mt-2">
            {{ headerAddress }}
          </div>
        </div>

        <div class="flex-1 flex items-center justify-end gap-2 lg:gap-4">
          <!-- GBP connection toggle -->
          <div class="flex items-center gap-2 p-3 rounded-[14px] bg-[#151533]">
            <ToggleSwitch v-model="gbpToggle" :size="18" :check-color="'bg-purple-600'" :un-check-color="'bg-gray-500'"
              :disabled="isTogglingGBP" />
            <span class="text-[15.38px] font-medium" :class="gbpToggle ? 'text-white' : 'text-gray-300'">
              {{ gbpToggle ? 'GBP is Connected' : 'GBP is Disconnected' }}
            </span>

            <!-- tiny spinner while we disconnect -->
            <svg v-if="isTogglingGBP" class="animate-spin h-4 w-4 text-white ml-1" viewBox="0 0 24 24" fill="none">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
            </svg>
          </div>

          <!-- Automate GMB toggle -->
          <div class="flex items-center gap-2 p-3 rounded-[14px] bg-[#151533]">
            <ToggleSwitch v-model="automateGmbToggle" :size="18" :check-color="'bg-purple-600'"
              :un-check-color="'bg-gray-500'" />
            <span class="text-[15.38px] font-medium" :class="isAutomateGmb ? 'text-white' : 'text-gray-300'">
              Automate GMB
            </span>
          </div>

          <button v-if="isGbpConnected"
            class="flex items-center gap-2 px-6 py-[14px] bg-[#2d6cca] text-white rounded-[14px] shadow transition hover:bg-[#2563eb] focus:outline-none text-[15.38px] font-medium"
            @click="openModal">
            Select Business
          </button>
        </div>
      </div>

      <!-- Metrics Row -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2">


        <div class="bg-[#131327] rounded-[20px] h-[160px] px-8 py-4 flex flex-col justify-between lg:col-span-2">
          <span class="text-[#a3a4a4] text-[16px] font-medium">GBP Score</span>

          <div class="flex items-center">
            <div v-if="isGbpScoreLoading" class="h-[38px] flex items-center">
              <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
              </svg>
            </div>
            <button v-else class="text-white font-semibold leading-none tracking-tight text-[34px]" @click="openPosts">
              {{ gbpOverviewData.stats.gbpScore }}
            </button>
          </div>
        </div>


        <!-- Average Rank -->
        <div class="bg-[#131327] rounded-[20px] h-[160px] px-8 py-4 flex flex-col justify-between lg:col-span-2">
          <span class="text-[#a3a4a4] text-[16px] font-medium">Average Rank</span>

          <div class="flex items-center">
            <span v-if="isHeatmapLoading" class="animate-spin h-5 w-5">
              <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
              </svg>
            </span>

            <span v-else class="text-white font-semibold leading-none tracking-tight text-[34px]"> <!-- big 70 -->
              {{ averageRank }}
            </span>
          </div>

          <div class="text-white text-[13px] font-medium">
            <span class="text-[#ABABAB]">Keywords:</span>
            <span class="underline text-[#EDEDED] cursor-pointer">{{ totalKeywords }}</span>
          </div>
        </div>

        <!-- Average Rank -->
        <!-- <div class="flex flex-col items-start min-w-[105px] md:min-w-[120px]">
          <span class="text-[#a3a4a4] text-sm mb-1 font-medium">Average Rank</span>
          <div class="flex items-center gap-2 mb-1 text-[20px] md:text-[18px] font-semibold text-white cursor-pointer">
            <Button v-if="gbpOverviewData.details.keywords <= 0"
              class="text-white bg-[#3176D3] py-1 px-2 rounded-lg text-[20px] md:text-[18px]">
              Add
            </Button>
            <span
              v-else-if="gbpOverviewData.stats.avgRank == undefined || gbpOverviewData.stats.avgRank == null || gbpOverviewData.stats.avgRank == 'NR'"
              class="py-1 px-2  rounded-lg flex items-center justify-center gap-1 text-red-500">
              <StatusDot color="red" bg-color="bg-red-50" :size="15" />{{ "NR" }}
            </span>
            <span v-else class="bg-green-50 py-1 px-2 rounded-lg flex items-center justify-center gap-1">
              <StatusDot color="green" bg-color="bg-green-50" :size="15" />{{ gbpOverviewData.stats.avgRank }}
            </span>
            <BaseHoverTooltip>
              <template #activator>
                <RefreshIcon size="15" />
              </template>
<template #content>
                Refresh
              </template>
</BaseHoverTooltip>
</div>
<div class="text-white text-xs font-medium underline">
  Keywords:
  <span class="text-[#3176D3] cursor-pointer">{{
    gbpOverviewData.details.keywords
    }}</span>
</div>
</div> -->
        <!-- Citation Score -->
        <!-- <div class="flex flex-col gap-1 items-start min-w-[85px] md:min-w-[110px]">
          <span class="text-[#a3a4a4] text-sm font-medium">Citation Score</span>
          <div class="flex items-center gap-2">
            <CircularProgress :score="gbpOverviewData.stats.citationScore" score-color="#e75b63" background-color="#eee"
              :stroke-width="4" :size="23" />
            <span class="text-xl font-semibold text-white cursor-pointer">{{ gbpOverviewData.stats.citationScore
            }}</span>
          </div>
          <div class="text-white text-xs font-medium underline">
            Citations:
            <span class="text-blue-700 cursor-pointer">{{
              gbpOverviewData.details.citations
            }}</span>
          </div>
        </div> -->
        <!-- Rating -->
        <div class="bg-[#131327] rounded-[20px] h-[160px] px-8 py-4 flex flex-col justify-between lg:col-span-2">
          <span class="text-[#a3a4a4] text-[16px] font-medium">Average Rating</span>

          <span class="text-white font-semibold leading-none tracking-tight text-[34px]">
            {{ gbpOverviewData.stats.rating }}
          </span>
          <div class="flex flex-col gap-2">
            <div v-if="isLoadingStats" class="h-[38px] flex items-center">
              <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
              </svg>
            </div>
            <div v-else class="flex flex-col">

              <StarRatingDisplay :rating="gbpOverviewData.stats.rating" />
            </div>
          </div>
        </div>
        <!-- Total Reviews -->
        <div class="bg-[#131327] rounded-[20px] h-[160px] px-8 py-4 flex flex-col justify-between lg:col-span-2">
          <span class="text-[#a3a4a4] text-[16px] font-medium">Total Reviews</span>

          <div class="flex items-center">
            <div v-if="isLoadingStats" class="h-[38px] flex items-center">
              <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
              </svg>
            </div>
            <button v-else class="text-white font-semibold leading-none tracking-tight text-[34px]"
              @click="openReviews">
              {{ gbpOverviewData.stats.reviews }}
            </button>
          </div>
        </div>
        <!-- Total Posts -->
        <div class="bg-[#131327] rounded-[20px] h-[160px] px-8 py-4 flex flex-col justify-between lg:col-span-2">
          <span class="text-[#a3a4a4] text-[16px] font-medium">Total Posts</span>

          <div class="flex items-center">
            <div v-if="isLoadingStats" class="h-[38px] flex items-center">
              <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
              </svg>
            </div>
            <button v-else class="text-white font-semibold leading-none tracking-tight text-[34px]" @click="openPosts">
              {{ gbpOverviewData.stats.posts }}
            </button>
          </div>
        </div>

        <!-- Total QAs -->
        <div class="bg-[#131327] rounded-[20px] h-[160px] px-8 py-4 flex flex-col justify-between lg:col-span-2">
          <span class="text-[#a3a4a4] text-[16px] font-medium">Total QAs</span>

          <div class="flex items-center">
            <div v-if="isLoadingStats" class="h-[38px] flex items-center">
              <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
              </svg>
            </div>
            <button v-else class="text-white font-semibold leading-none tracking-tight text-[34px]" @click="openQA">
              {{ gbpOverviewData.stats.qas }}
            </button>
          </div>
        </div>

        <!-- ===== Row 2 ===== -->

        <!-- LEFT: Google Platform & Devices (big) -->
        <div class="lg:col-span-8 bg-[#131327] rounded-[20px] px-6 py-4 h-fit">
          <div class="flex items-center justify-between">
            <div class="text-white text-[20px] font-semibold mb-3">
              Google Platform &amp; Devices
            </div>

            <div v-if="isMetricsLoading" class="h-[38px]">
              <svg class="animate-spin h-5 w-5 text-white" viewBox="0 0 24 24" fill="none">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.37 0 0 5.37 0 12h4z" />
              </svg>
            </div>
          </div>

          <!-- apna chart/legend/total views yahan render karo -->
          <div class="platform-layout rounded-[14px] border-1 border-[#252539CC] p-2 flex items-stretch gap-6">
            <div
              class="total-views flex flex-col justify-between w-full h-[230px] max-w-[270px] rounded-[10px] bg-[#17172B] px-4 py-3">
              <span class="text-[#B0B0B0] text-[16px]">Total Views</span>
              <div v-if="isMetricsLoading" class="h-[38px] flex items-end justify-end ">
                <svg class="animate-spin h-5 w-5 text-white" viewBox="0 0 24 24" fill="none">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.37 0 0 5.37 0 12h4z" />
                </svg>
              </div>
              <div v-else class="text-[#FFFFFF] font-semibold leading-none tracking-tight text-[56px] text-right">
                {{ formatNum(totalViews) }}
              </div>
            </div>

            <!-- MIDDLE: Legend -->
            <div class="legend-container flex-1 grid grid-cols-1 lg:grid-cols-1 xl:grid-cols-2 gap-y-6 self-end py-3">
              <div v-for="item in platformBreakdown" :key="item.key" class="flex flex-col gap-1">
                <div class="flex items-center gap-2 text-white">
                  <span class="inline-block w-2.5 h-2.5 rounded-full" :style="{ backgroundColor: item.color }"></span>
                  <span class="text-[12px]">{{ item.label }}</span>
                </div>

                <div class="text-[12px] text-white/70 mt-1 ml-5">
                  {{ formatNum(item.value) }} <span class="text-white/50">({{ percentOfTotal(item.value) }})</span>
                </div>
              </div>
            </div>

            <!-- RIGHT: Donut -->
            <div class="donut-holder flex items-end justify-end">
              <div v-if="isMetricsLoading" class="h-[38px] flex items-center">
                <svg class="animate-spin h-5 w-5 text-white" viewBox="0 0 24 24" fill="none">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.37 0 0 5.37 0 12h4z" />
                </svg>
              </div>
              <div v-else id="platformDonutMount">
                <VueApexCharts :options="donutOptions" :series="donutSeries" type="donut" height="186" width="186" />
              </div>
            </div>
          </div>
        </div>

        <!-- RIGHT: 4 small cards (same size as row-1) -->
        <div class="lg:col-span-4 grid grid-cols-1 md:grid-cols-2  gap-2">
          <!-- Total Impressions -->
          <div class="bg-[#131327] rounded-[20px] h-[160px] px-8 py-4 flex flex-col justify-between">
            <span class="text-[#a3a4a4] text-[16px] font-medium">Total Impressions</span>
            <div class="flex items-center">
              <div v-if="isMetricsLoading" class="h-[38px] flex items-center">
                <svg class="animate-spin h-5 w-5 text-white" viewBox="0 0 24 24" fill="none">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.37 0 0 5.37 0 12h4z" />
                </svg>
              </div>
              <span v-else class="text-white font-semibold leading-none tracking-tight text-[34px]">
                {{ metricsCounts.totalImpressions }}
              </span>
            </div>
          </div>

          <!-- Total Website Clicks -->
          <div class="bg-[#131327] rounded-[20px] h-[160px] px-8 py-4 flex flex-col justify-between">
            <span class="text-[#a3a4a4] text-[16px] font-medium">Total Clicks</span>
            <div class="flex items-center">
              <div v-if="isMetricsLoading" class="h-[38px] flex items-center">
                <svg class="animate-spin h-5 w-5 text-white" viewBox="0 0 24 24" fill="none">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.37 0 0 5.37 0 12h4z" />
                </svg>
              </div>
              <span v-else class="text-white font-semibold leading-none tracking-tight text-[34px]">
                {{ metricsCounts.websiteClicks }}
              </span>
            </div>
          </div>

          <!-- Total Call Clicks -->
          <div class="bg-[#131327] rounded-[20px] h-[160px] px-8 py-4 flex flex-col justify-between">
            <span class="text-[#a3a4a4] text-[16px] font-medium">Total Call Clicks</span>
            <div class="flex items-center">
              <div v-if="isMetricsLoading" class="h-[38px] flex items-center">
                <svg class="animate-spin h-5 w-5 text-white" viewBox="0 0 24 24" fill="none">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.37 0 0 5.37 0 12h4z" />
                </svg>
              </div>
              <span v-else class="text-white font-semibold leading-none tracking-tight text-[34px]">
                {{ metricsCounts.callClicks }}
              </span>
            </div>
          </div>

          <!-- Direction Request -->
          <div class="bg-[#131327] rounded-[20px] h-[160px] px-8 py-4 flex flex-col justify-between">
            <span class="text-[#a3a4a4] text-[16px] font-medium">Direction Request</span>
            <div class="flex items-center">
              <div v-if="isMetricsLoading" class="h-[38px] flex items-center">
                <svg class="animate-spin h-5 w-5 text-white" viewBox="0 0 24 24" fill="none">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.37 0 0 5.37 0 12h4z" />
                </svg>
              </div>
              <span v-else class="text-white font-semibold leading-none tracking-tight text-[34px]">
                {{ metricsCounts.directionRequests }}
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Content Section -->
      <div class="w-full flex flex-col lg:flex-row gap-2">
        <!-- Map Section -->
        <div class="flex-[0.5]">
          <CustomGoogleMap :address="headerAddress" :is-interactable="false" :zoom="15" :darkMode="true"
            class="!h-[334px]" />
        </div>
        <!-- HeatMap takes remaining width -->
        <div class="flex-1 min-w-0">
          <HeatMap :rows="heatmapRows" :loading="isHeatmapLoading" :height="340" :bodyMax="300" />
        </div>
        <!-- </div> -->
        <!-- Info Cards -->
        <!-- <div class="flex flex-col gap-3 flex-shrink-0 justify-between"
          style="width:100%; max-width:300px; min-width:160px; height:210px;">
          <div class="flex gap-3 flex-1 min-h-[90px]">
            <InfoCard>
              <template #content>
                <svg width='18' height='18' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'
                  stroke='#ffffff'>
                  <g id='SVGRepo_bgCarrier' stroke-width='0'></g>
                  <g id='SVGRepo_tracerCarrier' stroke-linecap='round' stroke-linejoin='round'></g>
                  <g id='SVGRepo_iconCarrier'>
                    <path
                      d='M12 10.4V20M12 10.4C12 8.15979 12 7.03969 11.564 6.18404C11.1805 5.43139 10.5686 4.81947 9.81596 4.43597C8.96031 4 7.84021 4 5.6 4H4.6C4.03995 4 3.75992 4 3.54601 4.10899C3.35785 4.20487 3.20487 4.35785 3.10899 4.54601C3 4.75992 3 5.03995 3 5.6V16.4C3 16.9601 3 17.2401 3.10899 17.454C3.20487 17.6422 3.35785 17.7951 3.54601 17.891C3.75992 18 4.03995 18 4.6 18H7.54668C8.08687 18 8.35696 18 8.61814 18.0466C8.84995 18.0879 9.0761 18.1563 9.29191 18.2506C9.53504 18.3567 9.75977 18.5065 10.2092 18.8062L12 20M12 10.4C12 8.15979 12 7.03969 12.436 6.18404C12.8195 5.43139 13.4314 4.81947 14.184 4.43597C15.0397 4 16.1598 4 18.4 4H19.4C19.9601 4 20.2401 4 20.454 4.10899C20.6422 4.20487 20.7951 4.35785 20.891 4.54601C21 4.75992 21 5.03995 21 5.6V16.4C21 16.9601 21 17.2401 20.891 17.454C20.7951 17.6422 20.6422 17.7951 20.454 17.891C20.2401 18 19.9601 18 19.4 18H16.4533C15.9131 18 15.643 18 15.3819 18.0466C15.15 18.0879 14.9239 18.1563 14.7081 18.2506C14.465 18.3567 14.2402 18.5065 13.7908 18.8062L12 20'
                      stroke='#ffffff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'></path>
                  </g>
                </svg>
                <div class="text-white font-semibold text-xs leading-tight">Knowledge Graph</div>
                <div :class="['text-xs', textColor || 'text-gray-400']">Click to open</div>
              </template>
            </InfoCard>
            <InfoCard>
              <template #content>
                <svg width='18' height='18' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'>
                  <rect width='18' height='18' rx='4' fill='#232528' />
                  <rect x='3' y='3.5' width='18' height='17' rx='2.5' fill='white' />
                  <circle cx='7.5' cy='8.5' r='1.2' fill='#232528' />
                  <path d='M6.5 17 L11 11.5 L14 15 L15.5 13 L18 17 H6.5 Z' fill='#232528' />
                </svg>
                <div class="text-white font-semibold text-xs leading-tight">Media Library</div>
                <div :class="['text-xs', 'text-gray-400']">Click to open</div>
              </template>
            </InfoCard>
          </div>
          <div class="flex gap-3 flex-1 min-h-[90px]">
            <InfoCard>
              <template #logo>
                <ToggleSwitch v-model="gbpOverviewData.dataLock" :check-color="switchCheckColor"
                  :un-check-color="switchUnCheckColor" :un-check-icon="`<svg width='48' height='48' viewBox='0 0 24 24' fill='none'>
                    <rect x='0' y='11' width='14' height='10' rx='2' fill='#F44336'/>
                    <path d='M11 16V8a4 4 0 1 1 8 0v4' stroke='#F44336' stroke-width='2' fill='none'/>
                  </svg>`" :check-icon="`<svg width='48' height='48' viewBox='0 0 24 24' fill='none'>
                    <rect x='5' y='11' width='14' height='10' rx='2' fill='#4ADE80'/>
                    <path d='M8 16V8a4 4 0 1 1 8 0v8' stroke='#4ADE80' stroke-width='2' fill='none'/>
                  </svg>`" :size="20" />
              </template>
              <template #content>
                <div class="text-white font-semibold text-xs leading-tight whitespace-nowrap">{{ `GBP Data
                  ${gbpOverviewData.dataLock ? 'Locked' : 'Unlocked'}` }}</div>
                <div :class="['text-xs', gbpOverviewData.dataLock ? 'text-white' : 'text-[#ff6666]']">{{ `You are
                  ${!gbpOverviewData.dataLock ? 'not' : ''} safe!` }}</div>
              </template>
            </InfoCard>
            <InfoCard>
              <template #logo>
                <img :src="gbpOverviewData.projectTile.logo" alt="logo" class="w-7 h-auto" />
              </template>
              <template #content>
                <div class="text-white font-semibold text-xs leading-tight">{{ gbpOverviewData.projectTile.name }}</div>
                <div class="text-xs  text-gray-500" v-if="gbpOverviewData.projectTile.url">{{
                  gbpOverviewData.projectTile.url }}</div>
                <BaseHoverTooltip v-else tooltipClass="bottom-24">
                  <template #activator>
                    <div class="text-xl self-start text-white">{{ "-" }}</div>
                  </template>
                  <template #content>No Project Connected</template>
                </BaseHoverTooltip>
              </template>
            </InfoCard>
          </div>
        </div> -->
      </div>

      <!-- Historical Trend -->
      <div class="rounded-2xl bg-[#131327] p-4">
        <div class="flex items-center justify-between gap-3 mb-3">
          <div class="flex items-center gap-2">

            <h3 class="text-white text-[20px] font-semibold">Historical Trend</h3>
          </div>

          <!-- Date pickers (top-right) + Reset -->
          <div class="flex items-center gap-2 flex-wrap">
            <input type="date" v-model="startDate"
              class="date-input px-3 py-1.5 rounded-md border-1 border-[#252539] bg-[#17172B] text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
            <span class="text-[#9CA3AF] text-sm">to</span>
            <input type="date" v-model="endDate"
              class="date-input px-3 py-1.5 rounded-md border-1 border-[#252539] bg-[#17172B] text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />

            <!-- Reset button only shows when a filter is applied -->
            <button v-show="hasDateFilters" @click="resetDateFilters" :disabled="isChartsLoading"
              class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md border-1 border-[#252539] text-sm text-white/90 hover:bg-white/10 disabled:opacity-50"
              aria-label="Reset date filters" title="Reset date filters">
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                <path d="M12 5v2a5 5 0 11-3.536 8.536" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                <path d="M7 7H5V5" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                <path d="M5 7a7 7 0 1012.124 4.95" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
              </svg>
              Reset
            </button>
          </div>

        </div>

        <div class="relative">
          <div v-if="isChartsLoading"
            class="absolute inset-0 z-10 flex items-center justify-center bg-black/20 rounded-2xl">
            <svg class="animate-spin h-6 w-6 text-white" viewBox="0 0 24 24" fill="none">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.37 0 0 5.37 0 12h4z" />
            </svg>
            <span>Loading historical trends data</span>
          </div>

          <div class="flex flex-col gap-10">
            <VueApexCharts height="280" type="line" :options="trendOptionsBounded" :series="filteredTrendSeries" />
            <VueApexCharts height="280" type="line" :options="trendOptionsBounded2" :series="filteredTrendSeries2" />
          </div>
        </div>

      </div>

    </template>
    <template v-if="isGbpConnected" #content>
      <div class="flex flex-col gap-8 mb-10">
        <!-- New GBP Data Cards Section -->
        <div :class="gbpCardsContainerClass" v-if="gbpApiData">

          <!-- Basic Information Card -->
          <div class="rounded-2xl bg-[#131327] overflow-hidden h-[340px]">
            <!-- Card header -->
            <div class="flex items-center gap-4 px-4 py-3 bg-[#141729]">
              <h3 class="text-[15px] font-semibold text-white">Basic Information</h3>

              <!-- status pill -->

            </div>

            <!-- Card body -->
            <div class="p-3">
              <div class="rounded-xl border-1 border-[#2A2D3F] bg-[#121429] p-4">
                <div class="grid grid-cols-[160px_1fr] gap-y-6  gap-x-6 text-[13px]">
                  <div class="text-[#B0B0B0] text-[14px]">Business Name</div>
                  <div class="text-[#EDEDED] font-medium text-[14px] text-end">{{ gbpApiData?.title || 'N/A' }}</div>

                  <div class="text-[#B0B0B0] text-[14px]">Category</div>
                  <div class="text-[#EDEDED] font-medium text-[14px] text-end">
                    {{ gbpApiData?.categories?.primaryCategory?.displayName || 'N/A' }}
                  </div>

                  <div class="text-[#B0B0B0] text-[14px]">Phone Number</div>
                  <div class="text-[#EDEDED] font-medium text-[14px] text-end">
                    {{ gbpApiData?.phoneNumbers?.primaryPhone || 'N/A' }}
                  </div>

                  <div class="text-[#B0B0B0] text-[14px]">Status</div>
                  <div class="flex items-center justify-end gap-2 text-[14px] text-[#EDEDED]">
                    <div class="w-2 h-2 rounded-full "
                      :class="gbpApiData?.openInfo?.status === 'OPEN' ? 'bg-[#22C55E]' : 'bg-[#EF4444]'" />
                    <span>
                      {{ gbpApiData?.openInfo?.status || 'N/A' }}
                    </span>
                  </div>




                  <div class="text-[#B0B0B0] text-[14px]">Website URL</div>
                  <div class="text-[#EDEDED] font-medium break-all text-[14px] text-end">
                    <a v-if="websiteUri" :href="websiteUri" target="_blank" rel="noopener noreferrer"
                      class="underline">{{ websiteUri }}</a>
                    <span v-else>N/A</span>
                  </div>
                </div>
              </div>
            </div>
          </div>


          <!-- Address & Maps Card -->
          <div class="rounded-2xl bg-[#131327] overflow-hidden h-[340px]">
            <!-- Card header -->
            <div class="flex items-center justify-between gap-4 px-4 py-2.5 bg-[#141729]">
              <h3 class="text-[15px] font-semibold text-white">Location &amp; Maps</h3>

              <a v-if="gbpApiData?.metadata?.mapsUri" :href="gbpApiData?.metadata?.mapsUri" target="_blank"
                rel="noopener noreferrer" class="inline-flex items-center gap-2 px-3 py-2.5 rounded-lg text-[12px] font-medium
             bg-[#2153D6] hover:bg-[#1E47B7] text-white transition">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                  <path
                    d="M12 2a7 7 0 00-7 7c0 4.59 7 13 7 13s7-8.41 7-13a7 7 0 00-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z" />
                </svg>
                View on Google Map
              </a>
            </div>

            <!-- Card body -->
            <div class="p-3">
              <div class="rounded-xl border-1 border-[#2A2D3F] bg-[#121429] p-4">
                <div class="grid grid-cols-[160px_1fr] gap-y-6  gap-x-6 text-[13px]">
                  <div class="text-[#B0B0B0] text-[14px]">Street</div>
                  <div class="text-[#EDEDED] font-medium text-[14px] text-end">
                    {{ gbpApiData?.storefrontAddress?.addressLines?.join(' ') || 'N/A' }}
                  </div>

                  <div class="text-[#B0B0B0] text-[14px]">City</div>
                  <div class="text-[#EDEDED] font-medium text-[14px] text-end">
                    {{ gbpApiData?.storefrontAddress?.locality || 'N/A' }}
                  </div>

                  <div class="text-[#B0B0B0] text-[14px]">State</div>
                  <div class="text-[#EDEDED] font-medium text-[14px] text-end">
                    {{ gbpApiData?.storefrontAddress?.administrativeArea || 'N/A' }}
                  </div>

                  <div class="text-[#B0B0B0] text-[14px]">ZIP</div>
                  <div class="text-[#EDEDED] font-medium text-[14px] text-end">
                    {{ gbpApiData?.storefrontAddress?.postalCode || 'N/A' }}
                  </div>

                  <div class="text-[#9AA0B4]">Country</div>
                  <div class="text-[#EDEDED] font-medium text-[14px] text-end">
                    {{ gbpApiData?.storefrontAddress?.regionCode || 'N/A' }}
                  </div>
                </div>
              </div>
            </div>
          </div>


          <!-- Hours Card (DARK, fixed height + scroll) -->
          <div class="rounded-2xl bg-[#131327] overflow-hidden h-[360px]">
            <!-- Header -->
            <div class="flex items-center gap-3 px-4 py-3 bg-[#141729]">
              <h3 class="text-[15px] font-semibold text-white">Business Hours</h3>
              <span class="text-[11px] text-[#C7C7C7] bg-[#0F1224] border-1 border-[#282B40] px-2 py-1.5 rounded-md">
                Weekly Schedule
              </span>
            </div>

            <!-- Body -->
            <div class="p-3 h-[calc(320px-44px)]"> <!-- subtract ~header height -->
              <div class="rounded-xl border-1 border-[#2A2D3F] bg-[#121429] p-2 h-full">
                <div v-if="gbpApiData?.regularHours?.periods?.length" class="max-h-full overflow-y-auto pr-2">
                  <div v-for="row in orderedHours" :key="row.dayLabel"
                    class="flex items-center justify-between px-3 py-2 rounded-lg hover:bg-[#0F1224] ">
                    <span class="text-[#B0B0B0] text-[13px]">{{ row.dayLabel }}</span>
                    <span class="text-[#EDEDED] text-[13px] font-medium">{{ row.display }}</span>
                  </div>
                </div>

                <div v-else class="h-full flex items-center justify-center text-sm text-[#9AA0B4]">
                  No hours information available
                </div>
              </div>
            </div>
          </div>

          <!-- Service Area Card -->
          <div v-if="gbpApiData?.serviceArea" class="rounded-2xl bg-[#131327] overflow-hidden h-[360px]">
            <!-- Card header -->
            <div class="flex items-center justify-between gap-4 px-4 py-3 bg-[#141729]">
              <h3 class="text-[15px] font-semibold text-white">Service Area</h3>
            </div>

            <!-- Card body -->
            <div class="p-3 h-[calc(340px-44px)]"> <!-- subtract header -->
              <div class="rounded-xl border-1 border-[#2A2D3F] bg-[#121429] p-4  h-full flex flex-col">
                <!-- Business type -->
                <div class="pb-3 border-b border-[#2A2D3F]">
                  <span class="text-xs text-[#9AA0B4] uppercase tracking-wide">Business Type</span>
                  <p class="text-[#EDEDED] font-medium mt-1 text-[14px]">
                    {{ gbpApiData?.serviceArea.businessType?.replace(/_/g, ' ') || 'N/A' }}
                  </p>
                </div>

                <!-- Places list -->
                <div v-if="gbpApiData?.serviceArea.places?.placeInfos" class="mt-3 flex-1 overflow-y-auto pr-1">
                  <span class="text-xs text-[#9AA0B4] uppercase tracking-wide">Service Locations</span>
                  <div class="mt-2 space-y-2">
                    <div v-for="place in gbpApiData?.serviceArea.places.placeInfos" :key="place.placeId"
                      class="flex items-center gap-2 px-3 py-2 rounded-lg border-1 border-[#2A2D3F] bg-[#0F1224]">
                      <svg class="w-4 h-4 text-[#8B5CF6] flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                          d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                          clip-rule="evenodd" />
                      </svg>
                      <span class="text-[#EDEDED] text-sm">{{ place.placeName }}</span>
                    </div>
                  </div>
                </div>

                <!-- Empty state -->
                <div v-else class="flex-1 flex items-center justify-center text-sm text-[#9AA0B4]">
                  No service area information
                </div>
              </div>
            </div>
          </div>


          <!-- Business Description  -->
          <div v-if="gbpApiData?.profile?.description"
            class="rounded-2xl bg-[#131327] overflow-hidden h-[360px] md:col-span-2 lg:col-span-2">
            <!-- Card header -->
            <div class="flex items-center justify-between gap-4 px-4 py-3 bg-[#141729]">
              <h3 class="text-[15px] font-semibold text-white">About Our Business</h3>
            </div>

            <!-- Card body -->
            <div class="p-3 h-[calc(340px-44px)]"> <!-- subtract header height -->
              <div class="rounded-xl border-1 border-[#2A2D3F] bg-[#121429] p-4 h-full flex flex-col">
                <!-- description text -->
                <div class="text-[#EDEDED] leading-relaxed text-[14px] flex-1 overflow-y-auto pr-1">
                  {{ gbpApiData?.profile.description }}
                </div>

                <!-- footer -->
                <div class="mt-4 pt-3 border-t border-[#2A2D3F] flex items-center justify-between text-xs">
                  <div class="flex items-center gap-2 text-[#9AA0B4]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Business Description</span>
                  </div>
                  <div class="text-[#8B5CF6] font-medium">
                    {{ gbpApiData?.profile.description.split(' ').length }} words
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>


        <div class="w-full flex flex-col lg:flex-row items-start justify-center gap-8">
          <!-- Business Assistant Section -->
          <!-- <BusinessAssistant :tasks="pendingTasks" @update-task="onUpdateTask($event)" class="flex-[2]" /> -->
          <!-- Calendar Section -->
          <!-- <Calendar v-model="gbpOverviewData.aiAutomationSchedule" class="flex-[1]" /> -->
        </div>
        <!-- <Tasks :tasks="gbpOverviewData.tasks.filter(task => task.completedOn != null)" /> -->
        <!-- <div class="w-full flex flex-col xl:flex-row items-start justify-center gap-8">
          <BusinessDataOptimizations v-model="gbpOverviewData.googleBusinessInfo" @deployChanges="deployChanges"
            @pullLatestData="pullLatestData" @refreshOptimizationTip="refreshOptimizationTip" /> -->
        <!-- <GoogleMapPreview :address="headerAddress" :name="gbpApiData?.title || headerTitle"
          :review-route="'/dashboard/gbp-galactic/reviews'"
          :description="gbpApiData?.profile?.description || gbpOverviewData.description" /> -->
        <!-- </div> -->
      </div>
    </template>
  </OverlappingContentWrapper>

  <ExportReportModal v-model="isExportModal" @close="changeExportModal(false)"
    @generate-report="generateReport($event)" />
  <GoogleBusinessPickerModal :visible="showModal" @close="closeModal" v-model="projects" />

  <!-- Automate GMB Modal -->
  <div v-if="isAutomateModalOpen" class="fixed inset-0 z-50">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black/60" @click="cancelAutomateGmb"></div>

    <!-- Dialog -->
    <div class="absolute inset-0 flex items-center justify-center" role="dialog" aria-modal="true"
      aria-label="Automate GMB">
      <div class="w-[600px] rounded-2xl bg-[#131327] border-1 border-[#2A2B4A] shadow-2xl">
        <div class="flex items-center justify-between px-4 py-4 border-b border-[#2A2B4A]">
          <h3 class="text-white text-base font-semibold">Automate GMB</h3>
          <button @click="closeAutomateModal" class="text-gray-300 hover:text-white">✕</button>
        </div>

        <div class="px-5 py-6 space-y-4 text-left">
          <p class="text-white text-[15px] leading-relaxed">
            Approve to start automated Google My Business posting
          </p>

        </div>


        <div class="py-3 px-3 flex justify-end items-center gap-2">
          <button class="px-4 py-2 rounded-lg bg-[#2d6cca] text-white hover:bg-[#2563eb] disabled:opacity-60"
            :disabled="isSavingAutomate" @click="cancelAutomateGmb">
            Close
          </button>

          <button class="px-4 py-2 rounded-lg bg-[#2d6cca] text-white hover:bg-[#2563eb] disabled:opacity-60"
            :disabled="isSavingAutomate" @click="confirmAutomateGmb">
            <span v-if="!isSavingAutomate">Confirm</span>
            <svg v-else class="animate-spin h-4 w-4 inline-block align-middle" viewBox="0 0 24 24" fill="none">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.37 0 0 5.37 0 12h4z" />
            </svg>
          </button>
        </div>

      </div>
    </div>
  </div>


  <Notification :show="notification.show" :message="notification.message" :type="notification.type"
    @close="closeNotification" />
</template>
<style scoped>
.dropdown-enter-from,
.dropdown-leave-to {
  height: 0 !important;
  overflow: hidden;
}

.dropdown-enter-active,
.dropdown-leave-active {
  transition: height 1s cubic-bezier(0.4, 0, 0.2, 1);
  overflow: hidden;
}

.transition-all {
  transition: all 0.5s ease;
}

.hover\:bg-gray-750:hover {
  background-color: #2d3748;
}

/* Responsive adjustments */
@media (max-width: 1400px) {
  .flex.gap-12 {
    gap: 2rem;
  }

  .px-20 {
    padding-left: 2rem;
    padding-right: 2rem;
  }
}

@media (max-width: 1200px) {
  .flex.gap-12 {
    flex-wrap: wrap;
    gap: 1rem;
  }

  .flex.gap-0 {
    flex-direction: column;
    gap: 1rem;
  }

  .w-96 {
    width: 100%;
  }

  .w-72 {
    width: 100%;
  }
}


:deep(.apexcharts-tooltip),
:deep(.apexcharts-tooltip-title),
:deep(.apexcharts-tooltip-text-y-value),
:deep(.apexcharts-tooltip-text-value),
:deep(.apexcharts-tooltip-series-group) {
  color: #000 !important;
}




.date-input::-webkit-calendar-picker-indicator {
  filter: invert(1);
  opacity: 1;
}

.date-input {
  background-position: right 10px center;
  background-repeat: no-repeat;
  padding-right: 2.25rem;
}


@media (min-width: 850px) and (max-width: 1460px) {

  /* Hide total impressions card */
  .lg\:col-span-4.grid>div:first-child {
    display: none;
  }

  /* Adjust the grid for remaining metric cards */
  .lg\:col-span-4.grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
  }

  /* Reset col-span for metric cards */
  .lg\:col-span-4.grid>div {
    width: 100%;
  }

  /* Main grid layout */
  .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-12 {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
  }

  .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-12>* {
    grid-column: span 1;
  }

  /* First row */
  .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-12>div:nth-child(-n+3) {
    order: 1;
  }

  /* Second row */
  .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-12>div:nth-child(n+4):nth-child(-n+6) {
    order: 2;
  }

  /* Google Platforms card */
  .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-12>.lg\:col-span-8 {
    order: 3;
    grid-column: 1 / -1;
  }

  /* Row of remaining metric cards */
  .lg\:col-span-4 {
    order: 4;
    grid-column: 1 / -1 !important;
  }
}

@media (min-width: 1460px) and (max-width: 1600px) {
  .total-views {
    width: v-bind('isSidebarOpen ? "220px" : "240px"');
  }

  .legend-container {
    grid-template-columns: 1fr !important;
    gap: 1rem;
  }
}

@media (min-width: 1690px) and (max-width: 1764px) {
  .total-views {
    width: v-bind('isSidebarOpen ? "230px" : "270px"');
  }
}

@media (min-width: 1640px) and (max-width: 1690px) {
  .total-views {
    width: v-bind('isSidebarOpen ? "200px" : "230px"');
  }
}

@media (min-width: 1600px) and (max-width: 1640px) {
  .total-views {
    width: v-bind('isSidebarOpen ? "180px" : "200px"');
  }
}

@media (min-width: 1640px) and (max-width: 1690px) {
  .total-views {
    width: v-bind('isSidebarOpen ? "200px" : "230px"');
  }
}

@media (min-width: 1190px) and (max-width: 1340px) {
  .total-views {
    width: v-bind('isSidebarOpen ? "200px" : "230px"');
  }
}


@media (max-width: 1190px) {
  .total-views {
    width: v-bind('isSidebarOpen ? "150px" : "230px"');
  }
}

@media (max-width: 1036px) {
  .total-views {
    width: v-bind('isSidebarOpen ? "130px" : "230px"');
    height: v-bind('isSidebarOpen ? "240px" : "230px"');
  }

}

@media (max-width: 1000px) {
  .total-views {
    display: none;
  }

  .legend-container {
    padding: 1rem;
  }
}


@media (max-width: 768px) {
  .px-20 {
    padding-left: 1rem;
    padding-right: 1rem;
  }

  .flex.justify-between {
    flex-direction: column;
    gap: 1rem;
  }
}
</style>
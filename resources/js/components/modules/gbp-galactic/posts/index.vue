<!-- PostsManagement.vue -->
<template>
  <div>
    <OverlappingContentWrapper header-bg="bg-[#0B0B1F]" content-bg="bg-[#0B0B1F]" padding-bottom="pb-40">
      <template #header>

        <div class="flex justify-between">
          <LocationOverviewWrapper :address="formatBusinessAddress(firstBusiness)"
            :title="firstBusiness.title || gbpPostsPageData.business.name"
            :is-verified="gbpPostsPageData.business.verified" class="text-white" />
          <!-- Business Info -->


          <div class="flex justify-end w-full h-fit">
            <button type="button" @click="openCreatePostModal"
              class="bg-blue-500 hover:bg-blue-600 text-white font-[500] px-4 py-3 rounded-[14px] transition flex items-center gap-2 text-[15px]">
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
              </svg>
              Create new Post
            </button>
            <!-- <AutomationToggle v-model:is-on="gbpPostsPageData.settings.autoPost" v-model:setting-on="showSettingModal"
                title="Automated Posts" class="px-4 py-3" /> -->
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-2 w-fit mt-2 shadow-sm">
          <div v-for="stat in statList" :key="stat.label"
            class="rounded-2xl bg-[#131327] px-[24px] py-4 h-[150px] w-[240px] flex flex-col justify-between shadow-sm">
            <div class="text-gray-400 text-[16px] normal-case">
              {{ stat.label.charAt(0).toUpperCase() + stat.label.slice(1).toLowerCase() }}
            </div>
            <div class="mt-2 text-white text-[34px] font-bold leading-none">{{ stat.value }}</div>
          </div>
        </div>

      </template>
      <template #content>
        <!-- Controls / Filters Bar -->
        <div
          class="flex flex-wrap px-4 py-3 gap-3 items-center justify-between rounded-tr-[24px] rounded-tl-[24px] bg-[#131327] shadow-sm">
          <!-- Left side: search + filters -->
          <div class="flex flex-wrap items-center gap-3 mt-2">
            <h2 class="text-white text-[18px] font-[600]">Total Posts</h2>
          </div>

          <!-- Right side: info + actions -->
          <div class="flex items-center gap-2 text-sm">
            <!-- <span class="text-gray-500">Last refreshed: {{ lastRefreshedText }}</span> -->

            <!-- <button @click="exportCsv" class="text-gray-700 hover:text-white font-medium flex items-center gap-2">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 10v6m0-10h.01M12 4h.01M8 16h8m-4-4v-4m-4 8v4m0 0h8m-8 0H4m8 0v-4m4 4h4" />
              </svg>
              Export
            </button> -->

            <!-- Search -->
            <div class="relative">
              <input v-model="searchTerm" type="text" placeholder="Search posts..."
                class="pl-10 pr-4 py-2  bg-[#131327] border-1 border-[#252539] rounded-[10px] text-[#707083] text-[15px] outline-none w-[170px] xl:min-w-[200px] placeholder:text-[15px] placeholder:text-[#707083]" />
              <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </div>

            <!-- Type Filter -->
            <!-- <select v-model="typeFilter"
              class="px-4 py-2 rounded-md border border-gray-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option value="">Type</option>
              <option value="STANDARD">Standard</option>
              <option value="OFFER">Offer</option>
              <option value="ALERT">Alert</option>
            </select> -->

            <!-- Status Filter -->
            <select v-model="statusFilter" class="px-3 py-2.5 bg-[#1C1C30] border-none rounded-[10px]
                     text-white text-[15px] outline-none w-fit
                     appearance-none">
              <option class="text-[13px]" value="">Status</option>
              <option class="text-[13px]" value="LIVE">Live</option>
              <option class="text-[13px]" value="PROCESSING">Processing</option>
              <option class="text-[13px]" value="REJECTED">Rejected</option>
            </select>


            <!-- Date Filter -->
            <select v-model="dateFilter" class="px-3 py-2.5 bg-[#1C1C30] border-none rounded-[10px]
                     text-white text-[15px] outline-none w-fit
                     appearance-none">
              <option class="text-[13px]" value="">Date</option>
              <option class="text-[13px]" value="today">Today</option>
              <option class="text-[13px]" value="week">This Week</option>
              <option class="text-[13px]" value="month">This Month</option>
              <option class="text-[13px]" value="year">This Year</option>
            </select>

            <button @click="fetchGbpPosts" :disabled="isFetching"
              class="text-white bg-[#1C1C30] px-4 py-2.5 font-medium flex items-center rounded-[10px] gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
              </svg>
              {{ isFetching ? 'Refreshing...' : 'Refresh' }}
            </button>
          </div>
        </div>

        <!-- Table Container -->
        <div class="bg-[#131327] shadow-sm overflow-hidden rounded-bl-lg rounded-br-lg">
          <!-- Show shimmer while loading -->
          <div v-if="isFetching" class="p-4">
            <!-- Header shimmer -->
            <div class="flex gap-4 pb-4 border-b">
              <div class="w-48 h-4 bg-gray-200 animate-pulse rounded"></div>
              <div class="w-24 h-4 bg-gray-200 animate-pulse rounded"></div>
              <div class="flex-1 h-4 bg-gray-200 animate-pulse rounded"></div>
              <div class="w-32 h-4 bg-gray-200 animate-pulse rounded"></div>
              <div class="w-32 h-4 bg-gray-200 animate-pulse rounded"></div>
              <div class="w-24 h-4 bg-gray-200 animate-pulse rounded"></div>
            </div>
            <!-- Row shimmers -->
            <div v-for="i in 5" :key="i" class="flex gap-4 py-4 border-b">
              <div class="w-48">
                <div class="h-4 bg-gray-200 animate-pulse rounded mb-2"></div>
                <div class="h-3 bg-gray-100 animate-pulse rounded"></div>
              </div>
              <div class="w-24 h-16 bg-gray-200 animate-pulse rounded"></div>
              <div class="flex-1 h-12 bg-gray-200 animate-pulse rounded"></div>
              <div class="w-32 h-4 bg-gray-200 animate-pulse rounded"></div>
              <div class="w-32 h-4 bg-gray-200 animate-pulse rounded"></div>
              <div class="w-24 h-4 bg-gray-200 animate-pulse rounded"></div>
            </div>
          </div>

          <!-- Error State -->
          <div v-else-if="fetchError && !isFetching" class="p-8">
            <div class="flex flex-col items-center justify-center">
              <svg class="w-16 h-16 text-yellow-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
              </svg>
              <h3 class="text-lg font-medium text-gray-700 mb-2">Unable to Load Posts</h3>
              <p class="text-gray-500 mb-4">{{ errorMessage }}</p>
              <button @click="fetchGbpPosts"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-md">
                Try Again
              </button>
            </div>
          </div>

          <!-- Actual Table -->
          <div v-else class="overflow-x-auto">
            <table class="w-full">
              <thead>
                <tr class="bg-[#18182C]">
                  <th
                    class="left-0 z-10 px-6 py-4 text-left text-[14px] font-[500] text-[#b0b0b0] uppercase tracking-wider whitespace-nowrap">
                    Business
                  </th>
                  <th
                    class="px-6 py-4 text-left text-[14px] font-[500] text-[#b0b0b0] uppercase tracking-wider whitespace-nowrap">
                    Image
                  </th>
                  <th
                    class="px-6 py-4 text-left text-[14px] font-[500] text-[#b0b0b0] uppercase tracking-wider min-w-[300px]">
                    Post Content
                  </th>
                  <th
                    class="px-6 py-4 text-left text-[14px] font-[500] text-[#b0b0b0] uppercase tracking-wider whitespace-nowrap">
                    Type
                  </th>
                  <th
                    class="px-6 py-4 text-left text-[14px] font-[500] text-[#b0b0b0] uppercase tracking-wider whitespace-nowrap">
                    Date
                  </th>
                  <th
                    class="px-6 py-4 text-left text-[14px] font-[500] text-[#b0b0b0] uppercase tracking-wider whitespace-nowrap">
                    Status
                  </th>
                  <!-- <th class="px-6 py-4 w-20"></th> -->
                </tr>
              </thead>
              <tbody class="bg-[#1D1D31]">
                <tr v-if="pagedRows.length === 0 && !fetchError">
                  <td colspan="7" class="px-6 py-16 text-center text-gray-500">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M12 2a10 10 0 100 20 10 10 0 000-20zm1 14h-2v-2h2v2zm0-4h-2V7h2v5z" />
                    </svg>
                    <p class="text-lg">No posts found</p>
                    <p class="text-sm mt-2">Try adjusting your filters or create a new post</p>
                  </td>
                </tr>
                <tr v-for="row in pagedRows" :key="row.id">
                  <!-- Business Column (Sticky) -->
                  <td class="z-10 bg-[#1D1D31] px-6 py-4 whitespace-nowrap align-top">
                    <div class="text-sm font-medium text-white">{{ row.business }}</div>
                    <div class="text-xs text-gray-500 mt-2">{{ row.businessAddress }}</div>
                  </td>

                  <!-- Image -->
                  <td class="px-6 py-4 align-top">
                    <div v-if="row.images && row.images.length > 0" class="flex gap-2">
                      <div v-for="(img, idx) in row.images.slice(0, 2)" :key="idx"
                        class="w-[200px] h-[120px] bg-gray-100 rounded overflow-hidden cursor-pointer hover:opacity-80 relative"
                        @click="viewFullImage(img)">
                        <img :src="getProxiedImageUrl(img)" :alt="`Post image ${idx + 1}`"
                          class="w-full h-full object-cover" @error="handleImageError($event, img)" loading="lazy"
                          referrerpolicy="no-referrer" />
                      </div>

                      <div v-if="row.images.length > 2"
                        class="w-[170px] h-[90px] bg-gray-200 rounded flex items-center justify-center text-xs text-[#b0b0b0]">
                        +{{ row.images.length - 2 }}
                      </div>
                    </div>

                    <div v-else class="w-[200px] h-[120px] bg-gray-200 rounded flex items-center justify-center">
                      <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                      </svg>
                    </div>
                  </td>


                  <!-- Post Content -->
                  <td class="px-6 py-4">
                    <div class="text-[14px] font-[500] text-white max-w-md leading-5">{{ row.content }}</div>
                  </td>

                  <!-- Type -->
                  <td class="px-6 py-4 whitespace-nowrap align-top">
                    <span :class="[
                      'px-2 py-2 text-[14px] font-medium rounded-[10px] border-2 shadow-sm border-[#252539]',
                      row.type === 'OFFER' ? 'bg-green-100 text-green-800' :
                        row.type === 'ALERT' ? 'bg-red-100 text-red-800' :
                          'bg-transparent text-white'
                    ]">
                      {{ row.type }}
                    </span>
                  </td>

                  <!-- Date -->
                  <td class="px-6 py-4 whitespace-nowrap align-top text-sm text-white">
                    {{ row.date }}
                  </td>

                  <!-- Status -->
                  <td class="px-6 py-4 whitespace-nowrap align-top">
                    <span :class="[
                      'px-3 py-2 text-xs font-medium rounded-[12px]',
                      row.status === 'LIVE' ? 'bg-[#00FF581A] text-white' :
                        row.status === 'PROCESSING' ? 'bg-yellow-100 text-yellow-800' :
                          row.status === 'REJECTED' ? 'bg-red-100 text-red-800' :
                            'bg-gray-100 text-gray-800'
                    ]">
                      {{ row.status }}
                    </span>
                  </td>

                  <!-- Actions -->
                  <!-- <td class="px-6 py-4 whitespace-nowrap align-top text-right">
                    <button @click="handleDeletePost(row)" class="text-gray-400 hover:text-red-600" title="Delete">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                      </svg>
                    </button>
                  </td> -->
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Pagination -->
        <div v-if="filteredRows.length > 0 && !isFetching && !fetchError"
          class="flex justify-between items-center my-6 px-4">
          <div class="text-sm text-gray-200">
            Showing {{ (pageSize * (currentPage - 1) + 1) }} to {{ Math.min(pageSize * currentPage, filteredRows.length)
            }} of {{ filteredRows.length }} results
          </div>

          <div class="flex items-center gap-2">
            <button :disabled="currentPage === 1" @click="setPage(currentPage - 1)"
              class="px-3 py-2 rounded-md bg-white border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
              Previous
            </button>

            <div class="flex gap-1">
              <button v-for="page in pages" :key="page" @click="setPage(page)" :class="[
                'px-3 py-2 rounded-md text-sm font-medium',
                page === currentPage
                  ? 'bg-blue-600 text-white'
                  : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50'
              ]">
                {{ page }}
              </button>
            </div>

            <button :disabled="currentPage === totalPages" @click="setPage(currentPage + 1)"
              class="px-3 py-2 rounded-md bg-white border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
              Next
            </button>
          </div>
        </div>
      </template>
    </OverlappingContentWrapper>

    <!-- Create Post Modal -->
    <CreatePostModal v-if="showCreatePostModal" @close="closeCreatePostModal" @create="handleCreatePost" />
    <AutoGBPPostingModal v-model="showSettingModal" :initial="gbpPostsPageData.settings"
      @update="handleUpdateSetting" />
  </div>
</template>

<script setup>
import { ref, computed, onMounted, reactive, watch } from 'vue'
import CreatePostModal from './CreatePost.vue'
import LocationOverviewWrapper from '../../../common/LocationOverviewWrapper.vue'
import OverlappingContentWrapper from '../../../common/OverlappingContentWrapper.vue';
import AutomationToggle from '../../../common/AutomationToggle.vue';
import AutoGBPPostingModal from '../../../common/AutoGBPPostingModal.vue';
import { useBusinessStore } from '../../../../store/useBusinessStore'
import { useAuthStore } from '@/store/auth';

const businessStore = useBusinessStore()

const firstBusiness = computed(() => {
  if (businessStore.businesses.length > 0) return businessStore.businesses[0]
  return {}
})

/** ---- Local UI state ---- */
const showCreatePostModal = ref(false)
const showSettingModal = ref(false)
const fetchError = ref(false)
const errorMessage = ref('')
const isFetching = ref(false)
const lastRefreshedAt = ref(null)

/** ---- Filters ---- */
const searchTerm = ref('')
const typeFilter = ref('')
const statusFilter = ref('')
const dateFilter = ref('')

/** ---- Pagination ---- */
const currentPage = ref(1)
const pageSize = ref(10)


const authStore = useAuthStore();


const gbpPostsPageData = reactive({
  business: {
    name: authStore.user.business_name,
    address: "--",
    verified: true
  },
  stats: {
    total: 0,
    posted: 0,
    scheduled: 0,
    drafts: 0,
    awaitingApproval: 0,
    pending: 0,
    rejected: 0
  },
  actions: {
    automatedPosting: false,
    lastRefreshed: "a few seconds ago",
    exportUrl: "/posts/export"
  },
  posts: [],
  postsTable: [],
  settings: {
    autoPost: true,
    postFrequency: 'OPTIMIZED',
    startDate: 'today',
    imageSource: 'AI_GENERATE',
    aiImagePrompt: '',
    aiWritingTips: '',
    approval: 'AUTO_PUBLISH',
    publishReview: 'AI_GENERATE',
  }
});

const statList = computed(() => [
  { label: 'TOTAL', value: gbpPostsPageData.stats.total },
  { label: 'LIVE', value: gbpPostsPageData.stats.posted },
  { label: 'PROCESSING', value: gbpPostsPageData.stats.scheduled },
  { label: 'REJECTED', value: gbpPostsPageData.stats.rejected }
]);

onMounted(() => {
  businessStore.loadFromCache()
})

/** ---- Helpers ---- */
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

// Helper function to generate user-friendly error messages
function getErrorMessage(statusCode, originalError) {
  const errorMessages = {
    401: 'We\'re having trouble connecting to your posts. Please check your authentication settings.',
    403: 'Access to posts is currently restricted. Please verify your permissions.',
    404: 'We couldn\'t find posts for this location. They may not be set up yet.',
    500: 'The service is experiencing technical difficulties. Please try again in a moment.',
    502: 'We\'re having trouble reaching the posts service. Please try again shortly.',
    503: 'The posts service is temporarily unavailable. Please try again later.',
    504: 'The request is taking too long. Please try refreshing the page.',
    default: 'We\'re experiencing some difficulties loading your posts. Please try again or contact support if the issue persists.'
  }

  return errorMessages[statusCode] || errorMessages.default
}

/** ---- API integration ---- */
function mapApiToUi(resp) {
  const fb = firstBusiness.value || {}
  const bizName = fb.title || gbpPostsPageData.business.name || authStore.user.business_name

  const bizAddr = formatBusinessAddress(fb)

  const items = (resp.localPosts || []).map((post, idx) => {
    // Get all images
    const images = post.media && post.media.length > 0
      ? post.media.map(m => m.googleUrl).filter(Boolean)
      : []

    // Determine content
    let content = ''
    if (post.summary) {
      content = post.summary
    } else if (post.event && post.event.title) {
      content = post.event.title
    }

    // Determine type
    const type = post.topicType || 'STANDARD'

    // Format date
    const date = post.createTime
      ? new Date(post.createTime).toLocaleDateString()
      : ''

    return {
      id: post.name || idx + 1,
      business: bizName,
      businessAddress: bizAddr,
      images: images,
      content: content,
      type: type,
      date: date,
      status: post.state || 'UNKNOWN',
      rawData: post
    }
  })

  // Calculate stats
  const stats = {
    total: items.length,
    posted: items.filter(i => i.status === 'LIVE').length,
    scheduled: items.filter(i => i.status === 'PROCESSING').length,
    rejected: items.filter(i => i.status === 'REJECTED').length
  }

  return { items, stats }
}

function getProxiedImageUrl(originalUrl) {
  if (originalUrl.includes('lh3.googleusercontent.com')) {
    if (!originalUrl.includes('=')) {
      return `${originalUrl}=s400`
    }
    return originalUrl
  }

  return originalUrl
}

function handleImageError(event, originalUrl) {
  const img = event.target

  if (!img.dataset.retryCount) {
    img.dataset.retryCount = '1'

    if (originalUrl.includes('lh3.googleusercontent.com')) {
      img.src = `${originalUrl.split('=')[0]}=s200`
      return
    }
  } else if (img.dataset.retryCount === '1') {
    img.dataset.retryCount = '2'

    img.src = originalUrl
    return
  }

  img.style.display = 'none'
  img.parentElement.innerHTML = `
    <div class="w-full h-full flex items-center justify-center bg-gray-100">
      <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
      </svg>
    </div>
  `
}

async function fetchGbpPosts() {
  fetchError.value = false
  errorMessage.value = ''
  isFetching.value = true

  try {
    const fb = firstBusiness.value || {}
    const accountId = fb._gbpAccountId
    const locationName = fb.name

    if (!accountId || !locationName) {
      errorMessage.value = 'We\'re having trouble loading posts. Please ensure a valid business location is selected.'
      fetchError.value = true
      return
    }
    // const token = localStorage.getItem('token')
    // const token = import.meta.env.VITE_APP_GBP_ACCESS_TOKEN
    const token = localStorage.getItem('gbp_access_token')



    if (!token) {
      errorMessage.value = 'Configuration issue detected. Please contact support for assistance.'
      fetchError.value = true
      return
    }

    const url = new URL(`https://mybusiness.googleapis.com/v4/${accountId}/${locationName}/localPosts`)
    const res = await fetch(url.toString(), {
      headers: { Authorization: `Bearer ${token}` },
    })

    if (!res.ok) {
      errorMessage.value = getErrorMessage(res.status)
      fetchError.value = true
      console.error(`API Error: ${res.status} ${res.statusText}`)
      return
    }

    const data = await res.json()
    const mapped = mapApiToUi(data)

    gbpPostsPageData.postsTable = mapped.items
    gbpPostsPageData.stats = mapped.stats
    gbpPostsPageData.business.name = firstBusiness.value?.title || gbpPostsPageData.business.name
    lastRefreshedAt.value = new Date()
    currentPage.value = 1

  } catch (err) {
    console.error('fetchGbpPosts error:', err)
    errorMessage.value = 'We\'re experiencing network issues. Please check your connection and try again.'
    fetchError.value = true
  } finally {
    isFetching.value = false
  }
}

/** ---- Filtering ---- */
function parseDateString(val) {
  if (!val) return null
  const d = new Date(val)
  return isNaN(d.getTime()) ? null : d
}

function isDateInRange(dateStr, filter) {
  if (!filter) return true
  const now = new Date()
  const target = parseDateString(dateStr)
  if (!target) return false

  if (filter === 'today') {
    return target.toDateString() === now.toDateString()
  }
  if (filter === 'week') {
    const weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000)
    return target >= weekAgo
  }
  if (filter === 'month') {
    return target.getMonth() === now.getMonth() && target.getFullYear() === now.getFullYear()
  }
  if (filter === 'year') {
    return target.getFullYear() === now.getFullYear()
  }
  return true
}

const filteredRows = computed(() => {
  let rows = gbpPostsPageData.postsTable

  // Type filter
  if (typeFilter.value) {
    rows = rows.filter(r => r.type === typeFilter.value)
  }

  // Status filter
  if (statusFilter.value) {
    rows = rows.filter(r => r.status === statusFilter.value)
  }

  // Date filter
  if (dateFilter.value) {
    rows = rows.filter(r => isDateInRange(r.date, dateFilter.value))
  }

  // Search filter
  const search = searchTerm.value?.trim().toLowerCase()
  if (search && search.length >= 1) {
    rows = rows.filter(r =>
      (r.content || '').toLowerCase().includes(search) ||
      (r.business || '').toLowerCase().includes(search)
    )
  }

  return rows
})

/** ---- Pagination ---- */
const totalPages = computed(() => Math.max(1, Math.ceil(filteredRows.value.length / pageSize.value)))
const pages = computed(() => {
  const total = totalPages.value
  const current = currentPage.value
  const delta = 2
  const range = []

  for (let i = Math.max(1, current - delta); i <= Math.min(total, current + delta); i++) {
    range.push(i)
  }

  if (current - delta > 2) {
    range.unshift('...')
    range.unshift(1)
  }
  if (current + delta < total - 1) {
    range.push('...')
    range.push(total)
  }

  return range.filter(p => p === '...' || typeof p === 'number')
})

const pagedRows = computed(() => {
  const start = (currentPage.value - 1) * pageSize.value
  return filteredRows.value.slice(start, start + pageSize.value)
})

function setPage(p) {
  if (p < 1 || p > totalPages.value || p === currentPage.value || p === '...') return
  currentPage.value = p
}

/** ---- Export CSV ---- */
function exportCsv() {
  const rows = filteredRows.value
  const headers = ['business', 'content', 'type', 'date', 'status']
  const lines = [
    headers.join(','),
    ...rows.map(r => headers.map(h => {
      const v = r[h] ?? ''
      const needsQuote = /[",\n]/.test(String(v))
      const val = String(v).replace(/"/g, '""')
      return needsQuote ? `"${val}"` : val
    }).join(','))
  ]
  const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' })
  const url = URL.createObjectURL(blob)
  const a = document.createElement('a')
  a.href = url
  a.download = 'posts.csv'
  a.click()
  URL.revokeObjectURL(url)
}

/** ---- Last refreshed text ---- */
const lastRefreshedText = computed(() => {
  if (!lastRefreshedAt.value) return 'Never'
  const ms = Date.now() - lastRefreshedAt.value.getTime()
  const mins = Math.floor(ms / 60000)
  if (mins < 1) return 'Just now'
  if (mins === 1) return '1 minute ago'
  if (mins < 60) return `${mins} minutes ago`
  const hours = Math.floor(mins / 60)
  if (hours === 1) return '1 hour ago'
  if (hours < 24) return `${hours} hours ago`
  const days = Math.floor(hours / 24)
  if (days === 1) return '1 day ago'
  return `${days} days ago`
})

// Methods
function openCreatePostModal() {
  showCreatePostModal.value = true
}

function closeCreatePostModal() {
  showCreatePostModal.value = false
}

function handleUpdateSetting(newData) {
  gbpPostsPageData.settings = newData
}

function handleCreatePost(postData) {
  console.log('Creating post:', postData)
  closeCreatePostModal()
  // Refresh posts after creation
  fetchGbpPosts()
}

function handleDeletePost(row) {
  console.log('Deleting post:', row.id)
  // Implement delete API call here
}

function viewFullImage(imageUrl) {
  window.open(imageUrl, '_blank')
}

/** Trigger fetch when first business is available */
watch(firstBusiness, (biz) => {
  if (biz && biz._gbpAccountId && biz.name) fetchGbpPosts()
}, { immediate: false })
</script>

<style scoped>
@keyframes pulse {

  0%,
  100% {
    opacity: 1;
  }

  50% {
    opacity: .5;
  }
}

/* Line clamp for content */
.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
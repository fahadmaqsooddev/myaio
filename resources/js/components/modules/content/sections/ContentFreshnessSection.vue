<template>
  <div class="bg-[#131327] rounded-lg border border-[#515151] p-8 w-full">
    <div class="p-6"> 
      <div class="flex items-start gap-4">
        <!-- icon + small circular score -->
        <div class="flex items-center gap-3">
          <div class="p-2 rounded-lg bg-gray-700">
            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
            </svg>
          </div>

          <div class="flex items-center">
            <div class="ml-4">
              <h4 class="text-lg font-bold text-white">Content Freshness</h4>
              <p class="text-sm text-gray-300">
                {{ data?.your_freshness_status === 'Not Enough Data' 
                  ? 'Neutral assessment based on available data. Unable to determine precise content age.' 
                  : 'Reflects how up-to-date the content is, ensuring relevance and alignment with current information and trends.' 
                }}
              </p>
            </div>
          </div>
        </div>

        <!-- circular progress on right -->
        <div class="ml-auto">
          <div class="relative w-20 h-20">
            <svg class="w-20 h-20 transform -rotate-90" viewBox="0 0 36 36">
              <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                fill="none" stroke="#4b5563" stroke-width="2" />
              <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                fill="none" :stroke="circleColor" stroke-width="2" :stroke-dasharray="`${displayScore}, 100`" />
            </svg>
            <div class="absolute inset-0 flex items-center justify-center">
              <span class="text-base font-semibold text-white">{{ displayScore || '--' }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-8">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-500 mx-auto"></div>
        <p class="mt-2 text-sm text-gray-300">Analyzing content freshness...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="text-center py-8">
        <p class="text-red-400 text-sm">{{ error }}</p>
        <button @click="fetchData" class="mt-2 px-3 py-1 bg-blue-600 text-white rounded text-sm">
          Retry
        </button>
      </div>

      <!-- Content -->
      <div v-else>
        <!-- Freshness info -->
        <div class="mt-6 grid grid-cols-2 gap-8">
          <div>
            <div class="text-sm text-gray-300 mb-2">Your freshness</div>
            <div class="flex items-center">
              <div class="w-2 h-2 rounded-full mr-2" :class="freshnessColor"></div>
              <span class="text-base font-semibold" :class="data?.your_freshness_status === 'Not Enough Data' ? 'text-gray-400' : 'text-white'">
                {{ data?.your_freshness_status === 'Not Enough Data' ? 'Neutral (Limited Data)' : (data?.your_freshness_status || 'Unknown') }}
              </span>
            </div>
            <div v-if="data?.your_freshness_status === 'Not Enough Data'" class="text-xs text-gray-400 mt-1">
              Score based on available data (neutral assessment)
            </div>
          </div>
          <div>
            <div class="text-sm text-gray-300 mb-2">Average SERP age in days</div>
            <div class="text-base font-bold text-white">{{ data?.average_serp_age_days ?? '--' }} days</div>
          </div>
        </div>

        <!-- SERP URLs content -->
        <div class="mt-6">
          <div class="text-sm text-gray-300 mb-4">SERP URL</div>
          <div class="bg-[#1a1a2e] border border-gray-600 rounded-lg overflow-auto" style="max-height: 400px;">
            <div v-if="data?.serp_urls?.length" class="divide-y divide-gray-600">
              <div 
                v-for="url in data.serp_urls" 
                :key="url.url"
                class="p-4 flex justify-between items-center hover:bg-gray-700"
              >
                <a :href="url.url" target="_blank" class="text-blue-400 hover:text-blue-300 text-sm flex-1 mr-4">
                  {{ url.url }}
                </a>
                <span class="text-sm text-gray-400 whitespace-nowrap">{{ url.date }}</span>
              </div>
            </div>
            <div v-else class="p-8 text-center text-gray-400">
              <div class="flex flex-col items-center">
                <svg class="w-12 h-12 text-gray-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p class="text-sm text-gray-400 mb-2">SERP data not available</p>
                <p class="text-xs text-gray-500">This may be due to API limitations or processing delays</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, inject } from 'vue'
import axios from 'axios'

const props = defineProps({
  analysisId: {
    type: [String, Number],
    required: false
  }
})

// Inject analysis data from parent if available
const analysis = inject('analysis', null)
const makeApiCall = inject('makeApiCall', null)

const data = ref(null)
const loading = ref(false)
const error = ref(null)

const displayScore = computed(() => {
  // Prioritize API response score for consistency
  if (data.value?.score !== null && data.value?.score !== undefined) {
    const score = parseFloat(data.value.score)
    return isNaN(score) ? null : Math.round(score)
  }
  // Fallback to parent analysis data if API score not available
  if (analysis?.value?.content_freshness !== null && analysis?.value?.content_freshness !== undefined) {
    const score = parseFloat(analysis.value.content_freshness)
    return isNaN(score) ? null : Math.round(score)
  }
  return null
})

const circleColor = computed(() => {
  const score = displayScore.value
  if (score === null || score === undefined) return '#6b7280' // gray for no data
  if (score >= 90) return '#10b981' // green
  if (score >= 80) return '#22c55e' // green
  if (score >= 70) return '#84cc16' // lime
  if (score >= 60) return '#eab308' // yellow
  if (score >= 50) return '#f59e0b' // amber
  if (score >= 40) return '#f97316' // orange
  return '#ef4444' // red
})

const freshnessColor = computed(() => {
  const status = data.value?.your_freshness_status
  if (status === 'Ultra Recent' || status === 'Very Recent') return 'bg-green-500'
  if (status === 'Recent' || status === 'Fairly Recent') return 'bg-yellow-500'
  if (status === 'Moderately Fresh') return 'bg-orange-500'
  if (status === 'Not Enough Data') return 'bg-blue-400' // Blue for neutral/limited data
  return 'bg-red-500'
})

const getAuthToken = () => localStorage.getItem('token') || ''

const fetchData = async () => {
  if (!props.analysisId && !analysis?.value?.id) {
    error.value = 'No analysis ID provided'
    return
  }

  const id = props.analysisId || analysis.value.id
  loading.value = true
  error.value = null

  try {
    // Always try direct API call first to get fresh data
    console.log('Making direct API call to content-freshness endpoint for ID:', id)
    const response = await axios.get(`/api/content/content-quality/${id}/content-freshness`, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })

    console.log('Content Freshness API response status:', response.status)
    console.log('Content Freshness API response data:', response.data)

    if (response.data?.success) {
      data.value = response.data.data
      console.log('Content Freshness data received:', data.value)
      
      // Check if we have detailed data
      const hasDetailedData = data.value?.your_freshness_status && 
                             data.value?.your_freshness_status !== 'Not Enough Data' &&
                             data.value?.your_freshness_status !== '-'
      
      // Log missing data but don't treat it as an error
      if (!hasDetailedData && (data.value?.score || analysis?.value?.content_freshness)) {
        console.log('Score exists but detailed freshness data is limited - this is acceptable')
        // This is normal - score can exist without detailed data
      }
      
      // Log missing SERP data but don't treat it as an error
      if (!data.value?.serp_urls?.length && (data.value?.score || analysis?.value?.content_freshness)) {
        console.log('Score exists but SERP data is not available - this is acceptable')
        // This is normal - score can exist without SERP data
      }
    } else {
      console.log('API returned error:', response.data?.message)
      error.value = response.data?.message || 'Failed to fetch content freshness data'
    }
  } catch (err) {
    console.error('Error fetching content freshness:', err)
    console.error('Error details:', err.response?.data)
    error.value = err.response?.data?.message || 'Failed to fetch content freshness data'
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchData()
})
</script>

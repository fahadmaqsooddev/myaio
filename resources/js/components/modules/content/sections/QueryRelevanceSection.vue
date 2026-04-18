<template>
  <div class="bg-[#131327] rounded-lg border border-[#515151] p-8 w-full">
    <div class="p-6">
      <div class="flex items-start gap-4">
        <!-- icon + small circular score -->
        <div class="flex items-center gap-3">
          <div class="p-2 rounded-lg bg-gray-700">
            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
            </svg>
          </div>

          <div class="flex items-center">
            <div class="ml-4">
              <h4 class="text-lg font-bold text-white">Query Relevance</h4>
              <p class="text-sm text-gray-300">Evaluates the alignment between your target keyword and page URL with the page title and headings, ensuring they work together to effectively address user intent and search queries.</p>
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
              <span class="text-base font-semibold text-white">{{ displayScore }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-8">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-500 mx-auto"></div>
        <p class="mt-2 text-sm text-gray-300">Analyzing query relevance...</p>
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
        <!-- Relevance scores -->
        <div class="mt-6 grid grid-cols-2 gap-8">
          <div>
            <div class="text-sm text-gray-300 mb-2">Title relevance</div>
            <div class="text-4xl font-bold text-white">{{ data?.title_relevance_score || 0 }}</div>
          </div>
          <div>
            <div class="text-sm text-gray-300 mb-2">Headings relevance</div>
            <div class="text-4xl font-bold text-white">{{ data?.headings_relevance_score || 0 }}</div>
          </div>
        </div>

        <!-- Title section -->
        <div class="mt-8">
          <div class="text-sm text-gray-300 mb-2">Title</div>
          <div class="text-base text-white bg-[#1a1a2e] p-3 rounded-lg">
            {{ data?.page_title || 'No title found' }}
          </div>
        </div>

        <!-- Headings section -->
        <div class="mt-6">
          <div class="text-sm text-gray-300 mb-4">Headings</div>
          <div class="bg-[#1a1a2e] rounded-lg p-4 max-h-80 overflow-y-auto">
            <div v-if="!data?.headings_data?.length" class="text-gray-400 text-center py-4">
              No headings found
            </div>
            <ul v-else class="space-y-2">
              <li 
                v-for="(heading, index) in data.headings_data" 
                :key="index"
                class="text-sm text-gray-300 py-1"
              >
                {{ heading }}
              </li>
            </ul>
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
  // Get score from parent analysis data to match ScholarGradesSection
  if (analysis?.value?.query_relevance) {
    return Math.round(parseFloat(analysis.value.query_relevance) || 0)
  }
  return data.value?.overall_relevance_score || 0
})

const circleColor = computed(() => {
  const score = displayScore.value
  if (score >= 80) return '#10b981' // green
  if (score >= 60) return '#f59e0b' // yellow
  if (score >= 40) return '#f97316' // orange
  return '#ef4444' // red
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
    let response
    if (makeApiCall) {
      response = await makeApiCall('query-relevance')
    } else {
      response = await axios.get(`/api/content/content-quality/${id}/query-relevance`, {
        headers: {
          'Authorization': `Bearer ${getAuthToken()}`,
          'Accept': 'application/json'
        }
      })
    }

    if (response.data?.success) {
      data.value = response.data.data
    } else {
      error.value = response.data?.message || 'Failed to fetch query relevance data'
    }
  } catch (err) {
    console.error('Error fetching query relevance:', err)
    error.value = err.response?.data?.message || 'Failed to fetch query relevance data'
  } finally {
    loading.value = false

  }
}

onMounted(() => {
  fetchData()
})
</script>

<template>
  <div class="bg-[#131327] rounded-lg border border-[#515151] p-8 w-full">
    <div class="p-6">
      <div class="flex items-start gap-4">
        <!-- icon + small circular score -->
        <div class="flex items-center gap-3">
          <div class="p-2 rounded-lg bg-gray-700">
            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
          </div>

          <div class="flex items-center">
            <div class="ml-4">
              <h4 class="text-lg font-bold text-white">User Intent Alignment</h4>
              <p class="text-sm text-gray-300">{{ data?.description || 'Analyzing user intent alignment...' }}</p>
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
        <p class="mt-2 text-sm text-gray-300">Analyzing user intent...</p>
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
        <!-- Content type info -->
        <div class="mt-6 grid grid-cols-2 gap-8">
          <div>
            <div class="text-sm text-gray-300 mb-2">Your content type</div>
            <div class="text-base font-bold text-white">{{ data?.your_content_type || 'Unknown' }}</div>
          </div>
          <div>
            <div class="text-sm text-gray-300 mb-2">SERP dominant content type</div>
            <div class="text-base font-bold text-white">{{ data?.serp_dominant_content_type || 'Unknown' }}</div>
          </div>
        </div>

        <!-- SERP URLs table -->
        <div class="mt-6">
          <div class="bg-[#1a1a2e] border border-gray-600 rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-600">
                <thead class="bg-gray-700">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                      SERP URL
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                      Content type
                    </th>
                  </tr>
                </thead>
                <tbody class="bg-[#1a1a2e] divide-y divide-gray-600">
                  <tr v-if="!data?.serp_urls_data?.length" class="hover:bg-gray-700">
                    <td colspan="2" class="px-6 py-8 text-center text-gray-400">
                      No SERP data available
                    </td>
                  </tr>
                  <tr v-else v-for="item in data.serp_urls_data" :key="item.url" class="hover:bg-gray-700">
                    <td class="px-6 py-4 whitespace-nowrap">
                      <a :href="item.url" target="_blank" class="text-blue-400 hover:text-blue-300 text-sm">
                        {{ item.url }}
                      </a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                      {{ item.contentType }}
                    </td>
                  </tr>
                </tbody>
              </table>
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
  // Use parent analysis data to match ScholarGradesSection
  if (analysis?.value?.user_intent !== null && analysis?.value?.user_intent !== undefined) {
    return Math.round(parseFloat(analysis.value.user_intent) || 0)
  }
  // Fallback to API response score if parent data not available
  if (data.value?.score) {
    return Math.round(parseFloat(data.value.score) || 0)
  }
  return 0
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
  loading.value = true
  error.value = null

  try {
    let response
    if (makeApiCall) {
      response = await makeApiCall('user-intent')
    } else {
      if (!props.analysisId && !analysis?.value?.id) {
        error.value = 'No analysis ID provided'
        return
      }
      
      const id = props.analysisId || analysis.value.id
      response = await axios.get(`/api/content/content-quality/${id}/user-intent`, {
        headers: {
          'Authorization': `Bearer ${getAuthToken()}`,
          'Accept': 'application/json'
        }
      })
    }

    if (response.data?.success) {
      data.value = response.data.data
    } else {
      error.value = response.data?.message || 'Failed to fetch user intent data'
    }
  } catch (err) {
    console.error('Error fetching user intent:', err)
    error.value = err.response?.data?.message || 'Failed to fetch user intent data'
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchData()
})
</script>

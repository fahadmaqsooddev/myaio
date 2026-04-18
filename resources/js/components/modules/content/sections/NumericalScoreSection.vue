<template>
  <div class="bg-[#131327] rounded-lg border border-[#515151] p-8 w-full">
    <div class="p-6">
      <div class="flex items-start gap-4">
        <!-- icon + small circular score -->
        <div class="flex items-center gap-3">
          <div class="p-2 rounded-lg bg-gray-700">
            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M2 5a2 2 0 012-2h8a2 2 0 012 2v10a2 2 0 002 2H4a2 2 0 01-2-2V5zm3 1h6v4H5V6zm6 6H5v2h6v-2z" clip-rule="evenodd"/>
              <path d="M15 7h1a2 2 0 012 2v5.5a1.5 1.5 0 01-3 0V9a1 1 0 00-1-1h-1v4.5a1.5 1.5 0 01-3 0V8a1 1 0 011-1z"/>
            </svg>
          </div>

          <div class="flex items-center">
            <div class="ml-4">
              <h4 class="text-lg font-bold text-white">Numerical Score</h4>
              <p class="text-sm text-gray-300">Reviews the presence, accuracy, and clarity of numerical data, reinforcing information with quantifiable insights where applicable.</p>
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
        <p class="mt-2 text-sm text-gray-300">Analyzing numerical content...</p>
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
        <!-- Stats counters -->
        <div class="mt-6 grid grid-cols-2 gap-8">
          <div>
            <div class="text-sm text-gray-300 mb-2">Total words</div>
            <div class="text-4xl font-bold text-white">{{ data?.total_words || 0 }}</div>
          </div>
          <div>
            <div class="text-sm text-gray-300 mb-2">Numbers found</div>
            <div class="text-4xl font-bold text-white">{{ data?.numbers_found || 0 }}</div>
          </div>
        </div>

        <!-- Numerical density progress bar -->
        <div class="mt-6">
          <div class="text-sm text-gray-300 mb-4">Numerical density</div>
          <div class="relative w-full h-3 bg-gray-700 rounded-full overflow-hidden">
            <!-- Progress gradient bar -->
            <div class="absolute inset-0 bg-gradient-to-r from-red-400 via-yellow-400 via-orange-400 to-green-400"></div>
            <!-- Progress indicator -->
            <div class="absolute top-0 h-full w-1 bg-black" :style="`left: ${densityPercentage}%;`"></div>
          </div>
          <!-- Scale labels -->
          <div class="flex justify-between text-xs text-gray-400 mt-2">
            <span>0%</span>
            <span>0.5%</span>
            <span>1%</span>
            <span>1.5%</span>
            <span>2%</span>
            <span class="font-medium text-white">2.5% or more</span>
          </div>
          <!-- Current density display -->
          <div class="text-center mt-2">
            <span class="text-sm font-medium text-gray-300">
              Current density: {{ (data?.numerical_density || 0).toFixed(2) }}%
            </span>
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
  if (analysis?.value?.numerical_score) {
    return Math.round(parseFloat(analysis.value.numerical_score) || 0)
  }
  return data.value?.numerical_score || 0
})

const circleColor = computed(() => {
  const score = displayScore.value
  if (score >= 80) return '#10b981' // green
  if (score >= 60) return '#f59e0b' // yellow
  if (score >= 40) return '#f97316' // orange
  return '#ef4444' // red
})

const densityPercentage = computed(() => {
  if (!data.value?.numerical_density) return 0
  const density = data.value.numerical_density
  // Scale to percentage on the progress bar (2.5% = 100% of bar)
  return Math.min((density / 2.5) * 100, 100)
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
      response = await makeApiCall('numerical-score')
    } else {
      response = await axios.get(`/api/content/content-quality/${id}/numerical-score`, {
        headers: {
          'Authorization': `Bearer ${getAuthToken()}`,
          'Accept': 'application/json'
        }
      })
    }

    if (response.data?.success) {
      data.value = response.data.data
    } else {
      error.value = response.data?.message || 'Failed to fetch numerical score data'
    }
  } catch (err) {
    console.error('Error fetching numerical score:', err)
    error.value = err.response?.data?.message || 'Failed to fetch numerical score data'
  } finally {
    loading.value = false

  }
}

onMounted(() => {
  fetchData()
})
</script>

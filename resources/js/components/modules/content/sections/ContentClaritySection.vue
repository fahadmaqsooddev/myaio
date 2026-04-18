<template>
  <div class="bg-[#131327] rounded-lg border border-[#515151] p-8 w-full">
    <!-- Header with icon and score -->
    <div class="flex items-center justify-between mb-6">
      <div class="flex items-center">
        <h4 class="text-lg font-bold text-white mb-4">Content clarity</h4>
      </div>
      
      <!-- Circular Progress -->
      <div class="relative w-20 h-20">
        <svg class="w-20 h-20 transform -rotate-90" viewBox="0 0 36 36">
          <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
            fill="none" stroke="#4b5563" stroke-width="2" />
          <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
            fill="none" :stroke="circleColor" stroke-width="2" :stroke-dasharray="`${displayScore}, 100`" />
        </svg>
        <div class="absolute inset-0 flex items-center justify-center">
          <span class="text-sm font-semibold text-white">{{ displayScore || '--' }}</span>
        </div>
      </div>
    </div>

    <!-- Description -->
    <p class="text-sm text-gray-300 mb-8">
      Measures how easy the content is to read and understand, ensuring ideas are clearly communicated without ambiguity.
    </p>

    <!-- Loading State -->
    <div v-if="loading" class="text-center py-4">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-500 mx-auto"></div>
      <p class="mt-2 text-sm text-gray-300">Analyzing content clarity...</p>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="text-center py-4">
      <p class="text-red-400 text-sm">{{ error }}</p>
      <button @click="fetchData" class="mt-2 px-3 py-1 bg-blue-600 text-white rounded text-sm">
        Retry
      </button>
    </div>

    <!-- Metrics -->
    <div v-else class="space-y-4">
      <div class="flex justify-between items-center py-2">
        <span class="text-gray-300 text-sm">Unnecessary words</span>
        <span class="text-xl font-bold text-white">{{ data?.unnecessary_words ?? '--' }}</span>
      </div>
      <div class="flex justify-between items-center py-2">
        <span class="text-gray-300 text-sm">Word salience</span>
        <span class="text-xl font-bold text-white">{{ data?.word_salience ?? '--' }}</span>
      </div>
      <div class="flex justify-between items-center py-2">
        <span class="text-gray-300 text-sm">Pronoun review</span>
        <span class="text-xl font-bold text-white">{{ data?.pronoun_review ?? '--' }}</span>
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

// Inject analysis data and API helper from parent
const analysis = inject('analysis', null)
const makeApiCall = inject('makeApiCall', null)

const data = ref(null)
const loading = ref(false)
const error = ref(null)

const displayScore = computed(() => {
  // Get score from parent analysis data to match ScholarGradesSection
  if (analysis?.value?.content_clarity !== null && analysis?.value?.content_clarity !== undefined) {
    const score = parseFloat(analysis.value.content_clarity)
    return isNaN(score) ? null : Math.round(score)
  }
  if (data.value?.score !== null && data.value?.score !== undefined) {
    const score = parseFloat(data.value.score)
    return isNaN(score) ? null : Math.round(score)
  }
  return null
})

const circleColor = computed(() => {
  const score = displayScore.value
  if (score === null || score === undefined) return '#6b7280' // gray for no data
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
    if (makeApiCall) {
      // Use the provided API helper from parent (handles both shared and private)
      const response = await makeApiCall('content-clarity')
      
      if (response.data?.success) {
        data.value = response.data.data
      } else {
        error.value = response.data?.message || 'Failed to fetch content clarity data'
      }
    } else {
      // Fallback to direct API call (for backward compatibility)
      if (!props.analysisId && !analysis?.value?.id) {
        error.value = 'No analysis ID provided'
        return
      }
      
      const id = props.analysisId || analysis.value.id
      const response = await axios.get(`/api/content/content-quality/${id}/content-clarity`, {
        headers: {
          'Authorization': `Bearer ${getAuthToken()}`,
          'Accept': 'application/json'
        }
      })

      if (response.data?.success) {
        data.value = response.data.data
      } else {
        error.value = response.data?.message || 'Failed to fetch content clarity data'
      }
    }
  } catch (err) {
    console.error('Error fetching content clarity:', err)
    error.value = err.response?.data?.message || 'Failed to fetch content clarity data'
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchData()
})
</script>

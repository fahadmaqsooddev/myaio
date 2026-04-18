<template>
  <div class="bg-[#131327] rounded-lg border border-[#515151] p-8 w-full">
    <div class="p-6">
      <div class="flex items-start gap-4">
        <!-- icon + small circular score -->
        <div class="flex items-center gap-3">
          <div class="p-2 rounded-lg bg-gray-700">
            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
              <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
            </svg>
          </div>

          <div class="flex items-center">
            <div class="ml-4">
              <h4 class="text-lg font-bold text-white">Human effort</h4>
              <p class="text-sm text-gray-300">Evaluates the level of human touch, originality, and care invested, aiming for content that resonates authentically with users.</p>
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
        <p class="mt-2 text-sm text-gray-300">Analyzing human effort...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="text-center py-8">
        <p class="text-red-400 text-sm">{{ error }}</p>
        <button @click="fetchData" class="mt-2 px-3 py-1 bg-blue-600 text-white rounded text-sm">
          Retry
        </button>
      </div>

      <!-- Tab Navigation -->
      <div v-else class="mt-6">
        <div class="flex border-b border-gray-600 overflow-x-auto">
          <button
            v-for="tab in dynamicTabs"
            :key="tab.key"
            @click="activeTab = tab.key"
            :class="[
              'px-4 py-2 text-sm font-medium whitespace-nowrap',
              activeTab === tab.key
                ? 'border-b-2 border-blue-400 text-blue-400'
                : 'text-gray-400 hover:text-gray-300'
            ]"
          >
            {{ tab.label }}
          </button>
        </div>

        <!-- Tab Content Panels -->
        <div class="mt-4 bg-[#1a1a2e] border border-gray-600 rounded-lg overflow-auto" style="max-height: 320px;">
          <HumanEffortTabContent :active-tab="activeTab" :data="data" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, inject } from 'vue'
import axios from 'axios'
import HumanEffortTabContent from './HumanEffortTabContent.vue'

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
const activeTab = ref('lists')

const displayScore = computed(() => {
  // Get score from parent analysis data to match ScholarGradesSection
  if (analysis?.value?.human_effort !== null && analysis?.value?.human_effort !== undefined) {
    const score = parseFloat(analysis.value.human_effort)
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

// Dynamic tabs that update based on actual data
const dynamicTabs = computed(() => [
  { key: 'lists', label: `Lists (${data.value?.lists?.count ?? '--'})` },
  { key: 'tables', label: `Tables (${data.value?.tables?.count ?? '--'})` },
  { key: 'images', label: `Images (${data.value?.images?.count ?? '--'})` },
  { key: 'videos', label: `Videos (${data.value?.videos?.count ?? '--'})` },
  { key: 'schemas', label: `Unique schemas (${data.value?.unique_schemas?.count ?? '--'})` }
])

const getAuthToken = () => localStorage.getItem('token') || ''

const fetchData = async () => {
  loading.value = true
  error.value = null
  

  try {
    let response
    if (makeApiCall) {
      response = await makeApiCall('human-effort')
    } else {
      if (!props.analysisId && !analysis?.value?.id) {
        error.value = 'No analysis ID provided'
        return
      }
      
      const id = props.analysisId || analysis.value.id
      response = await axios.get(`/api/content/content-quality/${id}/human-effort`, {
        headers: {
          'Authorization': `Bearer ${getAuthToken()}`,
          'Accept': 'application/json'
        }
      })
    }

    if (response.data?.success) {
      data.value = response.data.data
    } else {
      error.value = response.data?.message || 'Failed to fetch human effort data'
    }
  } catch (err) {
    console.error('Error fetching human effort:', err)
    error.value = err.response?.data?.message || 'Failed to fetch human effort data'
  } finally {
    loading.value = false
    
  }
}

onMounted(() => {
  fetchData()
})
</script>

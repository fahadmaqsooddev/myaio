<template>
  <div class="bg-[#131327] rounded-lg border border-[#515151] p-8 w-full">
    <div class="p-6">
      <div class="flex items-start gap-4">
        <!-- icon + small circular score -->
        <div class="flex items-center gap-3">
          <div class="p-2 rounded-lg bg-gray-700">
            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M3 6a3 3 0 013-3h10a1 1 0 01.8 1.6L14.25 8l2.55 3.4A1 1 0 0116 13H6a1 1 0 00-1 1v3a1 1 0 11-2 0V6z" clip-rule="evenodd"/>
            </svg>
          </div>

          <div class="flex items-center">
            <div class="ml-4">
              <h4 class="text-lg font-bold text-white">Factuality</h4>
              <p class="text-sm text-gray-300">Measures how accurately the content aligns with its topic, ensuring concepts and language reflect a deep understanding.</p>
            </div>
          </div>
        </div>

        <!-- circular progress on right -->
        <div class="ml-auto">
          <div class="relative w-16 h-16">
            <svg class="w-16 h-16 -rotate-90" viewBox="0 0 36 36">
              <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831" fill="none" stroke="#eef2ff" stroke-width="3"/>
              <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831" fill="none" :stroke="circleColor" stroke-width="3" :stroke-dasharray="`${displayScore},100`"/>
            </svg>
            <div class="absolute inset-0 flex items-center justify-center">
              <span class="text-sm font-semibold text-white">{{ displayScore || '--' }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-8">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-500 mx-auto"></div>
        <p class="mt-2 text-sm text-gray-300">Analyzing factuality...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="text-center py-8">
        <p class="text-red-400 text-sm">{{ error }}</p>
        <button @click="fetchData" class="mt-2 px-3 py-1 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">
          <i class="fas fa-redo mr-1"></i>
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
          <FactualityTabContent :active-tab="activeTab" :data="data" @refresh-data="fetchData" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, inject } from 'vue'
import axios from 'axios'
import FactualityTabContent from './FactualityTabContent.vue'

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
const activeTab = ref('total')

const displayScore = computed(() => {
  // Get score from parent analysis data to match ScholarGradesSection
  if (analysis?.value?.factuality !== null && analysis?.value?.factuality !== undefined) {
    const score = parseFloat(analysis.value.factuality)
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

const dynamicTabs = computed(() => {
  console.log('Computing dynamicTabs with data:', data.value)
  return [
    { key: 'total', label: `Total triples (${data.value?.total_triples?.count ?? '--'})` },
    { key: 'eav', label: `EAV triples (${data.value?.eav_triples?.count ?? '--'})` },
    { key: 'spo', label: `SPO triples (${data.value?.spo_triples?.count ?? '--'})` },
    { key: 'numerical', label: `Numerical triples (${data.value?.numerical_triples?.count ?? '--'})` },
    { key: 'semantic', label: `Semantic triples (${data.value?.semantic_triples?.count ?? '--'})` }
  ]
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
    console.log('Making direct API call to factuality endpoint for ID:', id)
    const response = await axios.get(`/api/content/content-quality/${id}/factuality`, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })
    
    console.log('Factuality API response status:', response.status)
    console.log('Factuality API response data:', response.data)

    if (response.data?.success) {
      data.value = response.data.data
      console.log('Factuality data received:', data.value)
      
      // Check if we have real detailed data
      if (data.value) {
        const hasData = data.value.total_triples?.count > 0 || 
                       data.value.eav_triples?.count > 0 || 
                       data.value.spo_triples?.count > 0 || 
                       data.value.numerical_triples?.count > 0 || 
                       data.value.semantic_triples?.count > 0
        
        // If we have a score but no detailed data, show appropriate message
        if (!hasData && (data.value.score || analysis?.value?.factuality)) {
          console.log('Score exists but no detailed analysis data found')
          error.value = 'Factuality score is available but detailed analysis data is not yet processed. The analysis may still be running.'
        } else if (!hasData && !data.value.score && !analysis?.value?.factuality) {
          console.log('No data and no score found')
          error.value = 'Factuality analysis data is not available yet. Please try again later.'
        }
      }
    } else {
      console.log('API returned error:', response.data?.message)
      error.value = response.data?.message || 'Failed to fetch factuality data'
    }
  } catch (err) {
    console.error('Error fetching factuality:', err)
    console.error('Error details:', err.response?.data)
    error.value = err.response?.data?.message || 'Failed to fetch factuality data'
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchData()
})
</script>

<template>
  <div class="bg-[#131327] rounded-lg border border-[#515151] p-8 w-full">
    <div class="p-6">
      <div class="flex items-start gap-4">
        <!-- icon + small circular score -->
        <div class="flex items-center gap-3">
          <div class="p-2 rounded-lg bg-gray-700">
            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M9.243 3.03a1 1 0 01.727 1.213L9.53 6h2.94l.56-2.243a1 1 0 111.94.486L14.53 6H17a1 1 0 110 2h-2.97l-1 4H15a1 1 0 110 2h-2.47l-.56 2.242a1 1 0 11-1.94-.485L10.47 14H7.53l-.56 2.242a1 1 0 11-1.94-.485L5.47 14H3a1 1 0 110-2h2.97l1-4H5a1 1 0 110-2h2.47l.56-2.243a1 1 0 011.213-.727zM9.03 8l-1 4h2.94l1-4H9.03z" clip-rule="evenodd"/>
            </svg>
          </div>

          <div class="flex items-center">
            <div class="ml-4">
              <h4 class="text-lg font-bold text-white">Entities</h4>
              <p class="text-sm text-gray-300">Analyzes the presence and accuracy of key entities that enhance the content's relevance and specificity.</p>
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
        <p class="mt-2 text-sm text-gray-300">Analyzing entities...</p>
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
        <!-- Entities found counter -->
        <div class="mt-6 mb-4">
          <div class="text-sm text-gray-300 mb-2">Entities found</div>
          <div class="text-4xl font-bold text-white">{{ data?.entities_count || 0 }}</div>
        </div>

        <!-- Search box -->
        <div class="mb-6">
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="h-5 w-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
              </svg>
            </div>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search"
              class="block w-full pl-10 pr-3 py-2 border border-gray-600 rounded-md leading-5 bg-[#1a1a2e] placeholder-gray-400 text-white focus:outline-none focus:placeholder-gray-300 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
            />
          </div>
        </div>

        <!-- Entity tags -->
        <div class="flex flex-wrap gap-2">
          <span
            v-for="entity in filteredEntities"
            :key="entity.name"
            :class="[
              'inline-flex items-center px-3 py-1 rounded-full text-sm',
              getEntityColorClass(entity.relevance)
            ]"
          >
            {{ entity.name }}
          </span>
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
const searchQuery = ref('')

const displayScore = computed(() => {
  // Get score from parent analysis data to match ScholarGradesSection
  if (analysis?.value?.entities) {
    return Math.round(parseFloat(analysis.value.entities) || 0)
  }
  return data.value?.entity_score || 0
})

const circleColor = computed(() => {
  const score = displayScore.value
  if (score >= 80) return '#10b981' // green
  if (score >= 60) return '#f59e0b' // yellow
  if (score >= 40) return '#f97316' // orange
  return '#ef4444' // red
})

const filteredEntities = computed(() => {
  if (!data.value?.entities) return []
  
  let entities = data.value.entities
  
  // Filter by search query
  if (searchQuery.value.trim()) {
    entities = entities.filter(entity => 
      entity.name.toLowerCase().includes(searchQuery.value.toLowerCase())
    )
  }
  
  // Sort by relevance (high to low)
  return entities.sort((a, b) => (b.relevance || 0) - (a.relevance || 0))
})

const getEntityColorClass = (relevance) => {
  if (relevance >= 8) return 'bg-green-900 text-green-300'
  if (relevance >= 6) return 'bg-blue-900 text-blue-300'
  if (relevance >= 4) return 'bg-yellow-900 text-yellow-300'
  return 'bg-gray-700 text-gray-300'
}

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
      response = await makeApiCall('entities')
    } else {
      response = await axios.get(`/api/content/content-quality/${id}/entities`, {
        headers: {
          'Authorization': `Bearer ${getAuthToken()}`,
          'Accept': 'application/json'
        }
      })
    }

    if (response.data?.success) {
      data.value = response.data.data
    } else {
      error.value = response.data?.message || 'Failed to fetch entity data'
    }
  } catch (err) {
    console.error('Error fetching entities:', err)
    error.value = err.response?.data?.message || 'Failed to fetch entity data'
  } finally {
    loading.value = false
    
  }
}

onMounted(() => {
  fetchData()
})
</script>

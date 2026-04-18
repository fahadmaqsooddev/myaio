<template>
  <div class="min-h-screen bg-[#131327] text-white">
    <!-- Header Section -->
    <div class="bg-[#131327]">
      <div class="px-4 md:px-6 lg:px-10 py-6 md:py-8 lg:py-10">
        <!-- Back Button - Only show for authenticated users, not public shared views -->
        <div v-if="!route.params.token" @click="goBack" class="flex items-center text-gray-300 cursor-pointer hover:text-white mb-4 md:mb-6 transition-colors">
          <svg class="w-4 h-4 md:w-5 md:h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
          </svg>
          <span class="text-xs md:text-sm font-medium">Go back</span>
        </div>

        <!-- Title Section with Icon -->
        <div class="flex flex-col sm:flex-row items-start gap-3 md:gap-4 mb-4 md:mb-6">
          <!-- Circular Icon -->
          <div class="w-12 h-12 md:w-14 md:h-14 lg:w-16 lg:h-16 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 md:w-7 md:h-7 lg:w-8 lg:h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
              <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
              <path fill-rule="evenodd" d="M4 5a2 2 0 012-2v1a3 3 0 003 3h2a3 3 0 003-3V3a2 2 0 012 2v6h-3.586l-.707.707A1 1 0 0011 12H9a1 1 0 00-.707.293L7.586 13H4V5z" clip-rule="evenodd"/>
            </svg>
          </div>
          
          <!-- Title and URL -->
          <div class="flex-1 min-w-0">
            <h1 class="text-xl md:text-2xl lg:text-3xl font-bold text-white mb-1 md:mb-2 break-words">{{ analysis?.keyword || 'Loading...' }}</h1>
            <a :href="analysis?.url" target="_blank" class="text-blue-400 hover:text-blue-300 underline text-xs md:text-sm break-all">
              {{ analysis?.url || 'Loading...' }}
            </a>
          </div>

          <!-- Action Buttons -->
          <div class="flex items-center gap-3 ml-6 hidden">
            <!-- Show share functionality only for authenticated users -->
            <div v-if="!route.params.token" class="text-right">
              <p class="text-sm text-gray-300 mb-2">
                This page is publicly accessible. Share a direct link and anyone can view the full analysis in their browser—no login required.
              </p>
              <button 
                @click="shareAnalysis"
                class="inline-flex items-center gap-2 px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg transition-colors"
              >
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M15 8a3 3 0 10-2.977-2.63l-4.94 2.47a3 3 0 100 4.319l4.94 2.47a3 3 0 10.895-1.789l-4.94-2.47a3.027 3.027 0 000-.74l4.94-2.47C13.456 7.68 14.19 8 15 8z"/>
                </svg>
                Share
              </button>
            </div>
            <!-- Show public viewing message for shared links -->
            <div v-else class="text-right">
              <p class="text-sm text-gray-300">
                You are viewing a publicly shared analysis
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Content Section -->
    <div class="px-4 md:px-6 lg:px-10 py-6 md:py-8 lg:py-10">
      <!-- Loading State -->
      <div v-if="loading" class="text-center py-8 md:py-12">
        <div class="w-8 h-8 border-2 border-purple-500 border-t-transparent rounded-full animate-spin mx-auto"></div>
        <p class="mt-3 md:mt-4 text-gray-300 text-sm md:text-base">Loading analysis...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="text-center py-8 md:py-12">
        <div class="text-red-400 mb-4">
          <svg class="w-12 h-12 md:w-16 md:h-16 mx-auto" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
          </svg>
        </div>
        <p class="text-red-400 text-sm md:text-base">{{ error }}</p>
        <button @click="loadAnalysis" class="mt-4 px-3 md:px-4 py-1.5 md:py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm md:text-base">
          Retry
        </button>
      </div>

      <!-- Content -->
      <div v-else-if="analysis">
        <!-- Scholar Grades Section -->
        <div class="bg-[#131327] rounded-lg shadow-sm">
          <ScholarGradesSection :scores="dynamicScores" />
        </div>

        <!-- Detailed Analysis Sections -->
        <div class="mt-8 md:mt-10 lg:mt-12 space-y-6 md:space-y-8">
          <h3 class="text-xl md:text-2xl font-semibold text-white mb-6 md:mb-8">Detailed analysis</h3>
          
          <!-- Content Clarity Card -->
          <div class="bg-[#131327] rounded-lg shadow-sm">
            <ContentClaritySection :analysis-id="analysis.id" />
          </div>

          <!-- Factuality Section -->
          <div class="bg-[#131327] rounded-lg shadow-sm">
            <FactualitySection class="mt-6 md:mt-8 lg:mt-10" :analysis-id="analysis.id" />
          </div>

          <!-- Human Effort Section -->
          <div class="bg-[#131327] rounded-lg shadow-sm">
            <HumanEffortSection class="mt-6 md:mt-8 lg:mt-10" :analysis-id="analysis.id" />
          </div>

          <!-- Information Gain Section -->
          <div class="bg-[#131327] rounded-lg shadow-sm">
            <InformationGainSection class="mt-6 md:mt-8 lg:mt-10" :analysis-id="analysis.id" />
          </div>

          <!-- Content Freshness Section -->
          <div class="bg-[#131327] rounded-lg shadow-sm">
            <ContentFreshnessSection class="mt-6 md:mt-8 lg:mt-10" :analysis-id="analysis.id" />
          </div>

          <!-- User Intent Alignment Section -->
          <div class="bg-[#131327] rounded-lg shadow-sm">
            <UserIntentSection class="mt-6 md:mt-8 lg:mt-10" :analysis-id="analysis.id" />
          </div>

          <!-- Entity Section -->
          <div class="bg-[#131327] rounded-lg shadow-sm">
            <EntitySection class="mt-6 md:mt-8 lg:mt-10" :analysis-id="analysis.id" />
          </div>

          <!-- Contextual Flow Section -->
          <div class="bg-[#131327] rounded-lg shadow-sm">
            <ContextualFlowSection class="mt-6 md:mt-8 lg:mt-10" :analysis-id="analysis.id" />
          </div>

          <!-- Numerical Score Section -->
          <div class="bg-[#131327] rounded-lg shadow-sm">
            <NumericalScoreSection class="mt-6 md:mt-8 lg:mt-10" :analysis-id="analysis.id" />
          </div>

          <!-- Query Relevance Section -->
          <div class="bg-[#131327] rounded-lg shadow-sm">
            <QueryRelevanceSection class="mt-6 md:mt-8 lg:mt-10" :analysis-id="analysis.id" />
          </div>

          <!-- Readability Section -->
          <div class="bg-[#131327] rounded-lg shadow-sm">
            <ReadabilitySection class="mt-6 md:mt-8 lg:mt-10" :analysis-id="analysis.id" />
          </div>

          <!-- Entities Section -->
          <div class="bg-[#131327] rounded-lg shadow-sm">
            <EntitiesSection class="mt-6 md:mt-8 lg:mt-10" :analysis-id="analysis.id" />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, nextTick, computed, provide } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axios from 'axios'

// Import all sub-components
import ScholarGradesSection from './sections/ScholarGradesSection.vue'
import ContentClaritySection from './sections/ContentClaritySection.vue'
import FactualitySection from './sections/FactualitySection.vue'
import HumanEffortSection from './sections/HumanEffortSection.vue'
import InformationGainSection from './sections/InformationGainSection.vue'
import ContentFreshnessSection from './sections/ContentFreshnessSection.vue'
import UserIntentSection from './sections/UserIntentSection.vue'
import EntitySection from './sections/EntitySection.vue'
import ContextualFlowSection from './sections/ContextualFlowSection.vue'
import NumericalScoreSection from './sections/NumericalScoreSection.vue'
import QueryRelevanceSection from './sections/QueryRelevanceSection.vue'
import ReadabilitySection from './sections/ReadabilitySection.vue'


const route = useRoute()
const router = useRouter()

// State
const analysis = ref(null)
const detailedData = ref(null)
const loading = ref(true)
const error = ref(null)
const isAnalyzing = ref(false)


// Computed properties for scores - now dynamic based on analysis data
const dynamicScores = computed(() => {
  if (!analysis.value) {
    return {
      overall: null,
      contentClarity: null,
      factuality: null,
      humanEffort: null,
      informationGain: null,
      contentFreshness: null,
      userIntent: null,
      entityScore: null,
      contextualFlow: null,
      numericalContent: null,
      queryRelevance: null,
      readability: null
    }
  }

  const getScoreLabel = (score) => {
    if (score >= 90) return 'Excellent'
    if (score >= 80) return 'Great'
    if (score >= 70) return 'Good'
    if (score >= 60) return 'Average'
    if (score >= 50) return 'Below Average'
    if (score >= 30) return 'Poor'
    return 'Bad'
  }

  const createScoreObject = (value) => {
    if (value === null || value === undefined || value === '') {
      return null
    }
    const numValue = parseFloat(value)
    if (isNaN(numValue)) {
      return null
    }
    return {
      score: numValue,
      label: getScoreLabel(numValue)
    }
  }

  return {
    overall: createScoreObject(analysis.value.overall_score),
    contentClarity: createScoreObject(analysis.value.content_clarity),
    factuality: createScoreObject(analysis.value.factuality),
    humanEffort: createScoreObject(analysis.value.human_effort),
    informationGain: createScoreObject(analysis.value.info_gain),
    contentFreshness: createScoreObject(analysis.value.content_freshness),
    userIntent: createScoreObject(analysis.value.user_intent),
    entityScore: createScoreObject(analysis.value.entity_score),
    contextualFlow: createScoreObject(analysis.value.context_flow),
    numericalContent: createScoreObject(analysis.value.numerical_score),
    queryRelevance: createScoreObject(analysis.value.query_relevance),
    readability: createScoreObject(analysis.value.readability)
  }
})

// Keep the static scores for fallback
const scores = computed(() => dynamicScores.value)

// Helper functions
const getAuthToken = () => localStorage.getItem('token') || ''

const goBack = () => {
  router.push('/dashboard/content/scholar')
}

const showNotification = (message, type = 'info') => {
  const el = document.createElement('div')
  el.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg transition-all duration-300 transform translate-x-full ${
    type === 'success' ? 'bg-green-500 text-white'
    : type === 'error' ? 'bg-red-500 text-white'
    : 'bg-blue-500 text-white'
  }`
  el.textContent = message
  document.body.appendChild(el)
  setTimeout(() => el.classList.remove('translate-x-full'), 100)
  setTimeout(() => {
    el.classList.add('translate-x-full')
    setTimeout(() => el.parentNode && el.parentNode.removeChild(el), 300)
  }, 5000)
}

const loadAnalysis = async () => {
  loading.value = true
  error.value = null
  try {
    // Check if we have pre-loaded detailed data from Scholar.vue
    const preloadedData = sessionStorage.getItem(`analysis_${route.params.id}_detailed_data`)
    if (preloadedData) {
      try {
        detailedData.value = JSON.parse(preloadedData)
        // Clear the session storage after using it
        sessionStorage.removeItem(`analysis_${route.params.id}_detailed_data`)
      } catch (e) {
        console.warn('Failed to parse preloaded data:', e)
      }
    }
    
    let apiUrl, headers
    
    // Check if we're on a shared route by looking at the route name or path
    const isSharedRoute = route.name === 'shared-content-quality' || route.path.includes('/shared/content-quality/')
    
    if (isSharedRoute && route.params.token) {
      // Public shared analysis - no authentication required
      apiUrl = `/api/shared/content-quality/${route.params.token}`
      headers = {
        Accept: 'application/json'
      }
    } else {
      // Private analysis - requires authentication
      apiUrl = `/api/content/content-quality/${route.params.id}`
      headers = {
        Authorization: `Bearer ${getAuthToken()}`,
        Accept: 'application/json'
      }
    }
    
    const res = await axios.get(apiUrl, { headers })
    
    if (res.data?.success) {
      analysis.value = res.data.data
      
      // If we don't have preloaded data, fetch it now
      if (!detailedData.value && !isSharedRoute) {
        await loadDetailedData()
      }
    } else {
      error.value = res.data?.message || 'Failed to load analysis'
    }
  } catch (err) {
    console.error('Error loading analysis:', err)
    if (err.response?.status === 404) {
      error.value = 'Analysis not found or link has expired'
    } else {
      error.value = err?.response?.data?.message || 'Failed to load analysis'
    }
  } finally {
    loading.value = false
  }
}

// Load detailed analysis data
const loadDetailedData = async () => {
  try {
    const res = await axios.get(`/api/content/content-quality/${route.params.id}/complete`, {
      headers: {
        Authorization: `Bearer ${getAuthToken()}`,
        Accept: 'application/json'
      }
    })
    
    if (res.data?.success) {
      detailedData.value = res.data.data.detailed_data
    }
  } catch (err) {
    console.error('Error loading detailed data:', err)
    detailedData.value = null
  }
}

const analyzeAgain = async () => {
  if (!analysis.value) return
  isAnalyzing.value = true
  try {
    const res = await axios.post(
      '/api/content/content-quality/analyze',
      {
        keyword: analysis.value.keyword,
        url: analysis.value.url,
        country_code: analysis.value.country_code || 'US',
        language: analysis.value.language || 'en'
      },
      {
        headers: {
          Authorization: `Bearer ${getAuthToken()}`,
          Accept: 'application/json',
          'Content-Type': 'application/json'
        }
      }
    )

    if (res.data?.success) {
      await loadAnalysis()
      showNotification('Analysis updated successfully!', 'success')
    } else {
      showNotification(res.data?.message || 'Analysis failed', 'error')
    }
  } catch (err) {
    console.error('Re-analysis error:', err)
    showNotification('Analysis failed: ' + (err?.response?.data?.message || err.message), 'error')
  } finally {
    isAnalyzing.value = false
  }
}

const shareAnalysis = async () => {
  try {
    // Only allow sharing for authenticated users with analysis ID
    if (!route.params.id) {
      showNotification('Unable to share this analysis', 'error')
      return
    }

    // Generate share link via API
    const response = await axios.post(`/api/content/content-quality/${route.params.id}/share`, {}, {
      headers: {
        Authorization: `Bearer ${getAuthToken()}`,
        Accept: 'application/json'
      }
    })

    if (response.data.success) {
      const shareUrl = response.data.data.share_url
      await navigator.clipboard.writeText(shareUrl)
      showNotification('Public analysis link copied! Anyone can view this analysis without login.', 'success')
    } else {
      throw new Error(response.data.message || 'Failed to generate share link')
    }
  } catch (error) {
    console.error('Share error:', error)
    if (error.response?.data?.message) {
      showNotification(error.response.data.message, 'error')
    } else {
      showNotification('Failed to generate share link', 'error')
    }
  }
}


// Helper function for child components to get pre-loaded data
const makeApiCall = async (endpoint) => {
  // Check if we have pre-loaded detailed data
  if (detailedData.value) {
    // Map endpoint to detailed data key
    const endpointMap = {
      'content-clarity': 'content_clarity',
      'factuality': 'factuality',
      'human-effort': 'human_effort',
      'information-gain': 'information_gain',
      'content-freshness': 'content_freshness',
      'user-intent': 'user_intent',
      'entities': 'entities',
      'contextual-flow': 'contextual_flow',
      'numerical-score': 'numerical_score',
      'query-relevance': 'query_relevance',
      'readability': 'readability'
    }
    
    const dataKey = endpointMap[endpoint]
    if (dataKey && detailedData.value[dataKey]) {
      // Return a mock response that matches the API response format
      return {
        data: {
          success: true,
          data: detailedData.value[dataKey]
        }
      }
    }
  }
  
  // Fallback to API call if no pre-loaded data
  let apiUrl, headers

  // Check if we're on a shared route by looking at the route name or path
  const isSharedRoute = route.name === 'shared-content-quality' || route.path.includes('/shared/content-quality/')

  if (isSharedRoute && route.params.token) {
    // Public shared analysis - no authentication required
    apiUrl = `/api/shared/content-quality/${route.params.token}/${endpoint}`
    headers = {
      'Accept': 'application/json'
    }
  } else {
    // Private analysis - requires authentication
    apiUrl = `/api/content/content-quality/${route.params.id}/${endpoint}`
    headers = {
      'Authorization': `Bearer ${getAuthToken()}`,
      'Accept': 'application/json'
    }
  }

  return axios.get(apiUrl, { headers })
}

// Provide analysis data and API helper to child components
provide('analysis', analysis)
provide('shareToken', computed(() => route.params.token || null))
provide('isSharedView', computed(() => !!route.params.token))
provide('makeApiCall', makeApiCall)

onMounted(async () => {
  await loadAnalysis()
  await nextTick()
})
</script>

<style scoped>
/* Custom styles for the detail page */
</style>

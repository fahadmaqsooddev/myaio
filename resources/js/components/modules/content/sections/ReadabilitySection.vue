<template>
  <div class="bg-[#131327] rounded-lg border border-[#515151] p-8 w-full">
    <div class="p-6">
      <div class="flex items-start gap-4">
        <!-- icon + small circular score -->
        <div class="flex items-center gap-3">
          <div class="p-2 rounded-lg bg-gray-700">
            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M9 3a1 1 0 012 0v5.5a.5.5 0 001 0V4a1 1 0 112 0v4.5a.5.5 0 001 0V6a1 1 0 112 0v6a2 2 0 11-4 0V9a1 1 0 10-2 0v3a2 2 0 11-4 0V3z" clip-rule="evenodd"/>
            </svg>
          </div>

          <div class="flex items-center">
            <div class="ml-4">
              <h4 class="text-lg font-bold text-white">Readability</h4>
              <p class="text-sm text-gray-300">
                Analyzes the readability grade and complexity of your content, helping you ensure it's tailored to your audience's comprehension level.
              </p>
            </div>
          </div>
        </div>

        <!-- circular progress on right -->
        <div class="ml-auto">
          <div class="relative w-20 h-20">
            <svg class="w-20 h-20 transform -rotate-90" viewBox="0 0 36 36">
              <path
                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                fill="none" stroke="#4b5563" stroke-width="2"
              />
              <path
                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                fill="none" :stroke="circleColor" stroke-width="2" :stroke-dasharray="`${displayScore}, 100`"
              />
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
        <p class="mt-2 text-sm text-gray-300">Analyzing readability...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="text-center py-8">
        <p class="text-red-400 text-sm">{{ error }}</p>
        <button @click="fetchData" class="mt-2 px-3 py-1 bg-blue-600 text-white rounded text-sm">Retry</button>
      </div>

      <!-- Content -->
      <div v-else>
        <!-- Summary Stats -->
        <div class="mt-6 grid grid-cols-3 gap-4 p-4 bg-[#1a1a2e] rounded-lg">
          <div class="text-center">
            <div class="text-sm text-gray-300">Difficulty</div>
            <div class="font-semibold text-white">{{ data?.difficulty_level || 'Standard' }}</div>
          </div>
          <div class="text-center">
            <div class="text-sm text-gray-300">Grade</div>
            <div class="font-semibold text-white">{{ data?.grade_level || 'Unknown' }}</div>
          </div>
          <div class="text-center">
            <div class="text-sm text-gray-300">Audience level</div>
            <div class="font-semibold text-white">{{ data?.audience_level || 'General' }}</div>
          </div>
        </div>

        <!-- Sections Table -->
        <div class="mt-6">
          <div class="bg-[#1a1a2e] rounded-lg overflow-hidden border border-gray-600">
            <table class="min-w-full">
              <thead class="bg-gray-700">
                <tr>
                  <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Score</th>
                  <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Section</th>
                  <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Difficulty</th>
                  <th class="px-4 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Grade & Audience</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-600">
                <tr v-if="!data?.sections?.length">
                  <td colspan="4" class="px-4 py-8 text-center text-gray-400">No readability data available</td>
                </tr>

                <tr v-else v-for="(section, index) in paginatedSections" :key="index" class="hover:bg-gray-700">
                  <td class="px-4 py-4">
                    <div class="flex items-center">
                      <div
                        :class="[
                          'w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold text-white mr-3',
                          getScoreColor(section.score)
                        ]"
                      >
                        {{ section.score }}
                      </div>
                    </div>
                  </td>
                  <td class="px-4 py-4">
                    <div class="text-sm text-white font-medium">{{ section.heading }}</div>
                    <div class="text-xs text-blue-400 cursor-pointer hover:underline" @click="toggleSection(index)">
                      {{ isExpanded(index) ? 'Read less' : 'Read more' }}
                    </div>
                    <div v-if="isExpanded(index)" class="mt-2 text-xs text-gray-300 bg-gray-700 p-3 rounded space-y-2">
                      <div class="grid grid-cols-2 gap-2">
                        <div><span class="font-medium">Words:</span> {{ section.word_count || 0 }}</div>
                        <div><span class="font-medium">Sentences:</span> {{ section.sentence_count || 0 }}</div>
                        <div><span class="font-medium">Syllables:</span> {{ section.syllable_count || 0 }}</div>
                        <div><span class="font-medium">Complex words:</span> {{ section.complex_words || 0 }}</div>
                      </div>
                      <div class="pt-2 border-t border-gray-600">
                        <div><span class="font-medium">Flesch Score:</span> {{ section.flesch_score || 0 }}</div>
                        <div><span class="font-medium">Fog Index:</span> {{ section.fog_index || 0 }}</div>
                        <div><span class="font-medium">SMOG Index:</span> {{ section.smog_index || 0 }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="px-4 py-4">
                    <span
                      :class="[
                        'inline-flex px-2 py-1 text-xs font-medium rounded-full',
                        getDifficultyColor(section.difficulty)
                      ]"
                    >
                      {{ section.difficulty }}
                    </span>
                  </td>
                  <td class="px-4 py-4">
                    <div class="text-sm text-white">{{ section.grade_level }}</div>
                    <div class="text-xs text-gray-400">{{ section.audience_level }}</div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <div v-if="totalPages > 1" class="mt-4 flex justify-between items-center">
            <div class="text-sm text-gray-400">
              Showing {{ (currentPage - 1) * itemsPerPage + 1 }}
              to {{ Math.min(currentPage * itemsPerPage, data?.sections?.length || 0) }}
              of {{ data?.sections?.length || 0 }} sections
            </div>
            <div class="flex space-x-2">
              <button
                @click="currentPage--"
                :disabled="currentPage === 1"
                class="px-3 py-1 text-sm bg-gray-600 text-gray-300 rounded disabled:opacity-50"
              >
                Previous
              </button>
              <button
                @click="currentPage++"
                :disabled="currentPage === totalPages"
                class="px-3 py-1 text-sm bg-gray-600 text-gray-300 rounded disabled:opacity-50"
              >
                Next
              </button>
            </div>
          </div>
        </div>
      </div>
      <!-- /Content -->
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, inject } from 'vue'
import axios from 'axios'

const props = defineProps({
  analysisId: { type: [String, Number], required: false }
})

// Inject analysis data from parent if available
const analysis = inject('analysis', null)
const makeApiCall = inject('makeApiCall', null)

const data = ref(null)
const loading = ref(false)
const error = ref(null)
const expandedSections = ref([])
const currentPage = ref(1)
const itemsPerPage = 10

const displayScore = computed(() => {
  // Keep existing grade/audience behavior — unchanged
  if (analysis?.value?.readability) {
    return Math.round(parseFloat(analysis.value.readability) || 0)
  }
  return data.value?.overall_score || 0
})

const circleColor = computed(() => {
  const score = displayScore.value
  if (score >= 80) return '#10b981' // green
  if (score >= 60) return '#f59e0b' // yellow
  if (score >= 40) return '#f97316' // orange
  return '#ef4444' // red
})

const totalPages = computed(() => Math.ceil((data.value?.sections?.length || 0) / itemsPerPage))

const paginatedSections = computed(() => {
  if (!data.value?.sections) return []
  const start = (currentPage.value - 1) * itemsPerPage
  const end = start + itemsPerPage
  return data.value.sections.slice(start, end)
})

const getScoreColor = (score) => {
  if (score >= 80) return 'bg-green-500'
  if (score >= 60) return 'bg-yellow-500'
  if (score >= 40) return 'bg-orange-500'
  return 'bg-red-500'
}

const getDifficultyColor = (difficulty) => {
  switch (difficulty) {
    case 'Very Easy':
    case 'Easy':
      return 'bg-green-900 text-green-300'
    case 'Fairly Easy':
    case 'Standard':
      return 'bg-blue-900 text-blue-300'
    case 'Fairly Difficult':
    case 'Difficult':
      return 'bg-orange-900 text-orange-300'
    case 'Very Difficult':
      return 'bg-red-900 text-red-300'
    default:
      return 'bg-gray-700 text-gray-300'
  }
}

const isExpanded = (index) => {
  const globalIndex = (currentPage.value - 1) * itemsPerPage + index
  return expandedSections.value.includes(globalIndex)
}

const toggleSection = (index) => {
  const globalIndex = (currentPage.value - 1) * itemsPerPage + index
  const expandedIndex = expandedSections.value.indexOf(globalIndex)
  if (expandedIndex > -1) {
    expandedSections.value.splice(expandedIndex, 1)
  } else {
    expandedSections.value.push(globalIndex)
  }
}

const getAuthToken = () => localStorage.getItem('token') || ''

const fetchData = async () => {
  if (!props.analysisId && !analysis?.value?.id) {
    error.value = 'No analysis ID provided'
    return
  }

  const id = props.analysisId || analysis.value.id
  loading.value = true


  try {
    let response
    if (makeApiCall) {
      response = await makeApiCall('readability')
    } else {
      response = await axios.get(`/api/content/content-quality/${id}/readability`, {
        headers: {
          Authorization: `Bearer ${getAuthToken()}`,
          Accept: 'application/json'
        }
      })
    }

    if (response.data?.success) {
      data.value = response.data.data
    } else {
      error.value = response.data?.message || 'Failed to fetch readability data'
    }
  } catch (err) {
    console.error('Error fetching readability:', err)
    error.value = err.response?.data?.message || 'Failed to fetch readability data'
  } finally {
    loading.value = false
  }
}

onMounted(fetchData)
</script>

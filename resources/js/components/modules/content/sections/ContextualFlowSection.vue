<template>
  <div class="bg-[#131327] rounded-lg border border-[#515151] p-8 w-full">
    <div class="p-6">
      <div class="flex items-start gap-4">
        <!-- icon + small circular score -->
        <div class="flex items-center gap-3">
          <div class="p-2 rounded-lg bg-gray-700">
            <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
          </div>

          <div class="flex items-center">
            <div class="ml-4">
              <h4 class="text-lg font-bold text-white">Contextual Flow</h4>
              <p class="text-sm text-gray-300">Assesses how smoothly one point to another, ensuring a coherent and logical progression throughout.</p>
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
        <p class="mt-2 text-sm text-gray-300">Analyzing contextual flow...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="text-center py-8">
        <p class="text-red-400 text-sm">{{ error }}</p>
        <button @click="fetchData" class="mt-2 px-3 py-1 bg-blue-600 text-white rounded text-sm">
          Retry
        </button>
      </div>

      <!-- Content -->
      <div v-else class="mt-6">
        <div class="bg-[#1a1a2e] rounded-lg overflow-hidden">
          <!-- Chart Container -->
          <div class="p-4">
            <div class="h-80 w-full">
              <canvas 
                ref="contextualFlowChart"
                :key="'chart-' + (data?.flow_score || 0)"
              ></canvas>
            </div>
          </div>
          
          <!-- Data Table -->
          <div class="border-t border-gray-600">
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-600">
                <thead class="bg-gray-700">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Score</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">From heading</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">To heading</th>
                  </tr>
                </thead>
                <tbody class="bg-[#1a1a2e] divide-y divide-gray-600 text-sm">
                  <tr v-if="!validFlowData?.length">
                    <td colspan="3" class="px-6 py-8 text-center text-gray-400">
                      No flow data available
                    </td>
                  </tr>
                  <tr v-else v-for="(item, index) in validFlowData" :key="index" class="hover:bg-gray-700">
                    <td class="px-6 py-4 text-white font-medium">
                      <div class="flex items-center">
                        <div 
                          :class="[
                            'w-2 h-2 rounded-full mr-2',
                            getScoreColor(item.score)
                          ]"
                        ></div>
                        {{ item.score }}
                      </div>
                    </td>
                    <td class="px-6 py-4 text-gray-300">{{ item.fromHeading }}</td>
                    <td class="px-6 py-4 text-gray-300">{{ item.toHeading }}</td>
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
import { ref, computed, onMounted, inject, watch, nextTick } from 'vue'
import axios from 'axios'
import { Chart, registerables } from 'chart.js'

Chart.register(...registerables)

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
const contextualFlowChart = ref(null)
let chartInstance = null

const displayScore = computed(() => {
  // Get score from parent analysis data to match ScholarGradesSection
  if (analysis?.value?.context_flow) {
    return Math.round(parseFloat(analysis.value.context_flow) || 0)
  }
  return data.value?.context_flow || 0
})

const circleColor = computed(() => {
  const score = displayScore.value
  if (score >= 80) return '#10b981' // green
  if (score >= 60) return '#f59e0b' // yellow
  if (score >= 40) return '#f97316' // orange
  return '#ef4444' // red
})

// Filter out empty flow data entries
const validFlowData = computed(() => {
  if (!data.value?.flow_data) return []
  
  return data.value.flow_data.filter(item => 
    item.fromHeading && item.toHeading && 
    item.fromHeading.trim() !== '' && item.toHeading.trim() !== ''
  )
})

const getScoreColor = (score) => {
  if (score >= 70) return 'bg-green-500'
  if (score >= 60) return 'bg-yellow-500'
  if (score >= 50) return 'bg-orange-500'
  return 'bg-red-500'
}

const createChart = async () => {
  // Wait multiple ticks to ensure DOM is fully rendered
  await nextTick()
  await nextTick()
  
  console.log('Canvas ref:', contextualFlowChart.value)
  
  if (!contextualFlowChart.value) {
    console.log('Chart canvas not found - DOM not ready')
    // Try again after a short delay
    setTimeout(() => createChart(), 100)
    return
  }

  if (!data.value?.chart_data?.scores?.length) {
    console.log('No chart data available:', data.value?.chart_data)
    return
  }

  // Destroy existing chart
  if (chartInstance) {
    chartInstance.destroy()
    chartInstance = null
  }

  try {
    const ctx = contextualFlowChart.value.getContext('2d')
    const chartData = data.value.chart_data
    
    // Limit data to first 20 points for better visibility
    const limitedLabels = chartData.labels?.slice(0, 20) || []
    const limitedScores = chartData.scores?.slice(0, 20) || []
    
    const backgroundColors = limitedScores.map(score => {
      if (score >= 80) return '#10B981'
      if (score >= 60) return '#F59E0B'
      if (score >= 40) return '#F97316'
      return '#EF4444'
    })

    console.log('Creating chart with:', { limitedLabels, limitedScores })

    chartInstance = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: limitedLabels,
        datasets: [{
          label: 'Flow Score',
          data: limitedScores,
          backgroundColor: backgroundColors,
          borderColor: backgroundColors.map(color => color + '80'), // Add transparency to borders
          borderWidth: 1,
          barThickness: 20,
          maxBarThickness: 30
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
          intersect: false,
          mode: 'index'
        },
        plugins: {
          legend: { 
            display: false 
          },
          tooltip: {
            callbacks: {
              title: function(context) {
                return `Transition ${context[0].label}`
              },
              label: function(context) {
                const flowItem = validFlowData.value[context.dataIndex]
                return [
                  `Score: ${context.parsed.y}`,
                  `From: ${flowItem?.fromHeading || 'N/A'}`,
                  `To: ${flowItem?.toHeading || 'N/A'}`
                ]
              }
            }
          }
        },
        scales: {
          x: {
            title: { 
              display: true, 
              text: 'Transition Number',
              color: '#374151',
              font: { size: 12 }
            },
            grid: { display: false },
            ticks: {
              color: '#6B7280',
              maxTicksLimit: 20
            }
          },
          y: {
            title: { 
              display: true, 
              text: 'Flow Score',
              color: '#374151',
              font: { size: 12 }
            },
            beginAtZero: true,
            max: 100,
            ticks: {
              stepSize: 20,
              color: '#6B7280'
            },
            grid: {
              color: '#F3F4F6'
            }
          }
        }
      }
    })
    console.log('Chart created successfully')
    
  } catch (error) {
    console.error('Error creating chart:', error)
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

  
  error.value = null

  try {
    let response
    if (makeApiCall) {
      response = await makeApiCall('contextual-flow')
    } else {
      response = await axios.get(`/api/content/content-quality/${id}/contextual-flow`, {
        headers: {
          'Authorization': `Bearer ${getAuthToken()}`,
          'Accept': 'application/json'
        }
      })
    }

    if (response.data?.success) {
      data.value = response.data.data
      console.log('Data received:', data.value)
      
      // Wait for DOM to update with the new data
      await nextTick()
      await nextTick()
      
      // Small delay to ensure canvas is fully rendered
      setTimeout(() => {
        createChart()
      }, 50)
    } else {
      error.value = response.data?.message || 'Failed to fetch contextual flow data'
    }
  } catch (err) {
    console.error('Error fetching contextual flow:', err)
    error.value = err.response?.data?.message || 'Failed to fetch contextual flow data'
  } finally {
    loading.value = false

  }
}

// Watch for data changes and recreate chart
watch(() => data.value, async () => {
  if (data.value?.chart_data?.scores?.length) {
    await nextTick()
    await nextTick()
    setTimeout(() => createChart(), 100)
  }
}, { deep: true })

onMounted(() => {
  fetchData()
})
</script>

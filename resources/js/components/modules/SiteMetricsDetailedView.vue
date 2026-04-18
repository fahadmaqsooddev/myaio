<template>
  <div class="space-y-4">
    <!-- Domain Cards -->
    <div v-for="(site, index) in sites" :key="index" class="bg-white rounded-lg border border-gray-200 p-4">
      <!-- Domain Header -->
      <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-2">
          <!-- Domain Logo and Name -->
          <div class="flex items-center gap-2">
            <div class="w-6 h-6 bg-gradient-to-br from-blue-500 to-purple-600 rounded flex items-center justify-center">
              <span class="text-white text-xs font-bold">{{ getDomainInitials(site.project) }}</span>
            </div>
            <span class="text-sm font-semibold text-gray-900">{{ site.project }}</span>
          </div>
          
          <!-- Country Flag and Name -->
          <div class="flex items-center gap-1 text-xs text-gray-600">
            <span v-if="site.country" class="text-sm">{{ getCountryFlag(site.country) }}</span>
            <span v-if="site.countryName">{{ site.countryName }}</span>
          </div>
        </div>
        
        <!-- Actions -->
        <div class="flex items-center gap-2">
          <button class="text-gray-400 hover:text-gray-600">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
              <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
            </svg>
          </button>
          <button class="flex items-center gap-1 text-blue-600 hover:text-blue-700 text-xs font-medium">
            View details
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </button>
        </div>
      </div>

            <!-- Content Area -->
      <div class="grid grid-cols-1 lg:grid-cols-7 gap-3">
        <!-- Cover Image -->
        <div class="lg:col-span-1">
          <div class="bg-gray-100 rounded-lg overflow-hidden h-24">
            <img 
              :src="getWebsitePreview(site.project)" 
              :alt="`${site.project} preview`"
              class="w-full h-full object-cover"
              @error="handleImageError"
            />
          </div>
        </div>

        <!-- Metrics Grid -->
        <div class="lg:col-span-6 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
          <!-- Domain Power -->
          <div class="bg-gray-50 rounded-lg p-3">
            <h4 class="text-xs font-medium text-gray-700 mb-2">Domain Power</h4>
            <div class="flex items-center gap-2">
              <div class="relative w-8 h-8">
                <svg class="w-8 h-8 transform -rotate-90" viewBox="0 0 36 36">
                  <path class="text-gray-200" stroke="currentColor" stroke-width="3" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                  <path class="text-blue-500" stroke="currentColor" stroke-width="3" fill="none" stroke-dasharray="75, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"/>
                </svg>
                <span class="absolute inset-0 flex items-center justify-center text-xs font-semibold text-gray-900">{{ site.dp || 19 }}</span>
              </div>
              <div class="text-xs text-gray-600">
                <div>DR: {{ site.dr || 73 }}</div>
                <div>DA: {{ site.da || 15 }}</div>
              </div>
            </div>
          </div>

          <!-- Backlinks -->
          <div class="bg-gray-50 rounded-lg p-3">
            <h4 class="text-xs font-medium text-gray-700 mb-2">Backlinks</h4>
            <div class="text-lg font-bold text-gray-900 mb-1">{{ formatNumber(site.bl) || '13.7K' }}</div>
            <div class="text-xs text-gray-600">Ref. domains: {{ site.refDomains || 940 }}</div>
          </div>

          <!-- Organic Keywords -->
          <div class="bg-gray-50 rounded-lg p-3">
            <h4 class="text-xs font-medium text-gray-700 mb-2">Org. Keywords</h4>
            <div class="flex items-center gap-2">
              <div class="text-lg font-bold text-purple-600">{{ site.orgKeywords || 2 }}</div>
              <canvas :ref="el => setChartRef(el, index, 'orgKeywords')" class="flex-1 h-10 overflow-hidden"></canvas>
            </div>
          </div>

          <!-- Organic Traffic -->
          <div class="bg-gray-50 rounded-lg p-3">
            <h4 class="text-xs font-medium text-gray-700 mb-2">Org. Traffic</h4>
            <div class="flex items-center gap-2">
              <div class="text-lg font-bold text-purple-600">{{ site.orgTraffic || 15 }}</div>
              <canvas :ref="el => setChartRef(el, index, 'orgTraffic')" class="flex-1 h-10 overflow-hidden"></canvas>
            </div>
          </div>

          <!-- Paid Keywords -->
          <div class="bg-gray-50 rounded-lg p-3">
            <h4 class="text-xs font-medium text-gray-700 mb-2">Paid Keywords</h4>
            <div class="flex items-center gap-2">
              <div class="text-lg font-bold text-orange-600">{{ site.paidKeywords || 0 }}</div>
              <canvas :ref="el => setChartRef(el, index, 'paidKeywords')" class="flex-1 h-10 overflow-hidden"></canvas>
            </div>
          </div>

          <!-- Paid Traffic -->
          <div class="bg-gray-50 rounded-lg p-3">
            <h4 class="text-xs font-medium text-gray-700 mb-2">Paid Traffic</h4>
            <div class="flex items-center gap-2">
              <div class="text-lg font-bold text-orange-600">{{ site.paidTraffic || 0 }}</div>
              <canvas :ref="el => setChartRef(el, index, 'paidTraffic')" class="flex-1 h-10 overflow-hidden"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, nextTick } from 'vue'
import { Chart, registerables } from 'chart.js'

// Register Chart.js components
Chart.register(...registerables)

const props = defineProps({
  sites: {
    type: Array,
    default: () => []
  }
})

// Helper functions
const getDomainInitials = (domain) => {
  if (!domain) return 'NA'
  return domain.split('.')[0].substring(0, 2).toUpperCase()
}

const getCountryFlag = (countryCode) => {
  const flags = {
    'US': '🇺🇸',
    'AU': '🇦🇺',
    'AR': '🇦🇷',
    'CA': '🇨🇦',
    'GB': '🇬🇧',
    'DE': '🇩🇪',
    'FR': '🇫🇷',
    'ES': '🇪🇸',
    'IT': '🇮🇹',
    'BR': '🇧🇷',
    'IN': '🇮🇳'
  }
  return flags[countryCode] || '🌍'
}

const formatNumber = (num) => {
  if (!num || num === '-') return '0'
  if (num >= 1000) {
    return (num / 1000).toFixed(1) + 'K'
  }
  return num.toString()
}

// Get website preview image
const getWebsitePreview = (domain) => {
  if (!domain) return ''
  
  // Using a reliable screenshot service
  // You can replace this with your preferred service:
  // - Screenshotapi.net: https://screenshotapi.net/
  // - Cloudinary: https://cloudinary.com/
  // - PageScreenshot.com: https://pagescreenshot.com/
  // - Browserless.io: https://browserless.io/
  
  // For demo purposes, using a free service
  return `https://image.thum.io/get/width/300/crop/200/noanimate/${domain}`
}

// Handle image loading errors
const handleImageError = (event) => {
  // Fallback to a placeholder image or gradient
  event.target.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)'
  event.target.style.display = 'flex'
  event.target.style.alignItems = 'center'
  event.target.style.justifyContent = 'center'
  event.target.innerHTML = `
    <div class="text-center">
      <svg class="w-6 h-6 text-white mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9v-9m0-9v9" />
      </svg>
      <p class="text-xs text-white">Preview</p>
    </div>
  `
}

// Chart management
const chartInstances = ref({})

// Set chart reference and initialize
const setChartRef = (el, index, type) => {
  if (el) {
    const chartKey = `${index}-${type}`
    nextTick(() => {
      initChart(el, chartKey, type, index)
    })
  }
}

// Initialize Chart.js chart
const initChart = (canvas, chartKey, type, index) => {
  // Destroy existing chart if any
  if (chartInstances.value[chartKey]) {
    chartInstances.value[chartKey].destroy()
  }

  const site = props.sites[index]
  let chartConfig

  // Configure chart based on type
  switch (type) {
    case 'orgKeywords':
      chartConfig = {
        type: 'line',
        data: {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
          datasets: [{
            label: 'Organic Keywords',
            data: [1, 2, 3, 2, 4, site.orgKeywords || 2],
            borderColor: '#8B5CF6',
            backgroundColor: 'transparent',
            borderWidth: 2,
            fill: false,
            tension: 0.4,
            pointRadius: 0,
            pointHoverRadius: 4
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: 'rgba(0,0,0,0.8)',
              titleColor: '#fff',
              bodyColor: '#fff',
              borderColor: '#374151',
              borderWidth: 1
            }
          },
          scales: {
            x: { display: false },
            y: { display: false }
          },
          interaction: {
            intersect: false,
            mode: 'index'
          }
        }
      }
      break

    case 'orgTraffic':
      chartConfig = {
        type: 'line',
        data: {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
          datasets: [{
            label: 'Organic Traffic',
            data: [10, 12, 15, 13, 18, site.orgTraffic || 15],
            borderColor: '#8B5CF6',
            backgroundColor: 'transparent',
            borderWidth: 2,
            fill: false,
            tension: 0.4,
            pointRadius: 0,
            pointHoverRadius: 4
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: 'rgba(0,0,0,0.8)',
              titleColor: '#fff',
              bodyColor: '#fff',
              borderColor: '#374151',
              borderWidth: 1
            }
          },
          scales: {
            x: { display: false },
            y: { display: false }
          },
          interaction: {
            intersect: false,
            mode: 'index'
          }
        }
      }
      break

    case 'paidKeywords':
      chartConfig = {
        type: 'bar',
        data: {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
          datasets: [{
            label: 'Paid Keywords',
            data: [0, 0, 0, 0, 0, site.paidKeywords || 0],
            backgroundColor: '#EA580C',
            borderColor: '#EA580C',
            borderWidth: 0,
            borderRadius: 2
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: 'rgba(0,0,0,0.8)',
              titleColor: '#fff',
              bodyColor: '#fff',
              borderColor: '#374151',
              borderWidth: 1
            }
          },
          scales: {
            x: { display: false },
            y: { display: false }
          }
        }
      }
      break

    case 'paidTraffic':
      chartConfig = {
        type: 'bar',
        data: {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
          datasets: [{
            label: 'Paid Traffic',
            data: [0, 0, 0, 0, 0, site.paidTraffic || 0],
            backgroundColor: '#EA580C',
            borderColor: '#EA580C',
            borderWidth: 0,
            borderRadius: 2
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: 'rgba(0,0,0,0.8)',
              titleColor: '#fff',
              bodyColor: '#fff',
              borderColor: '#374151',
              borderWidth: 1
            }
          },
          scales: {
            x: { display: false },
            y: { display: false }
          }
        }
      }
      break

    default:
      chartConfig = {
        type: 'doughnut',
        data: {
          datasets: [{
            data: [0, 100],
            backgroundColor: ['#6B7280', '#E5E7EB'],
            borderWidth: 0,
            cutout: '70%'
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: { enabled: false }
          }
        }
      }
  }

  const chart = new Chart(canvas, chartConfig)
  chartInstances.value[chartKey] = chart
}

// Cleanup charts on unmount
onUnmounted(() => {
  Object.values(chartInstances.value).forEach(chart => {
    if (chart) {
      chart.destroy()
    }
  })
})


</script>

<style scoped>
/* Custom styles for the detailed view */
</style> 
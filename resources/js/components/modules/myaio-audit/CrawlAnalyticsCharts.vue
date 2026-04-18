<template>
  <div class="mt-8">
    <!-- First row with 3 charts -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
      <!-- Site Indexation Chart -->
      <div class="bg-[rgb(40,43,47)] rounded-lg p-6">
        <h3 class="text-lg font-medium text-white mb-4">Site indexation %</h3>
        <div class="flex items-center">
          <div ref="indexationChart" class="w-32 h-32" style="width: 128px; height: 128px;"></div>
          <div class="ml-4 space-y-2">
            <div class="flex items-center gap-2">
              <div class="w-3 h-3 rounded-full bg-green-500"></div>
              <span class="text-gray-300 text-sm">Crawled</span>
              <span class="text-white font-medium ml-auto">{{ indexationData.crawled }}%</span>
            </div>
            <div class="flex items-center gap-2">
              <div class="w-3 h-3 rounded-full bg-gray-500"></div>
              <span class="text-gray-300 text-sm">Not Crawled</span>
              <span class="text-white font-medium ml-auto">{{ indexationData.notCrawled }}%</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Crawl Purpose Chart -->
      <div class="bg-[rgb(40,43,47)] rounded-lg p-6">
        <h3 class="text-lg font-medium text-white mb-4">Crawl purpose</h3>
        <div class="flex items-center">
          <div ref="purposeChart" class="w-32 h-32" style="width: 128px; height: 128px;"></div>
          <div class="ml-4 space-y-2">
            <div class="flex items-center gap-2">
              <div class="w-3 h-3 rounded-full bg-blue-500"></div>
              <span class="text-gray-300 text-sm">Discovery</span>
              <span class="text-white font-medium ml-auto">{{ purposeData.discovery }}%</span>
            </div>
            <div class="flex items-center gap-2">
              <div class="w-3 h-3 rounded-full bg-green-500"></div>
              <span class="text-gray-300 text-sm">Refresh</span>
              <span class="text-white font-medium ml-auto">{{ purposeData.refresh }}%</span>
            </div>
          </div>
        </div>
      </div>

      <!-- By Device Chart -->
      <div class="bg-[rgb(40,43,47)] rounded-lg p-6">
        <h3 class="text-lg font-medium text-white mb-4">By device (screen size)</h3>
        <div class="flex items-center">
          <div ref="deviceChart" class="w-32 h-32" style="width: 128px; height: 128px;"></div>
          <div class="ml-4 space-y-2">
            <div class="flex items-center gap-2">
              <div class="w-3 h-3 rounded-full bg-purple-500"></div>
              <span class="text-gray-300 text-sm">Desktop</span>
              <span class="text-white font-medium ml-auto">{{ deviceData.desktop }}%</span>
            </div>
            <div class="flex items-center gap-2">
              <div class="w-3 h-3 rounded-full bg-orange-500"></div>
              <span class="text-gray-300 text-sm">Mobile</span>
              <span class="text-white font-medium ml-auto">{{ deviceData.mobile }}%</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Second row with centered Load Time Distribution Chart -->
    <div class="flex justify-center mt-6">
      <div class="bg-[rgb(40,43,47)] rounded-lg p-6 w-full max-w-md">
        <h3 class="text-lg font-medium text-white mb-4">Load time distribution</h3>
        <div class="flex items-center">
          <div ref="loadTimeChart" class="w-32 h-32" style="width: 128px; height: 128px;"></div>
          <div class="ml-4 space-y-1">
            <div class="flex items-center gap-2">
              <div class="w-3 h-3 rounded-full bg-blue-500"></div>
              <span class="text-gray-300 text-xs">Less than one</span>
              <span class="text-white font-medium ml-auto text-sm">{{ loadTimeData.lessThanOne }}%</span>
            </div>
            <div class="flex items-center gap-2">
              <div class="w-3 h-3 rounded-full bg-green-500"></div>
              <span class="text-gray-300 text-xs">One to two</span>
              <span class="text-white font-medium ml-auto text-sm">{{ loadTimeData.oneToTwo }}%</span>
            </div>
            <div class="flex items-center gap-2">
              <div class="w-3 h-3 rounded-full bg-orange-500"></div>
              <span class="text-gray-300 text-xs">Two to three</span>
              <span class="text-white font-medium ml-auto text-sm">{{ loadTimeData.twoToThree }}%</span>
            </div>
            <div class="flex items-center gap-2">
              <div class="w-3 h-3 rounded-full bg-red-500"></div>
              <span class="text-gray-300 text-xs">Three to four</span>
              <span class="text-white font-medium ml-auto text-sm">{{ loadTimeData.threeToFour }}%</span>
            </div>
            <div class="flex items-center gap-2">
              <div class="w-3 h-3 rounded-full bg-cyan-500"></div>
              <span class="text-gray-300 text-xs">More than four</span>
              <span class="text-white font-medium ml-auto text-sm">{{ loadTimeData.moreThanFour }}%</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, nextTick, watch } from 'vue'
import * as echarts from 'echarts'

const props = defineProps({
  selectedBot: Object,
  initialStats: Object
})


// Chart refs
const indexationChart = ref(null)
const purposeChart = ref(null)
const deviceChart = ref(null)
const loadTimeChart = ref(null)

// Chart instances
const chartInstances = ref({
  indexation: null,
  purpose: null,
  device: null,
  loadTime: null
})

// Sample data (you can make this dynamic based on selectedBot)
const indexationData = reactive({
  crawled: 39,
  notCrawled: 61
})

const purposeData = reactive({
  discovery: 29,
  refresh: 71
})

const deviceData = reactive({
  desktop: 83,
  mobile: 17
})

const loadTimeData = reactive({
  lessThanOne: 100,
  oneToTwo: 0,
  twoToThree: 0,
  threeToFour: 0,
  moreThanFour: 0
})

// Chart creation functions
const createDonutChart = (container, data, colors) => {
  if (!container) return null

  const chart = echarts.init(container, 'dark')

  const option = {
    backgroundColor: 'transparent',
    tooltip: {
      trigger: 'item',
      backgroundColor: 'rgba(17, 24, 39, 0.95)',
      borderColor: '#374151',
      borderWidth: 1,
      textStyle: {
        color: '#fff',
        fontSize: 12
      }
    },
    series: [{
      type: 'pie',
      radius: ['40%', '70%'],
      center: ['50%', '50%'],
      data: data,
      label: {
        show: false
      },
      labelLine: {
        show: false
      },
      color: colors,
      emphasis: {
        itemStyle: {
          shadowBlur: 10,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.5)'
        }
      }
    }]
  }

  chart.setOption(option)
  return chart
}

const initCharts = () => {
  nextTick(() => {
    // Site Indexation Chart
    if (indexationChart.value) {
      chartInstances.value.indexation = createDonutChart(
        indexationChart.value,
        [
          { value: indexationData.crawled, name: 'Crawled' },
          { value: indexationData.notCrawled, name: 'Not Crawled' }
        ],
        ['#10B981', '#6B7280']
      )
    }

    // Crawl Purpose Chart
    if (purposeChart.value) {
      chartInstances.value.purpose = createDonutChart(
        purposeChart.value,
        [
          { value: purposeData.discovery, name: 'Discovery' },
          { value: purposeData.refresh, name: 'Refresh' }
        ],
        ['#3B82F6', '#10B981']
      )
    }

    // Device Chart
    if (deviceChart.value) {
      chartInstances.value.device = createDonutChart(
        deviceChart.value,
        [
          { value: deviceData.desktop, name: 'Desktop' },
          { value: deviceData.mobile, name: 'Mobile' }
        ],
        ['#8B5CF6', '#F59E0B']
      )
    }

    // Load Time Chart
    if (loadTimeChart.value) {
      chartInstances.value.loadTime = createDonutChart(
        loadTimeChart.value,
        [
          { value: loadTimeData.lessThanOne, name: 'Less than one' },
          { value: loadTimeData.oneToTwo, name: 'One to two' },
          { value: loadTimeData.twoToThree, name: 'Two to three' },
          { value: loadTimeData.threeToFour, name: 'Three to four' },
          { value: loadTimeData.moreThanFour, name: 'More than four' }
        ],
        ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#06B6D4']
      )
    }
  })
}

const resizeCharts = () => {
  Object.values(chartInstances.value).forEach(chart => {
    if (chart) {
      chart.resize()
    }
  })
}

// Update data based on selected bot
const updateChartsData = () => {
  // You can customize this logic based on the selected bot
  console.log('Updating charts for bot:', props.selectedBot.name)

  // Example: Update data based on bot
  if (props.selectedBot.name === 'Google-Mobile') {
    deviceData.mobile = 85
    deviceData.desktop = 15
  } else if (props.selectedBot.name === 'yandex') {
    indexationData.crawled = 25
    indexationData.notCrawled = 75
  }

  // Reinitialize charts with new data
  setTimeout(() => {
    initCharts()
  }, 100)
}

// Watch for bot changes
watch(() => props.initialStats, stats => {
  if (!stats) return

  Object.assign(indexationData, stats.indexationData)
  Object.assign(purposeData, stats.purposeData)
  Object.assign(deviceData, stats.deviceData)
  Object.assign(loadTimeData, stats.loadTimeData)

  initCharts()
}, { immediate: true })


onMounted(() => {
  initCharts()

  window.addEventListener('resize', resizeCharts)

  return () => {
    window.removeEventListener('resize', resizeCharts)
    Object.values(chartInstances.value).forEach(chart => {
      if (chart) {
        chart.dispose()
      }
    })
  }
})
</script>

<style scoped>
/* Any additional styles if needed */
</style>
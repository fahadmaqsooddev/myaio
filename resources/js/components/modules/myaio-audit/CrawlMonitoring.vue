<template>
  <div class="flex flex-col px-4 gap-8">
<OverviewHeader/>
    <div class="flex items-center justify-between">
      <div class="flex flex-col gap-1.5">
        <div class="flex items-center gap-2.5">
          <div class="text-2xl font-semibold text-white">Crawl Monitoring</div>
          <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="circle-check"
            class="w-4 h-4 text-[#2AC155] mb-1.5" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
            <path fill="currentColor"
              d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z">
            </path>
          </svg>
        </div>
        <div class="text-sm text-gray-300 max-w-3xl ">
          Track and analyze how search engines and LLM bots crawl your website to ensure efficient indexing and
          visibility.
        </div>
      </div>
      <button color="purple" variant="solid" background="" mode="light" textcolor="" type="button"
        class="flex items-center gap-2 px-4 py-2 rounded-md text-white text-xs bg-[rgba(78,81,86,0.5)] transition-colors h-fit hover:bg-blue-500/30 self-end"
        style=" line-height: 20px;" @click="handleKnowledgeBase">
          <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="book" class="w-3 h-3" role="img"
            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" color="#34AEF3">
            <path fill="currentColor"
              d="M96 0C43 0 0 43 0 96L0 416c0 53 43 96 96 96l288 0 32 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l0-64c17.7 0 32-14.3 32-32l0-320c0-17.7-14.3-32-32-32L384 0 96 0zm0 384l256 0 0 64L96 448c-17.7 0-32-14.3-32-32s14.3-32 32-32zm32-240c0-8.8 7.2-16 16-16l192 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-192 0c-8.8 0-16-7.2-16-16zm16 48l192 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-192 0c-8.8 0-16-7.2-16-16s7.2-16 16-16z">
            </path>
          </svg>
        <span class="whitespace-nowrap">Knowledge Base</span>
      </button>
    </div>

    <!-- Navigation Tabs Section -->
    <div class="relative flex items-center justify-between">
      <!-- Tabs List -->
      <div class="flex items-center relative gap-5">
        <!-- Active Tab: Total crawl requests -->
          <div role="tab" aria-selected="false" aria-disabled="true" class="cursor-pointer p-4 text-center" @click="setActiveTab('totalCrawl')">
            <div class="text-sm text-gray-400 mb-1">Total crawl requests</div>
            <div class="text-xl font-semibold text-white">{{ tabData.totalCrawl }}</div>
          </div>

        <!-- Disabled Tab: Average response time -->
        <div role="tab" aria-selected="false" aria-disabled="true" class="cursor-not-allowed p-4 text-center opacity-60">
          <div class="text-sm text-gray-400 mb-1">Average response time</div>
          <div class="text-xl font-semibold text-white">{{ tabData.averageResponseTime }}</div>
        </div>

        <!-- Disabled Tab: Total download size -->
        <div role="tab" aria-selected="false" aria-disabled="true" class="cursor-not-allowed p-4 text-center opacity-60">
          <div class="text-sm text-gray-400 mb-1">Total download size</div>
          <div class="text-xl font-semibold text-white">{{ tabData.totalDownloadSize }}</div>
        </div>

        <!-- Active Tab Indicator -->
        <div class="absolute bottom-0 h-0.5 bg-blue-500 transition-all duration-300 left-0 w-48">
        </div>
      </div>

      <!-- Date Range Picker with Custom Overlay -->
      <div class="relative">
        <!-- Your existing Ant Design Range Picker (hidden) -->
        <a-range-picker ref="datePickerRef" v-model:value="dateRange" :presets="rangePresets" @change="onDateChange"
          format="YYYY-MM-DD" :placeholder="['Start date', 'End date']"
          class="custom-range-picker hidden-range-picker"
          style="width: 204px; height: 48px; background: rgba(84, 86, 90, 0.17); border-color: rgb(78,81,86);"
          dropdown-class-name="custom-picker-dropdown" :allow-clear="false" :open="pickerOpen"
          @openChange="onOpenChange" :default-value="[dayjs('2025-05-23'), dayjs('2025-06-23')]" />

        <!-- Custom Overlay Button -->
        <div class="custom-overlay-button" @click="togglePicker">
          <div class="overlay-content">
            <div class="icon-section">
              <!-- Calendar SVG Icon -->
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
              </svg>
            </div>
            <div class="text-section">
              <div class="label">Date Range</div>
              <div class="value">{{ displayText }}</div>
            </div>
            <div class="arrow-section">
              <!-- Dropdown Arrow -->
              <svg width="14" height="14" viewBox="0 0 1024 1024" fill="#9ca3af" class="dropdown-arrow"
                :class="{ 'rotated': pickerOpen }">
                <path
                  d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z">
                </path>
              </svg>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- New Crawler Distribution and Historical Activity Section -->
    <div class="mt-4 grid grid-cols-1 lg:grid-cols-12 gap-8 bg-[rgb(40,43,47)] rounded-md">
      <!-- Crawler Distribution Table -->
      <div class="lg:col-span-5">
        <div class=" rounded-lg p-6">
          <h3 class="text-lg font-medium text-white mb-6">Crawler distribution</h3>

          <div class="overflow-hidden">
            <table class="w-full">
              <thead>
                <tr class="border-b border-gray-700">
                  <th class="text-left py-3 text-sm font-medium text-gray-400 uppercase tracking-wider">CRAWLER</th>
                  <th class="text-right py-3 text-sm font-medium text-gray-400 uppercase tracking-wider">TOTAL REQUESTS
                  </th>
                  <th class="text-center py-3 text-sm font-medium text-gray-400 uppercase tracking-wider">GRAPH</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-700">
                <tr v-for="crawler in crawlerData" :key="crawler.name" class="hover:bg-gray-800/30 transition-colors">
                  <td class="py-4">
                    <div class="flex items-center gap-3 ml-2">
                      <img :src="crawler.icon" :alt="crawler.name" class="w-5 h-5" />
                      <span class="text-white text-sm">{{ crawler.name }}</span>
                    </div>
                  </td>
                  <td class="py-4 text-right">
                    <span class="text-white text-sm mr-2">{{ crawler.requests }}</span>
                  </td>
                  <td class="py-4 text-center">
                    <label class="inline-flex items-center">
                      <input type="checkbox" v-model="crawler.enabled" @change="onCrawlerToggle(crawler)"
                        class="form-checkbox h-4 w-4 rounded transition-colors" :style="{ accentColor: crawler.color }" />
                    </label>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Historical Crawl Activity Chart -->
      <div class="lg:col-span-7">
        <div class=" rounded-lg p-6">
          <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-medium text-white">Historical crawl activity</h3>

            <!-- Chart Tabs -->
            <div class="flex items-center bg-gray-800/50 rounded-lg p-1">
              <button v-for="period in chartPeriods" :key="period" @click="setChartPeriod(period)" :class="[
                'px-4 py-2 text-sm rounded-md transition-colors',
                chartPeriod === period
                  ? 'bg-blue-600 text-white'
                  : 'text-gray-400 hover:text-white'
              ]">
                {{ period }}
              </button>
            </div>
          </div>

          <!-- Chart Container -->
          <div class="h-80 rounded-lg">
            <div ref="chartContainer" class="w-full h-full" style="width: 100%; height: 320px; min-height: 320px;"></div>
          </div>
        </div>
      </div>
    </div>
    <!-- Crawl Analysis by Bot Section -->
    <div>
      <div class="flex items-center">
        <div class="text-lg font-medium text-white mr-3">Crawl analysis by bot:</div>

        <!-- Bot Selector Dropdown -->
        <div class="relative">
          <div
            class="flex items-center gap-2 px-4 py-2 bg-gray-800 rounded-lg cursor-pointer hover:bg-gray-700 transition-colors text-white"
            @click="toggleBotDropdown">
            <img :src="selectedBot.icon" :alt="selectedBot.name" class="w-5 h-5" />
            <span>{{ selectedBot.name }}</span>
            <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="caret-down"
              class="w-3 h-3 transition-transform duration-200" :class="{ 'rotate-180': botDropdownOpen }" role="img"
              xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512">
              <path fill="currentColor"
                d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z">
              </path>
            </svg>
          </div>

          <!-- Dropdown Menu -->
          <div v-if="botDropdownOpen"
            class="absolute right-0 mt-2 w-48 bg-gray-800 rounded-lg shadow-lg border border-gray-700 z-50">
            <div class="py-1">
              <div v-for="bot in crawlerData" :key="bot.name" @click="selectBot(bot)"
                class="flex items-center gap-3 px-4 py-2 hover:bg-gray-700 cursor-pointer transition-colors">
                <img :src="bot.icon" :alt="bot.name" class="w-5 h-5" />
                <span class="text-white">{{ bot.name }}</span>
                <span class="text-gray-400 text-sm ml-auto">{{ bot.requests }} requests</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Analytics Charts Component -->
      <CrawlAnalyticsCharts :selected-bot="selectedBot" :initial-stats="selectedBotStats" />

      <div class="mt-4 rounded-lg px-5 py-2 shadow-sm bg-[rgb(40,43,47)]">
        <div class="text-white font-semibold text-lg mb-3">Crawl frequency</div>
        <div class="space-y-3">
          <div class="flex items-center gap-3">
            <div class="text-white text-sm min-w-[100px]">Last 7 days</div>
            <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
              <div class="h-full bg-gradient-to-r from-green-500 to-green-600 rounded-full transition-all duration-300"
                :style="{ width: last7Days + '%' }"></div>
            </div>
            <div class="text-white text-sm font-medium w-12 text-right">{{ last7Days }}%</div>
          </div>
          <div class="flex items-center gap-3">
            <div class="text-white text-sm min-w-[100px]">Last 30 days</div>
            <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
              <div class="h-full bg-gradient-to-r from-green-500 to-green-600 rounded-full transition-all duration-300"
                :style="{ width: last30Days + '%' }"></div>
            </div>
            <div class="text-white text-sm font-medium w-12 text-right">{{ last30Days }}%</div>
          </div>
        </div>
      </div>
      <div class="mt-4 text-sm text-white font-semibold ml-2">
        Crawled pages
      </div>
      <CrawlAnalyticsTable :data="crawlData" @row-click="handleRowClick" @filter-change="handleFilterChange"
        @search-change="handleSearchChange" />
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, nextTick, watch } from 'vue'
import dayjs from 'dayjs'
import * as echarts from 'echarts'
// Import the analytics charts component
import CrawlAnalyticsCharts from './CrawlAnalyticsCharts.vue'
import CrawlAnalyticsTable from './CrawlAnalyticsTable.vue'

import axios from 'axios'
import OverviewHeader from './Overview1/OverviewHeader.vue'
console.log('ECharts imported:', !!echarts)

const props = defineProps({
  website: {
    type: Object,
    default: () => ({
      domain: 'allcitycloset.com',
      favicon: 'https://t3.gstatic.com/faviconV2?client=SOCIAL&type=FAVICON&fallback_opts=TYPE,SIZE,URL&url=https://allcitycloset.com&size=64'
    })
  }
})

const emit = defineEmits(['knowledge-base', 'tab-change', 'date-change', 'crawler-toggle', 'chart-period-change', 'bot-selected'])


// Date range using dayjs (Ant Design Vue format)
const dateRange = ref([
  dayjs('2025-05-23'),
  dayjs('2025-06-23')
])

// Preset ranges for Ant Design Vue
const rangePresets = ref([
  {
    label: 'Last 1 month',
    value: [dayjs().subtract(1, 'month'), dayjs()]
  },
  {
    label: 'Last 3 months',
    value: [dayjs().subtract(3, 'month'), dayjs()]
  },
  {
    label: 'Last 6 months',
    value: [dayjs().subtract(6, 'month'), dayjs()]
  },
  {
    label: 'Last 1 year',
    value: [dayjs().subtract(1, 'year'), dayjs()]
  }
])

// Preset display mapping
const presetDisplayMap = {
  'Last 1 month': 'Last 1 month',
  'Last 3 months': 'Last 3 months',
  'Last 6 months': 'Last 6 months',
  'Last 1 year': 'Last 1 year'
}

// State
const activeTab = ref('totalCrawl')
const pickerOpen = ref(false)
const displayText = ref('Last 1 month')
const datePickerRef = ref(null)



// Chart data
const chartPeriods = ['Daily', 'Weekly', 'Monthly']
const chartPeriod = ref('Monthly')
const chartContainer = ref(null)
const chartInstance = ref(null)

const botStatsByName = ref({})
const selectedBotStats = ref({})



//=============== data object =================//

const tabData = reactive({ totalCrawl: 0, averageResponseTime: '', totalDownloadSize: '' })
const crawlerData = reactive([])
const chartData = reactive({ Daily: {}, Weekly: {}, Monthly: {} })
const crawlTableData = ref([])

const selectedBot = ref({
  name: 'Google',
  icon: 'https://img.icons8.com/?size=100&id=17949&format=png&color=000000',
  requests: 74,
  color: '#7F4EAD'
})

watch(selectedBot, () => {
  selectedBotStats.value = botStatsByName.value[selectedBot.value.name]
})

// Bot dropdown data
const botDropdownOpen = ref(false)

// Data for the existing template
const last7Days = ref(3)
const last30Days = ref(7)

// Methods
const setActiveTab = (tab) => {
  activeTab.value = tab
  emit('tab-change', tab)
}

const handleKnowledgeBase = () => {
  emit('knowledge-base')
}

const onDateChange = (dates, dateStrings) => {
  if (dates) {
    // Check if this is a preset selection
    const isPreset = rangePresets.value.find(preset => {
      const presetStart = preset.value[0].format('YYYY-MM-DD')
      const presetEnd = preset.value[1].format('YYYY-MM-DD')
      const selectedStart = dates[0].format('YYYY-MM-DD')
      const selectedEnd = dates[1].format('YYYY-MM-DD')
      return presetStart === selectedStart && presetEnd === selectedEnd
    })

    if (isPreset) {
      displayText.value = presetDisplayMap[isPreset.label]
    } else {
      // Format custom date range
      const start = dates[0].format('DD MMM, YYYY')
      const end = dates[1].format('DD MMM, YYYY')
      displayText.value = `${start} - ${end}`
    }

    emit('date-change', {
      dates: dates,
      dateStrings: dateStrings,
      start: dates[0],
      end: dates[1]
    })
  }
}

const togglePicker = () => {
  pickerOpen.value = !pickerOpen.value
}

const onOpenChange = (open) => {
  pickerOpen.value = open
}

// New methods for crawler section
const onCrawlerToggle = (crawler) => {
  emit('crawler-toggle', crawler)
  updateChart()
}

const setChartPeriod = (period) => {
  chartPeriod.value = period
  emit('chart-period-change', period)
  updateChart()
}

// Bot dropdown methods
const toggleBotDropdown = () => {
  botDropdownOpen.value = !botDropdownOpen.value
}

const selectBot = (bot) => {
  selectedBot.value = bot
  botDropdownOpen.value = false
  emit('bot-selected', bot)
}

const initChart = () => {
  console.log('initChart called')
  console.log('chartContainer.value:', !!chartContainer.value)
  console.log('echarts available:', !!echarts)

  if (!chartContainer.value) {
    console.error('Chart container not found')
    return
  }

  if (!echarts) {
    console.error('ECharts not available')
    return
  }

  try {
    console.log('Container dimensions:', {
      width: chartContainer.value.offsetWidth,
      height: chartContainer.value.offsetHeight,
      clientWidth: chartContainer.value.clientWidth,
      clientHeight: chartContainer.value.clientHeight
    })

    // Destroy existing chart if any
    if (chartInstance.value) {
      chartInstance.value.dispose()
    }

    console.log('Initializing chart...')
    chartInstance.value = echarts.init(chartContainer.value, 'dark')
    console.log('Chart instance created:', !!chartInstance.value)

    updateChart()

    // Force resize after a short delay
    setTimeout(() => {
      if (chartInstance.value) {
        chartInstance.value.resize()
        console.log('Chart resized')
      }
    }, 100)

  } catch (error) {
    console.error('Error initializing chart:', error)
    chartContainer.value.innerHTML = `
      <div class="flex items-center justify-center h-full text-red-400 text-center">
        <div>
          <div class="mb-2">❌</div>
          <div>Chart Error</div>
          <div class="text-sm mt-2">${error.message}</div>
        </div>
      </div>
    `
  }
}

const updateChart = () => {
  if (!chartInstance.value) {
    console.warn('Chart instance not available')
    return
  }

  try {
    console.log('Updating chart with period:', chartPeriod.value)

    const currentData = chartData[chartPeriod.value]
    const enabledCrawlers = crawlerData.filter(crawler => crawler.enabled)

    console.log('Enabled crawlers:', enabledCrawlers.map(c => c.name))
    console.log('Chart data:', currentData)

    const series = enabledCrawlers.map(crawler => {
      let dataKey = ''
      if (crawler.name === 'Google') dataKey = 'google'
      else if (crawler.name === 'Google-Mobile') dataKey = 'googleMobile'
      else if (crawler.name === 'yandex') dataKey = 'yandex'

      return {
        name: crawler.name,
        type: 'line',
        smooth: true,
        data: currentData[dataKey] || [],
        lineStyle: {
          width: 3,
          color: crawler.color
        },
        itemStyle: {
          color: crawler.color,
          borderWidth: 2,
          borderColor: '#fff'
        },
        areaStyle: {
          color: {
            type: 'linear',
            x: 0,
            y: 0,
            x2: 0,
            y2: 1,
            colorStops: [
              { offset: 0, color: crawler.color + '40' },
              { offset: 1, color: crawler.color + '10' }
            ]
          }
        }
      }
    })

    const option = {
      backgroundColor: 'transparent',
      tooltip: {
        trigger: 'axis',
        backgroundColor: 'rgba(17, 24, 39, 0.95)',
        borderColor: '#374151',
        borderWidth: 1,
        textStyle: {
          color: '#fff',
          fontSize: 12
        },
        formatter: function (params) {
          let html = `<div style="margin-bottom: 4px; font-weight: 500;">${params[0].axisValue}</div>`
          params.forEach(param => {
            html += `
              <div style="display: flex; align-items: center; margin-bottom: 2px;">
                <div style="width: 8px; height: 8px; background-color: ${param.color}; border-radius: 50%; margin-right: 8px;"></div>
                <span style="margin-right: 8px;">${param.seriesName}</span>
                <span style="font-weight: 600;">${param.value} hits</span>
              </div>
            `
          })
          return html
        }
      },
      legend: {
        show: false
      },
      grid: {
        left: '3%',
        right: '4%',
        bottom: '3%',
        top: '10%',
        containLabel: true
      },
      xAxis: {
        type: 'category',
        boundaryGap: false,
        data: currentData.dates,
        axisLine: {
          lineStyle: {
            color: '#374151'
          }
        },
        axisTick: {
          show: false
        },
        axisLabel: {
          color: '#9CA3AF',
          fontSize: 12
        }
      },
      yAxis: {
        type: 'value',
        axisLine: {
          show: false
        },
        axisTick: {
          show: false
        },
        axisLabel: {
          color: '#9CA3AF',
          fontSize: 12
        },
        splitLine: {
          lineStyle: {
            color: '#374151',
            type: 'dashed'
          }
        }
      },
      series: series
    }

    chartInstance.value.setOption(option, true)
    console.log('Chart updated successfully')

  } catch (error) {
    console.error('Error updating chart:', error)
  }
}

// Initialize chart on mount
onMounted(() => {

  // ===================== api integrations ===========================//

  (async () => {
    try {
      const { data: resp } = await axios.get('/api/crawl-monitoring/crawler-stats')
      const d = resp.data

      Object.assign(tabData, d.tabData)

      crawlerData.splice(0, crawlerData.length, ...d.crawlerData)

      Object.assign(chartData, d.chartData)

      crawlTableData.value = d.crawlTableData

      botStatsByName.value = d.botStats

      selectedBotStats.value = botStatsByName.value[selectedBot.value.name]

      await nextTick()
      initChart()
    } catch (e) {
      console.error('failed to load crawl-monitoring', e)
    }
  })()


  console.log('Component mounted, initializing chart...')

  nextTick(() => {
    // Give the DOM more time to render properly
    setTimeout(() => {
      console.log('Attempting to initialize chart after timeout...')
      initChart()
    }, 200)

    // Handle window resize
    const handleResize = () => {
      if (chartInstance.value) {
        console.log('Resizing chart...')
        chartInstance.value.resize()
      }
    }

    // Close dropdown when clicking outside
    const handleClickOutside = (event) => {
      if (!event.target.closest('.relative')) {
        botDropdownOpen.value = false
      }
    }

    window.addEventListener('resize', handleResize)
    document.addEventListener('click', handleClickOutside)

    // Cleanup on unmount
    return () => {
      window.removeEventListener('resize', handleResize)
      document.removeEventListener('click', handleClickOutside)
      if (chartInstance.value) {
        chartInstance.value.dispose()
      }
    }
  })
})

// Watch for changes in crawler data
watch(crawlerData, () => {
  updateChart()
}, { deep: true })

</script>

<style scoped>
.w-51 {
  width: 204px;
}

/* Hide the default range picker visually but keep it functional */
.hidden-range-picker {
  opacity: 0 !important;
  pointer-events: none !important;
}

/* Custom overlay button positioned on top */
.custom-overlay-button {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  z-index: 10;
  border: 1px solid rgb(78, 81, 86);
  background: rgba(84, 86, 90, 0.17);
  border-radius: 5px;
  width: 204px;
  height: 48px;
  cursor: pointer;
  transition: all 0.3s;
  pointer-events: all;
}

.custom-overlay-button:hover {
  border-color: #1890ff;
}

.overlay-content {
  display: flex;
  align-items: center;
  height: 100%;
  padding: 0 12px;
  gap: 0;
}

.icon-section {
  display: flex;
  align-items: center;
  margin-right: 12px;
}

.text-section {
  flex: 1;
  text-align: left;
}

.label {
  font-size: 14px;
  font-weight: 500;
  color: white;
  line-height: 1;
  margin-bottom: 2px;
}

.value {
  font-size: 12px;
  color: #9ca3af;
  line-height: 1;
}

.arrow-section {
  display: flex;
  align-items: center;
  margin-left: 12px;
}

.dropdown-arrow {
  transition: transform 0.3s;
}

.dropdown-arrow.rotated {
  transform: rotate(180deg);
}

/* Checkbox styling */
.form-checkbox {
  appearance: none;
  background-color: transparent;
  border: 2px solid #6b7280;
  border-radius: 4px;
  cursor: pointer;
}

.form-checkbox:checked {
  border-color: currentColor;
  background-color: currentColor;
  background-image: url("data:image/svg+xml,%3csvg viewBox='0 0 16 16' fill='white' xmlns='http://www.w3.org/2000/svg'%3e%3cpath d='m13.854 3.646-7.5 7.5a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6 10.293l7.146-7.147a.5.5 0 0 1 .708.708z'/%3e%3c/svg%3e");
  background-size: 100% 100%;
  background-position: center;
  background-repeat: no-repeat;
}

/* Chart container styling */
.chart-container {
  min-height: 320px;
}

/* Keep your existing Ant Design styles */
:deep(.custom-range-picker) {
  background: rgba(84, 86, 90, 0.17) !important;
  border-color: rgb(78, 81, 86) !important;
  border-radius: 6px;
  padding: 0 !important;
}

:deep(.custom-range-picker .ant-picker-input) {
  display: none !important;
}

:deep(.custom-range-picker .ant-picker-range-separator) {
  display: none !important;
}

:deep(.custom-range-picker:hover) {
  border-color: #1890ff !important;
}

:deep(.custom-range-picker.ant-picker-focused) {
  border-color: #1890ff !important;
  box-shadow: 0 0 0 2px rgba(24, 144, 255, 0.2) !important;
}

/* Custom dropdown styling to match the exact structure */
:deep(.custom-picker-dropdown) {
  margin-left: 0px !important;
}

:deep(.custom-picker-dropdown .ant-picker-panel-container) {
  background: white;
  border-radius: 8px;
  box-shadow: 0 6px 16px -8px rgba(0, 0, 0, 0.08), 0 9px 28px 0 rgba(0, 0, 0, 0.05), 0 3px 6px -4px rgba(0, 0, 0, 0.12);
  margin-left: 0px;
}

:deep(.custom-picker-dropdown .ant-picker-panels) {
  display: flex;
  flex-wrap: nowrap;
}

:deep(.custom-picker-dropdown .ant-picker-panel) {
  display: flex;
  flex-direction: column;
  width: 280px;
  border-right: 1px solid #f0f0f0;
}

:deep(.custom-picker-dropdown .ant-picker-panel:last-child) {
  border-right: none;
}

:deep(.custom-picker-dropdown .ant-picker-header) {
  display: flex;
  padding: 0 8px;
  color: rgba(0, 0, 0, 0.85);
  border-bottom: 1px solid #f0f0f0;
  align-items: center;
}

:deep(.custom-picker-dropdown .ant-picker-header button) {
  min-width: 1.6em;
  height: 1.6em;
  margin: 0;
  padding: 0;
  color: rgba(0, 0, 0, 0.25);
  line-height: 1.6em;
  background: transparent;
  border: 0;
  cursor: pointer;
  transition: color 0.3s;
}

:deep(.custom-picker-dropdown .ant-picker-header button:hover) {
  color: rgba(0, 0, 0, 0.85);
}

:deep(.custom-picker-dropdown .ant-picker-cell-in-range) {
  background: #e6f7ff;
}

:deep(.custom-picker-dropdown .ant-picker-cell-range-start),
:deep(.custom-picker-dropdown .ant-picker-cell-range-end) {
  background: #1890ff;
  color: #fff;
}

:deep(.custom-picker-dropdown .ant-picker-cell-range-start .ant-picker-cell-inner),
:deep(.custom-picker-dropdown .ant-picker-cell-range-end .ant-picker-cell-inner) {
  background: #1890ff;
  color: #fff;
  border-radius: 2px;
}

:deep(.custom-picker-dropdown .ant-picker-cell-today .ant-picker-cell-inner::before) {
  content: '';
  position: absolute;
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;
  z-index: 1;
  border: 1px solid #1890ff;
  border-radius: 2px;
}

:deep(.custom-picker-dropdown .ant-picker-footer) {
  border-top: 1px solid #f0f0f0;
  padding: 4px 12px;
  text-align: center;
}

:deep(.custom-picker-dropdown .ant-picker-ranges) {
  display: flex;
  justify-content: space-around;
  margin: 4px 0;
  padding: 4px 0;
  overflow: hidden;
  line-height: 34px;
  text-align: left;
  list-style: none;
}

:deep(.custom-picker-dropdown .ant-picker-preset) {
  display: inline-block;
  margin: 0 0 0 8px;
}

:deep(.custom-picker-dropdown .ant-picker-preset:first-child) {
  margin-left: 0;
}

:deep(.custom-picker-dropdown .ant-picker-preset .ant-tag) {
  box-sizing: border-box;
  margin: 0;
  padding: 0 7px;
  color: #1890ff;
  font-size: 12px;
  line-height: 20px;
  white-space: nowrap;
  background: #e6f7ff;
  border: 1px solid #91d5ff;
  border-radius: 6px;
  cursor: pointer;
  transition: all 0.3s;
  display: inline-block;
}

:deep(.custom-picker-dropdown .ant-picker-preset .ant-tag:hover) {
  background: #bae7ff;
  border-color: #69c0ff;
}
</style>
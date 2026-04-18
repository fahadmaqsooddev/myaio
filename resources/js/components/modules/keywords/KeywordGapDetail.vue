<template>
  <div class="min-h-screen  text-white">
    <!-- Header -->
    <div class=" p-4 ">
      <div class="flex items-center justify-between max-w-7xl mx-auto">
        <div class="flex items-center space-x-4">
          <button @click="$emit('back-to-form')" class="p-2 hover:bg-gray-700 rounded-lg transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
          </button>
          <div class="pt-5">
            <h1 class="text-xl font-semibold">Keyword Gap Analysis</h1>
            <p class="text-sm text-gray-400">
              {{ analysisData.primary }} vs {{ analysisData.competitor }}
            </p>
          </div>
        </div>
        <div class="flex items-center space-x-2 bg-gray-500 px-2 py-1 rounded-lg">
          <span class="text-sm">United States</span>
          <img src="https://flagcdn.com/w320/us.png" alt="US Flag" class="w-6 h-3">
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto p-4 lg:p-6">
      <!-- Chart Section -->
      <div class="bg-gray-800 rounded-lg p-4 lg:p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6">
          <!-- Chart Area -->
          <div class="flex-1">
            <div class="mb-4">
              <h2 class="text-lg font-semibold mb-1">Ranking Keywords</h2>
              <p class="text-gray-400 text-sm">compared among selected sites</p>
            </div>

            <!-- Chart Container -->
            <div class="relative h-48 bg-gray-800 rounded-lg mb-4 overflow-hidden">
              <div ref="chartContainer" class="w-full h-full"></div>
            </div>


          </div>

          <!-- Right side: Presented data + Legend -->
          <div class="lg:w-80 flex flex-col gap-6">
            <!-- Presented data dropdown -->
            <div class="mb-6">
              <label class="block text-sm font-medium mb-1">Presented data</label>
              <p class="text-xs text-gray-400 mb-2">Choose what you want to see</p>
              <div class="relative">
                <select v-model="selectedDataView" @change="updateChartData"
                  class="bg-gray-700 border border-gray-600 rounded cursor-pointer py-2 pr-8 focus:outline-none  ">
                  <option value="Top 100 Keywords">Top 100 Keywords</option>
                  <option value="Top 50 Keywords">Top 50 Keywords</option>
                  <option value="All Keywords">All Keywords</option>
                </select>

              </div>
            </div>
            <!-- Legend -->
            <div class="space-y-3">
              <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-400">Legend:</span>
                <span class="text-xs text-gray-500">Presented values</span>
              </div>
              <div class="space-y-2">
                <div class="flex items-center space-x-2">
                  <div class="w-4 h-4 bg-blue-500 rounded"></div>
                  <span class="text-sm">Primary site</span>
                </div>
                <div class="flex items-center space-x-2">
                  <div class="w-4 h-4 bg-purple-500 rounded"></div>
                  <span class="text-sm">Competitors</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Tabs Section -->

      <div class="bg-gray-800 rounded-lg overflow-hidden">
        <!-- Tab Navigation -->
        <div class="border-b border-gray-700">
          <nav class="flex overflow-x-auto scrollbar-hide">
            <button v-for="tab in tabs" :key="tab.id" @click="activeTab = tab.id" :class="[
              'px-4 py-3 text-sm font-medium whitespace-nowrap transition-colors relative',
              activeTab === tab.id
                ? 'text-gray-400 border-b-2 border-yellow-400'
                : 'text-gray-400 hover:text-white'
            ]">
              {{ tab.name }}
              <span v-if="tab.count" class="ml-2 px-2 py-1 text-xs bg-gray-700 rounded-full">
                {{ getTabCount(tab.id) }}
              </span>
            </button>
          </nav>
        </div>

        <!-- Tab Content -->
        <div class="p-4 lg:p-6 bg-gray-100">
          <!-- Position Filter -->
          <div class="flex flex-wrap items-center gap-2 mb-2">
            <button v-for="position in positions" :key="position.value" @click="selectedPositions = position.value"
              :class="[
                'px-3 py-1 rounded text-sm font-medium transition-colors',
                selectedPositions === position.value
                  ? 'bg-blue-500 text-white'
                  : 'bg-gray-50 text-gray-600 hover:bg-gray-100 shadow-lg'
              ]">
              {{ position.label }}
            </button>

          </div>
          <!-- Filters and Export -->
          <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6 ">
            <div class="flex flex-wrap gap-2">
              <!-- Keyword Filter -->
              <div class="relative">
                <button @click="toggleDropdown('keyword')"
                  class="flex items-center space-x-2 px-3 py-2 rounded border border-gray-200 text-gray-700 shadow-lg bg-white hover:bg-gray-50 transition-colors">
                  <span class="text-sm">Keyword</span>
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                  </svg>
                </button>
                <div v-if="activeDropdown === 'keyword'"
                  class="absolute top-full left-0 mt-2 w-64 bg-white rounded-lg shadow-lg border z-30 p-4">
                  <div class="space-y-3">
                    <div class="flex items-center space-x-2">
                      <input type="radio" name="keywordCondition" id="contains" v-model="keywordFilter.condition"
                        value="contains" class="w-4 h-4 text-purple-600" />
                      <label for="contains" class="text-sm text-gray-700">Contains</label>
                    </div>
                    <input type="text" v-model="keywordFilter.value"
                      class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
                      placeholder="Enter keyword..." />
                    <div class="flex items-center space-x-2">
                      <input type="radio" name="keywordCondition" id="not-contain" v-model="keywordFilter.condition"
                        value="not-contain" class="w-4 h-4 text-purple-600" />
                      <label for="not-contain" class="text-sm text-gray-700">Doesn't contain</label>
                    </div>
                    <div class="flex items-center space-x-2">
                      <input type="radio" name="keywordCondition" id="starts" v-model="keywordFilter.condition"
                        value="starts" class="w-4 h-4 text-purple-600" />
                      <label for="starts" class="text-sm text-gray-700">Starts With</label>
                    </div>
                    <div class="flex items-center space-x-2">
                      <input type="radio" name="keywordCondition" id="ends" v-model="keywordFilter.condition"
                        value="ends" class="w-4 h-4 text-purple-600" />
                      <label for="ends" class="text-sm text-gray-700">Ends With</label>
                    </div>
                    <button
                      class="w-full py-2 px-4 bg-purple-500 text-white rounded-md hover:bg-purple-600 transition-colors text-sm font-medium">
                      Apply Filter
                    </button>
                  </div>
                </div>
              </div>

              <!-- Search Volume Filter -->
              <div class="relative">
                <button @click="toggleDropdown('searchVolume')"
                  class="flex items-center space-x-2 px-3 py-2 rounded border border-gray-200 text-gray-700 shadow-lg bg-white hover:bg-gray-50 transition-colors">
                  <span class="text-sm">Search volume</span>
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                  </svg>
                </button>
                <div v-if="activeDropdown === 'searchVolume'"
                  class="absolute top-full left-0 mt-2 w-64 bg-white rounded-lg shadow-lg border z-30 p-4">
                  <div class="space-y-2">
                    <h3 class="text-sm font-medium text-gray-700">Custom range</h3>
                    <div class="flex items-center gap-3">
                      <input type="text" v-model="searchVolumeFilter.from" placeholder="From"
                        class="flex-1 px-2 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 w-24" />
                      <input type="text" v-model="searchVolumeFilter.to" placeholder="To"
                        class="flex-1 px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 w-24" />
                    </div>
                    <button
                      class="w-full py-2 px-4 bg-purple-500 text-white rounded-md hover:bg-purple-600 transition-colors text-sm font-medium">
                      Apply Filter
                    </button>
                  </div>
                </div>
              </div>

              <!-- Primary Position Filter -->
              <div class="relative">
                <button @click="toggleDropdown('primaryPosition')"
                  class="flex items-center space-x-2 px-3 py-2 rounded border border-gray-200 text-gray-700 shadow-lg bg-white hover:bg-gray-50 transition-colors">
                  <span class="text-sm">{{ analysisData.primary }} position</span>
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                  </svg>
                </button>
                <div v-if="activeDropdown === 'primaryPosition'"
                  class="absolute top-full left-0 mt-2 bg-white rounded-lg shadow-lg border z-30 p-4 w-64">
                  <div class="space-y-2">
                    <h3 class="text-sm font-medium text-gray-700">Custom range</h3>
                    <div class="flex items-center gap-3">
                      <input type="text" v-model="primaryPositionFilter.from" placeholder="From"
                        class="flex-1 px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 w-24" />
                      <input type="text" v-model="primaryPositionFilter.to" placeholder="To"
                        class="flex-1 px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 w-24" />
                    </div>
                    <button
                      class="w-full py-2 px-4 bg-purple-500 text-white rounded-md hover:bg-purple-600 transition-colors text-sm font-medium">
                      Apply Filter
                    </button>
                  </div>
                </div>
              </div>

              <!-- Competitor Position Filter -->
              <div class="relative">
                <button @click="toggleDropdown('competitorPosition')"
                  class="flex items-center space-x-2 px-3 py-2 rounded border border-gray-200 text-gray-700 shadow-lg bg-white hover:bg-gray-50 transition-colors">
                  <span class="text-sm">{{ analysisData.competitor }} position</span>
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                  </svg>
                </button>
                <div v-if="activeDropdown === 'competitorPosition'"
                  class="absolute top-full left-0 mt-2 w-64 bg-white rounded-lg shadow-lg border z-30 p-4">
                  <div class="space-y-2">
                    <h3 class="text-sm font-medium text-gray-700">Custom range</h3>
                    <div class="flex items-center gap-2">
                      <input type="text" v-model="competitorPositionFilter.from" placeholder="From"
                        class="flex-1 px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 w-24" />
                      <input type="text" v-model="competitorPositionFilter.to" placeholder="To"
                        class="flex-1 px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 w-24" />
                    </div>
                    <button
                      class="w-full py-2 px-4 bg-purple-500 text-white rounded-md hover:bg-purple-600 transition-colors text-sm font-medium">
                      Apply Filter
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Export Button -->
            <button
              class="flex items-center space-x-2 px-4 py-2 rounded border border-gray-200 text-gray-700 shadow-lg bg-transparent transition-colors">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                </path>
              </svg>
              <span class="text-sm">Export</span>
            </button>
          </div>

          <!-- Data Table -->
          <div class="bg-white rounded-lg overflow-hidden">
            <div class="overflow-x-auto table-scroll">
              <table class="min-w-full">
                <thead class="sticky-header bg-gray-600/30">
                  <tr>
                    <th
                      class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider sticky left-0 z-10 min-w-80 text-gray-700 bg-transparent shadow-lg">
                      <div class="flex items-center space-x-1">
                        <span>Keyword</span>
                        <div class="flex flex-col">
                          <button @click="sort('keyword')" class="text-gray-500 hover:text-gray-700">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7">
                              </path>
                            </svg>
                          </button>
                          <button @click="sort('keyword')" class="text-gray-500 hover:text-gray-700">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                              </path>
                            </svg>
                          </button>
                        </div>
                      </div>
                    </th>
                    <th
                      class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-700 bg-transparent shadow-lg">
                      <div class="flex items-center space-x-1">
                        <span>MSV</span>
                        <div class="flex flex-col">
                          <button @click="sort('msv')" class="text-gray-500 hover:text-gray-700">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7">
                              </path>
                            </svg>
                          </button>
                          <button @click="sort('msv')" class="text-gray-500 hover:text-gray-700">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                              </path>
                            </svg>
                          </button>
                        </div>
                      </div>
                    </th>
                    <th
                      class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-700 bg-transparent shadow-lg">
                      <div class="flex items-center justify-center space-x-2">
                        <img :src="`https://www.google.com/s2/favicons?sz=16&domain_url=${analysisData.primary}`"
                          alt="Favicon" class="w-4 h-4">
                        <span class="truncate">{{ analysisData.primary }}</span>
                      </div>
                    </th>
                    <th
                      class="px-4 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-700 bg-transparent shadow-lg">
                      <div class="flex items-center justify-center space-x-2">
                        <img :src="`https://www.google.com/s2/favicons?sz=16&domain_url=${analysisData.competitor}`"
                          alt="Favicon" class="w-4 h-4">
                        <span class="truncate">{{ analysisData.competitor }}</span>
                      </div>
                    </th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="(item, index) in filteredData" :key="index" class="hover:bg-gray-100 transition-colors">
                    <td class="px-4 py-4 whitespace-nowrap sticky left-0 bg-white z-10 text-gray-900">
                      <div class="flex items-center space-x-2">
                        <a :href="`/research/keyword-researcher/new/${item.keyword.replace(/\s+/g, '+')}`"
                          target="_blank"
                          class="text-blue-400 hover:text-blue-300 flex items-center space-x-2 truncate">
                          <span class="truncate">{{ item.keyword }}</span>
                          <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                          </svg>
                        </a>
                      </div>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                      {{ item.msv }}
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 text-center">
                      {{ item.primaryPosition || '-' }}
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 text-center">
                      {{ item.competitorPosition || '-' }}
                    </td>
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

<script>
import { ref, computed, onMounted, nextTick, watch, onUnmounted } from 'vue'
import * as echarts from 'echarts';
import axios from 'axios';

export default {
  name: 'KeywordGapAnalysis',
  props: {
    analysisData: {
      type: Object,
      default: () => ({
        primary: 'speedygarageservices.com',
        competitor: 'precisiongaragedoorsct.com',
        date: '2024-01-15',
        time: '14:30'
      })
    }
  },
  emits: ['back-to-form'],
  setup(props, { emit }) {

    const activeDropdown = ref(null);
    const keywordFilter = ref({
      condition: 'contains',
      value: ''
    });
    const searchVolumeFilter = ref({
      from: '',
      to: ''
    });
    const primaryPositionFilter = ref({
      from: '',
      to: ''
    });
    const competitorPositionFilter = ref({
      from: '',
      to: ''
    });


    const chartContainer = ref(null)
    let chartInstance = null
    const selectedDataView = ref('Top 100 Keywords')
    const activeTab = ref('gap')
    const selectedPositions = ref('all')
    const sortConfig = ref({ key: null, direction: 'asc' })

    const tabs = [
      { id: 'gap', name: 'Keyword Gap', count: true },
      { id: 'common', name: 'Keywords in Common', count: true },
      { id: 'opportunities', name: 'Keyword Opportunities', count: true },
      { id: 'unique', name: 'Unique Keywords', count: true },
      { id: 'all', name: 'All Keywords', count: true }
    ]

    const positions = [
      { value: 'all', label: 'All Positions' },
      { value: 'top10', label: 'Top 10' }
    ]

    const allKeywordData = ref({
      gap: [],
      common: [],
      opportunities: [],
      unique: [],
      all: []
    })

    async function fetchGapData() {
      try {
        const resp = await axios.get('/api/keywords/keyword-gap-analysis')
        const payload = resp.data.data

        allKeywordData.value = payload
        allKeywordData.value.all = [
          ...payload.gap,
          ...payload.common,
          ...payload.opportunities,
          ...payload.unique
        ]

        updateChartData()
      } catch (e) {
        console.error('Failed to load keyword gap data', e)
      }
    }

    const keywordData = computed(() => {
      return allKeywordData.value[activeTab.value] || []
    })

    const filteredData = computed(() => {
      let filtered = keywordData.value

      // Apply position filter
      if (selectedPositions.value === 'top10') {
        filtered = filtered.filter(item =>
          (item.primaryPosition && item.primaryPosition <= 10) ||
          (item.competitorPosition && item.competitorPosition <= 10)
        )
      }

      // Apply sorting
      if (sortConfig.value.key) {
        filtered = [...filtered].sort((a, b) => {
          let aVal = a[sortConfig.value.key]
          let bVal = b[sortConfig.value.key]

          if (aVal === null) aVal = 999
          if (bVal === null) bVal = 999

          if (sortConfig.value.direction === 'asc') {
            return aVal > bVal ? 1 : -1
          } else {
            return aVal < bVal ? 1 : -1
          }
        })
      }

      return filtered
    })

    const chartData = computed(() => {
      // Collect all unique site names from filteredData
      const siteSet = new Set();
      filteredData.value.forEach(item => {
        if (item.primaryPosition !== null && item.primaryPosition !== undefined) siteSet.add(props.analysisData.primary);
        if (item.competitorPosition !== null && item.competitorPosition !== undefined) siteSet.add(props.analysisData.competitor);
      });
      // Fallback to at least primary and competitor if no data
      const labels = Array.from(siteSet.size ? siteSet : [props.analysisData.primary, props.analysisData.competitor]);

      // Count keywords for each site
      const siteCounts = {};
      labels.forEach(site => { siteCounts[site] = 0; });
      filteredData.value.forEach(item => {
        if (item.primaryPosition !== null && item.primaryPosition !== undefined) siteCounts[props.analysisData.primary]++;
        if (item.competitorPosition !== null && item.competitorPosition !== undefined) siteCounts[props.analysisData.competitor]++;
      });
      const values = labels.map(site => siteCounts[site]);

      return {
        labels, // array of website names
        values, // array of counts
        primaryCount: siteCounts[props.analysisData.primary] || 0,
        competitorCount: siteCounts[props.analysisData.competitor] || 0
      };
    })

    const getTabCount = (tabId) => {
      return allKeywordData.value[tabId]?.length || 0
    }

    const sort = (key) => {
      if (sortConfig.value.key === key) {
        sortConfig.value.direction = sortConfig.value.direction === 'asc' ? 'desc' : 'asc'
      } else {
        sortConfig.value.key = key
        sortConfig.value.direction = 'asc'
      }
    }

    const createChart = () => {
      if (!chartContainer.value) return

      // Initialize ECharts instance
      chartInstance = echarts.init(chartContainer.value)

      updateChartData()

      // Handle resize
      const resizeHandler = () => {
        chartInstance?.resize()
      }

      window.addEventListener('resize', resizeHandler)

      // Cleanup function
      return () => {
        window.removeEventListener('resize', resizeHandler)
        chartInstance?.dispose()
      }
    }

    const updateChartData = () => {
      if (!chartInstance) return

      const data = chartData.value

      // Use dynamic labels and values for any number of sites
      const option = {
        backgroundColor: 'transparent',
        tooltip: {
          trigger: 'axis',
          axisPointer: { type: 'shadow' },
          backgroundColor: 'rgba(0, 0, 0, 0.9)',
          borderColor: '#374151',
          borderWidth: 1,
          textStyle: { color: '#fff', fontSize: 12 },
          formatter: function (params) {
            const value = params[0].value;
            const name = params[0].name;
            const shortName = name.length > 20 ? name.substring(0, 20) + '...' : name;
            return `
                <div style="padding: 8px;">
                  <div style="color: #9CA3AF; font-size: 11px; margin-bottom: 4px;">${shortName}</div>
                  <div style="display: flex; align-items: center; gap: 6px;">
                    <div style="width: 8px; height: 8px; background: ${params[0].color}; border-radius: 2px;"></div>
                    <span style="font-weight: 500;">${value}</span>
                  </div>
                </div>
              `;
          }
        },
        grid: {
          left: '8%',
          right: '4%',
          bottom: '15%',
          top: '10%',
          containLabel: true
        },
        xAxis: {
          type: 'value',
          axisLabel: { color: '#9CA3AF', fontSize: 11 },
          axisLine: { show: false },
          axisTick: { show: false },
          splitLine: { lineStyle: { color: '#374151', type: 'dashed' } }
        },
        yAxis: {
          type: 'category',
          data: data.labels,
          axisLabel: {
            color: '#9CA3AF',
            fontSize: 11,
            formatter: function (value) {
              if (value.length > 25) return value.substring(0, 25) + '...';
              return value;
            }
          },
          axisLine: { show: false },
          axisTick: { show: false }
        },
        series: [{
          name: 'Ranking Keywords',
          type: 'bar',
          barWidth: '40%',
          data: data.values.map((val, idx) => ({
            value: val,
            itemStyle: {
              color: idx === 0 ? '#7F4EAD' : '#2D6CCA',
              borderRadius: [4, 4, 4, 4]
            }
          })),
          label: {
            show: true,
            position: 'right',
            color: '#fff',
            fontWeight: 'bold'
          },
          emphasis: {
            itemStyle: {
              shadowBlur: 10,
              shadowOffsetX: 0,
              shadowColor: 'rgba(0, 0, 0, 0.3)'
            }
          },
          animationDuration: 800,
          animationEasing: 'elasticOut'
        }]
      };

      chartInstance.setOption(option, true)
    }

    // Watch for tab changes, data view changes and position filter changes
    watch([activeTab, selectedDataView, selectedPositions], () => {
      updateChartData()
    })

    function toggleDropdown(dropdown) {
      activeDropdown.value = activeDropdown.value === dropdown ? null : dropdown;
    }

    function handleClickOutside(event) {
      if (!event.target.closest('.relative')) {
        activeDropdown.value = null;
      }
    }

    onMounted(() => {
      nextTick(() => {
        createChart()
        fetchGapData()
      })
      document.addEventListener('click', handleClickOutside);

    })

    onUnmounted(() => {
      document.removeEventListener('click', handleClickOutside);
    });

    return {
      chartContainer,
      selectedDataView,
      activeTab,
      selectedPositions,
      sortConfig,
      tabs,
      positions,
      keywordData,
      filteredData,
      chartData,
      sort,
      getTabCount,
      activeDropdown,
      keywordFilter,
      searchVolumeFilter,
      primaryPositionFilter,
      competitorPositionFilter,
      toggleDropdown
    }
  }
}
</script>

<style scoped>
.table-scroll::-webkit-scrollbar {
  height: 8px;
}

.table-scroll::-webkit-scrollbar-track {
  background: #374151;
}

.table-scroll::-webkit-scrollbar-thumb {
  background: #6B7280;
  border-radius: 4px;
}

.table-scroll::-webkit-scrollbar-thumb:hover {
  background: #9CA3AF;
}

.scrollbar-hide {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

.scrollbar-hide::-webkit-scrollbar {
  display: none;
}

.sticky-header {
  position: sticky;
  top: 0;
  z-index: 20;
}
</style>
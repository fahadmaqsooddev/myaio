<template>
  <div class="min-h-screen max-w-full text-white p-2 sm:p-4 md:p-6">
    <!-- Header -->
    <div class="mb-8">
      <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6 gap-4 md:gap-0 w-full">
        <div class="flex items-center w-full md:w-auto">
          <button @click="$emit('back')" class="mr-4 text-white hover:text-purple-400 w-10 h-10 flex-shrink-0">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
            </svg>
          </button>
          <h1 class="text-base xs:text-lg sm:text-xl font-semibold">Backlink Profile Comparison</h1>
        </div>
        <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2 w-full md:w-auto justify-end">
          <button class="flex items-center justify-center px-3 sm:px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 transition-colors text-sm sm:text-base w-full sm:w-auto">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
              <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
            </svg>
            Edit
          </button>
          <button class="flex items-center justify-center px-3 sm:px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded hover:bg-gray-600 transition-colors text-sm sm:text-base w-full sm:w-auto">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
            Export
          </button>
        </div>
      </div>

      <!-- Legend and Chart Type -->
      <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 sm:gap-0 w-full">
        <div class="flex flex-wrap items-center w-full sm:w-auto">
          <span class="mr-4 text-gray-300 text-sm">Legend:</span>
          <div class="flex flex-wrap space-x-4 sm:space-x-6 w-full sm:w-auto">
            <div class="flex items-center mb-2 sm:mb-0">
              <div class="w-3 h-3 bg-blue-600 rounded mr-2"></div>
              <span class="text-xs sm:text-sm text-gray-300">{{ row.primaryWebsite || 'dashboard.myaio.com' }}</span>
            </div>
            <div v-for="(c, idx) in row.competitorWebsites || []" :key="c">
              <div class="flex items-center mb-2 sm:mb-0">
                <div :class="['w-3 h-3 rounded mr-2', idx === 0 ? 'bg-sky-500' : 'bg-cyan-400']"></div>
                <span class="text-xs sm:text-sm text-gray-300">{{ c }}</span>
              </div>
            </div>
          </div>
        </div>
        <div class="flex items-center mt-2 sm:mt-0 w-full sm:w-auto">
          <span class="mr-4 text-gray-300 text-sm">Chart type:</span>
          <select class="bg-gray-800 border border-gray-600 text-white px-2 sm:px-3 py-1 rounded text-xs sm:text-sm w-full sm:w-auto">
            <option>Summary</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Charts Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 mb-8 md:mb-12 w-full">
      <!-- Domain Authority Chart -->
      <div class="bg-gray-800 rounded-lg p-4 md:p-6 w-full">
        <h3 class="text-base md:text-lg font-semibold mb-2 md:mb-4">Domain Authority</h3>
        <div ref="domainAuthorityChart" style="height: 200px;"></div>
      </div>

      <!-- Page Authority Chart -->
      <div class="bg-gray-800 rounded-lg p-4 md:p-6 w-full">
        <h3 class="text-base md:text-lg font-semibold mb-2 md:mb-4">Page Authority</h3>
        <div ref="pageAuthorityChart" style="height: 200px;"></div>
      </div>

      <!-- Linking Domains Chart -->
      <div class="bg-gray-800 rounded-lg p-4 md:p-6 w-full">
        <h3 class="text-base md:text-lg font-semibold mb-2 md:mb-4">Linking Domains</h3>
        <div ref="linkingDomainsChart" style="height: 200px;"></div>
      </div>

      <!-- Linking Pages Chart -->
      <div class="bg-gray-800 rounded-lg p-4 md:p-6 w-full">
        <h3 class="text-base md:text-lg font-semibold mb-2 md:mb-4">Linking Pages</h3>
        <div ref="linkingPagesChart" style="height: 200px;"></div>
      </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg overflow-hidden w-full">
      <div class="overflow-x-auto w-full">
        <table class="w-full min-w-[600px] text-xs sm:text-sm md:text-base">
          <thead class="bg-gray-100">
            <tr>
              <th class="text-left py-3 sm:py-4 px-4 sm:px-6 font-semibold text-gray-900 whitespace-nowrap">REFERING PAGE</th>
              <th class="text-left py-3 sm:py-4 px-2 sm:px-4 font-semibold text-gray-900 whitespace-nowrap">DA</th>
              <th class="text-left py-3 sm:py-4 px-2 sm:px-4 font-semibold text-gray-900 whitespace-nowrap">PA</th>
              <th class="text-center py-3 sm:py-4 px-2 sm:px-4 font-semibold text-gray-900 whitespace-nowrap">
                <div>SPAM</div>
                <div>SCORE</div>
              </th>
              <th class="text-center py-3 sm:py-4 px-2 sm:px-4 font-semibold text-gray-900 whitespace-nowrap">
                <div>LINKING</div>
                <div>DOMAINS</div>
              </th>
              <th class="text-center py-3 sm:py-4 px-2 sm:px-4 font-semibold text-gray-900 whitespace-nowrap">
                <div>LINKING</div>
                <div>PAGES</div>
              </th>
              <th class="text-center py-3 sm:py-4 px-2 sm:px-4 font-semibold text-gray-900 whitespace-nowrap">
                <div>DOFOLLOW</div>
                <div>LINKS</div>
              </th>
              <th class="text-center py-3 sm:py-4 px-2 sm:px-4 font-semibold text-gray-900 whitespace-nowrap">
                <div>NOFOLLOW</div>
                <div>LINKS</div>
              </th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(rowData, index) in tableData" :key="index" class="border-t border-gray-200 hover:bg-gray-50">
              <td class="py-3 sm:py-4 px-4 sm:px-6 text-gray-900 whitespace-nowrap">
                <div class="flex items-center">
                  <div :class="`w-3 h-3 rounded mr-3 ${rowData.colorClass}`"></div>
                  <a :href="rowData.url" target="_blank" class="text-blue-600 hover:text-blue-400 flex items-center">
                    {{ rowData.domain }}
                    <svg class="w-3 h-3 ml-1" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M11 3a1 1 0 100 2h2.586l-6.293 6.293a1 1 0 101.414 1.414L15 6.414V9a1 1 0 102 0V4a1 1 0 00-1-1h-5z" />
                      <path d="M5 5a2 2 0 00-2 2v8a2 2 0 002 2h8a2 2 0 002-2v-1a1 1 0 10-2 0v1H5V7h1a1 1 0 000-2H5z" />
                    </svg>
                  </a>
                </div>
              </td>
              <td class="py-3 sm:py-4 px-2 sm:px-4 text-gray-900 whitespace-nowrap">
                <div class="flex items-center justify-center">
                  <div class="relative w-8 h-8 sm:w-10 sm:h-10">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10 transform -rotate-90" viewBox="0 0 36 36">
                      <path
                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                        fill="none"
                        stroke="#374151"
                        stroke-width="2"
                      />
                      <path
                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                        fill="none"
                        stroke="#3b82f6"
                        stroke-width="2"
                        :stroke-dasharray="`${rowData.da}, 100`"
                      />
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                      <span class="text-xs font-semibold">{{ rowData.da }}</span>
                    </div>
                  </div>
                </div>
              </td>
              <td class="py-3 sm:py-4 px-2 sm:px-4 text-gray-900 whitespace-nowrap">
                <div class="flex items-center justify-center">
                  <div class="relative w-8 h-8 sm:w-10 sm:h-10">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10 transform -rotate-90" viewBox="0 0 36 36">
                      <path
                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                        fill="none"
                        stroke="#374151"
                        stroke-width="2"
                      />
                      <path
                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                        fill="none"
                        stroke="#3b82f6"
                        stroke-width="2"
                        :stroke-dasharray="`${rowData.pa}, 100`"
                      />
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                      <span class="text-xs font-semibold">{{ rowData.pa }}</span>
                    </div>
                  </div>
                </div>
              </td>
              <td class="py-3 sm:py-4 px-2 sm:px-4 text-center text-gray-900 whitespace-nowrap">
                <div class="inline-flex items-center px-2 sm:px-3 py-1 bg-gray-100 rounded-full">
                  <div :class="`w-2 h-2 rounded-full mr-2 ${rowData.spamColor}`"></div>
                  <span class="text-xs sm:text-sm">{{ rowData.spamScore }}</span>
                </div>
              </td>
              <td class="py-3 sm:py-4 px-2 sm:px-4 text-center text-gray-900 whitespace-nowrap">{{ rowData.linkingDomains }}</td>
              <td class="py-3 sm:py-4 px-2 sm:px-4 text-center text-gray-900 whitespace-nowrap">{{ rowData.linkingPages }}</td>
              <td class="py-3 sm:py-4 px-2 sm:px-4 text-center text-gray-900 whitespace-nowrap">{{ rowData.dofollowLinks }}</td>
              <td class="py-3 sm:py-4 px-2 sm:px-4 text-center text-gray-900 whitespace-nowrap">{{ rowData.nofollowLinks }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <!-- If you still do not see responsiveness, check your Tailwind config and ensure your build is not purging unused classes. -->
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import * as echarts from 'echarts'

const props = defineProps({
  row: Object
})

const tableData = ref([
  {
    domain: 'dashboard.myaio.com',
    url: 'https://dashboard.myaio.com',
    colorClass: 'bg-blue-600',
    da: 15,
    pa: 23,
    spamScore: '1%',
    spamColor: 'bg-green-500',
    linkingDomains: '867',
    linkingPages: '40.3K',
    dofollowLinks: '40.1K',
    nofollowLinks: '164'
  },
  {
    domain: 'chatgpt.com',
    url: 'https://chatgpt.com',
    colorClass: 'bg-sky-500',
    da: 84,
    pa: 72,
    spamScore: '34%',
    spamColor: 'bg-yellow-400',
    linkingDomains: '163.9K',
    linkingPages: '27.3M',
    dofollowLinks: '22.1M',
    nofollowLinks: '5.2M'
  },
  {
    domain: 'discord.com',
    url: 'https://discord.com',
    colorClass: 'bg-cyan-400',
    da: 94,
    pa: 78,
    spamScore: '1%',
    spamColor: 'bg-green-500',
    linkingDomains: '682.4K',
    linkingPages: '1.8B',
    dofollowLinks: '1.6B',
    nofollowLinks: '222.5M'
  }
])

const domainAuthorityChart = ref(null)
const pageAuthorityChart = ref(null)
const linkingDomainsChart = ref(null)
const linkingPagesChart = ref(null)

onMounted(() => {
  initCharts()
})

function initCharts() {
  initDomainAuthorityChart()
  initPageAuthorityChart()
  initLinkingDomainsChart()
  initLinkingPagesChart()
}

function initDomainAuthorityChart() {
  const chart = echarts.init(domainAuthorityChart.value)
  const option = {
    backgroundColor: 'transparent',
    grid: {
      left: '15%',
      right: '10%',
      top: '10%',
      bottom: '10%'
    },
    xAxis: {
      type: 'value',
      max: 100,
      axisLine: { show: false },
      axisTick: { show: false },
      axisLabel: { 
        color: '#9CA3AF',
        fontSize: 10
      },
      splitLine: {
        lineStyle: { color: '#374151' }
      }
    },
    yAxis: {
      type: 'category',
      data: tableData.value.map(d => d.domain),
      axisLine: { show: false },
      axisTick: { show: false },
      axisLabel: {
        color: '#E5E7EB',
        fontSize: 11
      }
    },
    series: [{
      type: 'bar',
      data: tableData.value.map((d, i) => ({ value: d.da, itemStyle: { color: [ '#2563EB', '#0EA5E9', '#22D3EE' ][i] }})),
      barWidth: 20,
      label: {
        show: true,
        position: 'right',
        color: '#E5E7EB',
        fontSize: 11
      }
    }]
  }
  chart.setOption(option)
}

function initPageAuthorityChart() {
  const chart = echarts.init(pageAuthorityChart.value)
  const option = {
    backgroundColor: 'transparent',
    grid: {
      left: '15%',
      right: '10%',
      top: '10%',
      bottom: '10%'
    },
    xAxis: {
      type: 'value',
      max: 100,
      axisLine: { show: false },
      axisTick: { show: false },
      axisLabel: { 
        color: '#9CA3AF',
        fontSize: 10
      },
      splitLine: {
        lineStyle: { color: '#374151' }
      }
    },
    yAxis: {
      type: 'category',
      data: tableData.value.map(d => d.domain),
      axisLine: { show: false },
      axisTick: { show: false },
      axisLabel: {
        color: '#E5E7EB',
        fontSize: 11
      }
    },
    series: [{
      type: 'bar',
      data: tableData.value.map((d, i) => ({ value: d.pa, itemStyle: { color: [ '#2563EB', '#0EA5E9', '#22D3EE' ][i] }})),
      barWidth: 20,
      label: {
        show: true,
        position: 'right',
        color: '#E5E7EB',
        fontSize: 11
      }
    }]
  }
  chart.setOption(option)
}

function initLinkingDomainsChart() {
  const chart = echarts.init(linkingDomainsChart.value)
  const option = {
    backgroundColor: 'transparent',
    grid: {
      left: '15%',
      right: '10%',
      top: '10%',
      bottom: '10%'
    },
    xAxis: {
      type: 'value',
      max: 700000,
      axisLine: { show: false },
      axisTick: { show: false },
      axisLabel: { 
        color: '#9CA3AF',
        fontSize: 10,
        formatter: function(value) {
          if (value >= 100000) return (value / 1000) + 'K'
          return value
        }
      },
      splitLine: {
        lineStyle: { color: '#374151' }
      }
    },
    yAxis: {
      type: 'category',
      data: tableData.value.map(d => d.domain),
      axisLine: { show: false },
      axisTick: { show: false },
      axisLabel: {
        color: '#E5E7EB',
        fontSize: 11
      }
    },
    series: [{
      type: 'bar',
      data: tableData.value.map((d, i) => ({ value: parseInt((d.linkingDomains+'').replace(/\D/g, '')), itemStyle: { color: [ '#2563EB', '#0EA5E9', '#22D3EE' ][i] }})),
      barWidth: 20,
      label: {
        show: true,
        position: 'right',
        color: '#E5E7EB',
        fontSize: 11,
        formatter: function(params) {
          if (params.value >= 1000) {
            return (params.value / 1000).toFixed(0) + 'K'
          }
          return params.value
        }
      }
    }]
  }
  chart.setOption(option)
}

function initLinkingPagesChart() {
  const chart = echarts.init(linkingPagesChart.value)
  const option = {
    backgroundColor: 'transparent',
    grid: {
      left: '15%',
      right: '10%',
      top: '10%',
      bottom: '10%'
    },
    xAxis: {
      type: 'value',
      max: 2000000000,
      axisLine: { show: false },
      axisTick: { show: false },
      axisLabel: { 
        color: '#9CA3AF',
        fontSize: 10,
        formatter: function(value) {
          if (value >= 1000000000) return (value / 1000000000).toFixed(1) + 'B'
          if (value >= 1000000) return (value / 1000000).toFixed(0) + 'M'
          if (value >= 1000) return (value / 1000).toFixed(0) + 'K'
          return value
        }
      },
      splitLine: {
        lineStyle: { color: '#374151' }
      }
    },
    yAxis: {
      type: 'category',
      data: tableData.value.map(d => d.domain),
      axisLine: { show: false },
      axisTick: { show: false },
      axisLabel: {
        color: '#E5E7EB',
        fontSize: 11
      }
    },
    series: [{
      type: 'bar',
      data: tableData.value.map((d, i) => ({ value: parseInt((d.linkingPages+'').replace(/\D/g, '')), itemStyle: { color: [ '#2563EB', '#0EA5E9', '#22D3EE' ][i] }})),
      barWidth: 20,
      label: {
        show: true,
        position: 'right',
        color: '#E5E7EB',
        fontSize: 11,
        formatter: function(params) {
          if (params.value >= 1000000000) {
            return (params.value / 1000000000).toFixed(1) + 'B'
          }
          if (params.value >= 1000000) {
            return (params.value / 1000000).toFixed(1) + 'M'
          }
          if (params.value >= 1000) {
            return (params.value / 1000).toFixed(1) + 'K'
          }
          return params.value
        }
      }
    }]
  }
  chart.setOption(option)
}
</script>

<style scoped>
::-webkit-scrollbar {
  height: 6px;
}

::-webkit-scrollbar-track {
  background: #374151;
}

::-webkit-scrollbar-thumb {
  background: #6B7280;
  border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
  background: #9CA3AF;
}

.hover\:bg-gray-750:hover {
  background-color: #374151;
}
</style> 
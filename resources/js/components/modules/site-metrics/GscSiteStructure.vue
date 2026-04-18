<template>
  <div class="min-h-screen bg-[#18191C] flex flex-col">
    <!-- Header -->
    <div class="px-10 pt-8 pb-2 bg-[#18191C]">
      <h1 class="text-2xl font-semibold text-white">Site Structure</h1>
    </div>
    <!-- Filters Bar -->
    <GSCPerformanceToolBar v-model="toolbar"/>
    <!-- Table -->
    <div class="bg-[#18191C] flex-1 px-10 py-8">
      <div class="bg-[#2A2B2E] rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="border-b border-gray-700">
                <th class="text-left font-medium px-6 py-4 text-gray-300">PATH</th>
                <th class="text-left font-medium px-6 py-4 text-gray-300">SUB DIRECTORIES</th>
                <th class="text-left font-medium px-6 py-4 text-gray-300">ORGANIC PAGES</th>
                <th class="text-left font-medium px-6 py-4 text-gray-300">ORGANIC KEYWORDS</th>
                <th class="text-left font-medium px-6 py-4 text-gray-300">ORGANIC TRAFFIC</th>
                <th class="text-left font-medium px-6 py-4 text-gray-300">ORGANIC IMPRESSIONS</th>
                <th class="text-left font-medium px-6 py-4 text-gray-300">TRAFFIC VALUE</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-700">
              <tr 
                v-for="(item, index) in siteData" 
                :key="index"
                class="hover:bg-gray-800 transition-colors cursor-pointer"
              >
                <td class="px-6 py-4">
                  <div>
                    <div class="text-white font-medium">{{ item.path }}</div>
                    <div class="text-gray-400 text-xs mt-1">Main directory</div>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <span class="text-white">{{ item.subDirectories }}</span>
                </td>
                <td class="px-6 py-4">
                  <span class="text-white">{{ item.organicPages.toLocaleString() }}</span>
                </td>
                <td class="px-6 py-4">
                  <span class="text-white">{{ item.organicKeywords.toLocaleString() }}</span>
                </td>
                <td class="px-6 py-4">
                  <div class="flex items-center space-x-2">
                    <span class="text-white">{{ item.organicTraffic.toLocaleString() }}</span>
                    <span :class="getTrafficChangeClass(item.trafficChange)" class="text-xs px-2 py-1 rounded">
                      {{ item.trafficChange > 0 ? '+' : '' }}{{ item.trafficChange }}%
                    </span>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <span class="text-white">{{ item.organicImpressions.toLocaleString() }}</span>
                </td>
                <td class="px-6 py-4">
                  <span class="text-green-400">${{ item.trafficValue.toLocaleString() }}</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        
        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-700 bg-[#2A2B2E]">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-400">
              Showing 1-{{ siteData.length }} of {{ siteData.length }} results
            </div>
            <div class="flex items-center space-x-2">
              <button class="px-3 py-1.5 text-sm bg-gray-700 text-gray-300 rounded hover:bg-gray-600 transition-colors">
                &lt;&lt;
              </button>
              <button class="px-3 py-1.5 text-sm bg-gray-700 text-gray-300 rounded hover:bg-gray-600 transition-colors">
                Prev
              </button>
              <button class="px-4 py-1.5 text-sm bg-purple-600 text-white rounded hover:bg-purple-700 transition-colors">
                Next Page
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive } from "vue"
import GSCPerformanceToolBar from "./GSCPerformanceToolBar.vue";

const toolbar = reactive({
  location: "Worldwide",
  dateRange: {
    startDate: new Date(),
    endDate: new Date(),
    option: "Last Month"
  },
  isShare: true
})

// Sample data
const siteData = [
  {
    path: "/",
    subDirectories: 8,
    organicPages: 1250,
    organicKeywords: 3420,
    organicTraffic: 45600,
    organicImpressions: 89000,
    trafficValue: 12500,
    trafficChange: 12.5
  },
  {
    path: "/blog",
    subDirectories: 15,
    organicPages: 890,
    organicKeywords: 2100,
    organicTraffic: 23400,
    organicImpressions: 45600,
    trafficValue: 7800,
    trafficChange: 8.2
  },
  {
    path: "/products",
    subDirectories: 6,
    organicPages: 450,
    organicKeywords: 1200,
    organicTraffic: 18900,
    organicImpressions: 32000,
    trafficValue: 5600,
    trafficChange: -3.1
  },
  {
    path: "/services",
    subDirectories: 4,
    organicPages: 320,
    organicKeywords: 890,
    organicTraffic: 12300,
    organicImpressions: 21000,
    trafficValue: 3400,
    trafficChange: 15.7
  },
  {
    path: "/about",
    subDirectories: 2,
    organicPages: 180,
    organicKeywords: 450,
    organicTraffic: 8900,
    organicImpressions: 15600,
    trafficValue: 2100,
    trafficChange: 5.3
  }
]

const getTrafficChangeClass = (change) => {
  if (change > 0) return "bg-green-900 text-green-300"
  if (change < 0) return "bg-red-900 text-red-300"
  return "bg-gray-700 text-gray-300"
}
</script> 
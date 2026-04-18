<template>
  <div class="bg-white p-6 rounded-lg shadow h-full">
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-lg font-semibold text-gray-800">Historical Metrics <i class="fas fa-info-circle text-xs text-gray-400"></i></h3>
      <div class="flex items-center space-x-4 text-sm">
        <div class="flex items-center space-x-2">
          <input type="checkbox" id="organic-kws" class="form-checkbox text-green-500 rounded-sm" checked>
          <label for="organic-kws" class="text-gray-600">Organic keywords</label>
        </div>
        <div class="flex items-center space-x-2">
          <input type="checkbox" id="organic-traffic" class="form-checkbox text-blue-500 rounded-sm" checked>
          <label for="organic-traffic" class="text-gray-600">Organic Traffic</label>
        </div>
        <div class="flex items-center space-x-2">
          <input type="checkbox" id="paid-traffic" class="form-checkbox text-purple-500 rounded-sm">
          <label for="paid-traffic" class="text-gray-600">Paid Traffic</label>
        </div>
      </div>
      <div class="flex items-center bg-gray-100 p-0.5 rounded-md text-sm">
        <button v-for="range in timeRanges" :key="range" 
          @click="activeRange = range"
          :class="['px-2 py-1 rounded', activeRange === range ? 'bg-white text-gray-800 shadow-sm' : 'text-gray-500']">
          {{ range }}
        </button>
      </div>
    </div>
    <div class="h-64 relative">
      <!-- This is a simplified SVG representation of the chart -->
      <svg class="w-full h-full" preserveAspectRatio="none">
        <!-- Grid lines -->
        <line v-for="y in 5" :key="`grid-${y}`" :y1="y*20+'%'" :y2="y*20+'%'" x1="0" x2="100%" stroke="#E5E7EB" stroke-width="1"/>

        <!-- X-axis labels -->
        <text v-for="(label, index) in xLabels" :key="label" :x="index * (100 / (xLabels.length -1)) + '%'" y="100%" dy="-5" text-anchor="middle" fill="#9CA3AF" font-size="10">
            {{ label }}
        </text>

        <!-- Y-axis labels -->
        <text x="0" y="0" dy="12" text-anchor="start" fill="#9CA3AF" font-size="10">3</text>
        <text x="0" y="25%" dy="5" text-anchor="start" fill="#9CA3AF" font-size="10">2.5</text>
        <text x="0" y="50%" dy="5" text-anchor="start" fill="#9CA3AF" font-size="10">1.5</text>
        <text x="0" y="75%" dy="5" text-anchor="start" fill="#9CA3AF" font-size="10">0.5</text>

        <!-- Data line -->
        <polyline points="0,95 8.3,95 16.6,95 24.9,95 33.2,95 41.5,95 49.8,95 58.1,95 66.4,95 74.7,95 83,20 91.3,40 100,60" fill="none" stroke="#3B82F6" stroke-width="2"/>
        <!-- Google icons -->
        <text x="80%" y="100%" dy="-20" text-anchor="middle" font-family="FontAwesome" font-size="14" fill="#4B5563">&#xf1a0;</text>
        <text x="95%" y="100%" dy="-20" text-anchor="middle" font-family="FontAwesome" font-size="14" fill="#4B5563">&#xf1a0;</text>
      </svg>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';

const timeRanges = ['1M', '3M', '6M', '1Y', '2Y', '3Y', '5Y', 'All time'];
const activeRange = ref('All time');

const xLabels = ['Dec 13', 'Apr 14', 'Aug 14', 'Dec 14', 'Apr 15', 'Aug 15', 'Dec 15', 'Apr 16', 'Aug 16', 'Dec 16', 'Apr 17', 'Dec 17', 'Dec 18', 'Apr 19', 'Aug 19', 'Dec 19', 'Apr 20', 'Aug 20', 'Dec 20', 'Apr 21', 'Aug 21', 'Dec 21', 'Apr 22', 'Aug 22', 'Dec 22', 'Apr 23', 'Aug 23', 'Dec 23', 'Apr 24', 'Aug 24', 'Dec 24', 'Jun 25'];

</script> 
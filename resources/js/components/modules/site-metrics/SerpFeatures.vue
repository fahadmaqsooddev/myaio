<template>
  <div class="bg-white p-6 rounded-lg shadow">
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-lg font-semibold text-gray-800">SERP Features <i class="fas fa-info-circle text-xs text-gray-400"></i></h3>
      <div class="flex items-center space-x-4 text-sm">
        <span>Org. Keyword Position History</span>
        <div class="flex items-center space-x-2">
          <span class="w-3 h-3 bg-green-500 rounded-sm"></span>
          <span>Top 3</span>
        </div>
        <div class="flex items-center space-x-2">
          <span class="w-3 h-3 bg-yellow-400 rounded-sm"></span>
          <span>Position 4 - 10</span>
        </div>
        <div class="flex items-center space-x-2">
          <span class="w-3 h-3 bg-blue-500 rounded-sm"></span>
          <span>Position 11 - 50</span>
        </div>
        <div class="flex items-center space-x-2">
          <span class="w-3 h-3 bg-gray-300 rounded-sm"></span>
          <span>Position 51 - 100</span>
        </div>
      </div>
    </div>
    <div class="h-80 relative">
      <!-- This is a simplified SVG representation of the chart -->
      <svg class="w-full h-full" preserveAspectRatio="none">
        <!-- Grid lines and Y-axis labels -->
        <g v-for="(y, index) in yAxisLabels" :key="y">
          <line :y1="index*25+'%'" :y2="index*25+'%'" x1="0" x2="100%" stroke="#E5E7EB" stroke-width="1"/>
          <text x="0" :y="index*25+'%'" dy="4" text-anchor="start" fill="#9CA3AF" font-size="12">{{ y }}</text>
        </g>

        <!-- X-axis labels -->
        <text v-for="(label, index) in xAxisLabels" :key="label" :x="index * (100 / (xAxisLabels.length -1)) + '%'" y="100%" dy="-5" text-anchor="middle" fill="#9CA3AF" font-size="12">
            {{ label }}
        </text>

        <!-- Bars -->
        <g transform="translate(5, 0) scale(0.9, 1)">
            <rect x="5%" y="10%" width="3%" height="90%" fill="#34D399" />
            <rect x="15%" y="40%" width="3%" height="60%" fill="#FBBF24" />
            <rect x="25%" y="70%" width="3%" height="30%" fill="#60A5FA" />
            <rect x="35%" y="95%" width="3%" height="5%" fill="#D1D5DB" />
            <rect x="75%" y="25%" width="3%" height="75%" fill="#34D399" />
            <rect x="85%" y="60%" width="3%" height="40%" fill="#FBBF24" />
        </g>

        <!-- Google icons -->
        <text x="80%" y="100%" dy="-20" text-anchor="middle" font-family="FontAwesome" font-size="14" fill="#4B5563">&#xf1a0;</text>
        <text x="95%" y="100%" dy="-20" text-anchor="middle" font-family="FontAwesome" font-size="14" fill="#4B5563">&#xf1a0;</text>
      </svg>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
const yAxisLabels = ['100%', '80%', '60%', '40%', '20%', '0%'];
const xAxisLabels = ['Organic Search', 'Direct', 'Referral', 'Social', 'Paid Search', 'Email', 'Other'];
</script> 
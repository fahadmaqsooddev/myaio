<template>
  <div class="w-full bg-[#19192D]">
    <div class="flex flex-col lg:flex-row w-full mt-0">
      <!-- Left Column - Content Metrics -->
      <div class="flex-1 lg:mr-4">
        <div class="space-y-4 px-3 mt-3">
          <!-- Content Score Section -->
          <div class="bg-[#19192D] shadow-sm rounded-xl overflow-hidden relative">
            
        
            <div v-if="loading" class="p-4 animate-pulse space-y-2">
              <div class="h-4 w-1/3 bg-[#1E1E2D] rounded"></div>
              <div class="h-3 w-1/2 bg-[#1E1E2D] rounded"></div>
              <div class="h-8 w-8 bg-[#1E1E2D] rounded-full absolute top-4 right-4"></div>
            </div>
            
            <div v-else-if="contentError" class="p-4 text-sm text-red-400">
              ⚠️ Unable to load content score data.
            </div>
            
            <div v-else>
              <div 
              class="flex items-center justify-between p-4 cursor-pointer"
              @click="toggleSection('content')"
              >
              <div class="flex items-center justify-between w-full">
                <!-- Left Side: Icon + Text -->
                <div class="flex items-center w-full lg:w-3/4">
                  <div class="mr-3">
                    <!-- Icon color matches score -->
                    <svg
                    width="16"
                    height="16"
                    viewBox="0 0 16 16"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                    >
                    <path
                    d="M15.0875 4.90938L11.1156 0.9125C10.825 0.65 10.4406 0.5 10.0938 0.5H5.90312C5.53312 0.5 5.17438 0.650156 4.91062 0.91375L0.91375 4.9125C0.65 5.175 0.5 5.53125 0.5 5.87813V10.0719C0.5 10.4419 0.650156 10.8006 0.91375 11.0644L4.88562 15.0612C5.175 15.35 5.53125 15.5 5.87813 15.5H10.0719C10.4419 15.5 10.8006 15.3498 11.0644 15.0863L15.0612 11.1144C15.35 10.825 15.5 10.4406 15.5 10.0938V5.90312C15.5 5.53125 15.35 5.17188 15.0875 4.90938ZM7.25 4.75C7.25 4.3375 7.5875 4 8 4C8.4125 4 8.75 4.33594 8.75 4.75V8.75C8.75 9.16406 8.41406 9.5 8 9.5C7.58594 9.5 7.25 9.16562 7.25 8.75V4.75ZM8 12.5C7.4575 12.5 7.0175 12.06 7.0175 11.5175C7.0175 10.975 7.45719 10.535 8 10.535C8.54281 10.535 8.9825 10.975 8.9825 11.5175C8.98125 12.0594 8.54375 12.5 8 12.5Z"
                    :fill="safeContentScore.color"
                    />
                  </svg>
                </div>
                
                <!-- Score Status + Description -->
                <div>
                  <div
                  class="font-medium text-sm"
                  :style="{ color: safeContentScore.color }"
                  >
                  {{ safeContentScore.status }}
                </div>
                <div class="text-white text-xs opacity-80">
                  {{ contentScoreDescription }}
                </div>
              </div>
            </div>
            
            <!-- Right Side: Circular Score Indicator -->
            <div class="flex items-center">
              <div class="relative w-8 h-8 mr-3">
                <svg class="w-8 h-8 transform -rotate-90" viewBox="0 0 32 32">
                  <!-- Background Circle -->
                  <circle
                  cx="16"
                  cy="16"
                  r="14"
                  stroke="#2A2A3A"
                  stroke-width="2"
                  fill="none"
                  />
                  <!-- Active Circle -->
                  <circle
                  cx="16"
                  cy="16"
                  r="14"
                  :stroke="safeContentScore.color"
                  stroke-width="2"
                  fill="none"
                  :stroke-dasharray="circleCircumference"
                  :stroke-dashoffset="
                  circleCircumference -
                  (safeContentScore.score / 100) * circleCircumference
                  "
                  stroke-linecap="round"
                  />
                </svg>
                
                <!-- Score Number -->
                <div class="absolute inset-0 flex items-center justify-center">
                  <span class="text-xs font-medium text-white">
                    {{ safeContentScore.score }}
                  </span>
                </div>
              </div>
              
              <!-- Dropdown Arrow -->
              <svg
              class="w-4 h-4 transform transition-transform duration-200 text-gray-400"
              :class="{ 'rotate-180': expandedSections.content }"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              >
              <polygon points="5,7 15,7 10,13" />
            </svg>
          </div>
        </div>
      </div>
      
      <!-- Chart -->
      <div
      v-show="expandedSections.content"
      class="px-4 pb-4 border-t border-gray-700"
      >
      <div
      ref="contentChart"
      class="h-48 mb-4"
      style="width: 100%; height: 280px"
      ></div>
    </div>
  </div>
</div>
<!-- 🧮 Word Count Section -->
<div class="bg-[#19192D] shadow-sm rounded-xl overflow-hidden relative">
  
  <!-- ✨ Shimmer Placeholder (while loading) -->
  <div v-if="loading" class="p-4 animate-pulse space-y-2">
    <div class="h-4 w-1/3 bg-[#1E1E2D] rounded"></div>
    <div class="h-3 w-1/2 bg-[#1E1E2D] rounded"></div>
    <div class="h-6 w-20 bg-[#1E1E2D] rounded absolute top-4 right-4"></div>
  </div>
  
  <!-- ❌ Error Message -->
  <div v-else-if="wordCountError" class="p-4 text-sm text-red-400">
    ⚠️ Unable to load word count data.
  </div>
  
  <!-- ✅ Actual Content -->
  <div v-else>
    <div
    class="flex items-center justify-between p-4 cursor-pointer"
    @click="toggleSection('wordcount')"
    >
    <div class="flex items-center justify-between w-full">
      <div class="flex items-center w-full lg:w-3/4">
        
        <!-- 🧩 Icon Column -->
        <div class="mr-3">
          <!-- ✅ Green Check (Good) -->
          <svg
          v-if="getWordCountStatus(yourWordCount, averageWordCount) === 'Good'"
          width="18"
          height="18"
          viewBox="0 0 24 24"
          xmlns="http://www.w3.org/2000/svg"
          class="fade-in"
          >
          <path
          d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1.41 14.59L6.7 12.7a1 1 0 0 1 1.41-1.41l2.49 2.49 5.29-5.29a1 1 0 1 1 1.41 1.41l-6 6a1 1 0 0 1-1.41 0z"
          fill="#22C55E"
          />
        </svg>
        
        <!-- 🛑 Red / Orange / Yellow Warning Octagon -->
        <svg
        v-else
        width="18"
        height="18"
        viewBox="0 0 24 24"
        xmlns="http://www.w3.org/2000/svg"
        :fill="getWordCountColor(yourWordCount, averageWordCount)"
        >
        <path
        d="M12 2a1 1 0 0 1 .707.293l9 9a1 1 0 0 1 0 1.414l-9 9a1 1 0 0 1-1.414 0l-9-9a1 1 0 0 1 0-1.414l9-9A1 1 0 0 1 12 2zm0 14a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm-1-8v5a1 1 0 0 0 2 0V8a1 1 0 0 0-2 0z"
        />
      </svg>
    </div>
    
    <!-- 📄 Text Column -->
    <div>
      <div
      class="font-medium text-sm"
      :style="{ color: getWordCountColor(yourWordCount, averageWordCount) }"
      >
      {{ wordCountStatusText }}
    </div>
    
    <div class="text-xs font-medium text-white opacity-80">
      {{ wordCountDescription }}
    </div>
  </div>
</div>

<!-- 📊 Right Column -->
<div class="flex items-center">
  <div
  class="text-sm font-medium mr-3"
  :style="{ color: getWordCountColor(yourWordCount, averageWordCount) }"
  >
  {{ yourWordCount }} words
</div>

<svg
class="w-6 h-6 transform transition-transform duration-200"
:class="{ 'rotate-180': expandedSections.wordcount }"
viewBox="0 0 24 24"
fill="black"
stroke="currentColor"
>
<polygon points="5,7 15,7 10,13" />
</svg>
</div>
</div>
</div>

<!-- 📈 Chart -->
<div
v-show="expandedSections.wordcount"
class="px-4 pb-4 border-t border-gray-100"
>
<div
ref="wordCountChart"
class="h-48 mb-4"
style="width: 100%; height: 280px;"
></div>
</div>
</div>
</div>
<!-- ✅ Readability Section -->
<div class="bg-[#19192D] shadow-sm rounded-xl overflow-hidden relative">
  
  <!-- ✨ Shimmer Placeholder (while loading) -->
  <div v-if="loading" class="p-4 animate-pulse space-y-2">
    <div class="h-4 w-1/3 bg-[#1E1E2D] rounded"></div>
    <div class="h-3 w-1/2 bg-[#1E1E2D] rounded"></div>
    <div class="h-6 w-16 bg-[#1E1E2D] rounded absolute top-4 right-4"></div>
  </div>
  
  <!-- ❌ Error Message -->
  <div v-else-if="readabilityError" class="p-4 text-sm text-red-400">
    ⚠️ Unable to load readability data.
  </div>
  
  <!-- ✅ Actual Content -->
  <div v-else>
    <div 
    class="flex items-center justify-between p-4 cursor-pointer"
    @click="toggleSection('readability')"
    >
    <div class="flex items-center justify-between w-full">
      <!-- Left Side: Icon + Info Text -->
      <div class="flex items-center w-full lg:w-3/4">
        <div class="mr-3">
          <!-- ℹ️ Info Icon -->
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
            <path
            d="M8 0C3.58 0 0 3.58 0 8s3.58 8 8 8 8-3.58 8-8S12.42 0 8 0zm1 12H7V7h2v5zm0-7H7V3h2v2z"
            :fill="readabilityColor"
            />
          </svg>
        </div>
        
        <!-- Status and Description -->
        <div class="flex flex-col">
          <div
          class="font-medium text-sm leading-tight truncate"
          :style="{ color: readabilityColor }"
          >
          {{ readabilityStatus }}
        </div>
        <div class="text-white text-xs opacity-80 leading-snug">
          {{ readabilityDescription }}
        </div>
      </div>
    </div>
    
    <!-- Right Side: Readability Level + Arrow -->
    <div class="flex items-center shrink-0 ml-2">
      <div
      class="text-sm font-medium mr-2 truncate"
      :style="{ color: readabilityColor }"
      >
      {{ readabilityLevel }}
    </div>
    <svg 
    class="w-5 h-5 transform transition-transform duration-200"
    :class="{ 'rotate-180': expandedSections.readability }"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    >
    <polygon points="5,7 15,7 10,13" />
  </svg>
</div>
</div>
</div>

<!-- Chart -->
<div
v-show="expandedSections.readability"
class="px-2 pb-4 border-t border-gray-700"
>
<div
ref="readabilityChart"
class="h-48 mb-1"
style="width: 100%; height: 240px;"
></div>
</div>
</div>
</div>

</div>
</div>
<!-- Right Column - Technical Score -->
<div class="w-full lg:w-96 mt-2 lg:mt-0">
  <!-- Technical Score Card -->
  <div class="bg-[#131327] rounded-xl p-5 flex flex-col justify-between shadow-[0_2px_8px_rgba(0,0,0,0.4)]">
    <div class="flex items-center justify-between mb-4">
      
      <!-- Left side: Icon + Status -->
      <div class="flex items-center gap-2">
        <!-- Icon dynamically colored by score -->
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
          <circle
          cx="12"
          cy="12"
          r="10"
          :stroke="getTechnicalColor(technicalScore.score)"
          stroke-width="2"
          fill="none"
          />
          <path
          d="M8 12L11 15L16 9"
          :stroke="getTechnicalColor(technicalScore.score)"
          stroke-width="2"
          stroke-linecap="round"
          v-if="technicalScore.score >= 70"
          />
          <path
          d="M12 8V13"
          :stroke="getTechnicalColor(technicalScore.score)"
          stroke-width="2"
          stroke-linecap="round"
          v-else-if="technicalScore.score >= 40"
          />
          <path
          d="M12 10V14"
          :stroke="getTechnicalColor(technicalScore.score)"
          stroke-width="2"
          stroke-linecap="round"
          v-else
          />
        </svg>
        
        <!-- Status Text -->
        <span
        :class="[
        'font-[Urbanist] font-semibold text-[15px]',
        getTechnicalBadgeClass(technicalScore.score)
        ]"
        >
        {{ getTechnicalStatusText(technicalScore.score) }}
      </span>
      </div>
  
    <!-- ✅ Correct Technical Score Gauge -->
    <div class="relative w-24 h-14 mt-2">
      <svg class="absolute inset-0 w-full h-full" viewBox="0 0 44 22">
        <!-- Background Arc -->
        <path
        d="M2 22 A20 20 0 0 1 42 22"
        stroke="#1B1B2D"
        stroke-width="2.5"
        fill="none"
        stroke-linecap="round"
        />
        
        <!-- Active Arc -->
        <path
        :d="generateGaugeArc2(technicalScore.score)"
        :stroke="getTechnicalColor(technicalScore.score)"
        stroke-width="2.5"
        fill="none"
        stroke-linecap="round"
        class="transition-all duration-700 ease-out"
        />
      </svg>
      
      <!-- Centered Score -->
      <div class="absolute inset-0 flex items-center justify-center translate-y-1">
        <span
        class="text-2xl font-semibold"
        :style="{ color: getTechnicalColor(technicalScore.score) }"
        >
        {{ technicalScore.score }}
      </span>
    </div>
  </div>
  
</div>

<!-- View Issues Button -->
<button
class="self-start mt-1 bg-[#2B82F7] hover:bg-[#3B91FF] text-white text-xs font-medium px-4 py-2 rounded-full transition-colors"
@click="openIssuesSidebar"
>
View Issues →
</button>

<!-- Sidebar -->
<Transition name="slide-right">
  <SidebarIssuesPage
  v-if="showIssuesSidebar"
  :score="technicalScore.score"
  :issues="pageIssuesData"
  :page-url="inputUrl"
  @close="closeIssuesSidebar"
  />
</Transition>
</div>
</div>

</div>
</div>
<!-- 🔥 Full-Width Page Speed Test with Shimmer -->
<div class="w-full mt-6">
  <div class="bg-[#131327] rounded-xl p-6 shadow-[0_2px_8px_rgba(0,0,0,0.4)] text-white w-full relative overflow-hidden">
    
    <!-- ✅ Header (always visible) -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-4 w-full relative z-20">
      <div class="flex flex-col">
        <div class="flex items-center gap-2 mb-3">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
            <circle cx="12" cy="12" r="9" stroke="#FFFFFF" stroke-width="1.6" />
            <path d="M12 7V12L15 14" stroke="#FFFFFF" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
          <h2 class="text-white font-semibold text-[15px] tracking-wide">
            Page Speed Test
          </h2>
        </div>
        
        <!-- Tabs -->
        <!-- Tabs (show only after data loads) -->
        <div
        v-if="!loadingMetrics"
        class="flex bg-[#1E1E2D] rounded-full overflow-hidden border border-[#2A2A3A] text-xs shadow-inner w-fit"
        >
        <button
        v-for="tab in ['Desktop', 'Mobile']"
        :key="tab"
        @click="activeTab = tab"
        class="px-4 py-1.5 font-medium transition-all duration-200 focus:outline-none"
        :class="[
        activeTab === tab
        ? 'bg-[#F4F4F5] text-[#0F0F12] shadow-sm'
        : 'bg-transparent text-[#A1A1AA] hover:text-white',
        ]"
        >
        {{ tab }}
      </button>
    </div>
    
    <!-- 🔁 Shimmer Placeholder for Tabs -->
    <div v-else class="h-7 w-32 bg-[#1E1E2D] rounded-full animate-pulse"></div>
  </div>
  
  <!-- Alert -->
  <!-- ✅ Dynamic Core Web Vitals Status Badge -->
  <div
  v-if="getCoreWebVitalsStatus(activeTab) !== 'Unknown'"
  class="flex items-center gap-2 px-3 py-2 rounded text-xs font-medium mt-3 lg:mt-0 transition-all duration-300"
  :class="getCoreWebVitalsBadgeClass(activeTab)"
  >
  <svg
  v-if="getCoreWebVitalsStatus(activeTab) === 'Passed'"
  width="16" height="16" fill="currentColor" viewBox="0 0 20 20"
  >
  <path
  fill-rule="evenodd"
  d="M16.707 5.293a1 1 0 010 1.414l-7.364 7.364a1 1 0 01-1.414 0L3.293 9.435a1 1 0 011.414-1.414l3.222 3.222 6.657-6.657a1 1 0 011.414 0z"
  clip-rule="evenodd"
  />
</svg>

<svg
v-else
width="16" height="16" fill="currentColor" viewBox="0 0 20 20"
>
<path
fill-rule="evenodd"
d="M18 10A8 8 0 112 10a8 8 0 0116 0zm-8-4a1 1 0 00-1 1v3a1 1 0 002 0V7a1 1 0 00-1-1zm0 8a1 1 0 100-2 1 1 0 000 2z"
clip-rule="evenodd"
/>
</svg>

<span>
  {{ activeTab }} Core Web Vitals:
  <span :class="getCoreWebVitalsTextClass(activeTab)">
    {{ getCoreWebVitalsStatus(activeTab) }}
  </span>
</span>
</div>

</div>

<!-- ✅ Main Body -->
<div class="relative w-full min-h-[250px]">
  <!-- Shimmer Loader (shows only for content area) -->
   <div
    v-if="pageSpeedTimeoutError || pageSpeedError"
    class="absolute inset-0 z-20 flex flex-col items-center justify-center bg-[#131327] bg-opacity-95 text-center px-4 py-6 space-y-4 rounded-lg"
  >
    <div class="flex flex-col items-center">
      <div
        class="flex items-center justify-center bg-[#2A1C1C] border border-[#5C1A1A] text-[#F87171] px-4 py-3 rounded-xl shadow-[0_0_10px_rgba(255,0,0,0.15)]"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-5 w-5 mr-2 text-[#F87171]"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 9v2m0 4h.01M5.07 19h13.86a2 2 0 001.73-3L13.73 4a2 2 0 00-3.46 0L3.34 16a2 2 0 001.73 3z"
          />
        </svg>
        <span class="text-sm font-medium">
          {{ pageSpeedTimeoutError || pageSpeedError }}
        </span>
      </div>
      <button
        @click="fetchMetrics"
        class="mt-5 bg-[#2563EB] hover:bg-[#3B82F6] text-white font-medium text-sm px-5 py-2 rounded-full transition-all duration-300"
      >
        Retry Test
      </button>
    </div>
  </div>
  <div
  v-else-if="loadingMetrics"
  class="absolute inset-0 z-10 bg-[#131327] bg-opacity-90 flex flex-col items-center justify-center"
  >
  <div class="w-4/5 max-w-[800px] animate-pulse space-y-6">
    <!-- Metrics Grid Placeholder -->
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-5 gap-4 mt-4">
      <div v-for="i in 5" :key="i" class="flex flex-col items-center space-y-3">
        <div class="h-3 w-16 bg-[#1E1E2D] rounded"></div>
        <div class="h-5 w-12 bg-[#1E1E2D] rounded"></div>
        <div class="h-3 w-14 bg-[#1E1E2D] rounded-full"></div>
      </div>
    </div>
    
    <!-- Gauge Placeholder -->
    <div class="mx-auto mt-8 flex flex-col items-center">
      <div class="h-24 w-48 bg-[#1E1E2D] rounded-lg"></div>
      <div class="h-3 w-20 mt-4 bg-[#1E1E2D] rounded"></div>
    </div>
  </div>
</div>

<!-- Actual Page Speed Test -->
<div v-else>
  <div class="flex flex-col xl:flex-row justify-between gap-6 w-full">
    <!-- Metrics -->
    <div class="flex-1 bg-[#0E0E1B] rounded-lg px-6 py-4 w-full">
      <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-5 gap-4">
        <div
        v-for="metric in getCurrentMetrics()"
        :key="metric.name"
        class="text-center"
        >
        <div class="text-[11px] text-gray-400 flex items-center justify-center gap-1 mb-1">
          {{ metric.name }}
        </div>
        <div class="text-sm font-medium text-gray-100">
          {{ metric.value }}
        </div>
        <div
        class="mt-1 inline-block text-[10px] px-2 py-[2px] rounded-full"
        :class="{
          'bg-[#1E4021] text-[#22C55E]': metric.status === 'Good' || metric.status === 'Fast',
          'bg-[#412E1E] text-[#F59E0B]': metric.status === 'Moderate',
          'bg-[#401E1E] text-[#F87171]': metric.status === 'Bad' || metric.status === 'Slow',
        }"
        >
        {{ metric.status }}
      </div>
    </div>
  </div>
</div>

<!-- Gauge -->
<!-- Gauge -->
<div
  class="bg-[#0E0E1B] rounded-lg flex flex-col items-center justify-center px-6 py-5 w-full xl:w-80 relative"
>
  <div class="text-[12px] text-gray-300 mb-2">
    {{ activeTab }} Performance
  </div>

  <!-- ✅ Correct Semi-Circle Arc Gauge -->

  <!-- ✅ Fixed Gradient Gauge -->
<div class="relative w-36 h-24 flex items-center justify-center">
    <svg viewBox="0 -10 120 80" class="w-full max-w-[200px] overflow-visible">
    <!-- Gradient Definition -->
    <defs>
      <linearGradient id="pageSpeedGrad" x1="0%" y1="0%" x2="100%" y2="0%">
        <stop offset="0%" :stop-color="gradientColors[0]" />
        <stop offset="100%" :stop-color="gradientColors[1]" />
      </linearGradient>
    </defs>

    <!-- Background Arc -->
    <path
      d="M10 50 A50 50 0 0 1 110 50"
      stroke="#1B1B2D"
      stroke-width="10"
      fill="none"
      stroke-linecap="round"
    />

    <!-- Active Arc with Gradient -->
    <path
      :d="generateGaugeArc(getTabScore(activeTab).score)"
      stroke="url(#pageSpeedGrad)"
      stroke-width="10"
      fill="none"
      stroke-linecap="round"
      class="transition-all duration-700 ease-in-out"
    />
  </svg>

  <!-- Center Score -->
  <div class="absolute flex flex-col items-center justify-center top-[28%]">
    <span
      class="text-3xl font-semibold"
      :style="{ color: getPageSpeedColor(getTabScore(activeTab).score) }"
    >
      {{ getTabScore(activeTab).score }}
    </span>
  </div>
</div>



  <!-- Status Text -->
  <div
    class="text-sm font-medium mt-1"
    :style="{ color: getPageSpeedColor(getTabScore(activeTab).score) }"
  >
    {{ getPerformanceLabel(getTabScore(activeTab).score) }}
  </div>
</div>



</div>
</div>
</div>
</div>
</div>


</template>

<script setup lang="ts">
import * as echarts from 'echarts';
import { onMounted, ref, computed, onUnmounted, nextTick,watch } from 'vue';
import axios from 'axios';
import SidebarIssuesPage from './SidebarIssuesPage.vue';

interface ContentScore {
  score: number;
  color: string;
  status: string;
}

function getTechnicalStatusText(score: number): string {
  const label = getTechnicalStatus(score);
  return `Technical Score is ${label}.`;
}


function getTechnicalStatus(score: number): string {
  if (score >= 80) return 'Excellent';
  if (score >= 60) return 'Good';
  if (score >= 40) return 'Fair';
  return 'Poor';
}

function getTechnicalColor(score: number): string {
  if (score >= 80) return '#22C55E';   // green
  if (score >= 60) return '#FACC15';   // yellow
  if (score >= 40) return '#F97316';   // orange
  return '#EF4444';                    // red
}

function getTechnicalBadgeClass(score: number): string {
  if (score >= 80) return 'text-green-400';
  if (score >= 60) return 'text-yellow-400';
  if (score >= 40) return 'text-orange-400';
  return 'text-red-400';
}


function getPageSpeedColor(score) {
  if (score >= 90) return '#22C55E';  // 🟢 Green
  if (score >= 70) return '#FACC15';  // 🟡 Yellow
  if (score >= 50) return '#FB923C';  // 🟠 Orange
  return '#EF4444';                   // 🔴 Red
}


const technicalScoreColorClass = computed(() => getTechnicalBadgeClass(props.technicalScore.score));
const technicalScoreBorderClass = computed(() => {
  const color = getTechnicalColor(props.technicalScore.score);
  return `border-[${color}]`;
});


const defaultScore: ContentScore = {
  score: 0,
  color: '#6B7280',
  status: 'Loading...'
};

// Initialize with default values
const contentScoreState = ref<ContentScore>(defaultScore);

// Safe computed property for content score
const safeContentScore = computed((): ContentScore => {
  if (!apiData.value?.competitors?.length) {
    return defaultScore;
  }
  
  const score = Math.round(apiData.value.competitors[0].content_score || 0);
  
  console.log("The score is",score);
  
  let status = '';
  let color = '';
  
  if (score >= 80) {
    status = 'Content Score is Excellent';
    color = '#22C55E'; // 🟢 Green
  } else if (score >= 60) {
    status = 'Content Score is Good';
    color = '#FACC15'; // 🟡 Yellow
  } else if (score >= 40) {
    status = 'Content Score is Average';
    color = '#F97316'; // 🟠 Orange
  } else {
    status = 'Content Score is Poor';
    color = '#F44336'; // 🔴 Red
  }
  
  return { score, color, status };
});



// Define props using defineProps
const props = defineProps({
  // Content Score Data
  contentScore: {
    type: Object,
    default: () => ({
      score: 0,
      status: '',
      color: '',
      chartData: {
        categories: [
        'speedyg...', 'a1garage #1', 'facebook #2', 'homedepot #3',
        'thelift... #4', 'walmart #5', 'overhea... #6', 'cbac #7', 'costco #8', 'gdsofusa #9'
        ],
        yourData: [38],
        competitorsData: [48, 80, 30, 25, 22, 0, 45, 33, 0, 60],
        suggestedRange: [40, 100]
      }
    })
  },
  // Word Count Data
  wordCount: {
    type: Object, 
    default: () => ({
      count: '',
      status: '',
      description: '',
      chartData: {
        categories: [
        'speedyg...', 'a1garage #1', 'facebook #2', 'homedepot #3',
        'thelift... #4', 'walmart #5', 'overhea... #6', 'cbac #7', 'costco #8', 'gdsofusa #9'
        ],
        yourData: [961],
        competitorsData: [1200, 0, 350, 700, 0, 450, 850, 0, 950],
        suggestedRange: [726, 1375]
      }
    })
  },
  // Readability Data
  readability: {
    type: Object,
    default: () => ({
      level: 'daadadadqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqq',
      status: 'adadadadsssssssssssssssssssssssssssssssss',
      description: 'adadadadadadad',
      chartData: {
        categories: [
        'speedyg...', 'a1garage', 'fb ', 'homedepot ',
        'thelift...', 'walmart', 'overhea... ', 'cbac',
        'costco ', 'gdsofusa'
        ],
        yourData: [3, null, null, null, null, null, null, null, null, null], // College level = 3
        competitorsData: [null, 2.5, 2.7, 2.3, 2.1, 1.8, 2.6, 2.4, 2.0, 2.2], // High School level around 2-3
        suggestedRange: { min: 1, max: 3 } // High School to College level
      }
    })
  },
  // Technical Score Data
  technicalScore: {
    type: Object,
    default: () => ({
      score: 0,
      status: '',
      color: ''
    })
  },
  
  // Page Speed Alerts
  pageSpeedAlerts: {
    type: Array,
    default: () => [
    {
      id: 1,
      message: 'Desktop Core Web Vitals: Failed',
      class: 'bg-red-50 text-red-600'
    },
    {
      id: 2,
      message: 'Mobile Core Web Vitals: Failed',
      class: 'bg-red-50 text-red-600'
    }
    ]
  },
  
  
  url: {
    type: String,
    required: false,
    default: '',
  },
  
  keyword: {
    type: String,
    required: false,
    default: '',
  },
  
  location: {
    type: String,
    required: false,
    default: '',
  },
  id: {
    type: Number,
    required: true,
  }, 
  
  selectedKeyword: {
    type: String,
    required: true
  },
  
  refresh: { type: Number, default: 0 },
  parentReady: { type: Boolean,default: false },

  
  
  // Page Speed Data (removed dummy, will use metrics.value)
});





const debounce = (fn, delay) => {
  let timeoutId;
  return (...args) => {
    clearTimeout(timeoutId);
    timeoutId = setTimeout(() => fn(...args), delay);
  };
};

// Add API data ref and loading state
const apiData = ref(null);
const loading = ref(true);

/// Reactive state for the sidebar
const showIssuesSidebar = ref(false);
const pageIssuesData = ref([]);

/// Function to open the new sidebar and populate it with data
const openIssuesSidebar = () => {
  // Sample data for the sidebar. Replace with your actual data from the audit.
  pageIssuesData.value = [
  { type: 'error', description: 'Missing title tag.', category: 'Technical' },
  { type: 'warning', description: 'Low word count.', category: 'Content' },
  { type: 'info', description: 'Image alt text is generic.', category: 'Content' },
  ];
  showIssuesSidebar.value = true;
};

const metrics = ref({ Desktop: null, Mobile: null })
const error = ref(false)
console.log("Props URL",props.url);
console.log("Props Keyword",props.keyword);
console.log("Props Location",props.location);
console.log("Props ID",props.id);

const inputUrl = ref(props.url); // You can bind this to a form input
const strategy = ref('desktop') // or 'mobile'
const id=ref(props.id);

// Helper to map lighthouseResult to our metrics table format
function mapLighthouseToMetrics(scores: any) {
  if (!scores) return { score: 0, color: '#ddd', metrics: [] };

  const perfScore = scores.performance_score
    ? Math.round((scores.performance_score || 0) * 100)
    : 0;

  // Color logic (green >=90, orange >=50, red <50)
  let color = '#1FAC47';
  if (perfScore < 50) color = '#F44343';
  else if (perfScore < 90) color = '#FF8536';

  const audits = scores;
  console.log("Audits Scores", audits);

  const metricsArr = [
    {
      name: 'Cumulative Layout Shift',
      value: audits.cumulative_layout_shift || '-',
      status: getCLSStatus(audits.cls_value) // ✅ use numeric value
    },
    {
      name: 'First Input Delay',
      // ✅ Append "ms"
      value: audits.first_input_delay
        ? `${audits.first_input_delay} ms`
        : '-',
      status: getFIDStatus(audits.fid_value) // ✅ numeric for status
    },
    {
      name: 'Largest Contentful Paint',
      // ✅ Append "s"
      value: audits.largest_contentful_paint
        ? `${audits.largest_contentful_paint} s`
        : '-',
      status: getLCPStatus(audits.lcp_value) // ✅ numeric for status
    },
    {
      name: 'Speed Index',
      // ✅ Append "s"
      value: audits.speed_index
        ? `${audits.speed_index} s`
        : '-',
      status: getSpeedIndexStatus(audits.sp_value) // ✅ numeric for status
    }
  ];

  return {
    score: perfScore,
    color,
    metrics: metricsArr
  };
}



function getCLSStatus(val) {
  if (val == null) return '';
  if (val <= 0.1) return 'Good';
  if (val <= 0.25) return 'Moderate';
  return 'Bad';
}
function getFIDStatus(val) {
  if (val == null) return '';
  if (val <= 100) return 'Fast';
  if (val <= 300) return 'Moderate';
  return 'Slow';
}
function getLCPStatus(val) {
  if (val == null) return '';
  if (val <= 2.5 * 1000) return 'Fast';
  if (val <= 4 * 1000) return 'Moderate';
  return 'Slow';
}
function getSpeedIndexStatus(val) {
  if (val == null) return '';
  if (val <= 3.4 * 1000) return 'Fast';
  if (val <= 5.8 * 1000) return 'Moderate';
  return 'Slow';
}

function getFCPStatus(val) {
  if (val == null) return '';
  if (val <= 1.8 * 1000) return 'Fast';
  if (val <= 3 * 1000) return 'Moderate';
  return 'Slow';
}

function getPerformanceLabel(score) {
  if (score >= 90) return 'Excellent';
  if (score >= 70) return 'Good';
  if (score >= 50) return 'Average';
  if (score < 50) return 'Poor';
  return 'Very Poor';
}

function getCoreWebVitalsStatus(tab) {
  const tabData = metrics.value[tab];
  if (!tabData || !tabData.metrics) return 'Unknown';
  
  // Check if all core web vitals are good
  const coreMetrics = tabData.metrics.filter(m => 
  ['Cumulative Layout Shift', 'First Input Delay', 'Largest Contentful Paint'].includes(m.name)
  );
  
  const allGood = coreMetrics.every(m => m.status === 'Good' || m.status === 'Fast');
  return allGood ? 'Passed' : 'Failed';
}

function getCoreWebVitalsClass(tab) {
  const status = getCoreWebVitalsStatus(tab);
  return status === 'Passed' ? 'text-green-600' : 'text-red-600';
}

function getCoreWebVitalsBadgeClass(tab) {
  const status = getCoreWebVitalsStatus(tab);
  if (status === 'Passed')
  return 'bg-[#16291B] text-[#22C55E]'; // 🟢 Green background
  if (status === 'Failed')
  return 'bg-[#351919] text-[#F87171]'; // 🔴 Red background
  return 'bg-[#1E1E2D] text-gray-400'; // ⚪ Neutral (Unknown)
}

function getCoreWebVitalsTextClass(tab) {
  const status = getCoreWebVitalsStatus(tab);
  if (status === 'Passed') return 'text-[#22C55E] font-semibold';
  if (status === 'Failed') return 'text-[#F87171] font-semibold';
  return 'text-gray-400';
}


const emit = defineEmits(['metrics-fetched','child-done']);

const allKeywordsData = ref([]); // store everything


const fetchData = async () => {
  loading.value = true;
  try {
    const authToken = localStorage.getItem("token");
    
    const response = await axios.post(
    `${import.meta.env.VITE_API_BASE_URL || "/api"}/content/competitor-content-scores`,
    {
      keyword: props.keyword,
      location: props.location,
      url: props.url,
      page_audit_id: props.id,
    },
    {
      headers: { Authorization: `Bearer ${authToken}` },
    }
    );
    
    // ✅ Handle case where backend returns success: true but data contains errors
    const responseData = response.data?.data;

    console.log("Responseeeeeeeeeeeeeeeeeeeeeeee Data",responseData);
    if (
    !responseData ||
    responseData.length === 0 ||
    responseData.every((item) => item.error)
    ) {
      console.warn("⚠️ API returned timeout or error for all keywords:", responseData);
      apiData.value = null;
      loading.value = false;
      return; // ⛔ Stop early
    }
    
    // ✅ Save the entire dataset
    allKeywordsData.value = responseData;
    apiData.value =
    allKeywordsData.value.find(
    (item) => item.keyword.toLowerCase() === props.selectedKeyword.toLowerCase()
    ) || allKeywordsData.value[0];
    
    console.log("✅ Selected Graph Data:", apiData.value);
    
    nextTick(() => {
      initContentChart();
      initWordCountChart();
      initReadabilityChart();
    });
  } catch (err) {
    console.error("❌ Error fetching data:", err);
    apiData.value = null;
  } finally {
    loading.value = false;
  }
};






const loadingMetrics = ref(true)
const pageSpeedTimeoutError = ref(null);
const pageSpeedError = ref(null);


const fetchMetrics = async () => {
  loadingMetrics.value = true;
  pageSpeedTimeoutError.value = null;
  pageSpeedError.value = null;

  try {
    const authToken = localStorage.getItem('token');
    if (!authToken) {
      throw new Error("No token found in localStorage");
    }

    const axiosConfig = {
      headers: { Authorization: `Bearer ${authToken}` },
    };

    // Run both desktop + mobile in parallel (with headers)
    const [desktopRes, mobileRes] = await Promise.all([
      axios.post(
        `${import.meta.env.VITE_API_BASE_URL || '/api'}/desktop-psi`,
        { url: inputUrl.value, page_audit_id: id.value },
        axiosConfig  // ✅ token passed here
      ),
      axios.post(
        `${import.meta.env.VITE_API_BASE_URL || '/api'}/mobile-psi`,
        { url: inputUrl.value, page_audit_id: id.value },
        axiosConfig  // ✅ token passed here too
      ),
    ]);

    // ✅ Desktop Result
    if (desktopRes.data.status && desktopRes.data.scores) {
      metrics.value.Desktop = {
        ...mapLighthouseToMetrics(desktopRes.data.scores),
        performanceScore: Math.round(
          (desktopRes.data.scores.performance_score || 0)
        ),
      };
    }

    // ✅ Mobile Result
    if (mobileRes.data.status && mobileRes.data.scores) {
      metrics.value.Mobile = {
        ...mapLighthouseToMetrics(mobileRes.data.scores),
        performanceScore: Math.round(
          (mobileRes.data.scores.performance_score || 0)
        ),
      };
    }

    // ✅ Sanity Check
    if (!metrics.value.Desktop && !metrics.value.Mobile) {
      pageSpeedError.value =
        "❌ No valid Page Speed data received. Please try again later.";
    }

    emit("metrics-fetched", {
      Desktop: metrics.value.Desktop,
      Mobile: metrics.value.Mobile,
    });
  } catch (error) {
    console.error("❌ Error fetching Page Speed metrics:", error);

    if (error.code === "ECONNABORTED") {
      pageSpeedTimeoutError.value =
        "⏱️ Page Speed test took too long and timed out. Please retry.";
    } else if (error.response?.status === 401) {
      pageSpeedError.value =
        "🔒 Unauthorized. Please log in again — token missing or expired.";
    } else {
      pageSpeedError.value =
        "⚠️ Failed to fetch Page Speed metrics. Please check your connection or try again later.";
    }

    metrics.value = { Desktop: null, Mobile: null };
  } finally {
    loadingMetrics.value = false;
  }
};




function getPageSpeedGradient(score: number) {
  if (score >= 90) {
    return { start: '#22C55E', end: '#16A34A', label: 'Excellent', textClass: 'text-green-400' }; // 🟢
  } else if (score >= 70) {
    return { start: '#FACC15', end: '#EAB308', label: 'Good', textClass: 'text-yellow-400' }; // 🟡
  } else if (score >= 50) {
    return { start: '#F97316', end: '#EA580C', label: 'Average', textClass: 'text-orange-400' }; // 🟠
  } else {
    return { start: '#EF4444', end: '#DC2626', label: 'Poor', textClass: 'text-red-400' }; // 🔴
  }
}


onMounted(() => {
  // fetchData();
  // fetchMetrics();
  
});


watch(
  () => [props.parentReady, props.refresh],
  async ([ready]) => {
    if (!ready) {
      // ✅ agar data already loaded hai to shimmer wapas na lagao
      if (apiData.value) return;
      loading.value = true;
      loadingMetrics.value = true;
      return;
    }

    loading.value = true;
    loadingMetrics.value = true;

    await Promise.allSettled([fetchData(), fetchMetrics()]);

    loading.value = false;
    loadingMetrics.value = false;

    emit("child-done");
  },
  { immediate: true }
);






watch(
() => props.selectedKeyword,
(newKeyword) => {
  if (!allKeywordsData.value.length) return;
  
  // update apiData for new keyword
  apiData.value =
  allKeywordsData.value.find(
  (item) => item.keyword.toLowerCase() === newKeyword.toLowerCase()
  ) || allKeywordsData.value[0];
  
  console.log("🔄 Switched to keyword:", newKeyword, apiData.value);
  
  // re-initialize charts
  nextTick(() => {
    if (contentChartInstance) {
      contentChartInstance.dispose();
      contentChartInstance = null;
    }
    if (wordCountChartInstance) {
      wordCountChartInstance.dispose();
      wordCountChartInstance = null;
    }
    if (readabilityChartInstance) {
      readabilityChartInstance.dispose();
      readabilityChartInstance = null;
    }
    
    initContentChart();
    initWordCountChart();
    initReadabilityChart();
  });
}
);


// Reactive state variables
const expandedSections = ref({
  content: false,
  wordcount: false,
  readability: false,
  pagespeed: false
});

const activeTab = ref('Desktop');

const contentChart = ref(null);
const wordCountChart = ref(null);
const readabilityChart = ref(null);

let contentChartInstance = null;
let wordCountChartInstance = null;
let readabilityChartInstance = null;

// Computed properties
const circleCircumference = computed(() => {
  const radius = 14;
  return 2 * Math.PI * radius;
});

const avgCompetitorScore = computed(() => {
  const arr = props.contentScore.chartData.competitorsData || [];
  if (!arr.length) return 0;
  const valid = arr.filter(v => typeof v === 'number');
  if (!valid.length) return 0;
  return Math.round(valid.reduce((a, b) => a + b, 0) / valid.length);
});

// Update wordCountDescription to show exact average
const wordCountDescription = computed(() => {
  const avg = apiData.value?.averages?.average_word_count || 0;
  const actual = yourWordCount.value;
  
  if (!avg) return 'Loading word count data...';
  
  const status = getWordCountStatus(actual, avg);
  return `Suggested Word Count is ${avg}`;
});

const wordCountStatusText = computed(() => {
  const avg = apiData.value?.averages?.average_word_count || 0;
  const actual = yourWordCount.value;
  
  if (!avg) return '';
  
  const status = getWordCountStatus(actual, avg);
  
  if (status === 'Good') return 'Word Count is within the suggested range.';
  if (status === 'Average') return 'Word Count is slightly below average.';
  if (status === 'Fair') return 'Word Count is below average.';
  if (status === 'Poor') return 'Word Count is much lower than average.';
  return '';
});



// Fix first competitor word count to show first competitor (index 0)
const firstCompetitorWordCount = computed(() => {
  if (!apiData.value?.competitors?.[0]) {
    return 0;
  }
  return apiData.value.competitors[0].word_count || 0;
});

// Add this computed property
const contentScoreDescription = computed(() => {
  if (!apiData.value?.averages?.average_content_score) {
    return 'Loading content score data...';
  }
  const avgScore = Math.round(apiData.value.averages.average_content_score);
  return `Average Content Score between top competitors is ${avgScore}.`;
});

// Add this computed property
const displayWordCount = computed(() => {
  if (!apiData.value?.competitors?.length) return 0;
  return apiData.value.competitors[0].word_count || 0;
});

// Methods

const getTabScore = (tab) => {
  if (!metrics.value || !metrics.value[tab]) return { score: 0, color: '#ddd' };
  return metrics.value[tab];
};

const getCurrentMetrics = () => {
  if (!metrics.value || !metrics.value[activeTab.value]) return [];
  return metrics.value[activeTab.value].metrics;
};

const getTabMetricsCount = (tab) => {
  if (!metrics.value || !metrics.value[tab] || !metrics.value[tab].metrics) return 0;
  return metrics.value[tab].metrics.length;
};

const getStatusClass = (status) => {
  const statusClasses = {
    'Bad': 'bg-red-50 text-red-600',
    'Slow': 'bg-red-50 text-red-600',
    'Fast': 'bg-green-50 text-green-600',
    'Good': 'bg-green-50 text-green-600',
    'Moderate': 'bg-orange-50 text-orange-600'
  };
  return statusClasses[status] || 'bg-gray-50 text-gray-600';
};

const toggleSection = async (section) => {
  expandedSections.value[section] = !expandedSections.value[section];
  
  if (expandedSections.value[section] && apiData.value) {
    await nextTick(); // wait for DOM render
    
    switch (section) {
      case 'content':
      if (!contentChartInstance) {
        initContentChart();
      }
      // 🔑 Ensure chart fits container after visible
      setTimeout(() => {
        contentChartInstance?.resize();
      }, 0);
      break;
      
      case 'wordcount':
      if (!wordCountChartInstance) {
        initWordCountChart();
      }
      setTimeout(() => {
        wordCountChartInstance?.resize();
      }, 0);
      break;
      
      case 'readability':
      if (!readabilityChartInstance) {
        initReadabilityChart();
      }
      setTimeout(() => {
        readabilityChartInstance?.resize();
      }, 0);
      break;
    }
  }
};



// Create debounced initialization function
const debouncedInitChart = debounce((section) => {
  switch (section) {
    case 'content':
    if (!contentChartInstance) initContentChart();
    break;
    case 'wordcount':
    if (!wordCountChartInstance) initWordCountChart();
    break;
    case 'readability':
    if (!readabilityChartInstance) initReadabilityChart();
    break;
  }
}, 100);

const getFormattedDomain = (url) => {
  try {
    const urlObj = new URL(url);
    return urlObj.hostname.replace('www.', '');
  } catch {
    return url.substring(0, 10) + '...';
  }
};

const initContentChart = () => {
  if (contentChart.value && !contentChartInstance) {
    contentChartInstance = echarts.init(contentChart.value);
    
    if (!apiData.value || loading.value) {
      contentChartInstance.showLoading({
        text: 'Loading data...',
        color: '#7F4EAD',
        textColor: '#000',
        maskColor: 'rgba(255, 255, 255, 0.8)',
      });
      return;
    }
    
    // Extract data from API response
    const competitors = apiData.value?.competitors || [];
    const firstCompetitor = competitors[0] || {};
    const yourScore = firstCompetitor.content_score || 0;
    const yourDomain = getFormattedDomain(firstCompetitor.url);
    
    // Map competitors excluding the first one
    const competitorData = competitors.slice(1).map(comp => ({
      url: comp.url,
      domain: getFormattedDomain(comp.url),
      score: comp.content_score || 0
    }));
    
    const avgScore = apiData.value?.averages?.average_content_score || 0;
    // Use exact average score for the suggested range
    const suggestedValue = Math.round(avgScore);  // This will be 67 in your case
    
    const option = {
      backgroundColor: 'transparent',
      grid: {
        left: '10%',
        right: '5%',
        top: '10%',
        bottom: '32%' // Increased even more for legend spacing
      },
      tooltip: {
        trigger: 'axis',
        backgroundColor: 'rgba(0,0,0,0.8)',
        textStyle: { color: '#fff', fontSize: 12 },
        formatter: function(params) {
          const domain = params[0].axisValue;
          let tooltip = `${domain}<br/>`;
          params.forEach(param => {
            if (param.value !== null && param.value !== undefined) {
              tooltip += `${param.marker}Score: ${param.value}<br/>`;
            }
          });
          return tooltip;
        }
      },
      legend: {
        data: ['You', 'Competitors', 'Suggested Range'],
        bottom: 10, // More padding from bottom
        itemGap: 45, // Significantly increased gap between items
        textStyle: { color: '#FFFFFF', fontSize: 12 },
        itemWidth: 12,
        itemHeight: 12,
        padding: [0, 0, 0, 0] // Top, right, bottom, left padding
      },
      xAxis: {
        type: 'category',
        data: [yourDomain, ...competitorData.map(comp => comp.domain)],
        axisLabel: {
          color: '#FFFFFF', // white axis labels
          fontSize: 11,
          interval: 0,
          rotate: 30,
          width: 80,
          overflow: 'truncate'
        }
      },
      yAxis: {
        type: 'value',
        min: 0,
        max: 100,
        interval: 20,
        axisLabel: { color:'#FFFFFF',fontSize: 10 },
        splitLine: { lineStyle: { color: '#f0f0f0', type: 'dashed' } }
      },
      series: [
      {
        name: 'You',
        type: 'bar',
        data: [yourScore, ...Array(competitorData.length).fill(null)],
        itemStyle: { 
          color: '#7F4EAD',
          borderRadius: [2, 2, 0, 0]
        },
        barWidth: '40%',
        z: 3
      },
      {
        name: 'Competitors',
        type: 'bar',
        data: [null, ...competitorData.map(comp => comp.score)],
        itemStyle: {
          color: '#D5DBE3',
          borderRadius: [2, 2, 0, 0]
        },
        barWidth: '40%',
        z: 2
      },
      {
        name: 'Suggested Range',
        type: 'line',
        // Use the exact average value for the line
        data: Array(competitorData.length + 1).fill(suggestedValue),
        lineStyle: {
          color: '#FFFFFF', // white axis labels
          width: 2,
          type: 'dashed'
        },
        symbol: 'none',
        markArea: {
          itemStyle: {
            color: 'rgba(34, 197, 94, 0.15)',
            borderColor: '#22c55e',
            borderWidth: 1,
            borderType: 'dashed'
          },
          data: [[
          { yAxis: suggestedValue }, // Use same value for min
          { yAxis: 100 }  // Keep max at 100
          ]]
        }
      }
      ]
    };
    
    contentChartInstance.hideLoading();
    contentChartInstance.setOption(option);
    // Force resize after DOM is ready
    nextTick(() => {
      contentChartInstance?.resize();
    });
    // Handle window resize
    window.addEventListener('resize', () => {
      contentChartInstance?.resize();
    });
  }
};


// 🧮 Dynamic Word Count Color Based on Suggested Range
function getWordCountColor(actual: number, suggested: number): string {
  // 🩹 Safety: handle missing suggested number gracefully
  if (!suggested || isNaN(suggested) || suggested === 0) {
    console.warn("⚠️ Missing or invalid suggested word count:", suggested);
    return '#9CA3AF'; // gray
  }
  
  if (!actual || actual === 0) return '#9CA3AF';
  
  const ratio = actual / suggested;
  
  if (ratio < 0.6) return '#EF4444'; // 🔴 red - much lower
  if (ratio < 0.9) return '#F97316'; // 🟠 orange - below average
  if (ratio <= 1.2) return '#22C55E'; // 🟢 green - within range
  if (ratio > 1.2 && ratio <= 1.5) return '#FACC15'; // 🟡 yellow - slightly above
  return '#F59E0B'; // 🟠 fallback mid tone
}





// 🧠 Status text helper (optional)
function getWordCountStatus(actual: number, suggested: number): string {
  if (!actual || !suggested) return 'Unknown';
  const ratio = actual / suggested;
  
  if (ratio < 0.6) return 'Poor';
  if (ratio < 0.9) return 'Fair';
  if (ratio <= 1.2) return 'Good';
  if (ratio > 1.2 && ratio <= 1.5) return 'Above Average';
  return 'High';
}



function getReadabilityColor(level: string): string {
  if (!level) return '#6B7280';
  const lvl = level.toLowerCase();
  
  if (lvl.includes('elementary') || lvl.includes('middle')) return '#EF4444'; // too simple
  if (lvl.includes('high-school')) return '#FACC15'; // average
  if (lvl.includes('college') || lvl.includes('professional')) return '#22C55E'; // ideal
  return '#6B7280';
}

const readabilityLevel = computed(() => {
  return apiData.value?.averages?.average_readability || 'Unknown';
});

const readabilityStatus = computed(() => {
  const level = readabilityLevel.value.toLowerCase();
  if (level.includes('elementary') || level.includes('middle'))
  return 'Readability is Too Simple.';
  if (level.includes('high'))
  return 'Readability is Fair.';
  if (level.includes('college') || level.includes('professional'))
  return 'Readability is Good.';
  return 'Readability is Unknown.';
});

const readabilityColor = computed(() => {
  const level = readabilityLevel.value.toLowerCase();
  if (level.includes('elementary') || level.includes('middle'))
  return '#EF4444'; // 🔴 red
  if (level.includes('high'))
  return '#FACC15'; // 🟡 yellow
  if (level.includes('college') || level.includes('professional'))
  return '#22C55E'; // 🟢 green
  return '#9CA3AF'; // ⚪ gray default
});

const initWordCountChart = () => {
  if (wordCountChart.value && !wordCountChartInstance) {
    wordCountChartInstance = echarts.init(wordCountChart.value);
    
    if (!apiData.value || loading.value) {
      wordCountChartInstance.showLoading({
        text: 'Loading data...',
        color: '#8b5cf6',
        textColor: '#000',
        maskColor: 'rgba(255, 255, 255, 0.8)',
      });
      return;
    }
    
    // Extract data from API response
    const competitors = apiData.value?.competitors || [];
    const competitorData = competitors.map(comp => ({
      url: comp.url || '',
      domain: getFormattedDomain(comp.url || ''),
      wordCount: comp.word_count || 0
    }));
    
    // Calculate average
    const avgWordCount = apiData.value?.averages?.average_word_count || 0;
    
    const option = {
      backgroundColor: 'transparent',
      grid: {
        left: '10%',
        right: '5%',
        top: '10%',
        bottom: '32%'
      },
      tooltip: {
        trigger: 'axis',
        backgroundColor: 'rgba(0,0,0,0.8)',
        textStyle: { color: '#fff', fontSize: 12 },
        formatter: function(params) {
          const domain = params[0].axisValue;
          let tooltip = `${domain}<br/>`;
          params.forEach(param => {
            if (param.value !== null && param.value !== undefined) {
              tooltip += `${param.marker}Words: ${param.value}<br/>`;
            }
          });
          return tooltip;
        }
      },
      legend: {
        data: ['You', 'Competitors', 'Suggested Word Count'],
        bottom: 10,
        itemGap: 45,
        textStyle: { color: '#FFFFFF', fontSize: 12 },
        itemWidth: 12,
        itemHeight: 12,
        padding: [0, 0, 0, 0]
      },
      xAxis: {
        type: 'category',
        data: competitorData.map(comp => comp.domain),
        axisLabel: {
          color: '#FFFFFF', // white axis labels
          fontSize: 11,
          interval: 0,
          rotate: 30,
          width: 80,
          overflow: 'truncate'
        }
      },
      yAxis: {
        type: 'value',
        min: 0,
        max: Math.max(...competitorData.map(comp => comp.wordCount)) * 1.2,
        axisLabel: {
          color: '#666',
          fontSize: 10,
          formatter: (value) => value >= 1000 ? `${(value/1000).toFixed(1)}K` : value
        },
        splitLine: { lineStyle: { color: '#f0f0f0', type: 'dashed' } }
      },
      series: [
      {
        name: 'You',
        type: 'bar',
        data: [competitorData[0].wordCount, ...Array(competitorData.length - 1).fill(null)],
        itemStyle: { 
          color: '#7F4EAD',  // Updated to match content score purple
          borderRadius: [2, 2, 0, 0]
        },
        barWidth: '40%',
        z: 3
      },
      {
        name: 'Competitors',
        type: 'bar',
        data: [null, ...competitorData.slice(1).map(comp => comp.wordCount)],
        itemStyle: {
          color: '#D5DBE3',  // Updated to match content score grey
          borderRadius: [2, 2, 0, 0]
        },
        barWidth: '40%',
        z: 2
      },
      {
        name: 'Suggested Word Count',
        type: 'line',
        data: Array(competitorData.length).fill(avgWordCount),
        lineStyle: {
          color: '#22c55e',
          width: 2,
          type: 'dashed'
        },
        symbol: 'none',
        markArea: {
          itemStyle: {
            color: 'rgba(34, 197, 94, 0.15)',
            borderColor: '#22c55e',
            borderWidth: 1,
            borderType: 'dashed'
          },
          data: [[
          { yAxis: avgWordCount },
          { yAxis: avgWordCount }
          ]]
        }
      }
      ]
    };
    nextTick(() => {
      wordCountChartInstance?.resize();
    });
    wordCountChartInstance.setOption(option);
  }
};


const yourWordCount = computed(() => {
  return apiData.value?.competitors?.[0]?.word_count || 0;
});

const averageWordCount = computed(() => {
  return apiData.value?.averages?.average_word_count || 0;
});

const initReadabilityChart = () => {
  if (readabilityChart.value && !readabilityChartInstance) {
    readabilityChartInstance = echarts.init(readabilityChart.value);
    
    if (!apiData.value || loading.value) {
      readabilityChartInstance.showLoading({
        text: 'Loading data...',
        color: '#8b5cf6',
        textColor: '#fff',
        maskColor: 'rgba(0, 0, 0, 0.3)',
      });
      return;
    }
    
    const competitors = apiData.value?.competitors || [];
    const yourUrl = props.url?.trim() || '';
    
    // Place your URL first
    const orderedCompetitors = [
    ...competitors.filter((c) => c.url === yourUrl),
    ...competitors.filter((c) => c.url !== yourUrl),
    ];
    
    // ✅ Mapping readability levels to numeric scores
    const levelMap = {
      'Elementary-level': 1,
      'Middle School-level': 2,
      'High School-level': 3,
      'College-level': 4,
      'High': 3,
      'College': 4,
    };
    
    const getScore = (level) => levelMap[level] || 0;
    
    const categories = orderedCompetitors.map((c) => getFormattedDomain(c.url));
    const yourData = orderedCompetitors.map((c) =>
    c.url === yourUrl ? getScore(c.readability) : null
    );
    const competitorData = orderedCompetitors.map((c) =>
    c.url !== yourUrl ? getScore(c.readability) : null
    );
    
    // ✅ Suggested Range: High School → College
    const suggestedRange = [3, 4];
    
    const option = {
      backgroundColor: 'transparent',
      grid: { left: '10%', right: '5%', top: '10%', bottom: '30%', containLabel: true },
      tooltip: {
        trigger: 'axis',
        backgroundColor: 'rgba(0,0,0,0.85)',
        borderWidth: 0,
        textStyle: { color: '#fff', fontSize: 12 },
        formatter: (params) => {
          const domain = params[0].axisValue;
          let tooltip = `<b>${domain}</b><br/>`;
          params.forEach((p) => {
            if (p.value) {
              const label =
              Object.keys(levelMap).find((k) => levelMap[k] === p.value) || 'N/A';
              tooltip += `${p.marker}${p.seriesName}: ${label}<br/>`;
            }
          });
          return tooltip;
        },
      },
      legend: {
        data: ['You', 'Competitors', 'Suggested Range'],
        bottom: 10,
        itemGap: 45,
        textStyle: { color: '#FFFFFF', fontSize: 12 },
        itemWidth: 12,
        itemHeight: 12,
      },
      xAxis: {
        type: 'category',
        data: categories,
        axisLabel: {
          color: '#FFFFFF',
          fontSize: 11,
          interval: 0,
          rotate: 30,
          width: 80,
          overflow: 'truncate',
        },
      },
      yAxis: {
        type: 'value',
        min: 1,
        max: 4,
        interval: 1,
        axisLabel: {
          color: '#AAAAAA',
          fontSize: 10,
          formatter: (val) => {
            const label = Object.keys(levelMap).find((k) => levelMap[k] === val);
            return label ? label.replace('-level', '') : '';
          },
        },
        splitLine: { lineStyle: { color: '#2A2A3A', type: 'solid' } },
      },
      series: [
      {
        name: 'Suggested Range',
        type: 'bar',
        markArea: {
          silent: true,
          itemStyle: {
            color: 'rgba(34,197,94,0.15)',
            borderColor: '#22C55E',
            borderWidth: 1.5,
            borderType: 'dashed',
          },
          data: [[{ yAxis: suggestedRange[0] }, { yAxis: suggestedRange[1] }]],
        },
        data: [],
      },
      {
        name: 'You',
        type: 'bar',
        data: yourData,
        itemStyle: {
          color: '#8B5CF6',
          borderRadius: [3, 3, 0, 0],
        },
        barWidth: '40%',
        z: 3,
      },
      {
        name: 'Competitors',
        type: 'bar',
        data: competitorData,
        itemStyle: {
          color: '#D1D5DB',
          borderRadius: [3, 3, 0, 0],
        },
        barWidth: '40%',
        z: 2,
      },
      ],
    };
    
    readabilityChartInstance.hideLoading();
    readabilityChartInstance.setOption(option);
    nextTick(() => readabilityChartInstance.resize());
  }
};


const gradientColors = computed(() => {
  const score = getTabScore(activeTab.value).score;
  if (score >= 90) return ['#16A34A', '#22C55E']; // green
  if (score >= 70) return ['#FBBF24', '#FACC15']; // yellow
  if (score >= 50) return ['#FB923C', '#F97316']; // orange
  return ['#DC2626', '#EF4444']; // red
});



 const generateGaugeArc = (percent) => {
  // Clamp 0–100
  const p = Math.min(Math.max(percent, 0), 100);

  // Convert percent (0–100) → angle (180° total for semi-circle)
  const angle = (p / 100) * 180;
  const radians = (Math.PI / 180) * angle;

  // Circle center (60,50), radius = 50
  const x = 60 - 50 * Math.cos(radians);
  const y = 50 - 50 * Math.sin(radians);

  // Sweep from left (10,50) toward right
  return `M10 50 A50 50 0 0 1 ${x.toFixed(2)} ${y.toFixed(2)}`;
};





function generateGaugeArc2(score) {
  const radius = 20;
  const centerX = 24;
  const centerY = 24;

  const clamped = Math.max(0, Math.min(score, 100));

  // ✅ Map score (0–100) to 180° arc (Math.PI radians)
  const startAngle = Math.PI; // left
  const endAngle = Math.PI + (Math.PI * clamped) / 100; // right fill

  const startX = centerX + radius * Math.cos(startAngle);
  const startY = centerY + radius * Math.sin(startAngle);
  const endX = centerX + radius * Math.cos(endAngle);
  const endY = centerY + radius * Math.sin(endAngle);

  const largeArcFlag = clamped > 50 ? 1 : 0;

  // ✅ Adjusted arc path (fills perfectly up to score)
  return `M ${startX} ${startY} A ${radius} ${radius} 0 ${largeArcFlag} 1 ${endX} ${endY}`;
}




const readabilityDescription = computed(() => {
  const avg = apiData.value?.averages?.average_readability || '';
  if (!avg) return 'Loading readability data...';
  return `Average Readability between top competitors is ${avg}-level.`;
});



// Add the closeIssuesSidebar function in the script setup
const closeIssuesSidebar = () => {
  showIssuesSidebar.value = false;
};

// Add cleanup on unmount
onUnmounted(() => {
  if (contentChartInstance) {
    contentChartInstance.dispose();
    contentChartInstance = null;
  }
  if (wordCountChartInstance) {
    wordCountChartInstance.dispose();
    wordCountChartInstance = null;
  }
  if (readabilityChartInstance) {
    readabilityChartInstance.dispose();
    readabilityChartInstance = null;
  }
});
</script>
<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700&display=swap');

.transition-all {
  transition-property: all;
  transition-duration: 150ms;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
}

/* Add slide transition styles */
.slide-right-enter-active,
.slide-right-leave-active {
  transition: transform 0.3s ease;
}

.slide-right-enter-from,
.slide-right-leave-to {
  transform: translateX(100%);
}

.slide-right-enter-to,
.slide-right-leave-from {
  transform: translateX(0);
}

@keyframes shimmer {
  0% { background-position: -1000px 0; }
  100% { background-position: 1000px 0; }
}

.animate-pulse > * {
  background: linear-gradient(90deg, #1E1E2D 25%, #2A2A3A 50%, #1E1E2D 75%);
  background-size: 1000px 100%;
  animation: shimmer 1.5s infinite linear;
}

</style>

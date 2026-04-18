<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Header -->
    <div class="bg-gray-800 text-white p-4">
      <div class="flex items-center">
        <button @click="goToProjectsList" class="flex items-center text-gray-300 hover:text-white text-base font-medium mb-4">
                <svg aria-hidden="true" focusable="false" data-prefix="far" data-icon="arrow-left" class="w-5 h-5 mr-2" viewBox="0 0 448 512"><path fill="currentColor" d="M7.4 273.4C2.7 268.8 0 262.6 0 256s2.7-12.8 7.4-17.4l176-168c9.6-9.2 24.8-8.8 33.9 .8s8.8 24.8-.8 33.9L83.9 232 424 232c13.3 0 24 10.7 24 24s-10.7 24-24 24L83.9 280 216.6 406.6c9.6 9.2 9.9 24.3 .8 33.9s-24.3 9.9-33.9 .8l-176-168z"></path></svg>
                Back to Reports List
              </button>
       
      </div>
    </div>

    <!-- Tabs -->
    <div class="bg-gray-800 text-white border-b border-gray-700">
      <div class="flex space-x-0">
        <button 
          v-for="tab in tabs" 
          :key="tab.id"
          @click="activeTab = tab.id"
          :class="[
            'px-4 py-3 text-sm border-b-2 transition-colors',
            activeTab === tab.id 
              ? 'border-orange-400 text-white bg-gray-700' 
              : 'border-transparent text-gray-300 hover:text-white hover:bg-gray-700'
          ]"
        >
          {{ tab.name }}
        </button>
      </div>
    </div>

    <!-- Main Content -->
    <div class="flex">
      <!-- Sidebar -->
      <div class="w-64 h-screen bg-white border-r border-gray-200 p-4">
        <h3 class="text-lg font-semibold mb-4 text-gray-800">Report Configuration</h3>
        
        <!-- Google Analytics Sidebar -->
        <div v-if="activeTab === 'googleAnalytics'">
          <!-- GA Property -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">GA Property</label>
            <select 
              v-model="selectedProperty"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            >
              <option value="">Select Project</option>
              <option value="project1">Project 1</option>
            </select>
          </div>

          <!-- Location -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
            <select 
              v-model="selectedLocation"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            >
              <option value="US">🇺🇸 United States</option>
            </select>
          </div>

          <!-- Date Range -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
            <button class="w-full px-3 py-2 border border-gray-300 rounded-md text-left focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent flex items-center justify-between">
              <span class="flex items-center">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                </svg>
                Last 1 month
              </span>
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M7 10l5 5 5-5z"/>
              </svg>
            </button>
          </div>

          <!-- Metrics -->
          <div class="mb-6">
            <div class="flex items-center justify-between mb-3">
              <span class="text-sm font-medium text-gray-700">Metrics: {{ selectedMetrics.length }} of {{ gaMetrics.length }} selected</span>
            </div>
            <div class="space-y-2 text-sm">
              <label 
                v-for="metric in gaMetrics" 
                :key="metric.id"
                class="flex items-center cursor-pointer"
              >
                <input 
                  type="checkbox" 
                  :value="metric.id"
                  v-model="selectedMetrics"
                  class="mr-3 rounded text-blue-600 focus:ring-blue-500"
                  checked
                >
                <span class="text-gray-700">{{ metric.name }}</span>
              </label>
            </div>
          </div>

          <!-- Download Button -->
          <button class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2 px-4 rounded-md flex items-center justify-center">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 384 512">
              <path d="M64 0C28.7 0 0 28.7 0 64L0 448c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-288-128 0c-17.7 0-32-14.3-32-32L224 0 64 0zM256 0l0 128 128 0L256 0zM216 232l0 102.1 31-31c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9l-72 72c-9.4 9.4-24.6 9.4-33.9 0l-72-72c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l31 31L168 232c0-13.3 10.7-24 24-24s24 10.7 24 24z"/>
            </svg>
            Download Report
          </button>
        </div>

        <!-- Search Console Sidebar -->
        <div v-else-if="activeTab === 'searchConsole'">
          <!-- Search Console Property -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Search Console Property</label>
            <select 
              v-model="selectedSearchProperty"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
            >
              <option value="">Select Property</option>
              <option value="example.com">example.com</option>
              <option value="www.example.com">www.example.com</option>
            </select>
          </div>

          <!-- Search Type -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Search Type</label>
            <select 
              v-model="selectedSearchType"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
            >
              <option value="web">Web</option>
              <option value="image">Image</option>
              <option value="video">Video</option>
              <option value="news">News</option>
            </select>
          </div>

          <!-- Date Range -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
            <button class="w-full px-3 py-2 border border-gray-300 rounded-md text-left focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent flex items-center justify-between">
              <span class="flex items-center">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                </svg>
                Last 3 months
              </span>
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M7 10l5 5 5-5z"/>
              </svg>
            </button>
          </div>

          <!-- Metrics -->
          <div class="mb-6">
            <div class="flex items-center justify-between mb-3">
              <span class="text-sm font-medium text-gray-700">Metrics: {{ selectedSearchMetrics.length }} of {{ searchConsoleMetrics.length }} selected</span>
            </div>
            <div class="space-y-2 text-sm">
              <label 
                v-for="metric in searchConsoleMetrics" 
                :key="metric.id"
                class="flex items-center cursor-pointer"
              >
                <input 
                  type="checkbox" 
                  :value="metric.id"
                  v-model="selectedSearchMetrics"
                  class="mr-3 rounded text-green-600 focus:ring-green-500"
                  checked
                >
                <span class="text-gray-700">{{ metric.name }}</span>
              </label>
            </div>
          </div>

          <!-- Download Button -->
          <button class="w-full bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded-md flex items-center justify-center">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 384 512">
              <path d="M64 0C28.7 0 0 28.7 0 64L0 448c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-288-128 0c-17.7 0-32-14.3-32-32L224 0 64 0zM256 0l0 128 128 0L256 0zM216 232l0 102.1 31-31c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9l-72 72c-9.4 9.4-24.6 9.4-33.9 0l-72-72c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l31 31L168 232c0-13.3 10.7-24 24-24s24 10.7 24 24z"/>
            </svg>
            Download Report
          </button>
        </div>

        <!-- Google Business Profile Sidebar -->
        <div v-else-if="activeTab === 'gmb'">
          <!-- Business Location -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Business Location</label>
            <select 
              v-model="selectedBusiness"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            >
              <option value="">Select Location</option>
              <option value="main">Main Location</option>
              <option value="branch1">Branch 1</option>
              <option value="branch2">Branch 2</option>
            </select>
          </div>

          <!-- Region -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Region</label>
            <select 
              v-model="selectedRegion"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            >
              <option value="US">🇺🇸 United States</option>
              <option value="CA">🇨🇦 Canada</option>
              <option value="UK">🇬🇧 United Kingdom</option>
            </select>
          </div>

          <!-- Date Range -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
            <button class="w-full px-3 py-2 border border-gray-300 rounded-md text-left focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent flex items-center justify-between">
              <span class="flex items-center">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                </svg>
                Last 1 month
              </span>
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M7 10l5 5 5-5z"/>
              </svg>
            </button>
          </div>

          <!-- Metrics -->
          <div class="mb-6">
            <div class="flex items-center justify-between mb-3">
              <span class="text-sm font-medium text-gray-700">Metrics: {{ selectedGMBMetrics.length }} of {{ gmbMetrics.length }} selected</span>
            </div>
            <div class="space-y-2 text-sm">
              <label 
                v-for="metric in gmbMetrics" 
                :key="metric.id"
                class="flex items-center cursor-pointer"
              >
                <input 
                  type="checkbox" 
                  :value="metric.id"
                  v-model="selectedGMBMetrics"
                  class="mr-3 rounded text-blue-600 focus:ring-blue-500"
                  checked
                >
                <span class="text-gray-700">{{ metric.name }}</span>
              </label>
            </div>
          </div>

          <!-- Download Button -->
          <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-md flex items-center justify-center">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 384 512">
              <path d="M64 0C28.7 0 0 28.7 0 64L0 448c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-288-128 0c-17.7 0-32-14.3-32-32L224 0 64 0zM256 0l0 128 128 0L256 0zM216 232l0 102.1 31-31c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9l-72 72c-9.4 9.4-24.6 9.4-33.9 0l-72-72c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l31 31L168 232c0-13.3 10.7-24 24-24s24 10.7 24 24z"/>
            </svg>
            Download Report
          </button>
        </div>

        <!-- Keyword Rank Tracking Sidebar -->
        <div v-else-if="activeTab === 'rankTracking'">
          <!-- Campaign -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Campaign</label>
            <select 
              v-model="selectedCampaign"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
            >
              <option value="">Select Campaign</option>
              <option value="main">Main Campaign</option>
              <option value="local">Local Campaign</option>
              <option value="competitor">Competitor Tracking</option>
            </select>
          </div>

          <!-- Search Engine -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Search Engine</label>
            <select 
              v-model="selectedSearchEngine"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
            >
              <option value="google">Google</option>
              <option value="bing">Bing</option>
              <option value="yahoo">Yahoo</option>
            </select>
          </div>

          <!-- Location -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
            <select 
              v-model="selectedTrackingLocation"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
            >
              <option value="US">🇺🇸 United States</option>
              <option value="CA">🇨🇦 Canada</option>
              <option value="UK">🇬🇧 United Kingdom</option>
            </select>
          </div>

          <!-- Date Range -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
            <button class="w-full px-3 py-2 border border-gray-300 rounded-md text-left focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent flex items-center justify-between">
              <span class="flex items-center">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                </svg>
                Last 6 months
              </span>
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M7 10l5 5 5-5z"/>
              </svg>
            </button>
          </div>

          <!-- Metrics -->
          <div class="mb-6">
            <div class="flex items-center justify-between mb-3">
              <span class="text-sm font-medium text-gray-700">Metrics: {{ selectedRankMetrics.length }} of {{ rankingMetrics.length }} selected</span>
            </div>
            <div class="space-y-2 text-sm">
              <label 
                v-for="metric in rankingMetrics" 
                :key="metric.id"
                class="flex items-center cursor-pointer"
              >
                <input 
                  type="checkbox" 
                  :value="metric.id"
                  v-model="selectedRankMetrics"
                  class="mr-3 rounded text-purple-600 focus:ring-purple-500"
                  checked
                >
                <span class="text-gray-700">{{ metric.name }}</span>
              </label>
            </div>
          </div>

          <!-- Download Button -->
          <button class="w-full bg-purple-600 hover:bg-purple-700 text-white py-2 px-4 rounded-md flex items-center justify-center">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 384 512">
              <path d="M64 0C28.7 0 0 28.7 0 64L0 448c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-288-128 0c-17.7 0-32-14.3-32-32L224 0 64 0zM256 0l0 128 128 0L256 0zM216 232l0 102.1 31-31c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9l-72 72c-9.4 9.4-24.6 9.4-33.9 0l-72-72c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l31 31L168 232c0-13.3 10.7-24 24-24s24 10.7 24 24z"/>
            </svg>
            Download Report
          </button>
        </div>

        <!-- Local SEO Heatmap Sidebar -->
        <div v-else-if="activeTab === 'localSeoMap'">
          <!-- Business -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Business</label>
            <select 
              v-model="selectedLocalBusiness"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
            >
              <option value="">Select Business</option>
              <option value="main">Main Location</option>
              <option value="branch1">Branch 1</option>
              <option value="branch2">Branch 2</option>
            </select>
          </div>

          <!-- Search Radius -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Search Radius</label>
            <select 
              v-model="selectedRadius"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
            >
              <option value="5">5 miles</option>
              <option value="10">10 miles</option>
              <option value="25">25 miles</option>
              <option value="50">50 miles</option>
            </select>
          </div>

          <!-- Grid Size -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Grid Size</label>
            <select 
              v-model="selectedGridSize"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
            >
              <option value="5x5">5x5 Grid</option>
              <option value="8x8">8x8 Grid</option>
              <option value="10x10">10x10 Grid</option>
            </select>
          </div>

          <!-- Date Range -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
            <button class="w-full px-3 py-2 border border-gray-300 rounded-md text-left focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent flex items-center justify-between">
              <span class="flex items-center">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                </svg>
                Last 1 week
              </span>
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M7 10l5 5 5-5z"/>
              </svg>
            </button>
          </div>

          <!-- Metrics -->
          <div class="mb-6">
            <div class="flex items-center justify-between mb-3">
              <span class="text-sm font-medium text-gray-700">Metrics: {{ selectedLocalMetrics.length }} of {{ localSeoMetrics.length }} selected</span>
            </div>
            <div class="space-y-2 text-sm">
              <label 
                v-for="metric in localSeoMetrics" 
                :key="metric.id"
                class="flex items-center cursor-pointer"
              >
                <input 
                  type="checkbox" 
                  :value="metric.id"
                  v-model="selectedLocalMetrics"
                  class="mr-3 rounded text-red-600 focus:ring-red-500"
                  checked
                >
                <span class="text-gray-700">{{ metric.name }}</span>
              </label>
            </div>
          </div>

          <!-- Download Button -->
          <button class="w-full bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-md flex items-center justify-center">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 384 512">
              <path d="M64 0C28.7 0 0 28.7 0 64L0 448c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-288-128 0c-17.7 0-32-14.3-32-32L224 0 64 0zM256 0l0 128 128 0L256 0zM216 232l0 102.1 31-31c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9l-72 72c-9.4 9.4-24.6 9.4-33.9 0l-72-72c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l31 31L168 232c0-13.3 10.7-24 24-24s24 10.7 24 24z"/>
            </svg>
            Download Report
          </button>
        </div>

        <!-- Backlinks Sidebar -->
        <div v-else-if="activeTab === 'backlinks'">
          <!-- Domain -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Domain</label>
            <select 
              v-model="selectedDomain"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
            >
              <option value="">Select Domain</option>
              <option value="example.com">example.com</option>
              <option value="subdomain.example.com">subdomain.example.com</option>
            </select>
          </div>

          <!-- Link Type -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Link Type</label>
            <select 
              v-model="selectedLinkType"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
            >
              <option value="all">All Links</option>
              <option value="dofollow">DoFollow</option>
              <option value="nofollow">NoFollow</option>
            </select>
          </div>

          <!-- Link Status -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Link Status</label>
            <select 
              v-model="selectedLinkStatus"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
            >
              <option value="all">All Status</option>
              <option value="active">Active</option>
              <option value="lost">Lost</option>
              <option value="new">New</option>
            </select>
          </div>

          <!-- Date Range -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
            <button class="w-full px-3 py-2 border border-gray-300 rounded-md text-left focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent flex items-center justify-between">
              <span class="flex items-center">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                </svg>
                Last 3 months
              </span>
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M7 10l5 5 5-5z"/>
              </svg>
            </button>
          </div>

          <!-- Metrics -->
          <div class="mb-6">
            <div class="flex items-center justify-between mb-3">
              <span class="text-sm font-medium text-gray-700">Metrics: {{ selectedBacklinkMetrics.length }} of {{ backlinkMetrics.length }} selected</span>
            </div>
            <div class="space-y-2 text-sm">
              <label 
                v-for="metric in backlinkMetrics" 
                :key="metric.id"
                class="flex items-center cursor-pointer"
              >
                <input 
                  type="checkbox" 
                  :value="metric.id"
                  v-model="selectedBacklinkMetrics"
                  class="mr-3 rounded text-indigo-600 focus:ring-indigo-500"
                  checked
                >
                <span class="text-gray-700">{{ metric.name }}</span>
              </label>
            </div>
          </div>

          <!-- Download Button -->
          <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-4 rounded-md flex items-center justify-center">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 384 512">
              <path d="M64 0C28.7 0 0 28.7 0 64L0 448c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-288-128 0c-17.7 0-32-14.3-32-32L224 0 64 0zM256 0l0 128 128 0L256 0zM216 232l0 102.1 31-31c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9l-72 72c-9.4 9.4-24.6 9.4-33.9 0l-72-72c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l31 31L168 232c0-13.3 10.7-24 24-24s24 10.7 24 24z"/>
            </svg>
            Download Report
          </button>
        </div>
      </div>

      <!-- Main Content Area -->
      <div class="flex-1 p-6">
        <h2 class="text-xl font-semibold mb-6 text-gray-800">Report Preview</h2>
        
        <!-- Google Analytics Tab -->
        <div v-if="activeTab === 'googleAnalytics'" class="bg-white rounded-lg shadow-sm">
          <!-- Report Header -->
          <div class="bg-orange-400 text-white p-4 rounded-t-lg">
            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mr-4">
                  <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 640 512">
                    <path d="M400 128c-26.5 0-48 21.5-48 48l0 288c0 26.5 21.5 48 48 48s48-21.5 48-48l0-288c0-26.5-21.5-48-48-48zM192 304l0 160c0 26.5 21.5 48 48 48s48-21.5 48-48l0-160c0-26.5-21.5-48-48-48s-48 21.5-48 48zM32 432l0 32c0 26.5 21.5 48 48 48s48-21.5 48-48l0-32c0-26.5-21.5-48-48-48s-48 21.5-48 48z"/>
                  </svg>
                </div>
                <div>
                  <h3 class="text-lg font-semibold">Google Analytics Report</h3>
                  <p class="text-sm opacity-90">Jun 18, 2025 - Jun 18, 2025</p>
                </div>
              </div>
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-white bg-opacity-20 rounded"></div>
                <div class="w-1 h-8 bg-white bg-opacity-30"></div>
              </div>
            </div>
          </div>

          <div class="p-6">
            <!-- Top Metrics -->
            <div class="grid grid-cols-5 gap-6 mb-6">
              <div v-for="metric in topMetrics" :key="metric.name" class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">{{ metric.name }}</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">-</div>
                <div class="text-sm text-gray-500">-</div>
              </div>
            </div>
            
            <p class="text-xs text-gray-500 mb-8">*Compared to previous 1 month (May 18, 2025 - May 18, 2025)</p>

            <!-- Charts Row 1 -->
            <div class="grid grid-cols-2 gap-8 mb-8">
              <!-- New Users Trending -->
              <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold mb-4 text-gray-800">How are New Users Trending?</h4>
                <div class="h-64 relative">
                  <!-- Chart background -->
                  <div class="absolute inset-0 bg-gray-50 rounded">
                    <!-- Grid lines -->
                    <div class="absolute inset-0 grid grid-cols-12 grid-rows-8 gap-0">
                      <div v-for="i in 96" :key="i" class="border-r border-b border-gray-200 border-opacity-30"></div>
                    </div>
                    
                    <!-- Y-axis labels -->
                    <div class="absolute left-0 top-0 h-full flex flex-col justify-between text-xs text-gray-500 -ml-8">
                      <span>1,800</span>
                      <span>1,600</span>
                      <span>1,400</span>
                      <span>1,200</span>
                      <span>1,000</span>
                      <span>800</span>
                      <span>600</span>
                      <span>400</span>
                      <span>200</span>
                    </div>
                    
                    <!-- X-axis labels -->
                    <div class="absolute bottom-0 left-0 w-full flex justify-between text-xs text-gray-500 mt-2">
                      <span>Apr</span>
                      <span>May</span>
                      <span>Jun</span>
                      <span>Jul</span>
                      <span>Aug</span>
                      <span>Sep</span>
                      <span>Oct</span>
                      <span>Nov</span>
                      <span>Dec</span>
                      <span>Jan</span>
                      <span>Feb</span>
                      <span>Mar</span>
                    </div>
                    
                    <!-- Line chart -->
                    <svg class="absolute inset-0 w-full h-full">
                      <polyline
                        fill="none"
                        stroke="#3B82F6"
                        stroke-width="2"
                        points="20,200 60,180 100,160 140,150 180,140 220,130 260,120 300,110 340,100 380,90 420,80 460,70"
                      />
                      <polyline
                        fill="none"
                        stroke="#10B981"
                        stroke-width="2"
                        points="20,210 60,190 100,170 140,160 180,150 220,140 260,130 300,120 340,110 380,100 420,90 460,80"
                      />
                    </svg>
                  </div>
                  
                  <!-- Legend -->
                  <div class="absolute bottom-4 left-4 flex space-x-6 text-sm">
                    <div class="flex items-center">
                      <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                      <span>New Users</span>
                    </div>
                    <div class="flex items-center">
                      <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                      <span>Sessions</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Channels Engagement -->
              <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold mb-4 text-gray-800">Which channels are driving engagement?</h4>
                <div class="h-64 flex items-center justify-center bg-gray-50 rounded">
                  <div class="relative">
                    <!-- Horizontal bars -->
                    <div class="space-y-3">
                      <div class="flex items-center">
                        <div class="w-32 h-6 bg-blue-400 rounded mr-4"></div>
                        <span class="text-sm">New Users</span>
                        <span class="text-sm ml-auto">456</span>
                      </div>
                      <div class="flex items-center">
                        <div class="w-28 h-6 bg-green-400 rounded mr-4"></div>
                        <span class="text-sm">Paid Users</span>
                        <span class="text-sm ml-auto">234</span>
                      </div>
                      <div class="flex items-center">
                        <div class="w-24 h-6 bg-yellow-400 rounded mr-4"></div>
                        <span class="text-sm">Organic</span>
                        <span class="text-sm ml-auto">123</span>
                      </div>
                      <div class="flex items-center">
                        <div class="w-20 h-6 bg-red-400 rounded mr-4"></div>
                        <span class="text-sm">Direct</span>
                        <span class="text-sm ml-auto">89</span>
                      </div>
                      <div class="flex items-center">
                        <div class="w-16 h-6 bg-purple-400 rounded mr-4"></div>
                        <span class="text-sm">Social</span>
                        <span class="text-sm ml-auto">45</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Charts Row 2 -->
            <div class="grid grid-cols-2 gap-8 mb-8">
              <!-- Source/Medium Table -->
              <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold mb-4 text-gray-800">Total Users by Source/Medium</h4>
                <div class="overflow-x-auto">
                  <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                      <tr>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">USER<br>SOURCE</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">USER<br>MEDIUM</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">TOTAL<br>USERS</th>
                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ENGAGEMENT<br>RATE</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                      <tr v-for="item in sourceData" :key="item.id">
                        <td class="px-3 py-2 text-gray-800">{{ item.source }}</td>
                        <td class="px-3 py-2 text-gray-800">{{ item.medium }}</td>
                        <td class="px-3 py-2 text-gray-800">{{ item.users }}</td>
                        <td class="px-3 py-2 text-gray-800">{{ item.engagement }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="mt-4 flex items-center justify-between text-xs text-gray-500">
                  <span>1-6 of 6 results shown</span>
                  <div class="flex items-center space-x-2">
                    <button class="px-2 py-1 bg-gray-100 rounded text-xs">←</button>
                    <button class="px-2 py-1 bg-blue-500 text-white rounded text-xs">1</button>
                    <button class="px-2 py-1 bg-gray-100 rounded text-xs">→</button>
                  </div>
                </div>
              </div>

              <!-- Users by Medium -->
              <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold mb-4 text-gray-800">Total Users by Medium</h4>
                <div class="h-64 flex items-center justify-center bg-gray-50 rounded">
                  <div class="relative">
                    <!-- Donut chart -->
                    <svg width="160" height="160" class="transform -rotate-90">
                      <circle cx="80" cy="80" r="60" fill="none" stroke="#E5E7EB" stroke-width="20"/>
                      <circle cx="80" cy="80" r="60" fill="none" stroke="#3B82F6" stroke-width="20" 
                              stroke-dasharray="188" stroke-dashoffset="47" stroke-linecap="round"/>
                      <circle cx="80" cy="80" r="60" fill="none" stroke="#10B981" stroke-width="20" 
                              stroke-dasharray="188" stroke-dashoffset="94" stroke-linecap="round"/>
                      <circle cx="80" cy="80" r="60" fill="none" stroke="#F59E0B" stroke-width="20" 
                              stroke-dasharray="188" stroke-dashoffset="141" stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                      <div class="text-center">
                        <div class="text-lg font-bold">1,234</div>
                        <div class="text-xs text-gray-500">Total Users</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Charts Row 3 -->
            <div class="grid grid-cols-2 gap-8 mb-8">
              <!-- Revenue by Source -->
              <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold mb-4 text-gray-800">Revenue by Source</h4>
                <div class="h-64 bg-gray-50 rounded p-4">
                  <div class="h-full flex items-end justify-between">
                    <div class="flex flex-col items-center">
                      <div class="w-8 h-32 bg-blue-500 rounded-t mb-2"></div>
                      <span class="text-xs text-gray-600">Organic</span>
                      <span class="text-xs font-semibold">$45,231</span>
                    </div>
                    <div class="flex flex-col items-center">
                      <div class="w-8 h-24 bg-green-500 rounded-t mb-2"></div>
                      <span class="text-xs text-gray-600">Direct</span>
                      <span class="text-xs font-semibold">$32,145</span>
                    </div>
                    <div class="flex flex-col items-center">
                      <div class="w-8 h-16 bg-yellow-500 rounded-t mb-2"></div>
                      <span class="text-xs text-gray-600">Social</span>
                      <span class="text-xs font-semibold">$21,567</span>
                    </div>
                    <div class="flex flex-col items-center">
                      <div class="w-8 h-12 bg-red-500 rounded-t mb-2"></div>
                      <span class="text-xs text-gray-600">Paid</span>
                      <span class="text-xs font-semibold">$15,890</span>
                    </div>
                    <div class="flex flex-col items-center">
                      <div class="w-8 h-8 bg-purple-500 rounded-t mb-2"></div>
                      <span class="text-xs text-gray-600">Email</span>
                      <span class="text-xs font-semibold">$8,234</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Conversions by Source -->
              <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold mb-4 text-gray-800">Conversions by Source</h4>
                <div class="h-64 flex items-center justify-center bg-gray-50 rounded">
                  <div class="relative">
                    <svg width="160" height="160" class="transform -rotate-90">
                      <circle cx="80" cy="80" r="60" fill="none" stroke="#E5E7EB" stroke-width="20"/>
                      <circle cx="80" cy="80" r="60" fill="none" stroke="#3B82F6" stroke-width="20" 
                              stroke-dasharray="188" stroke-dashoffset="75" stroke-linecap="round"/>
                      <circle cx="80" cy="80" r="60" fill="none" stroke="#10B981" stroke-width="20" 
                              stroke-dasharray="188" stroke-dashoffset="125" stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                      <div class="text-center">
                        <div class="text-lg font-bold">456</div>
                        <div class="text-xs text-gray-500">Conversions</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Full Width Charts -->
            <div class="space-y-8">
              <!-- Organic Total Users -->
              <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold mb-4 text-gray-800">Organic Total Users</h4>
                <div class="h-64 bg-gray-50 rounded p-4">
                  <div class="h-full flex items-end justify-between">
                    <div v-for="(height, index) in [85, 72, 68, 91, 78, 82, 88, 75, 79, 86, 73, 80]" 
                         :key="index" 
                         class="flex flex-col items-center">
                      <div class="w-12 bg-gray-400 rounded-t mb-2" :style="{ height: height + '%' }"></div>
                      <span class="text-xs text-gray-600">{{ ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'][index] }}</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Organic New Users -->
              <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold mb-4 text-gray-800">Organic New Users</h4>
                <div class="h-64 bg-gray-50 rounded p-4">
                  <div class="h-full flex items-end justify-between">
                    <div v-for="(height, index) in [78, 85, 72, 88, 81, 79, 91, 76, 83, 89, 74, 82]" 
                         :key="index" 
                         class="flex flex-col items-center">
                      <div class="w-12 bg-blue-400 rounded-t mb-2" :style="{ height: height + '%' }"></div>
                      <span class="text-xs text-gray-600">{{ ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'][index] }}</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Organic Sessions -->
              <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold mb-4 text-gray-800">Organic Sessions</h4>
                <div class="h-64 bg-gray-50 rounded p-4">
                  <div class="h-full flex items-end justify-between">
                    <div v-for="(height, index) in [82, 79, 87, 74, 86, 83, 78, 91, 77, 84, 88, 75]" 
                         :key="index" 
                         class="flex flex-col items-center">
                      <div class="w-12 bg-green-400 rounded-t mb-2" :style="{ height: height + '%' }"></div>
                      <span class="text-xs text-gray-600">{{ ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'][index] }}</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Top Pages Table -->
              <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold mb-4 text-gray-800">Top Pages and Total Users</h4>
                <div class="overflow-x-auto">
                  <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                      <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PAGE</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">TOTAL USERS</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ENGAGEMENT RATE</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                      <tr v-for="page in topPages" :key="page.id">
                        <td class="px-4 py-2 text-gray-800">{{ page.path }}</td>
                        <td class="px-4 py-2 text-gray-800">{{ page.users }}</td>
                        <td class="px-4 py-2 text-gray-800">{{ page.engagement }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="mt-4 flex items-center justify-between text-xs text-gray-500">
                  <span>1-{{ topPages.length }} of {{ topPages.length }} results shown</span>
                  <div class="flex items-center space-x-2">
                    <button class="px-2 py-1 bg-gray-100 rounded text-xs">←</button>
                    <button class="px-2 py-1 bg-blue-500 text-white rounded text-xs">1</button>
                    <button class="px-2 py-1 bg-gray-100 rounded text-xs">→</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Google Search Console Tab -->
        <div v-else-if="activeTab === 'searchConsole'" class="bg-white rounded-lg shadow-sm">
          <div class="bg-green-500 text-white p-4 rounded-t-lg">
            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mr-4">
                  <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                  </svg>
                </div>
                <div>
                  <h3 class="text-lg font-semibold">Google Search Console Report</h3>
                  <p class="text-sm opacity-90">Jun 18, 2025 - Jun 18, 2025</p>
                </div>
              </div>
            </div>
          </div>
          
          <div class="p-6">
            <!-- Search Console Metrics -->
            <div class="grid grid-cols-4 gap-6 mb-6">
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Total Clicks</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">12,345</div>
                <div class="text-sm text-green-600">+8.5%</div>
              </div>
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Total Impressions</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">67,890</div>
                <div class="text-sm text-green-600">+12.3%</div>
              </div>
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Average CTR</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">5.2%</div>
                <div class="text-sm text-red-600">-2.1%</div>
              </div>
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Average Position</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">8.7</div>
                <div class="text-sm text-green-600">+0.8</div>
              </div>
            </div>

            <!-- Search Console Charts -->
            <div class="grid grid-cols-2 gap-8 mb-8">
              <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold mb-4 text-gray-800">Search Performance</h4>
                <div class="h-64 bg-gray-50 rounded p-4">
                  <div class="h-full flex items-end justify-between">
                    <div v-for="(height, index) in [75, 82, 68, 91, 78, 85, 88, 72, 79, 86, 73, 80]" 
                         :key="index" 
                         class="flex flex-col items-center">
                      <div class="w-8 bg-green-500 rounded-t mb-2" :style="{ height: height + '%' }"></div>
                      <span class="text-xs text-gray-600">{{ ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'][index] }}</span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold mb-4 text-gray-800">Top Keywords</h4>
                <div class="space-y-3">
                  <div v-for="keyword in topKeywords" :key="keyword.id" class="flex justify-between items-center">
                    <span class="text-sm text-gray-800">{{ keyword.term }}</span>
                    <div class="flex items-center space-x-4">
                      <span class="text-sm text-gray-600">{{ keyword.clicks }}</span>
                      <span class="text-sm text-gray-600">{{ keyword.impressions }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Google Business Profile Tab -->
        <div v-else-if="activeTab === 'gmb'" class="bg-white rounded-lg shadow-sm">
          <div class="bg-blue-600 text-white p-4 rounded-t-lg">
            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mr-4">
                  <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                  </svg>
                </div>
                <div>
                  <h3 class="text-lg font-semibold">Google Business Profile Report</h3>
                  <p class="text-sm opacity-90">Jun 18, 2025 - Jun 18, 2025</p>
                </div>
              </div>
            </div>
          </div>
          
          <div class="p-6">
            <!-- GMB Metrics -->
            <div class="grid grid-cols-4 gap-6 mb-6">
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Profile Views</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">3,456</div>
                <div class="text-sm text-green-600">+15.2%</div>
              </div>
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Search Views</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">2,789</div>
                <div class="text-sm text-green-600">+8.7%</div>
              </div>
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Phone Calls</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">245</div>
                <div class="text-sm text-green-600">+12.5%</div>
              </div>
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Direction Requests</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">189</div>
                <div class="text-sm text-green-600">+6.3%</div>
              </div>
            </div>

            <!-- GMB Charts -->
            <div class="grid grid-cols-2 gap-8">
              <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold mb-4 text-gray-800">Customer Actions</h4>
                <div class="h-64 flex items-center justify-center bg-gray-50 rounded">
                  <div class="relative">
                    <svg width="160" height="160" class="transform -rotate-90">
                      <circle cx="80" cy="80" r="60" fill="none" stroke="#E5E7EB" stroke-width="20"/>
                      <circle cx="80" cy="80" r="60" fill="none" stroke="#3B82F6" stroke-width="20" 
                              stroke-dasharray="188" stroke-dashoffset="94" stroke-linecap="round"/>
                      <circle cx="80" cy="80" r="60" fill="none" stroke="#10B981" stroke-width="20" 
                              stroke-dasharray="188" stroke-dashoffset="141" stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                      <div class="text-center">
                        <div class="text-lg font-bold">434</div>
                        <div class="text-xs text-gray-500">Total Actions</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold mb-4 text-gray-800">Weekly Performance</h4>
                <div class="h-64 bg-gray-50 rounded p-4">
                  <div class="h-full flex items-end justify-between">
                    <div v-for="(height, index) in [65, 78, 72, 85, 69, 82, 75]" 
                         :key="index" 
                         class="flex flex-col items-center">
                      <div class="w-8 bg-blue-500 rounded-t mb-2" :style="{ height: height + '%' }"></div>
                      <span class="text-xs text-gray-600">{{ ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'][index] }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Keyword Rank Tracking Tab -->
        <div v-else-if="activeTab === 'rankTracking'" class="bg-white rounded-lg shadow-sm">
          <div class="bg-purple-600 text-white p-4 rounded-t-lg">
            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mr-4">
                  <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6z"/>
                  </svg>
                </div>
                <div>
                  <h3 class="text-lg font-semibold">Keyword Rank Tracking Report</h3>
                  <p class="text-sm opacity-90">Jun 18, 2025 - Jun 18, 2025</p>
                </div>
              </div>
            </div>
          </div>
          
          <div class="p-6">
            <!-- Rank Tracking Metrics -->
            <div class="grid grid-cols-4 gap-6 mb-6">
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Tracked Keywords</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">156</div>
                <div class="text-sm text-gray-600">+5 new</div>
              </div>
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Average Position</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">12.3</div>
                <div class="text-sm text-green-600">+2.1</div>
              </div>
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Top 10 Rankings</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">23</div>
                <div class="text-sm text-green-600">+3</div>
              </div>
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Visibility Score</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">67%</div>
                <div class="text-sm text-green-600">+5%</div>
              </div>
            </div>

            <!-- Keyword Rankings Table -->
            <div class="bg-white border border-gray-200 rounded-lg p-4">
              <h4 class="font-semibold mb-4 text-gray-800">Keyword Rankings</h4>
              <div class="overflow-x-auto">
                <table class="w-full text-sm">
                  <thead class="bg-gray-50">
                    <tr>
                      <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keyword</th>
                      <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current Position</th>
                      <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Previous Position</th>
                      <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Change</th>
                      <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Search Volume</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-200">
                    <tr v-for="keyword in keywordRankings" :key="keyword.id">
                      <td class="px-4 py-2 text-gray-800">{{ keyword.keyword }}</td>
                      <td class="px-4 py-2 text-gray-800">{{ keyword.currentPosition }}</td>
                      <td class="px-4 py-2 text-gray-800">{{ keyword.previousPosition }}</td>
                      <td class="px-4 py-2">
                        <span :class="keyword.change > 0 ? 'text-green-600' : keyword.change < 0 ? 'text-red-600' : 'text-gray-600'">
                          {{ keyword.change > 0 ? '+' : '' }}{{ keyword.change }}
                        </span>
                      </td>
                      <td class="px-4 py-2 text-gray-800">{{ keyword.searchVolume }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <!-- Local SEO Heatmap Tab -->
        <div v-else-if="activeTab === 'localSeoMap'" class="bg-white rounded-lg shadow-sm">
          <div class="bg-red-600 text-white p-4 rounded-t-lg">
            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mr-4">
                  <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                  </svg>
                </div>
                <div>
                  <h3 class="text-lg font-semibold">Local SEO Heatmap Report</h3>
                  <p class="text-sm opacity-90">Jun 18, 2025 - Jun 18, 2025</p>
                </div>
              </div>
            </div>
          </div>
          
          <div class="p-6">
            <!-- Local SEO Metrics -->
            <div class="grid grid-cols-4 gap-6 mb-6">
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Local Rankings</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">8.5</div>
                <div class="text-sm text-green-600">+1.2</div>
              </div>
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Map Pack Appearances</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">47</div>
                <div class="text-sm text-green-600">+8</div>
              </div>
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Local Visibility</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">72%</div>
                <div class="text-sm text-green-600">+6%</div>
              </div>
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Citation Score</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">85%</div>
                <div class="text-sm text-green-600">+3%</div>
              </div>
            </div>

            <!-- Heatmap Visualization -->
            <div class="bg-white border border-gray-200 rounded-lg p-4 mb-6">
              <h4 class="font-semibold mb-4 text-gray-800">Local Search Heatmap</h4>
              <div class="h-64 bg-gray-50 rounded flex items-center justify-center">
                <div class="grid grid-cols-8 gap-1">
                  <div v-for="i in 64" :key="i" 
                       :class="[
                         'w-6 h-6 rounded',
                         Math.random() > 0.7 ? 'bg-red-500' : 
                         Math.random() > 0.5 ? 'bg-yellow-500' : 
                         Math.random() > 0.3 ? 'bg-green-500' : 'bg-gray-300'
                       ]">
                  </div>
                </div>
              </div>
            </div>

            <!-- Local Keywords -->
            <div class="bg-white border border-gray-200 rounded-lg p-4">
              <h4 class="font-semibold mb-4 text-gray-800">Top Local Keywords</h4>
              <div class="space-y-3">
                <div v-for="keyword in localKeywords" :key="keyword.id" class="flex justify-between items-center">
                  <span class="text-sm text-gray-800">{{ keyword.term }}</span>
                  <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">Rank {{ keyword.rank }}</span>
                    <span class="text-sm text-gray-600">{{ keyword.location }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Backlinks Tab -->
        <div v-else-if="activeTab === 'backlinks'" class="bg-white rounded-lg shadow-sm">
          <div class="bg-indigo-600 text-white p-4 rounded-t-lg">
            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <div class="w-10 h-10 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mr-4">
                  <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M3.9 12c0-1.71 1.39-3.1 3.1-3.1h4V7H7c-2.76 0-5 2.24-5 5s2.24 5 5 5h4v-1.9H7c-1.71 0-3.1-1.39-3.1-3.1zM8 13h8v-2H8v2zm9-6h-4v1.9h4c1.71 0 3.1 1.39 3.1 3.1s-1.39 3.1-3.1 3.1h-4V17h4c2.76 0 5-2.24 5-5s-2.24-5-5-5z"/>
                  </svg>
                </div>
                <div>
                  <h3 class="text-lg font-semibold">Backlinks Report</h3>
                  <p class="text-sm opacity-90">Jun 18, 2025 - Jun 18, 2025</p>
                </div>
              </div>
            </div>
          </div>
          
          <div class="p-6">
            <!-- Backlinks Metrics -->
            <div class="grid grid-cols-4 gap-6 mb-6">
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Total Backlinks</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">2,456</div>
                <div class="text-sm text-green-600">+234</div>
              </div>
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Referring Domains</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">567</div>
                <div class="text-sm text-green-600">+45</div>
              </div>
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Domain Authority</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">64</div>
                <div class="text-sm text-green-600">+2</div>
              </div>
              <div class="text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Quality Score</p>
                <div class="text-2xl font-bold text-gray-800 mb-1">78%</div>
                <div class="text-sm text-green-600">+4%</div>
              </div>
            </div>

            <!-- Backlinks Chart and Table -->
            <div class="grid grid-cols-2 gap-8">
              <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold mb-4 text-gray-800">Backlinks Growth</h4>
                <div class="h-64 bg-gray-50 rounded p-4">
                  <div class="h-full flex items-end justify-between">
                    <div v-for="(height, index) in [60, 65, 70, 75, 72, 78, 82, 85, 88, 90, 92, 95]" 
                         :key="index" 
                         class="flex flex-col items-center">
                      <div class="w-8 bg-indigo-500 rounded-t mb-2" :style="{ height: height + '%' }"></div>
                      <span class="text-xs text-gray-600">{{ ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'][index] }}</span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold mb-4 text-gray-800">Top Referring Domains</h4>
                <div class="space-y-3">
                  <div v-for="domain in topDomains" :key="domain.id" class="flex justify-between items-center">
                    <span class="text-sm text-gray-800">{{ domain.domain }}</span>
                    <div class="flex items-center space-x-4">
                      <span class="text-sm text-gray-600">DA: {{ domain.da }}</span>
                      <span class="text-sm text-gray-600">{{ domain.links }} links</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'GoogleAnalyticsDashboard',
  data() {
    return {
      activeTab: 'googleAnalytics',
      selectedProperty: '',
      selectedLocation: 'US',
      selectedMetrics: [
        'top_metrics',
        'users_trend',
        'channels',
        'source_medium',
        'users_by_mediums',
        'revenue_by_source',
        'conversions_by_source',
        'top_pages',
        'organic_total_users',
        'organic_new_users',
        'organic_sessions'
      ],
      selectedSearchMetrics: ['clicks', 'impressions', 'ctr', 'position'],
      selectedGMBMetrics: ['views', 'searches', 'actions', 'calls'],
      selectedRankMetrics: ['rankings', 'visibility', 'competitors', 'keywords'],
      selectedLocalMetrics: ['local_rankings', 'map_pack', 'visibility', 'citations'],
      selectedBacklinkMetrics: ['total_backlinks', 'referring_domains', 'authority', 'anchor_text'],
      selectedSearchProperty: '',
      selectedSearchType: 'web',
      selectedBusiness: '',
      selectedRegion: 'US',
      selectedCampaign: '',
      selectedSearchEngine: 'google',
      selectedTrackingLocation: 'US',
      selectedLocalBusiness: '',
      selectedRadius: '10',
      selectedGridSize: '8x8',
      selectedDomain: '',
      selectedLinkType: 'all',
      selectedLinkStatus: 'all',
      tabs: [
        { id: 'googleAnalytics', name: 'Google Analytics' },
        { id: 'searchConsole', name: 'Google Search Console' },
        { id: 'gmb', name: 'Google Business Profile' },
        { id: 'rankTracking', name: 'Keyword Rank Tracking' },
        { id: 'localSeoMap', name: 'Local SEO Heatmap' },
        { id: 'backlinks', name: 'Backlinks' }
      ],
      gaMetrics: [
        { id: 'top_metrics', name: 'Top Metrics' },
        { id: 'users_trend', name: 'How are New Users Trending?' },
        { id: 'channels', name: 'Which channels are driving engagement?' },
        { id: 'source_medium', name: 'Total Users by Source/Medium' },
        { id: 'users_by_mediums', name: 'Total Users by Medium' },
        { id: 'revenue_by_source', name: 'Revenue by Source' },
        { id: 'conversions_by_source', name: 'Conversions by Source' },
        { id: 'top_pages', name: 'Top Pages and Total Users' },
        { id: 'organic_total_users', name: 'Organic Total Users' },
        { id: 'organic_new_users', name: 'Organic New Users' },
        { id: 'organic_sessions', name: 'Organic Sessions' }
      ],
      searchConsoleMetrics: [
        { id: 'clicks', name: 'Total Clicks' },
        { id: 'impressions', name: 'Total Impressions' },
        { id: 'ctr', name: 'Click Through Rate' },
        { id: 'position', name: 'Average Position' },
        { id: 'queries', name: 'Search Queries' },
        { id: 'pages', name: 'Top Pages' }
      ],
      gmbMetrics: [
        { id: 'views', name: 'Profile Views' },
        { id: 'searches', name: 'Search Views' },
        { id: 'actions', name: 'Customer Actions' },
        { id: 'calls', name: 'Phone Calls' },
        { id: 'directions', name: 'Direction Requests' },
        { id: 'reviews', name: 'Reviews Analysis' }
      ],
      rankingMetrics: [
        { id: 'rankings', name: 'Keyword Rankings' },
        { id: 'visibility', name: 'Visibility Score' },
        { id: 'competitors', name: 'Competitor Analysis' },
        { id: 'keywords', name: 'Keyword Performance' },
        { id: 'serp_features', name: 'SERP Features' },
        { id: 'local_pack', name: 'Local Pack Rankings' }
      ],
      localSeoMetrics: [
        { id: 'local_rankings', name: 'Local Rankings' },
        { id: 'map_pack', name: 'Map Pack Visibility' },
        { id: 'visibility', name: 'Local Visibility' },
        { id: 'citations', name: 'Citation Analysis' },
        { id: 'grid_rankings', name: 'Grid Rankings' }
      ],
      backlinkMetrics: [
        { id: 'total_backlinks', name: 'Total Backlinks' },
        { id: 'referring_domains', name: 'Referring Domains' },
        { id: 'authority', name: 'Domain Authority' },
        { id: 'anchor_text', name: 'Anchor Text Analysis' },
        { id: 'link_quality', name: 'Link Quality Score' },
        { id: 'competitor_backlinks', name: 'Competitor Backlinks' }
      ],
      metrics: [
        { id: 'top_metrics', name: 'Top Metrics' },
        { id: 'users_trend', name: 'How are New Users Trending?' },
        { id: 'channels', name: 'Which channels are driving engagement?' },
        { id: 'source_medium', name: 'Total Users by Source/Medium' },
        { id: 'users_by_mediums', name: 'Total Users by Medium' },
        { id: 'revenue_by_source', name: 'Revenue by Source' },
        { id: 'conversions_by_source', name: 'Conversions by Source' },
        { id: 'top_pages', name: 'Top Pages and Total Users' },
        { id: 'organic_total_users', name: 'Organic Total Users' },
        { id: 'organic_new_users', name: 'Organic New Users' },
        { id: 'organic_sessions', name: 'Organic Sessions' }
      ],
      topMetrics: [
        { name: 'Views' },
        { name: 'Sessions' },
        { name: 'Total Users' },
        { name: 'New Users' },
        { name: 'Engaged Sessions' }
      ],
      sourceData: [
        { id: 1, source: 'google', medium: 'organic', users: '1,234', engagement: '45.2%' },
        { id: 2, source: 'direct', medium: '(none)', users: '987', engagement: '52.1%' },
        { id: 3, source: 'facebook', medium: 'social', users: '456', engagement: '38.9%' },
        { id: 4, source: 'twitter', medium: 'social', users: '234', engagement: '41.3%' },
        { id: 5, source: 'linkedin', medium: 'social', users: '123', engagement: '56.7%' },
        { id: 6, source: 'youtube', medium: 'referral', users: '89', engagement: '44.8%' }
      ],
      topPages: [
        { id: 1, path: '/homepage', users: '2,345', engagement: '48.3%' },
        { id: 2, path: '/about', users: '1,234', engagement: '52.1%' },
        { id: 3, path: '/products', users: '987', engagement: '45.7%' },
        { id: 4, path: '/contact', users: '654', engagement: '39.2%' },
        { id: 5, path: '/blog', users: '432', engagement: '61.8%' },
        { id: 6, path: '/services', users: '321', engagement: '44.5%' },
        { id: 7, path: '/pricing', users: '234', engagement: '37.9%' },
        { id: 8, path: '/support', users: '156', engagement: '55.2%' }
      ],
      topKeywords: [
        { id: 1, term: 'digital marketing', clicks: '1,234', impressions: '12,345' },
        { id: 2, term: 'seo services', clicks: '987', impressions: '9,876' },
        { id: 3, term: 'web development', clicks: '756', impressions: '7,890' },
        { id: 4, term: 'social media', clicks: '543', impressions: '5,432' },
        { id: 5, term: 'content marketing', clicks: '432', impressions: '4,321' }
      ],
      keywordRankings: [
        { id: 1, keyword: 'digital marketing', currentPosition: 3, previousPosition: 5, change: 2, searchVolume: '12,000' },
        { id: 2, keyword: 'seo services', currentPosition: 8, previousPosition: 12, change: 4, searchVolume: '8,500' },
        { id: 3, keyword: 'web development', currentPosition: 15, previousPosition: 18, change: 3, searchVolume: '15,000' },
        { id: 4, keyword: 'social media marketing', currentPosition: 22, previousPosition: 19, change: -3, searchVolume: '9,200' },
        { id: 5, keyword: 'content strategy', currentPosition: 12, previousPosition: 12, change: 0, searchVolume: '4,100' }
      ],
      localKeywords: [
        { id: 1, term: 'restaurant near me', rank: 3, location: 'New York' },
        { id: 2, term: 'pizza delivery', rank: 5, location: 'Manhattan' },
        { id: 3, term: 'italian food', rank: 8, location: 'Brooklyn' },
        { id: 4, term: 'best restaurant', rank: 12, location: 'Queens' },
        { id: 5, term: 'fine dining', rank: 15, location: 'Staten Island' }
      ],
      topDomains: [
        { id: 1, domain: 'example.com', da: 85, links: 45 },
        { id: 2, domain: 'sample.org', da: 72, links: 32 },
        { id: 3, domain: 'demo.net', da: 68, links: 28 },
        { id: 4, domain: 'test.com', da: 61, links: 21 },
        { id: 5, domain: 'site.io', da: 55, links: 18 }
      ]
    }
  },
  methods: {
    goToProjectsList() {
      this.$router.push('/dashboard/report-builder/projects-list');
    }
  }
}

</script>

<style scoped>
/* Custom scrollbar */
::-webkit-scrollbar {
  width: 6px;
}

::-webkit-scrollbar-track {
  background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}
</style>
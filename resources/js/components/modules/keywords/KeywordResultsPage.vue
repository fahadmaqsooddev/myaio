<template>
  <div class="keyword-results-page min-h-screen bg-white">
    <!-- Header Section -->
    <div class="bg-gray-900 text-white p-6">
      <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-4">
          <button @click="goBack" class="text-white hover:text-gray-300">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
          </button>
          <!-- <div>
            <h1 class="text-xl font-semibold">{{ websiteName }}</h1>
            <p class="text-sm text-gray-400">Keyword tracking results</p>
            <p class="text-xs text-gray-500">Last Updated: {{ lastUpdated }}</p>
          </div> -->
        </div>
        <div class="flex items-center gap-4">
          <button @click="openSiteSettings" type="button" class="px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-600 flex items-center gap-2 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
            </svg>
            Settings
          </button>
          <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            Share
          </button>
        </div>
      </div>

      <!-- Top Metrics Row - These are the tabs -->
      <div class="flex items-center gap-8 mb-4">
        <button 
          @click="changeTrackingTab('trackedKeywords')"
          :class="[
            'text-left transition-all duration-200 pb-2 border-b-2',
            activeTrackingTab === 'trackedKeywords' 
              ? 'border-orange-400' 
              : 'border-transparent hover:border-gray-400'
          ]"
        >
          <div class="text-2xl font-bold text-orange-400">{{ trackingMetrics.trackedKeywords }}</div>
          <div class="text-xs text-gray-400">Tracked Keywords</div>
        </button>
        <button 
          @click="changeTrackingTab('keywordsInTop10')"
          :class="[
            'text-left transition-all duration-200 pb-2 border-b-2',
            activeTrackingTab === 'keywordsInTop10' 
              ? 'border-orange-400' 
              : 'border-transparent hover:border-gray-400'
          ]"
        >
          <div class="text-2xl font-bold text-orange-400">{{ trackingMetrics.keywordsInTop10 }}</div>
          <div class="text-xs text-gray-400">Keywords in Top 10</div>
        </button>
        <button 
          @click="changeTrackingTab('avgPosition')"
          :class="[
            'text-left transition-all duration-200 pb-2 border-b-2',
            activeTrackingTab === 'avgPosition' 
              ? 'border-orange-400' 
              : 'border-transparent hover:border-gray-400'
          ]"
        >
          <div class="text-2xl font-bold text-orange-400">{{ trackingMetrics.avgPosition }}</div>
          <div class="text-xs text-gray-400">Avg. Position</div>
        </button>
      </div>

      <!-- Chart and Stats Row -->
      <div class="bg-gray-800 rounded-lg p-4 mb-4">
        <div class="flex items-start justify-between">
          <!-- Left side: Chart -->
          <div class="flex-1 pr-6">
            <div class="flex items-center justify-between mb-3">
              <h3 class="text-lg font-semibold text-white">Historical Positions</h3>
              <button class="text-gray-400 hover:text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
              </button>
            </div>

            <!-- Chart -->
            <div class="h-48 bg-gray-700 rounded relative overflow-hidden">
              <!-- Chart grid background -->
              <div class="absolute inset-0">
                <div class="w-full h-full grid grid-rows-4">
                  <div class="border-b border-gray-600 border-opacity-20"></div>
                  <div class="border-b border-gray-600 border-opacity-20"></div>
                  <div class="border-b border-gray-600 border-opacity-20"></div>
                  <div></div>
                </div>
              </div>

              <!-- Y-axis labels -->
              <div class="absolute left-1 inset-y-0 flex flex-col justify-between text-xs text-gray-400 py-2">
                <span>1.00</span>
                <span>0.75</span>
                <span>0.50</span>
                <span>0.25</span>
                <span>0.00</span>
              </div>

              <!-- X-axis labels -->
              <div class="absolute bottom-0 left-6 right-2 flex justify-between text-xs text-gray-400 pb-1">
                <span>Aug 28</span>
                <span>Aug 30</span>
                <span>Aug 31</span>
                <span>Sep</span>
                <span>Sep 2</span>
                <span>Sep 3</span>
                <span>Sep 4</span>
                <span>Sep 5</span>
                <span>Sep 6</span>
                <span>Sep 7</span>
                <span>Sep 8</span>
                <span>Sep 9</span>
                <span>Sep 10</span>
                <span>Sep 11</span>
                <span>Sep 12</span>
                <span>Sep 13</span>
              </div>

              <!-- Chart bars -->
              <div class="absolute inset-0 flex items-end px-6 pb-4 pt-2">
                <div class="w-full h-full relative flex items-end justify-between">
                  <div 
                    v-for="(bar, index) in chartBars" 
                    :key="index"
                    class="rounded-t transition-all duration-300 cursor-pointer"
                    :style="{ 
                      height: bar.height, 
                      backgroundColor: currentTabColor,
                      width: '4%',
                      opacity: bar.opacity || 1
                    }"
                    @mouseenter="index === 3 ? showChartTooltip = true : null"
                    @mouseleave="showChartTooltip = false"
                  ></div>
                  
                  <!-- Tooltip -->
                  <div 
                    v-if="showChartTooltip"
                    class="absolute bg-white text-black px-2 py-1 rounded shadow-lg text-xs z-10 pointer-events-none"
                    style="left: 25%; top: 15%;"
                  >
                    <div class="font-medium text-xs">28 Aug 2025</div>
                    <div class="flex items-center gap-1 mt-0.5">
                      <span class="w-1.5 h-1.5 rounded-full" :style="{ backgroundColor: currentTabColor }"></span>
                      <span class="text-xs">AVGPOSITION: {{ trackingMetrics.avgPosition }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Right side: Stats -->
          <div class="w-80">
            <div class="text-center mb-4">
              <h4 class="text-sm font-medium text-white">Positions on Aug 28</h4>
            </div>
            
            <div class="space-y-3">
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <span class="w-2 h-2 bg-orange-400 rounded-full"></span>
                  <span class="text-white text-sm font-medium">Highest Rank</span>
                  <span class="text-gray-400 text-xs">Pos 1</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="text-orange-400 font-bold text-lg">{{ positionStats.highestRank }}</span>
                  <span class="text-red-400 text-xs">↑100%</span>
                </div>
              </div>
              
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <span class="w-2 h-2 bg-orange-300 rounded-full"></span>
                  <span class="text-white text-sm">Hyper Traffic</span>
                  <span class="text-gray-400 text-xs">Pos 2-3</span>
                </div>
                <span class="text-white text-lg">{{ positionStats.hyperTraffic }}</span>
              </div>
              
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <span class="w-2 h-2 bg-red-400 rounded-full"></span>
                  <span class="text-white text-sm">Traffic</span>
                  <span class="text-gray-400 text-xs">Pos 4-10</span>
                </div>
                <span class="text-white text-lg">{{ positionStats.traffic }}</span>
              </div>
              
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <span class="w-2 h-2 bg-purple-400 rounded-full"></span>
                  <span class="text-white text-sm">Striking Distance</span>
                  <span class="text-gray-400 text-xs">Pos 11-20</span>
                </div>
                <span class="text-white text-lg">{{ positionStats.strikingDistance }}</span>
              </div>
              
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <span class="w-2 h-2 bg-blue-400 rounded-full"></span>
                  <span class="text-gray-400 text-sm">Developmental</span>
                  <span class="text-gray-400 text-xs">Pos 21-50</span>
                </div>
                <span class="text-gray-400 text-lg">{{ positionStats.developmental }}</span>
              </div>
              
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <span class="w-2 h-2 bg-gray-400 rounded-full"></span>
                  <span class="text-gray-400 text-sm">Deep Traffic</span>
                  <span class="text-gray-400 text-xs">Pos 51-100</span>
                </div>
                <span class="text-gray-400 text-lg">{{ positionStats.deepTraffic }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>


    </div>

    <!-- Main Content -->
    <div class="p-6 bg-gray-50 min-h-screen">
      <!-- Tracked Keywords Section -->
      <div class="bg-white rounded-lg shadow-sm border">
        <!-- Section Header -->
        <div class="flex items-center justify-between p-4 border-b">
          <div class="flex items-center gap-4">
            <h2 class="text-lg font-semibold">Tracked keywords</h2>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div class="flex items-center gap-4">
            <button class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 flex items-center gap-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
              Export
            </button>
           
            <button class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 flex items-center gap-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
              </svg>
             Add Keywords
            </button>
          </div>
        </div>

        <!-- Top Filter Tabs -->
        <div class="flex items-center gap-8 px-4 pt-4 border-b">
          <button 
            @click="changeDeviceTab('desktop')"
            :class="[
              'flex items-center gap-2 pb-3 border-b-2 font-medium transition-colors',
              activeDeviceTab === 'desktop' 
                ? 'border-blue-500 text-blue-600' 
                : 'border-transparent text-gray-500 hover:text-gray-700'
            ]"
          >
            <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
            Organic Desktop
          </button>
          <button 
            @click="changeDeviceTab('mobile')"
            :class="[
              'flex items-center gap-2 pb-3 border-b-2 font-medium transition-colors',
              activeDeviceTab === 'mobile' 
                ? 'border-green-500 text-green-600' 
                : 'border-transparent text-gray-500 hover:text-gray-700'
            ]"
          >
            <span class="w-2 h-2 bg-green-500 rounded-full"></span>
            Organic Mobile
          </button>
          <button class="flex items-center gap-2 pb-3 border-b-2 border-transparent text-gray-400 cursor-not-allowed opacity-50">
            <span class="w-2 h-2 bg-orange-500 rounded-full"></span>
            Local Pack
          </button>
          <button class="flex items-center gap-2 pb-3 border-b-2 border-transparent text-gray-400 cursor-not-allowed opacity-50">
            <span class="w-2 h-2 bg-purple-500 rounded-full"></span>
            Local Search
          </button>
        </div>

        <!-- Time Filter and Dropdowns Row -->
        <div class="flex items-center justify-between p-4 bg-gray-50">
          <select class="px-4 py-2 border border-gray-300 rounded-md text-sm bg-white shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
            <option>All time</option>
            <option>Last 30 days</option>
            <option>Last 7 days</option>
            <option>Yesterday</option>
            <option>Custom range</option>
          </select>
          <div class="flex gap-2">
            <select v-model="filters.keyword" class="px-4 py-2 border border-gray-300 rounded-md text-sm bg-white shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 min-w-[120px]">
              <option value="">Keyword</option>
              <option value="npm">npm</option>
              <option value="npx">npx</option>
              <option value="all">All keywords</option>
            </select>
            <select v-model="filters.location" class="px-4 py-2 border border-gray-300 rounded-md text-sm bg-white shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 min-w-[120px]">
              <option value="">Location</option>
              <option value="US">United States</option>
              <option value="CA">Canada</option>
              <option value="UK">United Kingdom</option>
              <option value="AU">Australia</option>
            </select>
            <select v-model="filters.position" class="px-4 py-2 border border-gray-300 rounded-md text-sm bg-white shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 min-w-[120px]">
              <option value="">Position</option>
              <option value="1-3">Top 3 (1-3)</option>
              <option value="1-10">Top 10 (1-10)</option>
              <option value="11-20">11-20</option>
              <option value="21-50">21-50</option>
              <option value="51-100">51-100</option>
              <option value="not-ranking">Not ranking</option>
            </select>
            <select v-model="filters.searchVolume" class="px-4 py-2 border border-gray-300 rounded-md text-sm bg-white shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 min-w-[140px]">
              <option value="">Search Volume</option>
              <option value="high">High (10K+)</option>
              <option value="medium">Medium (1K-10K)</option>
              <option value="low">Low (0-1K)</option>
              <option value="unknown">Unknown</option>
            </select>
            <select v-model="filters.movement" class="px-4 py-2 border border-gray-300 rounded-md text-sm bg-white shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 min-w-[150px]">
              <option value="">Keyword movement</option>
              <option value="up">Improved position</option>
              <option value="down">Declined position</option>
              <option value="unchanged">No change</option>
              <option value="new">New rankings</option>
              <option value="lost">Lost rankings</option>
            </select>
            <select v-model="filters.serpFeatures" class="px-4 py-2 border border-gray-300 rounded-md text-sm bg-white shadow-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 min-w-[140px]">
              <option value="">SERP Features</option>
              <option value="featured-snippet">Featured Snippet</option>
              <option value="people-also-ask">People Also Ask</option>
              <option value="local-pack">Local Pack</option>
              <option value="image-pack">Image Pack</option>
              <option value="video">Video</option>
              <option value="none">No features</option>
            </select>
          </div>
        </div>

        <!-- Movement Indicators -->
        <div class="flex items-center gap-6 px-4 py-3 bg-gray-50 border-b">
          <span class="text-sm text-gray-600 font-medium">Movements:</span>
          <div class="flex items-center gap-2">
            <div class="w-3 h-3 bg-green-500 rounded-sm"></div>
            <span class="text-sm">Up: 0</span>
          </div>
          <div class="flex items-center gap-2">
            <div class="w-3 h-3 bg-red-500 rounded-sm"></div>
            <span class="text-sm">Down: 0</span>
          </div>
          <div class="flex items-center gap-2">
            <div class="w-3 h-3 bg-gray-400 rounded-sm"></div>
            <span class="text-sm">Unchanged: 0</span>
          </div>
          <div class="flex items-center gap-2">
            <div class="w-3 h-3 bg-orange-500 rounded-sm"></div>
            <span class="text-sm">Not Ranking for: 2</span>
          </div>
        </div>

        <!-- Keywords Table -->
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-white">
              <tr class="border-b border-gray-200">
                <th class="px-4 py-3 text-left font-medium text-gray-700 text-xs uppercase tracking-wide">KEYWORD ↓</th>
                <th class="px-4 py-3 text-left font-medium text-gray-700 text-xs uppercase tracking-wide">SEARCH<br/>INTENT</th>
                <th class="px-4 py-3 text-left font-medium text-gray-700 text-xs uppercase tracking-wide">STARTING<br/>POSITION</th>
                <th class="px-4 py-3 text-left font-medium text-gray-700 text-xs uppercase tracking-wide">CURRENT<br/>POSITION</th>
                <th class="px-4 py-3 text-left font-medium text-gray-700 text-xs uppercase tracking-wide">HISTORICAL</th>
                <th class="px-4 py-3 text-left font-medium text-gray-700 text-xs uppercase tracking-wide">SERP<br/>FEATURES</th>
                <th class="px-4 py-3 text-left font-medium text-gray-700 text-xs uppercase tracking-wide">SEARCH<br/>VOLUME</th>
                <th class="px-4 py-3 text-left font-medium text-gray-700 text-xs uppercase tracking-wide">LOCATION</th>
                <th class="px-4 py-3 text-left font-medium text-gray-700 text-xs uppercase tracking-wide">LAST<br/>UPDATE</th>
                <th class="w-8"></th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="keyword in trackedKeywords" :key="keyword.id" class="hover:bg-gray-50">
                <td class="px-4 py-4">
                  <div class="flex items-center gap-3">
                    <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                    <div>
                      <div class="font-medium text-sm text-blue-600">{{ keyword.keyword }}</div>
                      <div class="text-xs text-gray-500">{{ keyword.keyword === 'npm' ? 'npmjs.com/' : 'docs.npmjs.com/cli/v8/commands/npx' }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-4 py-4 text-sm text-center">
                  <span class="text-blue-600 font-medium">I</span>
                </td>
                <td class="px-4 py-4 text-sm text-center">{{ keyword.startingPosition }}</td>
                <td class="px-4 py-4 text-sm text-center">{{ keyword.currentPosition }}</td>
                <td class="px-4 py-4">
                  <div class="flex items-center gap-1">
                    <div class="w-1 h-4 bg-blue-300 rounded-sm"></div>
                    <div class="w-1 h-4 bg-blue-400 rounded-sm"></div>
                    <div class="w-1 h-4 bg-blue-500 rounded-sm"></div>
                    <div class="w-1 h-4 bg-blue-600 rounded-sm"></div>
                  </div>
                </td>
                <td class="px-4 py-4">
                  <div class="flex gap-1">
                    <div class="w-4 h-4 bg-gray-200 rounded flex items-center justify-center">
                      <svg class="w-2 h-2 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                      </svg>
                    </div>
                    <div class="w-4 h-4 bg-gray-200 rounded flex items-center justify-center">
                      <svg class="w-2 h-2 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                      </svg>
                    </div>
                  </div>
                </td>
                <td class="px-4 py-4 text-sm text-center font-medium">{{ keyword.searchVolume }}</td>
                <td class="px-4 py-4">
                  <div class="flex items-center gap-2">
                    <span class="text-lg">🇺🇸</span>
                    <span class="text-sm">{{ keyword.location }}</span>
                  </div>
                </td>
                <td class="px-4 py-4 text-sm text-gray-600">{{ keyword.lastUpdate }}</td>
                <td class="px-4 py-4">
                  <div class="flex items-center gap-2">
                    <button class="text-blue-600 hover:text-blue-800 text-sm">View</button>
                    <button class="text-gray-400 hover:text-gray-600">
                      <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"/>
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="flex items-center justify-between p-4 border-t">
          <div class="text-sm text-gray-600">
            1 - {{ trackedKeywords.length }} of {{ trackedKeywords.length }} results shown
          </div>
          <div class="flex items-center gap-2">
            <button class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
              </svg>
            </button>
            <span class="px-3 py-1 bg-gray-900 text-white rounded text-sm">1</span>
            <button class="px-3 py-1 border border-gray-300 rounded hover:bg-gray-50">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </button>
            <select class="ml-4 border border-gray-300 rounded px-2 py-1 text-sm">
              <option>10 / page</option>
              <option>20 / page</option>
              <option>50 / page</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Competitors Section -->
      <div class="mt-8 bg-white rounded-lg shadow-sm border">
        <div class="flex items-center justify-between p-6 border-b">
          <h2 class="text-xl font-semibold text-gray-900">Competitors by Search Visibility</h2>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-white">
              <tr class="border-b border-gray-200">
                <th class="px-6 py-4 text-left font-medium text-gray-700 text-xs uppercase tracking-wide">
                  <button @click="sortTable('url')" class="flex items-center gap-2 hover:text-gray-900">
                    URL
                    <div class="flex flex-col">
                      <svg class="w-3 h-3 text-gray-400" :class="{ 'text-blue-600': sortField === 'url' && sortDirection === 'asc' }" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z"/>
                      </svg>
                      <svg class="w-3 h-3 text-gray-400 -mt-1" :class="{ 'text-blue-600': sortField === 'url' && sortDirection === 'desc' }" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                      </svg>
                    </div>
                  </button>
                </th>
                <th class="px-6 py-4 text-left font-medium text-gray-700 text-xs uppercase tracking-wide">
                  <button @click="sortTable('position')" class="flex items-center gap-2 hover:text-gray-900">
                    POSITION
                    <div class="flex flex-col">
                      <svg class="w-3 h-3 text-gray-400" :class="{ 'text-blue-600': sortField === 'position' && sortDirection === 'asc' }" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z"/>
                      </svg>
                      <svg class="w-3 h-3 text-gray-400 -mt-1" :class="{ 'text-blue-600': sortField === 'position' && sortDirection === 'desc' }" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                      </svg>
                    </div>
                  </button>
                </th>
                <th class="px-6 py-4 text-left font-medium text-gray-700 text-xs uppercase tracking-wide">
                  <button @click="sortTable('keywordsInTop10')" class="flex items-center gap-2 hover:text-gray-900">
                    KEYWORDS<br/>IN TOP 10
                    <div class="flex flex-col">
                      <svg class="w-3 h-3 text-gray-400" :class="{ 'text-blue-600': sortField === 'keywordsInTop10' && sortDirection === 'asc' }" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z"/>
                      </svg>
                      <svg class="w-3 h-3 text-gray-400 -mt-1" :class="{ 'text-blue-600': sortField === 'keywordsInTop10' && sortDirection === 'desc' }" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                      </svg>
                    </div>
                  </button>
                </th>
                <th class="px-6 py-4 text-left font-medium text-gray-700 text-xs uppercase tracking-wide">
                  <button @click="sortTable('searchVisibility')" class="flex items-center gap-2 hover:text-gray-900">
                    SEARCH<br/>VISIBILITY
                    <div class="flex flex-col">
                      <svg class="w-3 h-3 text-gray-400" :class="{ 'text-blue-600': sortField === 'searchVisibility' && sortDirection === 'asc' }" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z"/>
                      </svg>
                      <svg class="w-3 h-3 text-gray-400 -mt-1" :class="{ 'text-blue-600': sortField === 'searchVisibility' && sortDirection === 'desc' }" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                      </svg>
                    </div>
                  </button>
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
              <tr v-for="competitor in sortedCompetitors" :key="competitor.url" class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4">
                  <div class="flex items-center gap-2">
                    <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                    <span class="text-orange-600 font-medium">{{ competitor.url }}</span>
                  </div>
                </td>
                <td class="px-6 py-4 text-center font-medium">{{ competitor.position }}</td>
                <td class="px-6 py-4 text-center font-medium">{{ competitor.keywordsInTop10 }}</td>
                <td class="px-6 py-4 text-center font-medium">{{ competitor.searchVisibility }}</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="flex items-center justify-between p-6 border-t bg-gray-50">
          <div class="text-sm text-gray-600">
            1 - {{ competitors.length }} of {{ competitors.length }} results shown
          </div>
          <div class="flex items-center gap-2">
            <button class="p-2 border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50" disabled>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
              </svg>
            </button>
            <span class="px-3 py-1 bg-black text-white rounded-lg text-sm font-medium">1</span>
            <button class="px-3 py-1 border border-gray-300 rounded-lg hover:bg-gray-50">2</button>
            <button class="p-2 border border-gray-300 rounded-lg hover:bg-gray-50">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </button>
            <select class="ml-4 px-3 py-1 border border-gray-300 rounded-lg text-sm bg-white">
              <option>10 / page</option>
              <option>20 / page</option>
              <option>50 / page</option>
            </select>
          </div>
        </div>
      </div>
    </div>

  <!-- KRT Site Details Modal -->
  <div v-if="showSiteSettingsModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
      <!-- Modal Header -->
      <div class="flex items-center justify-between p-6 border-b border-gray-200">
        <div class="flex items-center gap-3">
          <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          <h2 class="text-xl font-semibold text-gray-900">KRT Site Details</h2>
        </div>
        <div class="flex items-center gap-3">
          <button
            class="flex items-center gap-2 text-blue-600 hover:text-blue-800 text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            Manage Keywords
          </button>
          <button @click="closeSiteSettingsModal" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>

      <!-- Modal Content -->
      <div class="p-6 space-y-6">
        <!-- Website -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Website</label>
          <input v-model="siteSettings.website" type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
        </div>

        <!-- Google Business -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Google Business</label>
          <div class="relative">
            <input v-model="siteSettings.googleBusiness" @focus="showLocationDropdown = true" @input="searchLocations"
              type="text" placeholder="Search for Google Business location..."
              class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
            <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" fill="none"
              stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>

            <!-- Location Dropdown -->
            <div v-if="showLocationDropdown && filteredLocations.length > 0"
              class="absolute top-full left-0 right-0 mt-1 bg-white border border-gray-200 rounded-lg shadow-lg z-50 max-h-48 overflow-y-auto">
              <div v-for="location in filteredLocations" :key="location.id" @click="selectLocation(location)"
                class="px-3 py-2 hover:bg-gray-100 cursor-pointer text-sm">
                <div class="font-medium text-gray-900">{{ location.name }}</div>
                <div class="text-gray-600 text-xs">{{ location.address }}</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Name -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
          <input v-model="siteSettings.name" type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
        </div>

        <!-- Description -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
          <textarea v-model="siteSettings.description" rows="3"
            placeholder="This description will identify your project"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"></textarea>
        </div>

        <!-- Language -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Language</label>
          <select v-model="siteSettings.language"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            <option value="english">English</option>
            <option value="spanish">Spanish</option>
            <option value="french">French</option>
            <option value="german">German</option>
          </select>
        </div>

        <!-- Keyword Refresh Interval -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Keyword Refresh Interval</label>
          <select v-model="siteSettings.refreshInterval"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            <option value="daily">Daily (1 keyword = 1 quota/day)</option>
            <option value="weekly">Weekly (1 keyword = 1 quota/week)</option>
            <option value="monthly">Monthly (1 keyword = 1 quota/month)</option>
          </select>
          <p class="mt-2 text-sm text-gray-600">
            Your quota will be consumed based on the selected refresh interval. Daily refresh uses the most, followed by
            weekly, then monthly.
          </p>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="flex items-center justify-end gap-3 p-6 border-t border-gray-200">
        <button @click="closeSiteSettingsModal"
          class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
          Cancel
        </button>
        <button @click="updateSiteSettings"
          class="px-4 py-2 bg-orange-600 text-white hover:bg-orange-700 rounded-lg font-medium transition-colors">
          Update
        </button>
      </div>
    </div>
  </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'

interface TrackedKeyword {
  id: string
  keyword: string
  intent: string
  startingPosition: string
  currentPosition: string
  searchVolume: string | number
  location: string
  lastUpdate: string
}

interface Competitor {
  url: string
  position: number
  keywordsInTop10: number
  searchVisibility: string
}

const route = useRoute()
const router = useRouter()

// Current keyword from route params
const currentKeyword = ref(decodeURIComponent(route.params.keyword as string) || 'default-keyword')

// Website info
const websiteName = ref('npmjs.com')
const lastUpdated = ref('4 seconds ago')

// Tracking metrics - computed based on current device tab
const trackingMetrics = computed(() => {
  const keywords = trackedKeywords.value
  const keywordsInTop10 = keywords.filter(k => parseInt(k.currentPosition) <= 10).length
  const totalKeywords = keywords.length
  
  // Calculate average position for keywords that are ranking
  const rankingKeywords = keywords.filter(k => k.currentPosition !== 'Not ranking' && !isNaN(parseInt(k.currentPosition)))
  const avgPosition = rankingKeywords.length > 0 
    ? (rankingKeywords.reduce((sum, k) => sum + parseInt(k.currentPosition), 0) / rankingKeywords.length).toFixed(1)
    : '-'
  
  return {
    trackedKeywords: totalKeywords,
    keywordsInTop10,
    avgPosition: parseFloat(avgPosition) || '-'
  }
})

// Position statistics
const positionStats = ref({
  highestRank: 1,
  hyperTraffic: 0,
  traffic: 0,
  strikingDistance: 0,
  developmental: 0,
  deepTraffic: 2
})

// Device tabs state
const activeDeviceTab = ref('desktop')

// Filter state
const filters = ref({
  keyword: '',
  location: '',
  position: '',
  searchVolume: '',
  movement: '',
  serpFeatures: ''
})

// Tracking tabs with colors
const trackingTabs = ref([
  { key: 'all', label: 'All keywords', badge: '2', color: 'bg-blue-500', hexColor: '#3B82F6' },
  { key: 'top3', label: 'Top 3', badge: '0', color: 'bg-green-500', hexColor: '#10B981' },
  { key: 'top10', label: 'Top 10', badge: '0', color: 'bg-yellow-500', hexColor: '#F59E0B' },
  { key: 'top100', label: 'Top 100', badge: '0', color: 'bg-orange-500', hexColor: '#F97316' },
  { key: 'improved', label: 'Improved', badge: '0', color: 'bg-green-400', hexColor: '#34D399' },
  { key: 'declined', label: 'Declined', badge: '0', color: 'bg-red-500', hexColor: '#EF4444' },
  { key: 'new', label: 'New', badge: '0', color: 'bg-purple-500', hexColor: '#8B5CF6' },
  { key: 'lost', label: 'Lost', badge: '0', color: 'bg-gray-500', hexColor: '#6B7280' }
])

const activeTrackingTab = ref('trackedKeywords')

// Chart-related state
const showChartTooltip = ref(false)
const chartBars = ref([
  { height: '20%', opacity: 0.3 },
  { height: '30%', opacity: 0.3 },
  { height: '25%', opacity: 0.3 },
  { height: '80%', opacity: 1 }, // Active bar (Aug 28)
  { height: '15%', opacity: 0.3 },
  { height: '10%', opacity: 0.3 },
  { height: '5%', opacity: 0.3 },
  { height: '8%', opacity: 0.3 },
  { height: '12%', opacity: 0.3 },
  { height: '18%', opacity: 0.3 },
  { height: '22%', opacity: 0.3 },
  { height: '15%', opacity: 0.3 },
  { height: '20%', opacity: 0.3 },
  { height: '25%', opacity: 0.3 }
])

// Computed property for current tab color
const currentTabColor = computed(() => {
  // Always return orange for the metrics tabs
  return '#F97316' // Orange color to match the metrics
})

// Desktop and mobile keyword data
const desktopKeywords = ref<TrackedKeyword[]>([
  {
    id: '1',
    keyword: 'npm',
    intent: 'Informational',
    startingPosition: '1',
    currentPosition: '1',
    searchVolume: '33K',
    location: 'US',
    lastUpdate: '29 Aug'
  },
  {
    id: '2',
    keyword: 'npx',
    intent: 'Informational',
    startingPosition: '1',
    currentPosition: '1',
    searchVolume: '5K',
    location: 'US',
    lastUpdate: '29 Aug'
  }
])

const mobileKeywords = ref<TrackedKeyword[]>([
  {
    id: '3',
    keyword: 'npm install',
    intent: 'Informational',
    startingPosition: '2',
    currentPosition: '3',
    searchVolume: '12K',
    location: 'US',
    lastUpdate: '29 Aug'
  },
  {
    id: '4',
    keyword: 'node package manager',
    intent: 'Informational',
    startingPosition: '5',
    currentPosition: '4',
    searchVolume: '8K',
    location: 'US',
    lastUpdate: '29 Aug'
  },
  {
    id: '5',
    keyword: 'npm commands',
    intent: 'Informational',
    startingPosition: '10',
    currentPosition: '7',
    searchVolume: '3K',
    location: 'US',
    lastUpdate: '29 Aug'
  }
])

// Computed property for current keywords based on active device tab
const trackedKeywords = computed(() => {
  return activeDeviceTab.value === 'desktop' ? desktopKeywords.value : mobileKeywords.value
})

// Sample competitors data
const competitors = ref<Competitor[]>([
  { url: 'aikido.dev', position: 1, keywordsInTop10: 1, searchVisibility: '-' },
  { url: 'codu.co', position: 2, keywordsInTop10: 1, searchVisibility: '-' },
  { url: 'competitor3.com', position: 3, keywordsInTop10: 0, searchVisibility: '45%' }
])

// Sorting state
const sortField = ref('position')
const sortDirection = ref<'asc' | 'desc'>('asc')

// Settings modal state
const showSiteSettingsModal = ref(false)
const showLocationDropdown = ref(false)
const siteSettings = ref({
  website: 'npmjs.com',
  googleBusiness: '',
  name: '',
  description: '',
  language: 'english',
  refreshInterval: 'monthly'
})

// Location dropdown data
const allLocations = ref([
  { id: 1, name: 'MY AIO', address: '633 W 5th St floor 26, Los Angeles, CA' },
  { id: 2, name: 'MY AIO', address: '123 Main St, New York, NY' },
  { id: 3, name: 'MY AIO', address: '456 Oak Ave, Chicago, IL' },
  { id: 4, name: 'MY AIO', address: '789 Pine St, Miami, FL' },
  { id: 5, name: 'MY AIO', address: '321 Elm St, San Francisco, CA' }
])
const filteredLocations = ref([])

// Computed sorted competitors
const sortedCompetitors = computed(() => {
  const sorted = [...competitors.value].sort((a, b) => {
    let aVal = a[sortField.value as keyof Competitor]
    let bVal = b[sortField.value as keyof Competitor]
    
    // Handle numeric sorting
    if (sortField.value === 'position' || sortField.value === 'keywordsInTop10') {
      aVal = Number(aVal)
      bVal = Number(bVal)
    }
    
    // Handle percentage sorting for search visibility
    if (sortField.value === 'searchVisibility') {
      aVal = aVal === '-' ? 0 : parseInt(String(aVal).replace('%', ''))
      bVal = bVal === '-' ? 0 : parseInt(String(bVal).replace('%', ''))
    }
    
    if (sortDirection.value === 'asc') {
      return aVal < bVal ? -1 : aVal > bVal ? 1 : 0
    } else {
      return aVal > bVal ? -1 : aVal < bVal ? 1 : 0
    }
  })
  
  return sorted
})

// Chart reference
const historicalChart = ref<HTMLCanvasElement | null>(null)

// Methods
function goBack() {
  // Navigate back to the keyword rank module
  window.history.back()
}

function changeTrackingTab(tabKey: string) {
  activeTrackingTab.value = tabKey
  
  // Update chart data based on selected tab
  updateChartData(tabKey)
}

function changeDeviceTab(device: string) {
  activeDeviceTab.value = device
  console.log(`Changed to ${device} tab, showing ${trackedKeywords.value.length} keywords`)
}

function sortTable(field: string) {
  if (sortField.value === field) {
    // Toggle sort direction if same field
    sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc'
  } else {
    // Set new field and default to ascending
    sortField.value = field
    sortDirection.value = 'asc'
  }
}

function openSiteSettings() {
  siteSettings.value = {
    website: websiteName.value,
    googleBusiness: 'MY AIO - 633 W 5th St floor 26, Los Angeles...',
    name: '',
    description: '',
    language: 'english',
    refreshInterval: 'monthly'
  }
  showSiteSettingsModal.value = true
}

function closeSiteSettingsModal() {
  showSiteSettingsModal.value = false
  showLocationDropdown.value = false
}

function updateSiteSettings() {
  console.log('Updating site settings:', siteSettings.value)
  closeSiteSettingsModal()
}

function searchLocations() {
  const query = siteSettings.value.googleBusiness.toLowerCase()
  if (query.length === 0) {
    filteredLocations.value = allLocations.value
  } else {
    filteredLocations.value = allLocations.value.filter(location => 
      location.name.toLowerCase().includes(query) || 
      location.address.toLowerCase().includes(query)
    )
  }
}

function selectLocation(location: any) {
  siteSettings.value.googleBusiness = `${location.name} - ${location.address}`
  showLocationDropdown.value = false
  filteredLocations.value = []
}

function updateChartData(tabKey: string) {
  // Generate different chart data patterns based on the active tab
  switch (tabKey) {
    case 'trackedKeywords':
      chartBars.value = [
        { height: '20%', opacity: 0.3 },
        { height: '30%', opacity: 0.3 },
        { height: '25%', opacity: 0.3 },
        { height: '80%', opacity: 1 },
        { height: '15%', opacity: 0.3 },
        { height: '10%', opacity: 0.3 },
        { height: '5%', opacity: 0.3 },
        { height: '8%', opacity: 0.3 },
        { height: '12%', opacity: 0.3 },
        { height: '18%', opacity: 0.3 },
        { height: '22%', opacity: 0.3 },
        { height: '15%', opacity: 0.3 },
        { height: '20%', opacity: 0.3 },
        { height: '25%', opacity: 0.3 }
      ]
      break
    case 'keywordsInTop10':
      chartBars.value = Array(14).fill(null).map((_, index) => ({
        height: index === 3 ? '70%' : Math.random() > 0.5 ? '15%' : '8%',
        opacity: index === 3 ? 1 : 0.3
      }))
      break
    case 'avgPosition':
      chartBars.value = Array(14).fill(null).map((_, index) => ({
        height: `${Math.min(index * 6 + 15, 75)}%`,
        opacity: index === 3 ? 1 : 0.3
      }))
      break
    default:
      chartBars.value = Array(14).fill(null).map((_, index) => ({
        height: index === 3 ? '50%' : '10%',
        opacity: index === 3 ? 1 : 0.3
      }))
  }
}

onMounted(() => {
  // Initialize with route parameter if available
  if (route.params.keyword) {
    currentKeyword.value = decodeURIComponent(route.params.keyword as string)
    // Update the first tracked keyword
    if (trackedKeywords.value.length > 0) {
      trackedKeywords.value[0].keyword = currentKeyword.value
    }
  }
  
  // Initialize chart if needed
  if (historicalChart.value) {
    // TODO: Initialize Chart.js here
    console.log('Chart canvas ready for initialization')
  }
})
</script>

<style scoped>
.keyword-results-page {
  font-family: system-ui, -apple-system, sans-serif;
}
</style> 
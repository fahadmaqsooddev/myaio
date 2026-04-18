<template>
  <div class="min-h-screen bg-[#0B0B1F] flex flex-col">
    <!-- Tabs -->
    <div class="px-10 pb-2 bg-[#0B0B1F]">
      <div class="flex gap-8 border-b border-gray-800">
        <button class="text-white font-semibold pb-3 border-b-2 border-white">Organic Pages</button>
        <button class="text-gray-400 pb-3">Page Groupings <span class='text-xs'>(coming soon)</span></button>
      </div>
    </div>

    <!-- Filters Bar -->
    <GSCPerformanceToolBar v-model="toolbar" />

    <!-- Country and Date Filter Section -->
    <!-- Country and Date Filter Section (dark theme styling only; functionality unchanged) -->
    <div class="px-4 lg:px-10 py-4 bg-[#0B0B1F] flex flex-col gap-10">
      <!-- GSC error -->
      <div v-if="gscAccessError"
        class="p-4 mb-2 bg-red-900/20 border border-red-500/30 rounded-lg flex items-center gap-3">
        <svg class="w-5 h-5 text-red-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd"
            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 101.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.707 8.707 7.293z"
            clip-rule="evenodd" />
        </svg>
        <span class="text-red-200 text-sm flex-1">{{ gscAccessError }}</span>
      </div>

      <!-- Top controls -->
      <div class="flex items-center justify-between gap-6">
        <div class="flex items-center gap-4">
          <!-- Country selector -->
          <div class="relative w-[200px] min-w-[200px] country-selector-container">
            <button @click="toggleCountryDropdown"
              class="flex items-center justify-between w-full px-4 py-2 bg-[#131327] text-white border-1 border-[#2A2A3E] rounded-lg cursor-pointer transition-colors hover:bg-white/5"
              :class="{ 'ring-2 ring-purple-500/50': isCountryDropdownOpen }">
              <div class="flex items-center gap-3">
                <img :src="`https://flagcdn.com/24x18/${selectedCountry.flag}.png`"
                  :alt="selectedCountry.name + ' flag'" width="24" height="18" class="rounded-sm" />
                <span class="text-sm font-medium">{{ selectedCountry.name }}</span>
              </div>
              <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': isCountryDropdownOpen }"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <!-- Country dropdown -->
            <div v-if="isCountryDropdownOpen"
              class="absolute top-full left-0 right-0 mt-1 bg-[#131327] border-1 border-[#2A2A3E] rounded-lg shadow-lg z-50 overflow-hidden">
              <div v-for="country in countries" :key="country.code" @click="selectCountry(country)"
                class="flex items-center gap-3 px-4 py-3 cursor-pointer transition-colors hover:bg-[#0B0B1F]"
                :class="{ 'bg-white/5': selectedCountry.code === country.code }">
                <img :src="`https://flagcdn.com/24x18/${country.flag}.png`" :alt="country.name + ' flag'" width="24"
                  height="18" class="rounded-sm" />
                <span class="text-sm font-medium text-white">{{ country.name }}</span>
                <svg v-if="selectedCountry.code === country.code" class="w-4 h-4 ml-auto text-[#B69CD2]" fill="none"
                  stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
              </div>
            </div>
          </div>

          <!-- Date range picker -->
          <div class="relative date-picker-container">
            <button @click="toggleDatePicker"
              class="flex items-center gap-2 px-4 py-2 bg-[#131327] text-white border-1 border-[#2A2A3E] rounded-lg hover:bg-white/5 transition-colors">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
              <span class="text-sm">{{ formatDateRange() }}</span>
              <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': isDatePickerOpen }" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <!-- Date picker dropdown -->
            <div v-if="isDatePickerOpen"
              class="absolute top-full right-0 mt-2 w-80 bg-[#16162A] rounded-lg shadow-lg border-1 border-[#2A2A3E] z-50">
              <div class="py-2">
                <!-- Quick options -->
                <div class="space-y-1 mb-2 px-2">
                  <button v-for="option in dateOptions" :key="option.label" @click="selectDateOption(option)"
                    class="block w-full text-left px-3 py-2 text-sm text-white rounded hover:bg-white/5"
                    :class="{ 'bg-white/5': isSelectedDateOption(option) }">
                    {{ option.label }}
                  </button>
                </div>

                <!-- Custom Range -->
                <div v-if="selectedDateOption === 'Custom Range'" class="border-t border-[#2A2A3E] p-4">
                  <div class="grid grid-cols-1 gap-4 mb-4">
                    <!-- Start date -->
                    <div class="relative">
                      <label class="block text-sm font-medium text-white/90 mb-1">Start date</label>
                      <input type="date" v-model="customStartDate"
                        class="date-input w-full pr-10 px-3 py-2 border-1 border-[#242438] bg-[#0B0D21] rounded text-sm outline-none text-white placeholder:text-white/40 focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />
                      <!-- white calendar icon -->
                      <svg class="pointer-events-none w-4 h-4 absolute right-3 top-[40px] -translate-y-1/2"
                        viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="3" fill="none" stroke="#ffffff" stroke-width="2" />
                        <rect x="3" y="5" width="18" height="4" rx="3" fill="#ffffff" opacity="0.18" />
                        <line x1="8" y1="3" x2="8" y2="7" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
                        <line x1="16" y1="3" x2="16" y2="7" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
                        <circle cx="8" cy="13" r="1" fill="#ffffff" />
                        <circle cx="12" cy="13" r="1" fill="#ffffff" />
                        <circle cx="16" cy="13" r="1" fill="#ffffff" />
                        <circle cx="8" cy="17" r="1" fill="#ffffff" />
                        <circle cx="12" cy="17" r="1" fill="#ffffff" />
                        <circle cx="16" cy="17" r="1" fill="#ffffff" />
                      </svg>
                    </div>

                    <!-- End date -->
                    <div class="relative">
                      <label class="block text-sm font-medium text-white/90 mb-1">End date</label>
                      <input type="date" v-model="customEndDate"
                        class="date-input w-full pr-10 px-3 py-2 border-1 border-[#242438] bg-[#0B0D21] rounded text-sm outline-none text-white placeholder:text-white/40 focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />
                      <!-- white calendar icon -->
                      <svg class="pointer-events-none w-4 h-4 absolute right-3 top-[40px] -translate-y-1/2"
                        viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="3" fill="none" stroke="#ffffff" stroke-width="2" />
                        <rect x="3" y="5" width="18" height="4" rx="3" fill="#ffffff" opacity="0.18" />
                        <line x1="8" y1="3" x2="8" y2="7" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
                        <line x1="16" y1="3" x2="16" y2="7" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
                        <circle cx="8" cy="13" r="1" fill="#ffffff" />
                        <circle cx="12" cy="13" r="1" fill="#ffffff" />
                        <circle cx="16" cy="13" r="1" fill="#ffffff" />
                        <circle cx="8" cy="17" r="1" fill="#ffffff" />
                        <circle cx="12" cy="17" r="1" fill="#ffffff" />
                        <circle cx="16" cy="17" r="1" fill="#ffffff" />
                      </svg>
                    </div>
                  </div>

                  <div class="flex gap-2">
                    <button @click="applyCustomDateRange"
                      class="flex-1 bg-[#2B82F7] hover:bg-blue-700 text-white px-4 py-2 rounded text-sm transition">
                      Apply
                    </button>
                    <button @click="cancelDatePicker"
                      class="flex-1 bg-white/10 text-white/90 px-4 py-2 rounded text-sm hover:bg-white/[0.18] transition">
                      Cancel
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div> <!-- /date picker -->
        </div>

        <!-- Refresh / Loader -->
        <div>
          <button v-if="!pagesStore.isLoading" @click="refreshPages"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border-1 border-[#2B82F766] bg-[#16162A] text-white hover:bg-white/5 transition-colors"
            :aria-busy="false">
            <svg class="w-4 h-4" fill="white" stroke="white" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 4v6h6M20 20v-6h-6M20 9a7 7 0 00-12-4M4 15a7 7 0 0012 4" />
            </svg>
            <span class="text-sm font-medium">Refresh data</span>
          </button>

          <!-- Loader -->
          <button v-else type="button"
            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-blue-500/40 bg-blue-500/15 text-blue-100 shadow-sm cursor-wait select-none"
            aria-busy="true" disabled>
            <span
              class="animate-spin inline-block h-4 w-4 rounded-full border-2 border-blue-300 border-t-transparent"></span>
            <span class="text-sm font-medium">
              {{ pagesStore.hasInitialData ? 'Updating data…' : 'Loading data…' }}
            </span>
          </button>
        </div>
      </div>

      <!-- KPI row -->
      <div class="flex items-center gap-4">
        <!-- Organic Pages KPI (dark pill) -->
        <div class="rounded-[16px] bg-[#131327] px-6 py-4 min-w-[180px] flex flex-col items-center justify-center">
          <div class="text-[12px] text-white mb-1">ORGANIC PAGES</div>

          <!-- Loading -->
          <div v-if="pagesStore.isLoading" class="h-8 flex items-center justify-center" aria-busy="true">
            <span
              class="animate-spin inline-block h-6 w-6 rounded-full border-2 border-white/40 border-t-transparent"></span>
          </div>

          <!-- Value -->
          <div v-else class="text-white text-3xl font-semibold leading-none mt-3">
            {{ pagesStore.totalPages }}
          </div>
        </div>


        <!-- Example placeholder for additional KPI
    <div class="flex flex-col items-center">
      <div class="text-[12px] text-white/50 mb-1">RANKING ON PAGE</div>
      <div v-if="pagesStore.isLoading" class="h-8 flex items-center justify-center" aria-busy="true">
        <span class="animate-spin inline-block h-6 w-6 rounded-full border-2 border-white/40 border-t-transparent"></span>
      </div>
      <div v-else class="text-white text-2xl font-bold">--</div>
    </div>
    -->
      </div>
    </div>


    <!-- Page Quality Card -->
    <div class="px-4 lg:px-10">
      <div class="bg-[#131327] rounded-[16px] p-4 mb-4">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-white font-semibold">Page Quality</h3>
          <button @click="toggleChart" class="text-gray-400 hover:text-white p-1 rounded"
            :class="{ 'rotate-180': !showChart }">
            <svg class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
        </div>

        <div v-if="showChart">
          <!-- Initial chart loader when there is no cached data -->
          <div v-if="!pagesStore.chartDataList.length && pagesStore.isLoading && !pagesStore.hasInitialData"
            class="bg-[#131327] rounded-lg p-4 mb-4 relative flex items-center justify-center" style="height: 400px;">
            <div class="flex flex-col items-center gap-3">
              <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-white"></div>
              <div class="text-gray-300 text-sm">Loading chart data...</div>
            </div>
          </div>

          <!-- Chart Container: shows cached chart; overlays loader while updating -->
          <div v-else class="relative">
            <div class="bg-[#131327] rounded-lg p-4 mb-4 relative" style="height: 400px;">
              <canvas ref="chartCanvas" class="w-full h-full"></canvas>

              <!-- Overlay while API is running -->
              <div v-if="pagesStore.isLoading"
                class="absolute inset-0 bg-[#17172B]/60 backdrop-blur-[1px] flex items-center justify-center z-10">
                <div class="flex items-center gap-3 text-gray-100">
                  <span
                    class="animate-spin inline-block h-6 w-6 rounded-full border-2 border-gray-300 border-t-transparent"></span>
                  <span class="text-sm">Updating chart…</span>
                </div>
              </div>
            </div>

            <!-- Legend -->
            <div class="flex flex-col gap-2 text-sm">
              <div class="text-gray-400 mb-2 text-xs">Legend - Average Position values</div>
              <div class="grid grid-cols-2 lg:grid-cols-4 gap-2">
                <div class="flex items-center gap-2">
                  <div class="w-3 h-3 rounded-full bg-red-500"></div><span class="text-red-400 text-xs">Very
                    Bad</span><span class="text-gray-500 text-xs">41+</span>
                </div>
                <div class="flex items-center gap-2">
                  <div class="w-3 h-3 rounded-full bg-orange-500"></div><span class="text-orange-400 text-xs">Almost
                    There</span><span class="text-gray-500 text-xs">31-41</span>
                </div>
                <div class="flex items-center gap-2">
                  <div class="w-3 h-3 rounded-full bg-yellow-500"></div><span class="text-yellow-400 text-xs">Good
                    Enough</span><span class="text-gray-500 text-xs">16-30</span>
                </div>
                <div class="flex items-center gap-2">
                  <div class="w-3 h-3 rounded-full bg-green-500"></div><span
                    class="text-green-400 text-xs">Amazing</span><span class="text-gray-500 text-xs">1-15</span>
                </div>
              </div>

              <!-- Controls -->
              <div class="flex items-center gap-4 mt-4 pt-4 border-t border-gray-700">
                <div class="text-gray-400 text-sm">Presented Data</div>
                <div class="text-gray-500 text-xs">Choose what you want to see</div>
                <div class="flex gap-4 ml-auto">
                  <div class="flex items-center gap-2">
                    <label class="text-gray-400 text-xs">Y axis</label>
                    <select v-model="yAxis" @change="updateChart"
                      class="bg-[#1A1B1E] border border-gray-600 rounded px-2 py-1 text-white text-xs">
                      <option value="impressions">Total Impressions</option>
                      <option value="clicks">Total Clicks</option>
                      <option value="ctr">CTR</option>
                      <option value="keywordImpressions">Top Keyword Impressions</option>
                    </select>
                  </div>
                  <div class="flex items-center gap-2">
                    <label class="text-gray-400 text-xs">X axis</label>
                    <select v-model="xAxis" @change="updateChart"
                      class="bg-[#1A1B1E] border border-gray-600 rounded px-2 py-1 text-white text-xs">
                      <option value="position">Average Position</option>
                      <option value="impressions">Total Impressions</option>
                      <option value="clicks">Total Clicks</option>
                      <option value="keywordImpressions">Top Keyword Impressions</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div v-else class="bg-[#131327] border-1 border-gray-700 rounded p-4 flex items-center gap-3 text-gray-300">
          <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z" />
          </svg>
          There is no Pages Distribution data for this project.
        </div>
      </div>
    </div>

    <!-- Filters Row (functional like sample) -->
    <!-- <div class="px-10 pb-2"> -->
    <!-- … your existing filter controls unchanged … -->
    <!-- (keeping the block exactly the same as you shared) -->
    <!-- <div class="flex flex-wrap gap-3 items-center filter-bar-container"> -->
    <!-- Page URL -->
    <!-- (unchanged content omitted for brevity) -->
    <!-- </div> -->

    <!-- Applied filter chips -->
    <!-- <div v-if="appliedFilterChips.length" class="flex flex-wrap gap-2 mt-3">
        <span v-for="chip in appliedFilterChips" :key="chip.key"
          class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs border border-purple-300 bg-purple-100 text-purple-900">
          <span v-html="chip.label"></span>
          <button @click="clearFilterKey(chip.key)"
            class="leading-none text-purple-700 hover:text-purple-900">✕</button>
        </span>
      </div>
    </div> -->

    <!-- Table Area -->
    <div class="bg-[#0B0B1F] flex-1 px-6">
      <div class="bg-[#131327] rounded-2xl  overflow-x-auto">
        <!-- Error State -->
        <div v-if="pagesStore.hasError" class="flex items-center justify-center h-32">
          <div class="flex flex-col items-center gap-2">
            <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="text-red-300 text-sm">{{ pagesStore.errorMessage }}</div>
            <button @click="fetchPagesData" class="text-[#2B82F7] text-sm hover:underline">Try again</button>
          </div>
        </div>

        <!-- No Data (only when not loading) -->
        <div v-else-if="!pagesStore.pagesList.length && !pagesStore.isLoading"
          class="flex flex-col items-center justify-center h-32">
          <svg class="w-8 h-8 text-white/20 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10" stroke-width="2" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3" />
          </svg>
          <div class="text-white/50 text-sm">No records found</div>
        </div>

        <!-- Data Table (shows shimmer while loading) -->
        <div v-else>
          <table class="w-full text-xs min-w-[920px]">
            <thead class="bg-[#131327]">
              <tr>
                <th class="text-left p-4 font-medium text-white/70">Page URL</th>
                <th class="text-left p-4 font-medium text-white/70">Traffic</th>
                <th class="text-left p-4 font-medium text-white/70">Avg. Position</th>
                <th class="text-left p-4 font-medium text-white/70">Impressions</th>
                <th class="text-left p-4 font-medium text-white/70">CTR</th>
                <th class="text-left p-4 font-medium text-white/70">Top Keyword</th>
                <th class="w-[64px] p-4"></th>
              </tr>
            </thead>

            <!-- SHIMMER rows while API is in-flight -->
            <tbody v-if="pagesStore.isLoading">
              <tr v-for="n in skeletonRowCount" :key="n" class="">
                <td class="p-4">
                  <div class="h-4 w-56 rounded bg-white/10 animate-pulse"></div>
                </td>
                <td class="p-4">
                  <div class="h-4 w-20 rounded bg-white/10 animate-pulse"></div>
                </td>
                <td class="p-4">
                  <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-white/20"></div>
                    <div class="h-4 w-16 rounded bg-white/10 animate-pulse"></div>
                  </div>
                </td>
                <td class="p-4">
                  <div class="h-4 w-20 rounded bg-white/10 animate-pulse"></div>
                </td>
                <td class="p-4">
                  <div class="h-4 w-12 rounded bg-white/10 animate-pulse"></div>
                </td>
                <td class="p-4">
                  <div class="h-4 w-40 rounded bg-white/10 animate-pulse"></div>
                  <div class="h-3 w-52 rounded bg-white/10 animate-pulse mt-2"></div>
                </td>
                <td class="p-4">
                  <div class="h-7 w-16 rounded bg-white/10 animate-pulse"></div>
                </td>
              </tr>
            </tbody>

            <!-- REAL rows when not loading -->
            <tbody v-else>
              <tr v-for="(page, index) in uiPaginatedPages" :key="index" class="bg-[#19192D] hover:bg-[#19192D]">
                <td class="p-4">
                  <div class="max-w-xs">
                    <div class="text-sm text-[#2B82F7] hover:underline cursor-pointer truncate" :title="page.page">
                      {{ page.page }}
                    </div>
                  </div>
                </td>
                <td class="p-4">
                  <div class="text-sm text-white/90">{{ formatNumber(page.traffic) }}</div>
                </td>
                <td class="p-4">
                  <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full" :class="getPositionColorClass(page.avg_position)"></div>
                    <div class="text-sm text-white/90">{{ formatNumber(page.avg_position, 1) }}</div>
                  </div>
                </td>
                <td class="p-4">
                  <div class="text-sm text-white/90">{{ formatNumber(page.impressions) }}</div>
                </td>
                <td class="p-4">
                  <div class="text-sm text-white/90">{{ formatPercentage(page.ctr) }}</div>
                </td>
                <td class="p-4">
                  <div class="text-sm text-white/80">
                    <div class="text-white"><strong>{{ page.top_keyword?.query || '-' }}</strong></div>
                    <div class="text-[11px] text-white/60 mt-2">
                      Impressions: {{ formatNumber(page.top_keyword?.impressions || 0) }} |
                      Clicks: {{ formatNumber(page.top_keyword?.clicks || 0) }} |
                      Position: {{ formatNumber(page.top_keyword?.position || 0, 1) }}
                    </div>
                  </div>
                </td>
                <td class="p-4 w-[64px]">
                  <button @click="viewPageDetails(page)"
                    :disabled="isDetailLoading && selectedPageForDetail?.page === page.page"
                    class="px-2 py-1 text-xs rounded transition-colors text-white" :class="(isDetailLoading && selectedPageForDetail?.page === page.page)
                      ? 'bg-[#2B82F7]/50 cursor-not-allowed'
                      : 'bg-[#2B82F7] hover:bg-blue-700'">
                    {{ (isDetailLoading && selectedPageForDetail?.page === page.page) ? 'Loading…' : 'View' }}
                  </button>
                </td>
              </tr>
            </tbody>
          </table>

          <!-- Pagination (computed from filtered results) -->
          <div class="flex items-center justify-between px-4 py-3 bg-[#0B0D21] border-t border-[#242438]">
            <div class="text-sm text-white/70">
              Showing {{ uiFromIndex }} to {{ uiToIndex }} of {{ uiTotalResults }} results
            </div>

            <div class="flex items-center gap-2">
              <button @click="previousPage" :disabled="pagesStore.currentPage <= 1"
                class="px-3 py-1 text-xs rounded border-1 border-[#242438] bg-[#131327] text-white/80 hover:bg-white/5 disabled:opacity-50 disabled:cursor-not-allowed">
                Previous
              </button>

              <div class="flex items-center gap-1">
                <button v-for="pageNum in visiblePages" :key="pageNum" @click="goToPage(pageNum)" :class="[
                  'px-3 py-1 text-xs rounded border-1 border-[#242438] transition',
                  pageNum === pagesStore.currentPage
                    ? 'bg-[#2B82F7] text-white'
                    : 'bg-[#131327] text-white/80 hover:bg-white/5'
                ]">
                  {{ pageNum }}
                </button>
              </div>

              <button @click="nextPage" :disabled="pagesStore.currentPage >= uiTotalPagesCount"
                class="px-3 py-1 text-xs rounded border-1 border-[#242438] bg-[#131327] text-white/80 hover:bg-white/5 disabled:opacity-50 disabled:cursor-not-allowed">
                Next
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

  <PageDetailModal :is-open="isPageDetailModalOpen" :page="selectedPageForDetail" :detail="selectedPageDetail"
    :loading="isDetailLoading" :error="detailError" @close="closePageDetailModal" />
</template>

<script setup>
import { ref, onMounted, onUnmounted, onBeforeUnmount, watch, computed, nextTick, reactive } from 'vue'
import Chart from 'chart.js/auto'
import { useGSCPagesStore } from '@/store/useGSCPagesStore'
import PageDetailModal from './PageDetailModal.vue'
import { useAuthStore } from '@/store/auth';


// ---------------------------------------------
// Simple countries data - just USA and Canada
// ---------------------------------------------
const countries = [
  { name: 'United States', code: 'US', flag: 'us' },
  { name: 'Canada', code: 'CA', flag: 'ca' }
]



// ---------------------------------------------
// Pinia store
// ---------------------------------------------
const pagesStore = useGSCPagesStore()
const authStore = useAuthStore();

const SITE_URL = authStore.user?.project_url;
// const SITE_URL = 'https://speedygarageservices.com'

// ---------------------------------------------
// Local UI state (filters + chart controls)
// ---------------------------------------------

function _clean(u) {
  return String(u || '').trim().replace(/^"+|"+$/g, '');
}
function norm(u) {
  try {
    const url = new URL(_clean(u));
    const host = url.hostname.replace(/^www\./, '').toLowerCase();
    const path = url.pathname.endsWith('/') ? url.pathname : url.pathname + '/';
    return `${url.protocol}//${host}${path}`;
  } catch {
    return _clean(u)
      .replace(/^https?:\/\//i, '')
      .replace(/^www\./, '')
      .toLowerCase()
      .replace(/\/?$/, '/');
  }
}
function hostOf(u) {
  try {
    return new URL(_clean(u)).hostname.replace(/^www\./, '').toLowerCase();
  } catch {
    return _clean(u)
      .replace(/^https?:\/\//i, '')
      .replace(/^www\./, '')
      .toLowerCase()
      .split('/')[0];
  }
}



const selectedCountry = ref(countries[0])
const isCountryDropdownOpen = ref(false)
const isDatePickerOpen = ref(false)
const selectedDateOption = ref('Last month')
const customStartDate = ref('')
const customEndDate = ref('')
const isPageModalOpen = ref(false)
const selectedPage = ref(null)
const isPageDetailModalOpen = ref(false)
const selectedPageForDetail = ref(null)
const selectedPageDetail = ref(null)
const isDetailLoading = ref(false)
const detailError = ref("")
const gscAccessError = ref('')

const dateOptions = [
  { label: 'Last Month', days: 30 },
  { label: 'Last 3 Months', days: 90 },
  { label: 'Last 6 Months', days: 180 },
  { label: 'Last 1 Year', days: 365 },
  { label: 'Custom Range', days: null }
]

const openPageModal = (page) => {
  selectedPage.value = page
  isPageModalOpen.value = true
}
const closePageModal = () => {
  isPageModalOpen.value = false
  selectedPage.value = null
}

// toolbar for the external component
const toolbar = ref({
  dateRange: {
    startDate: new Date(new Date().setDate(new Date().getDate() - 365)),
    endDate: new Date(),
    option: 'Last 1 Year'
  }
})

// ====== FILTERS (same behavior style as sample) ======
const openFilter = ref(null)

const uiFilters = reactive({
  url: { mode: 'contains', text: '' },        // Page URL
  topKeyword: { mode: 'contains', text: '' }, // Top keyword
  position: { preset: null, segment: null, from: null, to: null },
  traffic: { range: null, from: null, to: null },
  impressions: { range: null, from: null, to: null },
  watchlisted: { value: null } // optional if present
})

const positionPresets = [
  { key: "top3", label: "Top 3" },
  { key: "top10", label: "Top 10" },
  { key: "top20", label: "Top 20" },
  { key: "top50", label: "Top 50" },
]
const positionSegments = [
  { key: "seg_1", label: "#1" },
  { key: "seg_2_3", label: "#2 - 3" },
  { key: "seg_4_10", label: "#4 - 10" },
  { key: "seg_11_20", label: "#11 - 20" },
  { key: "seg_21_50", label: "#21 - 50" },
  { key: "seg_51_100", label: "#51 - 100" },
]

const trafficRanges = [
  { key: "r_100001_plus", label: "100,001+", min: 100001, max: Infinity },
  { key: "r_10001_100000", label: "10,001 - 100,000", min: 10001, max: 100000 },
  { key: "r_1001_10000", label: "1,001 - 10,000", min: 1001, max: 10000 },
  { key: "r_101_1000", label: "101 - 1,000", min: 101, max: 1000 },
  { key: "r_11_100", label: "11 - 100", min: 11, max: 100 },
  { key: "r_1_10", label: "1 - 10", min: 1, max: 10 },
]

const impressionRanges = [
  { key: "i_1000001_plus", label: "1,000,001+", min: 1000001, max: Infinity },
  { key: "i_100001_1000000", label: "100,001 - 1,000,000", min: 100001, max: 1000000 },
  { key: "i_10001_100000", label: "10,001 - 100,000", min: 10001, max: 100000 },
  { key: "i_1001_10000", label: "1,001 - 10,000", min: 1001, max: 10000 },
  { key: "i_101_1000", label: "101 - 1,000", min: 101, max: 1000 },
  { key: "i_0_100", label: "0 - 100", min: 0, max: 100 },
]

// Helpers (filters)
function toggleFilter(key) { openFilter.value = openFilter.value === key ? null : key }
function applyAndClose() { pagesStore.setCurrentPage(1); openFilter.value = null }
function selectTrafficRange(key) { uiFilters.traffic.range = key; uiFilters.traffic.from = null; uiFilters.traffic.to = null }
function selectImpressionsRange(key) { uiFilters.impressions.range = key; uiFilters.impressions.from = null; uiFilters.impressions.to = null }
function selectPositionPreset(key) { uiFilters.position.preset = key; uiFilters.position.segment = null; uiFilters.position.from = null; uiFilters.position.to = null }
function selectPositionSegment(key) { uiFilters.position.segment = key; uiFilters.position.preset = null; uiFilters.position.from = null; uiFilters.position.to = null }

function inRange(value, min, max) {
  if (min != null && value < min) return false
  if (max != null && value > max) return false
  return true
}
function matchString(text, filter) {
  if (!filter.text) return true
  const t = String(text || '').toLowerCase()
  const q = String(filter.text || '').toLowerCase()
  switch (filter.mode) {
    case 'notcontains': return !t.includes(q)
    case 'starts': return t.startsWith(q)
    case 'ends': return t.endsWith(q)
    case 'contains':
    default: return t.includes(q)
  }
}
function matchBucket(value, bucket, from, to, ranges) {
  const v = Number(value) || 0
  if (bucket) {
    const found = (ranges || []).find(r => r.key === bucket)
    if (found) return inRange(v, found.min, found.max)
  }
  if (from != null || to != null) return inRange(v, from ?? -Infinity, to ?? Infinity)
  return true
}
function matchPosition(pos, f) {
  const p = Number(pos) || 0
  if (f.preset) {
    const map = { top3: [1, 3], top10: [1, 10], top20: [1, 20], top50: [1, 50] }
    const [a, b] = map[f.preset] || []
    if (a != null) return inRange(p, a, b)
  }
  if (f.segment) {
    const map = {
      seg_1: [1, 1], seg_2_3: [2, 3], seg_4_10: [4, 10],
      seg_11_20: [11, 20], seg_21_50: [21, 50], seg_51_100: [51, 100]
    }
    const [a, b] = map[f.segment] || []
    if (a != null) return inRange(p, a, b)
  }
  if (f.from != null || f.to != null) return inRange(p, f.from ?? -Infinity, f.to ?? Infinity)
  return true
}

// ====== FILTERED + PAGINATED derived data (IMPORTANT) ======
const filteredPages = computed(() => {
  return (pagesStore.pagesList || []).filter(row => {
    // URL text
    if (!matchString(row.page, uiFilters.url)) return false
    // Top keyword text
    if (!matchString(row.top_keyword?.query, uiFilters.topKeyword)) return false
    // Position
    if (!matchPosition(row.avg_position, uiFilters.position)) return false
    // Traffic
    if (!matchBucket(row.traffic, uiFilters.traffic.range, uiFilters.traffic.from, uiFilters.traffic.to, trafficRanges)) return false
    // Impressions
    if (!matchBucket(row.impressions, uiFilters.impressions.range, uiFilters.impressions.from, uiFilters.impressions.to, impressionRanges)) return false
    // Watchlisted (optional if present)
    if (uiFilters.watchlisted.value != null) {
      if (Boolean(row.isWatchlisted) !== uiFilters.watchlisted.value) return false
    }
    return true
  })
})

// Client-side pagination AFTER filtering
const uiPageSize = computed(() => pagesStore.uiPageSize || 10)
const uiTotalResults = computed(() => filteredPages.value.length)
const uiTotalPagesCount = computed(() => Math.max(1, Math.ceil(uiTotalResults.value / uiPageSize.value)))
const uiPaginatedPages = computed(() => {
  const start = (pagesStore.currentPage - 1) * uiPageSize.value
  return filteredPages.value.slice(start, start + uiPageSize.value)
})
const uiFromIndex = computed(() => uiTotalResults.value ? (pagesStore.currentPage - 1) * uiPageSize.value + 1 : 0)
const uiToIndex = computed(() => Math.min(pagesStore.currentPage * uiPageSize.value, uiTotalResults.value))

// Pagination controls (computed using **filtered** total)
const visiblePages = computed(() => {
  const pages = uiTotalPagesCount.value
  const out = []
  const maxVisible = 5
  let start = Math.max(1, pagesStore.currentPage - Math.floor(maxVisible / 2))
  let end = Math.min(pages, start + maxVisible - 1)
  if (end - start < maxVisible - 1) start = Math.max(1, end - maxVisible + 1)
  for (let i = start; i <= end; i++) out.push(i)
  return out
})

// Reset to page 1 when filters change
watch(uiFilters, () => {
  pagesStore.setCurrentPage(1)
}, { deep: true })

// ---------------------------------------------
// Helpers
// ---------------------------------------------
const getCountryCode = (country) => {
  const map = { US: 'usa', CA: 'can' }
  return map[country?.code] || 'usa'
}
const getCountryFromCode = (code) => {
  const map = { usa: 'US', can: 'CA' }
  const target = countries.find(c => c.code === map[code])
  return target || countries[0]
}

const formatDate = (date) => date.toISOString().split('T')[0]

const formatNumber = (value, decimals = 0) => {
  if (value == null) return '-'
  const num = parseFloat(value)
  if (Number.isNaN(num)) return '-'
  return num.toLocaleString('en-US', { minimumFractionDigits: decimals, maximumFractionDigits: decimals })
}

const formatPercentage = (value) => {
  if (value == null) return '-'
  const num = parseFloat(value)
  if (Number.isNaN(num)) return '-'
  return `${num.toFixed(2)}%`
}

const getPositionColorClass = (position) => {
  if (position <= 10) return 'bg-green-500'
  if (position <= 30) return 'bg-yellow-500'
  if (position <= 41) return 'bg-orange-500'
  return 'bg-red-500'
}

function getColorByPosition(position) {
  return pagesStore.getColorByPosition(position)
}

// Applied filter chips (for UX)
const appliedFilterChips = computed(() => {
  const chips = []
  if (uiFilters.url.text) {
    const label = modeLabel(uiFilters.url.mode)
    chips.push({ key: 'url', label: `Page URL: <b>${label}</b> “${escapeHtml(uiFilters.url.text)}”` })
  }
  if (uiFilters.topKeyword.text) {
    const label = modeLabel(uiFilters.topKeyword.mode)
    chips.push({ key: 'topKeyword', label: `Top Keyword: <b>${label}</b> “${escapeHtml(uiFilters.topKeyword.text)}”` })
  }
  // Position
  if (uiFilters.position.preset || uiFilters.position.segment || uiFilters.position.from != null || uiFilters.position.to != null) {
    let text = ''
    if (uiFilters.position.preset) {
      const map = { top3: 'Top 3', top10: 'Top 10', top20: 'Top 20', top50: 'Top 50' }
      text = map[uiFilters.position.preset] || ''
    } else if (uiFilters.position.segment) {
      const map = { seg_1: '#1', seg_2_3: '#2 - 3', seg_4_10: '#4 - 10', seg_11_20: '#11 - 20', seg_21_50: '#21 - 50', seg_51_100: '#51 - 100' }
      text = map[uiFilters.position.segment] || ''
    } else {
      const a = uiFilters.position.from ?? 'Min'
      const b = uiFilters.position.to ?? 'Max'
      text = `${a} - ${b}`
    }
    chips.push({ key: 'position', label: `Position: <b>${text}</b>` })
  }
  // Traffic
  if (uiFilters.traffic.range || uiFilters.traffic.from != null || uiFilters.traffic.to != null) {
    let text = ''
    if (uiFilters.traffic.range) {
      const r = trafficRanges.find(r => r.key === uiFilters.traffic.range)
      text = r ? `${formatShort(r.min)} - ${r.max === Infinity ? 'Max' : formatShort(r.max)}` : ''
    } else {
      text = `${formatShort(uiFilters.traffic.from ?? 'Min')} - ${formatShort(uiFilters.traffic.to ?? 'Max')}`
    }
    chips.push({ key: 'traffic', label: `Traffic: <b>${text}</b>` })
  }
  // Impressions
  if (uiFilters.impressions.range || uiFilters.impressions.from != null || uiFilters.impressions.to != null) {
    let text = ''
    if (uiFilters.impressions.range) {
      const r = impressionRanges.find(r => r.key === uiFilters.impressions.range)
      text = r ? `${formatShort(r.min)} - ${r.max === Infinity ? 'Max' : formatShort(r.max)}` : ''
    } else {
      text = `${formatShort(uiFilters.impressions.from ?? 'Min')} - ${formatShort(uiFilters.impressions.to ?? 'Max')}`
    }
    chips.push({ key: 'impressions', label: `Impressions: <b>${text}</b>` })
  }
  if (uiFilters.watchlisted.value != null) {
    chips.push({ key: 'watchlisted', label: `Watchlisted: <b>${uiFilters.watchlisted.value ? 'Yes' : 'No'}</b>` })
  }
  return chips
})
function modeLabel(m) {
  return ({ contains: 'Contains', notcontains: 'Doesn’t contain', starts: 'Starts with', ends: 'Ends with' }[m] || m)
}
function escapeHtml(s) {
  return String(s).replace(/[&<>"']/g, (m) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;" }[m]))
}
function formatShort(n) {
  if (n === 'Min' || n === 'Max') return n
  const v = Number(n)
  if (!isFinite(v)) return ''
  if (v >= 1_000_000) return (v / 1_000_000).toFixed(0) + 'M'
  if (v >= 1_000) return (v / 1_000).toFixed(0) + 'K'
  return String(v)
}
function clearFilterKey(key) {
  switch (key) {
    case 'url': uiFilters.url.mode = 'contains'; uiFilters.url.text = ''; break
    case 'topKeyword': uiFilters.topKeyword.mode = 'contains'; uiFilters.topKeyword.text = ''; break
    case 'position': uiFilters.position.preset = null; uiFilters.position.segment = null; uiFilters.position.from = null; uiFilters.position.to = null; break
    case 'traffic': uiFilters.traffic.range = null; uiFilters.traffic.from = null; uiFilters.traffic.to = null; break
    case 'impressions': uiFilters.impressions.range = null; uiFilters.impressions.from = null; uiFilters.impressions.to = null; break
    case 'watchlisted': uiFilters.watchlisted.value = null; break
  }
  pagesStore.setCurrentPage(1)
}
const clearFilters = () => {
  uiFilters.url.mode = 'contains'; uiFilters.url.text = ''
  uiFilters.topKeyword.mode = 'contains'; uiFilters.topKeyword.text = ''
  uiFilters.position.preset = null; uiFilters.position.segment = null; uiFilters.position.from = null; uiFilters.position.to = null
  uiFilters.traffic.range = null; uiFilters.traffic.from = null; uiFilters.traffic.to = null
  uiFilters.impressions.range = null; uiFilters.impressions.from = null; uiFilters.impressions.to = null
  uiFilters.watchlisted.value = null
  pagesStore.setCurrentPage(1)
}

// ---------------------------------------------
// Date picker logic
// ---------------------------------------------
const toggleCountryDropdown = () => { isCountryDropdownOpen.value = !isCountryDropdownOpen.value }
const toggleDatePicker = () => { isDatePickerOpen.value = !isDatePickerOpen.value }

const selectCountry = (country) => {
  selectedCountry.value = country
  pagesStore.setCurrentPage(1)
  gscAccessError.value = ''
  fetchPagesData()
  isCountryDropdownOpen.value = false
}

const selectDateOption = (option) => {
  if (option.label === 'Custom Range') {
    selectedDateOption.value = 'Custom Range'
    return
  }
  selectedDateOption.value = option.label
  const endDate = new Date()
  const startDate = new Date()
  startDate.setDate(startDate.getDate() - option.days)
  toolbar.value.dateRange.startDate = startDate
  toolbar.value.dateRange.endDate = endDate
  toolbar.value.dateRange.option = option.label
  isDatePickerOpen.value = false
  pagesStore.setCurrentPage(1)
  gscAccessError.value = ''
  fetchPagesData()
}

const isSelectedDateOption = (option) => selectedDateOption.value === option.label

const formatDateRange = () => {
  if (selectedDateOption.value === 'Custom Range' && customStartDate.value && customEndDate.value) {
    return `${customStartDate.value} - ${customEndDate.value}`
  }
  return selectedDateOption.value
}

const applyCustomDateRange = () => {
  if (customStartDate.value && customEndDate.value) {
    toolbar.value.dateRange.startDate = new Date(customStartDate.value)
    toolbar.value.dateRange.endDate = new Date(customEndDate.value)
    toolbar.value.dateRange.option = 'Custom Range'
    isDatePickerOpen.value = false
    pagesStore.setCurrentPage(1)
    fetchPagesData()
  }
}
const cancelDatePicker = () => { isDatePickerOpen.value = false }

const handleCountryClickOutside = (event) => {
  if (isCountryDropdownOpen.value && !event.target.closest('.country-selector-container')) {
    isCountryDropdownOpen.value = false
  }
}
const handleDateClickOutside = (event) => {
  if (isDatePickerOpen.value && !event.target.closest('.date-picker-container')) {
    isDatePickerOpen.value = false
  }
}
const handleFilterClickOutside = (event) => {
  if (openFilter.value && !event.target.closest('.filter-dropdown')) {
    openFilter.value = null
  }
}

// ---------------------------------------------
// API fetch using store + cache
// ---------------------------------------------
const fetchPagesData = async () => {
  pagesStore.setError(null)
  pagesStore.setLoading(true)
  gscAccessError.value = ''

  const payload = {
    site_url: SITE_URL,
    start_date: formatDate(toolbar.value.dateRange.startDate),
    end_date: formatDate(toolbar.value.dateRange.endDate),
    include_keywords: true,
    country: getCountryCode(selectedCountry.value),
    limit: pagesStore.limit,
    page: pagesStore.currentPage
  }
  pagesStore.setLastFetchParams(payload)

  try {
    const sitesResponse = await fetch('/api/gsc/sites', {
      method: 'GET',
      headers: {
        'Authorization': `Bearer ${authStore.token}`,
        'Content-Type': 'application/json'
      }
    });

    const sitesData = await sitesResponse.json();

    if (!sitesData.success) {
      gscAccessError.value = 'Failed to verify Google Search Console access. Please try again.';
      pagesStore.setLoading(false);
      return;
    }

    const userProjectUrl = authStore.user.project_url;

    const hasAccess = Array.isArray(sitesData?.sites) && sitesData.sites.some((site) => {
      return norm(site.url) === norm(userProjectUrl) || hostOf(site.url) === hostOf(userProjectUrl);
    });


    if (!hasAccess) {
      gscAccessError.value = 'You do not have access to this site in Google Search Console. Please ensure the site is verified and you have the necessary permissions.';
      pagesStore.setLoading(false);
      return;
    }

    const token = localStorage.getItem('token')
    const headers = { 'Content-Type': 'application/json' }
    if (token) headers['Authorization'] = `Bearer ${token}`

    const res = await fetch('/api/gsc/pages-metrics', {
      method: 'POST',
      headers,
      body: JSON.stringify(payload)
    })

    const data = await res.json()

    if (!data.success) {
      if (data.error?.message === "Not authenticated") {
        throw new Error("GSC not connected")
      }
      throw new Error(data.error?.message || data.message || 'We couldn’t refresh the trend right now. Please try again in a few minutes')
    }

    if (!data.success) throw new Error(data.message || 'We couldn’t refresh the trend right now. Please try again in a few minutes')

    const total = data.metadata?.total_pages || data.pages?.length || 0
    pagesStore.setPagesData(data.pages || [], {
      totalPages: total,
      totalPagesCount: Math.ceil(total / pagesStore.limit)
    })

    if (showChart.value && pagesStore.chartDataList.length) {
      await nextTick()
      createChart()
    }
  } catch (err) {
    if (!gscAccessError.value) {
      pagesStore.setError(err?.message || 'We couldn’t refresh the trend right now. Please try again in a few minutes')
    }
  } finally {
    pagesStore.setLoading(false)
  }
}


const viewPageDetails = async (page) => {

  if (!page) return;

  const topKeyword = page.top_keyword?.query;
  if (!topKeyword) {
    alert("No keyword data available for this page");
    return;
  }

  selectedPageForDetail.value = page;
  selectedPageDetail.value = null;
  detailError.value = "";
  isPageDetailModalOpen.value = true;
  isDetailLoading.value = true;

  try {
    const storedParams = pagesStore.lastFetchParams || {
      site_url: SITE_URL,
      start_date: formatDate(toolbar.value.dateRange.startDate),
      end_date: formatDate(toolbar.value.dateRange.endDate),
      country: getCountryCode(selectedCountry.value),
    };

    const payload = {
      keyword: topKeyword,
      site_url: storedParams.site_url,
      country: storedParams.country,
      start_date: storedParams.start_date,
      end_date: storedParams.end_date,
    };

    const token = localStorage.getItem("token");
    const headers = { 'Content-Type': 'application/json' };
    if (token) headers['Authorization'] = `Bearer ${token}`;

    const res = await fetch('/api/gsc/keyword-detail', {
      method: 'POST',
      headers,
      body: JSON.stringify(payload)
    });

    if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
    const data = await res.json();

    // Normalize the API response
    const apiData = data?.data ?? data;
    selectedPageDetail.value = normalizePageDetail(apiData, topKeyword);
  } catch (e) {
    detailError.value = e?.message || "We couldn’t refresh the trend right now. Please try again in a few minutes";
  } finally {
    isDetailLoading.value = false;
  }
};

function normalizePageDetail(api, keyword) {
  if (!api) return null;

  const historical = Array.isArray(api.historical_data) ? api.historical_data : [];
  const history = historical.map(d => ({
    date: d.date,
    clicks: Number(d.clicks) || 0,
    impressions: Number(d.impressions) || 0,
    ctr: Number(d.ctr) || 0,
    position: Number(d.position) || 0,
  }));

  const labels = history.map(h =>
    new Date(h.date).toLocaleDateString("en-US", { month: "short", day: "numeric" })
  );

  return {
    keyword: keyword || api.keyword || "",
    country: api.country || "",
    dateRange: api.date_range || null,
    history,
    series: {
      labels,
      clicks: history.map(h => h.clicks),
      impressions: history.map(h => h.impressions),
      ctr: history.map(h => h.ctr),
      position: history.map(h => h.position),
    },
    summary: {
      totalClicks: Number(api?.summary?.total_clicks) ||
        history.reduce((s, h) => s + h.clicks, 0),
      totalImpressions: Number(api?.summary?.total_impressions) ||
        history.reduce((s, h) => s + h.impressions, 0),
      avgCtr: api?.summary?.avg_ctr != null
        ? Number(api.summary.avg_ctr)
        : (history.length ? history.reduce((s, h) => s + h.ctr, 0) / history.length : 0),
      avgPosition: api?.summary?.avg_position != null
        ? Number(api.summary.avg_position)
        : (history.length ? history.reduce((s, h) => s + h.position, 0) / history.length : 0),
    },
    currentMetrics: api.current_metrics || null,
    serp: Array.isArray(api.serp_overview) ? api.serp_overview : [],
  };
}

const closePageDetailModal = () => {
  isPageDetailModalOpen.value = false;
  selectedPageForDetail.value = null;
  selectedPageDetail.value = null;
  detailError.value = "";
};



// ---------------------------------------------
// Chart
// ---------------------------------------------
const chartCanvas = ref(null)
const showChart = ref(true)
const yAxis = ref('keywordImpressions')
const xAxis = ref('impressions')
let chartInstance = null

function getAxisLabel(axis) {
  const labels = {
    position: 'Average Position',
    impressions: 'Total Impressions',
    clicks: 'Total Clicks',
    ctr: 'CTR (%)',
    keywordImpressions: 'Top Keyword Impressions'
  }
  return labels[axis] || axis
}

function createChart() {
  if (!chartCanvas.value || !pagesStore.chartDataList.length) return

  const ctx = chartCanvas.value.getContext('2d')
  if (chartInstance) chartInstance.destroy()

  const pts = pagesStore.chartDataList.map(item => ({
    x: item[xAxis.value],
    y: item[yAxis.value],
    backgroundColor: getColorByPosition(item.position),
    borderColor: getColorByPosition(item.position),
    pointRadius: 6,
    pointHoverRadius: 8,
    item
  }))

  chartInstance = new Chart(ctx, {
    type: 'scatter',
    data: {
      datasets: [{
        data: pts,
        backgroundColor: pts.map(d => d.backgroundColor),
        borderColor: pts.map(d => d.borderColor),
        pointRadius: pts.map(d => d.pointRadius),
        pointHoverRadius: pts.map(d => d.pointHoverRadius),
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#1F2937',
          titleColor: '#F9FAFB',
          bodyColor: '#F9FAFB',
          borderColor: '#374151',
          borderWidth: 1,
          callbacks: {
            title: (ctx) => ctx[0].raw.item.url || `Page ${ctx[0].dataIndex + 1}`,
            label: (ctx) => {
              const it = ctx.raw.item
              return [
                `Position: ${it.position}`,
                `Impressions: ${it.impressions?.toLocaleString?.() ?? it.impressions}`,
                `Clicks: ${it.clicks}`,
                `CTR: ${it.ctr}%`,
                `Top Keyword: ${it.keyword}`,
                `Keyword Impressions: ${it.keywordImpressions}`,
                `Quality: ${it.category}`
              ]
            }
          }
        }
      },
      scales: {
        x: {
          type: (xAxis.value === 'impressions' || xAxis.value === 'keywordImpressions') ? 'logarithmic' : 'linear',
          position: 'bottom',
          title: { display: true, text: getAxisLabel(xAxis.value), color: '#9CA3AF', font: { size: 12 } },
          ticks: {
            color: '#6B7280',
            font: { size: 11 },
            callback: (value) => (value >= 1000 ? (value / 1000) + 'K' : value)
          },
          grid: { color: '#374151', borderColor: '#4B5563' }
        },
        y: {
          type: (yAxis.value === 'impressions' || yAxis.value === 'keywordImpressions') ? 'logarithmic' : 'linear',
          title: { display: true, text: getAxisLabel(yAxis.value), color: '#9CA3AF', font: { size: 12 } },
          ticks: {
            color: '#6B7280',
            font: { size: 11 },
            callback: (value) => (value >= 1000 ? (value / 1000) + 'K' : value)
          },
          grid: { color: '#374151', borderColor: '#4B5563' }
        }
      },
      interaction: { intersect: false, mode: 'nearest' }
    }
  })
}

function updateChart() {
  if (pagesStore.chartDataList.length) createChart()
}
function toggleChart() { showChart.value = !showChart.value }

// ---------------------------------------------
// Lifecycle
// ---------------------------------------------
onMounted(async () => {
  document.addEventListener('click', handleCountryClickOutside)
  document.addEventListener('click', handleDateClickOutside)
  document.addEventListener('click', handleFilterClickOutside)

  // Try cache first for instant paint
  const hadCache = pagesStore.loadFromCache()
  if (hadCache && pagesStore.lastFetchParams) {
    // restore filters from cache
    selectedCountry.value = getCountryFromCode(pagesStore.lastFetchParams.country)
    const s = new Date(pagesStore.lastFetchParams.start_date)
    const e = new Date(pagesStore.lastFetchParams.end_date)
    toolbar.value.dateRange.startDate = s
    toolbar.value.dateRange.endDate = e
    selectedDateOption.value = 'Custom Range'
    customStartDate.value = formatDate(s)
    customEndDate.value = formatDate(e)

    // show chart from cache
    await nextTick()
    if (showChart.value && pagesStore.chartDataList.length) createChart()
  } else {
    if (authStore.user?.gsc_connected) {
      await fetchPagesData()
    } else {
      console.log("GSC not connected, skipping fetchPagesData.")
    }
  }


  // after fresh data, ensure chart sync
  if (showChart.value && pagesStore.chartDataList.length) {
    await nextTick()
    createChart()
  }
})

onUnmounted(() => { if (chartInstance) chartInstance.destroy() })
onBeforeUnmount(() => {
  document.removeEventListener('click', handleCountryClickOutside)
  document.removeEventListener('click', handleDateClickOutside)
  document.removeEventListener('click', handleFilterClickOutside)
})

// Watch chart data to redraw
watch(() => pagesStore.chartDataList, (newData) => {
  if (showChart.value && newData.length) {
    nextTick().then(createChart)
  }
}, { deep: true })

watch(showChart, (on) => {
  if (on && pagesStore.chartDataList.length) nextTick().then(createChart)
})

const refreshPages = async () => {
  if (!authStore.user?.gsc_connected) {
    console.log("GSC not connected, skipping refreshActiveTab API calls.");
    return;
  }

  if (pagesStore.isLoading) return;
  gscAccessError.value = '';
  await fetchPagesData();
};

// ---------------------------------------------
// Pagination handlers (now use filtered totals)
// ---------------------------------------------
const nextPage = () => {
  if (pagesStore.currentPage < uiTotalPagesCount.value) {
    pagesStore.setCurrentPage(pagesStore.currentPage + 1);
  }
};
const previousPage = () => {
  if (pagesStore.currentPage > 1) {
    pagesStore.setCurrentPage(pagesStore.currentPage - 1);
  }
};
const goToPage = (page) => {
  const p = Math.max(1, Math.min(page, uiTotalPagesCount.value))
  pagesStore.setCurrentPage(p);
};

const skeletonRowCount = 6

</script>

<style scoped>
.country-selector-container {
  z-index: 10;
}

/* Shimmer skeleton */
.shimmer {
  position: relative;
  overflow: hidden;
  background: #e5e7eb;
  /* gray-200 */
}

.shimmer::after {
  content: "";
  position: absolute;
  inset: 0;
  transform: translateX(-100%);
  background: linear-gradient(90deg,
      rgba(229, 231, 235, 0) 0%,
      rgba(255, 255, 255, 0.9) 50%,
      rgba(229, 231, 235, 0) 100%);
  animation: shimmer-move 1.2s infinite;
}

/* keep native picker; hide default icon so our SVG shows */
.date-input::-webkit-calendar-picker-indicator {
  opacity: 0;
  /* still clickable */
  cursor: pointer;
}

/* preserve dark look across browsers */
.date-input {
  color-scheme: dark;
}


@keyframes shimmer-move {
  100% {
    transform: translateX(100%);
  }
}
</style>

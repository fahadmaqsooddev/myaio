<template>
  <div class="min-h-screen bg-[#0B0B1F] flex flex-col">
    <div class="px-4 lg:px-10">
      <div v-if="siteGateError"
        class="p-4 mb-4 bg-red-900/20 border border-red-500/30 rounded-lg flex  items-center gap-3">
        <svg class="w-5 h-5 text-red-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd"
            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 101.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
            clip-rule="evenodd" />
        </svg>
        <span class="text-red-300 text-sm flex-1">{{ siteGateError }}</span>
      </div>
    </div>
    <!-- Tabs -->
    <div class="px-10 pb-3">
      <TabsSwitch v-model:activeTab="activeTab" :tabs="allTabs"
        button-class="py-2 px-4 text-base text-white font-medium border-b-2"
        active-class="text-white font-semibold border-b-2 border-white"
        inactive-class="'text-white hover:text-gray-300 border-transparent" />
    </div>

    <!-- Country + Date controls -->
    <div class="px-10 bg-[#0B0B1F] grid grid-cols-1 sm:grid-cols-2 xl:flex xl:items-center xl:justify-between gap-6 mt-2">
      <div class="flex items-center gap-4">
        <!-- Country selector -->
        <div class="relative w-[200px] min-w-[200px] country-selector-container">
          <button @click="toggleCountryDropdown"
            class="flex items-center justify-between w-full px-4 py-2 bg-[#131327] text-white border-1 border-[#2A2A3E] rounded-lg cursor-pointer transition-colors"
            :class="{ 'ring-2 ring-purple-500 ring-opacity-50': isCountryDropdownOpen }">
            <div class="flex items-center gap-3">
              <img :src="`https://flagcdn.com/24x18/${selectedCountry.flag}.png`" :alt="selectedCountry.name + ' flag'"
                width="24" height="18" class="rounded-sm" />
              <span class="text-sm font-medium">{{ selectedCountry.name }}</span>
            </div>
            <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': isCountryDropdownOpen }"
              fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>

          <div v-if="isCountryDropdownOpen"
            class="absolute top-full left-0 right-0 mt-1 bg-[#131327] border-1 border-[#2A2A3E] rounded-lg shadow-lg z-50 overflow-hidden">
            <div v-for="country in countries" :key="country.code" @click="selectCountry(country)"
              class="flex items-center gap-3 px-4 py-3 cursor-pointer transition-colors hover:bg-[#0B0B1F]"
              :class="{ '': selectedCountry.code === country.code }">
              <img :src="`https://flagcdn.com/24x18/${country.flag}.png`" :alt="country.name + ' flag'" width="24"
                height="18" class="rounded-sm" />
              <span class="text-sm font-medium text-white">{{ country.name }}</span>
              <svg v-if="selectedCountry.code === country.code" class="w-4 h-4 ml-auto text-purple-600" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
            </div>
          </div>
        </div>

        <!-- Date range picker -->
        <div class="relative date-picker-container">
          <button @click="toggleDatePicker"
            class="flex items-center gap-2 px-4 py-2 bg-[#131327] text-white border-1 border-[#2A2A3E]  rounded-lg ">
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

          <div v-if="isDatePickerOpen"
            class="absolute top-full right-0 mt-2 w-80 bg-[#16162A] rounded-lg shadow-lg border-1 border-[#2A2A3E] z-50">
            <div class="py-2">
              <div class="space-y-2 mb-4">
                <button v-for="option in dateOptions" :key="option.label" @click="selectDateOption(option)"
                  class="block w-full text-left px-4 py-3 text-sm text-white rounded hover:bg-[#0B0B1F]"
                  :class="{ '': isSelectedDateOption(option) }">
                  {{ option.label }}
                </button>
              </div>

              <div v-if="selectedDateOption === 'Custom Range'" class="border-t border-[#2A2A3E] p-4">
                <div class="grid grid-cols-1 gap-3 mb-4">
                  <!-- Start date -->
                  <div class="relative">
                    <label class="block text-sm font-medium text-white mb-1">Start date</label>
                    <input type="date" v-model="customStartDate"
                      class="date-input w-full pr-10 px-3 py-2 border-1 border-[#242438] bg-[#16162A] rounded text-sm outline-none text-white" />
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
                    <label class="block text-sm font-medium text-white mb-1">End date</label>
                    <input type="date" v-model="customEndDate"
                      class="date-input w-full pr-10 px-3 py-2 border-1 border-[#242438] bg-[#16162A] rounded text-sm outline-none text-white" />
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
                    class="flex-1 bg-[#2B82F7] text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                    Apply</button>
                  <button @click="cancelDatePicker"
                    class="flex-1 bg-gray-200 text-gray-800 px-4 py-2 rounded text-sm hover:bg-gray-300">Cancel</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Refresh button (hides while loading) -->
      <div class="flex items-center justify-end xl:ml-auto">
        <button v-if="!(isLoadingDistribution || isLoadingMovements || isLoadingKeywords || isLoadingMovementDetails)"
          @click="refreshActiveTab"
          class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border-1 border-[#2B82F766] bg-[#16162A]">
          <svg class="w-4 h-4" fill="white" stroke="white" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 4v6h6M20 20v-6h-6M20 9a7 7 0 00-12-4M4 15a7 7 0 0012 4" />
          </svg>
          <span class="text-sm text-white font-medium">Refresh data</span>
        </button>

        <!-- Loader shown while updating -->
        <div v-else class="flex items-center gap-2 px-3 py-2 bg-blue-500/20 border border-blue-500/30 rounded-lg">
          <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-400"></div>
          <span class="text-white text-sm font-medium">Updating data...</span>
        </div>
      </div>
    </div>

    <!-- Organic Keywords Tab Content -->
    <div v-show="activeTab === 'organic'" class="mt-4">
      <!-- Stats Bar -->
      <div class="px-4 md:px-8 lg:px-10 bg-[#0B0B1F]">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center w-full max-w-3xl mx-auto">
          <!-- Organic Keywords -->
          <div
            class="rounded-[16px] py-4 px-6 flex items-center justify-center flex-col gap-4 text-center bg-[#131327]">
            <div class="text-[12px] text-white font-medium tracking-wide">ORGANIC KEYWORDS</div>
            <div class="text-white text-2xl font-semibold leading-none">
              <template v-if="isLoadingKeywords">
                <span class="inline-flex items-center justify-center">
                  <span
                    class="animate-spin inline-block h-5 w-5 rounded-full border-2 border-white/30 border-t-transparent"></span>
                </span>
              </template>
              <template v-else>
                {{ keywordStats?.total ?? '0' }}
              </template>
            </div>
          </div>

          <!-- Keywords in Top 3 -->
          <div
            class="rounded-[16px] py-4 px-6 flex items-center justify-center flex-col gap-4 text-center bg-[#131327]">
            <div class="text-[12px] text-white font-medium tracking-wide">KEYWORDS IN TOP 3</div>
            <div class="text-white text-2xl font-semibold leading-none">
              <template v-if="isLoadingKeywords">
                <span class="inline-flex items-center justify-center">
                  <span
                    class="animate-spin inline-block h-5 w-5 rounded-full border-2 border-white/30 border-t-transparent"></span>
                </span>
              </template>
              <template v-else>
                {{ keywordStats?.top3 ?? '0' }}
              </template>
            </div>
          </div>

          <!-- Traffic (Clicks) -->
          <!-- <div class="rounded-[16px] p-4 flex items-center justify-center flex-col gap-2 text-center bg-[#131327]">
            <div class="text-[12px] text-white/70 font-medium tracking-wide">TRAFFIC (CLICKS)</div>
            <div class="text-white text-2xl font-semibold leading-none">
              <template v-if="isLoadingKeywords">
                <span class="inline-flex items-center justify-center">
                  <span
                    class="animate-spin inline-block h-5 w-5 rounded-full border-2 border-white/30 border-t-transparent"></span>
                </span>
              </template>
              <template v-else>
                {{ keywordStats?.traffic == null ? '--' : keywordStats.traffic.toLocaleString() }}
              </template>
            </div>
          </div> -->
        </div>
      </div>


      <!-- Chart Section with Tabs -->
      <div class="px-10 py-6 bg-[#0B0B1F]">
        <div class="bg-[#131327] rounded-[16px] p-4 lg:p-8 relative">
          <div class="flex gap-6 mb-6">
            <button @click="chartTab = 'position'" :class="[
              'pb-2 text-[14px] font-medium transition-colors border-b-2',
              chartTab === 'position' ? 'text-white border-blue-500' : 'text-white border-transparent hover:text-gray-300'
            ]">
              Keyword Position History
            </button>
            <button @click="chartTab = 'numbers'" :class="[
              'pb-2 text-[14px] font-medium transition-colors border-b-2',
              chartTab === 'numbers' ? 'text-white border-blue-500' : 'text-white border-transparent hover:text-gray-300'
            ]">
              Number of Keywords
            </button>
          </div>

          <!-- Position History Tab -->
          <div v-if="chartTab === 'position'">
            <div class="overflow-x-auto">
              <div class="min-w-[500px] md:min-w-0 flex flex-col lg:flex-row gap-6">
                <div class="flex-1 relative" style="height: 400px; min-width: 350px;" :aria-busy="isLoadingDistribution"
                  :aria-live="isLoadingDistribution ? 'polite' : 'off'">
                  <canvas ref="mainChart" class="w-full h-full"></canvas>

                  <!-- Overlay: loading -->
                  <div v-if="isLoadingDistribution"
                    class="absolute inset-0 z-10 grid place-items-center bg-black/40 backdrop-blur-sm">
                    <div class="flex flex-col items-center gap-3 text-white">
                      <div class="h-10 w-10 rounded-full border-4 border-white/20 border-t-white animate-spin"></div>
                      <div class="text-xs opacity-90">Loading chart…</div>
                    </div>
                  </div>

                  <!-- Overlay: error -->
                  <div v-else-if="distributionError"
                    class="absolute inset-0 z-10 grid place-items-center bg-black/40 backdrop-blur-sm">
                    <div class="rounded-lg bg-[#1F2125] border border-gray-700 p-4 text-center text-gray-200 max-w-sm">
                      <div class="text-sm font-semibold mb-1">Failed to load distribution</div>
                      <div class="text-xs text-white mb-3">{{ distributionError }}</div>
                      <button @click="retryKPH"
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-gray-600 bg-[#2A2D31] text-white hover:bg-[#3A3D41]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v6h6M20 20v-6h-6M20 9a7 7 0 00-12-4M4 15a7 7 0 0012 4" />
                        </svg>
                        Try again
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Number of Keywords Tab -->
          <div v-if="chartTab === 'numbers'">
            <div class="overflow-x-auto">
              <div class="min-w-[500px] md:min-w-0 flex flex-col lg:flex-row gap-6">
                <div class="flex-1 relative" style="height: 400px; min-width: 350px;" :aria-busy="isLoadingDistribution"
                  :aria-live="isLoadingDistribution ? 'polite' : 'off'">
                  <canvas ref="numberChart" class="w-full h-full"></canvas>

                  <!-- Overlay: loading -->
                  <div v-if="isLoadingDistribution"
                    class="absolute inset-0 z-10 grid place-items-center bg-white/10 backdrop-blur-[2px]">
                    <div class="flex flex-col items-center gap-3 text-white">
                      <div
                        class="animate-spin inline-block h-10 w-10 rounded-full border-2 border-zinc-500/50 border-t-transparent">
                      </div>
                      <div class="text-xs opacity-90">Loading chart…</div>
                    </div>
                  </div>

                  <!-- Overlay: error -->
                  <div v-else-if="distributionError"
                    class="absolute inset-0 z-10 grid place-items-center bg-black/40 backdrop-blur-sm">
                    <div class="rounded-lg bg-[#1F2125] border border-gray-700 p-4 text-center text-gray-200 max-w-sm">
                      <div class="text-sm font-semibold mb-1">Failed to load distribution</div>
                      <div class="text-xs text-white mb-3">{{ distributionError }}</div>
                      <button @click="retryKPH"
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-gray-600 bg-[#2A2D31] text-white hover:bg-[#3A3D41]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v6h6M20 20v-6h-6M20 9a7 7 0 00-12-4M4 15a7 7 0 0012 4" />
                        </svg>
                        Try again
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Filters Row (Organic) -->
      <div class="bg-[#0B0B1F] px-10 pb-2">
        <div class="flex flex-wrap gap-3 items-center filter-bar-container mb-2">
          <!-- Keyword -->
          <div class="relative filter-dropdown">
            <button @click="toggleFilter('keyword')"
              class="bg-[#0B0D21] border-1 border-[#242438] rounded-[10px] px-3 py-2 text-sm flex items-center gap-2 min-w-[140px] text-white hover:bg-white/5 transition">
              <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
              <span class="text-white/90">Keyword</span>
              <svg class="w-4 h-4 ml-1 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div v-if="openFilter === 'keyword'"
              class="absolute z-50 mt-2 w-72 bg-[#10122A] rounded-[10px] shadow-xl border-1 border-[#242438]  p-3">
              <div class="space-y-2 text-xs text-white/90">
                <label class="flex items-center gap-2 p-2 rounded hover:bg-white/5">
                  <input type="radio" value="contains" v-model="uiFilters.keyword.mode" class="accent-[#B69CD2]" />
                  <span>Contains</span>
                </label>
                <label class="flex items-center gap-2 p-2 rounded hover:bg-white/5">
                  <input type="radio" value="notcontains" v-model="uiFilters.keyword.mode" class="accent-[#B69CD2]" />
                  <span>Doesn’t contain</span>
                </label>
                <label class="flex items-center gap-2 p-2 rounded hover:bg-white/5">
                  <input type="radio" value="starts" v-model="uiFilters.keyword.mode" class="accent-[#B69CD2]" />
                  <span>Starts With</span>
                </label>
                <label class="flex items-center gap-2 p-2 rounded hover:bg-white/5">
                  <input type="radio" value="ends" v-model="uiFilters.keyword.mode" class="accent-[#B69CD2]" />
                  <span>Ends With</span>
                </label>

                <input v-model="uiFilters.keyword.text" type="text" placeholder="Type keyword…"
                  class="w-full mt-1 px-3 py-2 rounded-lg text-xs bg-[#0B0D21] border-1 border-[#242438]  text-white placeholder:text-white/30 focus:outline-none focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />

                <button @click="applyAndClose()"
                  class="w-full mt-2 bg-[#2B82F7] hover:bg-blue-700 text-white font-medium rounded-lg py-2 text-xs transition">
                  Apply Filter
                </button>
              </div>
            </div>
          </div>

          <!-- Position -->
          <div class="relative filter-dropdown">
            <button @click="toggleFilter('position')"
              class="bg-[#0B0D21] border-1 border-[#242438]  rounded-[10px] px-3 py-2 text-sm min-w-[120px] flex items-center gap-2 text-white hover:bg-white/5 transition">
              <span class="text-white/90">Position</span>
              <svg class="w-4 h-4 ml-1 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div v-if="openFilter === 'position'"
              class="absolute z-50 mt-2 w-72 bg-[#10122A] rounded-[10px] shadow-xl border-1 border-[#242438]  p-3">
              <div class="space-y-1 text-xs text-white/90">
                <button v-for="p in positionPresets" :key="p.key" @click="selectPositionPreset(p.key)"
                  class="w-full text-left px-3 py-2 rounded-lg hover:bg-white/5">
                  {{ p.label }}
                </button>
              </div>

              <div class="my-2 border-t border-white/10"></div>

              <div class="space-y-1 text-xs text-white/90">
                <button v-for="s in positionSegments" :key="s.key" @click="selectPositionSegment(s.key)"
                  class="w-full text-left px-3 py-2 rounded-lg hover:bg-white/5">
                  {{ s.label }}
                </button>
              </div>

              <div class="my-2 border-t border-white/10"></div>

              <div class="text-xs font-medium text-white/70 mb-1">Custom range</div>
              <div class="grid grid-cols-2 gap-2">
                <input type="number" v-model.number="uiFilters.position.from" placeholder="From"
                  class="px-2 py-1.5 rounded-lg text-xs bg-[#0B0D21] border-1 border-[#242438]  text-white placeholder:text-white/30 focus:outline-none focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />
                <input type="number" v-model.number="uiFilters.position.to" placeholder="To"
                  class="px-2 py-1.5 rounded-lg text-xs bg-[#0B0D21] border-1 border-[#242438]  text-white placeholder:text-white/30 focus:outline-none focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />
              </div>

              <button @click="applyAndClose()"
                class="w-full mt-3 bg-[#2B82F7] hover:bg-blue-700 text-white font-medium rounded-lg py-2 text-xs transition">
                Apply Filter
              </button>
            </div>
          </div>

          <!-- Traffic -->
          <div class="relative filter-dropdown">
            <button @click="toggleFilter('traffic')"
              class="bg-[#0B0D21] border-1 border-[#242438]  rounded-[10px] px-3 py-2 text-sm min-w-[120px] flex items-center gap-2 text-white hover:bg-white/5 transition">
              <span class="text-white/90">Traffic</span>
              <svg class="w-4 h-4 ml-1 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div v-if="openFilter === 'traffic'"
              class="absolute z-50 mt-2 w-72 bg-[#10122A] rounded-[10px] shadow-xl border-1 border-[#242438]  p-3">
              <div class="space-y-1 text-xs text-white/90">
                <button v-for="r in trafficRanges" :key="r.key" @click="selectTrafficRange(r.key)"
                  class="w-full text-left px-3 py-2 rounded-lg hover:bg-white/5">
                  {{ r.label }}
                </button>
              </div>

              <div class="my-2 border-t border-white/10"></div>

              <div class="text-xs font-medium text-white/70 mb-1">Custom range</div>
              <div class="grid grid-cols-2 gap-2">
                <input type="number" v-model.number="uiFilters.traffic.from" placeholder="From"
                  class="px-2 py-1.5 rounded-lg text-xs bg-[#0B0D21] border-1 border-[#242438]  text-white placeholder:text-white/30 focus:outline-none focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />
                <input type="number" v-model.number="uiFilters.traffic.to" placeholder="To"
                  class="px-2 py-1.5 rounded-lg text-xs bg-[#0B0D21] border-1 border-[#242438]  text-white placeholder:text-white/30 focus:outline-none focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />
              </div>

              <button @click="applyAndClose()"
                class="w-full mt-3 bg-[#2B82F7] hover:bg-blue-700 text-white font-medium rounded-lg py-2 text-xs transition">
                Apply Filter
              </button>
            </div>
          </div>

          <!-- Impressions -->
          <div class="relative filter-dropdown">
            <button @click="toggleFilter('impressions')"
              class="bg-[#0B0D21] border-1 border-[#242438]  rounded-[10px] px-3 py-2 text-sm min-w-[140px] flex items-center gap-2 text-white hover:bg-white/5 transition">
              <span class="text-white/90">Impressions</span>
              <svg class="w-4 h-4 ml-1 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div v-if="openFilter === 'impressions'"
              class="absolute z-50 mt-2 w-72 bg-[#10122A] rounded-[10px] shadow-xl border-1 border-[#242438]  p-3">
              <div class="space-y-1 text-xs text-white/90">
                <button v-for="r in impressionRanges" :key="r.key" @click="selectImpressionsRange(r.key)"
                  class="w-full text-left px-3 py-2 rounded-lg hover:bg-white/5">
                  {{ r.label }}
                </button>
              </div>

              <div class="my-2 border-t border-white/10"></div>

              <div class="text-xs font-medium text-white/70 mb-1">Custom range</div>
              <div class="grid grid-cols-2 gap-2">
                <input type="number" v-model.number="uiFilters.impressions.from" placeholder="From"
                  class="px-2 py-1.5 rounded-lg text-xs bg-[#0B0D21] border-1 border-[#242438]  text-white placeholder:text-white/30 focus:outline-none focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />
                <input type="number" v-model.number="uiFilters.impressions.to" placeholder="To"
                  class="px-2 py-1.5 rounded-lg text-xs bg-[#0B0D21] border-1 border-[#242438]  text-white placeholder:text-white/30 focus:outline-none focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />
              </div>

              <button @click="applyAndClose()"
                class="w-full mt-3 bg-[#2B82F7] hover:bg-blue-700 text-white font-medium rounded-lg py-2 text-xs transition">
                Apply Filter
              </button>
            </div>
          </div>

          <!-- CPC -->
          <div class="relative filter-dropdown">
            <button @click="toggleFilter('cpc')"
              class="bg-[#0B0D21] border-1 border-[#242438]  rounded-[10px] px-3 py-2 text-sm min-w-[100px] flex items-center gap-2 text-white hover:bg-white/5 transition">
              <span class="text-white/90">CPC</span>
              <svg class="w-4 h-4 ml-1 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div v-if="openFilter === 'cpc'"
              class="absolute z-50 mt-2 w-72 bg-[#10122A] rounded-[10px] shadow-xl border-1 border-[#242438]  p-3">
              <div class="text-xs font-medium text-white/70 mb-1">Custom range</div>
              <div class="grid grid-cols-2 gap-2">
                <input type="number" v-model.number="uiFilters.cpc.from" placeholder="From"
                  class="px-2 py-1.5 rounded-lg text-xs bg-[#0B0D21] border-1 border-[#242438]  text-white placeholder:text-white/30 focus:outline-none focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />
                <input type="number" v-model.number="uiFilters.cpc.to" placeholder="To"
                  class="px-2 py-1.5 rounded-lg text-xs bg-[#0B0D21] border-1 border-[#242438]  text-white placeholder:text-white/30 focus:outline-none focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />
              </div>

              <button @click="applyAndClose()"
                class="w-full mt-3 bg-[#2B82F7] hover:bg-blue-700 text-white font-medium rounded-lg py-2 text-xs transition">
                Apply Filter
              </button>
            </div>
          </div>

          <!-- Actions -->
          <div class="ml-auto flex gap-2">
            <button @click="clearFilters"
              class="border-1 border-[#242438]  bg-[#0B0D21] text-white/80 hover:bg-white/5 rounded-[10px] px-3 py-2 text-xs transition">
              Clear Filters
            </button>
            <button @click="exportOrganic"
              class="border-1 border-[#242438]  bg-[#0B0D21] text-white/80 hover:bg-white/5 rounded-[10px] px-3 py-2 text-xs transition">
              Export
            </button>
          </div>
        </div>

        <!-- Applied filter chips -->
        <div v-if="appliedFilterChips.length" class="flex flex-wrap gap-2 mt-3">
          <span v-for="chip in appliedFilterChips" :key="chip.key"
            class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs border-1 border-[#242438]  bg-[#0B0D21] text-white/90">
            <span v-html="chip.label"></span>
            <button @click="clearFilterKey(chip.key)" class="leading-none text-white/70 hover:text-white">✕</button>
          </span>
        </div>
      </div>


      <!-- Keywords Table -->
      <div class="bg-[#0B0B1F] flex-1 px-10">
        <div class="bg-[#16162A] rounded-[16px] overflow-hidden">
          <div class="p-6 bg-[#18182C]">
            <div class="flex justify-between items-center">
              <div class="text-sm text-white font-medium">
                Showing
                <span class="text-blue-600 font-semibold">{{ filteredData.length }}</span>
                of
                <span class="text-white font-semibold">{{ keywordData.length }}</span>
                keywords
              </div>
              <div class="text-xs text-white flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Last updated: {{ new Date().toLocaleDateString() }}
              </div>
            </div>
          </div>

          <div class="relative w-full overflow-x-auto md:max-h-[560px] md:overflow-y-auto" :class="{
            'overflow-hidden': isLoadingKeywords,
            'min-h-[420px]': isLoadingKeywords,
          }" :aria-busy="isLoadingKeywords">
            <table
              class="w-full text-xs table-auto md:table-fixed min-h-[400px] min-w-[720px] sm:min-w-[900px] md:min-w-[1100px]">
              <colgroup>
                <col class="w-[260px]" />
                <col class="w-[420px]" />
                <col class="w-[120px]" />
                <col class="w-[90px]" />
                <col class="w-[130px]" />
                <col class="w-[150px]" />
                <col class="w-[80px]" />
                <col class="w-[80px] hidden lg:table-column" />
                <col class="w-[80px] hidden xl:table-column" />
                <col class="w-[160px] hidden 2xl:table-column" />
                <col class="w-[200px] hidden 2xl:table-column" />
                <col class="w-[80px]" />
              </colgroup>

              <thead>
                <tr class="text-white">
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap">KEYWORD</th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap">URL</th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap">SEARCH INTENT</th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap">POSITION</th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap">TRAFFIC (CLICKS)</th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap">SEARCH IMPRESSION</th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap">CTR</th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap hidden lg:table-cell">CPC</th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap hidden xl:table-cell">MSV</th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap hidden 2xl:table-cell">POTENTIAL TRAFFIC
                  </th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap hidden 2xl:table-cell">POTENTIAL TRAFFIC
                    VALUE
                  </th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap"></th>
                </tr>
              </thead>

              <!-- Hide cached rows while loading so nothing peeks through -->
              <tbody :class="isLoadingKeywords ? 'invisible' : ''" :aria-hidden="isLoadingKeywords">
                <tr v-for="item in pagedData" :key="item.id" class="text-[#FFFFFF] hover:bg-[#0B0B1F] cursor-pointer  ">
                  <td class="px-4 py-2 font-medium w-[260px] whitespace-nowrap overflow-hidden text-ellipsis">
                    {{ item.keyword }}
                  </td>

                  <td class="px-4 py-2 w-[420px]">
                    <div class="relative min-w-0 pages-tooltip-container">
                      <div class="flex items-center gap-1 min-w-0">
                        <a :href="item.topPage || '#'" target="_blank"
                          class="text-blue-600 underline block max-w-full whitespace-nowrap overflow-hidden text-ellipsis">
                          {{ item.topPage || '-' }}
                        </a>
                        <button v-if="item.pagesCount > 1"
                          class="text-white hover:text-white transition-colors whitespace-nowrap"
                          @click.stop="togglePagesPopover(item)" :aria-expanded="openPagesForId === item.id"
                          :aria-controls="`pages-popover-${item.id}`" title="Show all ranking pages">
                          + {{ item.pagesCount - 1 }} pages
                        </button>
                      </div>

                      <!-- Popover -->
                      <div v-if="openPagesForId === item.id" :id="`pages-popover-${item.id}`"
                        class="absolute z-50 mt-2 w-[350px] max-w-[80vw] left-0 sm:left-auto sm:right-0 bg-[#131327] border-1 border-gray-500 rounded-[10px] shadow-xl"
                        @click.stop>
                        <div class="px-4 py-3 border-b flex items-center justify-between">
                          <div class="text-xs font-semibold text-white">
                            All ranking pages ({{ item.pages?.length || 0 }})
                          </div>
                          <button class="text-white hover:text-gray-600" @click="closePagesPopover">✕</button>
                        </div>

                        <div class="h-[200px] overflow-y-auto">
                          <ul class="divide-y divide-gray-100">
                            <li v-for="(p, idx) in item.pages" :key="p.url + idx" class="px-4 py-3">
                              <a :href="p.url" target="_blank" class="text-blue-600 underline break-all">
                                {{ p.url }}
                              </a>
                              <div class="mt-1 text-[11px] text-gray-500">
                                Pos {{ Number(p.position).toFixed(p.position % 1 ? 1 : 0) }}
                                · {{ (Number(p.clicks) || 0).toLocaleString() }} clicks
                                · {{ (Number(p.impressions) || 0).toLocaleString() }} impressions
                                · {{ (Number(p.ctr) || 0).toFixed(2) }}% CTR
                              </div>
                            </li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </td>

                  <td class="px-4 py-2 text-center">{{ item.searchIntent || '-' }}</td>
                  <td class="px-4 py-2">{{ Number(item.position).toFixed(item.position % 1 ? 1 : 0) }}</td>
                  <td class="px-4 py-2">{{ item.clicks.toLocaleString() }}</td>
                  <td class="px-4 py-2">{{ item.impressions.toLocaleString() }}</td>
                  <td class="px-4 py-2">{{ item.ctr.toFixed(2) }}%</td>
                  <td class="px-4 py-2">-</td>
                  <td class="px-4 py-2">-</td>
                  <td class="px-4 py-2">-</td>
                  <td class="px-4 py-2">-</td>
                  <td class="px-4 py-2 w-[60px]">
                    <button @click="viewKeywordDetails(item)" :disabled="isDetailLoadingId === item.id"
                      class="px-2 py-1 text-xs rounded transition-colors text-white"
                      :class="isDetailLoadingId === item.id ? 'bg-blue-300 cursor-not-allowed' : 'bg-blue-500 hover:bg-blue-600'">
                      <span v-if="isDetailLoadingId === item.id">Loading…</span>
                      <span v-else>View</span>
                    </button>
                  </td>
                </tr>

                <tr v-if="!isLoadingKeywords && pagedData.length === 0">
                  <td colspan="13" class="px-4 py-8 text-center text-white">
                    No keywords match the selected filters.
                  </td>
                </tr>
              </tbody>
            </table>

            <!-- Loading overlay (shimmer) -->
            <div v-if="isLoadingKeywords"
              class="absolute inset-0 z-20 bg-white/85 backdrop-blur-[1px] pointer-events-auto" role="status"
              aria-live="polite">
              <div class="p-4">
                <!-- header bar shimmer -->
                <div class="mb-4 h-4 w-40 rounded skeleton"></div>

                <!-- rows -->
                <div class="divide-y divide-gray-200">
                  <div v-for="n in 12" :key="'kw-skel-' + n" class="grid grid-cols-12 items-center gap-4 py-3">
                    <div class="col-span-3">
                      <div class="h-3 rounded skeleton"></div>
                    </div> <!-- KEYWORD -->
                    <div class="col-span-5">
                      <div class="h-3 rounded skeleton"></div>
                    </div> <!-- URL -->
                    <div class="col-span-1">
                      <div class="h-3 rounded skeleton"></div>
                    </div> <!-- INTENT -->
                    <div class="col-span-1">
                      <div class="h-3 rounded skeleton"></div>
                    </div> <!-- POSITION -->
                    <div class="col-span-1">
                      <div class="h-3 rounded skeleton"></div>
                    </div> <!-- CLICKS -->
                    <div class="hidden lg:block col-span-1">
                      <div class="h-3 rounded skeleton"></div>
                    </div> <!-- IMP/CTR -->
                  </div>
                </div>
              </div>
            </div>

            <!-- Error overlay -->
            <div v-else-if="keywordsError" class="absolute inset-0 z-20 grid place-items-center bg-transparent">
              <div class="rounded-lg bg-white border border-gray-200 p-5 text-center max-w-sm shadow">
                <div class="text-sm font-semibold mb-1">Failed to load keywords</div>
                <div class="text-xs text-white mb-3">{{ movementDetailsError }}</div> <button
                  @click="fetchKeywordsFromApi"
                  class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-gray-300 bg-gray-50 text-gray-800 hover:bg-gray-100">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 4v6h6M20 20v-6h-6M20 9a7 7 0 00-12-4M4 15a7 7 0 0012 4" />
                  </svg>
                  Try again
                </button>
              </div>
            </div>
          </div>


          <!-- Pagination footer -->
          <div class="flex items-center justify-between px-6 py-4  bg-transparent">
            <div class="text-xs text-white">
              {{ startIndex + 1 }}–{{ endIndex }} of {{ filteredData.length }} results shown
            </div>

            <div class="flex items-center gap-2 !text-white">
              <button @click="prevPage" :disabled="pagination.page === 1"
                class="px-2 py-1 text-xs border rounded disabled:opacity-40 text-white">Prev</button>

              <button v-for="p in visiblePages" :key="p" @click="gotoPage(p)"
                :class="['px-2 py-1 text-xs border rounded', p === pagination.page ? 'text-white' : '']">
                {{ p }}
              </button>

              <button @click="nextPage" :disabled="pagination.page === totalPages"
                class="px-2 py-1 text-xs border rounded disabled:opacity-40">Next</button>

              <div class="ml-4">
                <select v-model.number="pagination.perPage" @change="pagination.page = 1"
                  class="bg-transparent border border-gray-300 rounded px-2 py-1 text-xs  w-[100px]">
                  <option class="bg-[#131327]" :value="10">10 / page</option>
                  <option class="bg-[#131327]" :value="25">25 / page</option>
                  <option class="bg-[#131327]" :value="50">50 / page</option>
                  <option class="bg-[#131327]" :value="100">100 / page</option>
                </select>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Keyword Movements Tab Content -->
    <div v-show="activeTab === 'movements'" class="flex-1">
      <!-- Trend chart remains -->
      <div class="px-4 md:px-8 lg:px-10 py-6 bg-[#0B0B1F]">
        <div class="bg-[#131327] rounded-[16px] p-4 md:p-6 relative">
          <div class="flex flex-col sm:flex-row justify-between mb-4 gap-2 sm:gap-0">
            <div class="text-[24px] text-white">Keyword Movement Trends</div>
            <div class="text-[12px] text-[#EDEDEDCC]">Position changes over time</div>
          </div>

          <div class="flex flex-wrap items-center gap-3 sm:gap-6 mb-4">
            <button v-for="l in movementLegend" :key="l.key" @click="toggleMovementLegend(l.key)"
              class="flex items-center gap-2 text-xs select-none">
              <div class="w-3 h-3 rounded-sm" :style="{ backgroundColor: l.color, opacity: l.visible ? 1 : 0.25 }">
              </div>
              <span class="text-white" :class="!l.visible ? 'line-through opacity-60' : ''">{{ l.label }}</span>
            </button>
          </div>

          <div class="relative" style="height: 200px;" :aria-busy="isLoadingMovements">
            <canvas ref="movementChart" class="w-full h-full"></canvas>

            <div v-if="isLoadingMovements"
              class="absolute inset-0 z-10 grid place-items-center bg-white/85 backdrop-blur-[1px] pointer-events-auto">
              <div class="flex flex-col items-center gap-3 text-black">
                <div class="h-10 w-10 rounded-full border-4 border-white/20 border-t-white animate-spin"></div>
                <div class="text-xs opacity-90">Loading chart…</div>
              </div>
            </div>

            <div v-else-if="movementChartError"
              class="absolute inset-0 z-10 grid place-items-center bg-[#131327] backdrop-blur-sm">
              <div class="rounded-lg bg-[#1F2125] border border-gray-700 p-4 text-center text-gray-200 max-w-sm">
                <div class="text-sm font-semibold mb-1">Failed to load movement trends</div>
                <div class="text-xs text-white mb-3">{{ movementChartError }}</div>
                <button @click="fetchMovementsFromApi"
                  class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-gray-600 bg-[#2A2D31] text-white hover:bg-[#3A3D41]">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 4v6h6M20 20v-6h-6M20 9a7 7 0 00-12-4M4 15a7 7 0 0012 4" />
                  </svg>
                  Try again
                </button>
              </div>
            </div>
          </div>


        </div>
      </div>

      <div class="bg-[#0B0B1F] px-10 pt-4 pb-2">
        <div class="flex flex-wrap gap-3 items-center filter-bar-container mb-2">
          <!-- Keyword -->
          <div class="relative filter-dropdown">
            <button @click="toggleFilter('keyword')"
              class="bg-[#0B0D21] border-1 border-[#242438] rounded-[10px] px-3 py-2 text-sm flex items-center gap-2 min-w-[140px] text-white hover:bg-white/5 transition">
              <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
              <span class="text-white/90">Keyword</span>
              <svg class="w-4 h-4 ml-1 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div v-if="openFilter === 'keyword'"
              class="absolute z-50 mt-2 w-72 bg-[#10122A] rounded-[10px] shadow-xl border-1 border-[#242438] p-3">
              <div class="space-y-2 text-xs text-white/90">
                <label class="flex items-center gap-2 p-2 rounded hover:bg-white/5">
                  <input type="radio" value="contains" v-model="uiFilters.keyword.mode" class="accent-[#B69CD2]" />
                  <span>Contains</span>
                </label>
                <label class="flex items-center gap-2 p-2 rounded hover:bg-white/5">
                  <input type="radio" value="notcontains" v-model="uiFilters.keyword.mode" class="accent-[#B69CD2]" />
                  <span>Doesn’t contain</span>
                </label>
                <label class="flex items-center gap-2 p-2 rounded hover:bg-white/5">
                  <input type="radio" value="starts" v-model="uiFilters.keyword.mode" class="accent-[#B69CD2]" />
                  <span>Starts With</span>
                </label>
                <label class="flex items-center gap-2 p-2 rounded hover:bg-white/5">
                  <input type="radio" value="ends" v-model="uiFilters.keyword.mode" class="accent-[#B69CD2]" />
                  <span>Ends With</span>
                </label>

                <input v-model="uiFilters.keyword.text" type="text" placeholder="Type keyword…"
                  class="w-full mt-1 px-3 py-2 rounded-lg text-xs bg-[#0B0D21] border-1 border-[#242438] text-white placeholder:text-white/30 focus:outline-none focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />

                <button @click="applyAndClose()"
                  class="w-full mt-2 bg-[#2B82F7] hover:bg-blue-700 text-white font-medium rounded-lg py-2 text-xs transition">
                  Apply Filter
                </button>
              </div>
            </div>
          </div>

          <!-- Position -->
          <div class="relative filter-dropdown">
            <button @click="toggleFilter('position')"
              class="bg-[#0B0D21] border-1 border-[#242438] rounded-[10px] px-3 py-2 text-sm min-w-[120px] flex items-center gap-2 text-white hover:bg-white/5 transition">
              <span class="text-white/90">Position</span>
              <svg class="w-4 h-4 ml-1 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div v-if="openFilter === 'position'"
              class="absolute z-50 mt-2 w-72 bg-[#10122A] rounded-[10px] shadow-xl border-1 border-[#242438] p-3">
              <div class="space-y-1 text-xs text-white/90">
                <button v-for="p in positionPresets" :key="p.key" @click="selectPositionPreset(p.key)"
                  class="w-full text-left px-3 py-2 rounded-lg hover:bg-white/5">
                  {{ p.label }}
                </button>
              </div>

              <div class="my-2 border-t border-white/10"></div>

              <div class="space-y-1 text-xs text-white/90">
                <button v-for="s in positionSegments" :key="s.key" @click="selectPositionSegment(s.key)"
                  class="w-full text-left px-3 py-2 rounded-lg hover:bg-white/5">
                  {{ s.label }}
                </button>
              </div>

              <div class="my-2 border-t border-white/10"></div>

              <div class="text-xs font-medium text-white/70 mb-1">Custom range</div>
              <div class="grid grid-cols-2 gap-2">
                <input type="number" v-model.number="uiFilters.position.from" placeholder="From"
                  class="px-2 py-1.5 rounded-lg text-xs bg-[#0B0D21] border-1 border-[#242438] text-white placeholder:text-white/30 focus:outline-none focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />
                <input type="number" v-model.number="uiFilters.position.to" placeholder="To"
                  class="px-2 py-1.5 rounded-lg text-xs bg-[#0B0D21] border-1 border-[#242438] text-white placeholder:text-white/30 focus:outline-none focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />
              </div>

              <button @click="applyAndClose()"
                class="w-full mt-3 bg-[#2B82F7] hover:bg-blue-700 text-white font-medium rounded-lg py-2 text-xs transition">
                Apply Filter
              </button>
            </div>
          </div>

          <!-- Traffic -->
          <div class="relative filter-dropdown">
            <button @click="toggleFilter('traffic')"
              class="bg-[#0B0D21] border-1 border-[#242438] rounded-[10px] px-3 py-2 text-sm min-w-[120px] flex items-center gap-2 text-white hover:bg-white/5 transition">
              <span class="text-white/90">Traffic</span>
              <svg class="w-4 h-4 ml-1 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div v-if="openFilter === 'traffic'"
              class="absolute z-50 mt-2 w-72 bg-[#10122A] rounded-[10px] shadow-xl border-1 border-[#242438] p-3">
              <div class="space-y-1 text-xs text-white/90">
                <button v-for="r in trafficRanges" :key="r.key" @click="selectTrafficRange(r.key)"
                  class="w-full text-left px-3 py-2 rounded-lg hover:bg-white/5">
                  {{ r.label }}
                </button>
              </div>

              <div class="my-2 border-t border-white/10"></div>

              <div class="text-xs font-medium text-white/70 mb-1">Custom range</div>
              <div class="grid grid-cols-2 gap-2">
                <input type="number" v-model.number="uiFilters.traffic.from" placeholder="From"
                  class="px-2 py-1.5 rounded-lg text-xs bg-[#0B0D21] border-1 border-[#242438] text-white placeholder:text-white/30 focus:outline-none focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />
                <input type="number" v-model.number="uiFilters.traffic.to" placeholder="To"
                  class="px-2 py-1.5 rounded-lg text-xs bg-[#0B0D21] border-1 border-[#242438] text-white placeholder:text-white/30 focus:outline-none focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />
              </div>

              <button @click="applyAndClose()"
                class="w-full mt-3 bg-[#2B82F7] hover:bg-blue-700 text-white font-medium rounded-lg py-2 text-xs transition">
                Apply Filter
              </button>
            </div>
          </div>

          <!-- Impressions -->
          <div class="relative filter-dropdown">
            <button @click="toggleFilter('impressions')"
              class="bg-[#0B0D21] border-1 border-[#242438] rounded-[10px] px-3 py-2 text-sm min-w-[140px] flex items-center gap-2 text-white hover:bg-white/5 transition">
              <span class="text-white/90">Impressions</span>
              <svg class="w-4 h-4 ml-1 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div v-if="openFilter === 'impressions'"
              class="absolute z-50 mt-2 w-72 bg-[#10122A] rounded-[10px] shadow-xl border-1 border-[#242438] p-3">
              <div class="space-y-1 text-xs text-white/90">
                <button v-for="r in impressionRanges" :key="r.key" @click="selectImpressionsRange(r.key)"
                  class="w-full text-left px-3 py-2 rounded-lg hover:bg-white/5">
                  {{ r.label }}
                </button>
              </div>

              <div class="my-2 border-t border-white/10"></div>

              <div class="text-xs font-medium text-white/70 mb-1">Custom range</div>
              <div class="grid grid-cols-2 gap-2">
                <input type="number" v-model.number="uiFilters.impressions.from" placeholder="From"
                  class="px-2 py-1.5 rounded-lg text-xs bg-[#0B0D21] border-1 border-[#242438] text-white placeholder:text-white/30 focus:outline-none focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />
                <input type="number" v-model.number="uiFilters.impressions.to" placeholder="To"
                  class="px-2 py-1.5 rounded-lg text-xs bg-[#0B0D21] border-1 border-[#242438] text-white placeholder:text-white/30 focus:outline-none focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />
              </div>

              <button @click="applyAndClose()"
                class="w-full mt-3 bg-[#2B82F7] hover:bg-blue-700 text-white font-medium rounded-lg py-2 text-xs transition">
                Apply Filter
              </button>
            </div>
          </div>

          <!-- CPC -->
          <div class="relative filter-dropdown">
            <button @click="toggleFilter('cpc')"
              class="bg-[#0B0D21] border-1 border-[#242438] rounded-[10px] px-3 py-2 text-sm min-w-[100px] flex items-center gap-2 text-white hover:bg:white/5 hover:bg-white/5 transition">
              <span class="text-white/90">CPC</span>
              <svg class="w-4 h-4 ml-1 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div v-if="openFilter === 'cpc'"
              class="absolute z-50 mt-2 w-72 bg-[#10122A] rounded-[10px] shadow-xl border-1 border-[#242438] p-3">
              <div class="text-xs font-medium text-white/70 mb-1">Custom range</div>
              <div class="grid grid-cols-2 gap-2">
                <input type="number" v-model.number="uiFilters.cpc.from" placeholder="From"
                  class="px-2 py-1.5 rounded-lg text-xs bg-[#0B0D21] border-1 border-[#242438] text-white placeholder:text-white/30 focus:outline-none focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />
                <input type="number" v-model.number="uiFilters.cpc.to" placeholder="To"
                  class="px-2 py-1.5 rounded-lg text-xs bg-[#0B0D21] border-1 border-[#242438] text-white placeholder:text-white/30 focus:outline-none focus:ring-2 focus:ring-[#B69CD2]/40 focus:border-[#B69CD2]/60" />
              </div>

              <button @click="applyAndClose()"
                class="w-full mt-3 bg-[#2B82F7] hover:bg-blue-700 text-white font-medium rounded-lg py-2 text-xs transition">
                Apply Filter
              </button>
            </div>
          </div>

          <!-- Watchlisted -->
          <div class="relative filter-dropdown">
            <button @click="toggleFilter('watchlisted')"
              class="bg-[#0B0D21] border-1 border-[#242438] rounded-[10px] px-3 py-2 text-sm min-w-[140px] flex items-center gap-2 text-white hover:bg-white/5 transition">
              <span class="text-white/90">Watchlisted</span>
              <svg class="w-4 h-4 ml-1 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div v-if="openFilter === 'watchlisted'"
              class="absolute z-50 mt-2 w-56 bg-[#10122A] rounded-[10px] shadow-xl border-1 border-[#242438] p-3">
              <label class="flex items-center gap-2 p-2 rounded text-xs text-white/90 hover:bg-white/5">
                <input type="radio" :value="true" v-model="uiFilters.watchlisted.value" class="accent-[#B69CD2]" />
                <span>Yes</span>
              </label>
              <label class="flex items-center gap-2 p-2 rounded text-xs text-white/90 hover:bg-white/5">
                <input type="radio" :value="false" v-model="uiFilters.watchlisted.value" class="accent-[#B69CD2]" />
                <span>No</span>
              </label>

              <button @click="applyAndClose()"
                class="w-full mt-2 bg-[#2B82F7] hover:bg-blue-700 text-white font-medium rounded-lg py-2 text-xs transition">
                Apply Filter
              </button>
            </div>
          </div>

          <!-- Actions -->
          <div class="ml-auto flex gap-2">
            <button @click="clearFilters"
              class="border-1 border-[#242438] bg-[#0B0D21] text-white/80 hover:bg-white/5 rounded-[10px] px-3 py-2 text-xs transition">
              Clear Filters
            </button>
            <button @click="exportMovements"
              class="border-1 border-[#242438] bg-[#0B0D21] text-white/80 hover:bg-white/5 rounded-[10px] px-3 py-2 text-xs transition">
              Export
            </button>
          </div>
        </div>

        <!-- Applied filter chips -->
        <div v-if="appliedFilterChips.length" class="flex flex-wrap gap-2 mt-3">
          <span v-for="chip in appliedFilterChips" :key="chip.key"
            class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs border-1 border-[#242438] bg-[#0B0D21] text-white/90">
            <span v-html="chip.label"></span>
            <button @click="clearFilterKey(chip.key)" class="leading-none text-white/70 hover:text-white">✕</button>
          </span>
        </div>
      </div>


      <!-- Movements table with category tabs -->
      <div class="bg-[#0B0B1F] flex-1 px-4 md:px-8 lg:px-10 py-6">
        <div class="bg-[#131327] rounded-[16px] overflow-hidden">
          <div class="px-2 md:px-4">
            <div class="flex items-center gap-6 mt-8">
              <button v-for="t in movementTabs" :key="t.key" @click="activeMovementTab = t.key" :class="[
                'relative pb-2 text-sm font-medium transition-colors',
                activeMovementTab === t.key ? 'text-white' : 'text-[#B0B0B0]'
              ]">
                {{ t.label }}
                <span class="ml-1 text-[#B0B0B0]">({{ movementCounts[t.key] || 0 }})</span>
                <span v-if="activeMovementTab === t.key"
                  class="absolute left-0 right-0 -bottom-px h-0.5 bg-[#B0B0B0]"></span>
              </button>

              <div class="ml-auto text-xs text-white" v-if="movementChartError || movementDetailsError">
                {{ movementChartError || movementDetailsError }}
              </div>

            </div>
          </div>

          <div class="relative w-full overflow-x-auto md:max-h-[560px] md:overflow-y-auto mt-2" :class="{
            'overflow-hidden': isLoadingMovementDetails || isLoadingMovements,
            'min-h-[420px]': (isLoadingMovementDetails || isLoadingMovements),
          }" :aria-busy="isLoadingMovementDetails || isLoadingMovements">
            <table
              class="w-full text-xs table-auto md:table-fixed min-h-[400px] min-w-[720px] sm:min-w-[900px] md:min-w-[1100px]">
              <colgroup>
                <col class="w-[260px]" />
                <col class="w-[420px]" />
                <col class="w-[120px]" />
                <col class="w-[90px]" />
                <col class="w-[130px]" />
                <col class="w-[150px]" />
                <col class="w-[80px]" />
                <col class="w-[80px] hidden lg:table-column" />
                <col class="w-[80px] hidden xl:table-column" />
                <col class="w-[160px] hidden 2xl:table-column" />
                <col class="w-[200px] hidden 2xl:table-column" />
                <col class="w-[80px]" />
              </colgroup>

              <thead>
                <tr class="text-white border-b border-gray-200">
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap">KEYWORD</th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap">URL</th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap">SEARCH INTENT</th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap">POSITION</th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap">TRAFFIC (CLICKS)</th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap">SEARCH IMPRESSION</th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap">CTR</th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap hidden lg:table-cell">CPC</th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap hidden xl:table-cell">MSV</th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap hidden 2xl:table-cell">POTENTIAL TRAFFIC
                  </th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap hidden 2xl:table-cell">POTENTIAL TRAFFIC
                    VALUE</th>
                  <th class="text-left font-normal px-4 py-2 whitespace-nowrap"></th>
                </tr>
              </thead>

              <!-- Hide cached rows while either movements API is loading -->
              <tbody :class="(isLoadingMovementDetails || isLoadingMovements) ? 'invisible' : ''"
                :aria-hidden="isLoadingMovementDetails || isLoadingMovements">
                <tr v-for="(row, idx) in movementPagedRows" :key="idx" class=" hover:bg-[#0B0B1F]">
                  <td
                    class="px-4 py-2 font-medium w-[260px] whitespace-nowrap overflow-hidden text-ellipsis text-white">
                    {{ row.keyword }}
                  </td>
                  <td class="px-4 py-2 w-[250px]">
                    <div class="relative min-w-0 pages-tooltip-container">
                      <div class="flex items-center gap-1 min-w-0">
                        <a :href="row.topPage || '#'" target="_blank"
                          class="text-blue-600 underline block max-w-full whitespace-nowrap overflow-hidden text-ellipsis">
                          {{ row.topPage || '-' }}
                        </a>
                        <button v-if="row.pagesCount > 1"
                          class="text-white hover:text-white transition-colors whitespace-nowrap"
                          @click.stop="togglePagesPopover(row)" :aria-expanded="openPagesForId === row.id"
                          :aria-controls="`mv-pages-popover-${row.id}`" title="Show all ranking pages">
                          + {{ row.pagesCount - 1 }} pages
                        </button>
                      </div>

                      <!-- Popover -->
                      <div v-if="openPagesForId === row.id" :id="`mv-pages-popover-${row.id}`"
                        class="absolute z-50 mt-2 w-[350px] max-w-[80vw] left-0 sm:left-auto sm:right-0 bg-[#131327] border-1 border-[#252539] rounded-[10px] shadow-xl"
                        @click.stop>
                        <div class="px-4 py-3 border-b border-gray-600 flex items-center justify-between">
                          <div class="text-xs font-semibold text-white">
                            All ranking pages ({{ row.pages?.length || 0 }})
                          </div>
                          <button class="text-gray-200" @click="closePagesPopover">✕</button>
                        </div>

                        <div class="h-[200px] overflow-y-auto">
                          <ul class="divide-y divide-gray-600">
                            <li v-for="(p, idx) in row.pages" :key="p.url + idx" class="px-4 py-3">
                              <a :href="p.url" target="_blank" class="text-blue-600 underline break-all">
                                {{ p.url }}
                              </a>
                              <div class="mt-1 text-[11px] text-[#B0B0B0]">
                                Pos {{ Number(p.position).toFixed(p.position % 1 ? 1 : 0) }}
                                · {{ (Number(p.clicks) || 0).toLocaleString() }} clicks
                                · {{ (Number(p.impressions) || 0).toLocaleString() }} impressions
                                · {{ (Number(p.ctr) || 0).toFixed(2) }}% CTR
                              </div>
                            </li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </td>

                  <td class="px-4 text-white py-2 text-center">-</td>
                  <td class="px-4 text-white py-2">{{ Number(row.position).toFixed(row.position % 1 ? 1 : 0) }}</td>
                  <td class="px-4 text-white py-2">{{ row.clicks.toLocaleString() }}</td>
                  <td class="px-4 text-white py-2">{{ row.impressions.toLocaleString() }}</td>
                  <td class="px-4 text-white py-2">{{ row.ctr.toFixed(2) }}%</td>
                  <td class="px-4 text-white py-2">-</td>
                  <td class="px-4 text-white py-2">-</td>
                  <td class="px-4 text-white py-2">-</td>
                  <td class="px-4 text-white py-2">-</td>
                  <td class="px-4 text-white py-2 w-[60px]">
                    <button @click="viewMovementDetails(row)" :disabled="isDetailLoadingId === row.id"
                      class="px-2 py-1 text-xs rounded transition-colors text-white"
                      :class="isDetailLoadingId === row.id ? 'bg-blue-300 cursor-not-allowed' : 'bg-blue-500 hover:bg-blue-600'">
                      <span v-if="isDetailLoadingId === row.id">Loading…</span>
                      <span v-else>View</span>
                    </button>
                  </td>
                </tr>

                <!-- Empty state (only when not loading) -->
                <tr v-if="!(isLoadingMovementDetails || isLoadingMovements) && movementPagedRows.length === 0">
                  <td colspan="13" class="px-4 py-8 text-center text-white">No rows to show.</td>
                </tr>
              </tbody>
            </table>

            <!-- Loading overlay (shimmer) -->
            <div v-if="isLoadingMovementDetails || isLoadingMovements"
              class="fixed inset-0 z-40 bg-[#0B0B1F]/85 backdrop-blur-[1px] pointer-events-auto flex justify-center items-start pt-24"
              role="status" aria-live="polite">
              <div class="p-4 w-full max-w-[1280px]">
                <!-- header bar shimmer -->
                <div class="mb-4 h-4 w-40 rounded skeleton"></div>

                <!-- rows -->
                <div class="divide-y divide-gray-200">
                  <div v-for="n in 12" :key="'mv-skel-' + n" class="grid grid-cols-12 items-center gap-4 py-3">
                    <div class="col-span-3">
                      <div class="h-3 rounded skeleton"></div>
                    </div> <!-- KEYWORD -->
                    <div class="col-span-5">
                      <div class="h-3 rounded skeleton"></div>
                    </div> <!-- URL -->
                    <div class="col-span-1">
                      <div class="h-3 rounded skeleton"></div>
                    </div> <!-- INTENT -->
                    <div class="col-span-1">
                      <div class="h-3 rounded skeleton"></div>
                    </div> <!-- POSITION -->
                    <div class="col-span-1">
                      <div class="h-3 rounded skeleton"></div>
                    </div> <!-- CLICKS -->
                    <div class="hidden lg:block col-span-1">
                      <div class="h-3 rounded skeleton"></div>
                    </div> <!-- IMP/CTR -->
                  </div>
                </div>
              </div>
            </div>

            <!-- Error overlay -->
            <div v-else-if="movementDetailsError" class="absolute inset-0 z-20 grid place-items-center bg-white/95">
              <div class="rounded-lg bg-white border border-gray-200 p-5 text-center max-w-sm shadow">
                <!-- <div class="text-sm font-semibold mb-1">Failed to load keywords movements</div> -->
                <div class="text-xs text-white mb-3">{{ movementError }}</div>
                <button @click="retryMovements"
                  class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-gray-300 bg-gray-50 text-gray-800 hover:bg-gray-100">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 4v6h6M20 20v-6h-6M20 9a7 7 0 00-12-4M4 15a7 7 0 0012 4" />
                  </svg>
                  Try again
                </button>
              </div>
            </div>
          </div>


          <!-- Movements pagination -->
          <div class="flex items-center justify-between px-6 py-4 bg-[#131327]">
            <div class="text-xs text-white">
              {{ movementStartIndex + 1 }}–{{ movementEndIndex }} of {{ movementFilteredRows.length }} results shown
            </div>

            <div class="flex items-center gap-2">
              <button @click="movementPrevPage" :disabled="movementPagination.page === 1"
                class="px-2 py-1 text-xs border rounded disabled:opacity-40 text-white">Prev</button>

              <button v-for="p in movementVisiblePages" :key="p" @click="movementGotoPage(p)"
                :class="['px-2 py-1 text-xs border rounded text-[#B0B0B0]', p === movementPagination.page ? 'text-white' : '']">
                {{ p }}
              </button>

              <button @click="movementNextPage" :disabled="movementPagination.page === movementTotalPages"
                class="px-2 py-1 text-xs border rounded disabled:opacity-40 text-white">Next</button>

              <div class="ml-4">
                <select v-model.number="movementPagination.perPage" @change="movementPagination.page = 1"
                  class="bg-[#131327] text-white rounded px-2 py-1 text-xs w-[100px]">
                  <option :value="10">10 / page</option>
                  <option :value="25">25 / page</option>
                  <option :value="50">50 / page</option>
                  <option :value="100">100 / page</option>
                </select>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Keyword Cannibalization Tab Content -->
    <div v-show="activeTab === 'cannibalization'" class="flex-1">
      <div class="px-10 py-6 flex gap-12 bg-[#18191C] border-b border-gray-800">
        <div class="flex flex-col items-center">
          <div class="text-xs text-white mb-1">CANNIBALIZED KEYWORDS</div>
          <div class="text-white text-lg font-bold">2 <span class="text-red-400 text-xs">+1</span></div>
        </div>
        <div class="flex flex-col items-center">
          <div class="text-xs text-white mb-1">TRAFFIC LOSS</div>
          <div class="text-white text-lg font-bold">-25%</div>
        </div>
        <div class="flex flex-col items-center">
          <div class="text-xs text-white mb-1">POTENTIAL SAVINGS</div>
          <div class="text-white text-lg font-bold">$1,200</div>
        </div>
      </div>

      <div class="px-10 py-6 bg-[#18191C] border-b border-gray-800">
        <div class="bg-[#232325] rounded-lg p-8 relative">
          <div class="flex justify-between mb-4">
            <div class="text-xs text-white">Keyword Cannibalization Analysis</div>
            <div class="text-xs text-white">Traffic Distribution</div>
          </div>

          <div class="relative" style="height: 180px;">
            <canvas ref="cannibalizationChart" class="w-full h-full"></canvas>
          </div>

          <div class="absolute right-8 bottom-8 text-xs text-white">
            Cannibalized Keywords<br />
            Traffic split between pages
          </div>
        </div>
      </div>

      <div class="bg-[#F7F8FA] flex-1 px-10 py-6">
        <div class="bg-white rounded-[10px] p-0 overflow-x-auto">
          <table class="w-full text-xs">
            <thead>
              <tr class="text-white border-b border-gray-200">
                <th class="text-left font-normal px-4 py-2">KEYWORD</th>
                <th class="text-left font-normal px-4 py-2">PRIMARY PAGE</th>
                <th class="text-left font-normal px-4 py-2">COMPETING PAGES</th>
                <th class="text-left font-normal px-4 py-2">TRAFFIC SPLIT</th>
                <th class="text-left font-normal px-4 py-2">IMPACT SCORE</th>
                <th class="text-left font-normal px-4 py-2">RECOMMENDATION</th>
                <th class="text-left font-normal px-4 py-2"></th>
              </tr>
            </thead>
            <tbody>
              <tr class="border-b border-gray-100">
                <td class="px-4 py-2">seo optimization</td>
                <td class="px-4 py-2 text-blue-600 underline">/seo-guide</td>
                <td class="px-4 py-2">3 pages</td>
                <td class="px-4 py-2">60% / 40%</td>
                <td class="px-4 py-2"><span class="text-yellow-500">Medium</span></td>
                <td class="px-4 py-2">Consolidate content</td>
                <td class="px-4 py-2"></td>
              </tr>
              <tr class="border-b border-gray-100">
                <td class="px-4 py-2">website audit</td>
                <td class="px-4 py-2 text-blue-600 underline">/audit-tools</td>
                <td class="px-4 py-2">2 pages</td>
                <td class="px-4 py-2">70% / 30%</td>
                <td class="px-4 py-2"><span class="text-red-500">High</span></td>
                <td class="px-4 py-2">Redirect 301</td>
                <td class="px-4 py-2"></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Keyword Detail Modal -->
  <KeywordDetailModal :is-open="isModalOpen" :keyword="selectedKeyword" @close="closeModal"
    :detail="selectedKeywordDetail" :loading="!!isDetailLoadingId" :error="detailError" />
</template>

<script setup>
import { reactive, ref, computed, onMounted, onBeforeUnmount, nextTick, watch } from "vue";
import { useGSCKeywordsStore } from "../../../store/useGSCKeywordsStore";
import { storeToRefs } from "pinia";
import { Chart, registerables } from "chart.js";
import TabsSwitch from "../../common/TabsSwitch.vue";
import axios from "axios";
import KeywordDetailModal from '../keywords/KeywordDetailModal.vue'
import { useAuthStore } from '@/store/auth';



Chart.register(...registerables);

// Store
const gscKw = useGSCKeywordsStore();
const { kphSeries, movementSeries, keywords, movementDetails, movementCounts, keywordSummary, apiPayloads } = storeToRefs(gscKw);

// Tabs
const allTabs = [
  { key: "organic", name: "Organic Keywords" },
  { key: "movements", name: "Keyword Movements" },
  // { key: "cannibalization", name: "Keyword Cannibalization" },
];


const activeTab = ref("organic");
const openPagesForId = ref(null);

const authStore = useAuthStore();
const movementChartError = ref("");
const movementDetailsError = ref("");

const siteGateError = ref("");
const isCheckingSite = ref(false);

function norm(u) {
  try {
    const url = new URL(u);
    const host = url.hostname.replace(/^www\./, "").toLowerCase();
    let path = url.pathname.endsWith("/") ? url.pathname : url.pathname + "/";
    return `${url.protocol}//${host}${path}`;
  } catch {
    return String(u || "").replace(/^https?:\/\//i, "").replace(/^www\./, "").toLowerCase().replace(/\/?$/, "/");
  }
}

async function canCallApis() {
  if (!authStore.user?.gsc_connected) {
    console.log("GSC not connected, skipping API calls.");
    return false;
  }
  const allowed = await ensureSiteAllowed();
  if (!allowed) {
    console.log("Site not allowed in GSC, blocking API calls.");
  }
  return allowed;
}


async function ensureSiteAllowed() {
  siteGateError.value = "";
  isCheckingSite.value = true;
  try {
    const token = authStore.token || localStorage.getItem("token");
    const { data } = await axios.get("/api/gsc/sites", {
      headers: { Accept: "application/json", Authorization: `Bearer ${token}` },
    });
    const ok = data?.success === true;
    const sites = Array.isArray(data?.sites) ? data.sites : [];
    const projectUrl = SITE_URL;
    const match =
      ok &&
      projectUrl &&
      sites.some((s) => matchesGscSite(s.url, projectUrl));
    if (!match) {
      siteGateError.value = "You do not have access to this site in Google Search Console. Please ensure the site is verified and you have the necessary permissions.";
      // distributionError.value = siteGateError.value;
      // movementChartError.value = siteGateError.value;
      // movementDetailsError.value = siteGateError.value;
      // keywordsError.value = siteGateError.value;
    }
    return !!match;
  } catch (e) {
    siteGateError.value = "Something went wrong while checking your connected sites. Please try again.";
    // distributionError.value = siteGateError.value;
    // movementChartError.value = siteGateError.value;
    // movementDetailsError.value = siteGateError.value;
    // keywordsError.value = siteGateError.value;
    return false;
  } finally {
    isCheckingSite.value = false;
  }
}
//view button modal
const isModalOpen = ref(false)
const selectedKeyword = ref(null)

// Countries
const countries = [
  { name: "United States", code: "US", flag: "us" },
  { name: "Canada", code: "CA", flag: "ca" },
];
const selectedCountry = ref(countries[0]);
const isCountryDropdownOpen = ref(false);

// Date Picker
const isDatePickerOpen = ref(false);
const selectedDateOption = ref("Last Month");
const customStartDate = ref("");
const customEndDate = ref("");
const dateOptions = [
  { label: "Last Month", days: 30 },
  { label: "Last 3 Months", days: 90 },
  { label: "Last 6 Months", days: 180 },
  { label: "Last 1 Year", days: 365 },
  { label: "Custom Range", days: null },
];

// Local loading & errors
const isLoadingDistribution = ref(false);
const distributionError = ref("");
const isLoadingMovements = ref(false);
const movementError = ref("");
const isLoadingKeywords = ref(false);
const keywordsError = ref("");

// Movement details loading
const isLoadingMovementDetails = ref(false);
const hasLoadedMovementData = ref(false);


// Charts
const mainChart = ref(null);
const numberChart = ref(null);
const movementChart = ref(null);
const cannibalizationChart = ref(null);
let mainChartInstance = null;
let numberChartInstance = null;
let movementChartInstance = null;
let cannibalizationChartInstance = null;


const selectedKeywordDetail = ref(null)
const isDetailLoadingId = ref(null)
const detailError = ref("")


function basePayloadForActiveTab() {
  const ap = apiPayloads?.value || {};
  if (activeTab.value === "organic") return ap?.keywords?.payload || null;
  if (activeTab.value === "movements") return ap?.movementDetails?.payload || null;
  return null;
}

// UI state
const chartTab = ref("position");

// ------- FILTERS (dropdown models) -------
const openFilter = ref(null); // which dropdown is open

const uiFilters = reactive({
  keyword: { mode: "contains", text: "" }, // contains | notcontains | starts | ends
  position: { preset: null, segment: null, from: null, to: null },
  traffic: { range: null, from: null, to: null }, // clicks
  impressions: { range: null, from: null, to: null },
  cpc: { from: null, to: null },
  watchlisted: { value: null }, // true | false | null
});

const positionPresets = [
  { key: "top3", label: "Top 3" },
  { key: "top10", label: "Top 10" },
  { key: "top20", label: "Top 20" },
  { key: "top50", label: "Top 50" },
];
const positionSegments = [
  { key: "seg_1", label: "#1" },
  { key: "seg_2_3", label: "#2 - 3" },
  { key: "seg_4_10", label: "#4 - 10" },
  { key: "seg_11_20", label: "#11 - 20" },
  { key: "seg_21_50", label: "#21 - 50" },
  { key: "seg_51_100", label: "#51 - 100" },
];

const trafficRanges = [
  { key: "r_100001_plus", label: "100,001+", min: 100001, max: Infinity },
  { key: "r_10001_100000", label: "10,001 - 100,000", min: 10001, max: 100000 },
  { key: "r_1001_10000", label: "1,001 - 10,000", min: 1001, max: 10000 },
  { key: "r_101_1000", label: "101 - 1,000", min: 101, max: 1000 },
  { key: "r_11_100", label: "11 - 100", min: 11, max: 100 },
  { key: "r_1_10", label: "1 - 10", min: 1, max: 10 },
];

const impressionRanges = [
  { key: "i_1000001_plus", label: "1,000,001+", min: 1000001, max: Infinity },
  { key: "i_100001_1000000", label: "100,001 - 1,000,000", min: 100001, max: 1000000 },
  { key: "i_10001_100000", label: "10,001 - 100,000", min: 10001, max: 100000 },
  { key: "i_1001_10000", label: "1,001 - 10,000", min: 1001, max: 10000 },
  { key: "i_101_1000", label: "101 - 1,000", min: 101, max: 1000 },
  { key: "i_0_100", label: "0 - 100", min: 0, max: 100 },
];

// toolbar
const toolbar = reactive({
  location: "Worldwide",
  dateRange: {
    startDate: new Date(Date.now() - 30 * 24 * 60 * 60 * 1000),
    endDate: new Date(),
    option: "Last Month",
  },
  isShare: true,
});

// Pagination (organic)
const pagination = reactive({
  page: 1,
  perPage: 50,
});

// Movement table pagination
const movementPagination = reactive({
  page: 1,
  perPage: 50,
});

// API endpoints
const DAILY_DIST_ENDPOINT = "/api/gsc/daily-keyword-distribution";
const MOVEMENTS_ENDPOINT = "/api/gsc/keyword-movements";
const MOVEMENT_DETAILS_ENDPOINT = "/api/gsc/keyword-movements-details";
const KEYWORDS_ENDPOINT = "/api/gsc/keywords";

const SITE_URL = authStore.user?.project_url;
// const SITE_URL = 'https://speedygarageservices.com/'

const KEYWORD_DETAIL_ENDPOINT = "/api/gsc/keyword-detail"

// --- Derived Data ---
const keywordData = computed(() => keywords.value || []);



// ---- URL helpers (robust) ----
function stripOuterQuotes(s) {
  return String(s ?? "").trim().replace(/^['"]+|['"]+$/g, "");
}

function hostFromAnyUrl(u) {
  const raw = stripOuterQuotes(u);
  try {
    const url = new URL(raw);
    return url.hostname.replace(/^www\./i, "").toLowerCase();
  } catch {
    return raw
      .replace(/^https?:\/\//i, "")
      .replace(/^www\./i, "")
      .replace(/[\/?#"].*$/, "")
      .toLowerCase();
  }
}

function matchesGscSite(gscSiteUrl, projectUrl) {
  const site = stripOuterQuotes(gscSiteUrl);
  const projectHost = hostFromAnyUrl(projectUrl);

  // Support GSC domain property (e.g. "sc-domain:example.com")
  if (/^sc-domain:/i.test(site)) {
    const domain = site.replace(/^sc-domain:/i, "").toLowerCase();
    return (
      projectHost === domain ||
      projectHost.endsWith("." + domain)
    );
  }

  const siteHost = hostFromAnyUrl(site);
  return siteHost === projectHost;
}


// ------------ Filtering logic ------------
function inRange(value, min, max) {
  if (min != null && value < min) return false;
  if (max != null && value > max) return false;
  return true;
}
function matchKeyword(text, filter) {
  if (!filter.text) return true;
  const t = String(text || "").toLowerCase();
  const q = String(filter.text || "").toLowerCase();
  switch (filter.mode) {
    case "notcontains":
      return !t.includes(q);
    case "starts":
      return t.startsWith(q);
    case "ends":
      return t.endsWith(q);
    case "contains":
    default:
      return t.includes(q);
  }
}
function matchPosition(pos, f) {
  const p = Number(pos) || 0;
  if (f.preset) {
    const map = { top3: [1, 3], top10: [1, 10], top20: [1, 20], top50: [1, 50] };
    const [a, b] = map[f.preset] || [];
    if (a != null && b != null) return inRange(p, a, b);
  }
  if (f.segment) {
    const map = {
      seg_1: [1, 1],
      seg_2_3: [2, 3],
      seg_4_10: [4, 10],
      seg_11_20: [11, 20],
      seg_21_50: [21, 50],
      seg_51_100: [51, 100],
    };
    const [a, b] = map[f.segment] || [];
    if (a != null && b != null) return inRange(p, a, b);
  }
  if (f.from != null || f.to != null) {
    return inRange(p, f.from ?? -Infinity, f.to ?? Infinity);
  }
  return true;
}
function matchBucket(value, bucket, from, to, rangeList) {
  if (bucket) {
    const found = (rangeList || []).find((r) => r.key === bucket);
    if (found) return inRange(value, found.min, found.max);
  }
  if (from != null || to != null) return inRange(value, from ?? -Infinity, to ?? Infinity);
  return true;
}

const filteredData = computed(() => {
  return keywordData.value.filter((item) => {
    if (!matchKeyword(item.keyword, uiFilters.keyword)) return false;
    if (!matchPosition(item.position, uiFilters.position)) return false;

    // Traffic (use clicks)
    if (!matchBucket(Number(item.clicks) || 0, uiFilters.traffic.range, uiFilters.traffic.from, uiFilters.traffic.to, trafficRanges)) return false;

    // Impressions
    if (!matchBucket(Number(item.impressions) || 0, uiFilters.impressions.range, uiFilters.impressions.from, uiFilters.impressions.to, impressionRanges)) return false;

    // CPC
    if (uiFilters.cpc.from != null || uiFilters.cpc.to != null) {
      const cpcVal = Number(item.cpc) || 0;
      if (!inRange(cpcVal, uiFilters.cpc.from ?? -Infinity, uiFilters.cpc.to ?? Infinity)) return false;
    }

    // Watchlisted
    if (uiFilters.watchlisted.value != null) {
      if (Boolean(item.isWatchlisted) !== uiFilters.watchlisted.value) return false;
    }

    return true;
  });
});

const totalPages = computed(() => Math.max(1, Math.ceil(filteredData.value.length / pagination.perPage)));
const pagedData = computed(() => {
  const start = (pagination.page - 1) * pagination.perPage;
  return filteredData.value.slice(start, start + pagination.perPage);
});
const startIndex = computed(() => (pagination.page - 1) * pagination.perPage);
const endIndex = computed(() => Math.min(pagination.page * pagination.perPage, filteredData.value.length));
const visiblePages = computed(() => {
  const pages = totalPages.value;
  if (pages <= 7) return Array.from({ length: pages }, (_, i) => i + 1);
  const p = pagination.page;
  const range = new Set([1, 2, p - 1, p, p + 1, pages - 1, pages].filter((x) => x >= 1 && x <= pages));
  return Array.from(range).sort((a, b) => a - b);
});

// Applied filter chips (labels like your screenshot)
const appliedFilterChips = computed(() => {
  const chips = [];

  if (uiFilters.keyword.text) {
    const modeMap = { contains: "Contains", notcontains: "Doesn’t contain", starts: "Starts with", ends: "Ends with" };
    chips.push({ key: "keyword", label: `Keyword: <b>${modeMap[uiFilters.keyword.mode]}</b> “${escapeHtml(uiFilters.keyword.text)}”` });
  }

  // Position
  if (uiFilters.position.preset || uiFilters.position.segment || uiFilters.position.from != null || uiFilters.position.to != null) {
    let label = "Position: ";
    if (uiFilters.position.preset) {
      const map = { top3: "Top 3", top10: "Top 10", top20: "Top 20", top50: "Top 50" };
      label += `<b>${map[uiFilters.position.preset]}</b>`;
    } else if (uiFilters.position.segment) {
      const map = { seg_1: "#1", seg_2_3: "#2 - 3", seg_4_10: "#4 - 10", seg_11_20: "#11 - 20", seg_21_50: "#21 - 50", seg_51_100: "#51 - 100" };
      label += `<b>${map[uiFilters.position.segment]}</b>`;
    } else {
      const a = uiFilters.position.from ?? "Min";
      const b = uiFilters.position.to ?? "Max";
      label += `<b>${a} - ${b}</b>`;
    }
    chips.push({ key: "position", label });
  }

  // Traffic
  if (uiFilters.traffic.range || uiFilters.traffic.from != null || uiFilters.traffic.to != null) {
    let text = "";
    if (uiFilters.traffic.range) {
      text = rangeLabel(trafficRanges.find((r) => r.key === uiFilters.traffic.range));
    } else {
      const a = uiFilters.traffic.from ?? "Min";
      const b = uiFilters.traffic.to ?? "Max";
      text = `${formatNumberShort(a)} - ${formatNumberShort(b)}`;
    }
    chips.push({ key: "traffic", label: `Traffic: <b>${text}</b>` });
  }

  // Impressions
  if (uiFilters.impressions.range || uiFilters.impressions.from != null || uiFilters.impressions.to != null) {
    let text = "";
    if (uiFilters.impressions.range) {
      text = rangeLabel(impressionRanges.find((r) => r.key === uiFilters.impressions.range), true);
    } else {
      const a = uiFilters.impressions.from ?? "Min";
      const b = uiFilters.impressions.to ?? "Max";
      text = `${formatNumberShort(a)} - ${formatNumberShort(b)}`;
    }
    chips.push({ key: "impressions", label: `Impressions: <b>${text}</b>` });
  }

  // CPC
  if (uiFilters.cpc.from != null || uiFilters.cpc.to != null) {
    const a = uiFilters.cpc.from ?? "Min";
    const b = uiFilters.cpc.to ?? "Max";
    chips.push({ key: "cpc", label: `CPC: <b>${a} - ${b}</b>` });
  }

  // Watchlisted
  if (uiFilters.watchlisted.value != null) {
    chips.push({ key: "watchlisted", label: `Watchlisted: <b>${uiFilters.watchlisted.value ? "Yes" : "No"}</b>` });
  }

  return chips;
});

function normalizeKeywordDetail(api) {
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
    keyword: api.keyword || "",
    country: api.country || "",
    dateRange: api.date_range || null,
    // raw rows you can render as a table
    history,
    // ready-to-plot series (optional)
    series: {
      labels,
      clicks: history.map(h => h.clicks),
      impressions: history.map(h => h.impressions),
      ctr: history.map(h => h.ctr),
      position: history.map(h => h.position),
    },
    summary: {
      totalClicks:
        Number(api?.summary?.total_clicks) ||
        history.reduce((s, h) => s + h.clicks, 0),
      totalImpressions:
        Number(api?.summary?.total_impressions) ||
        history.reduce((s, h) => s + h.impressions, 0),
      avgCtr:
        api?.summary?.avg_ctr != null
          ? Number(api.summary.avg_ctr)
          : (history.length
            ? history.reduce((s, h) => s + h.ctr, 0) / history.length
            : 0),
      avgPosition:
        api?.summary?.avg_position != null
          ? Number(api.summary.avg_position)
          : (history.length
            ? history.reduce((s, h) => s + h.position, 0) / history.length
            : 0),
    },
    currentMetrics: api.current_metrics || null,
    serp: Array.isArray(api.serp_overview) ? api.serp_overview : [],
  };
}


const viewKeywordDetails = async (row) => {
  const base = basePayloadForActiveTab();
  const fallback = {
    site_url: SITE_URL,
    start_date: toolbar.dateRange.startDate.toISOString().split("T")[0],
    end_date: toolbar.dateRange.endDate.toISOString().split("T")[0],
    country: getCountryCode(selectedCountry.value),
  };
  const payload = { ...(base || fallback), keyword: row.keyword };

  // 👇 open modal immediately + show loader inside it
  selectedKeyword.value = row;
  selectedKeywordDetail.value = null;
  detailError.value = "";
  isModalOpen.value = true;
  isDetailLoadingId.value = row.id; // this drives :loading on the modal

  try {
    const token = localStorage.getItem("token");
    const headers = token ? { Authorization: `Bearer ${token}` } : {};
    const { data } = await axios.post(KEYWORD_DETAIL_ENDPOINT, payload, {
      headers: { Accept: "application/json", "Content-Type": "application/json", ...headers },
    });

    // map/normalize just the bits you want (historical_data + helpers)
    const api = data?.data ?? data ?? null;
    selectedKeywordDetail.value = normalizeKeywordDetail(api);
  } catch (e) {
    detailError.value = e?.response?.data?.message || e.message || " We couldn’t refresh the trend right now. Please try again in a few minutes";
  } finally {
    isDetailLoadingId.value = null; // modal stops showing its loader
  }
};


const closeModal = () => {
  isModalOpen.value = false;
  selectedKeyword.value = null;
  selectedKeywordDetail.value = null;
  detailError.value = "";
}
const viewMovementDetails = (movement) => viewKeywordDetails(movement);

function togglePagesPopover(item) {
  openPagesForId.value = openPagesForId.value === item.id ? null : item.id;
}
function closePagesPopover() {
  openPagesForId.value = null;
}

const handleKeydown = (e) => {
  if (e.key === "Escape") closePagesPopover();
};

function clearFilterKey(key) {
  switch (key) {
    case "keyword":
      uiFilters.keyword.text = "";
      uiFilters.keyword.mode = "contains";
      break;
    case "position":
      uiFilters.position.preset = null;
      uiFilters.position.segment = null;
      uiFilters.position.from = null;
      uiFilters.position.to = null;
      break;
    case "traffic":
      uiFilters.traffic.range = null;
      uiFilters.traffic.from = null;
      uiFilters.traffic.to = null;
      break;
    case "impressions":
      uiFilters.impressions.range = null;
      uiFilters.impressions.from = null;
      uiFilters.impressions.to = null;
      break;
    case "cpc":
      uiFilters.cpc.from = null;
      uiFilters.cpc.to = null;
      break;
    case "watchlisted":
      uiFilters.watchlisted.value = null;
      break;
  }
}

function rangeLabel(r, isImpression = false) {
  if (!r) return "";
  const a = formatNumberShort(r.min);
  const b = r.max === Infinity ? "Max" : formatNumberShort(r.max);
  return `${a} - ${b}`;
}

function formatNumberShort(n) {
  if (n === "Min" || n === "Max") return n;
  const v = Number(n);
  if (!isFinite(v)) return "";
  if (v >= 1_000_000) return (v / 1_000_000).toFixed(0) + "M";
  if (v >= 1_000) return (v / 1_000).toFixed(0) + "K";
  return String(v);
}

function escapeHtml(s) {
  return String(s).replace(/[&<>"']/g, (m) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;" }[m]));
}

// Stats for top cards
const keywordStats = computed(() => ({
  total: Number(keywordSummary.value.total) || 0,
  change: 0,
  top3: Number(keywordSummary.value.top3) || 0,
  traffic: keywordSummary.value.traffic == null ? null : Number(keywordSummary.value.traffic),
}));


const pct = (from, to) => {
  const a = Number(from) || 0,
    b = Number(to) || 0;
  if (a <= 0 && b <= 0) return "0%";
  if (a <= 0) return "+∞%";
  const v = ((b - a) / a) * 100;
  const sign = v >= 0 ? "+" : "";
  return `${sign}${Math.round(v)}%`;
};

function buildKPHSeriesFromDaily(daily) {
  const labels = [];
  const highest = [];
  const hyperTraffic = [];
  const traffic = [];
  const striking = [];
  const developmental = [];
  const deepTraffic = [];
  const totals = [];

  (daily || []).forEach((row) => {
    const p1 = Number(row?.distribution?.position_1) || 0;
    const p23 = Number(row?.distribution?.position_2_3) || 0;
    const p4_10 = Number(row?.distribution?.position_4_10) || 0;
    const p11_20 = Number(row?.distribution?.position_11_20) || 0;
    const p21_50 = Number(row?.distribution?.position_21_50) || 0;
    const p51_100 = Number(row?.distribution?.position_51_100) || 0;

    labels.push(new Date(row.date).toLocaleDateString("en-US", { month: "short", day: "numeric" }));
    totals.push(Number(row?.total_keywords) || 0);

    highest.push(p1);
    hyperTraffic.push(p23);
    traffic.push(p4_10);
    striking.push(p11_20);
    developmental.push(p21_50);
    deepTraffic.push(p51_100);
  });

  return { labels, highest, hyperTraffic, traffic, striking, developmental, deepTraffic, totals };
}

// --- API calls ---
const getCountryCode = (country) => ({ US: "usa", CA: "can" }[country?.code] || "usa");
const retryKPH = () => fetchKPHFromApi();


const fetchKPHFromApi = async () => {
  if (!(await canCallApis())) return;
  isLoadingDistribution.value = true;
  distributionError.value = "";
  try {
    const payload = {
      site_url: SITE_URL,
      start_date: toolbar.dateRange.startDate.toISOString().split("T")[0],
      end_date: toolbar.dateRange.endDate.toISOString().split("T")[0],
      country: getCountryCode(selectedCountry.value),
    };
    const token = localStorage.getItem("token");
    const headers = token ? { Authorization: `Bearer ${token}` } : {};

    const { data } = await axios.post(DAILY_DIST_ENDPOINT, payload, {
      headers: { Accept: "application/json", "Content-Type": "application/json", ...headers },
    });

    const series = buildKPHSeriesFromDaily(Array.isArray(data?.daily_distribution) ? data.daily_distribution : []);
    gscKw.saveKPH(series);
    updateLegendFromSeries(series);

    await nextTick();
    if (activeTab.value === "organic") {
      chartTab.value === "position" ? createMainChart() : createNumberChart();
    }
  } catch (e) {
    distributionError.value = e?.response?.data?.message || e.message || "We couldn’t refresh the trend right now. Please try again in a few minutes";
    gscKw.saveKPH({ labels: [], highest: [], hyperTraffic: [], traffic: [], striking: [], developmental: [], deepTraffic: [], totals: [] });
    await nextTick();
    createMainChart();
  } finally {
    isLoadingDistribution.value = false;
  }
};

const fetchMovementsFromApi = async () => {
  isLoadingMovements.value = true;
  movementChartError.value = ""; try {
    const payload = {
      site_url: SITE_URL,
      start_date: toolbar.dateRange.startDate.toISOString().split("T")[0],
      end_date: toolbar.dateRange.endDate.toISOString().split("T")[0],
      country: getCountryCode(selectedCountry.value),
    };
    const token = localStorage.getItem("token");
    const headers = token ? { Authorization: `Bearer ${token}` } : {};

    const { data } = await axios.post(MOVEMENTS_ENDPOINT, payload, {
      headers: { Accept: "application/json", "Content-Type": "application/json", ...headers },
    });

    const rows = Array.isArray(data?.daily_movements) ? data.daily_movements : [];
    const labels = rows.map((r) => new Date(r.date).toLocaleDateString("en-US", { month: "short", day: "numeric" }));
    const series = {
      labels,
      new: rows.map((r) => +r.new || 0),
      improved: rows.map((r) => +r.improved || 0),
      declined: rows.map((r) => -Math.abs(+r.declined || 0)),
      lost: rows.map((r) => -Math.abs(+r.lost || 0)),
      stable: rows.map((r) => +r.stable || 0),
    };

    gscKw.saveMovements(series);

    await nextTick();
    if (activeTab.value === "movements") createMovementChart();
  } catch (e) {
    movementChartError.value = e?.response?.data?.message || e.message || "We couldn’t refresh the trend right now. Please try again in a few minutes";
    gscKw.saveMovements({ labels: [], new: [], improved: [], declined: [], lost: [], stable: [] });
  } finally {
    isLoadingMovements.value = false;
  }
};

const fetchKeywordsFromApi = async () => {
  isLoadingKeywords.value = true;
  keywordsError.value = "";
  try {
    const payload = {
      site_url: SITE_URL,
      start_date: toolbar.dateRange.startDate.toISOString().split("T")[0],
      end_date: toolbar.dateRange.endDate.toISOString().split("T")[0],
      country: getCountryCode(selectedCountry.value),
    };

    gscKw.saveApiPayload('keywords', payload);
    const token = localStorage.getItem("token");
    const headers = token ? { Authorization: `Bearer ${token}` } : {};

    const { data } = await axios.post(KEYWORDS_ENDPOINT, payload, {
      headers: { Accept: "application/json", "Content-Type": "application/json", ...headers },
    });

    const apiKeywords = Array.isArray(data?.data?.keywords) ? data.data.keywords : [];

    gscKw.saveKeywordSummary({
      total:
        Number(data?.data?.summary?.total_keywords) ||
        apiKeywords.length ||
        0,
      top3:
        Number(data?.data?.summary?.keywords_top_3) ||
        apiKeywords.filter((k) => Number(k.position) <= 3).length ||
        0,
      traffic:
        data?.data?.summary?.traffic != null
          ? Number(data.data.summary.traffic)
          : null,
    });

    const mapped = apiKeywords.map((r, i) => ({
      id: i + 1,
      keyword: r.keyword ?? "",
      clicks: Number(r.clicks) || 0,
      impressions: Number(r.impressions) || 0,
      ctr: Number(r.ctr) || 0,
      position: Number(r.position) || 0,

      // URL display helpers
      topPage: r.top_page || "",
      pagesCount: Number(r.ranking_pages) || (Array.isArray(r.pages) ? r.pages.length : 0),
      pages: Array.isArray(r.pages) ? r.pages : [],

      // remaining columns (placeholders)
      cpc: 0,
      msv: 0,
      potentialTraffic: 0,
      potentialTrafficValue: 0,
      isWatchlisted: false,
      searchIntent: "-",
    }));

    gscKw.saveKeywords(mapped);
    pagination.page = 1;
  } catch (e) {
    keywordsError.value = e?.response?.data?.message || e.message || "We couldn’t refresh the trend right now. Please try again in a few minutes";
    gscKw.saveKeywords([]);
    keywordSummary.total_keywords = 0;
    keywordSummary.keywords_top_3 = 0;
  } finally {
    isLoadingKeywords.value = false;
  }
};


// Watch for country changes
watch(selectedCountry, async (newCountry, oldCountry) => {
  if (!authStore.user?.gsc_connected) {
    console.log("GSC not connected, skipping country change API calls.");
    return;
  }

  const allowed = await ensureSiteAllowed();
  if (!allowed) return;

  if (oldCountry && newCountry.code !== oldCountry.code) {
    console.log("Country changed, refreshing data...");
    await refreshActiveTab();
  }
});

watch(
  () => toolbar.dateRange,
  async (newRange, oldRange) => {
    if (!authStore.user?.gsc_connected) {
      console.log("GSC not connected, skipping date change API calls.");
      return;
    }

    const startChanged = newRange.startDate?.getTime() !== oldRange?.startDate?.getTime();
    const endChanged = newRange.endDate?.getTime() !== oldRange?.endDate?.getTime();

    if (oldRange && (startChanged || endChanged)) {
      console.log("Date range changed, refreshing data...");
      await refreshActiveTab();
    }
  },
  { deep: true }
);


const movementTabs = [
  { key: "new", label: "New" },
  { key: "improved", label: "Improved" },
  { key: "declined", label: "Declined" },
  { key: "lost", label: "Lost" },
];
const activeMovementTab = ref("new");

async function fetchMovementDetails() {
  isLoadingMovementDetails.value = true;
  movementDetailsError.value = ""; try {
    const payload = {
      site_url: SITE_URL,
      start_date: toolbar.dateRange.startDate.toISOString().split("T")[0],
      end_date: toolbar.dateRange.endDate.toISOString().split("T")[0],
      country: getCountryCode(selectedCountry.value),
    };
    gscKw.saveApiPayload('movementDetails', payload);

    const token = localStorage.getItem("token");
    const headers = token ? { Authorization: `Bearer ${token}` } : {};

    const { data } = await axios.post(MOVEMENT_DETAILS_ENDPOINT, payload, {
      headers: { Accept: "application/json", "Content-Type": "application/json", ...headers },
    });

    const d = data?.data || {};
    gscKw.saveMovementDetails(
      {
        new: Array.isArray(d.new) ? d.new : [],
        improved: Array.isArray(d.improved) ? d.improved : [],
        declined: Array.isArray(d.declined) ? d.declined : [],
        lost: Array.isArray(d.lost) ? d.lost : [],
      },
      {
        new: Number(d?.summary?.new_count),
        improved: Number(d?.summary?.improved_count),
        declined: Number(d?.summary?.declined_count),
        lost: Number(d?.summary?.lost_count),
      }
    );

    movementPagination.page = 1;
  } catch (e) {
    movementDetailsError.value = e?.response?.data?.message || e.message || "We couldn’t refresh the trend right now. Please try again in a few minutes!";
    gscKw.saveMovementDetails({ new: [], improved: [], declined: [], lost: [] }, { new: 0, improved: 0, declined: 0, lost: 0 });
  } finally {
    isLoadingMovementDetails.value = false;
  }
}


// map movement detail record -> table row
function mapMovementRow(r, i) {
  return {
    id: i + 1,
    keyword: r.keyword || "",
    position: Number(r.current_position) || 0,
    clicks: Number(r.current_clicks) || 0,
    impressions: Number(r.current_impressions) || 0,
    ctr: Number(r.current_ctr) || 0,
    topPage: r.top_page || "",
    pagesCount: Number(r.page_count) || (Array.isArray(r.pages) ? r.pages.length : 0),
    pages: Array.isArray(r.pages) ? r.pages : [],
  };
}

const movementFilteredRows = computed(() => {
  const list = movementDetails.value[activeMovementTab.value] || [];
  return list.map(mapMovementRow).filter((row) => {
    if (!matchKeyword(row.keyword, uiFilters.keyword)) return false;
    if (!matchPosition(row.position, uiFilters.position)) return false;

    // clicks -> "Traffic" filter
    if (!matchBucket(Number(row.clicks) || 0, uiFilters.traffic.range, uiFilters.traffic.from, uiFilters.traffic.to, trafficRanges)) return false;

    // impressions
    if (!matchBucket(Number(row.impressions) || 0, uiFilters.impressions.range, uiFilters.impressions.from, uiFilters.impressions.to, impressionRanges)) return false;

    // CPC (not present on movement rows, safe no-op unless filter is set)
    if (uiFilters.cpc.from != null || uiFilters.cpc.to != null) {
      const cpcVal = Number(row.cpc) || 0;
      if (!inRange(cpcVal, uiFilters.cpc.from ?? -Infinity, uiFilters.cpc.to ?? Infinity)) return false;
    }

    // Watchlisted (also safe no-op)
    if (uiFilters.watchlisted.value != null) {
      if (Boolean(row.isWatchlisted) !== uiFilters.watchlisted.value) return false;
    }

    return true;
  });
});

const movementTotalPages = computed(() => Math.max(1, Math.ceil(movementFilteredRows.value.length / movementPagination.perPage)));
const movementPagedRows = computed(() => {
  const start = (movementPagination.page - 1) * movementPagination.perPage;
  return movementFilteredRows.value.slice(start, start + movementPagination.perPage);
});
const movementStartIndex = computed(() => (movementPagination.page - 1) * movementPagination.perPage);
const movementEndIndex = computed(() => Math.min(movementPagination.page * movementPagination.perPage, movementFilteredRows.value.length));
const movementVisiblePages = computed(() => {
  const pages = movementTotalPages.value;
  if (pages <= 7) return Array.from({ length: pages }, (_, i) => i + 1);
  const p = movementPagination.page;
  const range = new Set([1, 2, p - 1, p, p + 1, pages - 1, pages].filter((x) => x >= 1 && x <= pages));
  return Array.from(range).sort((a, b) => a - b);
});

// --- UI helpers ---
function updateLegendFromSeries(series) {
  const first = 0;
  const last = Math.max(0, (series.labels || []).length - 1);
  ["highest", "hyperTraffic", "traffic", "striking", "developmental", "deepTraffic"].forEach((key) => {
    const arr = series[key] || [];
    const firstVal = arr[first] ?? 0;
    const lastVal = arr[last] ?? 0;
    const item = legendItems.find((l) => l.key === key);
    if (item) {
      item.value = String(lastVal);
      item.change = pct(firstVal, lastVal);
    }
  });
}

const toggleCountryDropdown = () => (isCountryDropdownOpen.value = !isCountryDropdownOpen.value);
const selectCountry = (country) => {
  selectedCountry.value = country;
  isCountryDropdownOpen.value = false;
};

const toggleDatePicker = () => (isDatePickerOpen.value = !isDatePickerOpen.value);
const selectDateOption = (option) => {
  if (option.label === "Custom Range") {
    selectedDateOption.value = "Custom Range";
    return;
  }
  selectedDateOption.value = option.label;
  const endDate = new Date();
  const startDate = new Date();
  startDate.setDate(startDate.getDate() - option.days);
  toolbar.dateRange = {
    startDate: startDate,
    endDate: endDate,
    option: option.label
  };

  isDatePickerOpen.value = false;
};
const isSelectedDateOption = (option) => selectedDateOption.value === option.label;
const formatDateRange = () => (selectedDateOption.value === "Custom Range" ? `${customStartDate.value} - ${customEndDate.value}` : selectedDateOption.value);
const applyCustomDateRange = () => {
  if (!customStartDate.value || !customEndDate.value) return;
  toolbar.dateRange = {
    startDate: new Date(customStartDate.value),
    endDate: new Date(customEndDate.value),
    option: "Custom Range"
  };
  isDatePickerOpen.value = false;
};
const cancelDatePicker = () => {
  isDatePickerOpen.value = false;
};

// Filters helpers (UI)
function toggleFilter(key) {
  openFilter.value = openFilter.value === key ? null : key;
}
function applyAndClose() {
  pagination.page = 1;
  movementPagination.page = 1; // ensure movements table resets too
  openFilter.value = null;
}
function selectPositionPreset(key) {
  uiFilters.position.preset = key;
  uiFilters.position.segment = null;
  uiFilters.position.from = null;
  uiFilters.position.to = null;
}
function selectPositionSegment(key) {
  uiFilters.position.segment = key;
  uiFilters.position.preset = null;
  uiFilters.position.from = null;
  uiFilters.position.to = null;
}
function selectTrafficRange(key) {
  uiFilters.traffic.range = key;
  uiFilters.traffic.from = null;
  uiFilters.traffic.to = null;
}
function selectImpressionsRange(key) {
  uiFilters.impressions.range = key;
  uiFilters.impressions.from = null;
  uiFilters.impressions.to = null;
}

const handleDocClick = (e) => {
  if (isCountryDropdownOpen.value && !e.target.closest(".country-selector-container")) isCountryDropdownOpen.value = false;
  if (isDatePickerOpen.value && !e.target.closest(".date-picker-container")) isDatePickerOpen.value = false;
  if (openFilter.value && !e.target.closest(".filter-dropdown")) openFilter.value = null;
  if (openPagesForId.value && !e.target.closest(".pages-tooltip-container")) {
    closePagesPopover();
  }
};

// Check if data is available in the store and if API calls are necessary
const isDataAvailable = computed(() => {
  return (
    (gscKw.kphSeries?.labels.length > 0 || gscKw.keywords?.length > 0) &&
    (gscKw.movementDetails?.new.length > 0 ||
      gscKw.movementDetails?.improved.length > 0 ||
      gscKw.movementDetails?.declined.length > 0 ||
      gscKw.movementDetails?.lost.length > 0)
  );
});

// Legend config
const legendItems = reactive([
  { key: "highest", label: "Highest Rank", sublabel: "Position 1", color: "#F59E0B", value: "2", change: "+100%", visible: true },
  { key: "hyperTraffic", label: "Hyper Traffic", sublabel: "Position 2 - 3", color: "#F97316", value: "1", change: "+50%", visible: true },
  { key: "traffic", label: "Traffic", sublabel: "Position 4 - 10", color: "#EF4444", value: "3", change: "+200%", visible: true },
  { key: "striking", label: "Striking Distance", sublabel: "Position 11 - 20 (page 2)", color: "#EC4899", value: "2", change: "+100%", visible: true },
  { key: "developmental", label: "Developmental", sublabel: "Position 21 - 50 (page 3 - 5)", color: "#8B5CF6", value: "0", change: "+0%", visible: true },
  { key: "deepTraffic", label: "Deep Traffic", sublabel: "Position 51 - 100 (page 6 - 10)", color: "#3B82F6", value: "0", change: "+0%", visible: true },
]);

// Movements legend state
const movementLegend = reactive([
  { key: "new", label: "New", color: "#10B981", visible: true },
  { key: "improved", label: "Improved", color: "#34D399", visible: true },
  { key: "lost", label: "Lost", color: "#EF4444", visible: true },
  { key: "declined", label: "Declined", color: "#F87171", visible: true },
]);

const toggleMovementLegend = (key) => {
  const item = movementLegend.find((i) => i.key === key);
  if (!item) return;
  item.visible = !item.visible;
  if (movementChartInstance) {
    const dsIndex = movementChartInstance.data.datasets.findIndex((ds) => ds.label === item.label);
    if (dsIndex !== -1) {
      movementChartInstance.data.datasets[dsIndex].hidden = !item.visible;
      movementChartInstance.update();
    }
  }
};

// Charts
const createMainChart = () => {
  if (!mainChart.value) return;
  const s = kphSeries.value;
  const ctx = mainChart.value.getContext("2d");
  if (mainChartInstance) mainChartInstance.destroy();

  const order = [
    { key: "deepTraffic", label: "Deep Traffic" },
    { key: "developmental", label: "Developmental" },
    { key: "striking", label: "Striking Distance" },
    { key: "traffic", label: "Traffic" },
    { key: "hyperTraffic", label: "Hyper Traffic" },
    { key: "highest", label: "Highest Rank" },
  ];
  const visible = new Set(legendItems.filter((i) => i.visible).map((i) => i.key));
  const colorOf = (key) => legendItems.find((l) => l.key === key)?.color || "#999999";
  const posOf = (key) => legendItems.find((l) => l.key === key)?.sublabel || "";

  const datasets = order
    .filter((d) => visible.has(d.key))
    .map((d) => ({
      label: d.label,
      positionLabel: posOf(d.key),
      data: s[d.key] || [],
      backgroundColor: colorOf(d.key) + "66",
      borderColor: colorOf(d.key),
      borderWidth: 1,
      fill: true,
      tension: 0.15,
      pointRadius: 0,
      pointHoverRadius: 3,
    }));

  mainChartInstance = new Chart(ctx, {
    type: "line",
    data: { labels: s.labels, datasets },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: "index", intersect: false },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: "#111827",
          titleColor: "#F9FAFB",
          bodyColor: "#E5E7EB",
          borderColor: "#374151",
          borderWidth: 1,
          cornerRadius: 8,
          padding: 12,
          callbacks: {
            title: (items) => `Keyword Positions on ${items[0].label}`,
            label: (ctx) => `${ctx.dataset.positionLabel}: ${ctx.parsed.y}`,
          },
        },
      },
      scales: {
        x: { grid: { color: "#374151", drawBorder: false }, ticks: { color: "#9CA3AF", font: { size: 10 }, maxTicksLimit: 10 } },
        y: { beginAtZero: true, grid: { color: "#374151", drawBorder: false }, ticks: { color: "#9CA3AF", font: { size: 10 } } },
      },
      elements: { point: { radius: 0, hoverRadius: 4 } },
    },
  });
};

const createNumberChart = () => {
  if (!numberChart.value) return;
  const labels = kphSeries.value.labels || [];
  const totals = kphSeries.value.totals || [];
  const ctx = numberChart.value.getContext("2d");
  if (numberChartInstance) numberChartInstance.destroy();

  const maxY = totals.length ? Math.max(...totals) : 0;
  const niceMax = Math.ceil(maxY / 50) * 50 || 50;

  numberChartInstance = new Chart(ctx, {
    type: "line",
    data: {
      labels,
      datasets: [
        {
          data: totals,
          borderColor: "#8B5CF6",
          backgroundColor: "rgba(139, 92, 246, 0.2)",
          borderWidth: 2,
          fill: true,
          tension: 0.1,
          pointRadius: 0,
          pointHoverRadius: 4,
          pointHoverBackgroundColor: "#8B5CF6",
          pointHoverBorderColor: "#FFFFFF",
          pointHoverBorderWidth: 2,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: "index", intersect: false },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: "#1f2937",
          titleColor: "#F9FAFB",
          bodyColor: "#D1D5DB",
          borderColor: "#6B7280",
          borderWidth: 1,
          cornerRadius: 6,
          displayColors: false,
          callbacks: {
            title: (ctx) => ctx[0].label,
            label: (ctx) => `Total Keywords: ${Math.round(ctx.parsed.y)}`,
          },
        },
      },
      scales: {
        x: { grid: { color: "#374151", drawBorder: false }, ticks: { color: "#9CA3AF", font: { size: 10 }, maxTicksLimit: 8 } },
        y: { grid: { color: "#374151", drawBorder: false }, ticks: { color: "#9CA3AF", font: { size: 10 } }, beginAtZero: true, suggestedMax: niceMax },
      },
      elements: { point: { radius: 0, hoverRadius: 4 } },
    },
  });
};

const createMovementChart = () => {
  if (!movementChart.value) return;
  const s = movementSeries.value || {};
  const labels = s.labels || [];
  const ctx = movementChart.value.getContext("2d");
  if (movementChartInstance) movementChartInstance.destroy();
  if (!labels.length) return;

  const dsAll = [
    { key: "new", label: "New", data: s.new || [], color: "#10B981" },
    { key: "improved", label: "Improved", data: s.improved || [], color: "#34D399" },
    { key: "lost", label: "Lost", data: s.lost || [], color: "#EF4444" },
    { key: "declined", label: "Declined", data: s.declined || [], color: "#F87171" },
  ];

  const datasets = dsAll.map((d) => ({
    label: d.label,
    data: d.data,
    backgroundColor: d.color,
    borderColor: d.color,
    borderWidth: 0,
    hidden: !movementLegend.find((x) => x.key === d.key)?.visible,
  }));

  movementChartInstance = new Chart(ctx, {
    type: "bar",
    data: { labels, datasets },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: "index", intersect: false },
      scales: {
        x: {
          stacked: true,
          grid: { display: false, drawBorder: false },
          ticks: {
            color: "#9CA3AF",
            font: { size: 8 },
            maxTicksLimit: 12,
            callback: function (_, index) {
              const step = Math.ceil(labels.length / 12);
              return index % step === 0 ? labels[index] : "";
            },
          },
        },
        y: {
          stacked: true,
          grid: { color: "#374151", drawBorder: false },
          ticks: { color: "#9CA3AF", font: { size: 10 }, stepSize: 10 },
        },
      },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: "#1f2937",
          titleColor: "#F9FAFB",
          bodyColor: "#D1D5DB",
          borderColor: "#6B7280",
          borderWidth: 1,
          cornerRadius: 6,
          displayColors: true,
          callbacks: {
            title: (context) => context[0].label,
            label: (context) => `${context.dataset.label}: ${Math.abs(Math.round(context.parsed.y))}`,
          },
        },
      },
    },
  });
};

const createCannibalizationChart = () => {
  if (!cannibalizationChart.value) return;
  const ctx = cannibalizationChart.value.getContext("2d");
  if (cannibalizationChartInstance) cannibalizationChartInstance.destroy();

  const labels = [];
  const data = [];
  for (let i = 11; i >= 0; i--) {
    const date = new Date();
    date.setMonth(date.getMonth() - i);
    labels.push(date.toLocaleDateString("en-US", { month: "short", year: "2-digit" }));
    data.push(Math.max(0, Math.round(10 + Math.random() * 90)));
  }

  cannibalizationChartInstance = new Chart(ctx, {
    type: "line",
    data: {
      labels,
      datasets: [
        {
          data,
          borderColor: "#8B5CF6",
          backgroundColor: "rgba(139, 92, 246, 0.3)",
          borderWidth: 2,
          fill: true,
          tension: 0.4,
          pointRadius: 0,
          pointHoverRadius: 4,
          pointHoverBackgroundColor: "#8B5CF6",
          pointHoverBorderColor: "#FFFFFF",
          pointHoverBorderWidth: 2,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: "index", intersect: false },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: "#1f2937",
          titleColor: "#F9FAFB",
          bodyColor: "#D1D5DB",
          borderColor: "#6B7280",
          borderWidth: 1,
          cornerRadius: 6,
          displayColors: false,
          callbacks: {
            title: (context) => context[0].label,
            label: (context) => `Cannibalized Keywords: ${Math.round(context.parsed.y)}`,
          },
        },
      },
      scales: {
        x: { grid: { color: "#374151", drawBorder: false }, ticks: { color: "#9CA3AF", font: { size: 10 }, maxTicksLimit: 6 } },
        y: {
          grid: { color: "#374151", drawBorder: false },
          ticks: { color: "#9CA3AF", font: { size: 10 }, stepSize: 30, max: 120, maxTicksLimit: 5 },
          beginAtZero: true,
        },
      },
      elements: { point: { radius: 0, hoverRadius: 4 } },
    },
  });
};

// Legend toggle
const toggleLegend = (key) => {
  const item = legendItems.find((item) => item.key === key);
  if (item) {
    item.visible = !item.visible;
    createMainChart();
  }
};

// Pagination helpers (organic)
const gotoPage = (p) => {
  pagination.page = Math.min(totalPages.value, Math.max(1, p));
};
const nextPage = () => gotoPage(pagination.page + 1);
const prevPage = () => gotoPage(pagination.page - 1);

// Pagination helpers (movements)
const movementGotoPage = (p) => {
  movementPagination.page = Math.min(movementTotalPages.value, Math.max(1, p));
};
const movementNextPage = () => movementGotoPage(movementPagination.page + 1);
const movementPrevPage = () => movementGotoPage(movementPagination.page - 1);

// export tables functionality
// ---- CSV helpers ----
function csvEscape(v) {
  if (v === undefined || v === null) return '';
  const s = String(v);
  return /[",\n]/.test(s) ? `"${s.replace(/"/g, '""')}"` : s;
}
function toCSV(rows) {
  return rows.map(r => r.map(csvEscape).join(',')).join('\r\n');
}
function downloadCSV(csv, filename = 'export.csv') {
  const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = filename;
  a.click();
  URL.revokeObjectURL(url);
}
function dateRangeSlug() {
  const s = toolbar.dateRange.startDate?.toISOString().slice(0, 10) ?? '';
  const e = toolbar.dateRange.endDate?.toISOString().slice(0, 10) ?? '';
  return `${s}_to_${e}`;
}

const exportOrganic = () => {
  const headers = [
    'Keyword',
    'URL',
    'Search Intent',
    'Position',
    'Traffic (Clicks)',
    'Search Impressions',
    'CTR',
    'CPC',
    'MSV',
    'Potential Traffic',
    'Potential Traffic Value'
  ];

  const rows = filteredData.value.map(item => ([
    item.keyword ?? '',
    item.topPage ?? '',
    item.searchIntent ?? '-',
    Number(item.position ?? 0),
    Number(item.clicks ?? 0),
    Number(item.impressions ?? 0),
    Number(item.ctr ?? 0),
    item.cpc ?? '',
    item.msv ?? '',
    item.potentialTraffic ?? '',
    item.potentialTrafficValue ?? ''
  ]));

  const csv = toCSV([headers, ...rows]);
  downloadCSV(csv, `organic_keywords_${dateRangeSlug()}.csv`);
};

const exportMovements = () => {
  const headers = [
    'Keyword',
    'URL',
    'Search Intent',
    'Position',
    'Traffic (Clicks)',
    'Search Impressions',
    'CTR',
    'CPC',
    'MSV',
    'Potential Traffic',
    'Potential Traffic Value'
  ];

  const rows = movementFilteredRows.value.map(row => ([
    row.keyword ?? '',
    row.topPage ?? '',
    '-',
    Number(row.position ?? 0),
    Number(row.clicks ?? 0),
    Number(row.impressions ?? 0),
    Number(row.ctr ?? 0),
    '', '', '', ''
  ]));

  const csv = toCSV([headers, ...rows]);
  downloadCSV(csv, `keyword_movements_${activeMovementTab.value}_${dateRangeSlug()}.csv`);
};


// Reset pages on any filter change (both tables)
watch(
  uiFilters,
  () => {
    pagination.page = 1;
    movementPagination.page = 1;
  },
  { deep: true }
);

// When movement tab sub-tab changes, reset pagination
watch(activeMovementTab, () => {
  movementPagination.page = 1;
});

// Tab/chart switching
// Replace your current watch effect (around line 1750) with this:

watch([activeTab, chartTab], async ([tab, ctab], [oldTab, oldCtab]) => {
  if (!authStore.user?.gsc_connected) {
    console.log("GSC not connected, skipping watch-triggered API calls.");
    return;
  }

  const isMainTabChange = tab !== oldTab;

  if (isMainTabChange) {
    if (!(await canCallApis())) return;
  }

  if (tab === "organic" && ctab === "position") {
    await nextTick();
    if (!kphSeries.value.labels.length && !isLoadingDistribution.value && isMainTabChange) {
      await fetchKPHFromApi();
    }
    if (!keywords.value.length && !isLoadingKeywords.value && isMainTabChange) {
      await fetchKeywordsFromApi();
    }
    createMainChart();
  } else if (tab === "organic" && ctab === "numbers") {
    await nextTick();
    if (!kphSeries.value.labels.length && !isLoadingDistribution.value && isMainTabChange) {
      await fetchKPHFromApi();
    }
    createNumberChart();
  } else if (tab === "movements") {
    await nextTick();
    createMovementChart();
    if (!hasLoadedMovementData.value) {
      hasLoadedMovementData.value = true;
      await Promise.all([
        fetchMovementsFromApi(),
        fetchMovementDetails()
      ]);
    }
  } else if (tab === "cannibalization") {
    await nextTick();
    createCannibalizationChart();
  }
});

// Init
const initializeCharts = async () => {
  await nextTick();
  if (activeTab.value === "organic") {
    chartTab.value === "position" ? createMainChart() : createNumberChart();
  } else if (activeTab.value === "movements") {
    createMovementChart();
  } else if (activeTab.value === "cannibalization") {
    createCannibalizationChart();
  }
};

const refreshActiveTab = async () => {
  if (!(await canCallApis())) return;
  if (!authStore.user?.gsc_connected) {
    console.log("GSC not connected, skipping refreshActiveTab API calls.");
    return;
  }

  if (activeTab.value === "organic") {
    await Promise.all([fetchKPHFromApi(), fetchKeywordsFromApi()]);
  } else if (activeTab.value === "movements") {
    await Promise.all([fetchMovementsFromApi(), fetchMovementDetails()]);
  }
};

onBeforeUnmount(() => {
  document.removeEventListener("click", handleDocClick);
  document.removeEventListener("keydown", handleKeydown);
});

onMounted(async () => {
  gscKw.loadFromCache();

  const isDataAvailable =
    (gscKw.kphSeries?.labels.length > 0 || gscKw.keywords?.length > 0)
  if (!isDataAvailable) {
    try {
      if (authStore.user?.gsc_connected) {
        const allowed = await ensureSiteAllowed();
        if (allowed) {
          await Promise.all([fetchKPHFromApi(), fetchKeywordsFromApi()]);
        }
      } else {
        console.log("GSC not connected, skipping API calls.");
      }
    } catch (error) {
      console.error("Error fetching data:", error);
    }
  } else {
    console.log("Data is already available in the store.");
  }

  await nextTick();
  initializeCharts();
});




// Clear Filters -> reset all dropdown models
const clearFilters = () => {
  uiFilters.keyword.mode = "contains";
  uiFilters.keyword.text = "";
  uiFilters.position.preset = null;
  uiFilters.position.segment = null;
  uiFilters.position.from = null;
  uiFilters.position.to = null;
  uiFilters.traffic.range = null;
  uiFilters.traffic.from = null;
  uiFilters.traffic.to = null;
  uiFilters.impressions.range = null;
  uiFilters.impressions.from = null;
  uiFilters.impressions.to = null;
  uiFilters.cpc.from = null;
  uiFilters.cpc.to = null;
  uiFilters.watchlisted.value = null;
};
</script>

<style scoped>
.skeleton {
  position: relative;
  overflow: hidden;
  background-color: #E5E7EB;
}

.skeleton::after {
  content: "";
  position: absolute;
  inset: 0;
  transform: translateX(-100%);
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.6), transparent);
  animation: shimmer 1.1s infinite;
}

/* Keep native date picker; just hide its default icon so our SVG shows */
.date-input::-webkit-calendar-picker-indicator {
  opacity: 0;
  /* still clickable */
  cursor: pointer;
}

.date-input::-webkit-datetime-edit,
.date-input::-webkit-inner-spin-button,
.date-input::-webkit-clear-button {
  color: inherit;
}

.date-input {
  color-scheme: dark;
}

/* Firefox on dark bg */


@keyframes shimmer {
  100% {
    transform: translateX(100%);
  }
}
</style>

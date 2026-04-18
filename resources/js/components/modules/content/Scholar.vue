<template>
  <div class="min-h-screen">
    <!-- Header Section -->
    <div class="px-4 md:px-6 lg:px-10 py-4">
      <div class=" rounded-lg shadow-sm mb-6">
        <div class="mb-4">
          <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold text-gray-50 mb-2">Scholar</h1>
          <p class="text-gray-400 text-xs md:text-sm max-w-2xl">
            Analyze your page's content through advanced metrics, evaluating relevance, structure, and depth around a
            targeted keyword. Gain actionable insights to optimize for clarity, engagement, and search performance.
          </p>
        </div>

        <div class="grid grid-cols-1 gap-4 mb-4 max-w-2xl">
          <div>
            <label class="block text-sm font-semibold text-gray-50 mb-2">Target keyword</label>
            <MultiSelect
              v-model="selectedKeywords"
              placeholder="Select a keyword for your analysis"
              :max-selections="1"
              :has-error="!!keywordError"
              :error-message="keywordError"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-50 mb-2">Target page</label>
            <input v-model="targetPage" type="url" placeholder="Enter target page URL (e.g., https://example.com)"
              @input="sanitizeUrl"
              @blur="validateUrl"
              :class="[
                'w-full px-3 py-2 bg-transparent border border-[#515151] text-white rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent',
                urlError ? 'border-red-500' : 'border-gray-300'
              ]" />
            <p v-if="urlError" class="text-red-400 text-xs mt-1">{{ urlError }}</p>
          </div>
        </div>

        <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3 md:gap-4 max-w-2xl">
          <button @click="analyzePage" :disabled="!canAnalyze || isAnalyzing"
            class="flex items-center justify-center gap-2 px-4 md:px-6 py-2 bg-gradient-to-r from-[#2297FC] to-[#8448C8] !disabled:opacity-100 disabled:opacity-50 rounded-md disabled:cursor-not-allowed transition-colors whitespace-nowrap">
            <span class="text-sm md:text-base">{{ isAnalyzing ? 'Analyzing...' : 'Analyze page' }}</span>
            <svg v-if="!isAnalyzing" class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512">
              <path
                d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z" />
            </svg>
          </button>

          <div class="w-auto ml-3">
            <CountrySelector
              v-model="selectedCountry"
              v-model:open="countryDropdownOpen"
              :preferred-countries="['US', 'GB', 'CA']"
              :default-country="'US'"
              :enabled-flags="false"
              :enabled-country-code="false"
              class="w-40"
              height-class="h-[48px]"
            />
          </div>
        </div>
      </div>

      <!-- Results Section -->
      <div class="bg-[#131327] rounded-lg border-gray-900 border-t-0 overflow-hidden mb-5">
        <div class="p-3 md:p-4 lg:p-6 border-b border-[#2E2F40]">

         
          <!-- Filters -->
          <div class="flex flex-wrap gap-2 text-sm">
            <div class="relative"
                 @mouseenter="openSearchDropdownOnHover"
                 @mouseleave="closeSearchDropdownOnLeave">
              <button
                id="search-filter-btn"
                class="flex items-center gap-1 md:gap-2 px-2 md:px-3 py-1.5 md:py-2 text-xs md:text-sm border border-[#515151] bg-[#131327] text-white rounded-md hover:bg-[#2A2A3C]"
              >
                <svg class="w-3 h-3 md:w-4 md:h-4" fill="currentColor" viewBox="0 0 512 512">
                  <path d="M384 208A176 176 0 1 0 32 208a176 176 0 1 0 352 0zM343.3 366C307 397.2 259.7 416 208 416C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208c0 51.7-18.8 99-50 135.3L507.3 484.7c6.2 6.2 6.2 16.4 0 22.6s-16.4 6.2-22.6 0L343.3 366z" />
                </svg>
                <span class="hidden sm:inline">Search</span>
                <svg class="w-3 h-3 md:w-4 md:h-4" fill="currentColor" viewBox="0 0 320 512">
                  <path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                </svg>
              </button>
              <div
                v-if="searchDropdown.open"
                id="search-filter-dropdown"
                class="absolute z-10 mt-1 bg-[#18182C] border border-gray-700 rounded-lg shadow-lg p-4"
                style="min-width: 220px;"
                @click.stop
              >
                <div style="display: flex; flex-direction: column; gap: 10px;">
                  <div>
                    <label class="flex items-center gap-2 text-white">
                      <input
                        type="radio"
                        value="contains"
                        v-model="searchDropdown.value.option"
                        checked
                        class="mr-2"
                      />
                      <span>Contains</span>
                    </label>
                    <div>
                      <input
                        type="text"
                        v-model="searchDropdown.value.text"
                        class="border border-[#515151] bg-[#131327] text-white rounded px-2 py-1 w-full mt-2"
                        placeholder="Enter search term"
                      />
                    </div>
                  </div>
                  <button
                    class="px-4 py-1 bg-purple-600 text-white rounded disabled:opacity-50"
                    :disabled="!searchDropdown.value.text"
                    @click="applySearchFilter"
                  >
                    Apply Filter
                  </button>
                </div>
              </div>
            </div>

            <div v-for="filter in availableFilters" :key="filter.key" class="relative" 
                 @mouseenter="openFilterDropdownOnHover(filter.key)"
                 @mouseleave="closeFilterDropdownOnLeave(filter.key)">
              <button
                class="flex items-center gap-1 md:gap-2 px-2 md:px-3 py-1.5 md:py-2 text-xs md:text-sm border border-[#515151] bg-[#131327] text-white rounded-md hover:bg-[#2A2A3C] whitespace-nowrap"
              >
                <span class="truncate">{{ filter.label }}</span>
                <svg class="w-3 h-3 md:w-4 md:h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 320 512">
                  <path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                </svg>
              </button>
              <!-- Dropdown -->
              <div
                v-if="openFilterDropdown === filter.key"
                class="absolute z-10 mt-1 bg-[#18182C] border border-gray-700 rounded-lg shadow-lg p-4 custom-range-dropdown"
                style="min-width: 220px;"
                @click.stop
              >
                <div class="mb-2 font-semibold text-white">Custom range</div>
                <div class="flex gap-2 mb-2">
                  <input
                    type="number"
                    placeholder="From"
                    v-model="filterRanges[filter.key].from"
                    class="w-20 px-2 py-1 border border-[#515151] bg-[#131327] text-white rounded"
                  />
                  <input
                    type="number"
                    placeholder="To"
                    v-model="filterRanges[filter.key].to"
                    class="w-20 px-2 py-1 border border-[#515151] bg-[#131327] text-white rounded"
                  />
                </div>
                <button
                  class="px-4 py-1 bg-purple-600 text-white rounded disabled:opacity-50"
                  :disabled="filterRanges[filter.key].from === '' || filterRanges[filter.key].to === ''"
                  @click="applyRangeFilter(filter.key)"
                >
                  Apply Filter
                </button>
              </div>
            </div>

            <!-- More Filters Button with Dropdown -->
            <div class="relative more-filters-container"
                 @mouseenter="openMoreFiltersOnHover"
                 @mouseleave="closeMoreFiltersOnLeave">
              <button
                @click.stop="showMoreFiltersDropdown = !showMoreFiltersDropdown"
                class="flex items-center gap-1 md:gap-2 px-2 md:px-3 py-1.5 md:py-2 text-xs md:text-sm text-gray-400 hover:text-white"
              >
                <svg class="w-3 h-3 md:w-4 md:h-4" fill="currentColor" viewBox="0 0 448 512">
                  <path
                    d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z" />
                </svg>
                <span class="hidden sm:inline">More filters</span>
              </button>

              <!-- More Filters Dropdown -->
              <div
                v-if="showMoreFiltersDropdown"
                class="absolute top-full left-0 mt-1 w-56 bg-[#18182C] border border-gray-700 rounded-lg shadow-lg z-50 py-2"
                @click.stop
              >
                <div class="px-4 py-2 text-xs font-semibold text-[#A0A3B1] uppercase tracking-wide border-b border-gray-700">
                  Additional Filters
                </div>
                <div class="relative" style="overflow:visible;">
                  <div
                    v-for="filter in moreFilters"
                    :key="filter.key"
                    class="group"
                    style="position:relative"
                    @mouseenter="openMoreRangeOnHover(filter)"
                    @mouseleave="closeMoreRangeOnHover(filter)"
                  >
                    <button
                      class="w-full text-left px-4 py-2 text-sm text-white hover:bg-[#2A2A3C] flex items-center justify-between"
                      @click.stop="toggleMoreRange(filter)"
                    >
                      {{ filter.label }}
                      <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 320 512">
                        <path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                      </svg>
                    </button>
                    <!-- Inline panel per filter (opens on click) -->
                    <div
                      v-if="openMoreRangeKey === filter.key"
                      class="absolute left-[97%] top-0 ml-2 w-56 bg-[#18182C] border border-gray-700 rounded-lg shadow-lg z-60 p-4"
                      @click.stop
                    >
                      <div class="mb-2 font-semibold text-white">
                        {{ filter.label }} - Custom range
                      </div>
                      <div class="flex gap-2 mb-2">
                        <input
                          type="number"
                          placeholder="From"
                          v-model="filterRanges[filter.key].from"
                          class="w-20 px-2 py-1 border border-[#515151] bg-[#131327] text-white rounded text-xs"
                        />
                        <input
                          type="number"
                          placeholder="To"
                          v-model="filterRanges[filter.key].to"
                          class="w-20 px-2 py-1 border border-[#515151] bg-[#131327] text-white rounded text-xs"
                        />
                      </div>
                      <div class="flex gap-2">
                        <button
                          class="flex-1 px-3 py-1 bg-purple-600 text-white rounded disabled:opacity-50 text-xs font-medium"
                          :disabled="filterRanges[filter.key].from === '' || filterRanges[filter.key].to === ''"
                          @click="applyMoreRangeFilter(filter.key)"
                        >
                          Apply
                        </button>
                        <button
                          class="flex-1 px-3 py-1 bg-[#2A2A3C] text-white rounded text-xs font-medium"
                          @click="closeMoreRangePanel"
                        >
                          Close
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Range Filter Dropdowns for More Filters (positioned independently) -->
            <div v-for="filter in moreFilters" :key="`range-${filter.key}`" class="relative">
              <div
                v-if="openFilterDropdown === filter.key"
                class="fixed bg-[#18182C] border border-gray-700 rounded-lg shadow-lg p-4 custom-range-dropdown z-50"
                :style="{ 
                  minWidth: '220px',
                  top: '200px',
                  left: '50%',
                  transform: 'translateX(-50%)'
                }"
                @click.stop
              >
                <div class="mb-2 font-semibold text-white">{{ filter.label }} - Custom range</div>
                <div class="flex gap-2 mb-2">
                  <input
                    type="number"
                    placeholder="From"
                    v-model="filterRanges[filter.key].from"
                    class="w-20 px-2 py-1 border border-[#515151] bg-[#131327] text-white rounded"
                  />
                  <input
                    type="number"
                    placeholder="To"
                    v-model="filterRanges[filter.key].to"
                    class="w-20 px-2 py-1 border border-[#515151] bg-[#131327] text-white rounded"
                  />
                </div>
                <button
                  class="px-4 py-1 bg-purple-600 text-white rounded disabled:opacity-50"
                  :disabled="filterRanges[filter.key].from === '' || filterRanges[filter.key].to === ''"
                  @click="applyRangeFilter(filter.key)"
                >
                  Apply Filter
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto -mx-3 md:-mx-4 lg:-mx-0">
          <table class="min-w-full divide-y border-[#2E2F40]">
            <thead class="bg-[#18182C]">
              <tr>
                <th
                  class="sticky left-0 bg-[#18182C] px-3 md:px-4 lg:px-6 py-2 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider min-w-48 md:min-w-56 lg:min-w-64 z-10 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.1)] whitespace-nowrap">
                  Target Keyword / Page URL
                </th>
                <th v-for="column in tableColumns" :key="column.key" @click="sortBy(column.key)"
                  class="px-3 md:px-4 lg:px-6 py-2 text-center text-xs font-bold text-[#A0A3B1] uppercase tracking-wider cursor-pointer hover:bg-[#2A2A3C] min-w-20 md:min-w-24 whitespace-nowrap">
                  <div class="flex items-center justify-center gap-2">
                    <span class="whitespace-pre-line">{{ column.label }}</span>
                    <div class="flex flex-col">
                      <svg class="w-3 h-3" :class="getSortClass(column.key, 'asc')" fill="currentColor"
                        viewBox="0 0 1024 1024">
                        <path
                          d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z" />
                      </svg>
                      <svg class="w-3 h-3" :class="getSortClass(column.key, 'desc')" fill="currentColor"
                        viewBox="0 0 1024 1024">
                        <path
                          d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z" />
                      </svg>
                    </div>
                  </div>
                </th>
                <!-- NEW: Action columns for View and Delete -->
                <th class="px-3 md:px-4 lg:px-6 py-2 text-right text-xs font-bold text-[#A0A3B1] uppercase tracking-wider min-w-28 md:min-w-32 whitespace-nowrap">
                  Actions
                </th>
              </tr>
            </thead>
            <tbody class="bg-[#131327] divide-y divide-gray-900">
              <tr v-if="analyzedResults.length === 0" class="text-center">
                <td :colspan="tableColumns.length + 2" class="px-3 md:px-6 py-8 md:py-12">
                  <div class="flex flex-col items-center">
                    <svg class="w-12 h-12 md:w-16 md:h-16 text-gray-600 mb-4" fill="currentColor" viewBox="0 0 64 41">
                      <g transform="translate(0 1)" fill="none" fill-rule="evenodd">
                        <ellipse class="fill-gray-700" cx="32" cy="33" rx="32" ry="7" />
                        <g class="fill-gray-600" fill-rule="nonzero">
                          <path
                            d="M55 12.76L44.854 1.258C44.367.474 43.656 0 42.907 0H21.093c-.749 0-1.46.474-1.947 1.257L9 12.761V22h46v-9.24z" />
                          <path
                            d="M41.613 15.931c0-1.605.994-2.93 2.227-2.931H55v18.137C55 33.26 53.68 35 52.05 35h-40.1C10.32 35 9 33.259 9 31.137V13h11.16c1.233 0 2.227 1.323 2.227 2.928v.022c0 1.605 1.005 2.901 2.237 2.901h14.752c1.232 0 2.237-1.308 2.237-2.913v-.007z" />
                        </g>
                      </g>
                    </svg>
                    <p class="text-gray-500">No data</p>
                  </div>
                </td>
              </tr>
              <tr 
                v-for="result in sortedResults" 
                :key="result.id" 
                :class="[
                  'transition-colors',
                  loadingDetailedData[result.id] 
                    ? 'bg-blue-500/5 cursor-wait opacity-75' 
                    : 'hover:bg-[#2A2A3C] cursor-pointer'
                ]"
                @click="viewAnalysis(result.id)"
              >
                <td :class="[
                  'sticky left-0 px-3 md:px-4 lg:px-6 py-2 z-10 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.1)]',
                  loadingDetailedData[result.id] 
                    ? 'bg-blue-500/5' 
                    : 'bg-[#131327]'
                ]">
                  <div class="space-y-1">
                    <div class="text-xs md:text-sm font-medium text-blue-400">{{ result.keyword }}</div>
                    <div class="text-xs md:text-sm text-gray-500 truncate max-w-32 md:max-w-40 lg:max-w-48">{{ result.url }}</div>
                    <!-- Loading indicator for detailed data -->
                    <div v-if="loadingDetailedData[result.id]" class="flex items-center gap-2 mt-2">
                      <div class="animate-spin rounded-full h-3 w-3 md:h-4 md:w-4 border-b-2 border-blue-600"></div>
                      <span class="text-xs text-blue-600 font-medium">Loading...</span>
                    </div>
                  </div>
                </td>
                <td v-for="column in tableColumns" :key="column.key" class="px-3 md:px-4 lg:px-6 py-2 whitespace-nowrap text-center">
                  <div class="text-sm" :class="loadingDetailedData[result.id] ? 'text-gray-500 font-semibold' : getScoreColor(result[column.key])">
                    {{ loadingDetailedData[result.id] ? '--' : formatScore(result[column.key]) }}
                  </div>
                </td>

                <!-- Actions: three-dot menu with View/Delete -->
                <td class="px-3 md:px-4 lg:px-6 py-2 whitespace-nowrap text-right relative" @click.stop>
                  <div class="flex items-center justify-end gap-1 md:gap-2">
                    <button
                      @click.stop="viewAnalysis(result.id)"
                      :class="[
                        'bg-purple-600 hover:bg-purple-700 text-white px-2 md:px-3 lg:px-4 py-1.5 md:py-2 rounded-lg text-xs md:text-sm font-medium transition-colors whitespace-nowrap',
                        loadingDetailedData[result.id] ? 'opacity-50 cursor-not-allowed' : ''
                      ]"
                      :disabled="loadingDetailedData[result.id]"
                    >
                      <span class="hidden md:inline">{{ loadingDetailedData[result.id] ? 'Loading...' : 'View Analysis' }}</span>
                      <span class="md:hidden">{{ loadingDetailedData[result.id] ? '...' : 'View' }}</span>
                    </button>
                    <div class="relative">
                      <button
                        @click.stop="toggleRowMenu(result.id)"
                        :class="[
                          'p-2 transition-colors',
                          loadingDetailedData[result.id]
                            ? 'text-gray-600 cursor-not-allowed'
                            : 'text-gray-400 hover:text-gray-200'
                        ]"
                        :disabled="loadingDetailedData[result.id]"
                      >
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                          <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                          <path d="M10 4a2 2 0 100-4 2 2 0 000 4z" />
                          <path d="M10 20a2 2 0 100-4 2 2 0 000 4z" />
                        </svg>
                      </button>
                      <div
                        v-if="openRowMenuId === result.id"
                        :id="`row-menu-${result.id}`"
                        class="absolute flex flex-col right-0 top-[-40px] w-48 bg-[#18182C] border border-gray-700 rounded-lg shadow-lg z-10"
                        @click.stop
                      >
                        <button
                          @click="() => { openRowMenuId = null; deleteAnalysis(result.id) }"
                          :class="[
                            'w-full text-left px-4 py-2 text-sm flex items-center gap-2',
                            loadingDetailedData[result.id]
                              ? 'text-gray-600 cursor-not-allowed'
                              : 'text-red-400 hover:bg-red-500/10'
                          ]"
                          :disabled="loadingDetailedData[result.id]"
                        >
                          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                          </svg>
                          Delete
                        </button>
                      </div>
                    </div>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="paginationContainer_tVixD">
          <div class="flex flex-col sm:flex-row justify-between items-center w-full px-2 md:px-4 py-3 md:py-4 gap-2">
            <!-- Total results info -->
            <span class="ant-pagination-total-text text-[#A3A4A4] text-xs order-2 sm:order-1">
              {{ paginationText }}
            </span>

            <!-- Pagination controls -->
            <ul class="ant-pagination pagination_owuk8 flex items-center space-x-1 order-1 sm:order-2" 
                v-if="totalPages > 1">
              <!-- Previous Button -->
              <li class="ant-pagination-prev" 
                  :class="{ 'opacity-50 pointer-events-none': currentPage === 1 }">
                <button class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C] text-gray-400"
                        @click="goToPage(currentPage - 1)">
                  <svg viewBox="64 64 896 896" width="12" height="12" class="md:w-[14px] md:h-[14px]" fill="currentColor">
                    <path d="M724 218.3V141c0-6.7-7.7-10.4-12.9-6.3L260.3 486.8a31.86 31.86 0 000 50.3l450.8 352.1c5.3 4.1 12.9.4 12.9-6.3v-77.3c0-4.9-2.3-9.6-6.1-12.6l-360-281 360-281.1c3.8-3 6.1-7.7 6.1-12.6z"></path>
                  </svg>
                </button>
              </li>

              <!-- Page Numbers -->
              <li v-for="page in visiblePages" :key="page"
                  class="ant-pagination-item cursor-pointer text-xs md:text-sm px-1.5 md:px-2 py-0.5 md:py-1 rounded min-w-[24px] md:min-w-[28px] text-center"
                  :class="{
                    'bg-[#2B82F7] text-white': page === currentPage,
                    'text-gray-400 hover:bg-[#2A2A3C]': page !== currentPage,
                    'pointer-events-none': page === '...'
                  }"
                  @click="page !== '...' && goToPage(page)">
                {{ page }}
              </li>

              <!-- Next Button -->
              <li class="ant-pagination-next"
                  :class="{ 'opacity-50 pointer-events-none': currentPage === totalPages }">
                <button class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C] text-gray-400"
                        @click="goToPage(currentPage + 1)">
                  <svg viewBox="64 64 896 896" width="12" height="12" class="md:w-[14px] md:h-[14px]" fill="currentColor">
                    <path d="M765.7 486.8L314.9 134.7A7.97 7.97 0 00302 141v77.3c0 4.9 2.3 9.6 6.1 12.6l360 281.1-360 281.1c-3.9 3-6.1 7.7-6.1 12.6V883c0 6.7 7.7 10.4 12.9 6.3l450.8-352.1a31.96 31.96 0 000-50.4z"></path>
                  </svg>
                </button>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import axios from 'axios'
import { ref, computed, reactive, onMounted, onActivated, watch, onBeforeUnmount } from 'vue'
import CountrySelector from '@/components/common/CountrySelector.vue'
import MultiSelect from '@/components/common/MultiSelect.vue'
import { useRoute, useRouter } from 'vue-router'

// Reactive state
const selectedKeywords = ref([])
const targetPage = ref('')
const isAnalyzing = ref(false)
const keywordError = ref('')
const urlError = ref('')
const analyzedResults = ref([])
const detailedAnalysisData = ref({}) // Store detailed analysis data for each result
const loadingDetailedData = ref({}) // Track loading state for each analysis ID
const sortField = ref('')
const sortDirection = ref('asc')
const currentPage = ref(1)
const pageSize = ref(10)
const activeFilters = ref([])

// Dropdown and range filter state
const openFilterDropdown = ref(null) // key of the open filter, or null
const filterRanges = reactive({}) // e.g. { overallScore: { from: '', to: '' }, ... }

// Search filter dropdown state
const searchDropdown = reactive({
  open: false,
  value: {
    option: 'contains',
    text: ''
  }
})

// Country selector state
const selectedCountry = ref(null)
const countryDropdownOpen = ref(false)

// Debug: Watch for changes to countryDropdownOpen
watch(countryDropdownOpen, (val) => {
  console.log('countryDropdownOpen changed:', val)
})

// Static data
const availableFilters = reactive([
  { key: 'overall_score', label: 'Overall score' }, // Changed from overallScore
  { key: 'content_clarity', label: 'Content clarity' }, // Changed from contentClarity
  { key: 'factuality', label: 'Factuality' },
  { key: 'human_effort', label: 'Human effort' } // Changed from humanEffort
])

const tableColumns = reactive([
  { key: 'overall_score', label: 'OVERALL\nSCORE' }, // Changed from overallScore
  { key: 'content_clarity', label: 'CONTENT\nCLARITY' }, // Changed from contentClarity
  { key: 'factuality', label: 'FACTUALITY' },
  { key: 'human_effort', label: 'HUMAN\nEFFORT' }, // Changed from humanEffort
  { key: 'info_gain', label: 'INFO\nGAIN' }, // Changed from infoGain
  { key: 'content_freshness', label: 'CONTENT\nFRESHNESS' }, // Changed from contentFreshness
  { key: 'user_intent', label: 'USER\nINTENT' }, // Changed from userIntent
  { key: 'entity_score', label: 'ENTITY\nSCORE' }, // Changed from entityScore
  { key: 'context_flow', label: 'CONTEXT\nFLOW' }, // Changed from contextFlow
  { key: 'numerical_score', label: 'NUMERICAL\nSCORE' }, // Changed from numericalScore
  { key: 'query_relevance', label: 'QUERY\nRELEVANCE' }, // Changed from queryRelevance
  { key: 'readability', label: 'READABILITY' }
])

// Add state for more filters dropdown
const showMoreFiltersDropdown = ref(false)

// Add more filters for the dropdown menu
const moreFilters = reactive([
  { key: 'info_gain', label: 'Information gain' },
  { key: 'user_intent', label: 'User intent' },
  { key: 'entity_score', label: 'Entity' },
  { key: 'context_flow', label: 'Contextual flow' },
  { key: 'numerical_score', label: 'Numerical content' },
  { key: 'query_relevance', label: 'Query Relevance' },
  { key: 'readability', label: 'Readability' }
])

// --- Added state for per-filter range panel ---
const openMoreRangeKey = ref(null)

// Add reactive state for open row menu
const openRowMenuId = ref(null)

// Router instance
const router = useRouter()
const route = useRoute()

// Watch route changes to refresh data when returning to Scholar page
watch(() => route.path, (newPath, oldPath) => {
  // If we're navigating back to the Scholar page from a detail page
  if (newPath.includes('/content/scholar') && oldPath && oldPath.includes('/content/content-quality/')) {
    console.log('Navigated back to Scholar from detail page - refreshing data')
    fetchResults()
  }
})

// Computed properties
const canAnalyze = computed(() => {
  // Check if at least one keyword is selected
  const keywordValid = selectedKeywords.value && selectedKeywords.value.length > 0
  // Check if URL is valid (not empty and no errors)
  const urlValid = targetPage.value.trim() && !urlError.value
  
  return keywordValid && urlValid
})

// Filtering logic using Dropdown.vue's value structure and search
const filteredResults = computed(() => {
  let results = [...analyzedResults.value]
  // Range filters
  for (const key in filterRanges) {
    const range = filterRanges[key]
    if (range && range.from !== '' && range.to !== '') {
      results = results.filter(r => {
        const val = Number(r[key])
        return val >= Number(range.from) && val <= Number(range.to)
      })
    }
  }
  // Search filter
  if (searchDropdown.value.text) {
    const search = searchDropdown.value.text.toLowerCase()
    results = results.filter(
      r =>
        r.keyword?.toLowerCase().includes(search) ||
        r.url?.toLowerCase().includes(search)
    )
  }
  return results
})

const sortedResults = computed(() => {
  let results = [...filteredResults.value]

  if (sortField.value) {
    results.sort((a, b) => {
      const aVal = a[sortField.value]
      const bVal = b[sortField.value]

      if (sortDirection.value === 'asc') {
        return aVal - bVal
      } else {
        return bVal - aVal
      }
    })
  }

  // Pagination
  const start = (currentPage.value - 1) * pageSize.value
  const end = start + pageSize.value
  return results.slice(start, end)
})

const totalPages = computed(() => {
  return Math.ceil(filteredResults.value.length / pageSize.value)
})

const paginationText = computed(() => {
  if (filteredResults.value.length === 0) {
    return '0-0 of 0 results shown'
  }
  const start = (currentPage.value - 1) * pageSize.value + 1
  const end = Math.min(currentPage.value * pageSize.value, filteredResults.value.length)
  return `${start}-${end} of ${filteredResults.value.length} results shown`
})

const visiblePages = computed(() => {
  const total = totalPages.value
  const current = currentPage.value
  const delta = 1 // how many pages around the current one

  if (total <= 5) {
    // if total pages small, show all
    return Array.from({ length: total }, (_, i) => i + 1)
  }

  const pages = []
  // Always show first page
  pages.push(1)

  // Show current page and neighbors
  for (let i = Math.max(2, current - delta); i <= Math.min(total - 1, current + delta); i++) {
    pages.push(i)
  }

  // Always show last page
  if (total > 1) {
    pages.push(total)
  }

  // Add ellipsis where needed
  const result = []
  let prev = 0
  for (const page of pages) {
    if (page - prev > 1) {
      result.push('...')
    }
    result.push(page)
    prev = page
  }

  return [...new Set(result.filter(Boolean))] // remove duplicates
})

// Methods
const getAuthToken = () => {
  return localStorage.getItem('token') || ''
}

onMounted(fetchResults)

// Refresh data when component is reactivated (e.g., when navigating back from detail page)
onActivated(() => {
  console.log('Scholar component activated - refreshing data')
  fetchResults()
})

// Fetch all existing analyses
async function fetchResults() {
  try {
    const resp = await axios.get('/api/content/content-quality/scores', {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })
    
    if (resp.data.success) {
      // Map the data to ensure all fields are properly formatted
      analyzedResults.value = resp.data.data.map(result => ({
        ...result,
        // Convert string numbers to actual numbers for proper sorting, preserve null values
        overall_score: result.overall_score !== null && result.overall_score !== undefined ? parseFloat(result.overall_score) : null,
        content_clarity: result.content_clarity !== null && result.content_clarity !== undefined ? parseFloat(result.content_clarity) : null,
        factuality: result.factuality !== null && result.factuality !== undefined ? parseFloat(result.factuality) : null,
        human_effort: result.human_effort !== null && result.human_effort !== undefined ? parseFloat(result.human_effort) : null,
        info_gain: result.info_gain !== null && result.info_gain !== undefined ? parseFloat(result.info_gain) : null,
        content_freshness: result.content_freshness !== null && result.content_freshness !== undefined ? parseFloat(result.content_freshness) : null,
        user_intent: result.user_intent !== null && result.user_intent !== undefined ? parseFloat(result.user_intent) : null,
        entity_score: result.entity_score !== null && result.entity_score !== undefined ? parseFloat(result.entity_score) : null,
        context_flow: result.context_flow !== null && result.context_flow !== undefined ? parseFloat(result.context_flow) : null,
        numerical_score: result.numerical_score !== null && result.numerical_score !== undefined ? parseFloat(result.numerical_score) : null,
        query_relevance: result.query_relevance !== null && result.query_relevance !== undefined ? parseFloat(result.query_relevance) : null,
        readability: result.readability !== null && result.readability !== undefined ? parseFloat(result.readability) : null
      }))
      
      // Don't pre-load detailed analysis data for existing results
      // Only load detailed data when user clicks "Analyze Page" for new analysis
    }
  } catch (err) {
    console.error('Failed to load results:', err)
  }
}

// Fetch detailed analysis data for a specific analysis ID
async function fetchDetailedAnalysisData(analysisId) {
  // Set loading state
  loadingDetailedData.value[analysisId] = true
  
  try {
    const resp = await axios.get(`/api/content/content-quality/${analysisId}/complete`, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })
    
    if (resp.data.success) {
      // Store the detailed data
      detailedAnalysisData.value[analysisId] = resp.data.data.detailed_data
      
      // Update the table row with the refreshed analysis data (which includes updated scores)
      const updatedAnalysis = resp.data.data.analysis
      if (updatedAnalysis) {
        const index = analyzedResults.value.findIndex(result => result.id === analysisId)
        if (index !== -1) {
          // Update the existing record with new scores
          analyzedResults.value[index] = {
            ...analyzedResults.value[index],
            overall_score: updatedAnalysis.overall_score !== null && updatedAnalysis.overall_score !== undefined ? parseFloat(updatedAnalysis.overall_score) : null,
            content_clarity: updatedAnalysis.content_clarity !== null && updatedAnalysis.content_clarity !== undefined ? parseFloat(updatedAnalysis.content_clarity) : null,
            factuality: updatedAnalysis.factuality !== null && updatedAnalysis.factuality !== undefined ? parseFloat(updatedAnalysis.factuality) : null,
            human_effort: updatedAnalysis.human_effort !== null && updatedAnalysis.human_effort !== undefined ? parseFloat(updatedAnalysis.human_effort) : null,
            info_gain: updatedAnalysis.info_gain !== null && updatedAnalysis.info_gain !== undefined ? parseFloat(updatedAnalysis.info_gain) : null,
            content_freshness: updatedAnalysis.content_freshness !== null && updatedAnalysis.content_freshness !== undefined ? parseFloat(updatedAnalysis.content_freshness) : null,
            user_intent: updatedAnalysis.user_intent !== null && updatedAnalysis.user_intent !== undefined ? parseFloat(updatedAnalysis.user_intent) : null,
            entity_score: updatedAnalysis.entity_score !== null && updatedAnalysis.entity_score !== undefined ? parseFloat(updatedAnalysis.entity_score) : null,
            context_flow: updatedAnalysis.context_flow !== null && updatedAnalysis.context_flow !== undefined ? parseFloat(updatedAnalysis.context_flow) : null,
            numerical_score: updatedAnalysis.numerical_score !== null && updatedAnalysis.numerical_score !== undefined ? parseFloat(updatedAnalysis.numerical_score) : null,
            query_relevance: updatedAnalysis.query_relevance !== null && updatedAnalysis.query_relevance !== undefined ? parseFloat(updatedAnalysis.query_relevance) : null,
            readability: updatedAnalysis.readability !== null && updatedAnalysis.readability !== undefined ? parseFloat(updatedAnalysis.readability) : null
          }
          console.log('Updated table row with new scores for analysis ID:', analysisId)
        }
      }
    }
  } catch (err) {
    console.error('Failed to load detailed analysis data:', err)
    // Set null for failed requests
    detailedAnalysisData.value[analysisId] = null
  } finally {
    // Clear loading state
    loadingDetailedData.value[analysisId] = false
  }
}

// Validation function for keywords
const validateKeywords = () => {
  if (!selectedKeywords.value || selectedKeywords.value.length === 0) {
    keywordError.value = 'Please select a keyword'
    return false
  }
  keywordError.value = ''
  return true
}

// URL validation function
const isValidUrl = (string) => {
  try {
    const url = new URL(string)
    return url.protocol === 'http:' || url.protocol === 'https:'
  } catch (_) {
    return false
  }
}

// Sanitize URL input
const sanitizeUrl = (event) => {
  let value = event.target.value
  
  // Remove invalid characters that shouldn't be in URLs
  // Allow: letters, numbers, dots, slashes, hyphens, colons, question marks, equals, ampersands, percent signs, plus signs, hash
  // Remove spaces and other invalid characters
  const sanitized = value.replace(/[^a-zA-Z0-9.\/\-:?=&%+#]/g, '')
  
  if (sanitized !== value) {
    // Show error message briefly, then clear it
    urlError.value = 'Invalid characters removed from URL'
    targetPage.value = sanitized
    
    // Clear error after a short delay to show the message
    setTimeout(() => {
      urlError.value = ''
    }, 2000)
  } else {
    // Clear error if input is valid
    urlError.value = ''
  }
}

// Validate URL input
const validateUrl = (event) => {
  let value = event.target.value.trim()
  
  if (!value) {
    urlError.value = ''
    return
  }
  
  // Auto-prepend https:// if no protocol is provided
  if (!value.startsWith('http://') && !value.startsWith('https://')) {
    if (value.includes('.') && !value.includes(' ')) {
      // Looks like a domain, prepend https://
      value = 'https://' + value
      targetPage.value = value
    } else {
      urlError.value = 'URL must start with http:// or https://'
      return
    }
  }
  
  // Check if it's a valid URL
  if (!isValidUrl(value)) {
    urlError.value = 'Please enter a valid URL'
    return
  }
  
  // Check URL length
  if (value.length > 1000) {
    urlError.value = 'URL is too long (maximum 1000 characters)'
    return
  }
  
  urlError.value = ''
}

const analyzePage = async () => {
  if (!canAnalyze.value) return

  isAnalyzing.value = true

  try {
    const countryCode = selectedCountry.value?.code || 'US'
    
    // Get the selected keyword as a string
    const keywordString = selectedKeywords.value.join(', ')
    console.log('Selected keywords array:', selectedKeywords.value)
    console.log('Keywords string for API:', keywordString)
    
    const response = await axios.post('/api/content/content-quality/analyze', {
      keyword: keywordString,
      keywords: keywordString, // Send as comma-separated string
      url: targetPage.value,
      country_code: countryCode,
      language: 'en'
    }, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      }
    })

    if (response.data.success) {
      // Process the new result to ensure proper data types
      const newResult = {
        ...response.data.data,
        // Convert string numbers to actual numbers, preserve null values
        overall_score: response.data.data.overall_score !== null && response.data.data.overall_score !== undefined ? parseFloat(response.data.data.overall_score) : null,
        content_clarity: response.data.data.content_clarity !== null && response.data.data.content_clarity !== undefined ? parseFloat(response.data.data.content_clarity) : null,
        factuality: response.data.data.factuality !== null && response.data.data.factuality !== undefined ? parseFloat(response.data.data.factuality) : null,
        human_effort: response.data.data.human_effort !== null && response.data.data.human_effort !== undefined ? parseFloat(response.data.data.human_effort) : null,
        info_gain: response.data.data.info_gain !== null && response.data.data.info_gain !== undefined ? parseFloat(response.data.data.info_gain) : null,
        content_freshness: response.data.data.content_freshness !== null && response.data.data.content_freshness !== undefined ? parseFloat(response.data.data.content_freshness) : null,
        user_intent: response.data.data.user_intent !== null && response.data.data.user_intent !== undefined ? parseFloat(response.data.data.user_intent) : null,
        entity_score: response.data.data.entity_score !== null && response.data.data.entity_score !== undefined ? parseFloat(response.data.data.entity_score) : null,
        context_flow: response.data.data.context_flow !== null && response.data.data.context_flow !== undefined ? parseFloat(response.data.data.context_flow) : null,
        numerical_score: response.data.data.numerical_score !== null && response.data.data.numerical_score !== undefined ? parseFloat(response.data.data.numerical_score) : null,
        query_relevance: response.data.data.query_relevance !== null && response.data.data.query_relevance !== undefined ? parseFloat(response.data.data.query_relevance) : null,
        readability: response.data.data.readability !== null && response.data.data.readability !== undefined ? parseFloat(response.data.data.readability) : null
      }
      
      // Add the new result to the beginning of the array
      analyzedResults.value.unshift(newResult)
      
      // Show success notification
      showNotification('Analysis completed successfully!', 'success')
      
      // Reset form
      selectedKeywords.value = []
      targetPage.value = ''
      
      // Now fetch detailed analysis data for the new result (this will show loading state)
      await fetchDetailedAnalysisData(newResult.id)
      
    } else {
      showNotification(response.data.message || 'Analysis failed', 'error')
    }

  } catch (error) {
    console.error('Analysis error:', error)
    showNotification('Analysis failed: ' + (error.response?.data?.message || error.message), 'error')
  } finally {
    isAnalyzing.value = false
  }
}

const sortBy = (field) => {
  if (sortField.value === field) {
    sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc'
  } else {
    sortField.value = field
    sortDirection.value = 'desc'
  }
}

const getSortClass = (field, direction) => {
  if (sortField.value === field && sortDirection.value === direction) {
    return 'text-blue-500'
  }
  return 'text-gray-300'
}

const getScoreColor = (score) => {
  if (score === null || score === undefined || score === '') {
    return 'text-gray-500 font-semibold'
  }
  if (score >= 80) return 'text-green-600 font-semibold'
  if (score >= 60) return 'text-yellow-600 font-semibold'
  if (score >= 40) return 'text-orange-600 font-semibold'
  return 'text-red-600 font-semibold'
}

const formatScore = (score) => {
  if (score === null || score === undefined || score === '') {
    return '--'
  }
  const numScore = parseFloat(score)
  return isNaN(numScore) ? '--' : Math.round(numScore).toString()
}

function toggleFilterDropdown(key) {
  console.log('toggleFilterDropdown called with', key);
  
  // Close more filters dropdown when opening a filter
  showMoreFiltersDropdown.value = false;
  
  openFilterDropdown.value = openFilterDropdown.value === key ? null : key;
  if (!filterRanges[key]) {
    filterRanges[key] = { from: '', to: '' };
  }
}

function openFilterDropdownOnHover(key) {
  // Close other dropdowns when opening a filter
  showMoreFiltersDropdown.value = false;
  searchDropdown.open = false;
  
  // Clear any existing timeout
  if (window.filterDropdownTimeout) {
    clearTimeout(window.filterDropdownTimeout);
    window.filterDropdownTimeout = null;
  }
  
  openFilterDropdown.value = key;
  if (!filterRanges[key]) {
    filterRanges[key] = { from: '', to: '' };
  }
}

function closeFilterDropdownOnLeave(key) {
  // Add a small delay to prevent flickering when moving between button and dropdown
  window.filterDropdownTimeout = setTimeout(() => {
    if (openFilterDropdown.value === key) {
      openFilterDropdown.value = null;
    }
  }, 200);
}

function openMoreFiltersOnHover() {
  // Close other dropdowns when opening more filters
  openFilterDropdown.value = null;
  searchDropdown.open = false;
  
  // Clear any existing timeout
  if (window.moreFiltersTimeout) {
    clearTimeout(window.moreFiltersTimeout);
    window.moreFiltersTimeout = null;
  }
  
  showMoreFiltersDropdown.value = true;
}

function closeMoreFiltersOnLeave() {
  // Add a small delay to prevent flickering when moving between button and dropdown
  window.moreFiltersTimeout = setTimeout(() => {
    showMoreFiltersDropdown.value = false;
  }, 200);
}

function openSearchDropdownOnHover() {
  // Clear any existing timeout
  if (window.searchDropdownTimeout) {
    clearTimeout(window.searchDropdownTimeout);
    window.searchDropdownTimeout = null;
  }
  
  // Close other dropdowns when opening search
  openFilterDropdown.value = null;
  showMoreFiltersDropdown.value = false;
  
  searchDropdown.open = true;
}

function closeSearchDropdownOnLeave() {
  // Add a small delay to prevent flickering when moving between button and dropdown
  window.searchDropdownTimeout = setTimeout(() => {
    searchDropdown.open = false;
  }, 200);
}

function applyRangeFilter(key) {
  // Just close the dropdown; filtering is reactive
  openFilterDropdown.value = null
  currentPage.value = 1 // Reset to first page on filter
}

function applySearchFilter() {
  searchDropdown.open = false
  currentPage.value = 1 // Reset to first page
}

const toggleFilter = (filterKey) => {
  // Placeholder for search/more filter
  console.log('Toggle filter:', filterKey)
}

const previousPage = () => {
  if (currentPage.value > 1) {
    currentPage.value--
  }
}

const nextPage = () => {
  if (currentPage.value < totalPages.value) {
    currentPage.value++
  }
}

const goToPage = (page) => {
  if (page < 1 || page > totalPages.value) return
  currentPage.value = page
}

// Add notification function
const showNotification = (message, type = 'info') => {
  // Create notification element
  const notification = document.createElement('div')
  notification.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg transition-all duration-300 transform translate-x-full ${
    type === 'success' ? 'bg-green-500 text-white' :
    type === 'error' ? 'bg-red-500 text-white' :
    'bg-blue-500 text-white'
  }`
  notification.textContent = message

  // Add to DOM
  document.body.appendChild(notification)

  // Animate in
  setTimeout(() => {
    notification.classList.remove('translate-x-full')
  }, 100)

  // Remove after 5 seconds
  setTimeout(() => {
    notification.classList.add('translate-x-full')
    setTimeout(() => {
      if (notification.parentNode) {
        notification.parentNode.removeChild(notification)
      }
    }, 300)
  }, 5000)
}

// Optional: Close dropdown on click outside
function handleClickOutside(event) {
  const dropdowns = document.querySelectorAll('.custom-range-dropdown')
  let clickedInside = false
  dropdowns.forEach(dropdown => {
    if (dropdown.contains(event.target)) clickedInside = true
  })
  if (!clickedInside) openFilterDropdown.value = null

  // Search dropdown now uses hover behavior, so no need for click outside handling

  // Close more filters dropdown if click outside
  if (showMoreFiltersDropdown.value && !event.target.closest('.more-filters-container')) {
    showMoreFiltersDropdown.value = false
    openMoreRangeKey.value = null
  }

  // Close row menu if click outside
  if (openRowMenuId.value && !event.target.closest('[id^="row-menu-"]') && !event.target.closest('[aria-controls^="row-menu-"]')) {
    openRowMenuId.value = null
  }
}

// Clean up
onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside)
})

function toggleMoreRange(filter) {
  // Close if same filter clicked
  if (openMoreRangeKey.value === filter.key) {
    openMoreRangeKey.value = null
    return
  }
  // Init range object if missing
  if (!filterRanges[filter.key]) {
    filterRanges[filter.key] = { from: '', to: '' }
  }
  openMoreRangeKey.value = filter.key
}

function applyMoreRangeFilter(key) {
  applyRangeFilter(key)
  openMoreRangeKey.value = null
}

function closeMoreRangePanel() {
  openMoreRangeKey.value = null
}

function openMoreRangeOnHover(filter) {
  if (!filterRanges[filter.key]) {
    filterRanges[filter.key] = { from: '', to: '' }
  }
  openMoreRangeKey.value = filter.key
}

function closeMoreRangeOnHover(filter) {
  if (openMoreRangeKey.value === filter.key) {
    openMoreRangeKey.value = null
  }
}

// Toggle per-row actions menu
function toggleRowMenu(id) {
  // Don't open menu if detailed data is still loading
  if (loadingDetailedData.value[id]) {
    return
  }
  openRowMenuId.value = openRowMenuId.value === id ? null : id
}

// Close menu on outside click
function handleDocClickCloseMenu() {
  openRowMenuId.value = null
}

onMounted(() => {
  document.addEventListener('click', handleDocClickCloseMenu)
})

onBeforeUnmount(() => {
  document.removeEventListener('click', handleDocClickCloseMenu)
})

// Navigate to analysis detail page
const viewAnalysis = async (id) => {
  // Prevent navigation for invalid id
  if (!id) {
    console.warn('viewAnalysis called without id')
    return
  }

  // Check if detailed data is still loading
  if (loadingDetailedData.value[id]) {
    showNotification('Please wait, detailed analysis is still loading...', 'info')
    return
  }

  // If we don't have detailed data yet, fetch it now
  if (!detailedAnalysisData.value[id]) {
    await fetchDetailedAnalysisData(id)
  }

  // Store the detailed analysis data in sessionStorage for the detail page
  const detailedData = detailedAnalysisData.value[id]
  if (detailedData) {
    sessionStorage.setItem(`analysis_${id}_detailed_data`, JSON.stringify(detailedData))
  }

  // Navigate to the content quality detail page.
  // The route is nested under /dashboard in the router configuration,
  // so use the full absolute path to ensure the correct page opens.
  router.push(`/dashboard/content/content-quality/${id}`)
}

// Delete analysis with confirmation and API call
const deleteAnalysis = async (id) => {
  if (!id) return

  // Use SweetAlert if available, otherwise use native confirm
  let confirmed = false
  if (window.Swal) {
    const res = await window.Swal.fire({
      title: 'Delete analysis?',
      text: 'This will permanently delete the analysis. This action cannot be undone.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Yes, delete it!'
    })
    confirmed = res.isConfirmed
  } else {
    confirmed = confirm('Delete analysis? This action cannot be undone.')
  }

  if (!confirmed) return

  try {
    const resp = await axios.delete(`/api/content/content-quality/${id}`, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })

    if (resp.data && resp.data.success) {
      // Remove locally for immediate UI update
      analyzedResults.value = analyzedResults.value.filter(r => r.id !== id)
      
      showNotification('Analysis deleted successfully', 'success')
      
    } else {
      showNotification(resp.data?.message || 'Failed to delete analysis', 'error')
    }
  } catch (err) {
    console.error('Error deleting analysis:', err)
    showNotification('Failed to delete analysis: ' + (err.response?.data?.message || err.message), 'error')
  }
}
</script>

<style scoped>
/* Add specific styles for sticky column */
:deep(.overflow-x-auto) {
  position: relative;
}

/* Ensure sticky column has proper background and z-index */
:deep(th.sticky) {
  position: sticky !important;
  left: 0 !important;
  z-index: 5 !important;
  background-color: #18182C !important;
  box-shadow: 2px 0 5px -2px rgba(0, 0, 0, 0.1) !important;
}

:deep(td.sticky) {
  position: sticky !important;
  left: 0 !important;
  z-index: 5 !important;
  background-color: #131327 !important;
  box-shadow: 2px 0 5px -2px rgba(0, 0, 0, 0.1) !important;
}

/* Ensure hover state maintains background */
:deep(tr:hover td.sticky) {
  background-color: #2A2A3C !important;
}

/* Prevent text overflow behind sticky column */
:deep(td:not(.sticky)) {
  position: relative;
  z-index: 1;
}

:deep(th:not(.sticky)) {
  position: relative;
  z-index: 1;
}

/* Fix dropdown z-index to appear above sticky columns */
.custom-range-dropdown {
  z-index: 50 !important; /* High z-index to appear above sticky columns */
  position: absolute !important;
}

#search-filter-dropdown {
  z-index: 50 !important; /* High z-index to appear above sticky columns */
  position: absolute !important;
}

/* Ensure all dropdown containers have proper z-index */
.relative {
  z-index: auto;
}

.relative:has(.custom-range-dropdown:not(.hidden)),
.relative:has(#search-filter-dropdown:not(.hidden)) {
  z-index: 50 !important;
}

/* Alternative approach - force all visible dropdowns to high z-index */
:deep(.absolute.z-10) {
  z-index: 50 !important;
}

:deep([id$="-dropdown"]) {
  z-index: 50 !important;
}

/* Ensure dropdowns appear above table content */
.z-10 {
  z-index: 50 !important;
}

/* DataTables styling - same as OnpageAudit */
:deep(table.dataTable tbody tr) {
  transition: background-color 0.15s ease;
}

:deep(table.dataTable tbody tr:hover) {
  background-color: rgba(139, 92, 246, 0.05) !important;
}

/* Hide sorting arrows for non-sortable columns */
:deep(.no-sort) {
  background-image: none !important;
}

:deep(.no-sort::before),
:deep(.no-sort::after) {
  display: none !important;
}

/* Dropdown animations */
.relative > div {
  animation: fadeIn 0.2s ease-out;
}

@keyframes fadeIn {
  from {
       opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Hover effects */
.hover\:bg-gray-50:hover {
  background-color: #f9fafb;
}

.hover\:bg-purple-700:hover {
  background-color: #7c3aed;
}

/* Focus styles */
.focus\:ring-2:focus {
  box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.5);
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .container {
    padding-left: 1rem;
    padding-right: 1rem;
  }
  
  /* Ensure table scrolls smoothly on smaller screens */
  .overflow-x-auto {
    -webkit-overflow-scrolling: touch;
  }
  
  /* Adjust sticky column shadow on smaller screens */
  :deep(th.sticky),
  :deep(td.sticky) {
    box-shadow: 1px 0 3px -1px rgba(0, 0, 0, 0.1) !important;
  }
}

/* Tablet specific adjustments */
@media (min-width: 768px) and (max-width: 1024px) {
  /* Ensure proper spacing on tablets */
  .max-w-2xl {
    max-width: 100%;
  }
}

/* Smooth transitions */
.transition-all {
  transition: all 0.2s ease-in-out;
}

.transition-colors {
  transition: color 0.2s ease-in-out, background-color 0.2s ease-in-out;
}

/* Network diagram styles */
#topical-map-tree {
  background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
}

#tree-container {
  background: transparent;
}

:deep(.node-circle) {
  transition: all 0.3s ease;
}

:deep(.node:hover .node-circle) {
  transform: scale(1.1);
  filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
}

:deep(.node-text) {
  transition: all 0.3s ease;
}

:deep(.node:hover .node-text) {
  font-weight: bold;
}

:deep(.link) {
  transition: all 0.3s ease;
}

:deep(.node:hover ~ .link) {
  stroke: #8b5cf6;
}

/* Control panel styles */
.vis-network {
  outline: none;
}

/* Custom tooltip styles */
:deep(.vis-tooltip) {
  background: rgba(0, 0, 0, 0.8) !important;
  color: white !important;
  border-radius: 6px !important;
  padding: 8px 12px !important;
  font-size: 12px !important;
  max-width: 250px !important;
  white-space: pre-wrap !important;
}

/* Network loading animation */
.network-loading {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  z-index: 1000;
}

/* Legend and control panel animations */
.absolute {
  animation: slideInFromSide 0.3s ease-out;
}

@keyframes slideInFromSide {
  from {
    opacity: 0;
    transform: translateX(20px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

/* Button hover effects */
button:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

/* Custom styles for Selected Ideas modal */
.shadow-2xl {
  box-shadow: 0 8px 32px 0 rgba(31, 41, 55, 0.18), 0 1.5px 4px 0 rgba(31, 41, 55, 0.08);
}

.shadow {
  box-shadow: 0 1px 4px 0 rgba(80, 80, 120, 0.08);
}

/* Enhanced dropdown z-index for more filters */
.more-filters-container .absolute {
  z-index: 60 !important;
}

/* Ensure more filters dropdown appears above everything */
.more-filters-container {
  position: relative;
  z-index: auto;
}

.more-filters-container:has(.absolute:not(.hidden)) {
  z-index: 60 !important;
}

/* Enhanced hover effect for clickable rows */
:deep(tbody tr:hover) {
  background-color: #2A2A3C !important;
}

/* Ensure sticky column maintains hover effect */
:deep(tr:hover td.sticky) {
  background-color: #2A2A3C !important;
}

/* Add cursor pointer indication */
tbody tr {
  cursor: pointer;
}

/* Smooth transition for row interactions */
tbody tr {
  transition: background-color 0.15s ease;
}

/* Pagination styles */
.paginationContainer_tVixD {
  background: #131327;
  border-top: 1px solid #2E2F40;
}

.ant-pagination-item-link {
  color: #A3A4A4;
}

.ant-pagination-item-link:hover {
  color: #FFFFFF;
}
</style>
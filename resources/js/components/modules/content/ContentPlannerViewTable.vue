<template>
  <div class="min-h-screen">
    <!-- Header Section -->
    <div class="text-white">
      <div class="px-4 md:px-6 lg:px-10 py-6 md:py-8 lg:py-10">
        <!-- Back link and URL -->
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-4 gap-3">
          <a 
            :href="keywordData.fullUrl" 
            target="_blank" 
            rel="noopener noreferrer"
            class="flex items-center text-sm md:text-base text-blue-400 hover:text-blue-300 transition-colors truncate max-w-[250px] md:max-w-none"
          >
            {{ keywordData.domain }}
            <svg class="w-3 h-3 md:w-4 md:h-4 ml-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
          </a>

          <div class="flex gap-2 md:gap-3">

            <button @click="handleExport" class="flex items-center bg-gradient-to-r from-[#2297FC] to-[#8448C8] opacity-100 hover:opacity-100 px-3 md:px-6 py-1.5 md:py-2 text-xs md:text-sm rounded-lg font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
              <svg class="w-3 h-3 md:w-4 md:h-4 mr-1 md:mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
              <span class="hidden md:inline">Export</span>
            </button>
            
          </div>
        </div>

        <!-- Main heading and stats -->
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
          <div class="w-full md:w-auto">
            <div class="flex items-center mb-2 md:mb-1">
              <button 
                @click="$emit('back')"
                class="mr-2 md:mr-3 p-1 hover:bg-gray-700 rounded transition-colors flex-shrink-0"
              >
                <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
              </button>
              <h1 class="text-base md:text-lg lg:text-xl font-medium">
                {{ keywordData.topics }} topic ideas found for "{{ keywordData.keyword }}"
              </h1>
            </div>
            
            <div class="flex items-center gap-2">
              <img 
                :src="getCountryFlag(keywordData.country)" 
                :alt="getCountryName(keywordData.country)"
                class="w-4 h-3 ml-6 md:ml-8 object-cover rounded-sm"
              />
              <span class="text-sm md:text-base text-gray-300">{{ getCountryName(keywordData.country) }}</span>
            </div>
          </div>

          <!-- <div class="text-left md:text-right text-gray-400 text-xs md:text-sm ml-6 md:ml-0">
            Last Update: {{ lastUpdate }}
          </div> -->
        </div>

        <!-- Instructions -->
        <div class="mt-4 md:mt-6 p-3 md:p-4 rounded-lg">
          <h3 class="text-sm md:text-base font-medium mb-2">Create a content plan or content marketing calendar in minutes</h3>
          <div class="space-y-1 text-xs md:text-sm text-gray-300">
            <div>1. Browse hundreds of relevant keyword clusters</div>
            <div>2. Find relevant article titles with 1-click</div>
            <div>3. Create and optimize articles</div>
          </div>
        </div>
      </div>
    </div>

 
    <!-- Clusters Table -->
    <div class="px-4 md:px-6 lg:px-10 py-4 md:py-6 lg:py-8"></div>
      <div class="bg-[#131327] rounded-lg border-gray-900 border-t-0 overflow-hidden mb-5">
        <!-- Table -->
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y border-[#2E2F40]">
            <thead class="bg-[#18182C]">
              <!-- Embedded filters row -->
              <tr>
                <th :colspan="tableColumns.length + 2" class="px-3 md:px-6 py-3 md:py-4">
                  <div class="rounded-md px-2 md:px-4 py-3 md:py-4">
                    <!-- Common Words -->
                    <div class="mb-3">
                      <div class="text-gray-400 text-xs mb-2 md:mb-3">Commonly found words</div>
                      <div class="flex flex-wrap gap-1.5 md:gap-2">
                        <span 
                          v-for="tag in commonWords" 
                          :key="tag.word"
                          @click="toggleCommonWord(tag.word)"
                          class="px-2 md:px-3 py-0.5 md:py-1 rounded-full text-xs md:text-sm transition-colors cursor-pointer"
                          :class="selectedCommonWord === tag.word 
                            ? 'bg-[#2B82F7] text-white' 
                            : 'bg-gray-600 text-gray-300 hover:bg-gray-500'"
                          title="Filter by this word"
                        >
                          {{ tag.word }} ({{ tag.count }})
                        </span>
                      </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 md:gap-4">
                      <!-- Search -->
                      <div class="relative w-full md:w-auto">
                        <input
                          v-model="searchTerm"
                          type="text"
                          placeholder="Search"
                          class="pl-8 md:pl-10 pr-3 md:pr-4 py-1.5 md:py-2 text-sm md:text-base border !border-[#515151] text-white bg-transparent rounded-lg focus:outline-none w-full md:w-64"
                        />
                        <svg class="absolute left-2 md:left-3 top-2 md:top-2.5 w-4 h-4 md:w-5 md:h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                      </div>

                      <!-- Search Intent Filter -->
                      <select 
                        v-model="selectedSearchIntent"
                        class="cursor-pointer py-1.5 md:py-2 px-2 md:px-3 text-sm md:text-base bg-transparent !border-[#515151] text-white rounded-lg focus:border-green-500 focus:outline-none w-full md:w-auto"
                      >
                        <option value="">Search intent</option>
                        <option value="informational">Informational</option>
                        <option value="transactional">Transactional</option>
                        <option value="commercial">Commercial</option>
                        <option value="navigational">Navigational</option>
                      </select>

                      <!-- Keywords Filter -->
                      <div class="relative w-full md:w-auto">
                        <button 
                          @click="toggleKeywordsMenu"
                          class="flex items-center justify-center px-3 md:px-4 py-1.5 md:py-2 text-sm md:text-base bg-transparent text-white border !border-[#515151] rounded-lg transition-colors w-full md:w-auto"
                        >
                          Keywords
                          <svg class="w-3 h-3 md:w-4 md:h-4 ml-1 md:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                          </svg>
                        </button>
                        <div v-if="showKeywordsMenu" class="absolute z-30 mt-2 bg-[#131327] rounded-lg shadow-lg border border-[#515151] min-w-[240px] p-4">
                          <form @submit.prevent="applyKeywordsFilter">
                            <div class="mb-2">
                              <label class="flex items-center gap-2 cursor-pointer text-white">
                                <input type="radio" v-model="keywordsFilter.type" value="between" />
                                <span>between</span>
                              </label>
                              <div v-if="keywordsFilter.type === 'between'" class="flex gap-2 mt-2">
                                <input type="number" v-model.number="keywordsFilter.between[0]" placeholder="Min" class="border border-[#515151] bg-transparent text-white rounded px-2 py-1 w-20 placeholder-gray-400" />
                                <span class="text-white">and</span>
                                <input type="number" v-model.number="keywordsFilter.between[1]" placeholder="Max" class="border border-[#515151] bg-transparent text-white rounded px-2 py-1 w-20 placeholder-gray-400" />
                              </div>
                            </div>
                            <div class="mb-2">
                              <label class="flex items-center gap-2 cursor-pointer text-white">
                                <input type="radio" v-model="keywordsFilter.type" value="greater" />
                                <span>greater than</span>
                              </label>
                              <div v-if="keywordsFilter.type === 'greater'" class="mt-2">
                                <input type="number" v-model.number="keywordsFilter.greater" placeholder="Value" class="border border-[#515151] bg-transparent text-white rounded px-2 py-1 w-20 placeholder-gray-400" />
                              </div>
                            </div>
                            <div class="mb-2">
                              <label class="flex items-center gap-2 cursor-pointer text-white">
                                <input type="radio" v-model="keywordsFilter.type" value="less" />
                                <span>less than</span>
                              </label>
                              <div v-if="keywordsFilter.type === 'less'" class="mt-2">
                                <input type="number" v-model.number="keywordsFilter.less" placeholder="Value" class="border border-[#515151] bg-transparent text-white rounded px-2 py-1 w-20 placeholder-gray-400" />
                              </div>
                            </div>
                            <div class="flex justify-end gap-2 mt-4">
                              <button type="button" @click="resetKeywordsFilter" class="px-4 py-2 rounded bg-transparent border border-[#515151] text-white">Cancel</button>
                              <button type="submit" class="px-4 py-2 rounded bg-gradient-to-r from-[#2297FC] to-[#8448C8] text-white font-semibold">Apply Filter</button>
                            </div>
                          </form>
                        </div>
                      </div>

                      <!-- KD Filter -->
                      <select 
                        v-model="selectedKD"
                        class="px-2 md:px-4 py-1.5 md:py-2 text-sm md:text-base border !border-[#515151] bg-transparent text-white rounded-lg focus:border-green-500 focus:outline-none w-full md:w-auto"
                      >
                        <option value="">KD</option>
                        <option value="very-easy">Very Easy (1-10)</option>
                        <option value="easy">Easy (11-30)</option>
                        <option value="medium">Medium (31-50)</option>
                        <option value="hard">Hard (51-70)</option>
                        <option value="very-hard">Very Hard (71-100)</option>
                      </select>

                      <!-- MSV Filter -->
                      <div class="relative w-full md:w-auto">
                        <button 
                          @click="toggleMSVMenu"
                          class="flex items-center justify-center px-3 md:px-4 py-1.5 md:py-2 text-sm md:text-base bg-transparent text-white border !border-[#515151] rounded-lg transition-colors w-full md:w-auto"
                        >
                          MSV
                          <svg class="w-3 h-3 md:w-4 md:h-4 ml-1 md:ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                          </svg>
                        </button>
                        <div v-if="showMSVMenu" class="absolute z-30 mt-2 bg-[#131327] rounded-lg shadow-lg border border-[#515151] min-w-[240px] p-4">
                          <form @submit.prevent="applyMSVFilter">
                            <div class="mb-2">
                              <label class="flex items-center gap-2 cursor-pointer text-white">
                                <input type="radio" v-model="msvFilter.type" value="between" />
                                <span>between</span>
                              </label>
                              <div v-if="msvFilter.type === 'between'" class="flex gap-2 mt-2">
                                <input type="number" v-model.number="msvFilter.between[0]" placeholder="Min" class="border border-[#515151] bg-transparent text-white rounded px-2 py-1 w-20 placeholder-gray-400" />
                                <span class="text-white">and</span>
                                <input type="number" v-model.number="msvFilter.between[1]" placeholder="Max" class="border border-[#515151] bg-transparent text-white rounded px-2 py-1 w-20 placeholder-gray-400" />
                              </div>
                            </div>
                            <div class="mb-2">
                              <label class="flex items-center gap-2 cursor-pointer text-white">
                                <input type="radio" v-model="msvFilter.type" value="greater" />
                                <span>greater than</span>
                              </label>
                              <div v-if="msvFilter.type === 'greater'" class="mt-2">
                                <input type="number" v-model.number="msvFilter.greater" placeholder="Value" class="border border-[#515151] bg-transparent text-white rounded px-2 py-1 w-20 placeholder-gray-400" />
                              </div>
                            </div>
                            <div class="mb-2">
                              <label class="flex items-center gap-2 cursor-pointer text-white">
                                <input type="radio" v-model="msvFilter.type" value="less" />
                                <span>less than</span>
                              </label>
                              <div v-if="msvFilter.type === 'less'" class="mt-2">
                                <input type="number" v-model.number="msvFilter.less" placeholder="Value" class="border border-[#515151] bg-transparent text-white rounded px-2 py-1 w-20 placeholder-gray-400" />
                              </div>
                            </div>
                            <div class="flex justify-end gap-2 mt-4">
                              <button type="button" @click="resetMSVFilter" class="px-4 py-2 rounded bg-transparent border border-[#515151] text-white">Cancel</button>
                              <button type="submit" class="px-4 py-2 rounded bg-gradient-to-r from-[#2297FC] to-[#8448C8] text-white font-semibold">Apply Filter</button>
                            </div>
                          </form>
                        </div>
                      </div>

                      <!-- Selection + Action -->
                      <div class="flex flex-col md:flex-row items-stretch md:items-center gap-2 md:gap-4 w-full md:w-auto md:ml-auto">
                        <div v-if="selectedClusters.length > 0" class="flex items-center justify-between md:justify-start p-2 border !border-[#515151] text-white bg-transparent rounded-lg">
                          <div class="flex items-center">
                            <span class="text-xs md:text-sm text-white">Selected:</span>
                            <span class="font-semibold text-white ml-1">{{ selectedClusters.length }}</span>
                          </div>
                          <button 
                            @click="clearSelection"
                            class="ml-2 md:ml-3 text-red-600 hover:text-blue-800 text-xs md:text-sm font-medium"
                          >
                            Deselect all
                          </button>
                        </div>

                        <button 
                          :disabled="selectedClusters.length === 0"
                          class="flex items-center justify-center bg-gradient-to-r from-[#2297FC] to-[#8448C8] text-white opacity-100 hover:opacity-100 px-4 md:px-6 py-1.5 md:py-2 text-sm md:text-base rounded-lg font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed w-full md:w-auto"
                          @click="openCreateArticlesModal"
                        >
                          + Create articles
                        </button>
                      </div>
                    </div>
                  </div>
                </th>
              </tr>
              <tr>
                <th class="px-1 md:px-2 py-2 text-center bg-[#18182C]">
                  <input type="checkbox" :checked="allSelected" @change="toggleSelectAll" class="bg-transparent text-white w-3 h-3 md:w-4 md:h-4 border border-gray-400 focus:ring-2 focus:ring-blue-500" />
                </th>
                <th class="sticky left-0 bg-[#18182C] px-3 md:px-6 py-2 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider min-w-48 md:min-w-64 z-10 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.1)]">
                  Cluster / Keywords
                </th>
                <th
                  v-for="column in tableColumns"
                  :key="column.key"
                  @click="handleSort(column.key)"
                  class="px-3 md:px-6 py-2 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider cursor-pointer hover:bg-[#2A2A3C] min-w-20 md:min-w-24 whitespace-nowrap"
                >
                  <div class="flex items-center justify-between">
                    <span class="whitespace-pre-line">{{ column.label }}</span>
                    <div class="flex flex-col">
                      <svg class="w-3 h-3" :class="getSortClass(column.key, 'asc')" fill="currentColor" viewBox="0 0 1024 1024">
                        <path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z" />
                      </svg>
                      <svg class="w-3 h-3" :class="getSortClass(column.key, 'desc')" fill="currentColor" viewBox="0 0 1024 1024">
                        <path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z" />
                      </svg>
                    </div>
                  </div>
                </th>
              </tr>
            </thead>

            <tbody class="bg-[#131327] divide-y divide-gray-900">
              <tr v-if="paginatedClusters.length === 0" class="text-center">
                <td :colspan="tableColumns.length + 2" class="px-6 py-12">
                  <div class="flex flex-col items-center">
                    <svg class="w-16 h-16 text-gray-600 mb-4" fill="currentColor" viewBox="0 0 64 41">
                      <g transform="translate(0 1)" fill="none" fill-rule="evenodd">
                        <ellipse class="fill-gray-700" cx="32" cy="33" rx="32" ry="7" />
                        <g class="fill-gray-600" fill-rule="nonzero">
                          <path d="M55 12.76L44.854 1.258C44.367.474 43.656 0 42.907 0H21.093c-.749 0-1.46.474-1.947 1.257L9 12.761V22h46v-9.24z" />
                          <path d="M41.613 15.931c0-1.605.994-2.93 2.227-2.931H55v18.137C55 33.26 53.68 35 52.05 35h-40.1C10.32 35 9 33.259 9 31.137V13h11.16c1.233 0 2.227 1.323 2.227 2.928v.022c0 1.605 1.005 2.901 2.237 2.901h14.752c1.232 0 2.237-1.308 2.237-2.913v-.007z" />
                        </g>
                      </g>
                    </svg>
                    <p class="text-gray-500">No data</p>
                  </div>
                </td>
              </tr>

              <tr
                v-for="cluster in paginatedClusters"
                :key="cluster.id"
                class="hover:bg-[#2A2A3C] cursor-pointer transition-colors group"
                @click="viewCluster(cluster.id)"
              >
                <td class="px-1 md:px-2 py-2 md:py-3 text-center bg-[#131327] group-hover:bg-[#2A2A3C]">
                  <input
                    type="checkbox"
                    :checked="selectedClusters.includes(cluster.id)"
                    @change.stop="toggleSelect(cluster.id)"
                    class="bg-transparent text-white w-3 h-3 md:w-4 md:h-4 border border-gray-400 focus:ring-2 focus:ring-blue-500"
                  />
                </td>

                <td class="sticky left-0 bg-[#131327] px-3 md:px-6 py-2 md:py-3 whitespace-nowrap z-10 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.1)] group-hover:bg-[#2A2A3C]">
                  <div class="text-xs md:text-sm font-medium text-[#FFFFFF]">{{ cluster.name }}</div>
                  <div class="text-xs md:text-sm text-gray-400 max-w-36 md:max-w-48">
                    <span class="truncate block">
                    {{ cluster.keywords.slice(0, 4).join(', ') }}
                    </span>

                    <!-- +X trigger -->
                    <span 
                      v-if="cluster.keywords.length > 4" 
                      class="text-blue-400 cursor-pointer hover:text-blue-300 whitespace-nowrap select-none"
                      @mouseenter="showKeywordsTooltip(cluster, $event)"
                      @mousemove="moveKeywordsTooltip($event)"
                      @mouseleave="scheduleHideTooltip"
                      @click.stop
                    >
                      +{{ cluster.keywords.length - 4 }}
                    </span>
                  </div>
                </td>

                <td v-for="column in tableColumns" :key="column.key" class="px-3 md:px-6 py-2 md:py-4 whitespace-nowrap text-center bg-[#131327] group-hover:bg-[#2A2A3C]">
                  <div class="text-xs md:text-sm text-[#FFFFFF]" :class="getScoreColor(cluster[column.key], column.key)">
                    <template v-if="column.key === 'msv'">
                      {{ formatNumber(cluster[column.key]) }}
                    </template>
                    <template v-else>
                      {{ formatScore(cluster[column.key]) }}
                    </template>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="paginationContainer_tVixD">
          <div class="flex flex-col md:flex-row justify-between items-center w-full px-2 py-4 gap-3">
            <!-- Total results info -->
            <span class="ant-pagination-total-text text-[#A3A4A4] text-xs order-2 md:order-1">
              {{ ((currentPage - 1) * pageSize) + 1 }}–{{ Math.min(currentPage * pageSize, totalItems) }} of {{ totalItems }} results shown
            </span>

            <!-- Pagination controls and page size selector -->
            <div class="flex items-center gap-2 md:gap-3 order-1 md:order-2">
              <ul class="ant-pagination pagination_owuk8 flex items-center space-x-1" 
                  v-if="totalPages > 1">
                <!-- Previous Button -->
                <li class="ant-pagination-prev" 
                    :class="{ 'opacity-50 pointer-events-none': currentPage === 1 }">
                  <button class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C] text-gray-400"
                          @click="currentPage = Math.max(1, currentPage - 1)">
                    <svg viewBox="64 64 896 896" width="14" height="14" fill="currentColor">
                      <path d="M724 218.3V141c0-6.7-7.7-10.4-12.9-6.3L260.3 486.8a31.86 31.86 0 000 50.3l450.8 352.1c5.3 4.1 12.9.4 12.9-6.3v-77.3c0-4.9-2.3-9.6-6.1-12.6l-360-281 360-281.1c3.8-3 6.1-7.7 6.1-12.6z"></path>
                    </svg>
                  </button>
                </li>

                <!-- Page Numbers -->
                <li v-for="page in visiblePages" :key="page"
                    class="ant-pagination-item cursor-pointer text-sm px-2 py-1 rounded"
                    :class="{
                      'bg-[#2B82F7] text-white': page === currentPage,
                      'text-gray-400 hover:bg-[#2A2A3C]': page !== currentPage,
                      'pointer-events-none': page === '...'
                    }"
                    @click="page !== '...' && (currentPage = page)">
                  {{ page }}
                </li>

                <!-- Next Button -->
                <li class="ant-pagination-next"
                    :class="{ 'opacity-50 pointer-events-none': currentPage === totalPages }">
                  <button class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C] text-gray-400"
                          @click="currentPage = Math.min(totalPages, currentPage + 1)">
                    <svg viewBox="64 64 896 896" width="14" height="14" fill="currentColor">
                      <path d="M765.7 486.8L314.9 134.7A7.97 7.97 0 00302 141v77.3c0 4.9 2.3 9.6 6.1 12.6l360 281.1-360 281.1c-3.9 3-6.1 7.7-6.1 12.6V883c0 6.7 7.7 10.4 12.9 6.3l450.8-352.1a31.96 31.96 0 000-50.4z"></path>
                    </svg>
                  </button>
                </li>
              </ul>

              <!-- Page Size Selector -->
              <select v-model="pageSize" class="py-1 px-1.5 md:px-2 border border-[#515151] bg-[#131327] text-white rounded-lg text-xs md:text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none">
                <option :value="10">10 / page</option>
                <option :value="25">25 / page</option>
                <option :value="50">50 / page</option>
              </select>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- GLOBAL KEYWORDS TOOLTIP (independent of table) -->
    <div
      v-if="tooltip.visible"
      ref="tooltipEl"
      class="keywords-tooltip fixed z-[99999] p-4 bg-white border border-gray-200 rounded-xl shadow-2xl max-w-[420px] min-w-[320px]"
      :style="tooltipStyle"
      @mouseenter="cancelHideTooltip"
      @mouseleave="hideKeywordsTooltip"
      @click.stop
    >
      <div class="flex items-center justify-between mb-3 pb-2 border-b border-gray-200">
        <div class="text-sm font-semibold text-gray-800">
          All Keywords ({{ tooltip.keywords.length }})
        </div>
        <button
          @click="hideKeywordsTooltip"
          class="text-gray-400 hover:text-gray-600 transition-colors p-1 rounded-full hover:bg-gray-100"
          title="Close"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <div class="text-sm text-gray-700 max-h-48 overflow-y-auto pr-2">
        <div class="grid grid-cols-1 gap-1">
          <span
            v-for="(keyword, index) in tooltip.keywords"
            :key="index"
            class="inline-block px-2 py-1 bg-gray-50 rounded text-xs hover:bg-gray-100 transition-colors cursor-pointer"
            title="Click to copy"
            @click="copyKeyword(keyword)"
          >
            {{ keyword }}
          </span>
        </div>
      </div>

      <!-- arrow -->
      <div
        class="absolute w-3 h-3 bg-white rotate-45 border border-gray-200 border-t-0 border-l-0"
        :style="arrowStyle"
      ></div>
    </div>

  <!-- Create Articles Modal -->
  <Modal :modelValue="showCreateArticlesModal" @update:modelValue="closeCreateArticlesModal" title="Create articles from clusters" size="4xl" :containerStyle="'bg-[#131327] text-white'" :modalBodyClass="'bg-[#131327] text-white'" :modalHeaderClass="'!bg-[#131327] text-white'" :modalFooterClass="'bg-[#131327] text-white'">
    <template #default>
      <div>
        <div class="mb-1 text-white text-xs md:text-sm">Each keyword cluster will be used for one article.</div>
        <div class="mb-1 text-white text-xs md:text-sm">We recommend selecting a maximum of 5 target keywords per article.</div>
        <div class="flex items-center gap-2 my-3">
          <svg class="w-3 h-3 md:w-4 md:h-4 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 6.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l7-7a1 1 0 000-1.414z"/></svg>
          <span class="text-green-500 text-xs md:text-sm">Quick select top 3 keywords in each cluster</span>
        </div>
        <div class="flex flex-col md:flex-row gap-3 md:gap-6 my-4">
          <div class="flex flex-col md:flex-row md:items-center gap-2">
            <span class="font-medium text-sm md:text-base">Select folder:</span>
            <select v-model="selectedFolder" class="bg-transparent border !border-[#515151] rounded px-2 py-1 text-sm md:text-base">
              <option v-for="folder in localFolders" :key="folder.id" :value="folder.id">{{ folder.folder_name || folder.name }}</option>
            </select>
          </div>
          <div class="flex flex-col md:flex-row md:items-center gap-2">
            <span class="font-medium text-sm md:text-base">Location:</span>
            <select v-model="selectedLocation" class="bg-transparent border !border-[#515151] rounded px-2 py-1 text-sm md:text-base">
              <option value="US">United States</option>
              <option value="GB">United Kingdom</option>
              <option value="CA">Canada</option>
            </select>
          </div>
        </div>
        <div class="mt-2">
          <div class="font-medium mb-2 flex items-center justify-between">
            <span>Articles to be created:</span>
            <span v-if="!checkingExistingArticles && selectedClusters.length > 0" class="text-sm text-gray-600">
              {{ clustersNeedingArticles.length }} of {{ selectedClusters.length }} need creation
            </span>
          </div>

          <!-- Loading state when checking existing articles -->
          <div v-if="checkingExistingArticles" class="flex items-center justify-center py-8">
            <div class="flex items-center text-gray-600">
              <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              Checking for existing articles...
            </div>
          </div>

          <div v-else class="grid grid-cols-1 md:grid-cols-1 gap-4">
            <div
              v-for="(cluster, idx) in clusters.filter(c => selectedClusters.includes(c.id))"
              :key="cluster.id"
              class="border !border-[#515151] rounded-lg p-4 bg-[#151529] flex flex-col gap-2 relative"
            >
              <div class="absolute top-2 left-5 text-white">#{{ idx + 1 }}</div>
              <div class="text-lg text-white font-semibold">{{ cluster.name }}</div>
             
              <!-- inside the Create Articles Modal card (within the v-for over selected clusters) -->
              <div class="text-xs text-white">
                Keywords:
                <span class="font-medium text-white">
                  {{ cluster.keywords.slice(0, 5).join(', ') }}
                </span>

                <!-- +X trigger (same hover-tooltips logic as table) -->
                <span
                  v-if="cluster.keywords.length > 5"
                  class="text-blue-600 cursor-pointer hover:text-blue-800 whitespace-nowrap select-none"
                  title="Show all keywords"
                  @mouseenter="showKeywordsTooltip(cluster, $event)"
                  @mousemove="moveKeywordsTooltip($event)"
                  @mouseleave="scheduleHideTooltip"
                  @click.stop
                >
                  +{{ cluster.keywords.length - 5 }}
                </span>
              </div>

              <div class="flex gap-4 text-xs mt-1">
                <div>SI: <span class="font-semibold">{{ cluster.searchIntent[0] ? (cluster.searchIntent[0].charAt(0).toUpperCase() + cluster.searchIntent[0].slice(1)) : '' }}</span></div>
                <div>MSV: <span class="font-semibold">{{ formatNumber(cluster.msv) }}</span></div>
                <div>KD: <span class="font-semibold">{{ cluster.kd !== undefined ? cluster.kd : '-' }}</span></div>
              </div>

              <!-- View Content Button (shown after article is created or if article already exists) -->
              <div v-if="createdArticlesData[cluster.id]" class="mt-3 flex items-center gap-2">
                <div class="flex items-center text-xs" :class="createdArticlesData[cluster.id].isExisting ? 'text-blue-600' : 'text-green-600'">
                  <svg v-if="!createdArticlesData[cluster.id].isExisting" class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 6.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l7-7a1 1 0 000-1.414z" clip-rule="evenodd"/>
                  </svg>
                  <svg v-else class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" clip-rule="evenodd"/>
                  </svg>
                  {{ createdArticlesData[cluster.id].isExisting ? 'Article Exists' : 'Article Created' }}
                </div>
                <button
                  @click="viewCreatedArticle(cluster.id)"
                  class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-1"
                  :disabled="viewingArticleId === cluster.id"
                >
                  <svg v-if="viewingArticleId === cluster.id" class="animate-spin h-3 w-3 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  {{ viewingArticleId === cluster.id ? 'Opening...' : 'View Content' }}
                </button>
              </div>

              <button
                v-if="!createdArticlesData[cluster.id] && !isCreatingArticles"
                class="absolute top-2 right-2 text-gray-400 hover:text-red-600"
                title="Remove"
                @click="selectedClusters.splice(selectedClusters.indexOf(cluster.id), 1)"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
              </button>

              <!-- Info icon for existing articles -->
              <div v-if="createdArticlesData[cluster.id] && createdArticlesData[cluster.id].isExisting" class="absolute top-2 right-2 text-blue-500" title="Article already exists">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
              </div>
            </div>
          </div>
        </div>

        <!-- Progress indicator -->
        <div v-if="isCreatingArticles" class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
          <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-medium text-blue-900">Creating Articles...</span>
            <span class="text-sm text-blue-700">{{ creationProgress.current }} / {{ creationProgress.total }}</span>
          </div>
          <div class="w-full bg-blue-200 rounded-full h-2 mb-2">
            <div
              class="bg-blue-600 h-2 rounded-full transition-all duration-300"
              :style="{ width: `${(creationProgress.current / creationProgress.total) * 100}%` }"
            ></div>
          </div>
          <div v-if="creationProgress.currentTitle" class="text-xs text-blue-600">
            Currently creating: {{ creationProgress.currentTitle }}
          </div>
        </div>
      </div>
    </template>
    <template #footer>
      <div class="flex flex-col md:flex-row justify-end gap-2 md:gap-3 p-3 md:p-4">
        <button
          @click="closeCreateArticlesModal"
          class="px-4 md:px-6 py-1.5 md:py-2 text-sm md:text-base rounded-lg border !border-[#515151] text-white font-medium disabled:opacity-50 disabled:cursor-not-allowed"
          :disabled="isCreatingArticles"
        >
          Cancel
        </button>
        <button
          v-if="shouldShowCreateButton || checkingExistingArticles"
          @click="handleCreateArticles"
          class="px-5 md:px-7 py-1.5 md:py-2 text-sm md:text-base rounded-lg bg-gradient-to-r from-[#2297FC] to-[#8448C8] opacity-100 hover:opacity-100 font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
          :disabled="clustersNeedingArticles.length === 0 || isCreatingArticles || checkingExistingArticles"
        >
          <span v-if="isCreatingArticles" class="flex items-center">
            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Creating...
          </span>
          <span v-else-if="checkingExistingArticles" class="flex items-center">
            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Checking...
          </span>
          <span v-else>
            Create {{ clustersNeedingArticles.length }} article<span v-if="clustersNeedingArticles.length !== 1">s</span>
            <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="arrow-right" class="w-4 h-4 ml-2" fill="currentColor" viewBox="0 0 448 512"><path d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
          </span>
        </button>

        <!-- Message when all articles already exist -->
        <div v-if="!shouldShowCreateButton && selectedClusters.length > 0 && !checkingExistingArticles && !isCreationComplete" class="px-4 md:px-7 py-1.5 md:py-2 rounded-lg bg-blue-100 text-blue-800 font-medium text-xs md:text-base flex items-center gap-2">
          <svg class="w-4 h-4 md:w-5 md:h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
          </svg>
          All selected articles already exist
        </div>

        <!-- Success message when creation is complete -->
        <div v-if="isCreationComplete" class="px-4 md:px-7 py-1.5 md:py-2 rounded-lg bg-green-100 text-green-800 font-medium text-xs md:text-base flex items-center gap-2">
          <svg class="w-4 h-4 md:w-5 md:h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 6.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l7-7a1 1 0 000-1.414z" clip-rule="evenodd"/>
          </svg>
          Articles created successfully! You can now view the content.
        </div>
      </div>
    </template>
  </Modal>

  <!-- Content Editor Modal -->
  <div v-if="showContentEditor" class="fixed inset-0 z-50 bg-black bg-opacity-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg w-full max-w-7xl h-full max-h-[90vh] overflow-hidden">
      <ContentEditor
        :document="contentEditorData"
        @back="closeContentEditor"
        :loading="false"
      />
    </div>
  </div>
</template>

<script setup>
import { computed, ref, watch, onMounted, onBeforeUnmount, nextTick } from 'vue'
import Modal from '../../common/Modal.vue'
import axios from '../../../plugins/axios'
import { useNotificationStore } from '../../../store/notification'
import { useAuthStore } from '@/store/auth'
import { 
  createArticle as apiCreateArticle,
  fetchRelatedKeywords as apiFetchRelatedKeywords,
  generateArticleWithAi as apiGenerateArticleWithAi,
  saveArticle as apiSaveArticle,
  getArticles as apiGetArticles,
  getContentOptimization as apiGetContentOptimization,
  updateArticle as apiUpdateArticle,
  saveScoreData as apiSaveScoreData
} from '../../../services/contentGeniusApis'

const props = defineProps({
  keywordData: { type: Object, required: true },
  folders: { type: Array, default: () => [] }
})
const emit = defineEmits(['back', 'viewArticle'])

/* --------------------- Folders state --------------------- */
const localFolders = ref([])

/* --------------------- Filters / table state --------------------- */
const searchTerm = ref('')
const selectedSearchIntent = ref('')
const selectedCommonWord = ref('')
const selectedKD = ref('')
const selectedStarred = ref('')
const showKeywordsFilter = ref(false)
const showMSVMenu = ref(false)
const showKeywordsMenu = ref(false)
const selectedClusters = ref([])
const lastUpdate = ref('2 months ago')
const msvFilter = ref({ type: '', between: [null, null], greater: null, less: null })
const keywordsFilter = ref({ type: '', between: [null, null], greater: null, less: null })

const clusters = computed(() => Array.isArray(props.keywordData.clusters) ? props.keywordData.clusters : [])
const commonWords = computed(() => Array.isArray(props.keywordData.common_words) ? props.keywordData.common_words : [])

const getAuthToken = () => {
  return localStorage.getItem('token') || ''
}

const tableColumns = [
  { key: 'msv', label: 'MSV' },
  { key: 'difficulty', label: 'Keyword Difficulty' },
  { key: 'kd', label: 'KD' },
  { key: 'searchIntent', label: 'Search Intent' }
]

const sortField = ref('')
const sortDirection = ref('asc')
const currentPage = ref(1)
const pageSize = ref(10)
const openRowMenuId = ref(null)

const getScoreColor = (score, columnKey) => {
  // Handle different column types with appropriate color logic
  if (columnKey === 'kd') {
    // For KD (Keyword Difficulty): Lower scores are better (easier to rank)
    if (score <= 20) return 'text-green-600 font-semibold'    // Very Easy (0-20)
    if (score <= 40) return 'text-yellow-600 font-semibold'   // Easy (21-40)
    if (score <= 60) return 'text-orange-600 font-semibold'   // Medium (41-60)
    return 'text-red-600 font-semibold'                       // Hard (61-100)
  } else if (columnKey === 'difficulty') {
    // For Difficulty (text values): Easier is better
    if (score === 'very-easy') return 'text-green-600 font-semibold'
    if (score === 'easy') return 'text-yellow-600 font-semibold'
    if (score === 'medium') return 'text-orange-600 font-semibold'
    if (score === 'hard') return 'text-red-600 font-semibold'
    if (score === 'very-hard') return 'text-red-600 font-semibold'
    return 'text-gray-600 font-semibold'  // Unknown value
  } else if (columnKey === 'searchIntent') {
    // For Search Intent: Handle array of text values
    if (Array.isArray(score)) {
      // If it's an array, show the first intent or join them
      const firstIntent = score[0] || ''
      // Color based on intent type - informational is generally good for content
      if (firstIntent === 'informational') return 'text-green-600 font-semibold'
      if (firstIntent === 'commercial') return 'text-yellow-600 font-semibold'
      if (firstIntent === 'transactional') return 'text-orange-600 font-semibold'
      if (firstIntent === 'navigational') return 'text-blue-600 font-semibold'
      return 'text-gray-600 font-semibold'
    }
    // Fallback for non-array values
    return 'text-gray-600 font-semibold'
  } else if (columnKey === 'msv') {
    // For MSV (Monthly Search Volume): Higher is generally better
    if (score >= 1000) return 'text-green-600 font-semibold'
    if (score >= 100) return 'text-yellow-600 font-semibold'
    if (score >= 10) return 'text-orange-600 font-semibold'
    return 'text-red-600 font-semibold'
  } else {
    // Default: Higher scores are better
    if (score >= 80) return 'text-green-600 font-semibold'
    if (score >= 60) return 'text-yellow-600 font-semibold'
    if (score >= 40) return 'text-orange-600 font-semibold'
    return 'text-red-600 font-semibold'
  }
}
const formatScore = (score) => {
  if (score === undefined || score === null) return '-'
  if (Array.isArray(score)) {
    // For arrays (like searchIntent), join with comma and capitalize first letter
    return score.map(item => 
      typeof item === 'string' ? item.charAt(0).toUpperCase() + item.slice(1) : item
    ).join(', ')
  }
  return score.toString()
}
const getSortClass = (field, dir) => (sortField.value === field && sortDirection.value === dir ? 'text-blue-500' : 'text-gray-300')
const handleSort = (field) => {
  if (sortField.value === field) sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc'
  else { sortField.value = field; sortDirection.value = 'desc' }
}
const toggleMSVMenu = () => (showMSVMenu.value = !showMSVMenu.value)
const toggleKeywordsMenu = () => (showKeywordsMenu.value = !showKeywordsMenu.value)
const applyMSVFilter = () => (showMSVMenu.value = false)
const applyKeywordsFilter = () => (showKeywordsMenu.value = false)
const resetMSVFilter = () => { msvFilter.value = { type: '', between: [null, null], greater: null, less: null }; showMSVMenu.value = false }
const resetKeywordsFilter = () => { keywordsFilter.value = { type: '', between: [null, null], greater: null, less: null }; showKeywordsMenu.value = false }

const filteredClusters = computed(() => {
  let filtered = clusters.value
  if (searchTerm.value) {
    const term = searchTerm.value.toLowerCase()
    filtered = filtered.filter(c => c.name.toLowerCase().includes(term) || c.keywords.some(k => k.toLowerCase().includes(term)))
  }
  if (selectedCommonWord.value) {
    const w = selectedCommonWord.value.toLowerCase()
    filtered = filtered.filter(c => c.name.toLowerCase().includes(w) || c.keywords.some(k => k.toLowerCase().includes(w)))
  }
  if (selectedSearchIntent.value) filtered = filtered.filter(c => c.searchIntent.includes(selectedSearchIntent.value))
  if (selectedKD.value) filtered = filtered.filter(c => c.difficulty === selectedKD.value)
  if (selectedStarred.value) filtered = filtered.filter(c => selectedStarred.value === 'starred' ? c.starred : !c.starred)

  // MSV filter logic
  if (msvFilter.value.type === 'between' && msvFilter.value.between[0] != null && msvFilter.value.between[1] != null) {
    filtered = filtered.filter(c => c.msv >= msvFilter.value.between[0] && c.msv <= msvFilter.value.between[1])
  } else if (msvFilter.value.type === 'greater' && msvFilter.value.greater != null) {
    filtered = filtered.filter(c => c.msv > msvFilter.value.greater)
  } else if (msvFilter.value.type === 'less' && msvFilter.value.less != null) {
    filtered = filtered.filter(c => c.msv < msvFilter.value.less)
  }

  // Keyword count filter logic
  if (keywordsFilter.value.type === 'between' && keywordsFilter.value.between[0] != null && keywordsFilter.value.between[1] != null) {
    filtered = filtered.filter(c => c.keywords.length >= keywordsFilter.value.between[0] && c.keywords.length <= keywordsFilter.value.between[1])
  } else if (keywordsFilter.value.type === 'greater' && keywordsFilter.value.greater != null) {
    filtered = filtered.filter(c => c.keywords.length > keywordsFilter.value.greater)
  } else if (keywordsFilter.value.type === 'less' && keywordsFilter.value.less != null) {
    filtered = filtered.filter(c => c.keywords.length < keywordsFilter.value.less)
  }
  return filtered
})

const totalItems = computed(() => filteredClusters.value.length)
const totalPages = computed(() => Math.ceil(filteredClusters.value.length / pageSize.value))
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

const paginatedClusters = computed(() => {
  let arr = [...filteredClusters.value]
  if (sortField.value) {
    arr.sort((a, b) => {
      let av = a[sortField.value], bv = b[sortField.value]
      if (sortField.value === 'msv' || sortField.value === 'kd') { av = Number(av); bv = Number(bv) }
      return sortDirection.value === 'asc' ? (av > bv ? 1 : av < bv ? -1 : 0) : (av < bv ? 1 : av > bv ? -1 : 0)
    })
  }
  const start = (currentPage.value - 1) * pageSize.value
  return arr.slice(start, start + pageSize.value)
})

const allSelected = computed(() => paginatedClusters.value.length > 0 && paginatedClusters.value.every(c => selectedClusters.value.includes(c.id)))
const toggleSelect = (id) => { const i = selectedClusters.value.indexOf(id); i > -1 ? selectedClusters.value.splice(i, 1) : selectedClusters.value.push(id) }
const toggleSelectAll = () => { selectedClusters.value = allSelected.value ? [] : paginatedClusters.value.map(c => c.id) }
const clearSelection = () => (selectedClusters.value = [])

// Toggle a common-word filter pill
const toggleCommonWord = (word) => {
  if (selectedCommonWord.value === word) {
    selectedCommonWord.value = ''
  } else {
    selectedCommonWord.value = word
    // Also update searchTerm UI input to reflect selection (optional)
    searchTerm.value = ''
    currentPage.value = 1
  }
}

const showCreateArticlesModal = ref(false)
const selectedFolder = ref('')
const selectedLocation = ref('US')
const aiQuota = ref({ used: 6, total: 90 })
const targetKeywords = ref({ used: 8, total: 5000 })
const isCreatingArticles = ref(false)
const creationProgress = ref({ current: 0, total: 0, currentTitle: '' })
const createdArticlesData = ref({}) // Store created article data by cluster ID
const viewingArticleId = ref(null) // Track which article is being viewed
const checkingExistingArticles = ref(false) // Loading state for checking existing articles
const notificationStore = useNotificationStore()
const authStore = useAuthStore()

// Computed property to determine clusters that need articles created
const clustersNeedingArticles = computed(() => {
  return selectedClusters.value.filter(clusterId => {
    return !createdArticlesData.value[clusterId] || !createdArticlesData.value[clusterId].isExisting
  })
})

// Computed property to check if create button should be shown
const shouldShowCreateButton = computed(() => {
  return clustersNeedingArticles.value.length > 0
})

// Computed property to check if creation process is complete
const isCreationComplete = computed(() => {
  return !isCreatingArticles.value &&
         selectedClusters.value.length > 0 &&
         Object.keys(createdArticlesData.value).length > 0 &&
         clustersNeedingArticles.value.length === 0
})

/* --------------------- Tooltip (global, cursor-follow) --------------------- */
const tooltip = ref({
  visible: false,
  keywords: [],
  clusterId: null
})
const tooltipEl = ref(null)
const tooltipX = ref(0)
const tooltipY = ref(0)
const tooltipSide = ref('bottom') // 'bottom' | 'top'
let hideTimer = null
let rafId = null

function showKeywordsTooltip(cluster, evt) {
  tooltip.value.visible = true
  tooltip.value.keywords = cluster.keywords
  tooltip.value.clusterId = cluster.id
  cancelHideTooltip()
  // Initial position
  moveKeywordsTooltip(evt)
}

function moveKeywordsTooltip(evt) {
  if (!tooltip.value.visible) return
  // RAF to avoid jank
  if (rafId) cancelAnimationFrame(rafId)
  rafId = requestAnimationFrame(() => {
    const offset = 12
    const mouseX = evt.clientX
    const mouseY = evt.clientY
    const el = tooltipEl.value
    const width = el ? el.offsetWidth : 360
    const height = el ? el.offsetHeight : 180

    let x = mouseX + offset
    let y = mouseY + offset

    // clamp horizontally
    const maxLeft = window.innerWidth - width - 8
    x = Math.max(8, Math.min(x, maxLeft))

    // flip vertically if not enough space below
    const spaceBelow = window.innerHeight - (mouseY + offset)
    if (spaceBelow < height + 16) {
      y = mouseY - height - offset
      tooltipSide.value = 'top'
    } else {
      tooltipSide.value = 'bottom'
    }

    // clamp vertically
    y = Math.max(8, Math.min(y, window.innerHeight - height - 8))

    tooltipX.value = x
    tooltipY.value = y
  })
}

function scheduleHideTooltip() {
  cancelHideTooltip()
  hideTimer = setTimeout(() => hideKeywordsTooltip(), 120) // small delay to allow moving into tooltip
}
function cancelHideTooltip() {
  if (hideTimer) { clearTimeout(hideTimer); hideTimer = null }
}
function hideKeywordsTooltip() {
  cancelHideTooltip()
  tooltip.value.visible = false
  tooltip.value.keywords = []
  tooltip.value.clusterId = null
}

const tooltipStyle = computed(() => ({
  left: `${tooltipX.value}px`,
  top: `${tooltipY.value}px`
}))

const arrowStyle = computed(() => {
  const side = tooltipSide.value
  return side === 'bottom'
    ? { top: '-6px', left: '16px' }
    : { bottom: '-6px', left: '16px' }
})

function copyKeyword(k) {
  navigator.clipboard.writeText(k).catch(() => {})
}

// Export selected (or first visible) cluster as CSV via API
async function handleExport() {
  try {
    const preferred = selectedClusters.value[0]
    const fallback = paginatedClusters.value.length ? paginatedClusters.value[0].id : null
    const clusterId = preferred || fallback
    if (!clusterId) return

    // planner_id comes from parent dataset (current keywordData record in DB)
    const plannerId = props.keywordData.id || 0

    const resp = await axios.post('/content/planner/export', { planner_id: plannerId, cluster_id: clusterId }, { responseType: 'blob' })
    const blob = resp.data
    const url = URL.createObjectURL(blob)
    const a = document.createElement('a')
    a.href = url
    a.download = 'content-planner-export.csv'
    document.body.appendChild(a)
    a.click()
    a.remove()
    URL.revokeObjectURL(url)
  } catch (err) {
    console.error('Export failed', err)
  }
}

// Share: create/get public URL and copy to clipboard
async function handleShare() {
  try {
    const plannerId = props.keywordData.id || 0
    if (!plannerId) return
    const resp = await axios.post('/content/planner/share', { planner_id: plannerId })
    const url = resp.data?.url
    if (!url) return
    await navigator.clipboard.writeText(url)
    // Simple toast-style feedback
    alert('Copied to clipboard')
  } catch (e) {
    console.error('Share failed', e)
  }
}

/* --------------------- Misc helpers / events --------------------- */
function viewCluster() { /* implement navigation if needed */ }
function getCountryFlag(code) { return code ? `https://flagcdn.com/w20/${code.toLowerCase()}.png` : '' }
function getCountryName(code) {
  const m = { US: 'United States', GB: 'United Kingdom', CA: 'Canada', AU: 'Australia', DE: 'Germany' }
  return m[code] || 'Unknown'
}

// Function to fetch folders from API
const fetchFolders = async () => {
  try {
    const auth = useAuthStore()
    const token = localStorage.getItem('token')
    
    const response = await axios.get('/api/folders', {
      params: { user_id: auth.user?.id },
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json'
      }
    })
    
    if (response.data.success && Array.isArray(response.data.data)) {
      localFolders.value = response.data.data
    }
  } catch (error) {
    console.error('Error fetching folders:', error)
    localFolders.value = []
  }
}

// Fetch folders when component mounts
onMounted(() => {
  fetchFolders()
})

// Watch for both props.folders and localFolders to set default selection
watch(() => props.folders, (nf) => { 
  if (Array.isArray(nf) && nf.length > 0) {
    localFolders.value = nf
    selectedFolder.value = nf[0].id
  }
}, { immediate: true })

watch(() => localFolders.value, (nf) => { 
  if (Array.isArray(nf) && nf.length > 0 && !selectedFolder.value) {
    selectedFolder.value = nf[0].id
  }
}, { immediate: true })

function onWindowScrollOrResize() {
  // If tooltip open, keep it within viewport (re-clamp)
  if (tooltip.value.visible) {
    nextTick(() => {
      const el = tooltipEl.value
      if (!el) return
      const width = el.offsetWidth
      const height = el.offsetHeight
      tooltipX.value = Math.max(8, Math.min(tooltipX.value, window.innerWidth - width - 8))
      tooltipY.value = Math.max(8, Math.min(tooltipY.value, window.innerHeight - height - 8))
    })
  }
}

onMounted(() => {
  window.addEventListener('scroll', onWindowScrollOrResize, true)
  window.addEventListener('resize', onWindowScrollOrResize)
})
onBeforeUnmount(() => {
  window.removeEventListener('scroll', onWindowScrollOrResize, true)
  window.removeEventListener('resize', onWindowScrollOrResize)
  if (rafId) cancelAnimationFrame(rafId)
})

/* --------------------- Helper Functions --------------------- */
const getKeywordsArray = (keywordsString) => {
  if (!keywordsString) return []
  return keywordsString.split(',').map(k => k.trim()).filter(k => k.length > 0)
}

// Enforce API constraint: each keyword must be at most 6 words
const sanitizeKeywordsForOptimization = (inputKeywords) => {
  if (!Array.isArray(inputKeywords)) return []
  const maxWords = 6

  const filtered = inputKeywords
    .map(k => (k || '').toString().trim())
    .filter(k => k.length > 0)
    .map(k => {
      const words = k.split(/\s+/)
      return words.length > maxWords ? words.slice(0, maxWords).join(' ') : k
    })
    .filter(k => k.split(/\s+/).length <= maxWords)

  // Guarantee at least one keyword: fallback to truncated first keyword
  if (filtered.length === 0 && inputKeywords.length > 0) {
    const words = String(inputKeywords[0]).trim().split(/\s+/).slice(0, maxWords)
    if (words.length > 0) filtered.push(words.join(' '))
  }
  return filtered
}

const getFormattedDate = () => {
  const now = new Date()
  return now.toISOString().slice(0, 19).replace('T', ' ')
}

const getFormatedKeyWords = (apiResponse) => {
  console.log('getFormatedKeyWords input:', apiResponse)

  // Handle API response structure
  let data = apiResponse
  if (apiResponse && apiResponse.data && Array.isArray(apiResponse.data)) {
    data = apiResponse.data
  } else if (!Array.isArray(apiResponse)) {
    console.warn('Invalid keyword data format:', apiResponse)
    return { relatedKeywords: [], suggestedKeywords: [] }
  }

  const relatedKeywords = []
  const suggestedKeywords = []

  data.forEach((item) => {
    console.log('Processing keyword item:', item)

    // Handle related keywords - check both formats
    if (item.related_keywords?.data && Array.isArray(item.related_keywords.data)) {
      relatedKeywords.push(...item.related_keywords.data)
    } else if (Array.isArray(item.related_keywords)) {
      relatedKeywords.push(...item.related_keywords)
    }

    // Handle suggested keywords - check both formats
    if (item.suggested_keywords?.data && Array.isArray(item.suggested_keywords.data)) {
      suggestedKeywords.push(...item.suggested_keywords.data)
    } else if (Array.isArray(item.suggested_keywords)) {
      suggestedKeywords.push(...item.suggested_keywords)
    }
  })

  // If no keywords found at all, create a fallback keyword from the first item
  if (relatedKeywords.length === 0 && data.length > 0 && data[0].keyword) {
    console.log('No keywords found, creating fallback keyword')
    relatedKeywords.push({
      text: data[0].keyword,
      keyword: data[0].keyword,
      metrics: {
        sv: 0,
        kd: 0,
        cpc: 0
      },
      avg_search_volume: 0,
      keyword_difficulty: 0,
      cpc: 0
    })
  }

  console.log('Formatted result:', { relatedKeywords, suggestedKeywords })
  return { relatedKeywords, suggestedKeywords }
}

const formatCPC = (value) => {
  if (value == null) return '$0'
  const num = parseFloat(String(value).replace(/[^0-9.]/g, '')) || 0
  return '$' + num
}





/* --------------------- API Functions --------------------- */
const createArticle = async (title, keywords) => {
  const createdOn = getFormattedDate()
  const count = keywords.length
  const userName = authStore.user.name
  const userEmail = authStore.user.email

  const response = await fetch('/api/article', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${getAuthToken()}`,
    },
    body: JSON.stringify({
      keywords: keywords,
      title: title,
      status: "Needs review",
      word_count: count,
      assignee_name: userName,
      assignee_email: userEmail,
      created_on: createdOn,
      folder_id: selectedFolder.value
    })
  })

  const data = await response.json()
  return data
}

const getRelatedKeywords = async (keywords, location) => {
  return await apiFetchRelatedKeywords(keywords, "English", location, getAuthToken())
}

// Minimal radio-list selector using SweetAlert (no cards)
const chooseContentTypeSimple = async () => {
  const html = `
  <fieldset class="text-left">
      <legend class="sr-only text-white">Content type</legend>
      <div class="space-y-3 mt-2">
        <label class="flex items-center gap-3 p-2 rounded-md cursor-pointer" style="transition: all 0.2s; background-color: transparent;">
          <input type="radio" name="ct" value="Web 2.0" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500">
          <span style="color: white; transition: color 0.2s;">Web 2.0</span>
        </label>
        <label class="flex items-center gap-3 p-2 rounded-md cursor-pointer" style="transition: all 0.2s; background-color: transparent;">
          <input type="radio" name="ct" value="On-Page" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500">
          <span style="color: white; transition: color 0.2s;">On-Page Articles</span>
        </label>
        <label class="flex items-center gap-3 p-2 rounded-md cursor-pointer" style="transition: all 0.2s; background-color: transparent;">
          <input type="radio" name="ct" value="Off-Page" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500">
          <span style="color: white; transition: color 0.2s;">Off-Page Blogs</span>
        </label>
        <label class="flex items-center gap-3 p-2 rounded-md cursor-pointer" style="transition: all 0.2s; background-color: transparent;">
          <input type="radio" name="ct" value="Press Release" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500">
          <span style="color: white; transition: color 0.2s;">Press Release</span>
        </label>
      </div>
    </fieldset>`

  const res = await Swal.fire({
    title: 'Select Article Type',
    html,
    showCancelButton: true,
    confirmButtonText: 'Continue',
    cancelButtonText: 'Cancel',
    customClass: {
      popup: 'rounded-2xl',
      title: 'text-2xl font-bold text-white',
      confirmButton: 'bg-[#2B82F7]  focus:ring-4 focus:ring-indigo-300 disabled:opacity-50 disabled:cursor-not-allowed',
      cancelButton: 'bg-slate-200 text-slate-700 hover:bg-slate-300 ml-3'
    },
    didOpen: () => {
      const container = Swal.getHtmlContainer()
      const radios = container.querySelectorAll('input[name="ct"]')
      const confirmBtn = Swal.getConfirmButton()
      Swal.disableConfirmButton()
      radios.forEach(r => {
        r.addEventListener('change', () => {
          if (r.checked) {
            confirmBtn.textContent = `Continue • ${r.value}`
            Swal.enableConfirmButton()
          }
        })
      })
    },
    preConfirm: () => {
      const checked = Swal.getHtmlContainer().querySelector('input[name="ct"]:checked')
      if (!checked) {
        Swal.showValidationMessage('Please select an article type to continue')
        return false
      }
      return checked.value
    }
  })

  if (res.isConfirmed && res.value) return res.value
  return null
}

const generateArticleWithAi = async (keywords, title, contentType) => {
  return await apiGenerateArticleWithAi(keywords, title, contentType, getAuthToken())
}

const saveArticle = async (keyWordsData, contentBlog, contentGeniusId, keywords, contentType) => {
  return await apiSaveArticle(keyWordsData, contentBlog, contentGeniusId, keywords, contentType, getAuthToken())
}

/* --------------------- Check for existing articles --------------------- */
async function checkExistingArticles() {
  checkingExistingArticles.value = true
  try {
    // Get all articles to check which clusters already have articles
    const data = await apiGetArticles(1, 1000)
    if (data && data.data) {
      const existingArticles = data.data

      // Check each selected cluster against existing articles
      selectedClusters.value.forEach(clusterId => {
        const cluster = clusters.value.find(c => c.id === clusterId)
        if (cluster) {
          // Check if an article with this cluster name already exists
          const existingArticle = existingArticles.find(article =>
            article.title === cluster.name ||
            (article.keywords && article.keywords.some(keyword =>
              cluster.keywords.includes(keyword)
            ))
          )

          if (existingArticle) {
            // Store the existing article data
            createdArticlesData.value[clusterId] = {
              articleId: existingArticle.id,
              title: existingArticle.title,
              keywords: existingArticle.keywords || [],
              isExisting: true // Flag to indicate this was pre-existing
            }
          }
        }
      })
    }
  } catch (error) {
    console.error('Failed to check existing articles:', error)
  } finally {
    checkingExistingArticles.value = false
  }
}

/* --------------------- Create Articles Modal handlers --------------------- */
async function openCreateArticlesModal() {
  showCreateArticlesModal.value = true
  // Check for existing articles when modal opens
  await checkExistingArticles()
}

function closeCreateArticlesModal() {
  showCreateArticlesModal.value = false
  // Reset created articles data when modal is closed
  createdArticlesData.value = {}
  // Also clear selection when modal is manually closed
  clearSelection()
}

async function viewCreatedArticle(clusterId) {
  const articleData = createdArticlesData.value[clusterId]
  if (articleData) {
    // Set loading state
    viewingArticleId.value = clusterId

    let keywordDataToPass = articleData.keywordData

    // If this is an existing article without keyword data, fetch it
    if (articleData.isExisting && !keywordDataToPass && articleData.keywords && articleData.keywords.length > 0) {
      try {
        const keywordData = await getRelatedKeywords(articleData.keywords, getCountryName(selectedLocation.value))
        keywordDataToPass = getFormatedKeyWords(keywordData)

        // Store the fetched keyword data for future use
        createdArticlesData.value[clusterId].keywordData = keywordDataToPass
      } catch (error) {
        console.error('Failed to fetch keyword data for existing article:', error)
      }
    }

    // Emit event to parent component to navigate to Content Genius and open the article
    // Note: Session storage code has been commented out to match KeywordResearchDetail.vue flow
    // sessionStorage.setItem('openArticle', JSON.stringify({
    //   articleId: articleData.articleId,
    //   title: articleData.title,
    //   keywords: articleData.keywords,
    //   keywordData: keywordDataToPass,
    //   fromContentPlanner: true
    // }))
    
    emit('viewArticle', {
      articleId: articleData.articleId,
      title: articleData.title,
      keywords: articleData.keywords,
      keywordData: keywordDataToPass // Pass the keyword data for SV, KD, CPC display
    })

    // Reset loading state after a delay (navigation will happen)
    setTimeout(() => {
      viewingArticleId.value = null
    }, 1000)

    // Don't reset createdArticlesData here - let it persist until modal is manually closed
  }
}

async function handleCreateArticles() {
  if (clustersNeedingArticles.value.length === 0) return

  // Validate required fields
  if (!selectedFolder.value) {
    notificationStore.error('Please select a folder before creating articles', 5000)
    return
  }

  // Ask user to select content type (radio list)
  const contentType = await chooseContentTypeSimple()
  if (!contentType) {
    return // User cancelled
  }

  isCreatingArticles.value = true
  // Only process clusters that need articles created
  const selectedClusterData = clusters.value.filter(c => clustersNeedingArticles.value.includes(c.id))

  // Initialize progress
  creationProgress.value = {
    current: 0,
    total: selectedClusterData.length,
    currentTitle: ''
  }

  try {
    const createdArticles = []

    for (let i = 0; i < selectedClusterData.length; i++) {
      const cluster = selectedClusterData[i]

      try {
        // Update progress
        creationProgress.value.current = i
        creationProgress.value.currentTitle = cluster.name

        // Use cluster name as title and first 5 keywords
        const title = cluster.name
        const keywords = cluster.keywords.slice(0, 5)

        // Create article record
        const createdArticle = await createArticle(title, keywords)
        const articleId = createdArticle.data.id

        // Get related keywords (using all keywords from cluster for richer data)
        const locationName = getCountryName(selectedLocation.value)
        const keywordData = await getRelatedKeywords(keywords, locationName)
        const formattedKeywords = getFormatedKeyWords(keywordData)

        // Generate AI article with content type
        const article = await generateArticleWithAi(keywords, title, contentType)

        // Save article content with content type
        await saveArticle(formattedKeywords, article.blog, articleId, keywords, contentType)

        // Get content optimization score
        try {
          const safeKeywords = sanitizeKeywordsForOptimization(keywords)
          const primaryKeyword = safeKeywords[0] || ''
          const optimizationData = await apiGetContentOptimization(
            article.blog || '',
            title,
            article.meta_description || '',
            primaryKeyword,
            safeKeywords,
            getAuthToken()
          )

          // Save analysis score (after optimization)
          try {
            await apiSaveScoreData(
              articleId,
              getAuthToken(),
              optimizationData?.top_competitors?.competitors || [],
              optimizationData
            )
          } catch (analysisErr) {
            console.error('Error saving analysis score:', analysisErr)
          }

          // Update article with optimization data
          if (optimizationData) {
            const articleUpdateData = {
              id: articleId,
              title: title,
              keywords: keywords,
              wordCount: optimizationData.word_count || 0,
              factuality: optimizationData.factuality_score || 0,
              status: "Needs review",
              created_on: getFormattedDate()
            }
            
            await apiUpdateArticle(articleUpdateData)
            
            console.log('Article optimized and updated:', {
              articleId,
              wordCount: optimizationData.word_count,
              factualityScore: optimizationData.factuality_score
            })
          }
        } catch (optimizationError) {
          console.error('Error during content optimization:', optimizationError)
          // Continue with article creation even if optimization fails
        }

        createdArticles.push({
          id: articleId,
          title: title,
          keywords: keywords
        })

        // Store created article data for the cluster
        createdArticlesData.value[cluster.id] = {
          articleId: articleId,
          title: title,
          keywords: keywords,
          content: article.blog,
          keywordData: formattedKeywords,
          isExisting: true // Mark as existing so it won't be created again
        }

        // Update progress
        creationProgress.value.current = i + 1

      } catch (error) {
        console.error(`Failed to create article for cluster ${cluster.name}:`, error)
        notificationStore.error(`Failed to create article for "${cluster.name}": ${error.message}`, 5000)

        // Update progress even on error
        creationProgress.value.current = i + 1
      }
    }

    const existingCount = Object.values(createdArticlesData.value).filter(data => data.isExisting).length
    const newCount = createdArticles.length

    if (newCount > 0 || existingCount > 0) {
      let message = ''
      if (newCount > 0 && existingCount > 0) {
        message = `Created ${newCount} new article(s). ${existingCount} article(s) already existed.`
      } else if (newCount > 0) {
        message = `Successfully created ${newCount} article(s)`
      } else {
        message = `${existingCount} article(s) already exist for selected clusters`
      }
      notificationStore.success(message, 5000)

      // Don't clear selection - keep clusters visible so users can see "View Content" buttons
      // clearSelection() - Removed this line
    } else {
      notificationStore.error('No articles were created successfully', 5000)
    }

  } catch (error) {
    console.error('Failed to create articles:', error)
    notificationStore.error(`Failed to create articles: ${error.message}`, 5000)
  } finally {
    // Reset progress and loading state
    setTimeout(() => {
      isCreatingArticles.value = false
      creationProgress.value = { current: 0, total: 0, currentTitle: '' }
    }, 1000)
  }
}

function toggleRowMenu(id) { openRowMenuId.value = openRowMenuId.value === id ? null : id }
function deleteCluster() {}

const formatNumber = (num) => (num >= 1000 ? (num / 1000).toFixed(0) + 'k' : num.toString())
</script>

<style scoped>
/* Scrollbars */
.overflow-x-auto::-webkit-scrollbar { height: 6px }
.overflow-x-auto::-webkit-scrollbar-track { background:#f1f1f1; border-radius:3px }
.overflow-x-auto::-webkit-scrollbar-thumb { background:#c1c1c1; border-radius:3px }
.overflow-x-auto::-webkit-scrollbar-thumb:hover { background:#a8a8a8 }

button, input, select { transition: all .2s ease-in-out }

/* Row hover lift */
tbody tr:hover {
  transition: background-color 0.15s ease;
}

/* Sticky first column enhancement */
.sticky { 
  position: sticky !important; 
  left: 0 !important; 
  z-index: 5 !important; 
  background-color: #18182C !important; 
  box-shadow: 2px 0 5px -2px rgba(0,0,0,.1) !important 
}

/* Tooltip (global) */
.keywords-tooltip {
  pointer-events: auto;
  animation: tooltipFadeIn .15s ease-out;
  backdrop-filter: blur(6px);
}
@keyframes tooltipFadeIn {
  from { opacity: 0; transform: translateY(-4px) scale(.98) }
  to   { opacity: 1; transform: translateY(0)    scale(1) }
}

/* Tooltip inner scrollbar */
.keywords-tooltip .overflow-y-auto::-webkit-scrollbar { width: 6px }
.keywords-tooltip .overflow-y-auto::-webkit-scrollbar-track { background:#f1f1f1; border-radius:3px }
.keywords-tooltip .overflow-y-auto::-webkit-scrollbar-thumb { background:#c1c1c1; border-radius:3px }
.keywords-tooltip .overflow-y-auto::-webkit-scrollbar-thumb:hover { background:#a8a8a8 }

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

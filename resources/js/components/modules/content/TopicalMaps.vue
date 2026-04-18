<template>
  <!-- Topical Maps List View -->
  <div v-if="!showDashboard" class="flex-grow transition-all duration-200">
   
    
    <div class="px-4 py-0">
      <!-- Header Section -->
      <div class="rounded-lg shadow-sm mb-6 md:mb-10">
        <div class="p-4 md:p-6">
          <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4">
            <div class="flex-1">
              <div class="mb-2">
                <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold text-gray-100">Topical Maps</h1>
              </div>
              <p class="text-gray-200 text-sm leading-relaxed mb-4 md:mb-6 max-w-2xl">
                The AI Topical Map generator tool automatically creates detailed visual representations of related
                topics, helping users identify key content areas and optimize their SEO strategy.
              </p>
              <button @click="showModal = true"
                class="w-full md:w-auto bg-gradient-to-r from-[#2297FC] to-[#8448C8] opacity-100 hover:opacity-100 px-4 py-2 rounded-md flex items-center justify-center md:justify-start gap-2 transition-colors duration-200">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512">
                  <path
                    d="M248 72c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 160L40 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l160 0 0 160c0 13.3 10.7 24 24 24s24-10.7 24-24l0-160 160 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-160 0 0-160z" />
                </svg>
                <span>Create Topical Map</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Table Container -->
      <div class="bg-[#131327] rounded-lg border-[#515151] border-t-0 overflow-hidden mb-5">

        <!-- Search Input - Inside Table Area -->
        <div class="customSearchAndSortContainer_SszDn my-3 mx-2 md:mx-4">
          <div class="searchAndSort_KfNrd" style="border: none; border-radius: 8px 8px 0 0;">
            <div class="ant-row searchAndSortInner_RqBIW flex justify-end gap-2">
          <div class="relative w-full md:w-auto">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search..."
                  class="pl-8 w-full md:w-64 py-2 border border-[#515151] bg-[#131327] text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-sm"
              @input="filterTopicalMaps"
            />
              </div>
            </div>
          </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y border-[#2E2F40]">
            <thead class="bg-[#18182C]">
              <tr>
                <th class="px-3 md:px-6 py-2 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Pillar Page</th>
                <th class="px-3 md:px-6 py-2 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Keyword</th>
                <th class="px-3 md:px-6 py-2 text-center text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Topic Count</th>
                <th class="px-3 md:px-6 py-2 text-center text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Ideas in Topic Map</th>
                <th class="px-3 md:px-6 py-2 text-center text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Content Created</th>
                <th class="px-3 md:px-6 py-2 text-right text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-[#131327] divide-y divide-gray-900">
              <tr v-for="map in paginatedTopicalMaps" :key="map.id" 
                  class="hover:bg-[#2A2A3C] cursor-pointer"
                  @click="handleRowClick($event, map)">
                <!-- Pillar Page Column -->
                <td class="px-3 md:px-6 py-2">
                  <div v-if="map.pillar_page_url && map.pillar_page_url !== ''" class="space-y-1">
                    <a :href="map.pillar_page_url" target="_blank" 
                       @click.stop
                       class="text-blue-400 hover:text-blue-300 font-medium text-sm" 
                       :title="map.pillar_page_url">
                      {{ truncateUrl(map.pillar_page_url, 50) }}
                    </a>
                  </div>
                  <div v-else class="text-sm text-gray-500 italic">No pillar page</div>
                </td>
                
                <!-- Keyword Column -->
                <td class="px-3 md:px-6 py-2">
                  <span class="font-medium text-sm text-[#FFFFFF]">{{ map.target_keyword }}</span>
                </td>
                
                <!-- Topic Count Column -->
                <td class="px-3 md:px-6 py-2 text-center">
                  <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">
                    {{ map.total_topics_count || 0 }}
                  </span>
                </td>
                
                <!-- Ideas in Topic Map Column -->
                <td class="px-3 md:px-6 py-2 text-center">
                  <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-medium">
                    {{ getIdeasCount(map) }}
                  </span>
                </td>
                
                <!-- Content Created Column -->
                <td class="px-3 md:px-6 py-2 text-center">
                  <span class="bg-purple-100 text-purple-600 px-2 py-1 rounded-full text-xs font-medium">
                    {{ map.content_count || 0 }}
                  </span>
                </td>
                
                
                <!-- Actions Column -->
                <td class="px-3 md:px-6 py-2 text-right" @click.stop>
                  <div class="flex items-center justify-end gap-1 md:gap-2">
                    <button @click.stop="viewTopicalMapById(map.id)"
                      class="bg-[#2B82F7] text-white px-2 md:px-4 py-2 rounded-lg text-xs md:text-sm font-medium transition-colors whitespace-nowrap">
                      <span class="hidden md:inline">View Topical Map</span>
                      <span class="md:hidden">View</span>
                    </button>
        <div class="relative">
                      <button @click.stop="toggleActionDropdown(map.id)"
                        class="p-2 text-gray-400 hover:text-gray-200 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                          <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                          <path d="M10 4a2 2 0 100-4 2 2 0 000 4z" />
                          <path d="M10 20a2 2 0 100-4 2 2 0 000 4z" />
                        </svg>
                      </button>
                      <div :id="`dropdown-${map.id}`" 
                           class="hidden absolute flex flex-col right-0 top-[-70px] w-48 bg-[#18182C] border border-[#515151] rounded-lg shadow-lg z-10">
                        <button @click.stop="deleteTopicalMap(map.id); toggleActionDropdown(map.id)"
                                class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 flex items-center gap-2">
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
              
              <!-- Empty State -->
              <tr v-if="paginatedTopicalMaps.length === 0">
                <td colspan="7" class="px-6 py-12">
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
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="paginationContainer_tVixD">
          <div class="flex flex-col md:flex-row justify-between items-center w-full px-2 py-4 gap-3">
            <!-- Total results info -->
            <span class="ant-pagination-total-text text-[#A3A4A4] text-xs">
              {{ start }}–{{ end }} of {{ filteredTopicalMaps.length }} results shown
            </span>

            <!-- Pagination controls -->
            <ul class="ant-pagination pagination_owuk8 flex items-center space-x-1" 
                v-if="totalPages > 1">
              <!-- Previous Button -->
              <li class="ant-pagination-prev" 
                  :class="{ 'opacity-50 pointer-events-none': currentPage === 1 }">
                <button class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C] text-gray-400"
                        @click="goToPage(currentPage - 1)">
                  <svg viewBox="64 64 896 896" width="14" height="14" fill="currentColor">
                    <path d="M724 218.3V141c0-6.7-7.7-10.4-12.9-6.3L260.3 486.8a31.86 31.86 0 000 50.3l450.8 352.1c5.3 4.1 12.9.4 12.9-6.3v-77.3c0-4.9-2.3-9.6-6.1-12.6l-360-281 360-281.1c3.8-3 6.1-7.7 6.1-12.6z"></path>
                  </svg>
                </button>
              </li>

              <!-- Page Numbers -->
              <li v-for="page in visiblePages" :key="page"
                  class="ant-pagination-item cursor-pointer text-xs md:text-sm px-1.5 md:px-2 py-1 rounded"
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
                  <svg viewBox="64 64 896 896" width="14" height="14" fill="currentColor">
                    <path d="M765.7 486.8L314.9 134.7A7.97 7.97 0 00302 141v77.3c0 4.9 2.3 9.6 6.1 12.6l360 281.1-360 281.1c-3.9 3-6.1 7.7-6.1 12.6V883c0 6.7 7.7 10.4 12.9 6.3l450.8-352.1a31.96 31.96 0 000-50.4z"></path>
                  </svg>
                </button>
              </li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Create Topical Map Modal -->
      <TopicalMapsModal v-model="showModal" 
                   @add-pillar-page="handleCreateTopicalMap" />
    </div>
  </div>

  <!-- Topical Map Dashboard View -->
  <div v-else class="transition-all duration-200">
    <!-- Main Container -->
    <div class="px-2 md:px-4 py-4 md:py-6">
      <div class="rounded-lg shadow-sm">
        <!-- Header Section -->
        <div class="p-4 md:p-6 border-b border-[#515151]">
          <div class="flex flex-col gap-4">
            <!-- Left Side -->
            <div class="flex-1">
              <!-- Back Button -->
              <div @click="backToTopicalMaps" class="flex items-center text-gray-100 cursor-pointer mb-4">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 448 512">
                  <path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288 416 288c17.7 0 32-14.3 32-32s-14.3-32-32-32l-306.7 0L214.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z"/>
                </svg>
                <span class="text-xs md:text-sm">Back to Topical Maps List</span>
              </div>

              <!-- Seed Keyword Section -->
              <div class="mb-2">
                <div class="text-sm text-gray-100 font-semibold mb-1">Seed keyword</div>
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                  <div class="text-xl md:text-2xl font-semibold text-gray-100 break-words">{{ selectedTopicalMap?.target_keyword }}</div>
                  <div class="flex items-center gap-2 flex-wrap">
                    <!-- AI Settings Button -->
                    <!-- <div 
                      class="flex items-center px-3 py-2 text-sm text-white bg-gray-600 rounded-md cursor-pointer hover:bg-gray-700 transition-colors"
                      @click="handleAISettingsClick"
                    >
                      <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 512 512">
                        <path d="M495.9 166.6c3.2 8.7 .5 18.4-6.4 24.6l-43.3 39.4c1.1 8.3 1.7 16.8 1.7 25.4s-.6 17.1-1.7 25.4l43.3 39.4c6.9 6.2 9.6 15.9 6.4 24.6c-4.4 11.9-9.7 23.3-15.8 34.3l-4.7 8.1c-6.6 11-14 21.4-22.1 31.2c-5.9 7.2-15.7 9.6-24.5 6.8l-55.7-17.7c-13.4 10.3-28.2 18.9-44 25.4l-12.5 57.1c-2 9.1-9 16.3-18.2 17.8c-13.8 2.3-28 3.5-42.5 3.5s-28.7-1.2-42.5-3.5c-9.2-1.5-16.2-8.7-18.2-17.8l-12.5-57.1c-15.8-6.5-30.6-15.1-44-25.4L83.1 425.9c-8.8 2.8-18.6 .3-24.5-6.8c-8.1-9.8-15.5-20.2-22.1-31.2l-4.7-8.1c-6.1-11-11.4-22.4-15.8-34.3c-3.2-8.7-.5-18.4 6.4-24.6l43.3-39.4C64.6 273.1 64 264.6 64 256s.6-17.1 1.7-25.4L22.4 191.2c-6.9-6.2-9.6-15.9-6.4-24.6c4.4-11.9 9.7-23.3 15.8-34.3l4.7-8.1c6.6-11 14-21.4 22.1-31.2c5.9-7.2 15.7-9.6 24.5-6.8l55.7 17.7c13.4-10.3 28.2-18.9 44-25.4l12.5-57.1c2-9.1 9-16.3 18.2-17.8C227.3 1.2 241.5 0 256 0s28.7 1.2 42.5 3.5c9.2 1.5 16.2 8.7 18.2 17.8l12.5 57.1c15.8 6.5 30.6 15.1 44 25.4l55.7-17.7c8.8-2.8 18.6-.3 24.5 6.8c8.1 9.8 15.5 20.2 22.1 31.2l4.7 8.1c6.1 11 11.4 22.4 15.8 34.3zM256 336a80 80 0 1 0 0-160 80 80 0 1 0 0 160z"/>
                      </svg>
                      <span>AI Settings</span>
                    </div> -->

                    <!-- Export Button -->
                    <button 
                      @click="exportTopicMap"
                      class="flex items-center px-3 py-2 text-xs md:text-sm bg-gradient-to-r from-[#2297FC] to-[#8448C8] !disabled:opacity-100  disabled:opacity-50 rounded-md transition-colors whitespace-nowrap"
                    >
                      <svg class="w-3 h-3 md:w-4 md:h-4 mr-1 md:mr-2" fill="currentColor" viewBox="0 0 512 512">
                        <path d="M48 264l0-104 184 0 0 104L48 264zm0 48l184 0 0 120L64 432c-8.8 0-16-7.2-16-16l0-104zM280 432l0-120 184 0 0 104c0 8.8-7.2 16-16 16l-168 0zM464 264l-184 0 0-104 184 0 0 104zM64 32C28.7 32 0 60.7 0 96L0 416c0 35.3 28.7 64 64 64l384 0c35.3 0 64-28.7 64-64l0-320c0-35.3-28.7-64-64-64L64 32z"/>
                      </svg>
                      <span class="hidden md:inline">Export Topic Map</span>
                      <span class="md:hidden">Export</span>
                    </button>
                  </div>
                </div>
              </div>

              <!-- Pillar Page -->
              <div class="mb-4">
                <div class="text-sm text-gray-500 mb-1">Pillar page</div>
                <div class="text-xs md:text-sm text-blue-500 cursor-pointer hover:text-blue-600 break-all">
                  {{ selectedTopicalMap?.pillar_page_url || 'No pillar page set' }}
                </div>
              </div>

              <!-- Selected Ideas Button (replaces info stats) -->
              <div class="mb-4 flex items-center justify-between">
                <div></div>
                <button
                  @click="showSelectedIdeasModal = true"
                  class="inline-flex items-center gap-2 px-3 md:px-4 py-2 rounded-md bg-gradient-to-r from-[#2297FC] to-[#8448C8] !disabled:opacity-100  disabled:opacity-50 text-xs md:text-sm font-medium  transition-colors"
                >
                  <svg class="w-3 h-3 md:w-4 md:h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                  </svg>
                  <span class="hidden md:inline">View selected ideas</span>
                  <span class="md:hidden">Selected</span>
                  <span v-if="selectedIdeasCount" class="ml-1 inline-flex items-center justify-center min-w-[20px] h-5 px-1 rounded-full bg-white text-purple-700 text-xs font-bold">{{ selectedIdeasCount }}</span>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Content Section -->
        <div class="p-3 md:p-6">
          <!-- View Mode Buttons - Now inside white content area -->
          <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-4 md:mb-6 gap-3">
            <div class="flex gap-2 w-full md:w-auto">
              <button 
                @click="currentView = 'diagram'"
                :class="['flex-1 md:flex-none px-3 md:px-4 py-2 rounded-md text-xs md:text-sm font-medium transition-colors flex items-center justify-center gap-2', 
                  currentView === 'diagram' ? 'bg-[#EAEAEA] text-[#0B0B1F]' : 'bg-[#18182B] text-white']"
              >
                <svg class="w-3 h-3 md:w-4 md:h-4" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                </svg>
                Diagram
              </button>
              <button 
                @click="currentView = 'table'"
                :class="['flex-1 md:flex-none px-3 md:px-4 py-2 rounded-md text-xs md:text-sm font-medium transition-colors flex items-center justify-center gap-2', 
                  currentView === 'table' ? 'bg-[#EAEAEA] text-[#0B0B1F]' : 'bg-[#18182B] text-white']"
              >
                <svg class="w-3 h-3 md:w-4 md:h-4" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm2 3v2h2V7H5zm4 0v2h2V7H9zm4 0v2h2V7h-2zM5 11v2h2v-2H5zm4 0v2h2v-2H9zm4 0v2h2v-2h-2z" clip-rule="evenodd"/>
                </svg>
                Table
              </button>
            </div
            
            <!-- Additional controls can go here if needed -->
            <div class="flex items-center gap-2">
              <!-- You can add more controls here like search, filters, etc. -->
            </div>
          </div>

          <!-- Diagram View -->
          <div v-if="currentView === 'diagram'">
            <div v-if="loadingDiagram" class="flex items-center justify-center h-96">
              <div class="flex flex-col items-center">
                <svg class="animate-spin h-8 w-8 text-purple-600 mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
                </svg>
                <span class="text-purple-700 font-medium">Generating topical map...</span>
              </div>
            </div>
            
            <!-- D3.js Collapsible Tree Container -->
            <div v-else-if="diagramData" id="topical-map-tree" class="w-full h-[400px] md:h-[600px] bg-white rounded-lg text-white overflow-hidden relative">
              <!-- Top Control Bar -->
              <div class="absolute top-0 left-0 right-0 z-30 bg-[#19192D] text-white p-2 md:p-4 flex flex-col md:flex-row items-start md:items-center justify-between gap-2">
                <div class="flex items-center gap-2 md:gap-3">
                  <svg class="w-4 h-4 md:w-5 md:h-5 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                  </svg>
                  <span class="text-xs md:text-sm text-white">Click, hold and drag to explore. Select ideas to add to the topic map.</span>
                </div>
                
                <div class="flex items-center gap-2 md:gap-4">
                  <div class="flex items-center gap-1 md:gap-2">
                    <span class="text-xs md:text-sm text-gray-600 hidden md:inline">Zoom:</span>
                    <button @click="zoomIn" class="p-1 md:p-1.5 text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded transition-colors">
                      <svg class="w-3 h-3 md:w-4 md:h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
                      </svg>
                    </button>
                    <button @click="zoomOut" class="p-1 md:p-1.5 text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded transition-colors">
                      <svg class="w-3 h-3 md:w-4 md:h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5 10a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1z" clip-rule="evenodd"/>
                      </svg>
                    </button>
                    <button @click="resetZoom" class="p-1 md:p-1.5 text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded transition-colors">
                      <svg class="w-3 h-3 md:w-4 md:h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
                      </svg>
                    </button>
                  </div>
                </div>
              </div>

              <!-- Left Sidebar Categories -->
              <div class="absolute left-0 top-16 md:top-20 bottom-0 w-32 md:w-48 bg-[#19192D] text-white z-20 overflow-y-auto">
                <div class="p-2 md:p-4">
                  <h3 class="text-xs md:text-sm font-semibold text-white mb-2 md:mb-3">Categories</h3>
                  <div class="space-y-1">
                    <button
                      @click="selectActiveCluster(null)"
                      :class="[
                        'w-full text-left px-2 md:px-3 py-1.5 md:py-2 rounded-md text-xs md:text-sm font-medium transition-colors',
                        activeClusterIndex === null
                          ? 'bg-[#27273B] text-white'
                          : 'text-white hover:bg-[#27273B]'
                      ]"
                    >
                      Select all
                    </button>
                    <button
                      v-for="(cluster, idx) in diagramData.clusters"
                      :key="cluster.name"
                      @click="selectActiveCluster(idx)"
                      :class="[
                        'w-full text-left px-2 md:px-3 py-1.5 md:py-2 rounded-md text-xs md:text-sm font-medium transition-colors break-words',
                        activeClusterIndex === idx
                          ? 'bg-[#27273B] text-white'
                          : 'text-white hover:bg-[#27273B]'
                      ]"
                    >
                      {{ cluster.name }}
                    </button>
                  </div>
                </div>
              </div>
              
              <!-- Main Diagram Area -->
              <div id="tree-container" class="w-full h-full bg-[#151529] text-white" :style="{ marginLeft: '128px', marginTop: '64px', paddingTop: '20px' }" 
                   :class="{ 'md:!ml-[192px] md:!mt-[80px]': true }"></div>
            </div>

            <!-- Error State -->
            <div v-else class="flex items-center justify-center h-96 text-gray-500">
              <div class="text-center">
                <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p>Failed to load topical map diagram</p>
                <button @click="loadDiagramData" class="mt-2 px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition-colors">
                  Retry
                </button>
              </div>
            </div>
          </div>

          <!-- Table View -->
          <div v-else-if="currentView === 'table'">
            <!-- Filters Row -->
            <div class="mb-4 md:mb-6">
              <div class="flex flex-col md:flex-row flex-wrap gap-3 md:gap-4 items-stretch md:items-center justify-between">
                <!-- Filter Dropdowns -->
                <div class="flex flex-col md:flex-row flex-wrap gap-2 md:gap-3 w-full md:w-auto">
                  <div class="relative w-full md:w-auto">
                    <button 
                      @click="toggleDropdown('categories')"
                      class="flex items-center justify-between w-full md:w-auto px-3 md:px-4 py-2 text-xs md:text-sm text-gray-100 border border-[#515151] rounded-md hover:bg-gray-500 transition-colors"
                    >
                      <span class="mr-2 truncate">Categories ({{ selectedCategory || 'All' }})</span>
                      <svg class="w-3 h-3 md:w-4 md:h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 320 512">
                        <path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"/>
                      </svg>
                    </button>
                    <div v-if="dashboardDropdowns.categories" class="absolute top-full left-0 mt-1 w-full md:w-48 bg-white border border-[#515151] rounded-md shadow-lg z-10">
                      <div class="py-2">
                        <a @click="selectCategory(null)" href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">All Categories</a>
                        <a v-for="cluster in availableClusters" :key="cluster" @click="selectCategory(cluster)" href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">{{ cluster }}</a>
                      </div>
                    </div>
                  </div>

                  <div class="relative w-full md:w-auto">
                    <input 
                      v-model="searchKeyword" 
                      type="text" 
                      placeholder="Search keywords..." 
                      class="px-3 md:px-4 py-2 text-xs md:text-sm bg-transparent border !border-[#515151] text-white rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 w-full"
                      @input="filterTableData"
                    />
                  </div>
                </div>
              </div>
            </div>

            <!-- Use DataTable for Table View -->
            <div class="bg-[#131327] rounded-lg border-[#515151] border-t-0 overflow-hidden">
              <DataTable
                :data="filteredTableData"
                :columns="tableViewColumns"
                :options="tableViewOptions"
                class="w-full"
              />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Folder Settings Modal -->
  <FolderSettingsModal 
    v-model="showFolderSettingsModal" 
    :selectedFolderData="selectedFolderData"
    @save="handleUpdateFolder"
  />


  <!-- Selected Ideas Modal -->
  <div v-if="showSelectedIdeasModal" class="fixed inset-0 z-50 flex items-center justify-center p-2 md:p-4">
    <div class="absolute inset-0 bg-black/40" @click="showSelectedIdeasModal = false"></div>
    <div class="relative bg-[#131327] rounded-xl shadow-2xl border border-[#515151] w-full max-w-[900px] max-h-[90vh] md:max-h-[80vh] overflow-hidden">
      <!-- Modal Header -->
      <div class="sticky top-0 z-10 bg-[#131327] flex items-center justify-between px-4 md:px-8 py-4 md:py-5 border-b border-[#515151]">
        <div class="text-lg md:text-xl font-semibold text-white">Selected Ideas ({{ selectedIdeasCount }})</div>
        <div class="flex items-center gap-2">
          <button @click="clearSelectedIdeas" class="px-3 md:px-4 py-1.5 md:py-2 text-xs md:text-sm rounded-md bg-red-50 text-red-600 hover:bg-red-100 font-medium">Clear all</button>
          <button @click="showSelectedIdeasModal = false" class="p-2 text-gray-400 hover:text-gray-700 text-xl leading-none">×</button>
        </div>
      </div>
      <!-- Modal Body -->
      <div class="bg-[#131327] px-4 md:px-8 py-4 md:py-6 overflow-y-auto" style="max-height: calc(90vh - 72px); padding-bottom:6rem;">
        <div v-if="selectedIdeas.length === 0" class="text-white text-base py-8 text-center">
          No ideas selected yet. Select ideas from the diagram by clicking on title nodes, or use the Add to Ideas actions in the table.
        </div>
        <div v-else class="space-y-3 md:space-y-4">
          <div
            v-for="(idea, idx) in selectedIdeas"
            :key="getIdeaKey(idea)"
            class="flex flex-col sm:flex-row sm:items-center justify-between bg-[#131327] rounded-lg border border-[#515151] px-4 md:px-6 py-3 md:py-4 shadow-sm hover:shadow transition-shadow"
          >
            <div class="flex-1 min-w-0">
              <div class="text-xs text-white mb-1">{{ idea.category }} • {{ idea.keyword }}</div>
              <!-- Remove 'truncate' and allow wrapping for full text -->
              <div class="text-sm md:text-base font-medium text-white break-words whitespace-pre-line">{{ idea.title }}</div>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 mt-3 sm:mt-0 sm:ml-6">
              <!-- Create content / View content button -->
              <button
                v-if="!getIdeaContentStatus(idea).hasContent"
                @click="createContentForIdea(idea)"
                :disabled="getIdeaContentStatus(idea).isCreating"
                class="flex items-center justify-center px-3 md:px-4 py-2 rounded-md bg-green-100 text-green-700 font-semibold text-xs md:text-sm border border-green-200 hover:bg-green-200 transition disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <svg v-if="!getIdeaContentStatus(idea).isCreating" class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                <svg v-else class="animate-spin w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
                </svg>
                {{ getIdeaContentStatus(idea).isCreating ? 'Creating...' : 'Create content' }}
              </button>

              <button
                v-else
                @click="viewContentForIdea(idea)"
                class="flex items-center justify-center px-3 md:px-4 py-2 rounded-md bg-blue-100 text-blue-700 font-semibold text-xs md:text-sm border border-blue-200 hover:bg-blue-200 transition"
              >
                <svg class="w-3 h-3 md:w-4 md:h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                View content
              </button>

              <!-- Publish (disabled) -->
              <!-- <button class="flex items-center px-4 py-2 rounded-md bg-gray-100 text-gray-500 font-semibold text-sm border border-[#515151] cursor-not-allowed" disabled>
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
                Publish
              </button> -->
              <!-- View in WP (disabled) -->
              <!-- <button class="flex items-center px-4 py-2 rounded-md bg-gray-100 text-gray-400 font-semibold text-sm border border-[#515151] cursor-not-allowed" disabled>
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405M19 13V7a2 2 0 00-2-2h-4.586a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 008.586 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2v-5"/>
                </svg>
                View in WP
              </button> -->
              <!-- Remove -->
              <button 
                v-if="!getIdeaContentStatus(idea).isCreating && !getIdeaContentStatus(idea).hasContent"
                @click="removeIdea(idea)" 
                class="ml-2 text-sm text-red-500 hover:text-red-700 font-medium"
              >
                Remove
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Ideas Selection Modal -->
  <div v-if="showIdeasSelectionModal" class="fixed inset-0 z-50 flex items-center justify-center p-2 md:p-4">
    <div class="absolute inset-0 bg-black/40" @click="showIdeasSelectionModal = false"></div>
    <div class="relative bg-[#131327] rounded-xl shadow-2xl border border-[#515151] w-full max-w-[600px] max-h-[90vh] md:max-h-[70vh] overflow-hidden">
      <!-- Modal Header -->
      <div class="sticky top-0 z-10 bg-[#131327] flex items-center justify-between px-4 md:px-6 py-3 md:py-4 border-b border-[#515151]">
        <div class="text-base md:text-lg font-semibold text-white">
          Select Ideas to Add
          <div class="text-xs md:text-sm text-white font-normal">
            {{ currentRowData?.category }} • {{ currentRowData?.keyword }}
          </div>
        </div>
        <button @click="showIdeasSelectionModal = false" class="p-2 text-gray-400 hover:text-gray-700 text-xl leading-none">×</button>
      </div>
      
      <!-- Modal Body -->
      <div class="px-4 md:px-6 py-3 md:py-4 overflow-y-auto" style="max-height: calc(90vh - 140px);padding-bottom:6rem !important;">
        <div v-if="currentRowIdeas.length === 0" class="text-white text-center py-8">
          No ideas available for this keyword.
        </div>
        <div v-else class="space-y-2 md:space-y-3">
          <div
            v-for="(title, idx) in currentRowIdeas"
            :key="`modal-idea-${idx}`"
            class="flex flex-col sm:flex-row sm:items-center justify-between p-3 md:p-4 bg-[#131327] rounded-lg border border-[#515151] transition-colors gap-3"
          >
            <div class="flex-1 pr-0 sm:pr-4">
              <div class="text-xs md:text-sm font-medium text-white break-words">{{ title }}</div>
            </div>
            <button
              @click="addSelectedIdeaFromModal(title)"
              :disabled="isIdeaSelected({ category: currentRowData?.category, keyword: currentRowData?.keyword, title })"
              :class="[
                'inline-flex items-center justify-center gap-2 px-3 py-2 rounded-md text-xs font-medium transition-colors whitespace-nowrap',
                isIdeaSelected({ category: currentRowData?.category, keyword: currentRowData?.keyword, title })
                  ? 'bg-[#2B82F7] cursor-not-allowed'
                  : 'bg-[#2297FC]'
              ]"
            >
              <svg class="w-3 h-3 md:w-4 md:h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path v-if="isIdeaSelected({ category: currentRowData?.category, keyword: currentRowData?.keyword, title })" stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                <path v-else stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
              </svg>
              {{ isIdeaSelected({ category: currentRowData?.category, keyword: currentRowData?.keyword, title }) ? 'Added' : 'Add' }}
            </button>
          </div>
        </div>
      </div>
      
      <!-- Modal Footer -->
      <div class="sticky bottom-0 bg-[#131327] border-t border-[#515151] px-4 md:px-6 py-3 md:py-4 flex flex-col sm:flex-row justify-end gap-2 md:gap-3">
        <button
          @click="showIdeasSelectionModal = false"
          class="px-4 py-2 text-xs md:text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200 transition-colors"
        >
          Close
        </button>
        <button
          @click="addAllTitlesFromRow(currentRowData); showIdeasSelectionModal = false"
          class="px-4 py-2 text-sm font-medium bg-gradient-to-r from-[#2297FC] to-[#8448C8] opacity-100 hover:opacity-100 transition-colors"
        >
          Add All Remaining
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount, nextTick, watch } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../../../store/auth'
import FolderSettingsModal from './FolderSettingsModal.vue'
import TopicalMapsModal from '../../common/TopicalMapsModal.vue'
import DataTable from 'datatables.net-vue3'
import DataTablesCore from 'datatables.net-dt'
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

// Initialize DataTables (still used for the dashboard table view)
DataTable.use(DataTablesCore)

// Initialize router and auth store
const router = useRouter()
const authStore = useAuthStore()

// Reactive data
const showDashboard = ref(false)
const selectedTopicalMap = ref(null)

// Modal state
const showModal = ref(false)
const showFolderSettingsModal = ref(false)
const selectedFolderData = ref(null)

// DataTable refs (still used for dashboard table view)
const tableKey = ref(0)

// Loading state
const loading = ref(false)
const loadingStructure = ref(false)

// Table data
const topicalMaps = ref([])
const searchQuery = ref('')
const filteredTopicalMaps = ref([])

// Pagination state
const currentPage = ref(1)
const perPage = ref(10)

// Quota data
const aiQuotaUsed = ref(15)
const aiQuotaTotal = ref(90)
const keywordsUsed = ref(0)
const keywordsTotal = ref(600)

// Dashboard dropdown states
const dashboardDropdowns = ref({
  categories: false,
  searchIntent: false,
  keyword: false,
  title: false
})

// Dashboard properties
const showScrollIndicator = ref(true)

// Computed properties
const aiQuotaPercentage = computed(() => {
  return (aiQuotaUsed.value / aiQuotaTotal.value) * 100
})

const keywordsPercentage = computed(() => {
  return (keywordsUsed.value / keywordsTotal.value) * 100
})

// Pagination computed properties
const totalPages = computed(() => {
  return Math.ceil(filteredTopicalMaps.value.length / perPage.value)
})

const paginatedTopicalMaps = computed(() => {
  const start = (currentPage.value - 1) * perPage.value
  const end = start + perPage.value
  return filteredTopicalMaps.value.slice(start, end)
})

const start = computed(() => {
  if (filteredTopicalMaps.value.length === 0) return 0
  return (currentPage.value - 1) * perPage.value + 1
})

const end = computed(() => {
  if (filteredTopicalMaps.value.length === 0) return 0
  return Math.min(currentPage.value * perPage.value, filteredTopicalMaps.value.length)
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

// Notification system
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

  // Remove after 3 seconds
  setTimeout(() => {
    notification.classList.add('translate-x-full')
    setTimeout(() => {
      if (notification.parentNode) {
        notification.parentNode.removeChild(notification)
      }
    }, 300)
  }, 3000)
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
      popup: 'rounded-2xl bg-[#131327] border border-[#515151]',
      title: 'text-2xl font-bold text-white',
      confirmButton: 'px-6 py-2 rounded-md bg-gradient-to-r from-[#2297FC] to-[#8448C8] hover:opacity-90 focus:ring-4 focus:ring-blue-300 disabled:opacity-50 disabled:cursor-not-allowed text-white font-semibold w-32 h-10',
      cancelButton: 'px-6 py-2 rounded-md bg-transparent border border-[#515151] text-white hover:bg-gray-700 ml-3 font-semibold h-11'
    },
    didOpen: () => {
      const container = Swal.getHtmlContainer()
      const radios = container.querySelectorAll('input[name="ct"]')
      const labels = container.querySelectorAll('label')
      const confirmBtn = Swal.getConfirmButton()
      Swal.disableConfirmButton()
      
      // Handle radio button changes
      radios.forEach(r => {
        r.addEventListener('change', () => {
          if (r.checked) {
            confirmBtn.textContent = `Continue • ${r.value}`
            Swal.enableConfirmButton()
          }
        })
      })
      
      // Handle hover effects for text color
      labels.forEach(label => {
        const span = label.querySelector('span')
        label.addEventListener('mouseenter', () => {
          label.style.backgroundColor = '#f8fafc'
          span.style.color = '#000000'
        })
        label.addEventListener('mouseleave', () => {
          label.style.backgroundColor = 'transparent'
          span.style.color = '#ffffff'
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

// Search functionality
const filterTopicalMaps = () => {
  if (!searchQuery.value) {
    filteredTopicalMaps.value = topicalMaps.value
  } else {
  const query = searchQuery.value.toLowerCase()
  filteredTopicalMaps.value = topicalMaps.value.filter(map => {
    return (
      map.target_keyword.toLowerCase().includes(query) ||
      (map.pillar_page_url && map.pillar_page_url.toLowerCase().includes(query)) ||
      (map.folder && map.folder.folder_name.toLowerCase().includes(query))
    )
  })
  }
  // Reset to first page when filtering
  currentPage.value = 1
}

// Pagination function
const goToPage = (page) => {
  if (page < 1 || page > totalPages.value) return
  currentPage.value = page
}

// Helper function to truncate URL
const truncateUrl = (url, maxLength) => {
  if (!url) return ''
  return url.length > maxLength ? url.substring(0, maxLength) + '...' : url
}

// Helper function to get ideas count
const getIdeasCount = (map) => {
  // For the current selected topical map, show real-time count
  const currentMapId = selectedTopicalMap.value?.id
  const isCurrentMap = currentMapId && map.id === currentMapId
  
  // Use real-time count for current map, fallback to pre-calculated for others
  return isCurrentMap ? selectedIdeasCount.value : (map.ideas_count || 0)
}

// Helper function to format date
const formatDate = (dateString) => {
  if (!dateString) return ''
  const date = new Date(dateString)
  return date.toLocaleDateString()
}

// Handle row click (view topical map when clicking row)
const handleRowClick = (event, map) => {
  // Don't trigger if clicking on action buttons or links
  if (!event.target.closest('button') && !event.target.closest('a') && !event.target.closest('.relative')) {
    viewTopicalMapById(map.id)
  }
}

// Toggle action dropdown function for table rows
const toggleActionDropdown = (id) => {
  const dropdown = document.getElementById(`dropdown-${id}`)
  if (dropdown) {
    // Close all other dropdowns first
    document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
      if (el.id !== `dropdown-${id}`) {
        el.classList.add('hidden')
      }
    })
    dropdown.classList.toggle('hidden')
  }
}

// Old DataTable configuration - no longer used for main list (now using custom HTML table)
// Kept for reference only
/* const tableColumns = ref([
  {
    title: 'Pillar Page',
    data: 'pillar_page_url',
    orderable: true,
    render: (data, type, row) => {
      if (data && data !== '') {
        const truncatedUrl = data.length > 50 ? data.substring(0, 50) + '...' : data
        return `<a href="${data}" target="_blank" class="text-blue-600 hover:text-blue-800 underline" title="${data}">${truncatedUrl}</a>`
      }
      return '<span class="text-gray-400 italic">No pillar page</span>'
    }
  },
  {
    title: 'Keyword',
    data: 'target_keyword',
    orderable: true,
    render: (data) => {
      return `<span class="font-medium text-gray-900">${data}</span>`
    }
  },
  {
    title: 'Topic Count',
    data: 'total_topics_count', // Use pre-calculated field from API
    className: 'text-center',
    orderable: true,
    render: (data, type, row) => {
      const topicCount = data || 0
      return `<span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-sm font-medium">${topicCount}</span>`
    }
  },
  {
    title: 'Ideas in Topic Map',
    data: 'ideas_count', // Keep original data for initial load
    className: 'text-center',
    orderable: true,
    render: (data, type, row) => {
      // For the current selected topical map, show real-time count
      const currentMapId = selectedTopicalMap.value?.id
      const isCurrentMap = currentMapId && row.id === currentMapId
      
      // Use real-time count for current map, fallback to pre-calculated for others
      const ideasCount = isCurrentMap ? selectedIdeasCount.value : (data || 0)
      
      return `<span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm font-medium">${ideasCount}</span>`
    }
  },
  {
    title: 'Content Created',
    data: 'content_count',
    className: 'text-center',
    orderable: false,
    render: (data, type, row) => {
      // Use the actual content_count from the API response
      const contentCount = data || 0
      return `<span class="bg-purple-100 text-purple-600 px-2 py-1 rounded-full text-sm font-medium">${contentCount}</span>`
    }
  },
  {
    title: 'Actions',
    data: null,
    className: 'text-center no-row-click',
    orderable: false,
    render: (data, type, row) => {
      return `
        <div class="flex gap-2 justify-center items-center no-row-click">
          <button onclick="window.viewTopicalMapFromTable(${row.id})"
            class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm font-medium transition-colors no-row-click">
            View Topical Map
          </button>
          <div class="relative no-row-click">
            <button onclick="window.toggleDropdownFromTable(${row.id})"
              class="p-2 text-gray-400 hover:text-gray-600 transition-colors no-row-click">
              <svg class="w-5 h-5 no-row-click" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" class="no-row-click" />
                <path d="M10 4a2 2 0 100-4 2 2 0 000 4z" class="no-row-click" />
                <path d="M10 20a2 2 0 100-4 2 2 0 000 4z" class="no-row-click" />
              </svg>
            </button>
            <div id="dropdown-${row.id}" class="hidden absolute flex-col right-0 top-[-70px] w-48 bg-white border border-[#515151] rounded-lg shadow-lg z-10 no-row-click">
              <button onclick="window.deleteTopicalMapFromTable(${row.id})"
                 class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 no-row-click flex items-center gap-2">
                 <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                   <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z" clip-rule="evenodd" />
                 </svg>
                 Delete
              </button>
            </div>
          </div>
        </div>
      `
    }
  }
])

const tableOptions = ref({
  responsive: true,
  pageLength: 10,
  lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
  order: [[5, 'desc']],
  search: {
    return: true,
    caseInsensitive: true
  },
  rowCallback: (row, data) => {
    // Add click event to row (but exclude the actions column)
    row.addEventListener('click', (e) => {
      // Don't trigger if clicking on action buttons
      if (!e.target.closest('button') && !e.target.closest('.no-row-click')) {
        window.viewTopicalMapFromTable(data.id)
      }
    })

    // Add pointer cursor to show row is clickable
    row.style.cursor = 'pointer'
    
    return row
  },
  language: {
    emptyTable: `
      <div class="flex flex-col items-center py-12">
        <svg class="w-16 h-16 text-gray-300 mb-4" fill="currentColor" viewBox="0 0 64 41">
          <g transform="translate(0 1)" fill="none" fill-rule="evenodd">
            <ellipse class="fill-gray-200" cx="32" cy="33" rx="32" ry="7" />
            <g class="fill-gray-300" fill-rule="nonzero">
              <path
                d="M55 12.76L44.854 1.258C44.367.474 43.656 0 42.907 0H21.093c-.749 0-1.46.474-1.947 1.257L9 12.761V22h46v-9.24z" />
              <path
                d="M41.613 15.931c0-1.605.994-2.93 2.227-2.931H55v18.137C55 33.26 53.68 35 52.05 35h-40.1C10.32 35 9 33.259 9 31.137V13h11.16c1.233 0 2.227 1.323 2.227 2.928v.022c0 1.605 1.005 2.901 2.237 2.901h14.752c1.232 0 2.237-1.308 2.237-2.913v-.007z" />
            </g>
          </g>
        </svg>
        <p class="text-gray-500">No data</p>
      </div>
    `
  }
}) */

// DataTable columns for Table View (ideas) - still used in dashboard
const tableViewColumns = [
  { title: 'Category', data: 'category' },
  { title: 'SI', data: 'searchIntent' },
  { title: 'Keyword', data: 'keyword' },
  {
    title: 'Titles',
    data: 'titles',
    orderable: false,
    render: (data) => {
      if (!Array.isArray(data)) return '';
      return data.map(title =>
        `<span class="block text-sm text-white bg-[#151529] rounded px-3 py-1 mb-1 last:mb-0 shadow-sm" style="word-break: break-word;">${title}</span>`
      ).join('');
    }
  },
  {
    title: 'Actions',
    data: null,
    orderable: false,
    render: (data, type, row, meta) => {
      return `
        <div class="flex items-center justify-center">
          <button onclick="window.openIdeasModal(${meta.row})" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-[#2B82F7] text-white text-xs font-semibold shadow  transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Add Ideas
          </button>
        </div>
      `;
    }
  }
];

const tableViewOptions = {
  responsive: true,
  pageLength: 10,
  lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
  order: [],
  searching: false,
  paging: true,
  info: false,
  language: {
    emptyTable: `
      <div class="space-y-2">
        <svg class="mx-auto w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <p>No ideas found</p>
      </div>
    `
  }
};

// Methods
const getAuthToken = () => {
  return localStorage.getItem('token') || ''
}


// Load topical maps with all required data pre-calculated from backend
const loadTopicalMaps = async () => {
  loading.value = true
  try {
    const response = await axios.get('/api/content/topical-maps', {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })

    if (response.data.success) {
      topicalMaps.value = response.data.data
      filteredTopicalMaps.value = topicalMaps.value
      
      // No need for additional API calls - all data is pre-calculated
      console.log('Loaded topical maps with pre-calculated data:', topicalMaps.value)
    } else {
      showNotification('Failed to load topical maps', 'error')
    }
  } catch (error) {
    console.error('Error loading topical maps:', error)
    showNotification('Error loading topical maps', 'error')
  } finally {
    loading.value = false
  }
}

// Update viewTopicalMapById to load selected ideas and content status
const viewTopicalMapById = async (id) => {
  loading.value = true
  try {
    const response = await axios.get(`/api/content/topical-maps/${id}`, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })

    if (response.data.success) {
      selectedTopicalMap.value = response.data.data
      showDashboard.value = true

      // Load diagram data, selected ideas, and content status for the selected topical map
      await loadDiagramData()
      await loadSelectedIdeasFromDB()
      await loadContentStatus()
    } else {
      showNotification('Failed to load topical map details', 'error')
    }
  } catch (error) {
    console.error('Error loading topical map details:', error)
    showNotification('Error loading topical map details', 'error')
  } finally {
    loading.value = false
  }
}

// Delete topical map
const deleteTopicalMap = async (id) => {
  // Use SweetAlert2 for confirmation dialog
  const result = await Swal.fire({
    title: 'Are you sure?',
    text: 'Do you want to delete this topical map? This action cannot be undone.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Yes, delete it!',
    cancelButtonText: 'Cancel'
  })

  if (!result.isConfirmed) return

  loading.value = true
  try {
    const response = await axios.delete(`/api/content/topical-maps/${id}`, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })

    if (response.data.success) {
      // Use SweetAlert2 for success message
      await Swal.fire({
        title: 'Deleted!',
        text: 'Topical map has been deleted successfully.',
        icon: 'success',
        timer: 2000,
        showConfirmButton: false
      })
      
      // Refresh the topical maps list
      await loadTopicalMaps()
    } else {
      await Swal.fire({
        title: 'Error!',
        text: 'Failed to delete topical map.',
        icon: 'error'
      })
    }
  } catch (error) {
    console.error('Error deleting topical map:', error)
    await Swal.fire({
      title: 'Error!',
      text: 'An error occurred while deleting the topical map.',
      icon: 'error'
    })
  } finally {
    loading.value = false
  }
}

// Load selected ideas from database
const loadSelectedIdeasFromDB = async () => {
  if (!selectedTopicalMap.value) return

  try {
    const response = await axios.get(`/api/content/topical-maps/${selectedTopicalMap.value.id}/selected-ideas`, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })

    if (response.data.success) {
      // Populate selected ideas
      selectedIdeas.value = response.data.data
    } else {
      showNotification('Failed to load selected ideas', 'error')
    }
  } catch (error) {
    console.error('Error loading selected ideas:', error)
    showNotification('Error loading selected ideas', 'error')
  }
}

// Load content creation status from database
const loadContentStatus = async () => {
  if (!selectedTopicalMap.value) return

  console.log('Loading content status for topical map:', selectedTopicalMap.value.id)

  try {
    const response = await axios.get(`/api/content/topical-maps/${selectedTopicalMap.value.id}/idea-content-status`, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })

    console.log('Load content status response:', response.data)

    if (response.data.success) {
      // Populate created content status
      createdContent.value = response.data.data
      console.log('Loaded content status:', createdContent.value)
    } else {
      showNotification('Failed to load content status', 'error')
    }
  } catch (error) {
    console.error('Error loading content status:', error)
    showNotification('Error loading content status', 'error')
  }
}

// Global functions for DataTable interactions
const setupGlobalFunctions = () => {
  window.viewTopicalMapFromTable = (id) => {
    const map = topicalMaps.value.find(m => m.id === id)
    if (map) {
      viewTopicalMapById(id)
    }
  }

  window.toggleDropdownFromTable = (id) => {
    const dropdown = document.getElementById(`dropdown-${id}`)
    if (dropdown) {
      // Close all other dropdowns first
      document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
        if (el.id !== `dropdown-${id}`) {
          el.classList.add('hidden')
        }
      })

      dropdown.classList.toggle('hidden')
    }
  }

  window.deleteTopicalMapFromTable = (id) => {
    deleteTopicalMap(id)
  }

  // Global function for opening ideas modal from table
  window.openIdeasModal = (rowIdx) => {
    const row = filteredTableData.value[rowIdx]
    if (row) {
      currentRowData.value = row
      currentRowIdeas.value = row.titles || []
      showIdeasSelectionModal.value = true
    }
  }

 
}

// Ideas Selection Modal
const showIdeasSelectionModal = ref(false)
const currentRowData = ref(null)
const currentRowIdeas = ref([])

const addSelectedIdeaFromModal = async (title) => {
  if (!currentRowData.value) return
  const idea = {
    category: currentRowData.value.category,
    keyword: currentRowData.value.keyword,
    title
  }
  await addIdea(idea)
}

// Modal handling - now just refreshes the table since API call is handled in modal
const handleCreateTopicalMap = async (topicalMapData) => {
  console.log('Topical map created, refreshing table...');
  try {
    // Force refresh the table to show the new entry
    await loadTopicalMaps();
    // Close the modal since creation was successful
    showModal.value = false;
  } catch (error) {
    console.error('Error refreshing topical maps:', error);
    showNotification('Failed to refresh topical maps table', 'error');
  }
};

// Handle updating a topical map - Not implemented in backend
const handleUpdateTopicalMap = async ({ updatedData, originalIndex }) => {
  console.log('Updating topical map with data:', updatedData);
  showNotification('Update functionality not implemented yet', 'info');
};


// Enhanced create topical map function
const createTopicalMap = async (topicalMapData) => {
  try {
    loading.value = true;
    
    console.log('Received topicalMapData:', topicalMapData);
    
    const payload = {
      folder: topicalMapData.folder || 'All Articles',
      pillar_page_url: topicalMapData.url || '', // Use pillarPageUrl field
      target_keyword: topicalMapData.keyword,
      language: topicalMapData.language || 'en',
      cluster_count: parseInt(topicalMapData.clusters),
      long_tail_count: parseInt(topicalMapData.longTails),
      title_count: parseInt(topicalMapData.titleCount),
      ai_settings: topicalMapData.aiSettings || {}
    };

    console.log('Creating topical map with payload:', payload);

    const response = await axios.post('/api/content/topical-maps', payload, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
      }
    });

    console.log('Create response:', response.data);

    if (response.data.success) {
      showNotification(response.data.message, 'success');
      return true;
    } else {
      showNotification('Failed to create topical map', 'error');
      return false;
    }
  } catch (error) {
    console.error('Error creating topical map:', error);
    
    if (error.response?.data?.errors) {
      const errors = error.response.data.errors;
      Object.keys(errors).forEach(key => {
        showNotification(errors[key][0], 'error');
      });
    } else if (error.response?.data?.message) {
      showNotification(error.response.data.message, 'error');
    } else {
      showNotification('An error occurred while creating the topical map', 'error');
    }
    return false;
  } finally {
    loading.value = false;
  }
};

// Update topical map function - Not implemented in backend
const updateTopicalMap = async (topicalMapData, originalIndex) => {
  showNotification('Update functionality not implemented yet', 'info');
  return false;
};

// Close dropdowns when clicking outside
const handleClickOutside = (event) => {
  if (!event.target.closest('.relative')) {
    closeAllDashboardDropdowns()
    
    // Close all dropdowns
    document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
      el.classList.add('hidden')
    })
  }
}

// Additional reactive data for diagram
const diagramData = ref(null)
const loadingDiagram = ref(false)
const currentView = ref('diagram') // 'diagram' or 'table'

// Tree control state
const treeData = ref(null)
const svg = ref(null)
const g = ref(null)
const zoom = ref(null)
let root = null
const duration = 750
let i = 0

// Tree dimensions
const margin = { top: 20, right: 120, bottom: 20, left: 120 }
const width = ref(960)
const height = ref(600)

// Table filtering
const selectedCategory = ref(null)
const searchKeyword = ref('')
const filteredTableData = ref([])

// Add missing reactive data for cluster selection
const activeClusterIndex = ref(null)
const selectedLocation = ref('US')

// Search functionality
const showSearch = ref(false)
const searchTerm = ref('')

// Selected ideas state
const selectedIdeas = ref([])
const showSelectedIdeasModal = ref(false)
const selectedIdeasCount = computed(() => selectedIdeas.value.length)

// Content creation tracking
const createdContent = ref({}) // Track created articles by idea key
const creatingContent = ref({}) // Track which ideas are currently being created

const getIdeaKey = (idea) => `${idea.category}|${idea.keyword}|${idea.title}`
const isIdeaSelected = (idea) => selectedIdeas.value.some(i => getIdeaKey(i) === getIdeaKey(idea))

function getCountryFlag(code) { return code ? `https://flagcdn.com/w20/${code.toLowerCase()}.png` : '' }
function getCountryName(code) {
  const m = { US: 'United States', GB: 'United Kingdom', CA: 'Canada', AU: 'Australia', DE: 'Germany' }
  return m[code] || 'Unknown'
}

const addIdea = async (idea) => {
  if (!isIdeaSelected(idea)) {
    selectedIdeas.value.push(idea)
    showNotification('Idea added to selection', 'success')
    
    // Automatically save to backend when adding from diagram
    await saveIdeaToBackend(idea)
  }
}

const removeIdea = async (idea) => {
  selectedIdeas.value = selectedIdeas.value.filter(i => getIdeaKey(i) !== getIdeaKey(idea))
  
  // Automatically remove from backend
  await removeIdeaFromBackend(idea)
}

const clearSelectedIdeas = async () => {
  if (selectedIdeas.value.length === 0) {
    await Swal.fire({
      title: 'No Ideas Selected',
      text: 'There are no ideas to clear.',
      icon: 'info'
    })
    return
  }

  const result = await Swal.fire({
    title: 'Clear All Ideas?',
    text: `This will remove all ${selectedIdeas.value.length} selected ideas from your topic map.`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Yes, clear all!',
    cancelButtonText: 'Cancel'
  })

  if (!result.isConfirmed) return

  // Clear all ideas from backend
  await clearAllIdeasFromBackend()
  selectedIdeas.value = []
  
  await Swal.fire({
    title: 'Cleared!',
    text: 'All ideas have been removed from your selection.',
    icon: 'success',
    timer: 2000,
    showConfirmButton: false
  })
}

// Save idea to backend
const saveIdeaToBackend = async (idea) => {
  if (!selectedTopicalMap.value) {
    showNotification('No topical map selected', 'error')
    return
  }
  try {
    const response = await axios.post('/api/content/topical-maps/save-idea', {
      topical_map_id: selectedTopicalMap.value.id,
      category: idea.category,
      keyword: idea.keyword,
      title: idea.title
    }, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })
    if (!response.data.success) {
      showNotification('Failed to save idea', 'error')
    }
  } catch (error) {
    console.error('Error saving idea:', error)
    showNotification('Error saving idea', 'error')
  }
}

// Remove idea from backend
const removeIdeaFromBackend = async (idea) => {
  if (!selectedTopicalMap.value) return
  try {
    // Use POST instead of DELETE for remove-idea endpoint (Laravel API limitation)
    await axios.post('/api/content/topical-maps/remove-idea', {
      topical_map_id: selectedTopicalMap.value.id,
      category: idea.category,
      keyword: idea.keyword,
      title: idea.title
    }, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })
  } catch (error) {
    console.error('Error removing idea:', error)
  }
}

// Clear all ideas from backend
const clearAllIdeasFromBackend = async () => {
  if (!selectedTopicalMap.value) return
  try {
    await axios.delete(`/api/content/topical-maps/${selectedTopicalMap.value.id}/clear-ideas`, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })
  } catch (error) {
    console.error('Error clearing ideas:', error)
  }
}

// Content creation functions
const getIdeaContentStatus = (idea) => {
  const ideaKey = getIdeaKey(idea)
  const contentData = createdContent.value[ideaKey]

  return {
    hasContent: !!contentData,
    isCreating: !!creatingContent.value[ideaKey],
    articleData: contentData || null
  }
}

const createContentForIdea = async (idea) => {
  const ideaKey = getIdeaKey(idea)

  // Prevent duplicate creation
  if (creatingContent.value[ideaKey] || createdContent.value[ideaKey]) {
    return
  }

  // Set creating state
  creatingContent.value[ideaKey] = true

  try {
    // Ask user to select content type (radio list)
    const contentType = await chooseContentTypeSimple()
    if (!contentType) { delete creatingContent.value[ideaKey]; return }
    // Create article record
    const createdArticle = await createArticle(idea.title, [diagramData.value.seed_keyword])
    const articleId = createdArticle.data.id

    // Get related keywords (using all keywords from cluster for richer data)
    const locationName = getCountryName(selectedLocation.value)
    const keywordData = await getRelatedKeywords([diagramData.value.seed_keyword], locationName)
    const formattedKeywords = getFormatedKeyWords(keywordData)

    // Generate AI article content
    const article = await generateArticleWithAi([diagramData.value.seed_keyword], idea.title, contentType)

    // Save article content
    await saveArticle(formattedKeywords, article.blog, articleId, [diagramData.value.seed_keyword], contentType)

    // Get content optimization score, save analysis, and update the article
    try {
      const optimizationData = await apiGetContentOptimization(
        article.blog || '',
        idea.title,
        article.meta_description || '',
        diagramData.value.seed_keyword || '',
        [diagramData.value.seed_keyword],
        getAuthToken()
      )

      // Save analysis score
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

      // Update article record with optimization metrics
      if (optimizationData) {
        const articleUpdateData = {
          id: articleId,
          title: idea.title,
          keywords: [diagramData.value.seed_keyword],
          wordCount: optimizationData.word_count || 0,
          factuality: optimizationData.factuality_score || 0,
          status: 'Needs review',
          created_on: getFormattedDate()
        }
        await apiUpdateArticle(articleUpdateData)
      }
    } catch (optimizationError) {
      console.error('Error during content optimization:', optimizationError)
      // Continue even if optimization fails
    }
    // Save content creation status to database
    await saveContentStatusToBackend(idea, articleId, formattedKeywords)

    // Store created article data locally
    createdContent.value[ideaKey] = {
      articleId: articleId,
      title: idea.title,
      keywords: [diagramData.value.seed_keyword],
      content: article.blog,
      keywordData: formattedKeywords,
      article: createdArticle.data
    }

    console.log('createdContent', createdContent.value)

    showNotification('Content created successfully!', 'success')

    // Update content_count in table data for real-time display
    updateContentCountInTable()

  } catch (error) {
    console.error('Error creating content:', error)
    showNotification('Failed to create content', 'error')
  } finally {
    // Clear creating state
    delete creatingContent.value[ideaKey]
  }
}

const viewContentForIdea = async (idea) => {
/*   const ideaKey = getIdeaKey(idea)
  const articleData = createdContent.value[ideaKey]

  if (!articleData) {
    console.warn('No created content found for idea:', ideaKey)
    showNotification('Please create content for this idea first', 'warning')
    return
  }

  const keywordDataToPass = articleData.keywordData || articleData.keyword_data || []

  // Store article data in sessionStorage to pass to Content Genius
  sessionStorage.setItem('openArticle', JSON.stringify({
    articleId: articleData.id,
    title: articleData.title,
    keywords: articleData.keywords,
    keywordData: keywordDataToPass,
    fromTopicalMaps: true
  }))

  console.log('Opening article in Content Genius with data:', {
    articleId: articleData.articleId,
    title: articleData.title,
    keywords: articleData.keywords,
    keywordData: keywordDataToPass
  }) */

  // Navigate to Content Genius
  router.push('/dashboard/content/content-genius')
}

// Save content creation status to backend
const saveContentStatusToBackend = async (idea, articleId, keywordData = null) => {
  if (!selectedTopicalMap.value) {
    showNotification('No topical map selected', 'error')
    return
  }

  const payload = {
    topical_map_id: selectedTopicalMap.value.id,
    category: idea.category,
    keyword: idea.keyword,
    title: idea.title,
    article_id: articleId
  }

  // Add keyword data if provided
  if (keywordData) {
    payload.keyword_data = JSON.stringify(keywordData)
  }

  console.log('Saving content status to backend:', payload)

  try {
    const response = await axios.post('/api/content/topical-maps/save-idea-content', payload, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })

    console.log('Save content status response:', response.data)

    if (!response.data.success) {
      showNotification('Failed to save content status', 'error')
    } else {
      console.log('Content status saved successfully')
    }
  } catch (error) {
    console.error('Error saving content status:', error)
    showNotification('Error saving content status', 'error')
  }
}

// Update content count in table data for real-time display
const updateContentCountInTable = () => {
  if (!selectedTopicalMap.value) return

  // Find the topical map in the table data and increment content_count
  const mapIndex = tableData.value.findIndex(map => map.id === selectedTopicalMap.value.id)
  if (mapIndex !== -1) {
    tableData.value[mapIndex].content_count = (tableData.value[mapIndex].content_count || 0) + 1
    console.log('Updated content_count in table:', tableData.value[mapIndex].content_count)
  }

  // Also update in topicalMaps array if it exists
  const topicalMapIndex = topicalMaps.value.findIndex(map => map.id === selectedTopicalMap.value.id)
  if (topicalMapIndex !== -1) {
    topicalMaps.value[topicalMapIndex].content_count = (topicalMaps.value[topicalMapIndex].content_count || 0) + 1
  }

  // Update the selected topical map object
  if (selectedTopicalMap.value) {
    selectedTopicalMap.value.content_count = (selectedTopicalMap.value.content_count || 0) + 1
  }
}

// Helper functions for content creation (similar to Content Planner)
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
      folder_id: selectedTopicalMap.value?.folder_id || null
    })
  })

  const data = await response.json()
  return data
}

const generateArticleWithAi = async (keywords, title, contentType) => {
  return await apiGenerateArticleWithAi(keywords, title, contentType, getAuthToken())
}

const saveArticle = async (keyWordsData, contentBlog, contentGeniusId, keywords, contentType) => {
  return await apiSaveArticle(keyWordsData, contentBlog, contentGeniusId, keywords, contentType, getAuthToken())
}

const getRelatedKeywords = async (keywords, location = 'United States') => {
  return await apiFetchRelatedKeywords(keywords, 'English', location, getAuthToken())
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

  data.forEach(item => {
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

const getFormattedDate = () => {
  const now = new Date()
  return now.toISOString().split('T')[0]
}

// Table filtering helpers
const filterTableData = () => {
  console.log('Filtering table data with category:', selectedCategory.value, 'and search:', searchKeyword.value)
  
  const allRows = tableData.value || []
  let rows = allRows

  if (selectedCategory.value) {
    rows = rows.filter(r => r.category === selectedCategory.value)
    console.log('Filtered by category, remaining rows:', rows.length)
  }

  const term = (searchKeyword.value || '').trim().toLowerCase()
  if (term) {
    rows = rows.filter(r =>
      (r.keyword || '').toLowerCase().includes(term) ||
      (r.titles || []).some(t => (t || '').toLowerCase().includes(term))
    )
    console.log('Filtered by search term, remaining rows:', rows.length)
  }

  filteredTableData.value = rows
  console.log('Final filtered table data:', filteredTableData.value)
}

const selectCategory = (category) => {
  console.log('Selecting category:', category)
  selectedCategory.value = category

  // Sync diagram sidebar selection
  if (!category) {
    activeClusterIndex.value = null
  } else {
    const idx = diagramData.value?.clusters?.findIndex(c => c.name === category)
    activeClusterIndex.value = (typeof idx === 'number' && idx > -1) ? idx : null
  }

  filterTableData()
  // Close dropdown
  dashboardDropdowns.value.categories = false
}

// Dashboard dropdown methods
const toggleDropdown = (dropdown) => {
  Object.keys(dashboardDropdowns.value).forEach(key => {
    if (key !== dropdown) {
      dashboardDropdowns.value[key] = false
    }
  })
  dashboardDropdowns.value[dropdown] = !dashboardDropdowns.value[dropdown]
}

const closeAllDashboardDropdowns = () => {
  Object.keys(dashboardDropdowns.value).forEach(key => {
    dashboardDropdowns.value[key] = false
  })
}

// Dashboard methods
const exportTopicMap = async () => {
  if (!selectedTopicalMap.value) {
    showNotification('No topical map selected', 'error')
    return
  }

  try {
    showNotification('Preparing export...', 'info')

    const response = await axios.get(
      `/api/content/topical-maps/${selectedTopicalMap.value.id}/export`,
      {
        headers: {
          'Authorization': `Bearer ${getAuthToken()}`,
          'Accept': 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        },
        responseType: 'blob'
      }
    )

    const url = window.URL.createObjectURL(new Blob([response.data]))
    const link = document.createElement('a')
    link.href = url
    const fileName = `Topical_Authority_Map_${selectedTopicalMap.value.target_keyword.replace(/\s+/g, '_')}_${new Date().toISOString().split('T')[0]}.xlsx`
    link.setAttribute('download', fileName)
    document.body.appendChild(link)
    link.click()
    link.remove()
    window.URL.revokeObjectURL(url)

    showNotification('Topical map exported successfully!', 'success')
  } catch (error) {
    console.error('Error exporting topical map:', error)
    showNotification('Failed to export topical map', 'error')
  }
}

// Modal methods
const openFolderSettings = () => {
  showFolderSettingsModal.value = true
}

// Handle AI Settings button click - always load folder settings
const handleAISettingsClick = async () => {
  try {
    if (selectedTopicalMap.value?.folder) {
      // Load the folder settings
      selectedFolderData.value = selectedTopicalMap.value.folder
      showFolderSettingsModal.value = true
    } else {
      // If no folder, create a default folder first
      await createDefaultFolder()
    }
  } catch (error) {
    console.error('Error loading folder settings:', error)
    showNotification('Failed to load folder settings', 'error')
  }
}

// Create a default folder if none exists
const createDefaultFolder = async () => {
  try {
    const auth = useAuthStore()
    const userId = auth.user.id
    
    const defaultFolderData = {
      user_id: userId,
      folder_name: `${selectedTopicalMap.value?.target_keyword} - AI Settings`,
      domain: '',
      website_purpose: '',
      niche: '',
      default_audience: '',
      search_intent: ['Informational'],
      business_intent: '',
      company_background: '',
      language: 'English (US)',
      voice: 'Professional',
      act_as_who: '',
      content_length: 'Medium',
      writing_style: '',
      generate_meta_data: true,
      disable_final_thoughts: false,
      include_toc: true,
      bold_focus_terms: true,
      terms_to_exclude: [],
      generate_hero_image: true,
      generate_h2_images: false,
      image_aspect_ratio: 'Article image (8:3)',
      image_prompt: '',
      internal_links: [],
      external_links: [],
      company_info: {
        description: '',
        products_services: ''
      },
      wp_website_id: '',
      wp_post_status: 'Draft',
      wp_post_type: 'Blog post',
      wp_category: [],
      wp_auto_upload: false
    }

    const response = await axios.post('/api/create-folder', defaultFolderData, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      }
    })

    if (response.data.success) {
      // Update the selected topical map with the new folder
      selectedTopicalMap.value.folder = response.data.data
      selectedTopicalMap.value.folder_id = response.data.data.id
      
      // Update the topical map in the backend
      await axios.put(`/api/content/topical-maps/${selectedTopicalMap.value.id}/folder-settings`, {
        folder_id: response.data.data.id
      }, {
        headers: {
          'Authorization': `Bearer ${getAuthToken()}`,
          'Accept': 'application/json',
          'Content-Type': 'application/json'
        }
      })

      // Load the folder settings and show modal
      selectedFolderData.value = response.data.data
      showFolderSettingsModal.value = true
      
      showNotification('Default folder created successfully!', 'success')
    } else {
      showNotification('Failed to create default folder', 'error')
    }
  } catch (error) {
    console.error('Error creating default folder:', error)
    showNotification('Failed to create default folder', 'error')
  }
}

// Handle folder update
const handleUpdateFolder = async (folderData) => {
  try {
    const auth = useAuthStore()
    const userId = auth.user.id
    
    // Add user_id to the folder data
    const folderDataWithUserId = {
      ...folderData,
      user_id: userId
    }
    
    // Update the folder using the existing API
    const response = await axios.post('/api/create-folder', folderDataWithUserId, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      }
    })

    if (response.data.success) {
      // Update the selected topical map with the updated folder
      selectedTopicalMap.value.folder = response.data.data
      selectedTopicalMap.value.folder_id = response.data.data.id
      
      // Update the topical map in the backend
      await axios.put(`/api/content/topical-maps/${selectedTopicalMap.value.id}/folder-settings`, {
        folder_id: response.data.data.id
      }, {
        headers: {
          'Authorization': `Bearer ${getAuthToken()}`,
          'Accept': 'application/json',
          'Content-Type': 'application/json'
        }
      })

      showNotification('Folder settings updated successfully!', 'success')
      showFolderSettingsModal.value = false
    } else {
      showNotification('Failed to update folder settings', 'error')
    }
  } catch (error) {
    console.error('Error updating folder:', error)
    showNotification('Failed to update folder settings', 'error')
  }
}

// Navigation methods
const backToTopicalMaps = () => {
  showDashboard.value = false
  selectedTopicalMap.value = null
  // Clear selected ideas when leaving dashboard
  selectedIdeas.value = []
}

// Table "Add to Ideas" interactions
const openRowMenuIdx = ref(null)
const toggleRowMenu = (idx) => {
  openRowMenuIdx.value = openRowMenuIdx.value === idx ? null : idx
}

const addIdeaFromTable = async (item, title) => {
  const idea = { category: item.category, keyword: item.keyword, title }
  await addIdea(idea)
}

const addAllTitlesFromRow = async (item) => {
  for (const title of item.titles || []) {
    await addIdeaFromTable(item, title)
  }
  showNotification('All titles added from this row', 'success')
}

// Computed properties for table data
const availableClusters = computed(() => {
  if (!diagramData.value?.clusters) return []
  return diagramData.value.clusters.map(cluster => cluster.name)
})

const tableData = computed(() => {
  if (!diagramData.value?.clusters) {
    console.log('No clusters found in diagram data')
    return []
  }
  
  const data = []
  console.log('Processing clusters:', diagramData.value.clusters)
  
  diagramData.value.clusters.forEach(cluster => {
    console.log('Processing cluster:', cluster.name, 'with long_tails:', cluster.long_tails)
    cluster.long_tails?.forEach(longTail => {
      const item = {
        category: cluster.name,
        keyword: longTail.keyword,
        titles: longTail.titles || [],
        searchIntent: cluster.name === 'Questions' ? 'Info' : 'Commercial'
      }
      data.push(item)
      console.log('Added table item:', item)
    })
  })
  
  console.log('Final table data:', data)
  return data
})

// Provide selectActiveCluster for sidebar buttons
const selectActiveCluster = (idx) => {
  activeClusterIndex.value = idx
  // Sync selectedCategory used by table dropdown
  if (idx === null) {
    selectedCategory.value = null
  } else {
    selectedCategory.value = diagramData.value?.clusters?.[idx]?.name || null
  }
  filterTableData()
  renderCollapsibleTree()
}

// Methods for diagram
const loadDiagramData = async () => {
  if (!selectedTopicalMap.value) return

  try {
    loadingDiagram.value = true



    // Load diagram data from the database structure that was already generated
    const response = await axios.get(`/api/content/topical-maps/${selectedTopicalMap.value.id}/generate-diagram`, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })

    if (response.data.success) {
      diagramData.value = response.data.data
      treeData.value = response.data.data.visualization_data

      // --- Debug: Log all longtail nodes and their titles count ---
      if (treeData.value && treeData.value.children) {
        treeData.value.children.forEach(cluster => {
          if (cluster.children) {
            cluster.children.forEach(longtail => {
              if (longtail.children) {
                console.log(
                  `[DEBUG] Longtail "${longtail.name}" has ${longtail.children.length} titles:`,
                  longtail.children.map(t => t.name)
                )
              } else {
                console.log(`[DEBUG] Longtail "${longtail.name}" has NO titles`)
              }
            })
          }
        })
      }
      // -----------------------------------------------------------

      await nextTick()
      filteredTableData.value = tableData.value

      // --- Always render diagram if currentView is diagram ---
      await nextTick()
      if (currentView.value === 'diagram') {
        setTimeout(() => {
          renderCollapsibleTree()
        }, 0)

      }
      // -------------------------------------------------------
    } else {
      showNotification('Failed to load diagram data', 'error')
    }
  } catch (error) {
    console.error('Error loading diagram:', error)
    showNotification('Error loading diagram data', 'error')
  } finally {
    loadingDiagram.value = false
 
  }
}

// Helper functions for tree visualization
        const getNodeRadius = (d) => {
          // Slightly larger nodes so the +/✓ is clear
          switch (d.data.type) {
            case 'root': return 8;
            case 'cluster':
            case 'questions': return 6;
            case 'longtail': return 6;
            case 'title': return 7;
            default: return 8;
          }
        }

const getNodeWidth = (d) => {
  const radius = getNodeRadius(d);
  return radius * 2;
}

const getNodeHeight = (d) => {
  const radius = getNodeRadius(d);
  return radius * 2;
}

const getMaxTextLength = (d) => {
  switch (d.data.type) {
    case 'root': return 20;
    case 'cluster': case 'questions': return 22;
    case 'longtail': return 30;
    case 'title': return 80; // Increased to 80 to show more text in single line
    default: return 25;
  }
}

const getNodeColor = (d) => {
  switch (d.data.type) {
   
    case 'root': return '#8b5cf6';
    case 'cluster': return '#3b82f6';
    case 'questions': return '#f59e0b';
    case 'longtail': return '#10b981';
    case 'title': return '#6b7280';
    default: return '#9ca3af';
  }
}

const getNodeBorderColor = (d) => {
  switch (d.data.type) {
    case 'root': return '#8b5cf6';
    case 'cluster': return '#3b82f6';
    case 'questions': return '#f59e0b';
    case 'longtail': return '#10b981';
    case 'title': return '#6b7280';
    default: return '#6b7280';
  }
}

const getFontSize = (d) => {
  switch (d.data.type) {
    case 'root': return '14px';
    case 'cluster': case 'questions': return '13px';
    case 'longtail': return '12px';
    case 'title': return '11px'; // Smaller font for title nodes
    default: return '12px';
  }
}

// Helpers for building ideas from D3 nodes
const buildIdeaFromNode = (d) => ({
  category: d.parent?.parent?.data?.name || '',
  keyword: d.parent?.data?.name || '',
  title: d.data?.name || ''
})
const isNodeIdeaSelected = (d) => {
  if (d?.data?.type !== 'title') return false
  return isIdeaSelected(buildIdeaFromNode(d))
}
const toggleIdeaSelectionFromNode = (d) => {
  const idea = buildIdeaFromNode(d)
  if (isIdeaSelected(idea)) {
    removeIdea(idea)
  } else {
    addIdea(idea)
  }
}

const renderCollapsibleTree = () => {
  if (!treeData.value) return

  // --- Filter treeData for selected cluster ---
  let treeToRender;
  if (
    activeClusterIndex.value !== null &&
    diagramData.value &&
    diagramData.value.clusters &&
    diagramData.value.clusters[activeClusterIndex.value]
  ) {
    // Only show the selected cluster as the root's only child
    const selectedCluster = diagramData.value.clusters[activeClusterIndex.value];
    treeToRender = {
      ...treeData.value,
      children: [
        {
          ...treeData.value.children.find(
            c => c.name === selectedCluster.name
          )
        }
      ]
    };
  } else {
    // Show all clusters (default)
    treeToRender = treeData.value;
  }
  // ------------------------------------------------------------

  // --- Defensive: Ensure all titles are included as children ---
  function ensureAllTitles(node) {
    if (!node) return
    if (node.type === 'longtail') {
      if (Array.isArray(node.titles)) {
        node.children = node.children || []
        node.titles.forEach(title => {
          if (!node.children.some(child => child.name === title)) {
            node.children.push({
              name: title,
              type: 'title',
              children: []
            })
          }
        })
      }
    }
    if (Array.isArray(node.children)) {
      node.children.forEach(ensureAllTitles)
    }
  }
  ensureAllTitles(treeToRender)
  // ------------------------------------------------------------

  const container = document.getElementById('tree-container')
  if (!container) return

  if (typeof d3 === 'undefined') {
    console.error('D3.js is not loaded yet')
    showNotification('Visualization library not loaded yet. Please try again.', 'error')
    return
  }

  container.innerHTML = ''

  width.value = container.offsetWidth - 40 // Account for padding
  height.value = container.offsetHeight - 40

  svg.value = d3.select(container).append('svg')
    .attr('width', width.value)
    .attr('height', height.value)
    .style('font', '12px sans-serif')

  zoom.value = d3.zoom().scaleExtent([0.1, 3]).on('zoom', (event) => {
    g.value.attr('transform', event.transform)
  })

  svg.value.call(zoom.value)

  g.value = svg.value.append('g')
    .attr('transform', `translate(${margin.left},${margin.top})`)

  // Enhanced tree layout with better separation for circular nodes
  const treemap = d3.tree()
    .size([height.value - margin.top - margin.bottom, width.value - margin.left - margin.right])
    .separation((a, b) => {
      // Better spacing for circular nodes to prevent overlapping
      if (a.data.type === 'title' && b.data.type === 'title') {
        return 4; // Increased space between title siblings
      }
      if (a.data.type === 'title' || b.data.type === 'title') {
        return 3.5; // Increased space between title and other nodes
      }
      if (a.data.type === 'longtail' || b.data.type === 'longtail') {
        return 2.5; // Increased space for longtail nodes
      }
      return a.parent === b.parent ? 2.2 : 2.5; // Increased general spacing
    })

  root = d3.hierarchy(treeToRender, d => d.children)
  root.x0 = (height.value - margin.top - margin.bottom) / 2
  root.y0 =  0

  // --- Make update function accessible globally for expand/collapse ---
  update = updateFn;
  update(root);

  function collapse(d) {
    if (d.children) {
      d._children = d.children
      d._children.forEach(collapse)
      d.children = null
    }
  }

  function expand(d) {
    if (d._children) {
      d.children = d._children
      d.children.forEach(expand)
      d._children = null
    }
    if (d.children) {
      d.children.forEach(expand)
    }
  }

  function updateFn(source) {
    const treeLayout = treemap(root)
    const nodes = treeLayout.descendants()
    const links = treeLayout.descendants().slice(1)

    // Enhanced positioning for cleaner layout
    nodes.forEach(d => { 
      d.y = d.depth * 280; // Reduced spacing for tighter layout
    });

    // --- BEGIN: Enhanced vertical spacing for all title nodes ---
    // Gather all title nodes
    const allTitleNodes = nodes.filter(n => n.data.type === 'title');
    // Sort by parent cluster, then by keyword
    allTitleNodes.sort((a, b) => {
      const aCluster = a.parent?.parent?.data?.name || '';
      const bCluster = b.parent?.parent?.data?.name || '';
      if (aCluster !== bCluster) return aCluster.localeCompare(bCluster);
      return a.data.name.localeCompare(b.data.name);
    });

    // Assign vertical positions to all title nodes, evenly spaced
    const verticalSpacing = 70; // px, increased to prevent overlapping with text
    let startY = 100; // px, increased margin at the top
    allTitleNodes.forEach((node, idx) => {
      node.x = startY + idx * verticalSpacing;
    });

    // Now, for each ancestor chain, propagate the average of its children's x to itself
    function propagateUp(node) {
      if (!node.children || node.children.length === 0) return;
      node.children.forEach(propagateUp);
      // Only adjust if children are not collapsed
      if (node.children.length > 0) {
        const avg = node.children.reduce((sum, c) => sum + c.x, 0) / node.children.length;
        node.x = avg;
      }
    }
    propagateUp(root);

    // --- END: Enhanced vertical spacing for all title nodes ---

    // --- BEGIN: Collision detection and resolution ---
    // Function to check if two nodes overlap
    function nodesOverlap(node1, node2) {
      const radius1 = getNodeRadius(node1);
      const radius2 = getNodeRadius(node2);
      const distance = Math.sqrt(Math.pow(node1.x - node2.x, 2) + Math.pow(node1.y - node2.y, 2));
      return distance < (radius1 + radius2 + 10); // 10px buffer
    }

    // Function to resolve overlapping nodes
    function resolveOverlaps() {
      let hasOverlaps = true;
      let iterations = 0;
      const maxIterations = 50;

      while (hasOverlaps && iterations < maxIterations) {
        hasOverlaps = false;
        iterations++;

        for (let i = 0; i < nodes.length; i++) {
          for (let j = i + 1; j < nodes.length; j++) {
            if (nodesOverlap(nodes[i], nodes[j])) {
              hasOverlaps = true;
              
              // Calculate separation vector
              const dx = nodes[j].x - nodes[i].x;
              const dy = nodes[j].y - nodes[i].y;
              const distance = Math.sqrt(dx * dx + dy * dy);
              
              if (distance > 0) {
                const radius1 = getNodeRadius(nodes[i]);
                const radius2 = getNodeRadius(nodes[j]);
                const minDistance = radius1 + radius2 + 15; // 15px buffer
                const scale = (minDistance - distance) / distance;
                
                // Move nodes apart
                const moveX = dx * scale * 0.5;
                const moveY = dy * scale * 0.5;
                
                nodes[i].x -= moveX;
                nodes[i].y -= moveY;
                nodes[j].x += moveX;
                nodes[j].y += moveY;
              }
            }
          }
        }
      }
    }

    // Apply collision detection and resolution
    resolveOverlaps();
    // --- END: Collision detection and resolution ---

    const node = g.value.selectAll('g.node')
      .data(nodes, d => d.id || (d.id = ++i))

    const nodeEnter = node.enter().append('g')
      .attr('class', 'node')
      .attr('transform', `translate(${source.y0},${source.x0})`)
      .on('click', click)
      .style('cursor', 'pointer')

    // Create cleaner circular nodes
    nodeEnter.append('circle')
      .attr('class', 'node-circle')
      .attr('r', d => getNodeRadius(d))
      .style('fill', '#ffffff')
      .style('stroke', d => getNodeBorderColor(d))
      .style('stroke-width', 2)
      .style('filter', 'drop-shadow(0 2px 4px rgba(0,0,0,0.1))')

    // Add text labels positioned to the right of circles
    nodeEnter.append('text')
      .attr('class', 'node-text')
      .attr('dy', '0.35em')
      .attr('x', d => getNodeRadius(d) + 8)
      .style('font-size', d => getFontSize(d))
      .style('font-weight', d => d.data.type === 'root' ? 'bold' : 'normal')
      .style('fill', '#ffffff')
      .style('pointer-events', 'none')
      .text(d => {
        const maxLength = getMaxTextLength(d);
        return d.data.name.length > maxLength ? d.data.name.substring(0, maxLength) + '...' : d.data.name;
      })

    // Add "+" badge for title nodes (always visible on title nodes)
    nodeEnter.append('text')
      .attr('class', 'add-badge')
      .attr('text-anchor', 'middle')
      .attr('dy', '0.35em')
      .style('font-size', '12px')
      .style('font-weight', 'bold')
      .style('pointer-events', 'none')
      .style('display', d => d.data.type === 'title' ? 'block' : 'none')
      .style('fill', d => d.data.type === 'title' ? '#ffffff' : 'none')
      .text(d => d.data.type === 'title' ? (isNodeIdeaSelected(d) ? '✓' : '+') : '')

    // Add expand/collapse indicators for nodes with children
    nodeEnter.append('circle')
      .attr('class', 'expand-circle')
      .attr('r', 8)
      .attr('cx', d => getNodeRadius(d) + 20)
      .attr('cy', 0)
      .style('fill', '#ffffff')
      .style('stroke', d => getNodeColor(d))
      .style('stroke-width', 2)
      .style('display', d => (d._children || (d.children && d.children.length > 0)) ? 'block' : 'none')
      .style('cursor', 'pointer')

    // Add +/- text to circles
    nodeEnter.append('text')
      .attr('class', 'expand-text')
      .attr('x', d => getNodeRadius(d) + 20)
      .attr('y', 0)
      .attr('dy', '.35em')
      .attr('text-anchor', 'middle')
      .style('font-size', '12px')
      .style('font-weight', 'bold')
      .style('fill', d => getNodeColor(d))
      .style('pointer-events', 'none')
      .style('display', d => (d._children || (d.children && d.children.length > 0)) ? 'block' : 'none')
      .text(d => d._children ? '+' : '−')

    // Add tooltips
    nodeEnter.append('title')
      .text(d => {
        if (d.data.type === 'longtail' && d.data.titles) {
          return `${d.data.name}\n\nTitles (${d.data.titles.length}):\n${d.data.titles.slice(0, 3).join('\n')}`
        }
        if (d.data.type === 'title') {
          const action = isNodeIdeaSelected(d) ? 'remove this idea from selected list' : 'add this idea to selected list'
          return `${d.data.name}\n\nHint: Click the node to ${action}.`
        }
        return d.data.name
      })

    const nodeUpdate = nodeEnter.merge(node)

    nodeUpdate.transition()
      .duration(duration)
      .attr('transform', d => `translate(${d.y},${d.x})`)

    // Update node styles
    nodeUpdate.select('circle.node-circle')
      .attr('r', d => getNodeRadius(d))
      .style('fill', d => (d.data.type === 'title' && isNodeIdeaSelected(d)) ? '#d1fae5' : getNodeColor(d))
      .style('stroke', d => (d.data.type === 'title' && isNodeIdeaSelected(d)) ? '#059669' : getNodeBorderColor(d))
      .style('filter', d => searchTerm.value && d.data.name.toLowerCase().includes(searchTerm.value.toLowerCase()) ? 'drop-shadow(0 0 8px rgba(139, 92, 246, 0.6))' : 'drop-shadow(0 2px 4px rgba(0,0,0,0.1))')

    // Update text styles
    nodeUpdate.select('.node-text')
      .attr('dy', d => d.data.type === 'title' ? 0 : getNodeRadius(d) + 20)
      .attr('dx', d => d.data.type === 'title' ? getNodeRadius(d) + 20 : 0)
      .attr('text-anchor', d => d.data.type === 'title' ? 'start' : 'middle')
      .style('fill', d => {
        if (d.data.type === 'title' && isNodeIdeaSelected(d)) return '#ffffff'
        return searchTerm.value && d.data.name.toLowerCase().includes(searchTerm.value.toLowerCase()) ? '#ffffff' : '#ffffff'
      })

    // Update add badge styles/content
    nodeUpdate.select('.add-badge')
      .style('display', d => d.data.type === 'title' ? 'block' : 'none')
      .style('fill', d => d.data.type === 'title' ? '#ffffff' : 'none')
      .text(d => d.data.type === 'title' ? (isNodeIdeaSelected(d) ? '✓' : '+') : '')

    // Update expand/collapse indicators
    nodeUpdate.select('.expand-circle')
      .attr('cx', d => getNodeRadius(d) + 20)
      .style('display', d => (d._children || (d.children && d.children.length > 0)) ? 'block' : 'none')

    nodeUpdate.select('.expand-text')
      .attr('x', d => getNodeRadius(d) + 20)
      .style('display', d => (d._children || (d.children && d.children.length > 0)) ? 'block' : 'none')
      .text(d => d._children ? '+' : '−')

    const nodeExit = node.exit().transition()
      .duration(duration)
      .attr('transform', `translate(${source.y},${source.x})`)
      .remove()

    nodeExit.select('circle').attr('r', 0)
    nodeExit.select('text').style('fill-opacity', 1e-6)

    // Links with improved curves for better spacing
    const link = g.value.selectAll('path.link')
      .data(links, d => d.id)

    const linkEnter = link.enter().insert('path', 'g')
      .attr('class', 'link')
      .attr('d', d => {
        const o = { x: source.x0, y: source.y0 }
        return diagonal(o, o)
      })
      .style('fill', 'none')
      .style('stroke', '#ccc')
      .style('stroke-width', 2)

    linkEnter.merge(link).transition()
      .duration(duration)
      .attr('d', d => diagonal(d, d.parent))

    link.exit().transition()
      .duration(duration)
      .attr('d', d => {
        const o = { x: source.x, y: source.y }
        return diagonal(o, o)
      })
      .remove()

    nodes.forEach(d => {
      d.x0 = d.x
      d.y0 = d.y
    })

    function diagonal(s, d) {
      return `M ${s.y} ${s.x} C ${(s.y + d.y) / 2} ${s.x}, ${(s.y + d.y) / 2} ${d.x}, ${d.y} ${d.x}`
    }

    function click(event, d) {
      // Toggle idea selection for title nodes
      if (d.data?.type === 'title') {
        toggleIdeaSelectionFromNode(d)
        update(d)
        return
      }
      if (d.children) {
        d._children = d.children
        d.children = null
      } else if (d._children) {
        d.children = d._children
        d._children = null
      }
      update(d)
    }

    // No hover handlers needed; badge is always visible for title nodes
    g.value.selectAll('g.node').on('mouseover', null).on('mouseout', null)
  }

  console.log('Collapsible tree rendered successfully with data:', treeData.value)
}

// Tree control methods
const centerTree = () => {
  if (svg.value && zoom.value && root) {
    const bounds = g.value.node().getBBox()
    const fullWidth = width.value
    const fullHeight = height.value
    const widthScale = fullWidth / bounds.width
    const heightScale = fullHeight / bounds.height
    const scale = Math.min(widthScale, heightScale) * 0.8
    
    const translate = [
      fullWidth / 2 - scale * (bounds.x + bounds.width / 2),
      fullHeight / 2 - scale * (bounds.y + bounds.height / 2)
    ]
    
    svg.value.transition().duration(750).call(
      zoom.value.transform,
      d3.zoomIdentity.translate(translate[0], translate[1]).scale(scale)
    )
  }
}

// Zoom control methods
const zoomIn = () => {
  if (svg.value && zoom.value) {
    svg.value.transition().duration(300).call(
      zoom.value.scaleBy, 1.3
    )
  }
}

const zoomOut = () => {
  if (svg.value && zoom.value) {
    svg.value.transition().duration(300).call(
      zoom.value.scaleBy, 1 / 1.3
    )
  }
}

const expandAll = () => {
  if (root) {
    function expand(d) {
      if (d._children) {
        d.children = d._children
        d.children.forEach(expand)
        d._children = null
      }
      if (d.children) {
        d.children.forEach(expand)
      }
    }
    expand(root)
    if (typeof update === 'function') {
      update(root)
    }
  }
}

const collapseAll = () => {
  if (root && root.children) {
    root.children.forEach(collapse)
    if (typeof update === 'function') {
      update(root)
    }
  }
  function collapse(d) {
    if (d.children) {
      d._children = d.children
      d._children.forEach(collapse)
      d.children = null
    }
  }
}

const resetZoom = () => {
  if (svg.value && zoom.value) {
    svg.value.transition().duration(750).call(
      zoom.value.transform,
      d3.zoomIdentity.translate(margin.left, margin.top).scale(1)
    )
  }
}

// Make update function accessible for tree controls
let update = null

// Watch for diagram data changes to update table data
watch(diagramData, (newData) => {
  if (newData) {
    nextTick(() => {
      filteredTableData.value = tableData.value
      filterTableData() // Apply current filters when data changes
      console.log('Diagram data changed, updated and filtered table data:', filteredTableData.value)
    })
  }
}, { deep: true })

// Watch for view changes
watch(currentView, async (newView) => {
  if (newView === 'diagram' && diagramData.value) {
    await nextTick()
    setTimeout(() => {
      renderCollapsibleTree()
    }, 100)
  } else if (newView === 'table' && diagramData.value) {
    // Ensure table data is updated when switching to table view
    await nextTick()
    filteredTableData.value = tableData.value
    filterTableData() // Apply current filters
    console.log('Switched to table view, updated and filtered data:', filteredTableData.value)
  }
})

// Watch for changes in selectedIdeasCount to update table display
watch(selectedIdeasCount, (newCount) => {
  // Update the current topical map's ideas count in real-time
  if (selectedTopicalMap.value) {
    const mapIndex = topicalMaps.value.findIndex(m => m.id === selectedTopicalMap.value.id)
    if (mapIndex !== -1) {
      topicalMaps.value[mapIndex].ideas_count = newCount
      
      // Update filtered data as well
      const filteredIndex = filteredTopicalMaps.value.findIndex(m => m.id === selectedTopicalMap.value.id)
      if (filteredIndex !== -1) {
        filteredTopicalMaps.value[filteredIndex].ideas_count = newCount
      }
      
      // Force table refresh to show updated count
      nextTick(() => {
        tableKey.value++
      })
    }
  }
})

// Watch for searchKeyword changes to automatically filter
watch(searchKeyword, () => {
  if (currentView.value === 'table') {
    filterTableData()
  }
})

// Watch for selectedCategory changes to automatically filter
watch(selectedCategory, () => {
  if (currentView.value === 'table') {
    filterTableData()
  }
})

onMounted(async () => {
  await loadTopicalMaps()
  setupGlobalFunctions()
  document.addEventListener('click', handleClickOutside)
  
  // Load D3.js locally
  if (typeof d3 === 'undefined') {
    const script = document.createElement('script')
    script.src = '/d3.v7.min.js'
    script.onload = () => {
      console.log('D3.js loaded successfully from local file')
      if (diagramData.value && currentView.value === 'diagram') {
        setTimeout(() => {
          renderCollapsibleTree()
        }, 100)
      }
    }
    script.onerror = () => {
      console.error('Failed to load local D3.js file')
      showNotification('Failed to load visualization library', 'error')
    }
    document.head.appendChild(script)
  }
})

onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside)
})




</script>

<style scoped>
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

/* Table row transition */
tbody tr {
  transition: background-color 0.15s ease;
}

/* DataTables (Table View) dark theme to match OnpageAudit.vue */
:deep(.dataTables_wrapper) {
  background: #131327;
}

:deep(table.dataTable) {
  border-color: #2E2F40 !important;
}

:deep(table.dataTable thead th) {
  background: #18182C !important;
  color: #A0A3B1 !important;
  border-bottom-color: #2E2F40 !important;
  text-transform: uppercase;
  font-weight: 700;
  letter-spacing: 0.03em;
}

:deep(table.dataTable tbody tr) {
  background: #131327 !important;
}

:deep(table.dataTable tbody td) {
  color: #FFFFFF !important;
  border-top-color: #0f0f1d !important; /* subtle divider like OnpageAudit */
}

:deep(table.dataTable tbody tr:hover) {
  background: #2A2A3C !important;
}

/* DataTables pagination -> styled similar to OnpageAudit */
:deep(.dataTables_wrapper .dataTables_paginate) {
  padding: 8px 8px 14px 8px;
}

:deep(.dataTables_wrapper .dataTables_paginate .paginate_button) {
  color: #A3A4A4 !important;
  border: 0 !important;
  background: transparent !important;
  border-radius: 6px !important;
  padding: 4px 8px !important;
  margin: 0 2px !important;
}

:deep(.dataTables_wrapper .dataTables_paginate .paginate_button:hover) {
  color: #FFFFFF !important;
  background: #2A2A3C !important;
}

:deep(.dataTables_wrapper .dataTables_paginate .paginate_button.current) {
  color: #FFFFFF !important;
  background: #2B82F7 !important;
}

:deep(.dataTables_wrapper .dataTables_paginate .paginate_button.current:hover),
:deep(.dataTables_wrapper .dataTables_paginate .paginate_button.current:focus) {
  color: #FFFFFF !important;
  background: #2B82F7 !important;
}

:deep(.dataTables_wrapper .dataTables_paginate .paginate_button.disabled),
:deep(.dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover) {
  color: #6b7280 !important;
  background: transparent !important;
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

/* Fix for black space issue */
.flex-grow {
  flex-grow: 1;
  min-height: auto;
}

/* Responsive adjustments */
@media (max-width: 1024px) {
  /* Tablet specific adjustments */
  .container {
    padding-left: 1rem;
    padding-right: 1rem;
  }
  
  /* Table adjustments for tablets */
  table {
    font-size: 0.875rem;
  }
  
  /* Modal adjustments */
  .modal-dialog {
    margin: 0.5rem;
  }
}

@media (max-width: 768px) {
  /* Mobile specific adjustments */
  .container {
    padding-left: 0.75rem;
    padding-right: 0.75rem;
  }
  
  /* Force horizontal scroll for tables */
  .overflow-x-auto {
    -webkit-overflow-scrolling: touch;
  }
  
  /* Adjust diagram container */
  #topical-map-tree {
    min-height: 400px;
  }
  
  /* Stack buttons vertically on small screens */
  .flex-col-mobile {
    flex-direction: column;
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
</style>
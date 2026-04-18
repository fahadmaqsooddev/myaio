<template>
  <div>
    <!-- Top Row - All Page Changes and Total Issue Changes -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-5">
      <!-- All Page Changes Chart -->
      <div class="rounded-lg overflow-hidden" :style="{ background: colors.cardBackground }">
        <!-- Header -->
        <div class="flex items-center justify-between p-5 w-full">
          <div class="text-white font-medium">All Page Changes</div>
          <div class="flex">
            <div 
              @click="openDrawer('pageChanges')"
              class="text-blue-400 cursor-pointer hover:text-blue-300 transition-colors"
            >
              View details
            </div>
          </div>
        </div>

        <!-- Chart Container -->
        <div class="relative px-5 ">
          <div class="relative">
            <div 
              ref="pageChangesContainer"
              class="relative w-full h-60 cursor-default"
              style="user-select: none; -webkit-tap-highlight-color: rgba(0, 0, 0, 0);"
            >
            </div>
          </div>
        </div>
      </div>

      <!-- Total Issue Changes Chart -->
      <div class="rounded-lg overflow-hidden" :style="{ background: colors.cardBackground }">
        <!-- Header -->
        <div class="flex items-center justify-between p-5 pb-0 w-full">
          <div class="text-white font-medium">Total Issue Changes</div>
          <div class="flex">
            <div 
              @click="openDrawer('issueChanges')"
              class="text-blue-400 cursor-pointer hover:text-blue-300 transition-colors"
            >
              View details
            </div>
          </div>
        </div>

        <!-- Chart Container -->
        <div class="relative px-5 pt-4">
          <div class="relative">
            <div 
              ref="issueChangesContainer"
              class="relative w-full h-60 cursor-default"
              style="user-select: none; -webkit-tap-highlight-color: rgba(0, 0, 0, 0);"
            >
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom Row - Page Types, Indexability & CRUX -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
      <!-- All Page Types Chart -->
      <div class="rounded-lg overflow-hidden" :style="{ background: colors.cardBackground }">
        <div class="p-5">
          <!-- Chart Name -->
          <div class="text-white font-medium mb-4">All Page Types</div>
          
          <!-- Chart and Legend Container -->
          <div class="flex items-center">
            <!-- Chart Container -->
            <div class="flex-1" style="margin-left: -20px;">
              <div 
                ref="pageTypesContainer"
                class="w-full cursor-default"
                style="height: 280px; user-select: none; -webkit-tap-highlight-color: rgba(0, 0, 0, 0);"
              >
              </div>
            </div>
            
            <!-- Legend -->
            <div class="ml-4 space-y-3">
              <div 
                v-for="(item, index) in pageTypesData" 
                :key="index"
                class="flex items-center text-sm"
              >
                <div class="w-3 h-3 rounded-full mr-3" :style="{ backgroundColor: item.color }"></div>
                <span class="text-white" :class="{ 'text-xs': item.name.includes('Forbidden') }">{{ item.name }}</span>
                <span class="text-white ml-auto font-medium">{{ item.value }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Site Indexability Chart -->
      <div class="rounded-lg overflow-hidden" :style="{ background: colors.cardBackground }">
        <div class="p-5">
          <!-- Chart Name -->
          <div class="text-white font-medium mb-4">Site Indexability</div>
          
          <!-- Chart and Legend Container -->
          <div class="flex items-center">
            <!-- Chart Container -->
            <div class="flex-1" style="margin-left: -20px;">
              <div 
                ref="indexabilityContainer"
                class="w-full cursor-default"
                style="height: 280px; user-select: none; -webkit-tap-highlight-color: rgba(0, 0, 0, 0);"
              >
              </div>
            </div>
            
            <!-- Legend -->
            <div class="ml-4 space-y-4">
              <div 
                v-for="(item, index) in indexabilityData" 
                :key="index"
                class="flex items-center text-sm"
              >
                <div class="w-3 h-3 rounded-full mr-3" :style="{ backgroundColor: item.color }"></div>
                <span class="text-white">{{ item.name }}</span>
                <span class="text-white ml-auto font-medium">{{ item.value }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Chrome User Experience Report -->
      <div class="rounded-lg overflow-hidden flex flex-col" :style="{ background: colors.cardBackground, height: 'fit-content', padding: '20px' }">
        <div class="text-white font-medium mb-4">Chrome User Experience Report</div>
        <div class="flex-1 flex items-center justify-center">
          <div class="text-center">
            <span class="text-gray-400 italic text-sm">
              No CRUX data from Google at this time due to insufficient traffic
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Page Changes Detail Drawer -->
    <Teleport to="body">
      <div 
        v-if="drawerStates.pageChanges.isOpen" 
        class="fixed inset-0 z-50"
        @click="closeDrawer('pageChanges')"
      >
        <!-- Mask -->
        <div class="absolute inset-0 bg-black bg-opacity-45"></div>
        
        <!-- Drawer Content -->
        <div 
          class="absolute right-0 top-0 h-full bg-white shadow-xl transform transition-transform duration-300 ease-in-out translate-x-0"
          style="width: 80vw;"
          @click.stop
        >
          <!-- Drawer Header -->
          <div class="flex items-center justify-end p-4 border-b border-gray-200">
            <button 
              @click="closeDrawer('pageChanges')"
              class="p-2 hover:bg-gray-100 rounded-md transition-colors"
              aria-label="Close"
            >
              <svg 
                fill-rule="evenodd" 
                viewBox="64 64 896 896" 
                width="1em" 
                height="1em" 
                fill="currentColor" 
                class="w-4 h-4"
              >
                <path d="M799.86 166.31c.02 0 .04.02.08.06l57.69 57.7c.04.03.05.05.06.08a.12.12 0 010 .06c0 .03-.02.05-.06.09L569.93 512l287.7 287.7c.04.04.05.06.06.09a.12.12 0 010 .07c0 .02-.02.04-.06.08l-57.7 57.69c-.03.04-.05.05-.07.06a.12.12 0 01-.07 0c-.03 0-.05-.02-.09-.06L512 569.93l-287.7 287.7c-.04.04-.06.05-.09.06a.12.12 0 01-.07 0c-.02 0-.04-.02-.08-.06l-57.69-57.7c-.04-.03-.05-.05-.06-.07a.12.12 0 010-.07c0-.03.02-.05.06-.09L454.07 512l-287.7-287.7c-.04-.04-.05-.06-.06-.09a.12.12 0 010-.07c0-.02.02-.04.06-.08l57.7-57.69c.03-.04.05-.05.07-.06a.12.12 0 01.07 0c.03 0 .05.02.09.06L512 454.07l287.7-287.7c.04-.04.06-.05.09-.06a.12.12 0 01.07 0z"></path>
              </svg>
            </button>
          </div>

          <!-- Drawer Body -->
          <div class="h-full overflow-y-auto pb-16">
            <!-- Header Section -->
            <div class="p-6">
              <h2 class="text-xl font-medium text-gray-900 mb-2">All Page Changes</h2>
              <p class="text-gray-500">May 25, 2025 - Jun 25, 2025</p>
            </div>

            <!-- Summary Cards Section -->
            <div class="px-6 mb-6">
              <div class="bg-white p-5 rounded-md border border-gray-200">
                <div class="flex items-center justify-between">
                  <!-- Added Card -->
                  <div class="flex flex-col items-center">
                    <div class="flex items-center mb-2">
                      <span class="w-2 h-2 rounded-full mr-2" style="background: rgb(31, 172, 71);"></span>
                      <span class="text-sm text-gray-600">Added</span>
                    </div>
                    <span class="text-2xl font-medium text-gray-900">{{ drawerData.pageChanges.summary.added }}</span>
                  </div>

                  <!-- Divider -->
                  <div class="w-px h-12 bg-gray-200 mx-4"></div>

                  <!-- Changed Card -->
                  <div class="flex flex-col items-center">
                    <div class="flex items-center mb-2">
                      <span class="w-2 h-2 rounded-full mr-2" style="background: rgb(241, 170, 62);"></span>
                      <span class="text-sm text-gray-600">Changed</span>
                    </div>
                    <span class="text-2xl font-medium text-gray-900">{{ drawerData.pageChanges.summary.changed }}</span>
                  </div>

                  <!-- Divider -->
                  <div class="w-px h-12 bg-gray-200 mx-4"></div>

                  <!-- Redirected Card -->
                  <div class="flex flex-col items-center">
                    <div class="flex items-center mb-2">
                      <span class="w-2 h-2 rounded-full mr-2" style="background: rgb(45, 108, 202);"></span>
                      <span class="text-sm text-gray-600">Redirected</span>
                    </div>
                    <span class="text-2xl font-medium text-gray-900">{{ drawerData.pageChanges.summary.redirected }}</span>
                  </div>

                  <!-- Divider -->
                  <div class="w-px h-12 bg-gray-200 mx-4"></div>

                  <!-- Removed Card -->
                  <div class="flex flex-col items-center">
                    <div class="flex items-center mb-2">
                      <span class="w-2 h-2 rounded-full mr-2" style="background: rgb(244, 67, 67);"></span>
                      <span class="text-sm text-gray-600">Removed</span>
                    </div>
                    <span class="text-2xl font-medium text-gray-900">{{ drawerData.pageChanges.summary.removed }}</span>
                  </div>
                </div>

                <!-- Chart Container -->
                <div class="mt-6">
                  <div 
                    ref="pageChangesDrawerChart"
                    class="w-full cursor-pointer"
                    style="height: 200px; user-select: none; -webkit-tap-highlight-color: rgba(0, 0, 0, 0);"
                  >
                  </div>
                </div>
              </div>
            </div>

            <!-- Data Table Section -->
            <div class="px-6">
              <div class="bg-white rounded-md border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                  <table class="w-full">
                    <!-- Table Header -->
                    <thead class="bg-gray-50">
                      <tr>
                        <th 
                          class="px-4 py-3 text-left font-bold text-gray-900 cursor-pointer sticky left-0 bg-gray-50"
                          @click="sortTable('pageChanges', 'date')"
                        >
                          <div class="flex items-center">
                            <span class="text-base ml-2">Date</span>
                            <div class="flex flex-col ml-1">
                              <svg viewBox="0 0 1024 1024" width="0.8em" height="0.8em" fill="currentColor" class="text-gray-400">
                                <path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path>
                              </svg>
                              <svg viewBox="0 0 1024 1024" width="0.8em" height="0.8em" fill="currentColor" class="text-gray-400 -mt-1">
                                <path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path>
                              </svg>
                            </div>
                          </div>
                        </th>
                        <th class="px-4 py-3 text-center font-bold text-gray-900 cursor-pointer" @click="sortTable('pageChanges', 'added')">
                          <span class="text-base ml-2">Added</span>
                        </th>
                        <th class="px-4 py-3 text-center font-bold text-gray-900 cursor-pointer" @click="sortTable('pageChanges', 'changed')">
                          <span class="text-base ml-2">Changed</span>
                        </th>
                        <th class="px-4 py-3 text-center font-bold text-gray-900 cursor-pointer" @click="sortTable('pageChanges', 'redirected')">
                          <span class="text-base ml-2">Redirected</span>
                        </th>
                        <th class="px-4 py-3 text-center font-bold text-gray-900 cursor-pointer" @click="sortTable('pageChanges', 'removed')">
                          <span class="text-base ml-2">Removed</span>
                        </th>
                      </tr>
                    </thead>

                    <!-- Table Body -->
                    <tbody>
                      <tr 
                        v-for="(row, index) in getSortedTableData('pageChanges')" 
                        :key="index"
                        class="border-t border-gray-200 hover:bg-gray-50"
                      >
                        <td class="px-4 py-3 text-left sticky left-0 bg-white">{{ row.date }}</td>
                        <td class="px-4 py-3 text-center">{{ row.added }}</td>
                        <td class="px-4 py-3 text-center">{{ row.changed }}</td>
                        <td class="px-4 py-3 text-center">{{ row.redirected }}</td>
                        <td class="px-4 py-3 text-center">{{ row.removed }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <!-- Pagination -->
                <div class="flex justify-end items-center p-4 border-t border-gray-200">
                  <div class="flex items-center space-x-2">
                    <button 
                      class="px-2 py-1 border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                      :disabled="drawerStates.pageChanges.currentPage === 1"
                      @click="drawerStates.pageChanges.currentPage--"
                    >
                      <svg viewBox="64 64 896 896" width="1em" height="1em" fill="currentColor">
                        <path d="M724 218.3V141c0-6.7-7.7-10.4-12.9-6.3L260.3 486.8a31.86 31.86 0 000 50.3l450.8 352.1c5.3 4.1 12.9.4 12.9-6.3v-77.3c0-4.9-2.3-9.6-6.1-12.6l-360-281 360-281.1c3.8-3 6.1-7.7 6.1-12.6z"></path>
                      </svg>
                    </button>
                    <span class="px-3 py-1 bg-blue-500 text-white rounded">{{ drawerStates.pageChanges.currentPage }}</span>
                    <button 
                      class="px-2 py-1 border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                      :disabled="drawerStates.pageChanges.currentPage === Math.ceil(drawerData.pageChanges.table.length / 10)"
                      @click="drawerStates.pageChanges.currentPage++"
                    >
                      <svg viewBox="64 64 896 896" width="1em" height="1em" fill="currentColor">
                        <path d="M765.7 486.8L314.9 134.7A7.97 7.97 0 00302 141v77.3c0 4.9 2.3 9.6 6.1 12.6l360 281.1-360 281.1c-3.9 3-6.1 7.7-6.1 12.6V883c0 6.7 7.7 10.4 12.9 6.3l450.8-352.1a31.96 31.96 0 000-50.4z"></path>
                      </svg>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Issue Changes Detail Drawer -->
    <Teleport to="body">
      <div 
        v-if="drawerStates.issueChanges.isOpen" 
        class="fixed inset-0 z-50"
        @click="closeDrawer('issueChanges')"
      >
        <!-- Mask -->
        <div class="absolute inset-0 bg-black bg-opacity-45"></div>
        
        <!-- Drawer Content -->
        <div 
          class="absolute right-0 top-0 h-full bg-white shadow-xl transform transition-transform duration-300 ease-in-out translate-x-0"
          style="width: 80vw;"
          @click.stop
        >
          <!-- Drawer Header -->
          <div class="flex items-center justify-end p-4 border-b border-gray-200">
            <button 
              @click="closeDrawer('issueChanges')"
              class="p-2 hover:bg-gray-100 rounded-md transition-colors"
              aria-label="Close"
            >
              <svg 
                fill-rule="evenodd" 
                viewBox="64 64 896 896" 
                width="1em" 
                height="1em" 
                fill="currentColor" 
                class="w-4 h-4"
              >
                <path d="M799.86 166.31c.02 0 .04.02.08.06l57.69 57.7c.04.03.05.05.06.08a.12.12 0 010 .06c0 .03-.02.05-.06.09L569.93 512l287.7 287.7c.04.04.05.06.06.09a.12.12 0 010 .07c0 .02-.02.04-.06.08l-57.7 57.69c-.03.04-.05.05-.07.06a.12.12 0 01-.07 0c-.03 0-.05-.02-.09-.06L512 569.93l-287.7 287.7c-.04.04-.06.05-.09.06a.12.12 0 01-.07 0c-.02 0-.04-.02-.08-.06l-57.69-57.7c-.04-.03-.05-.05-.06-.07a.12.12 0 010-.07c0-.03.02-.05.06-.09L454.07 512l-287.7-287.7c-.04-.04-.05-.06-.06-.09a.12.12 0 010-.07c0-.02.02-.04.06-.08l57.7-57.69c.03-.04.05-.05.07-.06a.12.12 0 01.07 0c.03 0 .05.02.09.06L512 454.07l287.7-287.7c.04-.04.06-.05.09-.06a.12.12 0 01.07 0z"></path>
              </svg>
            </button>
          </div>

          <!-- Drawer Body -->
          <div class="h-full overflow-y-auto pb-16">
            <!-- Header Section -->
            <div class="p-6">
              <h2 class="text-xl font-medium text-gray-900 mb-2">Total Issue Changes</h2>
              <p class="text-gray-500">May 25, 2025 - Jun 25, 2025</p>
            </div>

            <!-- Summary Cards Section -->
            <div class="px-6 mb-6">
              <div class="bg-white p-5 rounded-md border border-gray-200">
                <div class="flex items-center justify-center">
                  <!-- Resolved Card -->
                  <div class="flex flex-col items-center">
                    <div class="flex items-center mb-2">
                      <span class="w-2 h-2 rounded-full mr-2" style="background: rgb(31, 172, 71);"></span>
                      <span class="text-sm text-gray-600">Resolved</span>
                    </div>
                    <span class="text-2xl font-medium text-gray-900">{{ drawerData.issueChanges.summary.resolved }}</span>
                  </div>

                  <!-- Divider -->
                  <div class="w-px h-12 bg-gray-200 mx-8"></div>

                  <!-- Opened Card -->
                  <div class="flex flex-col items-center">
                    <div class="flex items-center mb-2">
                      <span class="w-2 h-2 rounded-full mr-2" style="background: rgb(244, 67, 67);"></span>
                      <span class="text-sm text-gray-600">Opened</span>
                    </div>
                    <span class="text-2xl font-medium text-gray-900">{{ drawerData.issueChanges.summary.opened }}</span>
                  </div>
                </div>

                <!-- Chart Container -->
                <div class="mt-6">
                  <div 
                    ref="issueChangesDrawerChart"
                    class="w-full cursor-pointer"
                    style="height: 200px; user-select: none; -webkit-tap-highlight-color: rgba(0, 0, 0, 0);"
                  >
                  </div>
                </div>
              </div>
            </div>

            <!-- Data Table Section -->
            <div class="px-6">
              <div class="bg-white rounded-md border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                  <table class="w-full">
                    <!-- Table Header -->
                    <thead class="bg-gray-50">
                      <tr>
                        <th 
                          class="px-4 py-3 text-left font-bold text-gray-900 cursor-pointer sticky left-0 bg-gray-50"
                          @click="sortTable('issueChanges', 'date')"
                        >
                          <div class="flex items-center">
                            <span class="text-base ml-2">Date</span>
                            <div class="flex flex-col ml-1">
                              <svg viewBox="0 0 1024 1024" width="0.8em" height="0.8em" fill="currentColor" class="text-gray-400">
                                <path d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z"></path>
                              </svg>
                              <svg viewBox="0 0 1024 1024" width="0.8em" height="0.8em" fill="currentColor" class="text-gray-400 -mt-1">
                                <path d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z"></path>
                              </svg>
                            </div>
                          </div>
                        </th>
                        <th class="px-4 py-3 text-center font-bold text-gray-900 cursor-pointer" @click="sortTable('issueChanges', 'resolved')">
                          <span class="text-base ml-2">Resolved</span>
                        </th>
                        <th class="px-4 py-3 text-center font-bold text-gray-900 cursor-pointer" @click="sortTable('issueChanges', 'opened')">
                          <span class="text-base ml-2">Opened</span>
                        </th>
                      </tr>
                    </thead>

                    <!-- Table Body -->
                    <tbody>
                      <tr 
                        v-for="(row, index) in getSortedTableData('issueChanges')" 
                        :key="index"
                        class="border-t border-gray-200 hover:bg-gray-50"
                      >
                        <td class="px-4 py-3 text-left sticky left-0 bg-white">{{ row.date }}</td>
                        <td class="px-4 py-3 text-center">{{ row.resolved }}</td>
                        <td class="px-4 py-3 text-center">{{ row.opened }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <!-- Pagination -->
                <div class="flex justify-end items-center p-4 border-t border-gray-200">
                  <div class="flex items-center space-x-2">
                    <button 
                      class="px-2 py-1 border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                      :disabled="drawerStates.issueChanges.currentPage === 1"
                      @click="drawerStates.issueChanges.currentPage--"
                    >
                      <svg viewBox="64 64 896 896" width="1em" height="1em" fill="currentColor">
                        <path d="M724 218.3V141c0-6.7-7.7-10.4-12.9-6.3L260.3 486.8a31.86 31.86 0 000 50.3l450.8 352.1c5.3 4.1 12.9.4 12.9-6.3v-77.3c0-4.9-2.3-9.6-6.1-12.6l-360-281 360-281.1c3.8-3 6.1-7.7 6.1-12.6z"></path>
                      </svg>
                    </button>
                    <span class="px-3 py-1 bg-blue-500 text-white rounded">{{ drawerStates.issueChanges.currentPage }}</span>
                    <button 
                      class="px-2 py-1 border border-gray-300 rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                      :disabled="drawerStates.issueChanges.currentPage === Math.ceil(drawerData.issueChanges.table.length / 10)"
                      @click="drawerStates.issueChanges.currentPage++"
                    >
                      <svg viewBox="64 64 896 896" width="1em" height="1em" fill="currentColor">
                        <path d="M765.7 486.8L314.9 134.7A7.97 7.97 0 00302 141v77.3c0 4.9 2.3 9.6 6.1 12.6l360 281.1-360 281.1c-3.9 3-6.1 7.7-6.1 12.6V883c0 6.7 7.7 10.4 12.9 6.3l450.8-352.1a31.96 31.96 0 000-50.4z"></path>
                      </svg>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, onUnmounted, nextTick, watch } from 'vue'
import * as echarts from 'echarts'

// =============================================
// REFS - Using simple, direct refs
// =============================================
const pageChangesContainer = ref(null)
const issueChangesContainer = ref(null)
const pageTypesContainer = ref(null)
const indexabilityContainer = ref(null)
const pageChangesDrawerChart = ref(null)
const issueChangesDrawerChart = ref(null)

// Chart instances
let pageChangesChart = null
let issueChangesChart = null
let pageTypesChart = null
let indexabilityChart = null
let pageChangesDrawerChartInstance = null
let issueChangesDrawerChartInstance = null

// =============================================
// COLOR CONFIGURATION
// =============================================
const colors = reactive({
  pageChanges: {
    added: '#4ade80',
    changed: '#fbbf24',
    redirected: '#3b82f6',
    removed: '#ef4444'
  },
  issueChanges: {
    resolved: '#4ade80',
    opened: '#ef4444'
  },
  pageTypes: {
    success: '#4ade80',
    redirect: '#3b82f6',
    missing: '#ef4444',
    forbidden: '#9ca3af',
    serverError: '#dc2626'
  },
  indexability: {
    indexable: '#4ade80',
    notIndexable: '#ef4444',
    notStandard: '#3b82f6'
  },
  background: '#2a2a2a',
  gridLines: '#404040',
  axisLabels: '#999999',
  legendText: '#ffffff',
  cardBackground: 'rgb(40, 43, 47)'
})

// =============================================
// DATA
// =============================================
const chartData = reactive({
  pageChanges: {
    categories: ['26 May', '03 Jun', '10 Jun', '17 Jun', '23 Jun', '24 Jun', '26 Jun'],
    added: [0, 0, 0, 12, 0, 0, 0],
    changed: [28, 28, 20, 0, 25, 5, 0],
    redirected: [0, 0, 0, 0, 0, 0, 0],
    removed: [0, 0, 0, 0, 0, 0, 0]
  },
  issueChanges: {
    categories: ['26 May', '03 Jun', '10 Jun', '17 Jun', '23 Jun', '24 Jun', '26 Jun'],
    resolved: [0, 30, 0, 0, 0, 0, 15],
    opened: [40, 0, 25, 165, 85, 0, 0]
  }
})

const pageTypesData = reactive([
  { name: 'Success (2xx)', value: 6, color: colors.pageTypes.success },
  { name: 'Redirect (3xx)', value: 0, color: colors.pageTypes.redirect },
  { name: 'Missing (4xx)', value: 0, color: colors.pageTypes.missing },
  { name: 'Forbidden/Blocked (403, 429)', value: 0, color: colors.pageTypes.forbidden },
  { name: 'Server Error (5xx)', value: 0, color: colors.pageTypes.serverError }
])

const indexabilityData = reactive([
  { name: 'Indexable', value: 0, color: colors.indexability.indexable },
  { name: 'Not Indexable', value: 32, color: colors.indexability.notIndexable },
  { name: 'Not Standard', value: 0, color: colors.indexability.notStandard }
])

// =============================================
// DRAWER STATE & DATA
// =============================================
const drawerStates = reactive({
  pageChanges: {
    isOpen: false,
    currentPage: 1,
    sortField: '',
    sortDirection: 'asc'
  },
  issueChanges: {
    isOpen: false,
    currentPage: 1,
    sortField: '',
    sortDirection: 'asc'
  }
})

const drawerData = reactive({
  pageChanges: {
    summary: { added: 12, changed: 137, redirected: 0, removed: 0 },
    table: [
      { date: 'May 26, 2025', added: 0, changed: 28, redirected: 0, removed: 0 },
      { date: 'Jun 03, 2025', added: 0, changed: 28, redirected: 0, removed: 0 },
      { date: 'Jun 10, 2025', added: 0, changed: 20, redirected: 0, removed: 0 },
      { date: 'Jun 17, 2025', added: 12, changed: 31, redirected: 0, removed: 0 },
      { date: 'Jun 23, 2025', added: 0, changed: 25, redirected: 0, removed: 0 },
      { date: 'Jun 24, 2025', added: 0, changed: 5, redirected: 0, removed: 0 }
    ]
  },
  issueChanges: {
    summary: { resolved: 45, opened: 315 },
    table: [
      { date: 'May 26, 2025', resolved: 0, opened: 40 },
      { date: 'Jun 03, 2025', resolved: 30, opened: 0 },
      { date: 'Jun 10, 2025', resolved: 0, opened: 25 },
      { date: 'Jun 17, 2025', resolved: 0, opened: 165 },
      { date: 'Jun 23, 2025', resolved: 0, opened: 85 },
      { date: 'Jun 24, 2025', resolved: 0, opened: 0 },
      { date: 'Jun 26, 2025', resolved: 15, opened: 0 }
    ]
  }
})

// =============================================
// CHART OPTIONS - Using computed for reactivity
// =============================================
const pageChangesOptions = computed(() => ({
  backgroundColor: 'transparent',
  tooltip: {
    trigger: 'axis',
    backgroundColor: colors.background,
    borderColor: colors.background,
    borderWidth: 1,
    borderRadius: 4,
    textStyle: {
      color: colors.legendText,
      fontSize: 12
    },
    padding: 8,
    axisPointer: {
      type: 'shadow'
    }
  },
  legend: {
    data: ['Added', 'Changed', 'Redirected', 'Removed'],
    bottom: 20,
    textStyle: {
      color: colors.legendText,
      fontSize: 12
    },
    itemWidth: 12,
    itemHeight: 12,
    icon: 'circle'
  },
  grid: {
    left: '8%',
    right: '5%',
    bottom: '35%',
    top: '8%',
    containLabel: false
  },
  xAxis: {
    type: 'category',
    data: chartData.pageChanges.categories,
    axisLine: { show: false },
    axisTick: { show: false },
    axisLabel: {
      color: colors.axisLabels,
      fontSize: 11,
      margin: 12
    },
    splitLine: { show: false }
  },
  yAxis: {
    type: 'value',
    max: Math.max(...chartData.pageChanges.added, ...chartData.pageChanges.changed, ...chartData.pageChanges.redirected, ...chartData.pageChanges.removed) + 10,
    interval: 5,
    splitLine: {
      lineStyle: {
        color: colors.gridLines,
        width: 1,
        type: 'solid'
      }
    },
    axisLine: { show: false },
    axisTick: { show: false },
    axisLabel: {
      color: colors.axisLabels,
      fontSize: 11
    }
  },
  series: [
    {
      name: 'Added',
      type: 'bar',
      stack: 'total',
      data: chartData.pageChanges.added,
      itemStyle: { color: colors.pageChanges.added },
      barWidth: '60%'
    },
    {
      name: 'Changed',
      type: 'bar',
      stack: 'total',
      data: chartData.pageChanges.changed,
      itemStyle: { color: colors.pageChanges.changed }
    },
    {
      name: 'Redirected',
      type: 'bar',
      stack: 'total',
      data: chartData.pageChanges.redirected,
      itemStyle: { color: colors.pageChanges.redirected }
    },
    {
      name: 'Removed',
      type: 'bar',
      stack: 'total',
      data: chartData.pageChanges.removed,
      itemStyle: { color: colors.pageChanges.removed }
    }
  ]
}))

const issueChangesOptions = computed(() => ({
  backgroundColor: 'transparent',
  tooltip: {
    trigger: 'axis',
    backgroundColor: colors.background,
    borderColor: colors.background,
    borderWidth: 1,
    borderRadius: 4,
    textStyle: {
      color: colors.legendText,
      fontSize: 12
    },
    padding: 8,
    axisPointer: {
      type: 'shadow'
    }
  },
  legend: {
    data: ['Resolved', 'Opened'],
    bottom: 20,
    textStyle: {
      color: colors.legendText,
      fontSize: 12
    },
    itemWidth: 12,
    itemHeight: 12,
    icon: 'circle'
  },
  grid: {
    left: '8%',
    right: '5%',
    bottom: '35%',
    top: '8%',
    containLabel: false
  },
  xAxis: {
    type: 'category',
    data: chartData.issueChanges.categories,
    axisLine: { show: false },
    axisTick: { show: false },
    axisLabel: {
      color: colors.axisLabels,
      fontSize: 11,
      margin: 12
    },
    splitLine: { show: false }
  },
  yAxis: {
    type: 'value',
    max: Math.max(...chartData.issueChanges.resolved, ...chartData.issueChanges.opened) + 20,
    interval: 30,
    splitLine: {
      lineStyle: {
        color: colors.gridLines,
        width: 1,
        type: 'solid'
      }
    },
    axisLine: { show: false },
    axisTick: { show: false },
    axisLabel: {
      color: colors.axisLabels,
      fontSize: 11
    }
  },
  series: [
    {
      name: 'Resolved',
      type: 'bar',
      stack: 'total',
      data: chartData.issueChanges.resolved,
      itemStyle: { color: colors.issueChanges.resolved },
      barWidth: '60%'
    },
    {
      name: 'Opened',
      type: 'bar',
      stack: 'total',
      data: chartData.issueChanges.opened,
      itemStyle: { color: colors.issueChanges.opened }
    }
  ]
}))

const pageTypesOptions = computed(() => ({
  backgroundColor: 'transparent',
  tooltip: {
    trigger: 'item',
    backgroundColor: colors.background,
    borderColor: colors.background,
    textStyle: { color: colors.legendText }
  },
  series: [{
    type: 'pie',
    radius: ['60%', '90%'],
    center: ['50%', '50%'],
    data: pageTypesData.filter(item => item.value > 0),
    itemStyle: {
      borderRadius: 0,
      borderColor: 'transparent',
      borderWidth: 0
    },
    label: { show: false },
    labelLine: { show: false },
    emphasis: {
      itemStyle: {
        shadowBlur: 10,
        shadowOffsetX: 0,
        shadowColor: 'rgba(0, 0, 0, 0.5)'
      }
    }
  }]
}))

const indexabilityOptions = computed(() => ({
  backgroundColor: 'transparent',
  tooltip: {
    trigger: 'item',
    backgroundColor: colors.background,
    borderColor: colors.background,
    textStyle: { color: colors.legendText }
  },
  series: [{
    type: 'pie',
    radius: ['60%', '90%'],
    center: ['50%', '50%'],
    data: indexabilityData.filter(item => item.value > 0),
    itemStyle: {
      borderRadius: 0,
      borderColor: 'transparent',
      borderWidth: 0
    },
    label: { show: false },
    labelLine: { show: false },
    emphasis: {
      itemStyle: {
        shadowBlur: 10,
        shadowOffsetX: 0,
        shadowColor: 'rgba(0, 0, 0, 0.5)'
      }
    }
  }]
}))

// =============================================
// METHODS
// =============================================

// Drawer control methods (simplified)
const openDrawer = (type) => {
  drawerStates[type].isOpen = true
}

const closeDrawer = (type) => {
  drawerStates[type].isOpen = false
}

// Table sorting method (simplified)
const sortTable = (drawerType, field) => {
  const state = drawerStates[drawerType]
  if (state.sortField === field) {
    state.sortDirection = state.sortDirection === 'asc' ? 'desc' : 'asc'
  } else {
    state.sortField = field
    state.sortDirection = 'asc'
  }
}

// Get sorted table data (simplified)
const getSortedTableData = (drawerType) => {
  const data = drawerData[drawerType].table
  const state = drawerStates[drawerType]
  
  if (!state.sortField) return data
  
  return [...data].sort((a, b) => {
    let aVal = a[state.sortField]
    let bVal = b[state.sortField]
    
    if (state.sortField === 'date') {
      aVal = new Date(aVal)
      bVal = new Date(bVal)
    }
    
    if (state.sortDirection === 'asc') {
      return aVal > bVal ? 1 : -1
    } else {
      return aVal < bVal ? 1 : -1
    }
  })
}

// Chart initialization
const initializeCharts = () => {
  console.log('Initializing charts...')
  
  if (pageChangesContainer.value) {
    console.log('Initializing pageChanges chart')
    pageChangesChart = echarts.init(pageChangesContainer.value)
    pageChangesChart.setOption(pageChangesOptions.value)
  }
  
  if (issueChangesContainer.value) {
    console.log('Initializing issueChanges chart')
    issueChangesChart = echarts.init(issueChangesContainer.value)
    issueChangesChart.setOption(issueChangesOptions.value)
  }

  if (pageTypesContainer.value) {
    console.log('Initializing pageTypes chart')
    pageTypesChart = echarts.init(pageTypesContainer.value)
    pageTypesChart.setOption(pageTypesOptions.value)
  }
  
  if (indexabilityContainer.value) {
    console.log('Initializing indexability chart')
    indexabilityChart = echarts.init(indexabilityContainer.value)
    indexabilityChart.setOption(indexabilityOptions.value)
  }
}

// Drawer chart initialization
const initDrawerChart = (type) => {
  const ref = type === 'pageChanges' ? pageChangesDrawerChart : issueChangesDrawerChart
  
  if (ref.value) {
    const options = {
      backgroundColor: 'transparent',
      tooltip: {
        trigger: 'axis',
        backgroundColor: '#ffffff',
        borderColor: '#ffffff',
        textStyle: { color: '#666666', fontSize: 14 },
        padding: 10,
        axisPointer: { type: 'shadow' }
      },
      legend: { show: false },
      grid: { left: '3%', right: '4%', bottom: '3%', top: '10%', containLabel: true },
      xAxis: {
        type: 'category',
        data: type === 'pageChanges' 
          ? ['May 26', 'Jun 03', 'Jun 10', 'Jun 17', 'Jun 23', 'Jun 24']
          : ['May 26', 'Jun 03', 'Jun 10', 'Jun 17', 'Jun 23', 'Jun 24', 'Jun 26'],
        axisLine: { show: false },
        axisTick: { show: false },
        axisLabel: { color: '#666666', fontSize: 12 }
      },
      yAxis: {
        type: 'value',
        splitLine: { lineStyle: { color: '#f0f0f0' } },
        axisLine: { show: false },
        axisTick: { show: false },
        axisLabel: { color: '#666666', fontSize: 12 }
      },
      series: type === 'pageChanges' ? [
        {
          name: 'Added',
          type: 'bar',
          stack: 'total',
          data: [0, 0, 0, 12, 0, 0],
          itemStyle: { color: '#1FAC47' }
        },
        {
          name: 'Changed',
          type: 'bar',
          stack: 'total',
          data: [28, 28, 20, 31, 25, 5],
          itemStyle: { color: '#F1AA3E' }
        }
      ] : [
        {
          name: 'Resolved',
          type: 'bar',
          stack: 'total',
          data: [0, 30, 0, 0, 0, 0, 15],
          itemStyle: { color: '#1FAC47' }
        },
        {
          name: 'Opened',
          type: 'bar',
          stack: 'total',
          data: [40, 0, 25, 165, 85, 0, 0],
          itemStyle: { color: '#F44343' }
        }
      ]
    }
    
    const chartInstance = echarts.init(ref.value)
    chartInstance.setOption(options)
    
    if (type === 'pageChanges') {
      pageChangesDrawerChartInstance = chartInstance
    } else {
      issueChangesDrawerChartInstance = chartInstance
    }
  }
}

// Handle window resize
const handleResize = () => {
  if (pageChangesChart) pageChangesChart.resize()
  if (issueChangesChart) issueChangesChart.resize()
  if (pageTypesChart) pageTypesChart.resize()
  if (indexabilityChart) indexabilityChart.resize()
  if (pageChangesDrawerChartInstance) pageChangesDrawerChartInstance.resize()
  if (issueChangesDrawerChartInstance) issueChangesDrawerChartInstance.resize()
}

// =============================================
// WATCHERS
// =============================================

// Watch for chart options changes
watch(pageChangesOptions, (newOptions) => {
  if (pageChangesChart) {
    pageChangesChart.setOption(newOptions)
  }
}, { deep: true })

watch(issueChangesOptions, (newOptions) => {
  if (issueChangesChart) {
    issueChangesChart.setOption(newOptions)
  }
}, { deep: true })

watch(pageTypesOptions, (newOptions) => {
  if (pageTypesChart) {
    pageTypesChart.setOption(newOptions)
  }
}, { deep: true })

watch(indexabilityOptions, (newOptions) => {
  if (indexabilityChart) {
    indexabilityChart.setOption(newOptions)
  }
}, { deep: true })

// Watch for drawer state changes
watch(() => drawerStates.pageChanges.isOpen, async (isOpen) => {
  if (isOpen) {
    await nextTick()
    setTimeout(() => {
      initDrawerChart('pageChanges')
    }, 300)
  } else {
    if (pageChangesDrawerChartInstance) {
      pageChangesDrawerChartInstance.dispose()
      pageChangesDrawerChartInstance = null
    }
  }
})

watch(() => drawerStates.issueChanges.isOpen, async (isOpen) => {
  if (isOpen) {
    await nextTick()
    setTimeout(() => {
      initDrawerChart('issueChanges')
    }, 300)
  } else {
    if (issueChangesDrawerChartInstance) {
      issueChangesDrawerChartInstance.dispose()
      issueChangesDrawerChartInstance = null
    }
  }
})

// =============================================
// LIFECYCLE
// =============================================
onMounted(async () => {
  console.log('Component mounted')
  await nextTick()
  
  // Add a small delay to ensure DOM is fully ready
  setTimeout(() => {
    initializeCharts()
  }, 100)
  
  window.addEventListener('resize', handleResize)
})

onUnmounted(() => {
  if (pageChangesChart) pageChangesChart.dispose()
  if (issueChangesChart) issueChangesChart.dispose()
  if (pageTypesChart) pageTypesChart.dispose()
  if (indexabilityChart) indexabilityChart.dispose()
  if (pageChangesDrawerChartInstance) pageChangesDrawerChartInstance.dispose()
  if (issueChangesDrawerChartInstance) issueChangesDrawerChartInstance.dispose()
  window.removeEventListener('resize', handleResize)
})

// =============================================
// EXPOSE API
// =============================================
defineExpose({
  updatePageChangesData: (newData) => Object.assign(chartData.pageChanges, newData),
  updateIssueChangesData: (newData) => Object.assign(chartData.issueChanges, newData),
  updatePageTypesData: (newData) => newData.forEach((item, i) => {
    if (pageTypesData[i]) pageTypesData[i].value = item.value
  }),
  updateIndexabilityData: (newData) => newData.forEach((item, i) => {
    if (indexabilityData[i]) indexabilityData[i].value = item.value
  }),
  updateColors: (newColors) => Object.assign(colors, newColors),
  fetchDashboardData: async () => {
    try {
      console.log('Dashboard data updated from API')
    } catch (error) {
      console.error('Error fetching dashboard data:', error)
    }
  },
  chartData,
  pageTypesData,
  indexabilityData,
  colors
})
</script>

<style scoped>
.overflow-y-auto::-webkit-scrollbar {
  width: 6px;
}

.overflow-y-auto::-webkit-scrollbar-track {
  background: #f1f1f1;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 3px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}
</style>
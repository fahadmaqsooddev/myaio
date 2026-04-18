<template>
  <div class="min-h-screen ">
    <!-- Header Section -->
    <div class=" text-white px-8 sm:px-6 lg:px-8 py-8 sm:py-12 max-w-2xl">
      <div class="">
        <h1 class="text-2xl sm:text-3xl font-bold mb-4">Questions & Answers</h1>
        <p class="text-blue-100 text-base sm:text-lg mb-6 sm:mb-8 max-w-2xl">
          AI create relevant questions and provide informative answers to help customers find the information they need.
        </p>
        
        <!-- Business Selection and Generate Button -->
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 sm:gap-6">
          <div class="flex flex-col min-w-0 flex-1">
            <label class="text-sm font-medium mb-2">Business</label>
            <button 
              @click="showBusinessModal"
              class="bg-white text-gray-900 rounded-lg px-4 py-3 flex items-center justify-between hover:bg-gray-50 transition-colors min-w-0"
            >
              <div class="flex items-center space-x-3 min-w-0">
                <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="currentColor" viewBox="0 0 384 512">
                  <path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/>
                </svg>
                <span class="font-medium truncate">{{ selectedBusinessText }}</span>
              </div>
              <svg class="w-4 h-4 text-gray-600 flex-shrink-0 ml-2" fill="currentColor" viewBox="0 0 320 512">
                <path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"/>
              </svg>
            </button>
          </div>

        
        </div>
      </div>
        <!-- Generate Q&As Button -->
          <div class="flex flex-col sm:justify-end mt-3 w-50">
            <button 
              @click="openBulkQAModal"
              class="bg-blue-700 hover:bg-blue-800 text-white px-4 sm:px-6 py-3 rounded-lg flex items-center justify-center space-x-2 transition-colors whitespace-nowrap"
            >
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 640 512">
                <path d="M208 352c114.9 0 208-78.8 208-176S322.9 0 208 0S0 78.8 0 176c0 38.6 14.7 74.3 39.6 103.4c-3.5 9.4-8.7 17.7-14.2 24.7c-4.8 6.2-9.7 11-13.3 14.3c-1.8 1.6-3.3 2.9-4.3 3.7c-.5 .4-.9 .7-1.1 .8l-.2 .2 0 0 0 0C1 327.2-1.4 334.4 .8 340.9S9.1 352 16 352c21.8 0 43.8-5.6 62.1-16.3c7.7-4.5 15.8-10.7 23.8-19.3c114.9 0 208-78.8 208-176zM176 144c8.8 0 16 7.2 16 16s-7.2 16-16 16s-16-7.2-16-16s7.2-16 16-16zm64 0c8.8 0 16 7.2 16 16s-7.2 16-16 16s-16-7.2-16-16s7.2-16 16-16z"/>
              </svg>
              <span>Generate Q&As</span>
            </button>
          </div>
    </div>

    <!-- Main Content Area -->
    <div class="px-8 sm:px-6 lg:px-8 py-3 sm:py-6">
      <div class="">
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
          <!-- Controls Section -->
          <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
              <!-- Left Side Controls -->
              <div class="flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6">
                <!-- Business Selector -->
                <BusinessDropdown
                  v-model="form.business"
                  :businesses="googleBusinesses"
                  class="w-[50%]"
                />

                <!-- Search Bar -->
                <div class="relative flex-1 min-w-0 max-w-xs">
                  <div class="absolute inset-y-0 mt-[-16px] left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 512 512">
                      <path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"/>
                    </svg>
                  </div>
                  <input 
                    v-model="searchTerm"
                    type="text" 
                    placeholder="Search by Q&A content" 
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"
                  />
                  <div class="text-xs text-gray-500 italic mt-1 whitespace-nowrap">
                    Search term must be at least 3 characters long.
                  </div>
                </div>
              </div>

              <!-- Right Side Controls -->
              <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4">
                <!-- Refresh Button -->
                <button 
                  @click="refreshData"
                  class="flex items-center justify-center sm:justify-start space-x-2 text-blue-600 hover:text-blue-800 transition-colors py-2 px-3 rounded-lg hover:bg-blue-50"
                >
                  <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 512 512">
                    <path d="M105.1 202.6c7.7-21.8 20.2-42.3 37.8-59.8c62.5-62.5 163.8-62.5 226.3 0L386.3 160H336c-17.7 0-32 14.3-32 32s14.3 32 32 32H463.5c0 0 0 0 0 0h.4c17.7 0 32-14.3 32-32V64c0-17.7-14.3-32-32-32s-32 14.3-32 32v51.2L414.4 97.6c-87.5-87.5-229.3-87.5-316.8 0C73.2 122 55.6 150.7 44.8 181.4c-5.9 16.7 2.9 34.9 19.5 40.8s34.9-2.9 40.8-19.5zM39 289.3c-5 1.5-9.8 4.2-13.7 8.2c-4 4-6.7 8.8-8.1 14c-.3 1.2-.6 2.5-.8 3.8c-.3 1.7-.4 3.4-.4 5.1V448c0 17.7 14.3 32 32 32s32-14.3 32-32V396.9l17.6 17.5 0 0c87.5 87.4 229.3 87.4 316.7 0c24.4-24.4 42.1-53.1 52.9-83.7c5.9-16.7-2.9-34.9-19.5-40.8s-34.9 2.9-40.8 19.5c-7.7 21.8-20.2 42.3-37.8 59.8c-62.5 62.5-163.8 62.5-226.3 0l-.1-.1L125.6 352H176c17.7 0 32-14.3 32-32s-14.3-32-32-32H48.4c-1.6 0-3.2 .1-4.8 .3s-3.1 .5-4.6 1z"/>
                  </svg>
                  <span>Refresh</span>
                </button>

                <!-- Automated Q&As Toggle -->
                <div class="flex items-center space-x-3 bg-gray-100 rounded-lg px-4 py-2">
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input 
                      type="checkbox" 
                      v-model="automatedQAs"
                      class="sr-only peer"
                    />
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                  </label>
                  <span class="text-sm font-medium text-gray-700 whitespace-nowrap">Automated Q&As: {{ automatedQAs ? 'On' : 'Off' }}</span>
                  <div class="w-px h-6 bg-gray-300 hidden sm:block"></div>
                  <button class="text-gray-500 hover:text-gray-700 transition-colors" @click="showQASettingModal = true">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 512 512">
                      <path d="M495.9 166.6c3.2 8.7 .5 18.4-6.4 24.6l-43.3 39.4c1.1 8.3 1.7 16.8 1.7 25.4s-.6 17.1-1.7 25.4l43.3 39.4c6.9 6.2 9.6 15.9 6.4 24.6c-4.4 11.9-9.7 23.3-15.8 34.3l-4.7 8.1c-6.6 11-14 21.4-22.1 31.2c-5.9 7.2-15.7 9.6-24.5 6.8l-55.7-17.7c-13.4 10.3-28.2 18.9-44 25.4l-12.5 57.1c-2 9.1-9 16.3-18.2 17.8c-13.8 2.3-28 3.5-42.5 3.5s-28.7-1.2-42.5-3.5c-9.2-1.5-16.2-8.7-18.2-17.8l-12.5-57.1c-15.8-6.5-30.6-15.1-44-25.4L83.1 425.9c-8.8 2.8-18.6 .3-24.5-6.8c-8.1-9.8-15.5-20.2-22.1-31.2l-4.7-8.1c-6.1-11-11.4-22.4-15.8-34.3c-3.2-8.7-.5-18.4 6.4-24.6l43.3-39.4C64.6 273.1 64 264.6 64 256s.6-17.1 1.7-25.4L22.4 191.2c-6.9-6.2-9.6-15.9-6.4-24.6c4.4-11.9 9.7-23.3 15.8-34.3l4.7-8.1c6.6-11 14-21.4 22.1-31.2c5.9-7.2 15.7-9.6 24.5-6.8l55.7 17.7c13.4-10.3 28.2-18.9 44-25.4l12.5-57.1c2-9.1 9-16.3 18.2-17.8C227.3 1.2 241.5 0 256 0s28.7 1.2 42.5 3.5c9.2 1.5 16.2 8.7 18.2 17.8l12.5 57.1c15.8 6.5 30.6 15.1 44 25.4l55.7-17.7c8.8-2.8 18.6-.3 24.5 6.8c8.1 9.8 15.5 20.2 22.1 31.2l4.7 8.1c6.1 11 11.4 22.4 15.8 34.3zM256 336a80 80 0 1 0 0-160 80 80 0 1 0 0 160z"/>
                    </svg>
                  </button>
                  <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">beta</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Table Container -->
          <div class="overflow-x-auto">
            <div class="min-w-full">
              <!-- Table -->
              <table class="w-full min-w-[800px]">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="sticky left-0 bg-gray-50 px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-200 min-w-[120px]">
                      BUSINESS
                    </th>
                    <th class="sticky left-[120px] bg-gray-50 px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-r border-gray-200 min-w-[200px]">
                      QUESTION
                    </th>
                    <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[250px]">
                      ANSWER
                    </th>
                    <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap min-w-[120px]">
                      CREATED BY
                    </th>
                    <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[100px]">
                      DATE
                    </th>
                    <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[100px]">
                      STATUS
                    </th>
                    <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[60px]">
                      <!-- Actions column -->
                    </th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <!-- Q&A Data -->
                  <tr 
                    v-for="qa in paginatedQAs" 
                    :key="qa.id"
                    class="hover:bg-gray-50 transition-colors"
                  >
                    <!-- Business -->
                    <td class="sticky left-0 bg-white px-3 sm:px-6 py-4 text-sm font-medium text-gray-900 border-r border-gray-200">
                      <div class="truncate">{{ qa.business }}</div>
                    </td>
                    
                    <!-- Question -->
                    <td class="sticky left-[120px] bg-white px-3 sm:px-6 py-4 text-sm text-gray-900 border-r border-gray-200">
                      <div v-if="editingQA.id === qa.id && editingQA.field === 'question'">
                        <textarea v-model="editValue" class="w-full border rounded p-2 text-sm"></textarea>
                        <div class="mt-2 flex gap-2">
                          <button @click="saveEdit(qa)" class="bg-green-500 text-white px-3 py-1 rounded" :disabled="!editValue.trim()">Save</button>
                          <button @click="cancelEdit" class="bg-gray-300 text-gray-700 px-3 py-1 rounded">Cancel</button>
                        </div>
                      </div>
                      <div v-else class="flex items-center gap-2">
                        <span class="line-clamp-3 font-medium">{{ qa.question }}</span>
                        <button @click="startEdit(qa, 'question')" class="text-blue-500 hover:text-blue-700" title="Edit Question">
                          <font-awesome-icon :icon="['fas', 'pencil-alt']" class="text-xs" />
                        </button>
                        <button @click="refreshQA(qa, 'question')" class="text-gray-400 hover:text-blue-500" title="Refresh Question">
                          <RefreshIcon size="16" />
                        </button>
                      </div>
                    </td>
                    
                    <!-- Answer -->
                    <td class="px-3 sm:px-6 py-4 text-sm text-gray-900">
                      <div v-if="editingQA.id === qa.id && editingQA.field === 'answer'">
                        <textarea v-model="editValue" class="w-full border rounded p-2 text-sm"></textarea>
                        <div class="mt-2 flex gap-2">
                          <button @click="saveEdit(qa)" class="bg-green-500 text-white px-3 py-1 rounded" :disabled="!editValue.trim()">Save</button>
                          <button @click="cancelEdit" class="bg-gray-300 text-gray-700 px-3 py-1 rounded">Cancel</button>
                        </div>
                      </div>
                      <div v-else class="flex items-center gap-2">
                        <span class="line-clamp-3">{{ qa.answer }}</span>
                        <button @click="startEdit(qa, 'answer')" class="text-blue-500 hover:text-blue-700" title="Edit Answer">
                          <font-awesome-icon :icon="['fas', 'pencil-alt']" class="text-xs" />
                        </button>
                        <button @click="refreshQA(qa, 'answer')" class="text-gray-400 hover:text-blue-500" title="Refresh Answer">
                          <RefreshIcon size="16" />
                        </button>
                      </div>
                    </td>
                    
                    <!-- Created By -->
                    <td class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      <div class="flex items-center">
                        <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center mr-2 flex-shrink-0">
                          <svg v-if="qa.createdBy === 'AI'" class="w-3 h-3 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                          </svg>
                          <svg v-else class="w-3 h-3 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C13.1 2 14 2.9 14 4C14 5.1 13.1 6 12 6C10.9 6 10 5.1 10 4C10 2.9 10.9 2 12 2ZM21 9V7L15 7V9C15 11.8 12.8 14 10 14S5 11.8 5 9V7L3 7V9C3 12.9 6.1 16 10 16S17 12.9 17 9Z"/>
                          </svg>
                        </div>
                        <span class="truncate">{{ qa.createdBy }}</span>
                      </div>
                    </td>
                    
                    <!-- Date -->
                    <td class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      {{ formatDate(qa.date) }}
                    </td>
                    
                    <!-- Status -->
                    <td class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      <span 
                        :class="[
                          'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                          qa.status === 'Published' ? 'bg-green-100 text-green-800' : '',
                          qa.status === 'Draft' ? 'bg-yellow-100 text-yellow-800' : '',
                          qa.status === 'Pending' ? 'bg-blue-100 text-blue-800' : ''
                        ]"
                      >
                        {{ qa.status }}
                      </span>
                    </td>
                    
                    <!-- Actions -->
                    <td class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      <button 
                        @click="deleteQA(qa)"
                        class="text-red-600 hover:text-red-800 transition-colors"
                      >
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512">
                          <path d="M135.2 17.7C140.7 7.1 151.7 0 163.8 0h120.4c12.1 0 23.1 7.1 28.6 17.7l17.8 35.7H432c8.8 0 16 7.2 16 16s-7.2 16-16 16h-16l-21.2 339.2c-1.7 27.2-24.3 48.8-51.6 48.8H105.8c-27.3 0-49.9-21.6-51.6-48.8L33 85.4H16c-8.8 0-16-7.2-16-16s7.2-16 16-16h71.2l17.8-35.7zM163.8 48l-12.8 25.6c-2.7 5.4-8.2 8.8-14.2 8.8H64.6l20.8 332.8c.7 10.7 9.6 19.2 20.4 19.2h224.4c10.8 0 19.7-8.5 20.4-19.2l20.8-332.8h-72.2c-6 0-11.5-3.4-14.2-8.8L284.2 48H163.8z"/>
                        </svg>
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- No Data State -->
          <div v-if="paginatedQAs.length === 0" class="flex flex-col items-center justify-center py-12">
            <div class="mb-4">
              <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
              </svg>
            </div>
            <p class="text-lg font-medium text-gray-500">No data</p>
          </div>

          <!-- Pagination -->
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between px-4 sm:px-6 py-4 border-t border-gray-200 gap-4">
            <div class="text-sm text-gray-500 text-center sm:text-left">
              {{ paginationInfo.startItem }} - {{ paginationInfo.endItem }} of {{ paginationInfo.totalItems }} results shown
            </div>
            
            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
              <!-- Page Navigation -->
              <div class="flex items-center justify-center space-x-2">
                <button 
                  @click="previousPage"
                  :disabled="currentPage === 1"
                  class="p-2 rounded-lg border border-gray-300 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 320 512">
                    <path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z"/>
                  </svg>
                </button>
                
                <span class="px-3 py-1 text-sm font-medium">{{ currentPage }}</span>
                
                <button 
                  @click="nextPage"
                  :disabled="currentPage >= totalPages"
                  class="p-2 rounded-lg border border-gray-300 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 320 512">
                    <path d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z"/>
                  </svg>
                </button>
              </div>

              <!-- Items Per Page -->
              <div class="flex items-center justify-center space-x-2">
                <span class="text-sm text-gray-700">{{ itemsPerPage }}</span>
                <span class="text-sm text-gray-500">/ page</span>
                <div class="relative">
                  <button 
                    @click="showPageSizeDropdown = !showPageSizeDropdown"
                    class="flex items-center space-x-1 text-gray-500 hover:text-gray-700"
                  >
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 320 512">
                      <path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"/>
                    </svg>
                  </button>
                  
                  <!-- Page Size Dropdown -->
                  <div 
                    v-if="showPageSizeDropdown"
                    class="absolute bottom-full right-0 mb-2 w-24 bg-white rounded-md shadow-lg border border-gray-200 z-10"
                  >
                    <div class="py-1">
                      <button 
                        v-for="size in availablePageSizes"
                        :key="size"
                        @click="changePageSize(size)"
                        :class="[
                          'block w-full text-left px-3 py-2 text-sm hover:bg-gray-50',
                          size === itemsPerPage ? 'bg-blue-50 text-blue-600' : 'text-gray-700'
                        ]"
                      >
                        {{ size }} / page
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Business Selection Modal -->
    <BusinessSelectionModal
      :isVisible="showModal"
      :businesses="googleBusinesses"
      searchPlaceholder="Search businesses..."
      rightColumnTitle="KNOWLEDGE GRAPH"
      saveButtonText="Save"
      connectButtonText="Connect Google Business Profile"
      @close="closeModal"
      @save="handleSaveBusinesses"
      @connect="handleConnectBusiness"
    >
      <!-- Custom content for right column if needed -->
      <template #rightColumn="{ business }">
        <div class="text-gray-400 text-sm">
          <!-- Knowledge graph data would go here -->
        </div>
      </template>
    </BusinessSelectionModal>

    <!-- Bulk Q&A Modal (additive, non-intrusive) -->
    <QuestionAnswerModal
      v-model="showBulkQAModal"
      :business="typeof selectedBusinessName !== 'undefined' ? selectedBusinessName : ''"
      @add-question="addBulkQAsToTable"
    />

    <!-- Q&A Setting Modal -->
    <QuestionAnswerSettingModal
      v-model="showQASettingModal"
    />
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import BusinessSelectionModal from './BusinessSelectionModal.vue'
import QuestionAnswerModal from '@/components/common/QuestionAnswerModal.vue'
import QuestionAnswerSettingModal from '@/components/common/QuestionAnswerSettingModal.vue'
import RefreshIcon from '@/components/svg/RefreshIcon.vue'
import BusinessDropdown from '@/components/common/BusinessDropdown.vue'

const selectedBusinesses = ref([])
const searchTerm = ref('')
const automatedQAs = ref(false)
const currentPage = ref(1)
const itemsPerPage = ref(10)
const showModal = ref(false)
const showPageSizeDropdown = ref(false)
const showQASettingModal = ref(false)

const dropdownOpen = ref(false)
const search = ref('')
const form = ref({
  business: {
    label: '',
    address: ''
  }
})

const googleBusinesses = ref([
  {
    id: 1,
    name: 'MY AIO',
    address: '633 W 5th St - Floor 26, Los Angeles, United States',
    mapsUrl: 'https://maps.google.com/maps?cid=16217317781275241679',
    selected: false
  },
  {
    id: 2,
    name: 'Opulent Expedited Cleaning',
    address: '280 SW Clark St - Apt C101 - Issaquah, United States',
    mapsUrl: null,
    selected: false
  },
  {
    id: 3,
    name: 'Tech Solutions Inc',
    address: '1234 Main St, Seattle, United States',
    mapsUrl: 'https://maps.google.com/maps?cid=123456789',
    selected: false
  },
  {
    id: 4,
    name: 'Top Notch Movers and delivery',
    address: '456 Oak Ave, New York, United States',
    mapsUrl: 'https://maps.google.com/maps?cid=987654321',
    selected: false
  },
  {
    id: 5,
    name: 'Test zulqarnain lab',
    address: 'johr town lahore, lahore, Pakistan',
    mapsUrl: 'https://maps.google.com/maps?cid=987654321',
    selected: false
  },
  {
    id: 6,
    name: 'ABC Clinic',
    address: 'defence, lahore, Pakistan',
    mapsUrl: 'https://maps.google.com/maps?cid=987654321',
    selected: false
  }
])

// Set default selected business to the first one
if (googleBusinesses.value.length > 0) {
  form.value.business = {
    label: googleBusinesses.value[0].name,
    address: googleBusinesses.value[0].address
  }
}

// Set default selection to match the image
selectedBusinesses.value = Array(52).fill().map((_, i) => `Business ${i + 1}`)

// Sample Q&A data
const qas = ref([
  {
    id: 1,
    business: 'Top Notch Movers and delivery',
    question: 'Do you provide packing services?',
    answer: 'Yes, we offer comprehensive packing services including full-service packing, partial packing, and packing supplies. Our professional team ensures your items are safely packed.',
    createdBy: 'AI',
    date: '2025-07-08',
    status: 'Published'
  },
])

const availablePageSizes = ref([5, 10, 20, 50])

const filteredBusinesses = computed(() => {
  if (!search.value) return googleBusinesses.value;
  return googleBusinesses.value.filter(b =>
    b.name.toLowerCase().includes(search.value.toLowerCase()) ||
    b.address.toLowerCase().includes(search.value.toLowerCase())
  );
});

function selectBusiness(b) {
  form.value.business = {
    label: b.name,
    address: b.address
  };
  dropdownOpen.value = false;
}

const selectedBusinessText = computed(() => {
  if (selectedBusinesses.value.length === 0) {
    return 'Select GBP Business'
  } else if (selectedBusinesses.value.length === 1) {
    return selectedBusinesses.value[0]
  } else {
    return `${selectedBusinesses.value.length} GBP Selected`
  }
})

const selectedBusinessName = computed(() => {
  if (selectedBusinesses.value.length === 0) {
    return ''
  } else if (selectedBusinesses.value.length === 1) {
    return selectedBusinesses.value[0]
  } else {
    return 'Top Notch Movers and delivery'
  }
})

const totalPages = computed(() => {
  return Math.ceil(filteredQAs.value.length / itemsPerPage.value) || 1
})

const filteredQAs = computed(() => {
  let filtered = qas.value

  // Filter by selected business
  if (form.value.business && form.value.business.name) {
    filtered = filtered.filter(qa => qa.business === form.value.business.name)
  }

  // Filter by search term
  if (searchTerm.value && searchTerm.value.length >= 3) {
    filtered = filtered.filter(qa => 
      qa.question.toLowerCase().includes(searchTerm.value.toLowerCase()) ||
      qa.answer.toLowerCase().includes(searchTerm.value.toLowerCase())
    )
  }

  return filtered
})

const paginatedQAs = computed(() => {
  const startIndex = (currentPage.value - 1) * itemsPerPage.value
  const endIndex = startIndex + itemsPerPage.value
  return filteredQAs.value.slice(startIndex, endIndex)
})

const paginationInfo = computed(() => {
  const totalItems = filteredQAs.value.length
  const startItem = totalItems === 0 ? 0 : (currentPage.value - 1) * itemsPerPage.value + 1
  const endItem = Math.min(currentPage.value * itemsPerPage.value, totalItems)
  return {
    startItem,
    endItem,
    totalItems
  }
})

function formatDate(dateString) {
  const date = new Date(dateString)
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
}

function showBusinessModal() {
  showModal.value = true
}

function closeModal() {
  showModal.value = false
}

function handleSaveBusinesses(selected) {
  console.log('Saving selected businesses:', selected)
  // Update the selected businesses
  selectedBusinesses.value = selected.map(business => business.name)
  // Reset selections
  googleBusinesses.value.forEach(business => business.selected = false)
  closeModal()
}

function handleConnectBusiness() {
  console.log('Connecting Google Business Profile...')
}

function generateQAs() {
  console.log('Generating Q&As...')
}

function refreshData() {
  console.log('Refreshing data...')
}

function editQA(qa) {
  console.log('Editing Q&A:', qa)
}

function deleteQA(qa) {
  const index = qas.value.findIndex(item => item.id === qa.id)
  if (index !== -1) {
    qas.value.splice(index, 1)
  }
}

function previousPage() {
  if (currentPage.value > 1) {
    currentPage.value--
  }
}

function nextPage() {
  if (currentPage.value < totalPages.value) {
    currentPage.value++
  }
}

function changePageSize(size) {
  itemsPerPage.value = size
  currentPage.value = 1
  showPageSizeDropdown.value = false
}

// Watch for search term changes and reset pagination
watch(searchTerm, () => {
  currentPage.value = 1
})

// Watch for business selection changes and reset pagination
watch(selectedBusinesses, () => {
  currentPage.value = 1
})
// Watch for dropdown business selection and reset pagination
watch(() => form.value.business.label, () => {
  currentPage.value = 1
})

// --- Bulk Q&A Modal Feature (now triggered by Generate Q&As button) ---
const showBulkQAModal = ref(false)
function openBulkQAModal() {
  showBulkQAModal.value = true
}
function addBulkQAsToTable(newQAs) {
  if (Array.isArray(newQAs) && typeof qas !== 'undefined' && qas.value) {
    newQAs.forEach(qa => {
      qas.value.push({
        ...qa,
        id: Date.now() + Math.random(),
        business: qa.business || '', // use business from modal
        createdBy: 'AI',
        date: qa.date || new Date().toISOString().slice(0, 10),
        status: 'Published'
      })
    })
    showBulkQAModal.value = false // Close modal after adding
  }
}

// Inline editing state
const editingQA = ref({ id: null, field: null })
const editValue = ref('')

function startEdit(qa, field) {
  editingQA.value = { id: qa.id, field }
  editValue.value = qa[field]
}
function cancelEdit() {
  editingQA.value = { id: null, field: null }
  editValue.value = ''
}
function saveEdit(qa) {
  if (editingQA.value.field && editValue.value !== undefined) {
    qa[editingQA.value.field] = editValue.value
  }
  cancelEdit()
}
function refreshQA(qa, field) {
  // Placeholder for refresh logic
  // You can implement your own refresh logic here
  // For now, just log
  console.log('Refresh', field, 'for', qa)
}

</script>


<style scoped>
/* Line clamp for content */
.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
  word-wrap: break-word;
}

/* Custom toggle switch styles */
.peer:checked + div {
  background-color: #3b82f6;
}

.peer:checked + div:after {
  transform: translateX(100%);
  border-color: white;
}

/* Sticky column shadows */
.sticky {
  box-shadow: 2px 0 5px -2px rgba(0, 0, 0, 0.1);
}

/* Responsive table scrolling */
@media (max-width: 768px) {
  .overflow-x-auto {
    scrollbar-width: thin;
    scrollbar-color: #cbd5e0 #f7fafc;
  }
  
  .overflow-x-auto::-webkit-scrollbar {
    height: 8px;
  }
  
  .overflow-x-auto::-webkit-scrollbar-track {
    background: #f7fafc;
  }
  
  .overflow-x-auto::-webkit-scrollbar-thumb {
    background-color: #cbd5e0;
    border-radius: 4px;
  }
  .custom-dropdown { user-select: none; }
  .custom-dropdown input[type='text']::-webkit-input-placeholder { color: #b0b0b0; }
  .custom-dropdown input[type='text']:-ms-input-placeholder { color: #b0b0b0; }
  .custom-dropdown input[type='text']::placeholder { color: #b0b0b0; }
}

/* Custom dropdown scroll for business list */
.business-dropdown-scroll {
  max-height: 300px;
  overflow-y: auto;
}
</style>
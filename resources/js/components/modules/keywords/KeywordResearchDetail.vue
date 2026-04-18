<template>
  <div class="keyword-research-detail h-full bg-[#16162A]">
    <!-- Header -->
    <div class="bg-[#16162A] text-white px-4 md:px-6 py-4 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
      <div class="flex items-center text-white gap-4">
        <button @click="$emit('back')" class="flex items-center gap-2 text-white hover:text-gray-900">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
          </svg>
          Search: {{ listName }}
        </button>
      </div>
      <div class="flex items-center gap-4 w-full md:w-auto">
        <button 
          @click="createArticle"
          :disabled="selectedKeywords.length === 0 || isCreatingArticle"
          class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2 w-full md:w-auto justify-center"
        >
          <svg v-if="!isCreatingArticle" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
          </svg>
          <svg v-else class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
          </svg>
          {{ isCreatingArticle ? 'Creating...' : `Create Article (${selectedKeywords.length})` }}
        </button>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="isLoading" class="flex items-center justify-center bg-[#16162A] h-96">
      <div class="text-center">
        <svg class="animate-spin h-12 w-12 text-blue-500 mx-auto mb-4" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <p class="text-gray-600">Loading keyword metrics...</p>
      </div>
    </div>

    <!-- Main Content -->
    <div v-else class="flex flex-col lg:flex-row h-full">
      <!-- Left Panel - Terms Hierarchy -->
      <div class="w-full lg:w-80 bg-[#16162A] text-white overflow-y-auto max-h-96 lg:max-h-none">
        <div class="p-4">
          <h3 class="text-sm font-semibold text-gray-900 mb-4 flex items-center justify-between">
            TERMS
            <span class="text-xs text-gray-500">Selected: {{ selectedTermsCount }}</span>
          </h3>

          <div class="space-y-2">
            <div
              v-for="term in termsHierarchy"
              :key="term.token"
              class="relative"
            >
              <!-- Root term -->
              <div
                @click="toggleTerm(term.token)"
                :class="[
                  'flex items-center justify-between px-3 py-2 rounded hover:bg-gray-100 hover:!text-blue-700 cursor-pointer relative z-10',
                  isTermSelected(term.token, false) ? 'bg-blue-50 text-blue-700' : 'text-white'
                ]"
              >
                <div class="flex items-center gap-2">
                  <svg
                    :class="[
                      'w-4 h-4 transform transition-transform',
                      term.expanded ? 'rotate-90' : ''
                    ]"
                    fill="currentColor" viewBox="0 0 20 20"
                  >
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                  </svg>
                  <span>{{ term.token }}</span>
                </div>
                <span class="text-xs text-gray-500">{{ term.count }}</span>
              </div>

              <!-- Child terms -->
              <div v-if="term.expanded && term.children.length > 0" class="ml-6 space-y-1 mt-1 relative z-20">
                <div
                  v-for="child in term.children"
                  :key="child.token"
                  @click.stop="toggleTerm(child.token, term.token)"
                  :class="[
                    'flex items-center justify-between px-3 py-1 rounded text-sm hover:bg-gray-100 hover:!text-blue-700 cursor-pointer relative z-20',
                    isTermSelected(child.token, true, term.token) ? 'bg-blue-50 text-blue-700' : 'text-white'
                  ]"
                >
                  <span>{{ child.token }}</span>
                  <span class="text-xs text-gray-500">{{ child.count }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Panel - Keywords Table -->
      <div class="flex-1 overflow-hidden">
        <div class="h-full overflow-y-auto">
          <div class="p-3 md:p-6 bg-[#16162A]">
            <div class="bg-[#131327] rounded-lg overflow-hidden">
              <div class="overflow-x-auto scrollbar-thin">
                <table class="min-w-full divide-y border-[#2E2F40]">
                  <thead class=" bg-blue-500/10">
                    <tr>
                      <th class="px-6 py-4 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap w-12">
                        <input
                          type="checkbox"
                          :checked="selectedKeywords.length === filteredKeywords.length && filteredKeywords.length > 0"
                          :indeterminate="selectedKeywords.length > 0 && selectedKeywords.length < filteredKeywords.length"
                          @change="toggleAllKeywords"
                          class="rounded !border-[#515151] bg-transparent text-blue-600 focus:ring-blue-500"
                        />
                      </th>
                      <th class="px-6 py-4 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">
                        Keyword
                      </th>
                      <th class="px-6 py-4 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">
                        Search Intent
                      </th>
                      <th class="px-6 py-4 text-right text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">
                        SV
                      </th>
                      <th class="px-6 py-4 text-right text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">
                        Competitor Pressure
                      </th>
                      <th class="px-6 py-4 text-right text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">
                        CPC
                      </th>
                      <th class="px-6 py-4 text-right text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">
                        PPCD
                      </th>
                      <th class="px-6 py-4 text-center text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">
                        Updated
                      </th>
                      
                    </tr>
                  </thead>
                  <tbody class="bg-[#131327] divide-y divide-gray-900">
                    <tr
                      v-for="row in filteredKeywords"
                      :key="row.keyword"
                      :class=" [
                        'hover:bg-[#2A2A3C] cursor-pointer',
                        row.is_related ? 'bg-blue-500/10' : '',
                        selectedKeywords.includes(row.keyword) ? 'bg-blue-500/20' : ''
                      ]"
                      @click="handleRowClick(row.keyword, $event)"
                    >
                      <td class="px-6 py-4 whitespace-nowrap">
                        <input
                          type="checkbox"
                          :checked="selectedKeywords.includes(row.keyword)"
                          @change="toggleKeywordSelection(row.keyword)"
                          @click.stop
                          class="rounded !border-[#515151] bg-transparent text-blue-600 focus:ring-blue-500"
                        />
                      </td>
                      <td class="px-6 py-2">
                        <div class="flex items-center gap-2">
                          <span :class=" [
                            'font-medium text-[#FFFFFF]',
                            row.is_related ? 'hover:text-blue-300' : 'hover:text-blue-300'
                          ]">
                            {{ row.keyword }}
                          </span>
                          <span v-if="row.is_related" class="px-2 py-1 text-xs bg-blue-500/20 text-blue-300 rounded-full">
                            Related
                          </span>
                          <span v-if="row.error" class="px-2 py-1 text-xs bg-red-500/20 text-red-300 rounded-full">
                            Error
                          </span>
                        </div>
                      </td>
                      <td class="px-6 py-2">
                        <div v-if="row.intent && row.intent.length > 0" class="flex flex-wrap gap-1">
                          <span
                            v-for="intent in row.intent.slice(0, 2)"
                            :key="intent"
                            class="px-2 py-1 text-xs bg-gray-600 text-gray-300 rounded"
                          >
                            {{ intent }}
                          </span>
                          <span v-if="row.intent.length > 2" class="text-xs text-gray-400">
                            +{{ row.intent.length - 2 }}
                          </span>
                        </div>
                        <span v-else class="text-gray-400">-</span>
                      </td>
                      <td class="px-6 py-2 text-right">
                        <span v-if="row.sv !== null" class="font-medium text-[#FFFFFF]">
                          {{ formatNumber(row.sv) }}
                        </span>
                        <span v-else class="text-gray-400">-</span>
                      </td>
                      <td class="px-6 py-2 text-right">
                        <div v-if="row.competitor_pressure !== null" class="flex items-center justify-end gap-2">
                          <div class="w-16 h-2 bg-gray-600 rounded-full overflow-hidden">
                            <div
                              :style="{ width: `${getCompetitorPressurePercent(row.competitor_pressure)}%` }"
                              :class="[
                                'h-full rounded-full',
                                getCompetitorPressureLevel(row.competitor_pressure) === 'low' ? 'bg-green-500' :
                                getCompetitorPressureLevel(row.competitor_pressure) === 'medium' ? 'bg-yellow-500' : 'bg-red-500'
                              ]"
                            ></div>
                          </div>
                          <span class="text-sm text-[#FFFFFF]">{{ getCompetitorPressureDisplay(row.competitor_pressure) }}</span>
                        </div>
                        <span v-else class="text-gray-400">-</span>
                      </td>
                      <td class="px-6 py-2 text-right">
                        <span v-if="row.cpc !== null" class="font-medium text-[#FFFFFF]">
                          ${{ formatCurrency(row.cpc) }}
                        </span>
                        <span v-else class="text-gray-400">-</span>
                      </td>
                      <td class="px-6 py-2 text-right">
                        <span v-if="row.ppcd !== null" class="font-medium text-[#FFFFFF]">
                          {{ formatNumber(row.ppcd) }}
                        </span>
                        <span v-else class="text-gray-400">-</span>
                      </td>
                      <td class="px-6 py-2 text-center text-sm text-gray-400">
                        {{ formatDate(row.updated) }}
                      </td>
                     
                    </tr>
                  </tbody>
                </table>

                <!-- Empty state -->
                <div v-if="filteredKeywords.length === 0" class="text-center py-12">
                  <div class="text-gray-600 mb-2">
                    <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                  </div>
                  <h3 class="text-sm font-medium text-[#FFFFFF]">No keywords match selected terms</h3>
                  <p class="text-sm text-gray-400 mt-1">Try selecting different terms or clearing your selection.</p>
                </div>

                <!-- Pagination -->
                <div v-if="totalPages > 1" class="paginationContainer_tVixD">
                  <div class="flex flex-col md:flex-row justify-between items-center w-full px-2 py-4 gap-3">
                    <!-- Total results info -->
                    <span class="ant-pagination-total-text text-[#A3A4A4] text-xs">
                      {{ ((currentPage - 1) * perPage) + 1 }}–{{ Math.min(currentPage * perPage, totalKeywords) }} of {{ totalKeywords }} results shown
                    </span>

                    <!-- Pagination controls -->
                    <ul class="ant-pagination pagination_owuk8 flex items-center space-x-1">
                      <!-- Previous Button -->
                      <li class="ant-pagination-prev" 
                          :class="{ 'opacity-50 pointer-events-none': currentPage === 1 }">
                        <button class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C] text-gray-400"
                                @click="prevPage"
                                :disabled="!pagination.has_prev_page">
                          <svg viewBox="64 64 896 896" width="14" height="14" fill="currentColor">
                            <path d="M724 218.3V141c0-6.7-7.7-10.4-12.9-6.3L260.3 486.8a31.86 31.86 0 000 50.3l450.8 352.1c5.3 4.1 12.9.4 12.9-6.3v-77.3c0-4.9-2.3-9.6-6.1-12.6l-360-281 360-281.1c3.8-3 6.1-7.7 6.1-12.6z"></path>
                          </svg>
                        </button>
                      </li>

                      <!-- Page Numbers -->
                      <li v-for="page in Math.min(5, totalPages)" :key="page"
                          class="ant-pagination-item cursor-pointer text-sm px-2 py-1 rounded"
                          :class="{
                            'bg-[#2B82F7] text-white': page === currentPage,
                            'text-gray-400 hover:bg-[#2A2A3C]': page !== currentPage,
                            'pointer-events-none': page === '...'
                          }"
                          @click="goToPage(page)">
                        {{ page }}
                      </li>

                      <!-- Next Button -->
                      <li class="ant-pagination-next"
                          :class="{ 'opacity-50 pointer-events-none': currentPage === totalPages }">
                        <button class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C] text-gray-400"
                                @click="nextPage"
                                :disabled="!pagination.has_next_page">
                          <svg viewBox="64 64 896 896" width="14" height="14" fill="currentColor">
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
        </div>
      </div>
    </div>
  </div>

  <!-- Create Articles Modal -->
  <div v-if="showFolderModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-[#131327] text-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] overflow-hidden">
      <!-- Modal Header -->
      <div class="px-4 md:px-6 py-4">
        <h3 class="text-xl font-semibold text-white">Create articles from keywords</h3>
        <div class="mt-1 text-white text-sm">Each selected keyword will be used for one article.</div>
      </div>

      <!-- Modal Body -->
      <div class="px-4 md:px-6 py-4 overflow-y-auto max-h-[60vh]">
        <!-- Folder and Location Selection -->
        <div class="flex flex-col md:flex-row gap-4 md:gap-6 mb-6">
          <div class="flex-1">
            <label class="block text-sm font-medium text-white mb-2">Select folder:</label>
            <div v-if="folders.length === 0" class="text-sm text-gray-500 mb-2">
              No folders available. Please create a folder first.
            </div>
            <select 
              v-model="selectedFolder" 
              class="w-full px-3 py-2 bg-transparent  rounded-md focus:ring-2 focus:ring-blue-500 "
              :disabled="folders.length === 0"
            >
              <option v-for="folder in folders" :key="folder.id" :value="folder">
                {{ folder.folder_name }}
              </option>
            </select>
          </div>
          <div class="flex-1">
            <label class="block text-sm font-medium text-white mb-2">Location:</label>
            <select class="w-full px-3 py-2 bg-transparent text-white border !border-[#515151] rounded-md focus:ring-2 focus:ring-blue-500 ">
              <option value="US">United States</option>
              <option value="GB">United Kingdom</option>
              <option value="CA">Canada</option>
              <option value="AU">Australia</option>
            </select>
          </div>
        </div>

        <!-- Articles to be created -->
        <div class="mt-4">
          <div class="font-medium mb-4 flex items-center justify-between">
            <span>Articles to be created:</span>
            <span v-if="selectedKeywords.length > 0" class="text-sm text-gray-600">
              {{ selectedKeywords.length }} of {{ selectedKeywords.length }} need creation
            </span>
          </div>

          <!-- Articles List -->
          <div class="space-y-3 max-h-60 overflow-y-auto">
            <div 
              v-for="(keyword, index) in selectedKeywords" 
              :key="index"
              class="relative p-4 border !border-[#515151] text-white rounded-lg bg-[#151529]"
            >
              <div class="flex items-start justify-between">
                <div class="flex-1">
                  <h4 class="font-medium text-white mb-2">Article about {{ keyword }}</h4>
                  <div class="text-sm text-white mb-2">
                    <span class="font-medium">Keywords:</span> {{ keyword }}
                  </div>
                  
                  <!-- Article Status -->
                  <div v-if="createdArticlesData[keyword]" class="mt-3 flex items-center gap-2">
                    <div class="flex items-center text-xs text-green-600">
                      <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 6.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l7-7a1 1 0 000-1.414z" clip-rule="evenodd"/>
                      </svg>
                      Article Created
                    </div>
                    <button
                      @click="viewArticle(createdArticlesData[keyword])"
                      :disabled="viewingArticleId === keyword"
                      class="px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-1"
                    >
                      <svg v-if="viewingArticleId === keyword" class="animate-spin h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                      </svg>
                      {{ viewingArticleId === keyword ? 'Opening...' : 'View Content' }}
                    </button>
                  </div>
                </div>
                
                <button
                  v-if="!createdArticlesData[keyword] && !isCreatingArticles"
                  class="text-gray-400 hover:text-red-600"
                  title="Remove"
                  @click="removeKeyword(index)"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                  </svg>
                </button>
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

        <!-- Success message when creation is complete -->
        <div v-if="isCreationComplete" class="mt-6 p-4 bg-green-50 rounded-lg border border-green-200">
          <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 6.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l7-7a1 1 0 000-1.414z" clip-rule="evenodd"/>
            </svg>
            <span class="text-green-800 font-medium">Articles created successfully! You can now view the content.</span>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="px-4 md:px-6 py-4 border-t !border-[#515151] flex flex-col md:flex-row justify-end gap-3">
        <button
          @click="closeModal"
          :disabled="isCreatingArticles"
          class="px-6 py-2 rounded-lg bg-transparent border !border-[#515151] text-white font-medium text-base disabled:opacity-50 disabled:cursor-not-allowed"
        >
          {{ isCreationComplete ? 'Close' : 'Cancel' }}
        </button>
        <button
          v-if="!isCreationComplete"
          @click="handleCreateArticles"
          :disabled="!selectedFolder || isCreatingArticles || selectedKeywords.length === 0"
          class="px-7 py-2 rounded-lg bg-gradient-to-r from-[#2297FC] to-[#8448C8] opacity-100 hover:opacity-100 px-6 py-2 rounded-lg font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <span v-if="isCreatingArticles" class="flex items-center">
            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Creating...
          </span>
          <span v-else>
            Create {{ selectedKeywords.length }} article{{ selectedKeywords.length !== 1 ? 's' : '' }}
            <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="arrow-right" class="w-4 h-4 ml-2" fill="currentColor" viewBox="0 0 448 512">
              <path d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/>
            </svg>
          </span>
        </button>
        
        <!-- View All Articles button when creation is complete -->
        <button
          v-if="isCreationComplete"
          @click="viewAllArticles"
          class="px-7 py-2 rounded-lg bg-blue-600 text-white font-semibold text-base hover:bg-blue-700 transition flex items-center gap-2"
        >
          View All Articles
          <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="arrow-right" class="w-4 h-4 ml-2" fill="currentColor" viewBox="0 0 448 512">
            <path d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/>
          </svg>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, defineProps, defineEmits, onMounted, PropType } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../../../store/auth'
import { useNotificationStore } from '../../../store/notification'
import axios from 'axios'
import {
  createArticle as apiCreateArticle,
  fetchRelatedKeywords as apiFetchRelatedKeywords,
  generateArticleWithAi as apiGenerateArticleWithAi,
  saveArticle as apiSaveArticle,
  getContentOptimization as apiGetContentOptimization,
  updateArticle as apiUpdateArticle,
  saveScoreData as apiSaveScoreData
} from '../../../services/contentGeniusApis'

type KeywordRow = {
  keyword: string
  intent: string[] | null
  sv: number | null
  cpc: number | null
  competitor_pressure: number | string | null
  ppcd: number | null
  updated: string
  is_original?: boolean
  is_related?: boolean
  error?: boolean
}

const props = defineProps({
  list: { type: Object as PropType<any>, required: true }
})
const emit = defineEmits(['update:list', 'back', 'keyword-clicked', 'create-article'])

// Initialize router and auth store
const router = useRouter()
const authStore = useAuthStore()
const notificationStore = useNotificationStore()

const isLoading = ref(true)
const keywordMetrics = ref<KeywordRow[]>([])
const selectedTerms = ref<string[]>([])
const selectedTermInfo = ref<{ term: string; isChild: boolean; parent?: string } | null>(null)
const refreshingKeyword = ref<string | null>(null)
const termsHierarchy = ref<any[]>([])
const includeRelated = ref(false)
const selectedKeywords = ref<string[]>([])

// Pagination state
const currentPage = ref(1)
const perPage = ref(10)
const totalPages = ref(1)
const totalKeywords = ref(0)
const pagination = ref({
  current_page: 1,
  per_page: 10,
  total: 0,
  total_pages: 1,
  has_next_page: false,
  has_prev_page: false
})

// Content creation tracking
const creatingContent = ref<Record<string, boolean>>({})

// Folder selection state
const selectedFolder = ref<any>(null)
const folders = ref<any[]>([])
const showFolderModal = ref(false)
const isCreatingArticles = ref(false)
const isCreationComplete = ref(false)
const createdArticlesData = ref<Record<string, any>>({})
const viewingArticleId = ref<string | null>(null)
const creationProgress = ref({
  current: 0,
  total: 0,
  currentTitle: ''
})

const listName = computed(() => props.list?.name || '')
const selectedTermsCount = computed(() => selectedTerms.value.length)

const originalCount = computed(() => 
  keywordMetrics.value.filter(k => k.is_original).length
)

const relatedCount = computed(() => 
  keywordMetrics.value.filter(k => k.is_related).length
)

const isCreatingArticle = computed(() => 
  Object.values(creatingContent.value).some(creating => creating)
)

const filteredKeywords = computed(() => {
  if (selectedTerms.value.length === 0) return keywordMetrics.value
  return keywordMetrics.value.filter(k =>
    selectedTerms.value.some(t => k.keyword.toLowerCase().includes(t.toLowerCase()))
  )
})

onMounted(async () => {
  await fetchDetailMetrics()
  buildTermsHierarchy()
  await fetchFolders()
  isLoading.value = false
})

async function fetchDetailMetrics(page = 1) {
  try {
    const keywords = extractKeywords()
    const country = props.list.country || 'US'

    const response = await axios.post(
      '/api/keywords/detail-metrics',
      { 
        keywords, 
        country,
        include_related: true,
        page: page,
        per_page: perPage.value,
        keyword_list_id: props.list?.list_id || null,
        keyword_magic_id: props.list?.keyword_magic_id || null
      },
      { headers: { Authorization: `Bearer ${getAuthToken()}` } }
    )

    if (response.data?.success) {
      keywordMetrics.value = response.data.data as KeywordRow[]
      
      // Update pagination info
      if (response.data.pagination) {
        pagination.value = response.data.pagination
        currentPage.value = response.data.pagination.current_page
        totalPages.value = response.data.pagination.total_pages
        totalKeywords.value = response.data.pagination.total
      }
    } else {
      throw new Error(response.data?.message || 'Failed to fetch keyword metrics')
    }
  } catch (e) {
    console.error('Failed to fetch detail metrics:', e)
    keywordMetrics.value = []
  }
}

// Pagination functions
async function goToPage(page: number) {
  if (page < 1 || page > totalPages.value) return
  
  isLoading.value = true
  currentPage.value = page
  await fetchDetailMetrics(page)
  isLoading.value = false
}

async function nextPage() {
  if (pagination.value.has_next_page) {
    await goToPage(currentPage.value + 1)
  }
}

async function prevPage() {
  if (pagination.value.has_prev_page) {
    await goToPage(currentPage.value - 1)
  }
}

function extractKeywords(): string[] {
  if (props.list?.searchResults) {
    return props.list.searchResults.map((i: any) => i.keyword)
  }
  if (props.list?.query) {
    return props.list.query.split(',').map((k: string) => k.trim()).filter(Boolean)
  }
  return []
}

function buildTermsHierarchy() {
  const tokenCounts = new Map<string, number>()
  const tokenKeywords = new Map<string, string[]>()

  // Count tokens and track which keywords contain them
  keywordMetrics.value.forEach(row => {
    const tokens = row.keyword.toLowerCase().split(/\s+/).filter(tok => tok.length > 2)
    
    tokens.forEach(token => {
      tokenCounts.set(token, (tokenCounts.get(token) || 0) + 1)
      if (!tokenKeywords.has(token)) {
        tokenKeywords.set(token, [])
      }
      tokenKeywords.get(token)!.push(row.keyword)
    })
  })

  // Build hierarchy with parent-child relationships
  const hierarchy = new Map()

  keywordMetrics.value.forEach(row => {
    const tokens = row.keyword.toLowerCase().split(/\s+/).filter(tok => tok.length > 2)
    
    tokens.forEach((token, index) => {
      if ((tokenCounts.get(token) || 0) < 2) return // Skip tokens that appear less than 2 times

      if (!hierarchy.has(token)) {
        hierarchy.set(token, {
          token,
          count: tokenCounts.get(token) || 0,
          expanded: false,
          children: new Map(),
          keywords: tokenKeywords.get(token) || []
        })
      }

      const parentTerm = hierarchy.get(token)

      // Add other tokens from the same keyword as children
      tokens.forEach((otherToken, otherIndex) => {
        if (otherIndex !== index && (tokenCounts.get(otherToken) || 0) >= 1) {
          if (!parentTerm.children.has(otherToken)) {
            parentTerm.children.set(otherToken, {
              token: otherToken,
              count: 0,
              keywords: []
            })
          }
          const childTerm = parentTerm.children.get(otherToken)
          childTerm.count++
          if (!childTerm.keywords.includes(row.keyword)) {
            childTerm.keywords.push(row.keyword)
          }
        }
      })
    })
  })

  // Convert to array and sort
  const result = Array.from(hierarchy.values())
    .filter(term => term.count >= 2) // Only show terms that appear multiple times
    .map(term => ({
      ...term,
      children: Array.from(term.children.values())
        .filter(child => child.count >= 1)
        .sort((a, b) => b.count - a.count)
        .slice(0, 10) // Limit children
    }))
    .sort((a, b) => b.count - a.count)
    .slice(0, 15)

  termsHierarchy.value = result
}

function isTermSelected(term: string, isChild: boolean = false, parentTerm?: string): boolean {
  if (!selectedTermInfo.value) return false
  return selectedTermInfo.value.term === term && 
         selectedTermInfo.value.isChild === isChild &&
         selectedTermInfo.value.parent === parentTerm
}

function toggleTerm(term: string, parentTerm?: string) {
  const isChild = !!parentTerm
  
  // Find the term data
  let termData: any
  if (isChild) {
    // Find parent and then child
    const parent = termsHierarchy.value.find(t => t.token === parentTerm)
    if (!parent) return
    termData = parent.children?.find((c: any) => c.token === term)
    if (!termData) return
    // Toggle parent expansion when clicking child
    parent.expanded = true
  } else {
    // Find parent term
    termData = termsHierarchy.value.find(t => t.token === term)
    if (!termData) return
    // Toggle expansion state for parent
    termData.expanded = !termData.expanded
  }

  // Check if this exact term (with parent context) is already selected
  const isAlreadySelected = isTermSelected(term, isChild, parentTerm)
  
  if (isAlreadySelected) {
    // Deselect this term (but keep keyword selections)
    selectedTerms.value = []
    selectedTermInfo.value = null
  } else {
    // Clear all previous term selections
    selectedTerms.value = []
    selectedTermInfo.value = null
    
    // Select only this term (without auto-selecting keywords)
    selectedTerms.value.push(term)
    selectedTermInfo.value = { term, isChild, parent: parentTerm }
  }
}

async function refreshKeyword(keyword: string) {
  if (refreshingKeyword.value === keyword) return
  refreshingKeyword.value = keyword
  try {
    const response = await axios.post(
      '/api/keywords/detail-metrics',
      { keywords: [keyword], country: props.list.country || 'US', list_id: props.list?.list_id || null },
      { headers: { Authorization: `Bearer ${getAuthToken()}` } }
    )
    if (response.data?.success && response.data.data?.length) {
      const updated = response.data.data[0] as KeywordRow
      const idx = keywordMetrics.value.findIndex(k => k.keyword === keyword)
      if (idx !== -1) keywordMetrics.value[idx] = updated
    }
  } catch (e) {
    console.error('Failed to refresh keyword:', e)
  } finally {
    refreshingKeyword.value = null
  }
}

function formatNumber(v: number): string {
  if (v >= 1_000_000) return `${(v / 1_000_000).toFixed(1)}M`
  if (v >= 1_000) return `${(v / 1_000).toFixed(1)}K`
  return `${v}`
}

function formatCurrency(v: number): string {
  return v.toFixed(2)
}

function formatDate(s: string): string {
  const d = new Date(s)
  return isNaN(d.getTime()) ? '-' : d.toLocaleDateString()
}

const getAuthToken = () => localStorage.getItem('token') || ''

// Notification system
const showNotification = (message: string, type: 'info' | 'success' | 'error' = 'info') => {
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

function getCompetitorPressurePercent(pressure: number | string | null): number {
  const level = getCompetitorPressureLevel(pressure)
  if (typeof pressure === 'number') return Math.max(0, Math.min(pressure * 100, 100))
  // Fallback for label-only values
  if (level === 'low') return 25
  if (level === 'medium') return 50
  if (level === 'high') return 75
  return 0
}

function getCompetitorPressureLevel(pressure: number | string | null): 'low' | 'medium' | 'high' | 'unknown' {
  if (pressure == null) return 'unknown'
  if (typeof pressure === 'number') {
    if (pressure < 0.34) return 'low'
    if (pressure < 0.67) return 'medium'
    return 'high'
  }
  const p = String(pressure).toLowerCase()
  if (p.includes('low')) return 'low'
  if (p.includes('medium')) return 'medium'
  if (p.includes('high')) return 'high'
  return 'unknown'
}

function getCompetitorPressureDisplay(pressure: number | string | null): string {
  if (typeof pressure === 'number') return `${Math.round(pressure * 100)}%`
  const level = getCompetitorPressureLevel(pressure)
  if (level === 'unknown') return '-'
  return level.charAt(0).toUpperCase() + level.slice(1)
}

async function handleIncludeRelatedChange() {
  isLoading.value = true
  await fetchDetailMetrics()
  buildTermsHierarchy()
  isLoading.value = false
}

function handleRowClick(keyword: string, event: Event) {
  // If clicked on checkbox or refresh button, don't emit keyword-clicked
  const target = event.target as HTMLElement
  if (target.closest('input[type="checkbox"]') || target.closest('button')) {
    return
  }
  
  // Emit keyword clicked event for fetching detailed data
  emit('keyword-clicked', keyword)
}

function toggleKeywordSelection(keyword: string, event?: Event) {
  if (event && event.target !== event.currentTarget) return // Ignore if clicked on checkbox directly
  
  const index = selectedKeywords.value.indexOf(keyword)
  if (index === -1) {
    selectedKeywords.value.push(keyword)
  } else {
    selectedKeywords.value.splice(index, 1)
  }
}

function toggleAllKeywords(event: Event) {
  const target = event.target as HTMLInputElement
  if (target.checked) {
    selectedKeywords.value = filteredKeywords.value.map(k => k.keyword)
  } else {
    selectedKeywords.value = []
  }
}

// Helper functions for content creation (same as TopicalMaps)
const createArticleRecord = async (title: string, keywords: string[]) => {
  const createdOn = getFormattedDate()
  const count = keywords.length
  const userName = authStore.user?.name || 'Unknown User'
  const userEmail = authStore.user?.email || 'unknown@example.com'

  try {
    console.log('Creating article record with data:', {
      keywords,
      title,
      status: "Needs review",
      word_count: count,
      assignee_name: userName,
      assignee_email: userEmail,
      created_on: createdOn,
      folder_id: selectedFolder.value?.id || null
    })

    const response = await axios.post('/api/article', {
      keywords: keywords,
      title: title,
      status: "Needs review",
      word_count: count,
      assignee_name: userName,
      assignee_email: userEmail,
      created_on: createdOn,
      folder_id: selectedFolder.value?.id || null
    }, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })

    console.log('Article created successfully:', response.data)
    return response.data
  } catch (error) {
    console.error('Error creating article record:', error)
    if (error.response) {
      // Server responded with error status
      console.error('Error response data:', error.response.data)
      console.error('Error response status:', error.response.status)
      throw new Error(`Server error: ${error.response.status} - ${error.response.data?.message || error.response.statusText}`)
    } else if (error.request) {
      // Request was made but no response received
      console.error('No response received:', error.request)
      throw new Error('No response from server. Please check your connection.')
    } else {
      // Something else happened
      throw new Error(`Failed to create article: ${error.message}`)
    }
  }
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
      confirmButton: 'bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-300 disabled:opacity-50 disabled:cursor-not-allowed',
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

const generateArticleWithAi = async (keywords: string[], title: string, contentType: string) => {
  return await apiGenerateArticleWithAi(keywords, title, contentType, getAuthToken())
}

const saveArticle = async (keyWordsData: any, contentBlog: string, contentGeniusId: number, keywords: string[], contentType: string) => {
  return await apiSaveArticle(keyWordsData, contentBlog, contentGeniusId, keywords, contentType, getAuthToken())
}

const getRelatedKeywords = async (keywords: string[], location: string = 'United States') => {
  return await apiFetchRelatedKeywords(keywords, 'English', location, getAuthToken())
}

const getFormatedKeyWords = (apiResponse: any) => {
  console.log('getFormatedKeyWords input:', apiResponse)

  // Handle API response structure
  let data = apiResponse
  if (apiResponse && apiResponse.data && Array.isArray(apiResponse.data)) {
    data = apiResponse.data
  } else if (!Array.isArray(apiResponse)) {
    console.warn('Invalid keyword data format:', apiResponse)
    return { relatedKeywords: [], suggestedKeywords: [] }
  }

  const relatedKeywords: any[] = []
  const suggestedKeywords: any[] = []

  data.forEach((item: any) => {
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

// Fetch folders for article creation
async function fetchFolders() {
  try {
    console.log('Fetching folders...')
    const userId = authStore.user?.id
    const response = await axios.get(`/api/folders?user_id=${userId}`, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })
    
    console.log('Folders API response:', response.data)
    
    if (response.data.success) {
      folders.value = response.data.data || []
      console.log('Folders loaded:', folders.value)
      // Set default folder if available
      if (folders.value.length > 0) {
        selectedFolder.value = folders.value[0]
        console.log('Default folder set:', selectedFolder.value)
      }
    } else {
      console.error('API returned success: false', response.data)
    }
  } catch (error) {
    console.error('Failed to fetch folders:', error)
    notificationStore.error('Failed to load folders', 5000)
  }
}

// Show folder selection modal
function showFolderSelection() {
  if (selectedKeywords.value.length === 0) {
    notificationStore.error('Please select keywords first', 5000)
    return
  }
  showFolderModal.value = true
  isCreationComplete.value = false
  createdArticlesData.value = {}
}

// Close modal
function closeModal() {
  if (isCreatingArticles.value) {
    // Don't close modal while creating articles
    return
  }
  showFolderModal.value = false
  isCreationComplete.value = false
  isCreatingArticles.value = false
  viewingArticleId.value = null
}

// Remove keyword from selection
function removeKeyword(index: number) {
  selectedKeywords.value.splice(index, 1)
}

// View article in new tab
async function viewArticle(articleData: any) {
  if (!articleData || !articleData.articleId) {
    notificationStore.error('Article data not found', 5000)
    return
  }

  viewingArticleId.value = articleData.keyword || 'unknown'
  
  try {
    // Store article data in sessionStorage to pass to Content Genius
    // sessionStorage.setItem('openArticle', JSON.stringify({
    //   articleId: articleData.articleId,
    //   title: articleData.title,
    //   keywords: articleData.keywords,
    //   keywordData: articleData.keywordData,
    //   fromKeywordResearch: true
    // }))

    // Open Content Genius in a new tab
    const contentGeniusUrl = '/dashboard/content/content-genius'
    window.open(contentGeniusUrl, '_blank')
    
    // Reset loading state after a delay
    setTimeout(() => {
      viewingArticleId.value = null
    }, 1000)
    
  } catch (error) {
    console.error('Error opening article:', error)
    notificationStore.error('Failed to open article', 5000)
    viewingArticleId.value = null
  }
}

// View all articles in Content Genius
function viewAllArticles() {
  // Navigate to Content Genius to see all created articles
  router.push('/dashboard/content/content-genius')
  // Close the modal
  closeModal()
}

// Create separate articles for each keyword
async function createArticle() {
  if (selectedKeywords.value.length === 0) return
  
  // Show folder selection modal first
  showFolderSelection()
}

// Handle folder selection and create articles
async function handleCreateArticles() {
  if (!selectedFolder.value) {
    notificationStore.error('Please select a folder before creating articles', 5000)
    return
  }
  
  if (selectedKeywords.value.length === 0) return
  
  // Check authentication
  const token = getAuthToken()
  if (!token) {
    notificationStore.error('Authentication token not found. Please log in again.', 5000)
    return
  }
  
  // Ask user to select content type (radio list)
  const contentType = await chooseContentTypeSimple()
  if (!contentType) {
    return // User cancelled
  }
  
  console.log('Starting article creation process...')
  console.log('Selected keywords:', selectedKeywords.value)
  console.log('Selected folder:', selectedFolder.value)
  console.log('Content type:', contentType)
  console.log('Auth token exists:', !!token)
  
  isCreatingArticles.value = true
  // Keep modal open during article creation
  
  // Initialize progress
  creationProgress.value = {
    current: 0,
    total: selectedKeywords.value.length,
    currentTitle: ''
  }
  
  try {
    const createdArticles = []
    
    // Create separate article for each keyword
    for (let i = 0; i < selectedKeywords.value.length; i++) {
      const keyword = selectedKeywords.value[i]
      
      try {
        // Update progress
        creationProgress.value.current = i
        creationProgress.value.currentTitle = keyword
        
        // Create article record for single keyword
        const title = `Article about ${keyword}`
        const createdArticle = await createArticleRecord(title, [keyword])
        const articleId = createdArticle.data.id
        
        // Get related keywords for richer content
        const keywordData = await getRelatedKeywords([keyword])
        const formattedKeywords = getFormatedKeyWords(keywordData)
        
        // Generate AI article with content type
        const article = await generateArticleWithAi([keyword], title, contentType)
        
        // Save article content with content type
        await saveArticle(formattedKeywords, article.blog, articleId, [keyword], contentType)

        // Get content optimization score, save analysis, and update the article
        try {
          const optimizationData = await apiGetContentOptimization(
            article.blog || '',
            title,
            article.meta_description || '',
            keyword || '',
            [keyword],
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
              title: title,
              keywords: [keyword],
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
        
        createdArticles.push({
          id: articleId,
          title: title,
          keywords: [keyword]
        })
        
        // Store created article data for the keyword
        createdArticlesData.value[keyword] = {
          articleId: articleId,
          title: title,
          keywords: [keyword],
          content: article.blog,
          keywordData: formattedKeywords,
          keyword: keyword
        }
        
        // Update progress
        creationProgress.value.current = i + 1
        
      } catch (error) {
        console.error(`Failed to create article for keyword "${keyword}":`, error)
        notificationStore.error(`Failed to create article for "${keyword}": ${error.message}`, 5000)
        
        // Update progress even on error
        creationProgress.value.current = i + 1
      }
    }
    
    if (createdArticles.length > 0) {
      notificationStore.success(`Successfully created ${createdArticles.length} article(s)`, 5000)
      isCreationComplete.value = true
    } else {
      notificationStore.error('No articles were created successfully', 5000)
    }
    
  } catch (error) {
    console.error('Failed to create articles:', error)
    notificationStore.error('Failed to create articles', 5000)
  } finally {
    isCreatingArticles.value = false
    creationProgress.value = {
      current: 0,
      total: 0,
      currentTitle: ''
    }
  }
}

// Legacy createArticle function (keeping for backward compatibility)
async function createArticleLegacy() {
  if (selectedKeywords.value.length === 0) return
  
  // Ask user to select content type (radio list)
  const contentType = await chooseContentTypeSimple()
  if (!contentType) {
    return // User cancelled
  }
  
  const keywords = selectedKeywords.value
  const title = `Article about ${keywords.join(', ')}`
  const contentKey = keywords.join('|')
  
  // Prevent duplicate creation
  if (creatingContent.value[contentKey]) {
    showNotification('Article is already being created', 'info')
    return
  }
  
  // Set creating state
  creatingContent.value[contentKey] = true
  
  try {
    showNotification('Creating article...', 'info')
    
    // Create article record
    const createdArticle = await createArticleRecord(title, keywords)
    const articleId = createdArticle.data.id

    // Generate AI article content with content type
    const article = await generateArticleWithAi(keywords, title, contentType)

    // Get related keywords for richer content
    console.log('Fetching related keywords for article creation...')
    const keywordData = await getRelatedKeywords(keywords)
    console.log('Related keywords API response:', keywordData)

    const formattedKeywords = getFormatedKeyWords(keywordData)
    console.log('Formatted keywords:', formattedKeywords)

    // Save article content with content type
    await saveArticle(formattedKeywords, article.blog, articleId, keywords, contentType)

    showNotification('Article created successfully!', 'success')

    // Store article data in sessionStorage to pass to Content Genius
    // sessionStorage.setItem('openArticle', JSON.stringify({
    //   articleId: articleId,
    //   title: title,
    //   keywords: keywords,
    //   keywordData: formattedKeywords,
    //   fromKeywordResearch: true
    // }))

    // console.log('Opening article in Content Genius with data:', {
    //   articleId: articleId,
    //   title: title,
    //   keywords: keywords,
    //   keywordData: formattedKeywords
    // })

    // Navigate to Content Genius
    router.push('/dashboard/content/content-genius')
    
  } catch (error) {
    console.error('Error creating article:', error)
    showNotification('Failed to create article', 'error')
  } finally {
    // Clear creating state
    delete creatingContent.value[contentKey]
  }
}
</script>

<style scoped>
/* Custom scrollbar styling */
.scrollbar-thin::-webkit-scrollbar {
  height: 6px;
  width: 6px;
}

.scrollbar-thin::-webkit-scrollbar-track {
  background: #1a1a2e;
  border-radius: 3px;
}

.scrollbar-thin::-webkit-scrollbar-thumb {
  background: #4a5568;
  border-radius: 3px;
}

.scrollbar-thin::-webkit-scrollbar-thumb:hover {
  background: #5a6578;
}

/* Pagination styles to match OnpageAudit.vue */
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
</style>

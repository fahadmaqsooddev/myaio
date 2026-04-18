<template >
  <!-- Keep result/detail routes working -->
  <KeywordResearchResult
    v-if="selectedKeyword"
    :keyword="selectedKeyword"
    @back="selectedKeyword = null"
  />

  <KeywordResearchDetail
    v-else-if="selectedDetailList!=null && selectedDetailList.keywords>1"
    v-model:list="selectedDetailList"
    @back="handleBackFromDetail"
    @keyword-clicked="handleKeywordClick"
  />

  <!-- Main container (History table visible, search kept) -->
  <OverlappingContentWrapper
    v-else
    header-style="pb-52 pt-1 px-5"
    content-style="pb-52 px-5"
    
    @click="closeMenu"
  >
    <template #header>
      <SiteMetricsSearch
        :consumed="apiData.quota.used"
        :total="apiData.quota.total"
        label="Quota:"
        :show-country-selector="false"
      />

      <!-- ===== HERO + SEARCH (ACTIVE) ===== -->
      <div class="mx-auto text-center min-w-[60vw] ">
        <h1 class="text-3xl font-semibold mb-2">Explore Thousands of Keywords</h1>
        <p class="text-gray-400">
          Simplify keyword research with Search Volume, CPCs,<br/>
          Keyword Difficulty and other essential metrics
        </p>
        <div class="w-full mx-auto bg-[#16162A] rounded-xl shadow px-8 py-4 flex flex-col gap-4 items-stretch">
          <TargetKeywordsInput
            v-model="keyword"
            placeholder="Enter one or more keywords separated by commas"
            bg-class="bg-white"
            color="#4c4c4c"
            :max-items="200"
            @exceeded="handleKeywordLimitExceeded"
          />
          <div class="flex flex-row items-center justify-end gap-4 flex-wrap">
            <a-upload :before-upload="handleFileUpload" accept=".csv,.txt" :show-upload-list="false" class="hidden">
              <a-button type="link" class="text-[#2d6cca] flex items-center gap-2 p-0 h-auto">
                <svg aria-hidden="true" focusable="false" data-prefix="fal" data-icon="file-arrow-up" class="svg-inline--fa fa-file-arrow-up icon_C9ajB w-3" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><path fill="currentColor" d="M320 480L64 480c-17.7 0-32-14.3-32-32L32 64c0-17.7 14.3-32 32-32l128 0 0 112c0 26.5 21.5 48 48 48l112 0 0 256c0 17.7-14.3 32-32 32zM240 160c-8.8 0-16-7.2-16-16l0-111.5c2.8 .7 5.4 2.1 7.4 4.2L347.3 152.6c2.1 2.1 3.5 4.6 4.2 7.4L240 160zM64 0C28.7 0 0 28.7 0 64L0 448c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-284.1c0-12.7-5.1-24.9-14.1-33.9L254.1 14.1c-9-9-21.2-14.1-33.9-14.1L64 0zM208 278.6l52.7 52.7c6.2 6.2 16.4 6.2 22.6 0s6.2-16.4 0-22.6l-80-80c-6.2-6.2-16.4-6.2-22.6 0l-80 80c-6.2 6.2-6.2 16.4 0 22.6s16.4 6.2 22.6 0L176 278.6 176 400c0 8.8 7.2 16 16 16s16-7.2 16-16l0-121.4z"></path></svg>
                Import from file
              </a-button>
            </a-upload>
            <div class="flex items-center gap-3 ">
              <CountrySelector  v-model="apiData.country" :enabledFlags="true" :enabledCountryCode="false"/>
              <button @click="handleSearch" :disabled="!keyword.trim() || isSearching" type="primary" class="bg-gradient-to-r from-[#2297FC] to-[#8448C8] !disabled:opacity-100  disabled:opacity-50 border-none text-white font-semibold px-6 py-2 rounded-lg text-base flex items-center gap-2  disabled:cursor-not-allowed">
                <svg v-if="isSearching" class="animate-spin h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <svg v-else aria-hidden="true" focusable="false" data-prefix="fal" data-icon="magnifying-glass" class="svg-inline--fa fa-magnifying-glass searchIcon_Q4MnU w-3" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M384 208A176 176 0 1 0 32 208a176 176 0 1 0 352 0zM343.3 366C307 397.2 259.7 416 208 416C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208c0 51.7-18.8 99-50 135.3L507.3 484.7c6.2 6.2 6.2 16.4 0 22.6s-16.4 6.2-22.6 0L343.3 366z"></path></svg>
                {{ isSearching ? 'Searching...' : 'Search' }}
              </button>
            </div>
          </div>
        </div>
      </div>
      <!-- ===== /HERO + SEARCH ===== -->
    </template>

    <template #content>
      <!-- History Table (only visible table) -->
      <div class="max-w-[60vw] mx-auto bg-[#131327] rounded-lg border-gray-900 overflow-hidden mt-10">
        <!-- Tabs and Search -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 px-6 pt-4 pb-2">
          <!-- Tabs -->
          <TabsSwitch
            v-model:activeTab="activeTab"
            :tabs="[
              { key: 'lists', name: 'Keywords List' },
              { key: 'history', name: 'Search History' }
            ]"
            activeClass="border-purple-600 text-gray-500"
          />

          <!-- History search -->
          <div v-if="activeTab === 'history'" class="flex gap-2 mb-3">
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
              </div>
              <input
                v-model="listSearch"
                type="text"
                placeholder="Search History"
                class="pl-8 w-64 py-2 border border-[#515151] bg-[#131327] text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-sm"
              />
            </div>
          </div>

          <!-- Lists search and Create button -->
          <div v-else-if="activeTab === 'lists'" class="flex gap-2 mb-3">
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
              </div>
              <input
                v-model="listSearch"
                type="text"
                placeholder="Search Lists"
                class="pl-8 w-64 py-2 border border-[#515151] bg-[#131327] text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-sm"
              />
            </div>
            <button
              class="px-4 py-2 rounded-lg bg-gradient-to-r from-[#2297FC] to-[#8448C8] !disabled:opacity-100  disabled:opacity-50 text-white transition-colors"
              @click="() => { editingRecord = null; showListModal = true }"
            >
              Create List
            </button>
          </div>
        </div>

        <!-- Loading State -->
        <div v-if="isLoadingHistory" class="text-center py-12">
          <div class="mx-auto h-8 w-8 text-gray-400">
            <svg class="animate-spin" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
          </div>
          <p class="mt-2 text-sm text-gray-500">Loading...</p>
        </div>

        <!-- Empty State -->
        <div v-else-if="!isLoadingHistory && currentTableData.length === 0" class="text-center py-12">
          <div class="mx-auto h-12 w-12 text-gray-400">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
          </div>
          <h3 class="mt-2 text-sm font-medium text-gray-900">{{ activeTab === 'lists' ? 'No keyword lists' : 'No search history' }}</h3>
          <p v-if="activeTab === 'history'" class="mt-1 text-sm text-gray-500">Start searching for keywords to see your history here.</p>
        </div>

        <!-- History table -->
        <div v-else-if="!isLoadingHistory && activeTab === 'history'" class="overflow-x-auto">
          <table class="min-w-full divide-y border-[#2E2F40]">
            <thead class="bg-[#18182C]">
              <tr>
                <th
                  v-for="col in currentTableHeader"
                  :key="col.id"
                  class="px-6 py-2 text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap"
                  :class="col.align === 'right' ? 'text-right' : 'text-left'"
                >
                  {{ col.name }}
                </th>
                <th class="px-6 py-2 text-right text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Actions</th>
              </tr>
            </thead>

            <tbody class="bg-[#131327] divide-y divide-gray-900">
              <tr
                v-for="row in paginatedHistoryData"
                :key="row.id"
                class="hover:bg-[#2A2A3C] cursor-pointer transition-colors"
              >
                <td
                  v-for="col in currentTableHeader"
                  :key="`${row.id}-${col.id}`"
                  class="px-6 py-2 text-sm text-[#FFFFFF]"
                  :class="col.align === 'right' ? 'text-right' : ''"
                >
                  {{ row[col.dataIndex] }}
                </td>

                <!-- actions -->
                <td class="px-6 py-2 text-right" @click.stop>
                  <div class="flex items-center justify-end gap-4">
                    <button
                      class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2"
                      @click="viewList(row.id)"
                      :disabled="loadingViewId === row.id"
                    >
                      <svg v-if="loadingViewId === row.id" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                      </svg>
                      {{ loadingViewId === row.id ? 'Loading...' : 'View' }}
                    </button>

                    <div class="relative">
                      <button class="p-2 text-gray-400 hover:text-gray-200 transition-colors" @click.stop="toggleRowMenu(row.id)">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                          <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                          <path d="M10 4a2 2 0 100-4 2 2 0 000 4z" />
                          <path d="M10 20a2 2 0 100-4 2 2 0 000 4z" />
                        </svg>
                      </button>
                      <div
                        v-if="openMenuId === row.id"
                        class="absolute flex flex-col right-0 top-[-70px] w-48 bg-[#18182C] border border-gray-700 rounded-lg shadow-lg z-10"
                        @click.stop
                      >
                        <button class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 flex items-center gap-2" @click="deleteList(row.id); toggleRowMenu(row.id)">
                          <DeleteOutlined/>Delete
                        </button>
                      </div>
                    </div>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>

          <!-- Pagination for History -->
          <div class="paginationContainer_tVixD">
            <div class="flex justify-between items-center w-full px-2 py-4">
              <!-- Total results info -->
              <span class="ant-pagination-total-text text-[#A3A4A4] text-xs">
                {{ historyStart }}–{{ historyEnd }} of {{ filteredHistory.length }} results shown
              </span>

              <!-- Pagination controls -->
              <ul class="ant-pagination pagination_owuk8 flex items-center space-x-1" 
                  v-if="historyTotalPages > 1">
                <!-- Previous Button -->
                <li class="ant-pagination-prev" 
                    :class="{ 'opacity-50 pointer-events-none': historyCurrentPage === 1 }">
                  <button class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C] text-gray-400"
                          @click="goToHistoryPage(historyCurrentPage - 1)">
                    <svg viewBox="64 64 896 896" width="14" height="14" fill="currentColor">
                      <path d="M724 218.3V141c0-6.7-7.7-10.4-12.9-6.3L260.3 486.8a31.86 31.86 0 000 50.3l450.8 352.1c5.3 4.1 12.9.4 12.9-6.3v-77.3c0-4.9-2.3-9.6-6.1-12.6l-360-281 360-281.1c3.8-3 6.1-7.7 6.1-12.6z"></path>
                    </svg>
                  </button>
                </li>

                <!-- Page Numbers -->
                <li v-for="page in historyVisiblePages" :key="page"
                    class="ant-pagination-item cursor-pointer text-sm px-2 py-1 rounded"
                    :class="{
                      'bg-[#2B82F7] text-white': page === historyCurrentPage,
                      'text-gray-400 hover:bg-[#2A2A3C]': page !== historyCurrentPage,
                      'pointer-events-none': page === '...'
                    }"
                    @click="page !== '...' && goToHistoryPage(page)">
                  {{ page }}
                </li>

                <!-- Next Button -->
                <li class="ant-pagination-next"
                    :class="{ 'opacity-50 pointer-events-none': historyCurrentPage === historyTotalPages }">
                  <button class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C] text-gray-400"
                          @click="goToHistoryPage(historyCurrentPage + 1)">
                    <svg viewBox="64 64 896 896" width="14" height="14" fill="currentColor">
                      <path d="M765.7 486.8L314.9 134.7A7.97 7.97 0 00302 141v77.3c0 4.9 2.3 9.6 6.1 12.6l360 281.1-360 281.1c-3.9 3-6.1 7.7-6.1 12.6V883c0 6.7 7.7 10.4 12.9 6.3l450.8-352.1a31.96 31.96 0 000-50.4z"></path>
                    </svg>
                  </button>
                </li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Lists table -->
        <div v-else-if="!isLoadingHistory && activeTab === 'lists'" class="overflow-x-auto">
          <table class="min-w-full divide-y border-[#2E2F40]">
            <thead class="bg-[#18182C]">
              <tr>
                <th v-for="col in currentTableHeader" :key="col.id" 
                    class="px-6 py-2 text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap" 
                    :class="col.align === 'right' ? 'text-right' : 'text-left'">
                  {{ col.name }}
                </th>
                <th class="px-6 py-2 text-right text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-[#131327] divide-y divide-gray-900">
              <tr v-for="row in paginatedListsData" :key="row.id" class="hover:bg-[#2A2A3C] cursor-pointer transition-colors">
                <td v-for="col in currentTableHeader" :key="`${row.id}-${col.id}`" 
                    class="px-6 py-2 text-sm text-[#FFFFFF]" 
                    :class="col.align === 'right' ? 'text-right' : ''">
                  {{ row[col.dataIndex] }}
                </td>
                <td class="px-6 py-2 text-right" @click.stop>
                  <div class="flex items-center justify-end gap-4">
                    <button
                      class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2"
                      @click="viewKeywordList(row.id)"
                      :disabled="loadingViewId === row.id"
                    >
                      <svg v-if="loadingViewId === row.id" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                      </svg>
                      {{ loadingViewId === row.id ? 'Loading...' : 'View' }}
                    </button>
                    <button class="px-4 py-2 rounded-lg border border-red-500 bg-transparent text-red-400 hover:bg-red-500/10 transition-colors" @click="deleteKeywordList(row.id)">Delete</button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>

          <!-- Pagination for Lists -->
          <div class="paginationContainer_tVixD">
            <div class="flex justify-between items-center w-full px-2 py-4">
              <!-- Total results info -->
              <span class="ant-pagination-total-text text-[#A3A4A4] text-xs">
                {{ listsStart }}–{{ listsEnd }} of {{ filteredLists.length }} results shown
              </span>

              <!-- Pagination controls -->
              <ul class="ant-pagination pagination_owuk8 flex items-center space-x-1" 
                  v-if="listsTotalPages > 1">
                <!-- Previous Button -->
                <li class="ant-pagination-prev" 
                    :class="{ 'opacity-50 pointer-events-none': listsCurrentPage === 1 }">
                  <button class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C] text-gray-400"
                          @click="goToListsPage(listsCurrentPage - 1)">
                    <svg viewBox="64 64 896 896" width="14" height="14" fill="currentColor">
                      <path d="M724 218.3V141c0-6.7-7.7-10.4-12.9-6.3L260.3 486.8a31.86 31.86 0 000 50.3l450.8 352.1c5.3 4.1 12.9.4 12.9-6.3v-77.3c0-4.9-2.3-9.6-6.1-12.6l-360-281 360-281.1c3.8-3 6.1-7.7 6.1-12.6z"></path>
                    </svg>
                  </button>
                </li>

                <!-- Page Numbers -->
                <li v-for="page in listsVisiblePages" :key="page"
                    class="ant-pagination-item cursor-pointer text-sm px-2 py-1 rounded"
                    :class="{
                      'bg-[#2B82F7] text-white': page === listsCurrentPage,
                      'text-gray-400 hover:bg-[#2A2A3C]': page !== listsCurrentPage,
                      'pointer-events-none': page === '...'
                    }"
                    @click="page !== '...' && goToListsPage(page)">
                  {{ page }}
                </li>

                <!-- Next Button -->
                <li class="ant-pagination-next"
                    :class="{ 'opacity-50 pointer-events-none': listsCurrentPage === listsTotalPages }">
                  <button class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C] text-gray-400"
                          @click="goToListsPage(listsCurrentPage + 1)">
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
    </template>
  </OverlappingContentWrapper>

  <!-- Keyword List Modal (disabled now) -->
  <KeywordListModal
    v-model="showListModal"
    :record="editingRecord"
    :loading="isCreatingList"
    @create="handleNewList"
    @update="handleUpdateList"
  />

  <!-- Toast -->
  <div v-if="showToast" class="fixed top-4 right-4 z-50 max-w-sm">
    <div :class="[
      'px-4 py-3 rounded-lg shadow-lg text-white font-medium',
      toastType === 'success' ? 'bg-green-500' : 'bg-red-500'
    ]">
      {{ toastMessage }}
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, h, watch, reactive, provide, onMounted } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();
import {
  SearchOutlined,
  // PlusOutlined,
  // EditOutlined,
  DeleteOutlined,
  MoreOutlined,
} from '@ant-design/icons-vue';
import axios from 'axios';
import { keywordApi } from '../../utils/api.js';

// Components still used
import CountrySelector from '../../common/CountrySelector.vue';
import KeywordResearchDetail from './KeywordResearchDetail.vue';
import KeywordResearchResult from './keywordResearchResult/KeywordResearchResult.vue';
import OverlappingContentWrapper from '../../common/OverlappingContentWrapper.vue';
import SiteMetricsSearch from '../site-metrics/SiteMetricsSearch.vue';
import TargetKeywordsInput from '../../common/TargetKeywordsInput.vue';
import TabsSwitch from '../../common/TabsSwitch.vue';
import KeywordListModal from '../../common/KeywordListModal.vue';

// ===== State =====
const keyword = ref('');
const showListModal = ref(false);
const editingRecord = ref<any|null>(null);
const openMenuId = ref(null);
const showToast = ref(false);
const toastMessage = ref('');
const toastType = ref<'success' | 'error'>('success');
const loadingViewId = ref<number | string | null>(null);
const isCreatingList = ref(false); // not used but kept if you re-enable modal
const isSearching = ref(false);
const isLoadingHistory = ref(false);

// Pagination state
const historyCurrentPage = ref(1);
const historyPerPage = ref(10);
const listsCurrentPage = ref(1);
const listsPerPage = ref(10);

// Keyword research data for single-keyword view
const keywordResearchData = ref(null);
const isLoadingKeywordData = ref(false);
provide('keywordResearchData', keywordResearchData);
provide('isLoadingKeywordData', isLoadingKeywordData);

// API data (only history now; country kept for search)
const apiData = reactive({
  quota: { used: 0, total: 0 },
  country: null as any,
  history: [] as any[],
  lists: [] as any[],
});

// ===== Tabs + Columns (history only) =====
const activeTab = ref<'history' | 'lists'>('lists');
const historyHeader = [
  { name: 'Keywords', id: 'query', dataIndex: 'query' },
];
const listsHeader = [
  { name: 'Name', id: 'name', dataIndex: 'name' },
  { name: 'Keywords', id: 'keywords', dataIndex: 'keywords', align: 'right' },
  { name: 'Country', id: 'country', dataIndex: 'country' },
  { name: 'Created', id: 'created_at', dataIndex: 'created_at' },
];

// Search filter (reusing name for minimal changes)
const listSearch = ref('');
const debounced = ref(listSearch.value);
watch(
  () => listSearch.value,
  (v, _old, onCleanup) => {
    const id = setTimeout(() => { debounced.value = v }, 300);
    onCleanup(() => clearTimeout(id));
  },
  { immediate: true }
);

// Filtered history
const filteredHistory = computed(() => {
  const q = (debounced.value ?? '').trim().toLowerCase();
  const data = apiData.history ?? [];
  if (!q) return data;
  return data.filter((r:any) => (r.query || '').toLowerCase().includes(q));
});

// Filtered lists
const filteredLists = computed(() => {
  const q = (debounced.value ?? '').trim().toLowerCase();
  const data = apiData.lists ?? [];
  if (!q) return data;
  return data.filter((r:any) => (r.name || '').toLowerCase().includes(q));
});

// Data/header bindings
const currentTableHeader = computed(() => activeTab.value === 'lists' ? listsHeader : historyHeader);
const currentTableData = computed(() => activeTab.value === 'lists' ? filteredLists.value : filteredHistory.value);

// History pagination computed properties
const historyTotalPages = computed(() => Math.ceil(filteredHistory.value.length / historyPerPage.value));
const paginatedHistoryData = computed(() => {
  const start = (historyCurrentPage.value - 1) * historyPerPage.value;
  const end = start + historyPerPage.value;
  return filteredHistory.value.slice(start, end);
});
const historyStart = computed(() => {
  if (filteredHistory.value.length === 0) return 0;
  return (historyCurrentPage.value - 1) * historyPerPage.value + 1;
});
const historyEnd = computed(() => {
  if (filteredHistory.value.length === 0) return 0;
  return Math.min(historyCurrentPage.value * historyPerPage.value, filteredHistory.value.length);
});
const historyVisiblePages = computed(() => {
  const total = historyTotalPages.value;
  const current = historyCurrentPage.value;
  const delta = 1;

  if (total <= 5) {
    return Array.from({ length: total }, (_, i) => i + 1);
  }

  const pages = [];
  pages.push(1);

  for (let i = Math.max(2, current - delta); i <= Math.min(total - 1, current + delta); i++) {
    pages.push(i);
  }

  if (total > 1) {
    pages.push(total);
  }

  const result:any[] = [];
  let prev = 0;
  for (const page of pages) {
    if (page - prev > 1) {
      result.push('...');
    }
    result.push(page);
    prev = page;
  }

  return [...new Set(result.filter(Boolean))];
});

// Lists pagination computed properties
const listsTotalPages = computed(() => Math.ceil(filteredLists.value.length / listsPerPage.value));
const paginatedListsData = computed(() => {
  const start = (listsCurrentPage.value - 1) * listsPerPage.value;
  const end = start + listsPerPage.value;
  return filteredLists.value.slice(start, end);
});
const listsStart = computed(() => {
  if (filteredLists.value.length === 0) return 0;
  return (listsCurrentPage.value - 1) * listsPerPage.value + 1;
});
const listsEnd = computed(() => {
  if (filteredLists.value.length === 0) return 0;
  return Math.min(listsCurrentPage.value * listsPerPage.value, filteredLists.value.length);
});
const listsVisiblePages = computed(() => {
  const total = listsTotalPages.value;
  const current = listsCurrentPage.value;
  const delta = 1;

  if (total <= 5) {
    return Array.from({ length: total }, (_, i) => i + 1);
  }

  const pages = [];
  pages.push(1);

  for (let i = Math.max(2, current - delta); i <= Math.min(total - 1, current + delta); i++) {
    pages.push(i);
  }

  if (total > 1) {
    pages.push(total);
  }

  const result:any[] = [];
  let prev = 0;
  for (const page of pages) {
    if (page - prev > 1) {
      result.push('...');
    }
    result.push(page);
    prev = page;
  }

  return [...new Set(result.filter(Boolean))];
});

// Selection for detail views
const selectedDetailId = ref<number | string | null>(null);
const selectedKeyword = ref<string | null>(null);
const tempHistoryList = ref<any>(null);
const tempListData = ref<any>(null);

const selectedDetailList = computed({
  get: () => {
    if (typeof selectedDetailId.value === 'string' && selectedDetailId.value.startsWith('history-')) {
      return tempHistoryList.value;
    }
    if (typeof selectedDetailId.value === 'string' && selectedDetailId.value.startsWith('list-')) {
      return tempListData.value;
    }
    return null;
  },
  set: (next) => {
    if (next == null) {
      selectedDetailId.value = null;
      tempHistoryList.value = null;
      tempListData.value = null;
      return;
    }
    if ((next as any).isHistoryView) {
      if (typeof selectedDetailId.value === 'string' && selectedDetailId.value.startsWith('history-')) {
        tempHistoryList.value = next;
      } else if (typeof selectedDetailId.value === 'string' && selectedDetailId.value.startsWith('list-')) {
        tempListData.value = next;
      }
      return;
    }
  }
});

// ===== UI helpers =====
function toggleRowMenu(id: number | string) {
  openMenuId.value = openMenuId.value === id ? null : id;
}
function closeMenu() { openMenuId.value = null; }

function showToastMessage(message: string, type: 'success' | 'error' = 'success') {
  toastMessage.value = message;
  toastType.value = type;
  showToast.value = true;
  setTimeout(() => { showToast.value = false; }, 3000);
}

function handleKeywordLimitExceeded(data: { max: number, count: number }) {
  showToastMessage(`Maximum ${data.max} keywords allowed. Only the first ${data.max} keywords will be processed.`, 'error');
}

// ===== Create List modal handlers =====
async function handleNewList(payload: any) {
  try {
    isCreatingList.value = true;
    const keywords = (payload.list || '')
      .split(/\r?\n/)
      .map((s: string) => s.trim())
      .filter(Boolean);
    const resp = await axios.post('/api/keywords/create-list', {
      name: payload.name,
      keywords,
      country: payload.country?.iso2 || 'US'
    }, { headers: { 'Authorization': `Bearer ${getAuthToken()}` } });
    if (resp.data?.success) {
      showToastMessage('List created successfully', 'success');
      showListModal.value = false;
      await fetchLists();
    } else {
      throw new Error(resp.data?.message || 'Failed to create list');
    }
  } catch (e: any) {
    console.error(e);
    showToastMessage(e.message || 'Failed to create list', 'error');
  } finally {
    isCreatingList.value = false;
  }
}

async function handleUpdateList(_payload: any) {
  // Not required for now; keep placeholder to satisfy modal events
  showToastMessage('Update not implemented yet', 'error');
}

// ===== Lifecycle =====
onMounted(() => {
  fetchHistory();
  fetchLists();
});

// Delete (history only)
async function deleteList(id: number | string) {
  if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) return;

  try {
    const response = await axios.delete('/api/keywords/delete-history', {
      data: { history_id: id },
      headers: { 'Authorization': `Bearer ${getAuthToken()}` }
    });

    if (response.data.success) {
      apiData.history = apiData.history.filter((l: any) => l.id !== id);
      showToastMessage('Search history deleted successfully', 'success');
      openMenuId.value = null;
    } else {
      throw new Error(response.data.message || 'Failed to delete search history');
    }
  } catch (error: any) {
    console.error('Failed to delete:', error);
    const errorMessage = error.response?.data?.message || error.message || 'Failed to delete item';
    showToastMessage(`Error: ${errorMessage}`, 'error');
  }
}

// Lists API
async function fetchLists() {
  try {
    const resp = await axios.get('/api/keywords/lists', { headers: { 'Authorization': `Bearer ${getAuthToken()}` } });
    apiData.lists = (resp.data?.data || []).map((l:any) => ({
      id: l.id,
      name: l.name,
      keywords: l.keywords,
      country: l.country,
      created_at: l.created_at,
    }));
  } catch (e) {
    console.error('Failed to fetch lists', e);
    apiData.lists = [];
  }
}

async function deleteKeywordList(id: number | string) {
  if (!confirm('Delete this keyword list?')) return;
  try {
    const resp = await axios.delete('/api/keywords/delete-list', { data: { list_id: id }, headers: { 'Authorization': `Bearer ${getAuthToken()}` } });
    if (resp.data?.success) {
      apiData.lists = apiData.lists.filter((l:any) => l.id !== id);
      showToastMessage('Keyword list deleted', 'success');
    } else {
      throw new Error(resp.data?.message || 'Failed to delete list');
    }
  } catch (e:any) {
    console.error(e);
    showToastMessage(e.message || 'Failed to delete list', 'error');
  }
}

async function viewKeywordList(id: number) {
  if (loadingViewId.value === id) return;

  const list = apiData.lists.find((l:any) => l.id === id);
  if (!list) {
    showToastMessage('Keyword list not found', 'error');
    return;
  }

  loadingViewId.value = id;
  const timeoutId = setTimeout(() => {
    if (loadingViewId.value === id) {
      loadingViewId.value = null;
      showToastMessage('Request timed out. Please try again.', 'error');
    }
  }, 30000);

  try {
    // Get the keywords from the list
    const listResponse = await axios.post('/api/keywords/list-keywords', {
      list_id: id
    }, {
      headers: { 'Authorization': `Bearer ${getAuthToken()}` }
    });

    if (!listResponse.data.keywords || listResponse.data.keywords.length === 0) {
      throw new Error('No keywords found in the list');
    }

    // Extract keywords from the list response
    const keywordArray = listResponse.data.keywords;
    const keywordCount = keywordArray.length;

    // Clear loading state first
    clearTimeout(timeoutId);
    loadingViewId.value = null;

    if (keywordCount === 1) {
      // Single keyword -> result page (same logic as search history)
      const singleKeyword = keywordArray[0];
      selectedKeyword.value = singleKeyword;
      keywordResearchData.value = null;
      isLoadingKeywordData.value = true;

      try {
        const response = await axios.post('/api/keywords/fetch-data', {
          keywords: singleKeyword,
          country: list.country || 'US'
        }, {
          headers: { 'Authorization': `Bearer ${getAuthToken()}` }
        });

        if (response.data.success) {
          keywordResearchData.value = response.data.data?.[0] || response.data.data;
        } else {
          throw new Error(response.data.message || 'Failed to fetch keyword data');
        }
      } catch (error) {
        console.error('Failed to fetch keyword data:', error);
        showToastMessage('Failed to load keyword data. Please try again.', 'error');
        selectedKeyword.value = null;
      } finally {
        isLoadingKeywordData.value = false;
      }
    } else {
      // Multiple keywords -> detail page (same logic as search history)
      selectedDetailId.value = `list-${id}`;
      
      selectedDetailList.value = {
        id: `list-${id}`,
        list_id: id,
        name: `List: ${list.name}`,
        country: list.country || 'US',
        keywords: keywordCount,
        query: list.name,
        searchResults: keywordArray.map((kw: string) => ({ keyword: kw })),
        isHistoryView: true
      };
    }
    
  } catch (error) {
    console.error('Failed to view keyword list:', error);
    showToastMessage('Failed to load keyword list data. Please try again.', 'error');
    clearTimeout(timeoutId);
    loadingViewId.value = null;
  }
}

// View (history only)
async function viewList(id: number) {
  if (loadingViewId.value === id) return;

  loadingViewId.value = id;
  const timeoutId = setTimeout(() => {
    if (loadingViewId.value === id) {
      loadingViewId.value = null;
      showToastMessage('Request timed out. Please try again.', 'error');
    }
  }, 30000);

  try {
    const historyItem = apiData.history.find((h: any) => h.id === id);
    if (!historyItem) {
      showToastMessage('Search history not found', 'error');
      return;
    }

    const keywordCount = historyItem.keyword_count || 1;

    if (keywordCount === 1) {
      // Single keyword -> result page (via fetch-data to avoid duplicate history)
      selectedKeyword.value = historyItem.query;
      keywordResearchData.value = null;
      isLoadingKeywordData.value = true;

      try {
        const response = await axios.post('/api/keywords/fetch-data', {
          keywords: historyItem.query,
          country: historyItem.country || 'US'
        }, {
          headers: { 'Authorization': `Bearer ${getAuthToken()}` }
        });

        if (response.data.success) {
          keywordResearchData.value = response.data.data?.[0] || response.data.data;
        } else {
          throw new Error(response.data.message || 'Failed to fetch keyword data');
        }
      } catch (error) {
        console.error('Failed to fetch keyword data:', error);
        showToastMessage('Failed to load keyword data. Please try again.', 'error');
        selectedKeyword.value = null;
      } finally {
        isLoadingKeywordData.value = false;
      }
    } else {
      // Multi keyword -> detail page (no extra API call)
      const keywordArray = (historyItem.query || '')
        .split(',')
        .map((k: string) => k.trim())
        .filter((k: string) => k);

      // Clear loading state first
      clearTimeout(timeoutId);
      loadingViewId.value = null;

      // Set the detail ID first, then the data
      selectedDetailId.value = `history-${id}`;

      selectedDetailList.value = {
        id: `history-${id}`,
        name: `Search: ${historyItem.query}`,
        country: historyItem.country || 'US',
        keywords: keywordCount,
        query: historyItem.query,
        searchResults: keywordArray.map((kw: string) => ({ keyword: kw })),
        isHistoryView: true
      };
    }
  } catch (error) {
    console.error('Failed to view item:', error);
    showToastMessage('Failed to view item. Please try again.', 'error');
  } finally {
    clearTimeout(timeoutId);
    loadingViewId.value = null;
  }
}

// Back from detail
function handleBackFromDetail() {
  selectedDetailId.value = null;
  tempHistoryList.value = null;
}

// Shared (single keyword fetch for in-app clicks)
async function fetchSingleKeywordData(keyword: string, country?: string) {
  try {
    isLoadingKeywordData.value = true;
    keywordResearchData.value = null;
    const response = await axios.post('/api/keywords/fetch-data', {
      keywords: keyword,
      country: country || apiData.country?.iso2 || 'US'
    }, {
      headers: { 'Authorization': `Bearer ${getAuthToken()}` }
    });
    if (response.data.success) {
      keywordResearchData.value = response.data.data?.[0] || response.data.data;
    } else {
      showToastMessage(response.data.message || 'Failed to fetch keyword data', 'error');
      selectedKeyword.value = null;
    }
  } catch (e:any) {
    console.error('Single keyword fetch failed', e);
    showToastMessage('Failed to load keyword data', 'error');
    selectedKeyword.value = null;
  } finally {
    isLoadingKeywordData.value = false;
  }
}
function handleKeywordClick(keyword: string, fetchedData: any = null) {
  selectedKeyword.value = keyword;
  if (fetchedData) {
    keywordResearchData.value = fetchedData;
    isLoadingKeywordData.value = false;
  } else {
    fetchSingleKeywordData(keyword);
  }
}

// ===== Search (ACTIVE) =====
async function handleSearch() {
  if (!keyword.value.trim() || isSearching.value) return;

  const raw = keyword.value.trim();
  // Handle both comma-separated and newline-separated keywords
  const keywordArray = raw.split(/[,\n\r]+/).map(k => k.trim()).filter(k => k);
  if (!keywordArray.length) return;

  isSearching.value = true;

  try {
    if (keywordArray.length === 1) {
      // Single: show result page immediately with loader, and create history via /research
      selectedKeyword.value = keywordArray[0];
      keywordResearchData.value = null;
      isLoadingKeywordData.value = true;

      const resp = await axios.post('/api/keywords/research', {
        keywords: keywordArray[0],
        country: apiData.country?.iso2 || 'US'
      }, { headers: { 'Authorization': `Bearer ${getAuthToken()}` } });

      if (resp.data.success) {
        keywordResearchData.value = resp.data.data?.[0] || resp.data.data;
        // refresh history since /research also records it
        fetchHistory();
      } else {
        showToastMessage(resp.data.message || 'Failed to fetch keyword', 'error');
      }
      isLoadingKeywordData.value = false;
    } else {
      // Multiple: only add to history, don't call research endpoint
      const resp = await axios.post('/api/keywords/research-history', {
        keywords: keywordArray,
        country: apiData.country?.iso2 || 'US'
      }, { headers: { 'Authorization': `Bearer ${getAuthToken()}` } });

      if (!resp.data.success) {
        showToastMessage(resp.data.message || 'Failed to add keywords to history', 'error');
      } else {
        showToastMessage('Keywords added to history', 'success');
      }
      await fetchHistory();
    }

    keyword.value = '';
  } catch (e) {
    console.error(e);
    showToastMessage('Search failed', 'error');
  } finally {
    isSearching.value = false;
  }
}

// ===== History loader only =====
async function fetchHistory() {
  isLoadingHistory.value = true;
  try {
    const response = await axios.get('/api/keywords/research-history', {
      headers: { 'Authorization': `Bearer ${getAuthToken()}` }
    });
    if (response.data.data) {
      apiData.history = response.data.data.map((item: any) => ({
        id: item.id,
        query: item.query,
        country: item.country,
        keyword_count: item.keyword_count || 1,
        date: item.date
      }));
    } else {
      apiData.history = [];
    }
  } catch (error) {
    console.error('Failed to fetch history:', error);
    apiData.history = [];
  } finally {
    isLoadingHistory.value = false;
  }
}

// ===== Helpers =====
const getAuthToken = () => localStorage.getItem('token') || '';

// Pagination functions
function goToHistoryPage(page: number | string) {
  if (typeof page === 'string') return;
  if (page < 1 || page > historyTotalPages.value) return;
  historyCurrentPage.value = page;
}

function goToListsPage(page: number | string) {
  if (typeof page === 'string') return;
  if (page < 1 || page > listsTotalPages.value) return;
  listsCurrentPage.value = page;
}

// Reset to page 1 when switching tabs
watch(activeTab, () => {
  historyCurrentPage.value = 1;
  listsCurrentPage.value = 1;
});

// Reset to page 1 when search changes
watch(debounced, () => {
  historyCurrentPage.value = 1;
  listsCurrentPage.value = 1;
});

// Add to script section:
function handleFileUpload(file: File) {
  const reader = new FileReader();
  reader.onload = (e) => {
    const content = e.target?.result as string;
    const keywords = content.split(/[,\n\r]+/)
      .map(k => k.trim())
      .filter(k => k);
    
    if (keywords.length > 0) {
      // TargetKeywordsInput expects newline-separated format
      keyword.value = keywords.join('\n');
      showToastMessage(`Imported ${keywords.length} keywords`, 'success');
    }
  };
  reader.readAsText(file);
  return false; // Prevent upload
}
</script>

<style scoped>
.keyword-research-page { min-height: 100vh; }
.container { max-width: 900px; }

/* Loading button styles */
button:disabled { pointer-events: none; }
.animate-spin { animation: spin 1s linear infinite; }
@keyframes spin { from { transform: rotate(0deg);} to { transform: rotate(360deg);} }

.no-border-outline,
.no-border-outline:focus {
  border: none !important;
  box-shadow: none !important;
  outline: none !important;
  background: transparent;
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

/* Table row transition */
tbody tr {
  transition: background-color 0.15s ease;
}
</style>

<template>
  <div class="min-h-screen p-6 bg-[#0B0B1F]">
    <!-- Segment Health Section -->
    <div class="text-white p-6 rounded-lg mb-8">
      <!-- Header Section -->
      <div class="flex justify-between items-start mb-8">
        <div class="flex items-center justify-center gap-3">
          <h2 class="text-2xl font-semibold mb-2 urbanist-heading">Segment Health</h2>
          <div class="text-gray-400 text-sm">
            Crawled {{ headerData.crawled_pages || 0 }} out of {{ headerData.total_pages || 0 }} pages
          </div>
        </div>
        <div class="flex gap-3 items-center">
        
          <button 
            @click="exportAudit"
            class="px-4 py-2 bg-gray-800 rounded-md hover:bg-gray-700">
            Export
          </button>
        </div>
      </div>

      <!-- Column Headers -->
      <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="col-span-1">
          <h3 class="text-lg font-medium text-gray-300">Segments</h3>
        </div>
        <div class="col-span-3 ml-14">
          <h3 class="text-lg font-medium text-gray-300">Segment Health</h3>
        </div>
      </div>

      <!-- Data Rows -->
      <div class="space-y-6 mb-2">
        <!-- Loading Shimmer -->
        <div v-if="isLoading && isInitialLoad" class="space-y-6">
          <div v-for="i in 2" :key="'shimmer-' + i" class="grid grid-cols-4 gap-4 items-center">
            <div class="col-span-1 flex items-center p-2">
              <div class="w-3 h-3 rounded-full mr-3 shimmer-skeleton"></div>
              <div class="w-8 h-8 rounded-md mr-3 shimmer-skeleton"></div>
              <div>
                <div class="h-4 rounded w-32 mb-1 shimmer-skeleton"></div>
                <div class="h-3 rounded w-20 shimmer-skeleton"></div>
              </div>
            </div>
            <div class="col-span-3 relative ml-14">
              <div class="flex justify-between items-center mb-2">
                <div class="h-4 rounded w-12 shimmer-skeleton"></div>
              </div>
              <div class="h-2 bg-gray-800 rounded-sm overflow-hidden">
                <div class="h-full shimmer-bar"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Actual Data Rows -->
        <div v-else class="grid grid-cols-4 gap-x-10 gap-y-4">
          <template v-for="segment in apiSegments" :key="segment.id">
            <!-- LEFT: segment card -->
            <div class="col-span-1">
              <button type="button" class="w-full text-left" @click="selectedSegment = segment.id">
                <div
                  :class="[
                    'flex items-center p-4 rounded-2xl transition',
                    selectedSegment === segment.id
                      ? 'bg-white/90 text-[#0B0B1F] border-white/20 shadow'
                      : 'bg-white/5 text-white'
                  ]"
                >
                  <div class="w-9 h-9 rounded-md flex items-center justify-center mr-3">
                    <component :is="segment.icon" class="w-6 h-6" />
                  </div>
                  <div>
                    <div class="font-medium">{{ segment.name }}</div>
                    <div class="text-xs opacity-70">Pages: {{ segment.pages }}</div>
                  </div>
                </div>
              </button>
            </div>

            <!-- RIGHT: bar -->
            <div class="col-span-3 relative ml-14 flex items-center">
              <span class="absolute left-0 top-0 bottom-0 w-px bg-white/10"></span>
              <span class="absolute right-full pr-3 top-1/2 -translate-y-1/2 text-xs text-gray-300 tabular-nums">
                {{ segment.healthValue }}
              </span>
              <div
                class="h-[10px] w-full rounded-full bg-gray-800/80 overflow-hidden
                       bg-[length:16.66%_100%]
                       bg-[linear-gradient(to_right,rgba(255,255,255,0.06)_1px,transparent_1px)]"
              >
                <div
                  class="h-full rounded-full
                         bg-[linear-gradient(90deg,#E6007A_0%,#6739D6_55%,#2D8AF5_100%)]"
                  :style="{ width: getHealthPercentage(segment.healthValue) + '%' }"
                />
              </div>
            </div>
          </template>
        </div>
      </div>

      <!-- Scale Reference -->
      <div class="grid grid-cols-4 gap-4">
        <div class="col-span-1"></div>
        <div class="col-span-3 relative ml-14">
          <div class="flex justify-between text-xs text-gray-400">
            <span v-for="marker in getScaleMarkers()" :key="marker">{{ marker }}</span>
          </div>
        </div>
      </div>

      <!-- Affected Pages Section -->
      <div class="mt-8">
        <h3 class="text-md font-bold mb-2">Affected Pages per Category</h3>
        <div v-if="isLoading && isInitialLoad">
          <div class="h-4 rounded w-64 mb-4 shimmer-skeleton"></div>
        </div>
        <div v-else>
          <p class="text-gray-400 text-sm mb-4">
            {{ affectedPagesTotal }} affected pages out of {{ headerData.total_pages || 0 }} total pages.
          </p>
        </div>
      </div>
    </div>

    <!-- Issues Section -->
    <div class="bg-[#131327] rounded-lg py-4">
      <!-- Filters Section -->
      <div class="mb-2 py-1 rounded-md px-5">
        <div class="flex gap-4 flex-wrap p-2 rounded-md">
          <!-- Search Filter -->
          <div class="relative">
            <div
              class="flex items-center bg-gray-700 rounded-md px-4 py-2 cursor-pointer transition-colors min-w-48"
              @click="toggleDropdown('search')">
              <svg class="w-4 h-4 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 512 512">
                <path d="M384 208A176 176 0 1 0 32 208a176 176 0 1 0 352 0zM343.3 366C307 397.2 259.7 416 208 416C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208c0 51.7-18.8 99-50 135.3L507.3 484.7c6.2 6.2 6.2 16.4 0 22.6s-16.4 6.2-22.6 0L343.3 366z" />
              </svg>
              <span class="text-gray-400 text-sm mr-2">
                {{ filters.search.value || 'Search by title...' }}
              </span>
              <svg class="w-3 h-3 text-gray-400 ml-auto" fill="currentColor" viewBox="0 0 320 512">
                <path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
              </svg>
            </div>
            <div v-if="activeDropdown === 'search'"
                 class="absolute top-full left-0 mt-2 w-[200px] bg-gray-700 rounded-lg shadow-lg z-10 p-4"
                 @click.stop>
              <div class="space-y-2">
                <div class="flex items-center space-x-3">
                  <input type="radio" v-model="filters.search.type" value="contains" id="contains" class="w-4 h-4 text-purple-600" />
                  <label for="contains" class="text-sm font-medium text-gray-100 cursor-pointer">Contains</label>
                </div>
                <input 
                  type="text" 
                  v-model="filters.search.value"
                  class="w-full px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 text-gray-900" 
                  placeholder="Enter search term" 
                  @click.stop 
                />
                <div class="flex items-center space-x-3">
                  <input type="radio" v-model="filters.search.type" value="include" id="include" class="w-4 h-4 text-purple-600" />
                  <label for="include" class="text-sm text-gray-100 cursor-pointer">Include</label>
                </div>
                <div class="flex items-center space-x-3">
                  <input type="radio" v-model="filters.search.type" value="exclude" id="exclude" class="w-4 h-4 text-purple-600" />
                  <label for="exclude" class="text-sm text-gray-100 cursor-pointer">Exclude</label>
                </div>
                <button 
                  @click="applyFilters"
                  class="w-full py-2 px-4 bg-purple-500 text-white rounded-md hover:bg-purple-600 transition-colors text-sm font-medium">
                  Apply Filter
                </button>
              </div>
            </div>
          </div>

          <!-- Severity -->
          <div class="relative">
            <div class="flex items-center bg-gray-700 rounded-md px-4 py-2 cursor-pointer transition-colors"
                 @click="toggleDropdown('severity')">
              <span class="text-gray-100 text-sm mr-2">
                Severity {{ getActiveFilterCount('severity') }}
              </span>
              <svg class="w-3 h-3 text-gray-100 ml-auto" fill="currentColor" viewBox="0 0 320 512">
                <path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
              </svg>
            </div>
            <div v-if="activeDropdown === 'severity'"
                 class="absolute top-full left-0 mt-2 w-[220px] bg-gray-700 rounded-lg shadow-lg z-10 p-4"
                 @click.stop>
              <div class="space-y-2">
                <div class="flex items-center space-x-3 cursor-pointer" @click="filters.severity.error = !filters.severity.error">
                  <input type="checkbox" v-model="filters.severity.error" id="error" class="w-4 h-4 text-purple-600 rounded pointer-events-none" />
                  <label for="error" class="text-sm text-gray-100 flex items-center cursor-pointer flex-1">
                    <span class="w-2 h-2 rounded-full bg-red-500 mr-2"></span> Error
                  </label>
                </div>
                <div class="flex items-center space-x-3 cursor-pointer" @click="filters.severity.warning = !filters.severity.warning">
                  <input type="checkbox" v-model="filters.severity.warning" id="issue" class="w-4 h-4 text-purple-600 rounded pointer-events-none" />
                  <label for="issue" class="text-sm text-gray-100 flex items-center cursor-pointer flex-1">
                    <span class="w-0 h-0 border-l-[5px] border-l-transparent border-r-[5px] border-r-transparent border-b-[8px] border-b-orange-500 mr-2"></span> Issue
                  </label>
                </div>
                <div class="flex items-center space-x-3 cursor-pointer" @click="filters.severity.info = !filters.severity.info">
                  <input type="checkbox" v-model="filters.severity.info" id="notice" class="w-4 h-4 text-purple-600 rounded pointer-events-none" />
                  <label for="notice" class="text-sm text-gray-100 flex items-center cursor-pointer flex-1">
                    <span class="w-2 h-2 rounded-full bg-blue-500 mr-2"></span> Notice
                  </label>
                </div>
                <div class="flex items-center space-x-3 cursor-pointer" @click="filters.severity.success = !filters.severity.success">
                  <input type="checkbox" v-model="filters.severity.success" id="compliant" class="w-4 h-4 text-purple-600 rounded pointer-events-none" />
                  <label for="compliant" class="text-sm text-gray-100 flex items-center cursor-pointer flex-1">
                    <span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span> Compliant
                  </label>
                </div>
                <button 
                  @click="applyFilters"
                  class="w-full py-2 px-4 bg-purple-500 text-white rounded-md hover:bg-purple-600 transition-colors text-sm font-medium">
                  Apply Filter
                </button>
              </div>
            </div>
          </div>

          <!-- Category -->
          <div class="relative">
            <div class="flex items-center bg-gray-700 rounded-md px-4 py-2 cursor-pointer transition-colors"
                 @click="toggleDropdown('category')">
              <span class="text-gray-100 text-sm mr-2">
                Category {{ getActiveFilterCount('category') }}
              </span>
              <svg class="w-3 h-3 text-gray-100 ml-auto" fill="currentColor" viewBox="0 0 320 512">
                <path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
              </svg>
            </div>
            <div v-if="activeDropdown === 'category'"
                 class="absolute top-full left-0 mt-2 w-[280px] bg-gray-700 rounded-lg shadow-lg z-10 p-4 max-h-[400px] overflow-y-auto"
                 @click.stop>
              <div class="space-y-1">
                <div class="grid grid-cols-2 gap-2">
                  <div v-for="option in categoryOptions" :key="option.id" 
                       class="flex items-center space-x-2 cursor-pointer hover:bg-gray-600 p-1 rounded"
                       @click="toggleCategory(option.id)">
                    <input 
                      type="checkbox" 
                      v-model="filters.categories[option.id]"
                      :id="option.id" 
                      class="w-4 h-4 text-purple-600 rounded pointer-events-none" 
                    />
                    <label :for="option.id" class="text-sm text-gray-400 cursor-pointer flex-1">{{ option.label }}</label>
                  </div>
                </div>
                <button 
                  @click="applyFilters"
                  class="w-full py-2 px-4 bg-purple-500 text-white rounded-md hover:bg-purple-600 transition-colors text-sm font-medium mt-4">
                  Apply Filter
                </button>
              </div>
            </div>
          </div>

    

          <!-- Clear Filters Button -->
          <button 
            v-if="hasActiveFilters"
            @click="clearFilters"
            class="flex items-center px-3 py-2 bg-red-600 rounded-md hover:bg-red-700 transition-colors text-sm">
            Clear Filters
          </button>
        </div>
      </div>

      <!-- Issues List -->
      <div class="space-y-2 px-5">
        <div v-if="errorMessage" class="p-3 bg-red-100 text-red-700 rounded">{{ errorMessage }}</div>

        <!-- Loading Shimmer -->
        <div v-if="isLoading && isInitialLoad" class="space-y-2">
          <div v-for="i in 6" :key="'issue-shimmer-' + i" class="bg-gray-700 rounded-lg p-4 shimmer-card">
            <div class="grid grid-cols-12 gap-4 items-center">
              <div class="col-span-3 flex items-center">
                <div class="w-8 h-8 rounded-full mr-4 shimmer-skeleton"></div>
                <div>
                  <div class="h-4 rounded w-24 mb-2 shimmer-skeleton"></div>
                  <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 rounded-full shimmer-skeleton"></div>
                    <div class="h-3 rounded w-4 shimmer-skeleton"></div>
                  </div>
                </div>
              </div>
              <div class="col-span-1 flex justify-center">
                <div class="w-8 h-8 rounded-md shimmer-skeleton"></div>
              </div>
              <div class="col-span-8">
                <div class="h-3 rounded w-48 mb-2 shimmer-skeleton"></div>
                <div class="h-2 rounded-full overflow-hidden shimmer-bar"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Active Issues -->
        <div v-else>
          <div v-if="filteredIssues.length === 0" class="text-center py-8 text-gray-400">
            No issues found matching your filters.
          </div>
          <div v-for="issue in filteredIssues" :key="issue.id"
               class="bg-gray-700 rounded-lg hover:shadow-md transition-shadow cursor-pointer mb-2"
               @click="selectIssue(issue)">
            <div class="grid grid-cols-12 gap-4 px-4 py-2 items-center">
              <!-- Left -->
              <div class="col-span-2 flex items-center">
                <div>
                  <h3 class="font-medium text-gray-100">{{ issue.name }}</h3>
                  <div class="flex items-center space-x-2 mt-1">
                    <div v-for="count in issue.issueCounts" :key="count.type" class="flex items-center text-xs">
                      <component :is="count.icon" class="w-3 h-3 mr-1" :style="{ color: count.color }" />
                      <span class="text-gray-100">{{ count.count }}</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Score -->
              <div class="col-span-1 flex flex-col items-center gap-1 text-center border-r-4">
                <div class="w-8 h-8 bg-gray-600 rounded-md flex items-center justify-center">
                  <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 512 512">
                    <path d="M17.1 292c-12.9-22.3-12.9-49.7 0-72L105.4 67.1c12.9-22.3 36.6-36 62.4-36l176.6 0c25.7 0 49.5 13.7 62.4 36L494.9 220c12.9 22.3 12.9 49.7 0 72L406.6 444.9c-12.9 22.3-36.6 36-62.4 36l-176.6 0c-25.7 0-49.5-13.7-62.4-36L17.1 292zM232 344c0 13.3 10.7 24 24 24s24-10.7 24-24l0-64 64 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-64 0 0-64c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 64-64 0c-13.3 0-24 10.7-24 24s10.7 24 24 24l64 0 0 64z" />
                  </svg>
                </div>
                <div class="text-sm font-medium text-gray-100 mt-1">{{ issue.healthScore }}</div>
              </div>

              <!-- Right -->
              <div class="col-span-9">
                <div class="text-sm text-gray-100 mb-2">{{ issue.description }}</div>
                <div class="h-2 rounded-full overflow-hidden">
                  <div class="flex h-full">
                    <div v-for="(segment, index) in issue.healthSegments" :key="index"
                         class="h-full transition-all hover:opacity-80"
                         :style="{ backgroundColor: segment.color, width: segment.percentage + '%' }"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Drawer Overlay -->
      <div v-if="isDrawerOpen" class="fixed inset-0 z-40" @click.self="closeDrawer">
        <transition name="fade">
          <div class="absolute inset-0 bg-black/50"></div>
        </transition>
        <transition name="slide">
          <div class="absolute right-0 top-0 h-full w-[1120px] bg-[#0B0B1F] shadow-xl z-50 flex flex-col">
            <!-- Header -->
            <div class="px-5 py-4 border-b !border-gray-600 flex items-center justify-between">
              <div>
                <div class="text-lg text-gray-100">Category</div>
                <div class="text-lg text-gray-100">{{ selectedIssueItem?.name || 'Details' }}</div>
              </div>
              <button type="button" @click="closeDrawer" class="inline-flex items-center justify-center p-2 rounded leading-none w-12 h-12">
                <svg class="w-7 h-7 text-gray-100" fill="currentColor" viewBox="0 0 512 512">
                  <path d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zM175 175c-9.4 9.4-9.4 24.6 0 33.9l47 47-47 47c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l47-47 47 47c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-47-47 47-47c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-47 47-47-47c-9.4-9.4-24.6-9.4-33.9 0z"/>
                </svg>
              </button>
            </div>

            <!-- Stats -->
            <div class="px-5 py-3 border-b !border-gray-600">
              <div class="text-sm text-gray-100 mb-2">{{ selectedIssueItem?.description }}</div>
              <div class="flex items-center gap-4 text-sm">
                <div class="flex items-center gap-2">
                  <span class="inline-block w-2.5 h-2.5 rounded-full bg-red-500"></span>
                  <span class="text-gray-100">Issues:</span>
                  <span class="font-semibold text-gray-100">{{ getCountByType(selectedIssueItem, 'error') || getCountByType(selectedIssueItem, 'warning') || getCountByType(selectedIssueItem, 'info') || 0 }}</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="inline-block w-2.5 h-2.5 rounded-full bg-green-500"></span>
                  <span class="text-gray-100">Resolved:</span>
                  <span class="font-semibold text-gray-100">{{ getCountByType(selectedIssueItem, 'success') || 0 }}</span>
                </div>
              </div>
            </div>

            <!-- Content List -->
            <div class="flex-1 overflow-y-auto px-5 py-4">
              <div class="text-md text-gray-100 mb-2">Affected pages</div>
              <div v-if="(selectedIssueItem?.pages || []).length === 0" class="text-sm text-gray-100">No items to show.</div>
              <div v-else>
                <ul class="space-y-2">
                  <li v-for="(page, idx) in selectedIssueItem.pages" :key="idx" class="p-3 border !border-gray-800 rounded hover:bg-[#1A1A2E]">
                    <template v-if="typeof page === 'string'">
                      <a :href="page" target="_blank" rel="noopener" class="text-blue-400 break-all hover:text-blue-300">{{ page }}</a>
                    </template>
                    <template v-else>
                      <a :href="page.pageUrl" target="_blank" rel="noopener" class="text-blue-400 break-all hover:text-blue-300">
                        {{ page.pageUrl }}
                      </a>
                      <ul v-if="Array.isArray(page.issues) && page.issues.length" class="mt-2 list-disc pl-5 text-sm text-gray-300">
                        <li v-for="(msg, i2) in page.issues" :key="i2">{{ msg }}</li>
                      </ul>
                    </template>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </transition>
      </div>
    </div>


  </div>
</template>

<script setup>
import { ref, h, onMounted, computed, watch } from 'vue'
import axios from '../../../plugins/axios'
import { useSeoAuditIssuesStore } from '../../../store/seoAuditIssues'
import { useAuthStore } from '@/store/auth'

const authStore = useAuthStore()
const store = useSeoAuditIssuesStore()

// Data
const selectedSegment = ref('entire')
const activeDropdown = ref(null)

// Filter state
const filters = ref({
  search: {
    type: 'contains',
    value: ''
  },
  severity: {
    error: false,
    warning: false,
    info: false,
    success: false
  },
  categories: {
    content: false,
    images: false,
    'meta-desc': false,
    'page-headers': false,
    schema: false,
    'twitter-meta': false,
    'psi-issues': false,
    'page-title': false,
    uniqueness: false,
    'og-meta': false,
    'robots-txt': false,
    domain: false,
    robots: false,
    links: false,
    hreflang: false
  },
  ignored: 'show'
})

const categoryOptions = ref([
  { id: 'content', label: 'Content' },
  { id: 'images', label: 'Images' },
  { id: 'meta-desc', label: 'Meta Description' },
  { id: 'page-headers', label: 'Page Headers' },
  { id: 'schema', label: 'Schema' },
  { id: 'twitter-meta', label: 'Twitter Meta' },
  { id: 'psi-issues', label: 'Psi Issues' },
  { id: 'page-title', label: 'Page Title' },
  { id: 'uniqueness', label: 'Uniqueness' },
  { id: 'og-meta', label: 'OG Meta' },
  { id: 'robots-txt', label: 'Robots TXT' },
  { id: 'domain', label: 'Domain' },
  { id: 'robots', label: 'Robots' },
  { id: 'links', label: 'Links' },
  { id: 'hreflang', label: 'Hreflang' }
])



// API Response Header
const headerData = ref({
  crawled_pages: 0,
  total_pages: 0,
  segments: [],
  affected_pages_per_category: [],
  affected_pages_total: 0
})

const apiSegments = computed(() => {
  if (!headerData.value.segments || headerData.value.segments.length === 0) return []
  return headerData.value.segments.map((segment, index) => ({
    id: index === 0 ? 'entire' : 'top10',
    name: segment.name,
    pages: segment.pages,
    healthValue: segment.segmentHealth,
    icon: () => h('svg', { fill: 'currentColor', viewBox: '0 0 512 512', class: 'w-4 h-4' }, [
      h('path', { d: 'M368.4 18.3c21.9-21.9 57.3-21.9 79.2 0l46.1 46.1c21.9 21.9 21.9 57.3 0 79.2l-71 71L412.2 225 371.6 374.1c-4.8 17.8-18.1 32-35.5 38.1L72 505c-18.5 6.5-39.1 1.8-52.9-12S.5 458.5 7 440L99.8 175.9c6.1-17.4 20.3-30.6 38.1-35.5L287 99.8l10.4-10.4 71-71zM296.9 146.8L150.5 186.7c-2.5 .7-4.6 2.6-5.4 5.1L62.5 426.9 164.7 324.7c-3-6.3-4.7-13.3-4.7-20.7c0-26.5 21.5-48 48-48s48 21.5 48 48s-21.5 48-48 48c-7.4 0-14.4-1.7-20.7-4.7L85.1 449.5l235.1-82.6c2.5-.9 4.4-2.9 5.1-5.4l39.9-146.4-68.3-68.3z' })
    ])
  }))
})

const maxHealthValue = computed(() => {
  if (!apiSegments.value.length) return 1000
  const maxValue = Math.max(...apiSegments.value.map(s => s.healthValue || 0))
  if (maxValue <= 100) return 100
  if (maxValue <= 500) return 500
  if (maxValue <= 1000) return 1000
  if (maxValue <= 5000) return 5000
  if (maxValue <= 10000) return 10000
  if (maxValue <= 25000) return 25000
  return Math.ceil(maxValue / 10000) * 10000
})

const getHealthPercentage = (healthValue) => {
  return Math.min((healthValue / maxHealthValue.value) * 100, 100)
}

const getScaleMarkers = () => {
  const max = maxHealthValue.value
  const markers = []
  const steps = 6
  
  for (let i = 0; i < steps; i++) {
    const value = (max / (steps - 1)) * i
    if (value >= 1000) {
      markers.push(Math.round(value / 1000) + 'K')
    } else {
      markers.push(Math.round(value).toString())
    }
  }
  
  return markers
}

const getTotalAffectedPages = () => {
  const list = headerData.value?.affected_pages_per_category
  if (!Array.isArray(list)) return 0
  return list.reduce((sum, x) => sum + (Number(x.pages) || 0), 0)
}

const affectedPagesTotal = computed(() =>
  headerData.value?.affected_pages_total ?? getTotalAffectedPages()
)

// Dynamic state
const auditUrl = ref(authStore?.user?.project_url || 'https://demo2.myaiosamplewebs.com')
const isLoading = ref(false)
const isInitialLoad = ref(false)
const errorMessage = ref('')
const rawAuditData = ref(null)
const activeIssues = ref([])

const iconDot = (colorClass) => () => h('div', { class: `w-3 h-3 rounded-full ${colorClass}` })

const toPercent = (part, total) => {
  if (!total || total <= 0) return 0
  const pct = (part / total) * 100
  return Math.round(pct * 100) / 100
}

const selectedDataset = computed(() => {
  const root = rawAuditData.value || {}
  if (selectedSegment.value === 'top10') return root?.dataTop10 || {}
  return root?.data || {}
})

// Build issues from dataset
const buildIssuesFromDataset = (dataset) => {
  const issues = []

  // Page Title
  const titleArr = Array.isArray(dataset?.titleTags) ? dataset.titleTags : []
  const titleIssues = titleArr.filter(i => String(i.status) === 'false')
  const titleResolved = titleArr.filter(i => String(i.status) === 'true')
  if (titleArr.length) {
    const total = titleArr.length
    issues.push({
      id: 'page_title',
      name: 'Page Title',
      healthScore: titleIssues.length,
      description: `${titleIssues.length} pages have title issues`,
      category: 'page-title',
      icon: iconDot('bg-gray-600'),
      issueCounts: [
        { type: 'error', count: titleIssues.length, color: '#ef4444', icon: iconDot('bg-red-500') },
        { type: 'success', count: titleResolved.length, color: '#10b981', icon: iconDot('bg-green-500') }
      ],
      healthSegments: [
        { color: '#ef4444', percentage: toPercent(titleIssues.length, total) },
        { color: '#10b981', percentage: toPercent(titleResolved.length, total) }
      ],
      pages: titleIssues.map(i => i.pageUrl)
    })
  }

  // Meta Description
  const metaArr = Array.isArray(dataset?.metaDescription) ? dataset.metaDescription : []
  const metaIssues = metaArr.filter(i => String(i.status) === 'false')
  const metaResolved = metaArr.filter(i => String(i.status) === 'true')
  if (metaArr.length) {
    const total = metaArr.length
    issues.push({
      id: 'meta_description',
      name: 'Meta Description',
      healthScore: metaIssues.length,
      description: `${metaIssues.length} pages have meta description issues`,
      category: 'meta-desc',
      icon: iconDot('bg-gray-600'),
      issueCounts: [
        { type: 'error', count: metaIssues.length, color: '#ef4444', icon: iconDot('bg-red-500') },
        { type: 'success', count: metaResolved.length, color: '#10b981', icon: iconDot('bg-green-500') }
      ],
      healthSegments: [
        { color: '#ef4444', percentage: toPercent(metaIssues.length, total) },
        { color: '#10b981', percentage: toPercent(metaResolved.length, total) }
      ],
      pages: metaIssues.map(i => i.pageUrl)
    })
  }

  // Images Alt
  const imgArr = Array.isArray(dataset?.missingImageAltText) ? dataset.missingImageAltText : []
  if (imgArr.length) {
    issues.push({
      id: 'images_alt',
      name: 'Images Alt Text',
      healthScore: imgArr.length,
      description: `${imgArr.length} images missing alt text`,
      category: 'images',
      icon: iconDot('bg-gray-600'),
      issueCounts: [{ type: 'warning', count: imgArr.length, color: '#f59e0b', icon: iconDot('bg-yellow-500') }],
      healthSegments: [{ color: '#f59e0b', percentage: 100 }],
      pages: imgArr.map(i => i.pageUrl)
    })
  }

  // OG Meta
  const ogArr = Array.isArray(dataset?.ogMeta) ? dataset.ogMeta : []
  const ogIssues = ogArr.filter(i => String(i.status) === 'false' || (Array.isArray(i.issues) && i.issues.length))
  const ogResolved = ogArr.length - ogIssues.length
  if (ogArr.length) {
    const total = ogArr.length
    issues.push({
      id: 'og_meta',
      name: 'OG Meta',
      healthScore: ogIssues.length,
      description: `${ogIssues.length} pages have Open Graph issues`,
      category: 'og-meta',
      icon: iconDot('bg-gray-600'),
      issueCounts: [
        { type: 'error', count: ogIssues.length, color: '#ef4444', icon: iconDot('bg-red-500') },
        { type: 'success', count: ogResolved, color: '#10b981', icon: iconDot('bg-green-500') }
      ],
      healthSegments: [
        { color: '#ef4444', percentage: toPercent(ogIssues.length, total) },
        { color: '#10b981', percentage: toPercent(ogResolved, total) }
      ],
      pages: ogIssues.map(i => ({ pageUrl: i.pageUrl, issues: i.issues || [] }))
    })
  }

  // Twitter Meta
  const twArr = Array.isArray(dataset?.twitterMeta) ? dataset.twitterMeta : []
  const twIssues = twArr.filter(i => String(i.status) === 'false' || (Array.isArray(i.issues) && i.issues.length))
  const twResolved = twArr.length - twIssues.length
  if (twArr.length) {
    const total = twArr.length
    issues.push({
      id: 'twitter_meta',
      name: 'Twitter Meta',
      healthScore: twIssues.length,
      description: `${twIssues.length} pages have Twitter card issues`,
      category: 'twitter-meta',
      icon: iconDot('bg-gray-600'),
      issueCounts: [
        { type: 'error', count: twIssues.length, color: '#ef4444', icon: iconDot('bg-red-500') },
        { type: 'success', count: twResolved, color: '#10b981', icon: iconDot('bg-green-500') }
      ],
      healthSegments: [
        { color: '#ef4444', percentage: toPercent(twIssues.length, total) },
        { color: '#10b981', percentage: toPercent(twResolved, total) }
      ],
      pages: twIssues.map(i => ({ pageUrl: i.pageUrl, issues: i.issues || [] }))
    })
  }

  // Schema
  const scArr = Array.isArray(dataset?.schema) ? dataset.schema : []
  const scIssueRows = scArr.filter(i =>
    Array.isArray(i.issues) && i.issues.some(s => String(s).toLowerCase() !== 'schema present')
  )
  const scResolved = scArr.filter(i =>
    Array.isArray(i.issues) && i.issues.some(s => String(s).toLowerCase() === 'schema present')
  ).length

  if (scArr.length) {
    const total = scArr.length
    issues.push({
      id: 'schema',
      name: 'Schema',
      healthScore: scIssueRows.length,
      description: `${scIssueRows.length} pages with schema issues`,
      category: 'schema',
      icon: iconDot('bg-gray-600'),
      issueCounts: [
        { type: 'info', count: scIssueRows.length, color: '#3b82f6', icon: iconDot('bg-blue-500') },
        { type: 'success', count: scResolved, color: '#10b981', icon: iconDot('bg-green-500') }
      ],
      healthSegments: [
        { color: '#3b82f6', percentage: toPercent(scIssueRows.length, total) },
        { color: '#10b981', percentage: toPercent(scResolved, total) }
      ],
      pages: scIssueRows.map(i => ({ pageUrl: i.pageUrl, issues: i.issues || [] }))
    })
  }

  return issues
}

// Filtered issues based on active filters
const filteredIssues = computed(() => {
  let result = [...activeIssues.value]

  // Search filter
  if (filters.value.search.value) {
    const searchTerm = filters.value.search.value.toLowerCase()
    const searchType = filters.value.search.type

    result = result.filter(issue => {
      const nameMatch = issue.name.toLowerCase().includes(searchTerm)
      const descMatch = issue.description.toLowerCase().includes(searchTerm)

      if (searchType === 'contains') {
        return nameMatch || descMatch
      } else if (searchType === 'include') {
        return nameMatch || descMatch
      } else if (searchType === 'exclude') {
        return !nameMatch && !descMatch
      }
      return true
    })
  }

  // Severity filter
  const activeSeverities = Object.keys(filters.value.severity).filter(key => filters.value.severity[key])
  if (activeSeverities.length > 0) {
    result = result.filter(issue => {
      return issue.issueCounts.some(count => activeSeverities.includes(count.type))
    })
  }

  // Category filter
  const activeCategories = Object.keys(filters.value.categories).filter(key => filters.value.categories[key])
  if (activeCategories.length > 0) {
    result = result.filter(issue => activeCategories.includes(issue.category))
  }

  return result
})

// Check if filters are active
const hasActiveFilters = computed(() => {
  const hasSearch = filters.value.search.value !== ''
  const hasSeverity = Object.values(filters.value.severity).some(v => v)
  const hasCategory = Object.values(filters.value.categories).some(v => v)
  return hasSearch || hasSeverity || hasCategory
})

// Get active filter count
const getActiveFilterCount = (type) => {
  if (type === 'severity') {
    const count = Object.values(filters.value.severity).filter(v => v).length
    return count > 0 ? `(${count})` : ''
  } else if (type === 'category') {
    const count = Object.values(filters.value.categories).filter(v => v).length
    return count > 0 ? `(${count})` : ''
  }
  return ''
}

// Apply filters
const applyFilters = () => {
  activeDropdown.value = null
}

// Toggle category and auto-close
const toggleCategory = (categoryId) => {
  filters.value.categories[categoryId] = !filters.value.categories[categoryId]
  // Auto-close after a short delay to show the selection
  setTimeout(() => {
    activeDropdown.value = null
  }, 200)
}

// Clear all filters
const clearFilters = () => {
  filters.value.search.value = ''
  filters.value.search.type = 'contains'
  Object.keys(filters.value.severity).forEach(key => {
    filters.value.severity[key] = false
  })
  Object.keys(filters.value.categories).forEach(key => {
    filters.value.categories[key] = false
  })
  filters.value.ignored = 'show'
}


// Export audit
const exportAudit = () => {
  const dataToExport = {
    auditUrl: auditUrl.value,
    date: new Date().toISOString(),
    headerData: headerData.value,
    segments: apiSegments.value,
    issues: activeIssues.value.map(issue => ({
      id: issue.id,
      name: issue.name,
      healthScore: issue.healthScore,
      description: issue.description,
      issueCounts: issue.issueCounts,
      pages: issue.pages
    }))
  }

  // Create CSV
  let csv = 'SEO Audit Report\n\n'
  csv += `Audit URL:,${auditUrl.value}\n`
  csv += `Date:,${new Date().toLocaleString()}\n`
  csv += `Crawled Pages:,${headerData.value.crawled_pages}\n`
  csv += `Total Pages:,${headerData.value.total_pages}\n`
  csv += `Affected Pages:,${affectedPagesTotal.value}\n\n`
  
  csv += 'Issue Name,Health Score,Description,Total Pages Affected\n'
  activeIssues.value.forEach(issue => {
    csv += `"${issue.name}",${issue.healthScore},"${issue.description}",${issue.pages.length}\n`
  })

  // Download CSV
  const blob = new Blob([csv], { type: 'text/csv' })
  const url = window.URL.createObjectURL(blob)
  const a = document.createElement('a')
  a.href = url
  a.download = `seo-audit-${new Date().getTime()}.csv`
  document.body.appendChild(a)
  a.click()
  document.body.removeChild(a)
  window.URL.revokeObjectURL(url)
}

const fetchSeoIssues = async (initial = false) => {
  errorMessage.value = ''
  isLoading.value = true
  isInitialLoad.value = initial
  try {
    const res = await axios.post('/audit/seo_site_issues', { url: auditUrl.value })
    rawAuditData.value = res.data

    if (res.data?.headerData) {
      headerData.value = res.data.headerData
    }

    activeIssues.value = buildIssuesFromDataset(selectedDataset.value)
    store.setAudit(res.data, auditUrl.value)
  } catch (e) {
    errorMessage.value = e?.response?.data?.message || 'Failed to load SEO issues.'
  } finally {
    isLoading.value = false
    isInitialLoad.value = false
  }
}

const toggleDropdown = (key) => {
  activeDropdown.value = activeDropdown.value === key ? null : key
}

const selectIssue = (issue) => {
  selectedIssueItem.value = issue
  isDrawerOpen.value = true
}

const isDrawerOpen = ref(false)
const selectedIssueItem = ref(null)
const closeDrawer = () => { isDrawerOpen.value = false }

const getCountByType = (issue, type) => {
  if (!issue || !Array.isArray(issue.issueCounts)) return 0
  const entry = issue.issueCounts.find(i => i.type === type)
  return entry ? entry.count : 0
}

watch(selectedSegment, () => {
  activeIssues.value = buildIssuesFromDataset(selectedDataset.value)
})

onMounted(() => {
  store.loadFromLocalStorage()
  if (store.hasData) {
    rawAuditData.value = store.lastAuditData
    if (store.lastAuditData?.headerData) headerData.value = store.lastAuditData.headerData
    activeIssues.value = buildIssuesFromDataset(selectedDataset.value)
    if (store.lastAuditUrl) auditUrl.value = store.lastAuditUrl
    isInitialLoad.value = false
  } else if (auditUrl.value) {
    fetchSeoIssues(true)
  }
})
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Urbanist:wght@100;200;300;400;500;600;700;800;900&display=swap');
.urbanist-heading {
  font-family: 'Urbanist', sans-serif;
}

@keyframes shimmer-wave {
  0% { transform: translateX(-100%); }
  100% { transform: translateX(100%); }
}

.shimmer-skeleton {
  position: relative;
  overflow: hidden;
  background-color: #e5e7eb;
}
.shimmer-skeleton:before {
  content: '';
  position: absolute; top: 0; left: 0; width: 100%; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.6), transparent);
  animation: shimmer-wave 1.8s infinite ease-in-out;
}

.shimmer-card { position: relative; overflow: hidden; }
.shimmer-card:before {
  content: '';
  position: absolute; top: 0; left: 0; width: 100%; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
  animation: shimmer-wave 1.8s infinite ease-in-out;
  pointer-events: none;
}

.shimmer-bar { position: relative; overflow: hidden; background-color: #e5e7eb; }
.shimmer-bar:before {
  content: '';
  position: absolute; top: 0; left: 0; width: 100%; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.6), transparent);
  animation: shimmer-wave 1.8s infinite ease-in-out;
}

.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}

.slide-enter-active, .slide-leave-active {
  transition: transform 0.3s;
}
.slide-enter-from {
  transform: translateX(100%);
}
.slide-leave-to {
  transform: translateX(100%);
}
</style>
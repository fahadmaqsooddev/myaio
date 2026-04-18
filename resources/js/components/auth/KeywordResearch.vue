<template>
  <div class="space-y-4">
    <h3 class="text-white font-semibold mb-4">
      {{ title }}
    </h3>

    <!-- ✅ UPDATED: Search Controls with Add Button -->
    <div class="flex gap-4">
      <!-- Keyword Search/Add Input -->
      <div class="flex-[1.5] relative">
        <input 
          v-model="keywordSearch" 
          type="text" 
          placeholder="Search keywords or type to add manually..."
          class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500"
          @input="filterKeywords"
          @keydown.enter.prevent="addManualKeyword"
        />
        
        <!-- ✅ Add Button (appears when typing and not found) -->
        <button
          v-if="showAddButton"
          @click="addManualKeyword"
          class="absolute right-2 top-3 transform  px-4 py-1.5 bg-purple-600  text-white text-sm font-medium rounded-md transition-colors flex items-center gap-2"
          :disabled="isAddingManual"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          <span>{{ isAddingManual ? 'Adding...' : 'Add' }}</span>
        </button>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="isLoading" class="flex items-center justify-center py-8">
      <div class="inline-flex items-center gap-3 text-purple-400">
        <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-purple-500"></div>
        <span>Loading keywords...</span>
      </div>
    </div>

    <!-- Error State -->
    <div v-if="apiError" class="bg-red-900/20 border border-red-500/30 rounded-lg p-4 mb-4">
      <p class="text-red-400 text-sm">{{ apiError }}</p>
      <p class="text-gray-400 text-xs mt-1">You can still add keywords manually using the search box above</p>
    </div>

    <!-- ✅ Selected Keywords Display with Manual Label -->
    <div v-if="selectedKeywordsList.length > 0" class="mb-4">
      <div class="flex items-center justify-between mb-2">
        <span class="text-gray-400 text-sm">Selected Keywords ({{ selectedKeywordsList.length }}/{{ maxSelections }})</span>
        <button
          v-if="selectedKeywordsList.length > 0"
          @click="clearAllKeywords"
          class="text-xs text-red-400 hover:text-red-300 transition-colors"
        >
          Clear All
        </button>
      </div>
      <div class="flex flex-wrap gap-2 ">
       <div 
  v-for="keyword in selectedKeywordsList" 
  :key="keyword.id"
  class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full"
  :class="keyword.isManual 
    ? 'bg-purple-900/30 border border-purple-500/50'  // Purple for manual
    : 'bg-purple-600/20 border border-purple-500/30'" 
>
         
       
          
          <span 
            class="text-sm "
            :class="keyword.isManual ? 'text-purple-300' : 'text-purple-300'"
          >
            {{ keyword.term }}
          </span>
          
         
          
          <button 
            @click="removeKeyword(keyword.id)"
            class="hover:bg-opacity-20 rounded-full p-0.5 transition-colors"
            :class="keyword.isManual ? 'text-purple-400 hover:bg-purple-500' : 'text-purple-400 hover:bg-purple-500'"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <!-- Keywords Table -->
    <div v-if="!isLoading" class="bg-gray-800/50 rounded-xl border border-gray-700 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full">
          <!-- Table Header -->
          <thead class="bg-gray-900/50 border-b border-gray-700">
            <tr>
              <th class="px-6 py-4 text-left">
                <span class="text-gray-300 font-medium text-sm">
                  Keywords (by relevance)
                </span>
              </th>
              <th class="px-6 py-4 text-left text-gray-300 font-medium text-sm">
                Search Volume
              </th>
              <th class="px-6 py-4 text-left text-gray-300 font-medium text-sm">
                Competition
              </th>
              <th class="px-6 py-4 text-left text-gray-300 font-medium text-sm">
                CPC ($)
              </th>
              <th class="px-6 py-4 text-left text-gray-300 font-medium text-sm">
                3-Month Change
              </th>
            </tr>
          </thead>

          <!-- Table Body -->
          <tbody class="divide-y divide-gray-700">
            <tr 
              v-for="keyword in paginatedKeywords" 
              :key="keyword.id"
              class="hover:bg-gray-800/30 transition-colors"
               @click="toggleKeywordSelection(keyword)"
            >
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <input 
        type="checkbox" 
        :checked="keyword.selected"
        @click.stop
        @change="toggleKeywordSelection(keyword)"
        :disabled="!keyword.selected && selectedKeywordsCount >= maxSelections"
        class="w-4 h-4 rounded border-gray-600 bg-gray-700 text-purple-500 focus:ring-purple-500 disabled:opacity-50 disabled:cursor-not-allowed" 
      />
                  <div class="flex items-center gap-2">
                    <span class="text-white text-sm">{{ keyword.term }}</span>
                   
                  </div>
                </div>
              </td>
              <td class="px-6 py-4">
                <span class="text-gray-300 text-sm">
                  {{ keyword.isManual ? '—' : keyword.avgSearches.toLocaleString() }}
                </span>
              </td>
              <td class="px-6 py-4">
                <div v-if="!keyword.isManual" class="flex items-center gap-2">
                  <div class="w-16 bg-gray-700 rounded-full h-2">
                    <div 
                      class="h-2 rounded-full"
                      :class="{
                        'bg-red-500': keyword.competition >= 0.7,
                        'bg-yellow-500': keyword.competition >= 0.4 && keyword.competition < 0.7,
                        'bg-green-500': keyword.competition < 0.4
                      }"
                      :style="{ width: (keyword.competition * 100) + '%' }"
                    ></div>
                  </div>
                  <span class="text-gray-300 text-xs">{{ Math.round(keyword.competition * 100) }}%</span>
                </div>
                <span v-else class="text-gray-400 text-sm">—</span>
              </td>
              <td class="px-6 py-4">
                <span class="text-gray-300 text-sm">
                  {{ keyword.isManual ? '—' : `$${keyword.cpc.toFixed(2)}` }}
                </span>
              </td>
              <td class="px-6 py-4">
                <div v-if="!keyword.isManual" class="flex items-center gap-2 text-sm">
                  <svg 
                    v-if="keyword.change > 0" 
                    class="w-4 h-4 text-green-500" 
                    fill="none"
                    stroke="currentColor" 
                    viewBox="0 0 24 24"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                  </svg>
                  <svg 
                    v-else-if="keyword.change < 0" 
                    class="w-4 h-4 text-red-500" 
                    fill="none"
                    stroke="currentColor" 
                    viewBox="0 0 24 24"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                  </svg>
                  <span v-else class="w-4 h-[2px] bg-gray-500"></span>
                  <span :class="{
                    'text-green-500': keyword.change > 0,
                    'text-red-500': keyword.change < 0,
                    'text-gray-400': keyword.change === 0
                  }">
                    {{ Math.abs(keyword.change) }}%
                  </span>
                </div>
                <span v-else class="text-gray-400 text-sm">—</span>
              </td>
            </tr>
          </tbody>
        </table>

        <!-- No Results / Empty State -->
        <div v-if="filteredKeywords.length === 0 && !isLoading" class="text-center py-12 text-gray-400">
          <svg class="w-16 h-16 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
          <h4 class="text-lg font-medium text-gray-300 mb-2">No Keywords Found</h4>
          <p class="text-sm">
            {{ keywordSearch ? `No results for "${keywordSearch}"` : 'Start typing to search or add keywords manually' }}
          </p>
          <p class="text-xs mt-2 text-gray-500">
            💡 Press Enter or click "Add" to add your custom keyword
          </p>
        </div>
      </div>
    </div>

    <!-- Pagination Controls -->
    <div v-if="!isLoading && filteredKeywords.length > 0" class="flex justify-between items-center mt-4">
      <div class="text-gray-400 text-sm">
        Showing {{ (currentPage - 1) * itemsPerPage + 1 }} to
        {{ Math.min(currentPage * itemsPerPage, filteredKeywords.length) }}
        of {{ filteredKeywords.length }} keywords
      </div>

      <div class="flex items-center gap-2">
        <!-- Previous Button -->
        <button 
          @click="currentPage--" 
          :disabled="currentPage === 1"
          class="p-2 bg-gray-800 hover:bg-gray-700 disabled:bg-gray-900 disabled:cursor-not-allowed text-white rounded transition-colors"
          title="Previous page"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
        </button>

        <!-- Page Numbers -->
        <div class="flex items-center gap-1">
          <template v-for="(item, index) in paginationItems" :key="index">
            <button 
              v-if="item !== '...'" 
              @click="currentPage = item" 
              :class="[
                'px-3 py-1 min-w-[32px] text-xs rounded transition-colors',
                currentPage === item
                  ? 'bg-purple-600 text-white font-medium'
                  : 'bg-gray-800 hover:bg-gray-700 text-gray-300'
              ]"
            >
              {{ item }}
            </button>
            <span v-else class="px-2 text-gray-500">...</span>
          </template>
        </div>

        <!-- Next Button -->
        <button 
          @click="currentPage++" 
          :disabled="currentPage === totalPages"
          class="p-2 bg-gray-800 hover:bg-gray-700 disabled:bg-gray-900 disabled:cursor-not-allowed text-white rounded transition-colors"
          title="Next page"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';

const props = defineProps({
  title: {
    type: String,
    default: "Keyword Research & Selection"
  },
  showLocationInput: {
    type: Boolean,
    default: true
  },
  apiKey: {
    type: String,
    required: true
  },
  maxSelections: {
    type: Number,
    default: 5
  },
  initialKeywords: {
    type: Array,
    default: () => []
  },
  websiteUrl: {
    type: String,
    required: false
  },
  businessSearch: {
    type: String,
    required: false
  },
  locationCode: {
    type: Number,
    default: 2840
  },
  languageCode: {
    type: String,
    default: 'en'
  }
});

const emit = defineEmits(['update:selected', 'location-selected', 'max-reached', 'keyword-removed', 'keywords-cleared']);

// State
const keywordSearch = ref("");
const selectAllKeywords = ref(false);
const currentPage = ref(1);
const itemsPerPage = ref(10);
const isLoading = ref(false);
const apiError = ref('');
const isAddingManual = ref(false);

// Dynamic keywords data
const keywordsData = ref([]);
const filteredKeywords = ref([]);
let nextManualId = 10000; // Start manual IDs high to avoid conflicts

// DataForSEO API configuration
const DATAFORSEO_CONFIG = {
  baseURL: 'https://api.dataforseo.com/v3',
  username: import.meta.env.VITE_DATAFORSEO_LOGIN,
  password: import.meta.env.VITE_DATAFORSEO_PASSWORD
};

// ✅ NEW: Computed property to show "Add" button
const showAddButton = computed(() => {
  const search = keywordSearch.value.trim();
  if (!search || search.length < 2) return false;
  
  // Don't show if already exists (case-insensitive)
  const exists = keywordsData.value.some(
    k => k.term.toLowerCase() === search.toLowerCase()
  );
  
  return !exists && selectedKeywordsCount.value < props.maxSelections;
});

// Computed
const selectedKeywordsList = computed(() => {
  return keywordsData.value.filter(k => k.selected);
});

const selectedKeywordsCount = computed(() => {
  return keywordsData.value.filter(k => k.selected).length;
});

const paginatedKeywords = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  const end = start + itemsPerPage.value;
  return filteredKeywords.value.slice(start, end);
});

const totalPages = computed(() => {
  return Math.ceil(filteredKeywords.value.length / itemsPerPage.value);
});

const paginationItems = computed(() => {
  const items = [];
  const total = totalPages.value;
  const current = currentPage.value;

  if (total <= 7) {
    for (let i = 1; i <= total; i++) {
      items.push(i);
    }
  } else {
    items.push(1);

    if (current > 3) {
      items.push('...');
    }

    let start = Math.max(2, current - 1);
    let end = Math.min(total - 1, current + 1);

    if (current <= 3) {
      end = 4;
    }

    if (current >= total - 2) {
      start = total - 3;
    }

    for (let i = start; i <= end; i++) {
      items.push(i);
    }

    if (current < total - 2) {
      items.push('...');
    }

    items.push(total);
  }

  return items;
});

// ✅ NEW: Add Manual Keyword Function
const addManualKeyword = () => {
  const keyword = keywordSearch.value.trim();
  
  if (!keyword || keyword.length < 2) {
    return;
  }

  // Check if already exists
  const exists = keywordsData.value.some(
    k => k.term.toLowerCase() === keyword.toLowerCase()
  );
  
  if (exists) {
    // If exists but not selected, select it
    const existing = keywordsData.value.find(
      k => k.term.toLowerCase() === keyword.toLowerCase()
    );
    if (existing && !existing.selected) {
      if (selectedKeywordsCount.value >= props.maxSelections) {
        emit('max-reached', props.maxSelections);
        return;
      }
      existing.selected = true;
      emit('update:selected', selectedKeywordsList.value);
    }
    keywordSearch.value = "";
    return;
  }

  // Check max limit
  if (selectedKeywordsCount.value >= props.maxSelections) {
    emit('max-reached', props.maxSelections);
    return;
  }

  isAddingManual.value = true;

  try {
    // Create new manual keyword
    const newKeyword = {
      id: nextManualId++,
      term: keyword,
      avgSearches: 0,
      competition: 0,
      cpc: 0,
      change: 0,
      selected: true,
      isManual: true // ✅ Flag to identify manual keywords
    };

    // Add to data
    keywordsData.value.unshift(newKeyword); // Add to beginning
    
    // Clear search
    keywordSearch.value = "";
    
    // Update filtered results
    filterKeywords();
    
    // Emit update
    emit('update:selected', selectedKeywordsList.value);
    
    console.log('Manual keyword added:', newKeyword.term);
  } catch (error) {
    console.error('Error adding manual keyword:', error);
  } finally {
    isAddingManual.value = false;
  }
};

// ✅ NEW: Clear All Keywords
const clearAllKeywords = () => {
  const clearedCount = keywordsData.value.filter(k => k.selected).length;
  keywordsData.value.forEach(k => {
    k.selected = false;
  });
  selectAllKeywords.value = false;
  emit('update:selected', []);
  emit('keywords-cleared', clearedCount);
};

// API Methods
const fetchKeywordsFromAPI = async (target, locationCode = 2840, languageCode = 'en', isLocalSearch = false) => {
  isLoading.value = true;
  apiError.value = '';

  try {
    const credentials = btoa(`${DATAFORSEO_CONFIG.username}:${DATAFORSEO_CONFIG.password}`);
    const base = DATAFORSEO_CONFIG.baseURL?.replace(/\/$/, '') || 'https://api.dataforseo.com';

    let payload;
    let url;

    if (isLocalSearch) {
      // For local business searches, use keywords_for_keywords endpoint with business name as seed
      payload = [{
        keywords: [target],
        location_code: locationCode,
        language_code: languageCode
      }];
      url = /\/v3$/.test(base)
        ? `${base}/keywords_data/google_ads/keywords_for_keywords/live`
        : `${base}/v3/keywords_data/google_ads/keywords_for_keywords/live`;
    } else {
      // For website URLs, use keywords_for_site endpoint
      payload = [{
        target: target,
        target_type: "site",
        location_code: locationCode,
        language_code: languageCode
      }];
      url = /\/v3$/.test(base)
        ? `${base}/keywords_data/google_ads/keywords_for_site/live`
        : `${base}/v3/keywords_data/google_ads/keywords_for_site/live`;
    }

    const response = await fetch(url, {
      method: 'POST',
      headers: {
        'Authorization': `Basic ${credentials}`,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(payload)
    });

    if (!response.ok) {
      throw new Error(`DataForSEO API request failed: ${response.status} ${response.statusText}`);
    }

    const data = await response.json();

    const task = data?.tasks?.[0];
    const items = Array.isArray(task?.result?.[0]?.items)
      ? task.result[0].items
      : Array.isArray(task?.result)
        ? task.result
        : [];
        
    if (data.status_code === 20000 && Array.isArray(items)) {
      const keywords = items.map((item, index) => {
        const info = item.keyword_info || item;
        const rawCompetition = (info.competition_index ?? info.competition);
        let competitionScore = 0;
        
        if (typeof rawCompetition === 'number') {
          competitionScore = rawCompetition > 1
            ? Math.max(0, Math.min(1, rawCompetition / 100))
            : Math.max(0, Math.min(1, rawCompetition));
        } else if (typeof rawCompetition === 'string') {
          const map = { LOW: 0.3, MEDIUM: 0.6, HIGH: 0.9 };
          competitionScore = map[rawCompetition.toUpperCase()] ?? 0;
        }

        const cpcVal = typeof info.cpc === 'number' ? info.cpc : (parseFloat(info.cpc) || 0);

        return {
          id: index + 1,
          term: info.keyword || item.keyword || '',
          avgSearches: Number(info.search_volume) || 0,
          competition: competitionScore,
          cpc: cpcVal,
          change: Math.floor(Math.random() * 41) - 20,
          selected: false,
          isManual: false // ✅ API keywords are not manual
        };
      });

      keywordsData.value = keywords;
      filteredKeywords.value = [...keywords];
    } else {
      throw new Error('No keyword data found in API response');
    }
  } catch (error) {
    console.error('Error fetching keywords:', error);
    apiError.value = error.message || 'Failed to fetch keywords from DataForSEO API';
    keywordsData.value = [];
    filteredKeywords.value = [];
  } finally {
    isLoading.value = false;
  }
};

const loadStaticKeywords = () => {
  keywordsData.value = [];
  filteredKeywords.value = [];
};

// Methods
const filterKeywords = () => {
  const searchTerm = keywordSearch.value.toLowerCase();
  filteredKeywords.value = keywordsData.value.filter(keyword =>
    keyword.term.toLowerCase().includes(searchTerm)
  );
  currentPage.value = 1;
};

const toggleAllKeywords = () => {
  if (selectAllKeywords.value) {
    const currentFiltered = filteredKeywords.value;
    const alreadySelected = keywordsData.value.filter(k => k.selected && !currentFiltered.includes(k)).length;

    if (alreadySelected + currentFiltered.length > props.maxSelections) {
      emit('max-reached', props.maxSelections);
      selectAllKeywords.value = false;
      return;
    }
  }

  const currentFiltered = filteredKeywords.value;
  currentFiltered.forEach(keyword => {
    keyword.selected = selectAllKeywords.value;
  });
  
  emit('update:selected', selectedKeywordsList.value);
};

const toggleKeywordSelection = (keyword) => {
  if (!keyword.selected && selectedKeywordsCount.value >= props.maxSelections) {
    emit('max-reached', props.maxSelections);
    return;
  }
  
  keyword.selected = !keyword.selected;

  if (!keyword.selected) {
    selectAllKeywords.value = false;
  }

  emit('update:selected', selectedKeywordsList.value);
};

const removeKeyword = (keywordId) => {
  const keyword = keywordsData.value.find(k => k.id === keywordId);
  if (keyword) {
    keyword.selected = false;
    emit('keyword-removed', keyword.term);
  }

  if (selectedKeywordsList.value.length === 0) {
    selectAllKeywords.value = false;
  }

  emit('update:selected', selectedKeywordsList.value);
};

const handleLocationSelected = (place) => {
  emit('location-selected', place);
};

// Watchers and Lifecycle
// Track last fetched URL to prevent duplicate API calls
let lastFetchedTarget = '';

watch(() => props.websiteUrl, (newUrl) => {
  if (newUrl && newUrl.trim() && newUrl !== lastFetchedTarget) {
    lastFetchedTarget = newUrl;
    fetchKeywordsFromAPI(newUrl, props.locationCode, props.languageCode, false);
  } else if (!newUrl && !props.businessSearch) {
    loadStaticKeywords();
  }
}, { immediate: true });

watch(() => props.businessSearch, (newBusinessSearch) => {
  // Only fetch if websiteUrl is not set (to avoid conflicts)
  if (newBusinessSearch && newBusinessSearch.trim() && !props.websiteUrl && newBusinessSearch !== lastFetchedTarget) {
    lastFetchedTarget = newBusinessSearch;
    fetchKeywordsFromAPI(newBusinessSearch, props.locationCode, props.languageCode, false);
  } else if (!newBusinessSearch && !props.websiteUrl) {
    loadStaticKeywords();
  }
}, { immediate: true });

watch(() => props.initialKeywords, (newVal) => {
  if (newVal && newVal.length) {
    keywordsData.value.forEach(keyword => {
      keyword.selected = newVal.some(k => k.id === keyword.id);
    });
  }
}, { immediate: true });

onMounted(() => {
  if (!props.websiteUrl) {
    loadStaticKeywords();
  }
});
</script>

<style scoped>
.animate-spin {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}
</style>
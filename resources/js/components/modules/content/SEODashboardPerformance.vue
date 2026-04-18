<template>
  <div class="bg-[#0E0E1B] p-2 mt-3">
    <div class="bg-[#131327] shadow-[0_0_15px_rgba(59,145,255,0.15)] w-full overflow-visible">

      <!-- Header -->
      <div
        class="px-6 py-4 border-b border-[#1F1F2B] flex flex-col sm:flex-row justify-between items-start sm:items-center"
      >
        <h2 class="text-[32px] font-semibold text-white leading-[100%] tracking-normal font-[Urbanist]">
          Performance against competitors
        </h2>

        <div class="text-xs text-gray-400" v-if="lastUpdated">
          SERPs Updated at: {{ lastUpdated }}
        </div>
        <div class="text-xs text-gray-400" v-else>Fetching data...</div>
      </div>

      <!-- competitorLoading and Error -->
      <div v-if="competitorloading" class="flex justify-center items-center py-12 text-gray-400">
        <svg
          class="animate-spin -ml-1 mr-3 h-8 w-8 text-gray-400"
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
          viewBox="0 0 24 24"
        >
          <circle
            class="opacity-25"
            cx="12"
            cy="12"
            r="10"
            stroke="currentColor"
            stroke-width="4"
          ></circle>
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          ></path>
        </svg>
        <span>competitorLoading data...</span>
      </div>

      <!-- ❌ Error Alert Box (same as your screenshot) -->
      <div
        v-if="error"
        class="w-[90%] mx-auto mt-6 bg-[#400000] border border-red-700 text-[#f87171] rounded-md p-4 flex flex-col items-center justify-center text-center shadow-lg"
      >
        <div class="flex items-center justify-center gap-2 mb-2">
          <i class="fas fa-exclamation-triangle text-[#f87171] text-lg"></i>
          <span class="text-sm font-medium">
            ⚠️ {{ error }}
          </span>
        </div>

        <button
          @click="retryFetch"
          class="bg-[#3B91FF] hover:bg-[#4CA2FF] text-white text-xs px-4 py-1.5 rounded transition-all duration-200"
        >
          Retry
        </button>
      </div>

      <!-- 🚫 No Data Found -->
      <div
        v-else-if="!competitorloading && !error && paginatedData.length === 0"
        class="flex flex-col items-center justify-center py-12 text-gray-400"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-10 w-10 mb-3 text-gray-500"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M9 13h6m2 7H7a2 2 0 01-2-2V6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v10a2 2 0 01-2 2z"
          />
        </svg>
        <p class="text-sm text-gray-400">No data found for this keyword or domain.</p>
      </div>

      <!-- Table -->
      <div v-else-if="!error && paginatedData.length > 0" class="relative w-full overflow-x-auto">
       <div class="overflow-x-auto overflow-y-hidden -mx-2 md:mx-0 px-2 lg:px-4">
         <table class="min-w-[1100px] md:min-w-[1300px] xl:min-w-[1500px] w-full border-collapse text-sm text-gray-300">
          <thead class="bg-[#1A1A2E] text-[#B0B2C3] uppercase text-[14px] border-b border-[#1E1E2D] font-[Urbanist]">
            <tr>
              <!-- YOU VS COMPETITION -->
              <th class="sticky left-0 bg-[#1A1A2E] px-6 py-3 text-left font-medium min-w-[320px]">
                YOU VS COMPETITION
              </th>

              <!-- POS -->
              <th class="py-3 text-center">POS</th>

              <!-- DA -->
              <th class="py-3 text-center">DA</th>

              <!-- DOMAIN RATING -->
              <th class="py-3 text-center cursor-pointer select-none" @click="sortBy('domainRating')">
                <div class="flex items-center justify-center gap-1">
                  <span>DOMAIN<br />RATING</span>
                  <div class="flex flex-col leading-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[14px] h-[14px]"
                      viewBox="0 0 24 24" fill="none" stroke="currentColor"
                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      :class="[sortField === 'domainRating' && sortDirection === 'asc' ? 'text-[#3B91FF]' : 'text-[#DBDBDB]']">
                      <path d="M18 15l-6-6-6 6" />
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[14px] h-[14px] -mt-[2px]"
                      viewBox="0 0 24 24" fill="none" stroke="currentColor"
                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      :class="[sortField === 'domainRating' && sortDirection === 'desc' ? 'text-[#3B91FF]' : 'text-[#DBDBDB]']">
                      <path d="M6 9l6 6 6-6" />
                    </svg>
                  </div>
                </div>
              </th>

              <!-- REF. DOMAINS -->
              <th class="py-3 text-center cursor-pointer select-none" @click="sortBy('refDomains')">
                <div class="flex items-center justify-center gap-1">
                  <span>REF.<br />DOMAINS</span>
                  <div class="flex flex-col leading-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[14px] h-[14px]"
                      viewBox="0 0 24 24" fill="none" stroke="currentColor"
                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      :class="[sortField === 'refDomains' && sortDirection === 'asc' ? 'text-[#3B91FF]' : 'text-[#DBDBDB]']">
                      <path d="M18 15l-6-6-6 6" />
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[14px] h-[14px] -mt-[2px]"
                      viewBox="0 0 24 24" fill="none" stroke="currentColor"
                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      :class="[sortField === 'refDomains' && sortDirection === 'desc' ? 'text-[#3B91FF]' : 'text-[#DBDBDB]']">
                      <path d="M6 9l6 6 6-6" />
                    </svg>
                  </div>
                </div>
              </th>

              <!-- SPAM SCORE -->
              <th class="py-3 text-center">SPAM<br />SCORE</th>

              <!-- LOAD TIME -->
              <th class="py-3 text-center">LOAD<br />TIME</th>

              <!-- CONTENT SCORE -->
              <th class="py-3 text-center cursor-pointer select-none" @click="sortBy('contentScore')">
                <div class="flex items-center justify-center gap-1">
                  <span>CONTENT<br />SCORE</span>
                  <div class="flex flex-col leading-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[14px] h-[14px]"
                      viewBox="0 0 24 24" fill="none" stroke="currentColor"
                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      :class="[sortField === 'contentScore' && sortDirection === 'asc' ? 'text-[#3B91FF]' : 'text-[#DBDBDB]']">
                      <path d="M18 15l-6-6-6 6" />
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[14px] h-[14px] -mt-[2px]"
                      viewBox="0 0 24 24" fill="none" stroke="currentColor"
                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      :class="[sortField === 'contentScore' && sortDirection === 'desc' ? 'text-[#3B91FF]' : 'text-[#DBDBDB]']">
                      <path d="M6 9l6 6 6-6" />
                    </svg>
                  </div>
                </div>
              </th>

              <!-- WORDS MIS. IN TITLE -->
              <th class="py-3 text-center">WORDS MIS.<br />IN TITLE</th>

              <!-- WORD COUNT -->
              <th class="py-3 text-center cursor-pointer select-none" @click="sortBy('wordCount')">
                <div class="flex items-center justify-center gap-1">
                  <span>WORD<br />COUNT</span>
                  <div class="flex flex-col leading-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[14px] h-[14px]"
                      viewBox="0 0 24 24" fill="none" stroke="currentColor"
                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      :class="[sortField === 'wordCount' && sortDirection === 'asc' ? 'text-[#3B91FF]' : 'text-[#DBDBDB]']">
                      <path d="M18 15l-6-6-6 6" />
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[14px] h-[14px] -mt-[2px]"
                      viewBox="0 0 24 24" fill="none" stroke="currentColor"
                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      :class="[sortField === 'wordCount' && sortDirection === 'desc' ? 'text-[#3B91FF]' : 'text-[#DBDBDB]']">
                      <path d="M6 9l6 6 6-6" />
                    </svg>
                  </div>
                </div>
              </th>

              <!-- READABILITY -->
              <th class="py-3 text-center">READABILITY</th>

              <!-- DOMAIN TRAFFIC -->
              <th class="py-3 text-center cursor-pointer select-none" @click="sortBy('domainTraffic')">
                <div class="flex items-center justify-center gap-1">
                  <span>DOMAIN<br />TRAFFIC</span>
                  <div class="flex flex-col leading-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[14px] h-[14px]"
                      viewBox="0 0 24 24" fill="none" stroke="currentColor"
                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      :class="[sortField === 'domainTraffic' && sortDirection === 'asc' ? 'text-[#3B91FF]' : 'text-[#DBDBDB]']">
                      <path d="M18 15l-6-6-6 6" />
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[14px] h-[14px] -mt-[2px]"
                      viewBox="0 0 24 24" fill="none" stroke="currentColor"
                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      :class="[sortField === 'domainTraffic' && sortDirection === 'desc' ? 'text-[#3B91FF]' : 'text-[#DBDBDB]']">
                      <path d="M6 9l6 6 6-6" />
                    </svg>
                  </div>
                </div>
              </th>
            </tr>
          </thead>


          <tbody class="bg-[#131327] divide-y divide-[#1E1E2D]">
            <tr
              v-for="(competitor, index) in paginatedData"
              :key="index"
              class="hover:bg-[#1A1A2E] transition-colors duration-150"
            >
              <!-- Website -->
              <td class="sticky left-0 bg-[#131327] px-6 py-4">
                <div class="flex items-start gap-3">
                  <img
                    :src="competitor.favicon"
                    class="w-4 h-4 mt-1"
                    @error="handleImageError"
                  />
                  <div>
                    <div class="font-medium text-gray-100 text-sm mb-1">{{ competitor.title }}</div>
                    <a
                      :href="competitor.url"
                      target="_blank"
                      class="text-xs text-[#3B91FF] hover:underline"
                    >
                      {{ competitor.url }}
                    </a>
                  </div>
                </div>
              </td>

              <!-- Position -->
              <td class="text-center text-gray-300">{{ competitor.position || '-' }}</td>

              <!-- DA -->
              
              <td class="text-center">
                <div
                  v-if="competitor.da"
                  class="inline-flex items-center justify-center px-2 py-[2px] rounded-md text-[11px] font-medium border transition-all duration-200"
                  :style="{
                    borderColor: getDAColor(competitor.da),
                    backgroundColor: hexToRgba(getDAColor(competitor.da))
                  }"
                >
                  <div
                    class="w-2 h-2 rounded-full mr-2"
                    :style="{ backgroundColor: getDAColor(competitor.da) }"
                  ></div>
                  <span class="font-semibold text-gray-100">{{ competitor.da }}</span>
                </div>
                <span v-else class="text-gray-600">-</span>
              </td>

            <!-- Domain Rating -->
            <td class="text-center">
              <div
                v-if="competitor.domainRating"
                class="inline-flex items-center justify-center px-2 py-[2px] rounded-md text-[11px] font-medium border transition-all duration-200"
                :style="{
                  borderColor: getDomainRatingColor(competitor.domainRating),
                  backgroundColor: hexToRgba(getDomainRatingColor(competitor.domainRating))
                }"
              >
                <div
                  class="w-2 h-2 rounded-full mr-2"
                  :style="{ backgroundColor: getDomainRatingColor(competitor.domainRating) }"
                ></div>
                <span class="font-semibold text-gray-100">
                  {{ competitor.domainRating }}
                </span>
              </div>
              <span v-else class="text-gray-600">-</span>
            </td>

              <!-- Ref Domains -->
              <td class="text-center">
                <div
                  v-if="competitor.refDomains"
                  class="inline-flex items-center justify-center px-2 py-[2px] rounded-md text-[11px] font-medium border transition-all duration-200"
                  :style="{
                    borderColor: getRefDomainColor(competitor.refDomains),
                    backgroundColor: hexToRgba(getRefDomainColor(competitor.refDomains))
                  }"
                >
                  <div
                    class="w-2 h-2 rounded-full mr-2"
                    :style="{ backgroundColor: getRefDomainColor(competitor.refDomains) }"
                  ></div>
                  <span class="font-semibold text-gray-100">
                    {{ formatNumber(competitor.refDomains) }}
                  </span>
                </div>
                <span v-else class="text-gray-600">-</span>
              </td>


              <!-- Spam Score -->
              <td class="text-center">
                <span class="text-gray-400">-</span>
              </td>

              <!-- Load Time -->
              <td class="text-center">
                <div
                  v-if="competitor.loadTime"
                  class="inline-flex items-center justify-center px-2 py-[2px] rounded-md text-[11px] font-medium border transition-all duration-200"
                  :style="{
                    borderColor: getLoadTimeColor(competitor.loadTime),
                    backgroundColor: hexToRgba(getLoadTimeColor(competitor.loadTime))
                  }"
                >
                  <div
                    class="w-2 h-2 rounded-full mr-2"
                    :style="{ backgroundColor: getLoadTimeColor(competitor.loadTime) }"
                  ></div>
                  <span class="font-semibold text-gray-100">
                    {{ competitor.loadTime }}s
                  </span>
                </div>

                <span v-else class="text-gray-600">-</span>
              </td>


              <!-- Content Score -->
            <td class="text-center">
              <div
                v-if="competitor.contentScore"
                class="inline-flex items-center justify-center px-2 py-[2px] rounded-md text-[11px] font-medium border transition-all duration-200"
                :style="{
                  borderColor: getContentScoreColor(competitor.contentScore),
                  backgroundColor: hexToRgba(getContentScoreColor(competitor.contentScore))
                }"
              >
                <div
                  class="w-2 h-2 rounded-full mr-2"
                  :style="{ backgroundColor: getContentScoreColor(competitor.contentScore) }"
                ></div>
                <span class="font-semibold text-gray-100">
                  {{ competitor.contentScore }}
                </span>
              </div>

              <span v-else class="text-gray-600">-</span>
            </td>


              <!-- Words Missing -->
              <td class="text-center text-gray-300">
                {{ competitor.wordsMissing || 0 }}
              </td>

              <!-- Word Count -->
              <td class="text-center text-gray-300">
                {{ formatNumber(competitor.wordCount) }}
              </td>

              <!-- Readability -->
              <td class="text-center">
                  <div
                    v-if="competitor.readability"
                    class="inline-flex items-center justify-center px-2 py-[2px] rounded-md text-[11px] font-medium border transition-all duration-200"
                    :style="{
                      borderColor: getReadabilityColor(competitor.readability),
                      backgroundColor: hexToRgba(getReadabilityColor(competitor.readability))
                    }"
                  >
                    <div
                      class="w-2 h-2 rounded-full mr-2"
                      :style="{ backgroundColor: getReadabilityColor(competitor.readability) }"
                    ></div>
                    <span class="font-semibold text-gray-100">
                      {{ competitor.readability }}
                    </span>
                  </div>
                  <span v-else class="text-gray-600">-</span>
              </td>

              <!-- Domain Traffic -->
              <td class="text-center text-gray-300">
                {{ formatTraffic(competitor.domainTraffic) }}
              </td>
            </tr>
          </tbody>
        </table>
        </div>
      </div>

      <!-- Footer -->
      <div
        class="px-6 py-4 border-t border-[#1E1E2D] bg-[#131327] flex justify-end items-center"
      >
        <div class="flex items-center space-x-1">
          <button
            @click="goToPage(currentPage - 1)"
            :disabled="currentPage === 1"
            class="px-3 py-1 text-xs text-gray-500 hover:text-white disabled:opacity-40"
          >
            ‹
          </button>
          <button
            v-for="page in visiblePages"
            :key="page"
            @click="goToPage(page)"
            :class="[
              'px-3 py-1 rounded text-xs border transition',
              currentPage === page
                ? 'bg-[#3B91FF] border-[#3B91FF] text-white'
                : 'border-[#2A2A3A] text-gray-400 hover:text-white'
            ]"
          >
            {{ page }}
          </button>
          <button
            @click="goToPage(currentPage + 1)"
            :disabled="currentPage === totalPages"
            class="px-3 py-1 text-xs text-gray-500 hover:text-white disabled:opacity-40"
          >
            ›
          </button>
        </div>
      </div>
    </div>
  </div>
</template>


<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import axios from 'axios';

// Circular Progress Component - Exact UI Match
const emit = defineEmits(["child-done"]);

const props = defineProps({
  url: {
    type: String,
    required: true,
  },
  keyword: {
    type: String,
    required: true,
  },
  location: {
    type: String,
    required: true,
  },
  id: {
    type: Number,
    required: true,
  },
  selectedKeyword: {
    type: String,
    required: true
  },
  refresh: { type: Number, default: 0 },
  parentReady: { type: Boolean, default: false }, // ✅ NEW
});

const CircularProgress = {
  props: {
    value: {
      type: Number,
      required: true
    },
  },
  template: `
    <div class="relative inline-flex items-center justify-center">
      <svg
        width="30"
        height="30"
        class="transform -rotate-90"
        viewBox="0 0 30 30"
      >
        <!-- Background circle -->
        <circle
          cx="15"
          cy="15"
          r="13"
          stroke="#ddd"
          stroke-width="3"
          fill="none"
        />
        <!-- Progress circle -->
        <circle
          cx="15"
          cy="15"
          r="13"
          :stroke="getColor(value)"
          stroke-width="3"
          fill="none"
          :stroke-dasharray="circumference"
          :stroke-dashoffset="strokeDashoffset"
          stroke-linecap="round"
          class="transition-all duration-500 ease-out"
        />
      </svg>
      <span
        class="absolute text-xs font-semibold text-black"
        style="font-size: 10px;"
      >
        {{ value }}
      </span>
    </div>
  `,
  computed: {
    radius() {
      return 13
    },
    circumference() {
      return 2 * Math.PI * this.radius
    },
    strokeDashoffset() {
      return this.circumference - (this.value / 100) * this.circumference
    }
  },
  methods: {
    getColor(value) {
      if (value >= 70) return '#52d477' // green
      if (value >= 50) return '#ff8536' // orange
      if (value >= 25) return '#f43f5e' // red
      return '#f43f5e' // red
    }
  }
}

// State management
const competitorloading = ref(true);
const error = ref(null);
const currentPage = ref(1);
const itemsPerPage = ref(10);
const sortField = ref('');
const sortDirection = ref('asc');
const lastUpdated = ref(null);

// Function to map API response keys to component's expected keys
const mapApiResponseToTableData = (data) => {
  // Assuming the API response has a 'competitors' array and 'keyword'
  if (!data || !data.competitors) {
    return [];
  }

  // Create a copy to sort and manipulate
  const sortedCompetitors = [...data.competitors].sort((a, b) => {
    // Sort by content_score in descending order by default
    return (b.content_score || 0) - (a.content_score || 0);
  });
  
  return sortedCompetitors.map((item, index) => {
    console.log(`Mapping competitor ${index + 1}:`, {
      url: item.url,
      domain_rating: item.domain_rating,
      page_referring_domains: item.page_referring_domains,
      domain_authority: item.domain_authority,
      content_score: item.content_score
    });

    const mappedItem = {
      url: item.competitor_url,
      title: item.competitor_name || item.competitor_url.replace(/^https?:\/\/(www\.)?/, '').split('/')[0],
      position: item.position,
      da: item.da,
      domainRating: item.domain_rating,
      refDomains: item.ref_domains,   // ✅ API sends ref_domains
      spamScore: item.spam_score,
      loadTime: item.load_time,
      contentScore: item.content_score,
      wordsMissing: item.words_mis_in_title, // ✅ API key
      wordCount: item.word_count,
      readability: item.readability,
      domainTraffic: item.domain_traffic,
      favicon: `https://www.google.com/s2/favicons?sz=16&domain_url=${item.competitor_url}`
    };


    console.log(`Mapped competitor ${index + 1}:`, {
      domainRating: mappedItem.domainRating,
      refDomains: mappedItem.refDomains
    });

    return mappedItem;
  });
};

// All computed properties for full functionality
const sortedData = computed(() => {
  let data = [...tableData.value];
  if (sortField.value) {
    data.sort((a, b) => {
      const aVal = a[sortField.value];
      const bVal = b[sortField.value];
      
      if (aVal === null || aVal === undefined) return 1;
      if (bVal === null || bVal === undefined) return -1;
      
      let comparison = 0;
      if (typeof aVal === 'string') {
        comparison = aVal.localeCompare(bVal);
      } else {
        comparison = aVal - bVal;
      }
      
      return sortDirection.value === 'asc' ? comparison : -comparison;
    });
  }
  return data;
});

const tableData = ref([]);
const allKeywordData = ref([]);

const totalPages = computed(() => Math.ceil(sortedData.value.length / itemsPerPage.value));
const startIndex = computed(() => (currentPage.value - 1) * itemsPerPage.value);
const endIndex = computed(() => startIndex.value + itemsPerPage.value);

const paginatedData = computed(() => {
  return sortedData.value.slice(startIndex.value, endIndex.value);
});

const visiblePages = computed(() => {
  const pages = [];
  const start = Math.max(1, currentPage.value - 2);
  const end = Math.min(totalPages.value, currentPage.value + 2);
  
  for (let i = start; i <= end; i++) {
    pages.push(i);
  }
  
  return pages;
});

// Complete functionality methods
const sortBy = (field) => {
  if (sortField.value === field) {
    sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
  } else {
    sortField.value = field;
    sortDirection.value = 'asc';
  }
  currentPage.value = 1;
};

const getSortIconClass = (field, direction) => {
  if (sortField.value !== field) return 'text-gray-400';
  if (sortDirection.value === direction) return 'text-gray-700';
  return 'text-gray-400';
};

const goToPage = (page) => {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page;
  }
};

const formatNumber = (num) => {
  if (num === null || num === undefined) return '0';
  return num.toLocaleString();
};

const formatTraffic = (traffic) => {
  if (traffic === null || traffic === undefined) return '0';
  
  if (traffic >= 1000000000) {
    return Math.round(traffic / 1000000000) + 'B';
  }
  if (traffic >= 1000000) {
    return Math.round(traffic / 1000000) + 'M';
  }
  if (traffic >= 1000) {
    return (traffic / 1000).toFixed(1) + 'K';
  }
  
  return traffic.toString();
};

const handleImageError = (event) => {
  const domain = event.target.alt || 'example.com';
  event.target.src = `https://www.google.com/s2/favicons?sz=16&domain_url=${domain}`;
};

// Domain Rating styling functions
const getDomainRatingClass = (rating) => {
  if (rating >= 70) return 'bg-green-100 border border-green-300';
  if (rating >= 50) return 'bg-blue-100 border border-blue-300';
  if (rating >= 30) return 'bg-yellow-100 border border-yellow-300';
  return 'bg-red-100 border border-red-300';
};

const getDomainRatingDotClass = (rating) => {
  if (rating >= 70) return 'bg-green-500';
  if (rating >= 50) return 'bg-blue-500';
  if (rating >= 30) return 'bg-yellow-500';
  return 'bg-red-500';
};

// Get domain rating label for tooltips
const getDomainRatingLabel = (rating) => {
  if (rating >= 70) return 'Excellent';
  if (rating >= 50) return 'Good';
  if (rating >= 30) return 'Average';
  return 'Poor';
};

function getRefDomainColor(refDomains) {
  if (refDomains === null || refDomains === undefined) return '#6B7280'; // gray
  if (refDomains <= 50) return '#EF4444'; // red (low backlinks)
  if (refDomains <= 200) return '#F97316'; // orange (moderate)
  if (refDomains <= 500) return '#FACC15'; // yellow (good)
  if (refDomains <= 1000) return '#22C55E'; // green (strong)
  return '#3B82F6'; // blue (excellent)
}


// Convert HEX to RGBA with custom opacity (for soft background shade)
function hexToRgba(hex, opacity = 0.15) {
  if (!hex) return `rgba(107,114,128,${opacity})`; // gray fallback
  const bigint = parseInt(hex.replace('#', ''), 16);
  const r = (bigint >> 16) & 255;
  const g = (bigint >> 8) & 255;
  const b = bigint & 255;
  return `rgba(${r}, ${g}, ${b}, ${opacity})`;
}


const viewSchema = () => {
  // `alert()` is not allowed in Canvas. Replaced with console.log.
  console.log('Schema.org functionality: This would open the schema markup for all SERP results.');
};

function getDAColor(da) {
  if (da === null || da === undefined) return '#6B7280'; // gray for missing
  if (da <= 20) return '#EF4444'; // red
  if (da <= 40) return '#F97316'; // orange
  if (da <= 60) return '#FACC15'; // yellow
  if (da <= 80) return '#22C55E'; // green
  return '#3B82F6'; // blue
}

function getDomainRatingColor(rating) {
  if (rating === null || rating === undefined) return '#6B7280'; // gray for missing
  if (rating >= 70) return '#22C55E'; // green
  if (rating >= 50) return '#FACC15'; // yellow
  if (rating >= 30) return '#FB923C'; // orange
  return '#EF4444'; // red
}

function getReadabilityColor(level) {
  if (!level) return '#6B7280'; // gray for missing
  const normalized = level.trim().toLowerCase();

  if (normalized === 'high' || normalized === 'good' || normalized === 'excellent')
    return '#22C55E'; // green

  if (normalized === 'medium' || normalized === 'average')
    return '#FACC15'; // yellow

  if (normalized === 'low' || normalized === 'poor')
    return '#EF4444'; // red

  return '#6B7280'; // fallback gray
}

function getLoadTimeColor(time) {
  if (time === null || time === undefined) return '#6B7280'; // gray for missing

  const numericTime = parseFloat(time);

  if (numericTime <= 1) return '#22C55E'; // 🟢 Excellent (fast)
  if (numericTime <= 3) return '#FACC15'; // 🟡 Average
  if (numericTime <= 5) return '#FB923C'; // 🟠 Slow
  return '#EF4444'; // 🔴 Very slow
}

function getContentScoreColor(score) {
  if (score === null || score === undefined) return '#6B7280'; // gray for missing

  if (score >= 80) return '#22C55E'; // 🟢 Excellent
  if (score >= 60) return '#FACC15'; // 🟡 Good
  if (score >= 40) return '#FB923C'; // 🟠 Fair
  return '#EF4444'; // 🔴 Poor
}



const fetchCompetitorData = async () => {
  competitorloading.value = true;
  error.value = null;
  const postData = {
    keyword: props.keyword,
    location: props.location,
    url: props.url,
    page_audit_id: props.id,
  };

  const apiUrl = `${import.meta.env.VITE_API_BASE_URL || '/api'}/serp-data`;

  try {
    const response = await fetch(apiUrl, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Authorization: `Bearer ${localStorage.getItem("token")}`,
      },
      body: JSON.stringify(postData),
    });

    if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);

    const responseData = await response.json();
    console.log("Full API Data", responseData);

    // ✅ Check if valid array returned
    if (responseData.data && Array.isArray(responseData.data) && responseData.data.length > 0) {
      allKeywordData.value = responseData.data;

      // Extract first keyword from props
      const keywordsArray = props.keyword.split(",").map(k => k.trim()).filter(Boolean);

      if (keywordsArray.length > 0) {
        filterTableByKeyword(keywordsArray[0]);
      } else {
        tableData.value = [];
      }

      lastUpdated.value = new Date().toLocaleString();
    } else {
      // 🚫 No data found case
      console.warn("⚠️ No data found for this query");
      tableData.value = [];
      allKeywordData.value = [];
      error.value = "No data found for this keyword or URL.";
    }
  } catch (err) {
    //  Network or server failure
    console.error("Failed to fetch data:", err);
    error.value = "Failed to fetch data. Please check your connection or try again.";
  } finally {
    competitorloading.value = false;
  }
};



const retryFetch = async () => {
  error.value = null;
  competitorloading.value = true;
  await fetchCompetitorData();
};



const filterTableByKeyword = (keyword) => {
  if (!keyword || !allKeywordData.value.length) {
    tableData.value = [];
    return;
  }

  const block = allKeywordData.value.find(item => item.keyword === keyword);
  tableData.value = block ? mapApiResponseToTableData(block) : [];
};


onMounted(() => {
  //fetchCompetitorData();
})


watch(
  () => [props.parentReady, props.refresh],
  async ([ready]) => {
    if (!ready) {
      // ✅ agar already data loaded hai to loader wapas na chalao
      if (tableData.value.length) return
      competitorloading.value = true
      return
    }

    error.value = null
    tableData.value = []
    lastUpdated.value = null

    competitorloading.value = true
    await fetchCompetitorData()
    competitorloading.value = false

    emit("child-done")
  },
  { immediate: true }
)


watch(
  () => props.selectedKeyword,
  (newKeyword) => {
    console.log("🔄 Keyword changedadadaddaadadadadadadadadadadadad:", newKeyword);
    filterTableByKeyword(newKeyword);
  }
);

watch(() => props.selectedKeyword, (n, o) => {
  console.log("prop changed from", o, "to", n);
});



</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700&display=swap');
.overflow-x-auto::-webkit-scrollbar {
  height: 8px;
}

.overflow-x-auto::-webkit-scrollbar-track {
  background: #f8fafc;
  border-radius: 4px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 4px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

/* Fix for mobile clipping and sticky alignment */
/* Fix sticky overlap background */
/* --- Sticky column fix --- */
.sticky {
  position: sticky;
  left: 0;
  z-index: 5;
  background-color: #131327 !important;
  box-shadow: 2px 0 6px rgba(0, 0, 0, 0.45);
}

/* Keep hover styles smooth */
tbody tr:hover td.sticky {
  background-color: #1A1A2E !important;
  z-index: 6;
}

/* --- Make only one scroll layer --- */
.bg-\[\#131327\] {
  overflow: visible !important;
}

/* --- Responsive scroll + min widths --- */
@media (max-width: 768px) {
  .overflow-x-auto {
    -webkit-overflow-scrolling: touch;
  }
  table {
    min-width: 950px !important;
  }
}

/* Base table width for larger viewports */
table {
  min-width: 1600px;
}


/* Typography refinements */
.leading-tight {
  line-height: 1.1;
}

/* Sort icon spacing */
.flex.items-center.justify-center.gap-1 svg {
  margin-top: 1px;
}


/* --- FIXED DARK HOVER LOGIC --- */
tbody tr:hover {
  background-color: #1A1A2E !important; /* smooth dark hover */
  transition: background-color 0.2s ease-in-out;
}

/* keep the sticky column dark on hover */
tbody tr:hover td.sticky {
  background-color: #1A1A2E !important;
}


h2 {
  font-family: 'Urbanist', sans-serif;
}


th {
  font-family: 'Urbanist', sans-serif;
  font-weight: 500;
  font-size: 14px;
  letter-spacing: 0;
  color: #b0b2c3;
  text-transform: uppercase;
  user-select: none;
}

th:hover {
  color: #ffffff;
  transition: color 0.2s ease-in-out;
}

svg {
  transition: all 0.2s ease-in-out;
}


th svg {
  transition: color 0.2s ease-in-out, opacity 0.2s ease-in-out;
}

th:hover span {
  color: #ffffff;
}

.flex.flex-col svg {
  margin-top: 1px;
}



</style>

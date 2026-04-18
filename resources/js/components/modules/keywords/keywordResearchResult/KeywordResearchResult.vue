<script setup>
import { ref, computed, reactive, watch, inject } from "vue";

import KeywordDifficultyCard from "./KeywordDifficultyCard.vue";
import AverageSearchesCard from "./AverageSearchesCard.vue";
import TopicalTrafficCard from "./TopicalTrafficCard.vue";
import CpcPlaCard from "./CpcPlaCard.vue";
import TopBar from "./TopBar.vue";
import KeywordDetails from "./KeywordDetails.vue";
import KeywordBucketCard from "./KeywordBucketCard.vue"
import CompetitionCards from "./CompetitionCards.vue"
import TopGoogleAdsBuyRecommendations from "@/components/modules/keywords/keywordResearchResult/TopGoogleAdsBuyRecommendations.vue";
import SiteMetricsSearch from "../../site-metrics/SiteMetricsSearch.vue";
import GraphPanel from "@/components/common/GraphPanel.vue";
import OverlappingContentWrapper from "../../../common/OverlappingContentWrapper.vue";

import { chartTypes } from "../../../../../utils/helper";

/* Props/Emits */
const props = defineProps({ keyword: { type: String, required: true } });
const emit = defineEmits(["back"]);

/* Injections (provided by parent) */
const keywordData = inject("keywordResearchData", ref(null));
const isLoadingKeyword = inject("isLoadingKeywordData", ref(false));

/* Local state */
const state = reactive({ keyword: props.keyword });

// Simple watch to update local state when keyword prop changes
watch(() => props.keyword, k => { 
  if (k) state.keyword = k 
}, { immediate: true });

/* helpers (unchanged) */
const isNum = v => typeof v === "number" && !Number.isNaN(v);
const nOrDash = v => (isNum(v) ? v : "–");
const splitDesktop = vol => (isNum(vol) ? Math.round(vol * 0.59) : "–");
const splitMobile  = vol => (isNum(vol) ? Math.round(vol * 0.41) : "–");
const barsFromDensity = d => (isNum(d) ? Math.max(1, Math.min(15, Math.ceil(d * 15))) : 0);
function difficultyLabel(score){ if(!isNum(score)) return "Analyzing..."; if(score<30) return "Easy"; if(score<70) return "Medium"; return "Hard" }
function difficultyDesc(score){ if(!isNum(score)) return "Analyzing keyword difficulty..."; if(score<30) return "This keyword is relatively easy to rank for with good content."; if(score<70) return "This keyword requires moderate effort to rank for."; return "This keyword is competitive and difficult to rank for." }

/* normalize API object (unchanged) */
const api = computed(() => {
  const raw = keywordData.value;
  if (!raw) return null;
  return Array.isArray(raw) ? (raw[0] || null) : raw;
});

// Build the details payload from API
const details = computed(() => {
  // Line series from DFS monthly_searches
  const points = (api.value?.historical_search_volume ?? []).map(p => ({
    x: p.date, y: p.volume
  }));

  const graphs = [{
    id: "historical_search_volume",
    type: chartTypes.line,
    name: "Historical Search Volume",
    record: [{ label: "Volume", data: points }]
  }];

  // Country table rows
  const countries = (api.value?.country_volumes ?? []).map(c => ({
    code: c.code, name: c.name, volume: c.volume
  }));

  return { graphs, countries };
});

/* cards (unchanged) */
const difficultyCard = computed(() => {
  const kd = api.value?.keyword_difficulty ?? null;
  return { score: isNum(kd) ? kd : null, label: difficultyLabel(kd), description: difficultyDesc(kd) };
});
const avgSearchesCard = computed(() => {
  const vol = api.value?.search_volume ?? null;
  const countryCode = (api.value?.country || "US").toLowerCase();
  return {
    country: { code: countryCode, name: api.value?.country || "US" },
    totals: { all: isNum(vol) ? vol : "–", desktop: splitDesktop(vol), mobile: splitMobile(vol) },
    serpFeatures: []
  };
});
const topicalCard = computed(() => {
  const topicalVol = api.value?.topical_search_volume ?? null;
  const tp = api.value?.traffic_potential ?? null;
  return {
    searchVolume: Number.isFinite(topicalVol) ? topicalVol : '–',
    trafficPotential: Number.isFinite(tp) ? tp : '–',
    topLink: api.value?.top_ranking_url || null, 
  };
});
const cpcCard = computed(() => {
  const cpc = isNum(api.value?.cpc)
  ? Math.round(api.value.cpc * 100) / 100  // -> number like 3.33
  : null;
  const comp = api.value?.competition_density ?? null;
  const paid = api.value?.paid_clicks_pct ?? null;
  return { value: isNum(cpc) ? cpc : "–", competitiveDensity: isNum(comp) ? comp : "–", paidClicksPct: isNum(paid) ? paid : "–", bars: barsFromDensity(comp) };
});
const plaCard = computed(() => {
  const pla = api.value?.pla_total_ads ?? null;
  return { totalAds: isNum(pla) ? pla : "–" };
});

const buckets = computed(() => api.value?.buckets ?? []);

const competition = computed(() => {
  // use backend if available
  if (api.value?.competition) return api.value.competition;

  // fallback (if API not yet ready)
  return {
    homepages: 0,
    govEduCount: 0,
    monthlyClicks: null,
    worthUsd: null,
    positionText: 'For Position 1',
    keywordsInTitle: 0,
    keywordsInUrl: 0,
    domainDiversity: 0,
    social: [
      { name: 'Wikipedia', icon: 'https://cdn.simpleicons.org/wikipedia', active: false },
      { name: 'Facebook',  icon: 'https://cdn.simpleicons.org/facebook/1877F2', active: false },
      { name: 'Twitter',   icon: 'https://cdn.simpleicons.org/twitter/1DA1F2', active: false },
      { name: 'YouTube',   icon: 'https://cdn.simpleicons.org/youtube/FF0000', active: false },
      { name: 'Pinterest', icon: 'https://cdn.simpleicons.org/pinterest/E60023', active: false },
      { name: 'Tumblr',    icon: 'https://cdn.simpleicons.org/tumblr/36465D', active: false },
      { name: 'LinkedIn',  icon: 'https://cdn.simpleicons.org/linkedin/0A66C2', active: false }
    ]
  }
})

// <script setup> in KeywordResearchResult.vue
const serpTrendGraph = computed(() => api.value?.serp_position_trend ?? {
  id: 'serp-multi-line', type: chartTypes.line, name: 'SERP Position Trend', record: []
});

// Historical organic search results chart
const historicalOrganicGraph = computed(() => {
  const rawData = api.value?.historical_organic_search_results;
  console.log('Raw historical data:', rawData);
  
  if (!rawData) {
    return {
      id: 'historical-organic-search-results', 
      type: chartTypes.line, 
      name: 'Historical Organic Search Results', 
      record: []
    };
  }

  // Create labels array for X-axis
  const labels = rawData.record[0]?.data?.map(point => {
    const date = new Date(point.x);
    return date.toLocaleDateString('en-US', { 
      year: 'numeric', 
      month: 'short' 
    });
  }) || [];

  // Transform data for Chart.js with formatted x values
  const transformedRecord = rawData.record.map(item => ({
    ...item,
    data: item.data.map((point, index) => ({
      x: labels[index], // Use formatted labels as x values
      y: point.y
    }))
  }));

  console.log('Labels:', labels);
  console.log('Transformed record:', transformedRecord);

  return {
    ...rawData,
    record: transformedRecord,
    labels: labels
  };
});

// Chart theme for historical organic search results
const historicalOrganicGraphTheme = computed(() => {
  return {
    responsive: true,
    maintainAspectRatio: false,
    layout: {
      padding: {
        top: 20,
        bottom: 40,
        left: 20,
        right: 20
      }
    },
    scales: {
      x: {
        type: 'category',
        title: {
          display: false
        },
        grid: {
          display: true,
          color: '#f3f4f6'
        },
        ticks: {
          maxTicksLimit: 12,
          maxRotation: 45,
          minRotation: 0,
          font: {
            size: 11
          }
        }
      },
      y: {
        type: 'linear',
        reverse: true, // Lower ranks (1, 2, 3) at the top
        min: 0.5,
        max: 6.5,
        ticks: {
          stepSize: 1,
          callback: function(value) {
            return Math.round(value);
          }
        },
        title: {
          display: true,
          text: 'Search Rank'
        },
        grid: {
          display: true,
          color: '#f3f4f6'
        }
      }
    },
    plugins: {
      legend: {
        display: true,
        position: 'top',
        labels: {
          usePointStyle: true,
          pointStyle: 'circle',
          padding: 20
        }
      },
      tooltip: {
        callbacks: {
          title: function(context) {
            const date = new Date(context[0].label);
            return date.toLocaleDateString('en-US', { 
              year: 'numeric', 
              month: 'short' 
            });
          },
          label: function(context) {
            return `${context.dataset.label}: Rank ${context.parsed.y}`;
          }
        }
      }
    },
    elements: {
      line: {
        tension: 0, // Straight lines
        borderWidth: 3
      },
      point: {
        radius: 0, // Hide points for clean horizontal lines
        hoverRadius: 6
      }
    }
  };
});

const fmtCompact = (v) => {
  const n = Number(v);
  if (!Number.isFinite(n)) return '–';
  const abs = Math.abs(n);
  if (abs >= 1e9) return Math.round(n / 1e8) / 10 + 'B';
  if (abs >= 1e6) return Math.round(n / 1e5) / 10 + 'M';
  if (abs >= 1e3) return Math.round(n / 1e2) / 10 + 'K';
  return String(n);
};

const pillClass = (v) => {
  if (!isNum(v)) return "bg-transparent text-zinc-400 border-zinc-200";
  if (v >= 85)   return "bg-transparent text-emerald-700 border-emerald-100";
  if (v >= 60)   return "bg-transparent text-lime-700 border-lime-100";
  if (v >= 40)   return "bg-transparent text-amber-700 border-amber-100";
  return "bg-rose-50 text-rose-700 border-rose-100";
};

// SERP pagination state
const serpPaginationPage = ref(1);
const serpPageSize = 10;

const serpRows = computed(() => {
  const rows = api.value?.serp_overview ?? [];
  return rows.map(r => ({
    pos: r.pos,
    title: r.title,
    url: r.url,
    dr: isNum(r.dr) ? r.dr : null,
    da: isNum(r.da) ? r.da : null,
    backlinks: isNum(r.backlinks) ? fmtCompact(r.backlinks) : '–',
    refDomains: isNum(r.refDomains) ? fmtCompact(r.refDomains) : '–',
    traffic: isNum(r.traffic) ? fmtCompact(r.traffic) : '–',
    highlight: !!r.highlight
  }));
});

// Paginated SERP rows
const paginatedSerpRows = computed(() => {
  const startIndex = 0;
  const endIndex = serpPaginationPage.value * serpPageSize;
  return serpRows.value.slice(startIndex, endIndex);
});

// Check if there are more records to show
const hasMoreSerpRecords = computed(() => {
  return paginatedSerpRows.value.length < serpRows.value.length;
});

// Load more function
const loadMoreSerpRecords = () => {
  if (hasMoreSerpRecords.value) {
    serpPaginationPage.value++;
  }
};

// Reset pagination when keyword changes
watch(() => props.keyword, () => {
  serpPaginationPage.value = 1;
});

const advertisers = computed(() => {
  const rows = keywordData.value?.ads_advertisers;
  return Array.isArray(rows) ? rows : [];
});

const currentAds = computed(() => {
  const ads = keywordData.value?.current_ads;
  return Array.isArray(ads) ? ads : [];
});

const buyRecommendations = computed(() => {
  const recommendations = keywordData.value?.google_ads_buy_recommendations;
  return Array.isArray(recommendations) ? recommendations : [];
});

const sparkSvg = (type) => {
  const d =
    type === "up"
      ? "M2 16 L22 6 L68 2"
      : type === "flatPulse"
      ? "M2 14 L20 14 L22 8 L40 14 L42 8 L62 14"
      : type === "zigzag"
      ? "M2 14 L16 8 L30 14 L44 8 L58 14 L68 10"
      : type === "valley"
      ? "M2 12 L22 16 L42 10 L62 16"
      : "M2 14 L68 14";
  const svg =
    `<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 70 18'><path d='${d}' fill='none' stroke='%231D4ED8' stroke-width='2' stroke-linecap='round'/></svg>`;
  return `url("data:image/svg+xml;utf8,${svg}")`;
};



 
</script>

<template>
  <OverlappingContentWrapper header-style="pb-52 pt-1 px-5" content-style="pb-52 px-5">
    <template #header>
      <SiteMetricsSearch
        :consumed="0"
        :total="0"
        label="Keywords:"
        placeholder="Enter Keyword"
        v-model:domain="state.keyword"
        @search="() => {}"
        searchStyle="flex items-center rounded-md"
      />

      <div class="w-full h-px bg-neutral-200 mt-2" />

      <TopBar
        :title="`Keyword: ${state.keyword}`"
        :last-updated="api ? 'Just now' : '—'"
        :intents="api?.intents || []"
        @goBack="() => emit('back')"
      />

      <div class="-mt-4 grid gap-4 xl:gap-6 grid-cols-1 md:grid-cols-2 lg:grid-cols-4">
        <div class="relative min-h-[200px] flex">
          <KeywordDifficultyCard :data="difficultyCard" class="flex-1" />
          <div v-if="isLoadingKeyword" class="absolute inset-0 bg-[#131327] rounded-xl flex items-center justify-center">
            <div class="w-8 h-8 border-2 border-purple-500 border-t-transparent rounded-full animate-spin"></div>
          </div>
        </div>

        <div class="relative min-h-[200px] flex">
          <AverageSearchesCard :data="avgSearchesCard" class="flex-1" />
          <div v-if="isLoadingKeyword" class="absolute inset-0 bg-[#131327] rounded-xl flex items-center justify-center">
            <div class="w-8 h-8 border-2 border-purple-500 border-t-transparent rounded-full animate-spin"></div>
          </div>
        </div>

        <div class="relative min-h-[200px] flex">
          <TopicalTrafficCard :data="topicalCard" class="flex-1" />
          <div v-if="isLoadingKeyword" class="absolute inset-0 bg-[#131327] rounded-xl flex items-center justify-center">
            <div class="w-8 h-8 border-2 border-purple-500 border-t-transparent rounded-full animate-spin"></div>
          </div>
        </div>

        <div class="relative min-h-[200px] flex">
          <CpcPlaCard :cpc="cpcCard" :pla="plaCard" class="flex-1" />
          <div v-if="isLoadingKeyword" class="absolute inset-0 bg-[#131327] rounded-xl flex items-center justify-center">
            <div class="w-8 h-8 border-2 border-purple-500 border-t-transparent rounded-full animate-spin"></div>
          </div>
        </div>
      </div>
    </template>

    <template #content>
      <div class="mt-10 space-y-6">
        <!-- KeywordDetails Section -->
        <div class="relative">
          <KeywordDetails v-if="!isLoadingKeyword" :details="details" />
          <div v-else class="h-40 rounded-xl   shadow-sm flex items-center justify-center">
            <div class="w-8 h-8 border-2 border-purple-500 border-t-transparent rounded-full animate-spin"></div>
          </div>
        </div>

        <!-- Buckets Section -->
        <div class="relative">
          <div v-if="!isLoadingKeyword" class="grid grid-cols-1 gap-6 lg:grid-cols-3 rounded-2xl  bg-[#131327] shadow-sm">
            <KeywordBucketCard
              v-for="(b, i) in buckets"
              :key="i"
              v-bind="b"
            />
          </div>
          <div v-else class="h-32 rounded-2xl  bg-[#131327] text-white shadow-sm flex items-center justify-center">
            <div class="w-8 h-8 border-2 border-purple-500 border-t-transparent rounded-full animate-spin"></div>
          </div>
        </div>

        <!-- Competition Section -->
        <div>
          <div v-if="!isLoadingKeyword">
            <h2 class="mt-4 mb-2 text-lg font-semibold text-white">
              Keyword Competition for "{{ state.keyword }}"
            </h2>
            <div class="relative">
              <CompetitionCards  :data="competition" />
            </div>
          </div>
          <div v-else class="h-40 rounded-xl bg-[#131327] text-white  shadow-sm flex items-center justify-center">
            <div class="w-8 h-8 border-2 border-purple-500 border-t-transparent rounded-full animate-spin"></div>
          </div>
        </div>

        <div class="relative bg-[#131327] text-white rounded-lg  shadow-sm mb-8">
          <div v-if="!isLoadingKeyword">
            <div class="text-sm font-semibold tracking-wide text-white uppercase p-3">
              Historical Organic Search Results
            </div>
  
            <div class="h-96 px-4 pb-4">
              <GraphPanel
                :graphs="[historicalOrganicGraph]"
                :enable-period-filter="false"
                :span-gaps="false"
                bgColor="bg-transparent"
                :chart-options="historicalOrganicGraphTheme"
              />
            </div>

          </div>
          <div v-else class="h-40 rounded-xl bg-[#131327] text-white  shadow-sm flex items-center justify-center">
            <div class="w-8 h-8 border-2 border-purple-500 border-t-transparent rounded-full animate-spin"></div>
          </div>

        </div>

      <div class="bg-[#131327] text-white rounded-lg shadow-sm">
        <div v-if="!isLoadingKeyword">
          <div class="px-3 md:px-4 py-3 flex items-center justify-between">
            <div class="text-white font-semibold text-sm md:text-[15px]">
              SERP Overview for "<span class="italic">{{ state.keyword }}</span>"
            </div>
           
          </div>
          <!-- Table Header -->
          <div class="overflow-x-auto scrollbar-thin">
          <div
            class="grid items-center text-xs font-semibold uppercase tracking-wider text-zinc-400 bg-transparent border-t border-zinc-200 px-4 py-2"
            style="grid-template-columns: 64px minmax(200px, 1fr) 130px 146px 120px 146px 130px; min-width: 900px;"
          >
            <div>Pos</div>
            <div>Page / URL</div>
  
            <div class="th-right">
              <span>Domain Rating</span>
              <span class="sort-arrows" aria-hidden="true"></span>
            </div>
  
            <div class="th-right">
              <span>Domain Authority</span>
              <span class="sort-arrows" aria-hidden="true"></span>
            </div>
  
            <div class="th-right">
              <span>Backlinks</span>
              <span class="sort-arrows" aria-hidden="true"></span>
            </div>
  
            <div class="th-right">
              <span>Page Ref Domains</span>
              <span class="sort-arrows" aria-hidden="true"></span>
            </div>
  
            <div class="th-right">
              <span>Organic Traffic</span>
              <span class="sort-arrows" aria-hidden="true"></span>
            </div>
          </div>
          <div
            v-for="row in paginatedSerpRows"
            :key="row.pos"
            class="grid items-center px-4 py-3 border-t border-zinc-100"
            :class="row.highlight ? 'bg-blue-50/60' : 'hover:bg-transparent/60'"
            style="grid-template-columns: 64px minmax(200px, 1fr) 130px 146px 120px 146px 130px; min-width: 900px;"
          >
            <div class="text-sm text-white font-medium">{{ row.pos }}</div>
            <div class="flex flex-col gap-1">
              <div class="flex items-center gap-1">
                <a :href="row.url" target="_blank" class="text-blue-600 hover:underline text-[15px]">
                  {{ row.title }}
                </a>
                <svg viewBox="0 0 24 24" width="14" height="14" class="text-blue-600">
                  <path fill="currentColor" d="M7 10l5 5 5-5z" />
                </svg>
              </div>
              <div class="text-green-600 text-xs truncate">{{ row.url }}</div>
            </div>
            <div class="justify-self-end">
              <span
                class="inline-flex items-center gap-2 rounded-md border px-2 py-1 text-xs font-semibold"
                :class="pillClass(row.dr)"
              >
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-transparent"></span>
                {{ isNum(row.dr) ? row.dr : '–' }}
              </span>
            </div>
  
            <!-- DA -->
            <div class="justify-self-end">
              <span
                class="inline-flex items-center gap-2 rounded-md border px-2 py-1 text-xs font-semibold"
                :class="pillClass(row.da)"
              >
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-transparent"></span>
                {{ isNum(row.da) ? row.da : '–' }}
              </span>
            </div>
  
            <!-- Backlinks -->
            <div class="text-right text-sm text-white">{{ row.backlinks }}</div>
  
            <!-- Ref domains -->
            <div class="text-right text-sm text-white">{{ row.refDomains }}</div>
  
            <!-- Traffic -->
            <div class="text-right text-sm text-white">{{ row.traffic }}</div>
          </div>
  
          <!-- Load more -->
          <div v-if="hasMoreSerpRecords" class="px-4 py-4 flex justify-center">
            <button type="button" class="text-blue-600 hover:underline text-sm font-medium" @click="loadMoreSerpRecords">
              Load more ({{ paginatedSerpRows.length }} of {{ serpRows.length }})
            </button>
          </div>
  
          <!-- No More Records Message -->
          <div v-else-if="serpRows.length > 0" class="px-4 py-4 flex justify-center">
            <span class="text-zinc-500 text-sm">
              Showing all {{ serpRows.length }} results
            </span>
          </div>
          </div>
        </div>
        <div v-else class="h-40 rounded-xl bg-[#131327] text-white  shadow-sm flex items-center justify-center">
            <div class="w-8 h-8 border-2 border-purple-500 border-t-transparent rounded-full animate-spin"></div>
        </div>
      </div>

      <div class="mt-10 bg-[#131327] text-white rounded-lg shadow-sm">
        <div v-if="!isLoadingKeyword">

          <div class="px-3 md:px-4 py-3 text-white font-semibold text-sm md:text-[15px]">
            Most Successful Advertisers and Their Best Ads
          </div>
  
          <!-- Header row WITH sort arrows -->
          <div class="overflow-x-auto scrollbar-thin">
          <div
            class="grid items-center text-xs font-semibold uppercase tracking-wider text-zinc-400 border-t border-zinc-200 px-4 py-2 bg-transparent rounded-t-lg"
            style="grid-template-columns: minmax(200px, 1.6fr) 120px 120px 110px 70px 120px minmax(200px, 1fr); min-width: 900px;"
          >
            <div>Domain</div>
            <div class="th-right"><span>Monthly Budget</span><span class="sort-arrows" aria-hidden="true"></span></div>
            <div class="th-right"><span>Total Keywords</span><span class="sort-arrows" aria-hidden="true"></span></div>
            <div class="th-right"><span>Top of Page</span><span class="sort-arrows" aria-hidden="true"></span></div>
            <div class="th-right"><span>Ads</span><span class="sort-arrows" aria-hidden="true"></span></div>
            <div class="th-right"><span>Ad Position</span><span class="sort-arrows" aria-hidden="true"></span></div>
  
            <!-- timeline header dates -->
            <div class="relative h-6">
              <div class="absolute inset-0 flex justify-between text-[11px] text-zinc-400">
                <span>01 Feb 2015</span><span>01 May 2017</span><span>01 Feb 2024</span>
              </div>
            </div>
          </div>
          <div v-if="advertisers.length > 0" class="p-4">
            <!-- Rows -->
            <div
              v-for="(row, i) in advertisers"
              :key="i"
              class="grid items-center px-4 py-3 border-t border-zinc-100 hover:bg-transparent/60"
              style="grid-template-columns: minmax(200px, 1.6fr) 120px 120px 110px 70px 120px minmax(200px, 1fr); min-width: 900px;"
            >
              <!-- Domain -->
              <div class="flex items-center gap-2">
                <a 
                  :href="row.url || '#'" 
                  :target="row.url ? '_blank' : '_self'"
                  :rel="row.url ? 'noopener noreferrer' : ''"
                  class="text-blue-600 hover:underline text-sm"
                  :class="{ 'cursor-not-allowed opacity-50': !row.url }"
                >
                  {{ row.domain }}
                </a>
                <svg v-if="row.url" width="12" height="12" viewBox="0 0 24 24" class="text-zinc-400">
                  <path fill="currentColor" d="M14,3H21V10H19V6.41L10.41,15L9,13.59L17.59,5H14V3M5,5H11V7H7V17H17V13H19V19A2,2 0 0,1 17,21H7A2,2 0 0,1 5,19V5Z"/>
                </svg>
              </div>
    
              <div class="text-right text-sm text-white">{{ row.budget }}</div>
              <div class="text-right text-sm text-white">{{ row.keywords }}</div>
              <div class="text-right text-sm text-white">{{ row.topOfPage }}</div>
              <div class="text-right text-sm text-white">{{ row.ads }}</div>
    
              <div class="justify-self-end w-[70px] h-[18px] bg-no-repeat" :style="{ backgroundImage: sparkSvg(row.spark) }"></div>
    
              <!-- Timeline -->
              <div class="relative h-7">
                <div class="absolute inset-0 border-b border-zinc-200"></div>
                <span
                  v-for="(p, j) in row.ticks"
                  :key="j"
                  class="absolute -bottom-[2px] w-[2px] h-5 bg-blue-600 rounded-sm"
                  :style="{ left: `calc(${p}% - 1px)` }"
                ></span>
              </div>
            </div>
          </div>
          <div v-else class="p-8 text-center text-gray-500">
            <div class="text-sm">No advertisers found for this keyword</div>
          </div>
          </div>
        </div>
        <div v-else class="h-40 rounded-xl bg-[#131327] text-white  shadow-sm flex items-center justify-center">
            <div class="w-8 h-8 border-2 border-purple-500 border-t-transparent rounded-full animate-spin"></div>
        </div>
      </div>

      <!-- Current Ads Section -->
      <div class="mt-10 bg-[#131327] text-white rounded-lg shadow-sm">
        <div v-if="!isLoadingKeyword">
          <div class="px-3 md:px-4 py-3 text-white font-semibold text-sm md:text-[15px]">
            Current Ads
          </div>
          
          <div v-if="currentAds.length > 0" class="p-3 md:p-4">
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
              <div 
                v-for="(ad, index) in currentAds" 
                :key="index"
                class="bg-[#1a1a2e] rounded-lg p-4 border border-[#2E2F40] hover:bg-[#2a2a3c] transition-colors"
              >
                <!-- Ad Card -->
                <div class="flex items-start space-x-3">
                  <!-- Favicon -->
                  <div class="flex-shrink-0">
                    <img 
                      :src="ad.favicon" 
                      :alt="ad.source"
                      class="w-6 h-6 rounded"
                      @error="$event.target.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjI0IiBoZWlnaHQ9IjI0IiByeD0iNCIgZmlsbD0iI0Y5RkFGQiIvPgo8cGF0aCBkPSJNOCAxMkgxNk0xMiA4VjE2IiBzdHJva2U9IiM5Q0EzQUYiIHN0cm9rZS13aWR0aD0iMiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIi8+Cjwvc3ZnPgo='"
                    />
                  </div>
                  
                  <!-- Ad Content -->
                  <div class="flex-1 min-w-0">
                    <!-- Title -->
                    <h3 class="text-sm font-medium text-blue-400 hover:text-blue-300">
                      <a :href="ad.url" target="_blank" rel="noopener noreferrer" class="hover:underline">
                        {{ ad.title }}
                      </a>
                    </h3>
                    
                    <!-- URL -->
                    <p class="text-xs text-green-400 mt-1 truncate">
                      {{ ad.url }}
                    </p>
                    
                    <!-- Description -->
                    <p class="text-sm text-gray-300 mt-2 line-clamp-2">
                      {{ ad.description }}
                    </p>
                    
                    <!-- Source and Date -->
                    <div class="flex items-center justify-between mt-3">
                      <span class="text-xs text-gray-400">{{ ad.source }}</span>
                      <span class="text-xs text-gray-500">Indexed: {{ ad.indexed_date }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <div v-else class="p-8 text-center text-gray-500">
            <div class="text-sm">No current ads found for this keyword</div>
          </div>
        </div>
        
        <div v-else class="h-40 rounded-xl bg-[#131327] text-white  shadow-sm flex items-center justify-center">
          <div class="w-8 h-8 border-2 border-purple-500 border-t-transparent rounded-full animate-spin"></div>
        </div>
      </div>

      <!-- Top Google Ads Buy Recommendations Section -->
      <div class="mt-10 bg-[#131327] text-white rounded-lg shadow-sm">
        <div v-if="!isLoadingKeyword">
          <div class="px-3 md:px-4 py-3 text-white font-semibold text-sm md:text-[15px]">
            Top Google Ads Buy Recommendations
          </div>
          
          <div v-if="buyRecommendations.length > 0" class="overflow-x-auto scrollbar-thin">
            <!-- Table Header -->
            <div class="grid grid-cols-5 gap-4 px-4 py-3 bg-gray-50 border-t border-zinc-200 text-xs font-semibold uppercase tracking-wider text-zinc-400" style="min-width: 800px;">
              <div>Keyword</div>
              <div>Purchase Rating</div>
              <div>Monthly Search Volume</div>
              <div>CPC</div>
              <div>Competitors Who Bought</div>
            </div>
            
            <!-- Table Rows -->
            <div 
              v-for="(rec, index) in buyRecommendations" 
              :key="index"
              class="grid grid-cols-5 gap-4 px-4 py-3 border-t border-zinc-100 hover:bg-transparent/60"
              style="min-width: 800px;"
            >
              <!-- Keyword -->
              <div class="text-sm text-blue-600 hover:text-blue-800">
                <a href="javascript:void(0)" class="hover:underline">
                  {{ rec.keyword }}
                </a>
              </div>
              
              <!-- Purchase Rating -->
              <div class="flex items-center space-x-2">
                <div class="flex items-center space-x-1">
                  <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                  <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full font-medium">
                    {{ rec.purchase_rating }}
                  </span>
                </div>
                <div class="w-16 h-2 bg-gray-200 rounded-full overflow-hidden">
                  <div class="w-3/4 h-full bg-green-500 rounded-full"></div>
                </div>
              </div>
              
              <!-- Monthly Search Volume -->
              <div class="text-sm text-white">
                {{ rec.monthly_search_volume }}
              </div>
              
              <!-- CPC -->
              <div class="text-sm text-white">
                {{ rec.cpc }}
              </div>
              
              <!-- Competitors Who Bought -->
              <div class="flex items-center space-x-1">
                <span class="text-sm text-white">{{ rec.competitors_who_bought }}</span>
                <svg width="12" height="12" viewBox="0 0 24 24" class="text-zinc-400">
                  <path fill="currentColor" d="M7,10L12,15L17,10H7Z"/>
                </svg>
              </div>
            </div>
          </div>
          
          <div v-else class="p-8 text-center text-gray-500">
            <div class="text-sm">No buy recommendations available for this keyword</div>
          </div>
        </div>
        
        <div v-else class="h-40 rounded-xl bg-[#131327] text-white  shadow-sm flex items-center justify-center">
          <div class="w-8 h-8 border-2 border-purple-500 border-t-transparent rounded-full animate-spin"></div>
        </div>
      </div>


      </div>
    </template>
  </OverlappingContentWrapper>
</template>


<style scoped>
/* Custom scrollbar styling */
.scrollbar-thin::-webkit-scrollbar {
  height: 6px;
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

/* Header cell with arrows to the right */
.th-right {
  display: inline-flex;
  align-items: flex-end;
  justify-content: flex-end;
  text-align: right;
  gap: 8px;
}

/* Dual-caret sort icon (neutral state). */
.sort-arrows {
  position: relative;
  width: 10px;
  height: 14px;
  opacity: 0.65;
}

/* Line clamp utility for ad descriptions */
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* Up caret */
.sort-arrows::before {
  content: "";
  position: absolute;
  top: 1px;
  left: 50%;
  transform: translateX(-50%);
  border-left: 4px solid transparent;
  border-right: 4px solid transparent;
  border-bottom: 5px solid #9CA3AF;
  width: 0;
  height: 0;
  border-radius: 1px;
}

/* Down caret */
.sort-arrows::after {
  content: "";
  position: absolute;
  bottom: 1px;
  left: 50%;
  transform: translateX(-50%);
  border-left: 4px solid transparent;
  border-right: 4px solid transparent;
  border-top: 5px solid #9CA3AF;
  width: 0;
  height: 0;
  border-radius: 1px;
}

.sort-arrows.asc::before { border-bottom-color: #111827; opacity: 1; }
.sort-arrows.desc::after { border-top-color: #111827;  opacity: 1; }
</style>

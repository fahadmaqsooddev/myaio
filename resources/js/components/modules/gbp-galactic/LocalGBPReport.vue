<template>
  <div class="min-h-screen bg-[#0B0B1F] px-6 sm:px-10 lg:px-16 py-8">
    <div class="mb-6">
      <TitleWithStatus :is-verified="headerVerified" :title="headerTitle" />
          <div class="text-[#B0B0B0] text-base mt-2">
            {{ headerAddress }}
          </div>
    </div>

    <div
      class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-2 mb-2"
    >
      <template v-if="scoreCardLoading">
        <div
          v-for="i in 6"
          :key="'loader-' + i"
          class="w-full h-40 bg-[#131327] p-6 rounded-lg animate-pulse flex flex-col justify-between"
        >
          <div class="h-4 w-2/3 bg-gray-600/30 rounded"></div>
          <div class="h-8 w-1/2 bg-gray-500/40 rounded"></div>
        </div>
      </template>

      <template v-else>
        <div
          v-for="item in scores"
          :key="item.label"
          class="w-full h-40 bg-[#131327] p-6 flex flex-col justify-between rounded-lg"
        >
          <p class="text-gray-400 text-md mb-5">
            {{ item.label }}
          </p>
          <p class="text-white text-3xl mt-3 font-semibold">
            {{ item.value }}
          </p>
        </div>
      </template>
    </div>

    <div class="googleBusiness mt-3 d-flex flex-col lg:flex-row gap-2">
      <div class="leftCard w-25">
        <GMBScoreCard :average-rating="50" :gbp-score="70" :average-rank="100" />
      </div>
      <div class="rightCard w-75">
        <div class="w-full bg-[#131327] rounded-xl p-1">
          <h2 class="text-white text-xl lg:text-2xl font-semibold m-4 lg:mb-6">
            Google Platform & Devices
          </h2>

          <div
            class="w-full h-[230px] rounded-2xl bg-[#131327] flex flex-col lg:flex-row px-4 lg:px-10 py-6 lg:py-8 gap-6 lg:gap-0"
          >
            <div
              class="w-full lg:w-[180px] flex flex-col items-center justify-center gap-3 lg:gap-4 pb-4 lg:pb-0 lg:pr-6 text-center"
            >
              <span class="text-gray-400 text-base lg:text-lg">Total Views</span>
              <span class="text-white text-3xl lg:text-4xl font-bold">{{ formatNum(totalViews) }}</span>
            </div>

            <div
              class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-x-6 lg:gap-x-16 gap-y-6 lg:gap-y-10 lg:pl-12 lg:pr-8"
            >
              <template v-if="scoreCardLoading">
                <div v-for="n in 4" :key="n" class="space-y-2">
                  <div class="flex items-baseline gap-2">
                    <span class="flex-shrink-0 w-3 h-3 rounded-full bg-gray-500 animate-pulse"></span>
                    <div class="h-3 w-32 bg-gray-700 rounded animate-pulse"></div>
                  </div>

                  <div class="flex items-center gap-3 mt-1">
                    <div class="h-5 w-16 bg-gray-700 rounded animate-pulse"></div>
                    <div class="h-4 w-10 bg-gray-600 rounded animate-pulse"></div>
                  </div>
                </div>
              </template>

              <template v-else>
                <div v-for="(item, index) in googlePlatformScores" :key="index">
                  <div class="flex items-baseline gap-2">
                    <span
                      class="flex-shrink-0 w-3 h-3 rounded-full"
                      :class="item.color"
                    ></span>
                    <p
                      class="text-white text-sm whitespace-nowrap overflow-hidden truncate leading-tight"
                    >
                      {{ item.label }}
                    </p>
                  </div>

                  <div class="flex items-center gap-3 mt-1">
                    <span class="text-white text-base lg:text-lg font-semibold">
                      {{ item.value }}
                    </span>
                    <span class="text-xs px-2 py-1 rounded-md bg-[#1f2a4a] text-blue-300">
                      {{ percentOfTotal(item.value) }}
                    </span>
                  </div>
                </div>
              </template>
            </div>



            <div
              class="w-full lg:w-[240px] flex items-center justify-center mt-4 lg:mt-0"
            >
              <WebsiteGraph :stats="googlePlatformAnalytics.stats" width="200px" height="200px" />
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="py-2 mb-0 mt-3">
      <div class="flex flex-col lg:flex-row gap-2">
        <div class="w-25 shrink-0 h-[345px] bg-[#1a1a2e] rounded-lg overflow-hidden">
          <HeatmapKeywordView
            :fullscreen="false"
            :showRankingBox="false"
            height="345px"
            :heatmap-id="selectedHeatmapId"
          />
        </div>
        <div class="flex-1 max-w-full">
          <div class="bg-[#1a1a2e] rounded-lg overflow-hidden">
            <div class="max-h-[350px] overflow-y-auto">
              <table class="w-full border-collapse">
                <thead class="sticky top-0 z-10 bg-[#1a1a2e]">
                  <tr>
                    <th
                      class="text-left px-6 py-3 text-sm font-medium text-gray-400 uppercase"
                    >
                      Keyword
                    </th>
                    <th
                      class="text-left px-6 py-3 text-sm font-medium text-gray-400 uppercase"
                    >
                      Average Rank
                    </th>
                    <th
                      class="text-left px-6 py-3 text-sm font-medium text-gray-400 uppercase"
                    >
                      Last Update
                    </th>
                    <th
                      class="text-left px-6 py-3 text-sm font-medium text-gray-400 uppercase"
                    >
                      Status
                    </th>
                  </tr>
                </thead>
                <tbody>
                  <!-- 🔄 Loading Skeleton -->
                  <tr
                    v-if="isLoading"
                    v-for="i in 5"
                    :key="'skeleton-' + i"
                    class="bg-[#131327]"
                  >
                    <td class="px-6 py-4">
                      <div class="h-4 w-32 bg-gray-700 rounded animate-pulse"></div>
                    </td>
                    <td class="px-6 py-4">
                      <div class="h-6 w-24 bg-gray-700 rounded-full animate-pulse"></div>
                    </td>
                    <td class="px-6 py-4">
                      <div class="h-4 w-28 bg-gray-700 rounded animate-pulse"></div>
                    </td>
                    <td class="px-6 py-4">
                      <div class="h-6 w-24 bg-gray-700 rounded-full animate-pulse"></div>
                    </td>
                  </tr>

                  <!-- 📭 No Record Found -->
                  <tr v-else-if="!tableData.length">
                    <td
                      colspan="4"
                      class="px-6 py-6 text-center text-gray-400 text-sm bg-[#131327]"
                    >
                      No records found
                    </td>
                  </tr>

                  <!-- ✅ Data Rows -->
                  <tr
                    v-else
                    v-for="(item, index) in tableData"
                    :key="index"
                    class="bg-[#131327]"
                  >
                    <td class="px-6 py-3 text-white text-base">
                      {{ item.keyword }}
                    </td>

                    <td class="px-6 py-3">
                      <span
                        :class="[
                          'inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm font-medium',
                          getScoreBadgeColor(item.score),
                        ]"
                      >
                        <span
                          :class="['w-2 h-2 rounded-full', getScoreDotColor(item.score)]"
                        ></span>
                        {{ item.score }}
                      </span>
                    </td>

                    <td class="px-6 py-3 text-white text-base">
                      {{ item.lastScan }}
                    </td>

                    <td class="px-6 py-3">
                      <span
                        :class="[
                          'inline-flex items-center gap-2 px-4 py-1 rounded-full text-sm font-medium',
                          getStatusBadgeColor(item.status),
                        ]"
                      >
                        <span
                          :class="['w-2 h-2 rounded-full', getStatusDotColor(item.status)]"
                        ></span>
                        {{ item.status }}
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

      <div class="mt-3">
        <div class="rounded-2xl bg-[#131327] p-4">
          <!-- Header with title and date filters -->
          <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
            <h3 class="text-white text-[20px] font-semibold whitespace-nowrap">Historical Trend</h3>

            <!-- Date pickers (top-right) + Reset -->
            <div class="flex items-center gap-2 flex-wrap">
              <input 
                type="date" 
                v-model="startDate"
                class="date-input px-3 py-1.5 rounded-md border border-[#252539] bg-[#17172B] text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" 
              />
              <span class="text-[#9CA3AF] text-sm">to</span>
              <input 
                type="date" 
                v-model="endDate"
                class="date-input px-3 py-1.5 rounded-md border border-[#252539] bg-[#17172B] text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" 
              />

              <!-- Reset button only shows when a filter is applied -->
              <button 
                v-show="hasDateFilters" 
                @click="resetDateFilters" 
                :disabled="isChartsLoading"
                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md border border-[#252539] text-sm text-white/90 hover:bg-white/10 disabled:opacity-50 transition-colors"
                aria-label="Reset date filters" 
                title="Reset date filters"
              >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                  <path d="M12 5v2a5 5 0 11-3.536 8.536" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                  <path d="M7 7H5V5" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                  <path d="M5 7a7 7 0 1012.124 4.95" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
                Reset
              </button>
            </div>
          </div>

          <!-- Charts container -->
          <div class="relative">
            <!-- Loading overlay -->
            <div 
              v-if="isChartsLoading"
              class="absolute inset-0 z-10 flex items-center justify-center bg-black/20 rounded-2xl"
            >
              <div class="flex items-center gap-2">
                <svg class="animate-spin h-6 w-6 text-white" viewBox="0 0 24 24" fill="none">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.37 0 0 5.37 0 12h4z" />
                </svg>
                <span class="text-white">Loading historical trends data</span>
              </div>
            </div>

            <!-- Charts with disabled zoom -->
            <div class="flex flex-col gap-10">
              <VueApexCharts 
                height="280" 
                type="line" 
                :options="trendOptionsWithDisabledZoom" 
                :series="filteredTrendSeries" 
              />
              <VueApexCharts 
                height="280" 
                type="line" 
                :options="trendOptionsWithDisabledZoom2" 
                :series="filteredTrendSeries2" 
              />
            </div>
          </div>
        </div>
      </div>

    <div class="mt-3 space-y-6 text-[#EDEDED]">
      <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        <section class="bg-[#131327] rounded shadow">
          <div class="px-6 pt-6 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-white">Location</h2>

            <a
              v-if="gbpApiData?.metadata?.mapsUri"
              :href="gbpApiData?.metadata?.mapsUri"
              target="_blank"
              rel="noopener noreferrer"
              class="inline-flex items-center gap-2 px-3 py-2.5 rounded-lg text-[12px] font-medium bg-[#2153D6] hover:bg-[#1E47B7] text-white transition"
            >
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                <path
                  d="M12 2a7 7 0 00-7 7c0 4.59 7 13 7 13s7-8.41 7-13a7 7 0 00-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z"
                />
              </svg>
              View on Google Map
            </a>
          </div>

          <div class="p-6 overflow-x-auto">
            <table class="min-w-full text-sm">
              <tbody>
                <tr class="">
                  <td class="py-2 text-start font-medium w-40 text-[#A8A8A8]">Street</td>
                  <td class="py-2 text-end">
                    {{ gbpApiData?.storefrontAddress?.addressLines?.join(" ") || "N/A" }}
                  </td>
                </tr>
                <tr class="">
                  <td class="py-2 text-start font-medium text-[#A8A8A8]">City</td>
                  <td class="py-2 text-end">
                    {{ gbpApiData?.storefrontAddress?.locality || "N/A" }}
                  </td>
                </tr>
                <tr class="">
                  <td class="py-2 text-start font-medium text-[#A8A8A8]">State</td>
                  <td class="py-2 text-end">
                    {{ gbpApiData?.storefrontAddress?.administrativeArea || "N/A" }}
                  </td>
                </tr>
                <tr class="">
                  <td class="py-2 text-start font-medium text-[#A8A8A8]">ZIP</td>
                  <td class="py-2 text-end">
                    {{ gbpApiData?.storefrontAddress?.postalCode || "N/A" }}
                  </td>
                </tr>
                <tr class="">
                  <td class="py-2 text-start font-medium text-[#A8A8A8]">Country</td>
                  <td class="py-2 text-end">
                    {{ gbpApiData?.storefrontAddress?.regionCode || "N/A" }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <section class="bg-[#131327] rounded shadow">
          <div class="px-6 pt-6">
            <h2 class="flex items-center gap-2 text-lg font-semibold text-white">
              Business Hours
              <span
                class="inline-flex items-center px-2 py-0.5 rounded-md bg-[#1570EF33] text-sm text-blue-300"
              >
                weekly Schedule
              </span>
            </h2>
          </div>

          <div class="p-6 overflow-x-auto">
            <table class="min-w-full text-sm">
              <tbody v-if="gbpApiData?.regularHours?.periods?.length">
                <tr v-for="row in orderedHours" :key="row.dayLabel">
                  <td class="py-2 text-start font-medium w-40 text-[#A8A8A8]">
                    {{ row.dayLabel }}
                  </td>
                  <td class="py-2 text-end">{{ row.display }}</td>
                </tr>
              </tbody>
              <tbody v-else>
                <tr class="text-center justify-center mt-5">
                  <td>No hours information available</td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>

        <section class="bg-[#131327] rounded shadow">
          <div class="px-6 pt-6">
            <h2 class="text-lg font-semibold text-white">Service Area</h2>
          </div>
          <div class="p-6 overflow-x-auto">
            <table class="min-w-full text-sm text-white">
              <tbody>
                <!-- Business Type Row -->
                <tr>
                  <td class="px-4 py-2 w-56">
                    <div class="font-medium mb-3 text-[#A8A8A8]">Business type</div>
                    <div>
                      {{
                        gbpApiData?.serviceArea.businessType?.replace(/_/g, " ") || "N/A"
                      }}
                    </div>
                  </td>
                </tr>

                <!-- Service Locations Row -->
                <tr>
                  <td class="px-4 py-2">
                    <div class="font-medium mb-3 text-[#A8A8A8]">Service locations</div>
                    <ul
                      class="space-y-1 mt-1"
                      v-if="gbpApiData?.serviceArea.places?.placeInfos"
                    >
                      <li
                        v-for="place in gbpApiData?.serviceArea.places.placeInfos"
                        :key="place.placeId"
                      >
                        <a
                          href="#"
                          class="text-blue-400 hover:underline"
                          target="_blank"
                          rel="noopener noreferrer"
                        >
                          <div class="flex items-center gap-2">
                            <img
                              src="../../../../../public/images/Google/Location1.svg"
                              alt="Google"
                              class="w-5 h-5"
                            />
                            <span>{{ place.placeName }}</span>
                          </div>
                        </a>
                      </li>
                    </ul>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
      </div>

      <section class="bg-[#131327] rounded shadow mt-3">
        <div class="px-6 pt-6 w-50 ms-3">
          <h2 class="text-lg font-semibold">Rankings</h2>
          <p class="text-sm text-gray-400 mt-1">
            This section reports the positions ('rankings') that your website or business
            appears in for your important keywords. We report on your rankings in Google
            (Google Dekstop, Google Mobile, and Google Maps) and Bing.
          </p>
        </div>
        <div class="p-6 overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead class="text-[#B3B3B3]">
              <tr>
                <th class="px-4 py-2 text-left">
                  <div class="flex items-center gap-2">
                    <img
                      src="../../../../../public/images/Google/Location.svg"
                      alt="Google"
                      class="w-5 h-5"
                    />
                    <span>Cedar Rapids, IA Australia</span>
                  </div>
                </th>
                <th class="px-4 py-2 text-left">
                  <div class="flex items-center gap-2">
                    <img
                      src="../../../../../public/images/Google/google.svg"
                      alt="Google"
                      class="w-5 h-5"
                    />
                    <span>Google</span>
                  </div>
                </th>
                <th class="px-4 py-2 text-left">
                  <div class="flex items-center gap-2">
                    <img
                      src="../../../../../public/images/Google/google.svg"
                      alt="Google"
                      class="w-5 h-5"
                    />
                    <span>Google Mobile</span>
                  </div>
                </th>
                <th class="px-4 py-2 text-left">
                  <div class="flex items-center gap-2">
                    <img
                      src="../../../../../public/images/Google/GoogleSearch.svg"
                      alt="Google"
                      class="w-5 h-5"
                    />
                    <span>Google Local Finder</span>
                  </div>
                </th>
                <th class="px-4 py-2 text-left">
                  <div class="flex items-center gap-2">
                    <img
                      src="../../../../../public/images/Google/Bing.svg"
                      alt="Google"
                      class="w-5 h-5"
                    />
                    <span>Bing</span>
                  </div>
                </th>
              </tr>
            </thead>
            <thead class="bg-[#18182C] text-[#B3B3B3]">
              <tr>
                <th class="px-4 py-2 text-left">Keyword</th>
                <th class="px-4 py-2 text-left">Rank</th>
                <th class="px-4 py-2 text-left">Rank</th>
                <th class="px-4 py-2 text-left">Rank</th>
                <th class="px-4 py-2 text-left">Rank</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="row in rankings" :key="row.keyword + row.googleMobile" class="">
                <td class="px-4 py-2">{{ row.keyword }}</td>
                <td class="px-4 py-2">{{ row.google }}</td>
                <td class="px-4 py-2">{{ row.googleMobile }}</td>
                <td class="px-4 py-2">{{ row.googleLocalFinder }}</td>
                <td class="px-4 py-2">{{ row.bing }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <section class="bg-[#131327] rounded shadow mt-3">
        <div class="px-6 pt-6">
          <div class="flex items-center gap-3">
            <h2 class="text-lg font-semibold text-white">Competitors analysis</h2>

            <p
              class="inline-flex items-center px-3 py-1 rounded-md bg-[#18182C] text-sm text-gray-400 whitespace-nowrap"
            >
              Category: Moving Company
            </p>
          </div>
          <div class="flex items-center gap-2">
            <img
              src="../../../../../public/images/Google/Location.svg"
              alt="Google"
              class="w-5 h-5"
            />
            <span>CCedar Rapids, IA Australia</span>
          </div>
        </div>
        <div class="p-6 overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead class="bg-[#18182C]">
              <tr>
                <th class="px-4 py-2 text-left">Rank</th>
                <th class="px-4 py-2 text-left">Business name</th>
                <th class="px-4 py-2 text-left">Verified</th>
                <th class="px-4 py-2 text-left">Photos</th>
                <th class="px-4 py-2 text-left">Review count</th>
                <th class="px-4 py-2 text-left">Star rating</th>
                <th class="px-4 py-2 text-left">Category</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="comp in competitors" :key="comp.name + comp.rank" class="">
                <td class="px-4 py-2">{{ comp.rank }}</td>
                <td class="px-4 py-2">{{ comp.name }}</td>
                <td class="px-4 py-2">
                  <span
                    :class="[
                      'px-2 py-1 rounded text-xs font-medium',
                      comp.verified === 'Verified'
                        ? 'bg-[#1570EF33] text-[#EDEDED]'
                        : 'bg-[#F0443833] text-[#EDEDED]',
                    ]"
                  >
                    {{ comp.verified }}
                  </span>
                </td>

                <td class="px-4 py-2">{{ comp.photos }}</td>
                <td class="px-4 py-2">{{ comp.reviews }}</td>
                <td class="px-4 py-2 text-[#FACC15]">{{ comp.rating }}</td>
                <td class="px-4 py-2">{{ comp.category }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed, watch, reactive } from "vue";
import WebsiteGraph from "../../common/WebsiteGraph.vue";
import GMBScoreCard from "../../common/GMBScoreCard.vue";
import TitleWithStatus from "../../common/TitleWithStatus.vue";
import HeatmapKeywordView from "../../../components/modules/gbp-galactic/seoHeatmap/HeatmapKeywordView.vue";
import { useAuthStore } from "../../../store/auth";
import { useBusinessStore } from "../../../store/useBusinessStore";
import VueApexCharts from "vue3-apexcharts";
import { handleResponse } from "../../../services/responseHandler";
import apiService from "../../../services/apiService";
import { useNetworkStore } from "../../../store/network";
const authStore = useAuthStore();
const businessStore = useBusinessStore();
const network = useNetworkStore();
// Date filters
const startDate = ref("");
const endDate = ref("");
const defaultEndUTC = todayUTC();
const defaultStartUTC = addMonthsClampUTC(defaultEndUTC, -1);
// Add these after your existing trendOptionsBounded and trendOptionsBounded2
// Add this ref to track the selected heatmap ID
const selectedHeatmapId = ref(null);
const trendOptionsWithDisabledZoom = computed(() => ({
  ...trendOptionsBounded.value,
  chart: {
    ...trendOptionsBounded.value.chart,
    zoom: {
      enabled: false,
      type: 'x',
      autoScaleYaxis: false
    },
    selection: {
      enabled: false
    },
    toolbar: {
      show: false,
      tools: {
        download: false,
        selection: false,
        zoom: false,
        zoomin: false,
        zoomout: false,
        pan: false,
        reset: false
      }
    }
  },
  legend: {
    show: true,
    position: 'top',
    horizontalAlign: 'left',
    offsetY: 0,
    offsetX: 0,
    fontSize: '14px',
    fontFamily: 'inherit',
    labels: {
      colors: '#9CA3AF'
    },
    markers: {
      width: 10,
      height: 10,
      radius: 12,
      offsetX: -5
    },
    itemMargin: {
      horizontal: 15,
      vertical: 0
    }
  },
  colors: ["#3b82f6", "#06b6d4"], // Blue colors for first chart
}));

const trendOptionsWithDisabledZoom2 = computed(() => ({
  ...trendOptionsBounded2.value,
  chart: {
    ...trendOptionsBounded2.value.chart,
    zoom: {
      enabled: false,
      type: 'x',
      autoScaleYaxis: false
    },
    selection: {
      enabled: false
    },
    toolbar: {
      show: false,
      tools: {
        download: false,
        selection: false,
        zoom: false,
        zoomin: false,
        zoomout: false,
        pan: false,
        reset: false
      }
    }
  },
  legend: {
    show: true,
    position: 'top',
    horizontalAlign: 'left',
    offsetY: 0,
    offsetX: 0,
    fontSize: '14px',
    fontFamily: 'inherit',
    labels: {
      colors: '#9CA3AF'
    },
    markers: {
      width: 10,
      height: 10,
      radius: 12,
      offsetX: -5
    },
    itemMargin: {
      horizontal: 15,
      vertical: 0
    }
  },
  colors: ["#16a34a", "#f59e0b"], // Green and yellow for second chart
}));
const effectiveStartISO = computed(() => startDate.value || isoUTC(defaultStartUTC));
const effectiveEndISO = computed(() => endDate.value || isoUTC(defaultEndUTC));
const totalViews = computed(() => {
  return Number(
    scores.value.find(item => item.label === "Total Impressions")?.value ?? 0
  );
});
const pageHeader = reactive({
  business: {
    name: authStore.user.business_name,
    verified: false
  }
})
const headerTitle = computed(() => firstBusiness.value?.title || pageHeader.business.name)
const headerAddress = computed(() => formatBusinessAddress(firstBusiness.value))
const headerVerified = computed(() => {
  const fb = firstBusiness.value || {}
  const metaStatus = fb?.metadata?.verification?.status
  if (metaStatus) return metaStatus === 'VERIFIED'
  if (typeof fb?.verified === 'boolean') return fb.verified
  return pageHeader.business.verified
})
function formatBusinessAddress(business) {
  if (!business || !business.storefrontAddress) return authStore?.user.business_address
  const addr = business.storefrontAddress
  const parts = []
  if (addr.addressLines && addr.addressLines.length > 0) parts.push(...addr.addressLines)
  if (addr.locality) parts.push(addr.locality)
  if (addr.administrativeArea) parts.push(addr.administrativeArea)
  if (addr.postalCode) parts.push(addr.postalCode)
  if (addr.regionCode) parts.push(addr.regionCode)
  return parts.length > 0 ? parts.join(', ') : '---'
}
async function fetchOverViewData() {
  if (!isGbpConnected.value) return;
  try {
    const fb = firstBusiness.value || {}
    const accountId = fb._gbpAccountId
    const locationId = fb.name

    const token = localStorage.getItem('token')

    const res = await fetch(`/api/google/${accountId}/${locationId}/stats`, {
      headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token}`, }
    })
    if (!res.ok) {
      const t = await res.text()
      throw new Error(t || `HTTP ${res.status}`)
    }

    const { success, data } = await res.json()
    if (!success || !data) throw new Error('Invalid stats response')

    gbpOverviewData.stats.rating = Math.round(((data.average_rating ?? 0) + Number.EPSILON) * 10) / 10
    gbpOverviewData.stats.reviews = data.total_reviews ?? 0
    gbpOverviewData.stats.posts = data.total_posts ?? 0
    gbpOverviewData.stats.qas = data.total_questions ?? 0
  } catch (e) {
    console.error('fetchOverViewData error:', e)
  }
}
const scoreCardLoading = ref(false);
const isChartsLoading = ref(false);
const isLoading = ref(false)
const scores = ref([
  { label: "Total Impressions", value: 0 },
  { label: "Total Call Clicks", value: 0 },
  { label: "Total Clicks", value: 0 },
  { label: "Direction Request", value: 0 },
  { label: "Total Reviews", value: 0 },
  { label: "Total Posts", value: 0 },
]);
const googlePlatformScores = ref([
  {
    label: "Google Search - Desktop",
    value: 0,
    color: "bg-purple-500",
    percentage: "63%",
  },
  {
    label: "Google Maps - Desktop",
    value: 0,
    color: "bg-green-500",
    percentage: "63%",
  },
  {
    label: "Google Maps - Mobile",
    value: 0,
    color: "bg-red-500",
    percentage: "63%",
  },
  {
    label: "Google Search - Mobile",
    value: 0,
    color: "bg-orange-400",
    percentage: "63%",
  },
]);


const DAY_LABEL = {
  MONDAY: "Monday",
  TUESDAY: "Tuesday",
  WEDNESDAY: "Wednesday",
  THURSDAY: "Thursday",
  FRIDAY: "Friday",
  SATURDAY: "Saturday",
  SUNDAY: "Sunday",
};
const formatHours = (time) => {
  if (!time) return "--";
  const hours = time.hours || 0;
  const minutes = time.minutes || 0;
  const period = hours >= 12 ? "PM" : "AM";
  const displayHours = hours > 12 ? hours - 12 : hours === 0 ? 12 : hours;
  return `${displayHours}:${minutes.toString().padStart(2, "0")} ${period}`;
};
const localRows = ref([]);
const tableData = computed(() => localRows.value ?? []);
const hasDateFilters = computed(() => !!startDate.value || !!endDate.value);

function resetDateFilters() {
  startDate.value = "";
  endDate.value = "";
}

// Helper functions for date management
function todayUTC() {
  const now = new Date();
  return new Date(Date.UTC(now.getUTCFullYear(), now.getUTCMonth(), now.getUTCDate()));
}

function addMonthsClampUTC(date, months) {
  const y = date.getUTCFullYear();
  const m = date.getUTCMonth() + months;
  const d = date.getUTCDate();

  const firstOfTarget = new Date(Date.UTC(y, m, 1));
  const lastDay = new Date(
    Date.UTC(firstOfTarget.getUTCFullYear(), firstOfTarget.getUTCMonth() + 1, 0)
  ).getUTCDate();

  const day = Math.min(d, lastDay);
  return new Date(
    Date.UTC(firstOfTarget.getUTCFullYear(), firstOfTarget.getUTCMonth(), day)
  );
}

function isoUTC(date) {
  return date.toISOString().slice(0, 10);
}

// Build date range for chart ticks
function buildDateRangeUTC(startStr, endStr) {
  if (!startStr || !endStr) return [];
  const s = new Date(startStr + "T00:00:00Z");
  const e = new Date(endStr + "T00:00:00Z");
  const from = s <= e ? s : e;
  const to = s <= e ? e : s;

  const out = [];
  const cur = new Date(from);
  while (cur <= to) {
    out.push(new Date(cur));
    cur.setUTCDate(cur.getUTCDate() + 1);
  }
  return out;
}

const dateTicks = computed(() => {
  const days = buildDateRangeUTC(effectiveStartISO.value, effectiveEndISO.value);
  return days.map((d) => d.getTime());
});

// Chart data
const trendY = ref({
  impressions: [],
  websiteClicks: [],
  callClicks: [],
  directionRequests: [],
});

// Helper function to convert date object to UTC milliseconds
function ymdToUTCms(dateObj) {
  if (!dateObj) return 0;
  const { year, month, day } = dateObj;
  return Date.UTC(year, (month || 1) - 1, day || 1);
}

function extractMetricSeries(dailyMetricTimeSeries, metricName, ticksMs) {
  const series = dailyMetricTimeSeries?.find((m) => m.dailyMetric === metricName);
  const map = new Map();

  if (series?.timeSeries?.datedValues?.length) {
    for (const dv of series.timeSeries.datedValues) {
      const t = ymdToUTCms(dv.date);
      map.set(t, Number(dv.value ?? 0));
    }
  }

  return ticksMs.map((ms) => map.get(ms) ?? 0);
}

// Main series
const filteredTrendSeries = computed(() => {
  const n = dateTicks.value.length;
  const pad = (arr) =>
    Array.from({ length: n }, (_, i) => arr[i] ?? arr[arr.length - 1] ?? 0);

  return [
    { name: "Business Impression Desktop Search", data: pad(trendY.value.impressions) },
    { name: "Website Clicks", data: pad(trendY.value.websiteClicks) },
  ];
});

// Secondary series
const filteredTrendSeries2 = computed(() => {
  const n = dateTicks.value.length;
  const pad = (arr) =>
    Array.from({ length: n }, (_, i) => arr[i] ?? arr[arr.length - 1] ?? 0);

  return [
    { name: "Call Clicks", data: pad(trendY.value.callClicks) },
    { name: "Direction Requests", data: pad(trendY.value.directionRequests) },
  ];
});

// Chart options
const trendOptions = ref({
  chart: {
    type: "line",
    height: 280,
    background: "transparent",
    toolbar: { show: false },
    animations: { enabled: false },
  },
  stroke: { curve: "smooth", width: 3 },
  markers: { size: 0 },
  xaxis: { type: "datetime", labels: { style: { colors: "#9CA3AF" } } },
  yaxis: { labels: { style: { colors: "#9CA3AF" } } },
  grid: { borderColor: "rgba(255,255,255,0.08)", strokeDashArray: 4 },
  tooltip: { shared: true, intersect: false, x: { format: "dd MMM yyyy" } },
});

const trendOptionsBounded = computed(() => ({
  ...trendOptions.value,
  xaxis: { ...(trendOptions.value.xaxis || {}), categories: dateTicks.value },
  noData: {
    text: isChartsLoading.value ? "Loading…" : "No data",
    align: "center",
    verticalAlign: "middle",
    style: { color: "#9CA3AF" },
  },
}));

const trendOptions2 = computed(() => ({
  ...trendOptions.value,
  colors: ["#16a34a", "#f59e0b"],
  stroke: { curve: "straight", width: 3 },
  markers: { size: 3, hover: { size: 3 } },
}));

const trendOptionsBounded2 = computed(() => ({
  ...trendOptions2.value,
  xaxis: { ...(trendOptions2.value.xaxis || {}), categories: dateTicks.value },
  noData: {
    text: isChartsLoading.value ? "Loading…" : "No data",
    align: "center",
    verticalAlign: "middle",
    style: { color: "#9CA3AF" },
  },
}));
const orderedHours = computed(() => {
  const periods = gbpApiData.value?.regularHours?.periods ?? [];
  const byDay = {};
  for (const p of periods) byDay[p.openDay] = p;

  const order = [
    "MONDAY",
    "TUESDAY",
    "WEDNESDAY",
    "THURSDAY",
    "FRIDAY",
    "SATURDAY",
    "SUNDAY",
  ];
  return order.map((day) => {
    const p = byDay[day];
    return {
      dayLabel: DAY_LABEL[day],
      display: p ? `${formatHours(p.openTime)} - ${formatHours(p.closeTime)}` : "Closed",
    };
  });
});
const displayedBusinessName = computed(
  () =>
    firstBusiness.value?.title || authStore?.user?.business_name || businessName || "—"
);
const isGbpConnected = ref(true);

// Fetch business metrics
async function fetchBusinessMetrics() {
  if (!isGbpConnected.value) return;
  isChartsLoading.value = true;

  try {
    const json = await getGoogleBusinessMetrics();

    // Check if we have valid data
    if (!json || !json.data) {
      console.error("No data returned from API");
      return;
    }

    const dailyMetricTimeSeries =
      json?.data?.multiDailyMetricTimeSeries?.[0]?.dailyMetricTimeSeries ?? [];
    const ticks = dateTicks.value;

    trendY.value.impressions = extractMetricSeries(
      dailyMetricTimeSeries,
      "BUSINESS_IMPRESSIONS_DESKTOP_SEARCH",
      ticks
    );
    trendY.value.websiteClicks = extractMetricSeries(
      dailyMetricTimeSeries,
      "WEBSITE_CLICKS",
      ticks
    );
    trendY.value.callClicks = extractMetricSeries(
      dailyMetricTimeSeries,
      "CALL_CLICKS",
      ticks
    );
    trendY.value.directionRequests = extractMetricSeries(
      dailyMetricTimeSeries,
      "BUSINESS_DIRECTION_REQUESTS",
      ticks
    );
  } catch (error) {
    console.error("Error fetching business metrics:", error);
  } finally {
    isChartsLoading.value = false;
  }
}

// Dummy analytics for WebsiteGraph
const googlePlatformAnalytics = ref({
  stats: [
    { label: "Google Search - Desktop", value: 0, total: 100, color: "#6739D6" },
    { label: "Google Maps - Mobile", value: 0, total: 100, color: "#DA3E33" },
    { label: "Google Search - Mobile", value: 0, total: 100, color: "#E18308" },
    { label: "Google Maps - Desktop", value: 0, total: 100, color: "#10A760" },
  ],
});

const rankings = [
  {
    keyword: "Amara Moving & Delivery Company Iowa",
    google: "-",
    googleMobile: "7",
    googleLocalFinder: "7",
    bing: "-",
  },
  {
    keyword: "Porter Moving Company",
    google: "-",
    googleMobile: "-",
    googleLocalFinder: "-",
    bing: "7",
  },
  {
    keyword: "Amara Moving & Delivery Company Iowa",
    google: "-",
    googleMobile: "-",
    googleLocalFinder: "9",
    bing: "-",
  },
  {
    keyword: "Porter Moving Company",
    google: "-",
    googleMobile: "-",
    googleLocalFinder: "-",
    bing: "-",
  },
  {
    keyword: "Amara Moving & Delivery Company Iowa",
    google: "-",
    googleMobile: "6",
    googleLocalFinder: "12",
    bing: "5",
  },
  {
    keyword: "Porter Moving Company",
    google: "-",
    googleMobile: "-",
    googleLocalFinder: "-",
    bing: "-",
  },
];

const competitors = [
  {
    rank: "7",
    name: "Amara Moving & Delivery Company Iowa",
    verified: "Not Verified",
    photos: "14",
    reviews: "27",
    rating: "★★★★★ 4.9",
    category: "Moving Company",
  },
  {
    rank: "2",
    name: "Porter Moving Company",
    verified: "Verified",
    photos: "677",
    reviews: "1300",
    rating: "★★★★☆ 4.4",
    category: "Moving Company",
  },
  {
    rank: "7",
    name: "Amara Moving & Delivery Company Iowa",
    verified: "Not Verified",
    photos: "14",
    reviews: "27",
    rating: "★★★★★ 4.9",
    category: "Moving Company",
  },
  {
    rank: "2",
    name: "Porter Moving Company",
    verified: "Verified",
    photos: "677",
    reviews: "1300",
    rating: "★★★★☆ 4.4",
    category: "Moving Company",
  },
  {
    rank: "7",
    name: "Amara Moving & Delivery Company Iowa",
    verified: "Not Verified",
    photos: "14",
    reviews: "27",
    rating: "★★★★★ 4.9",
    category: "Moving Company",
  },
  {
    rank: "2",
    name: "Porter Moving Company",
    verified: "Verified",
    photos: "677",
    reviews: "1300",
    rating: "★★★★☆ 4.4",
    category: "Moving Company",
  },
];

const data = ref([
  {
    keyword: "Lincoln's Construction",
    rank: 100,
    color: "red",
    date: "Sep 30, 2025",
    status: "Finished",
    statusColor: "green",
  },
  {
    keyword: "Lincoln's Construction",
    rank: 2,
    color: "green",
    date: "Sep 30, 2025",
    status: "Finished",
    statusColor: "green",
  },
  {
    keyword: "Lincoln's Construction",
    rank: 100,
    color: "orange",
    date: "Sep 30, 2025",
    status: "Running",
    statusColor: "blue",
  },
  {
    keyword: "Lincoln's Construction",
    rank: 100,
    color: "green",
    date: "Sep 30, 2025",
    status: "Running",
    statusColor: "blue",
  },
  {
    keyword: "Lincoln's Construction",
    rank: 100,
    color: "green",
    date: "Sep 30, 2025",
    status: "Running",
    statusColor: "blue",
  },
]);

const firstBusiness = computed(() => {
  if (businessStore.businesses.length > 0) return businessStore.businesses[0];
  return {};
});

// API call to get Google Business metrics
const getGoogleBusinessMetrics = async () => {
  scoreCardLoading.value = true;
  const fb = firstBusiness.value || {};
  const rawName = fb?.name || "";
  const locationId = rawName.includes("/") ? rawName.split("/")[1] : rawName;

  if (!locationId) {
    scoreCardLoading.value = false;
    return null;
  }

  const payload = {
    user_id: authStore.user?.id,
    location_id: locationId,
    start_date: effectiveStartISO.value,
    end_date: effectiveEndISO.value,
  };

  try {
    const res = await fetch("/api/google/business/metrics", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Authorization: `Bearer ${authStore.token}`,
      },
      body: JSON.stringify(payload),
    });

    if (!res.ok) {
      console.error("API request failed:", res.status, res.statusText);
      return null;
    }

    const json = await res.json();
    
    if (json) {
      const normalized = normalizeGoogleMetrics(json.counts);
      assignScores(normalized);
    }
    return json;
  } catch (error) {
    console.error("Error fetching Google Business metrics:", error);
    return null;
  } finally {
    scoreCardLoading.value = false;
  }
};

const normalizeGoogleMetrics = (counts = {}) => {
  const impressions =
    (counts.BUSINESS_IMPRESSIONS_DESKTOP_SEARCH || 0) +
    (counts.BUSINESS_IMPRESSIONS_MOBILE_SEARCH || 0) +
    (counts.BUSINESS_IMPRESSIONS_DESKTOP_MAPS || 0) +
    (counts.BUSINESS_IMPRESSIONS_MOBILE_MAPS || 0);

  return {
    desktopSearch: counts.BUSINESS_IMPRESSIONS_DESKTOP_SEARCH,
    mobileSearch: counts.BUSINESS_IMPRESSIONS_MOBILE_SEARCH,
    desktopMaps: counts.BUSINESS_IMPRESSIONS_DESKTOP_MAPS,
    mobileMaps: counts.BUSINESS_IMPRESSIONS_MOBILE_MAPS,
    totalImpressions: impressions,
    callClicks: counts.CALL_CLICKS || 0,
    websiteClicks: counts.WEBSITE_CLICKS || 0,
    directionRequests: counts.BUSINESS_DIRECTION_REQUESTS || 0,
    totalReviews: gbpOverviewData.stats.reviews,
    totalPosts: gbpOverviewData.stats.posts,
  };
};

const assignScores = (metrics) => {
  scores.value = [
    { label: "Total Impressions", value: metrics.totalImpressions },
    { label: "Total Call Clicks", value: metrics.callClicks },
    { label: "Total Clicks", value: metrics.websiteClicks },
    { label: "Direction Request", value: metrics.directionRequests },
    { label: "Total Reviews", value: metrics.totalReviews },
    { label: "Total Posts", value: metrics.totalPosts },
  ];
  googlePlatformScores.value = googlePlatformScores.value.map((item) => {
    switch (item.label) {
      case "Google Search - Desktop":
        return { ...item, value: metrics.desktopSearch };
      case "Google Maps - Desktop":
        return { ...item, value: metrics.desktopMaps };
      case "Google Maps - Mobile":
        return { ...item, value: metrics.mobileMaps };
      case "Google Search - Mobile":
        return { ...item, value: metrics.mobileSearch };
      default:
        return item;
    }
  });
    googlePlatformAnalytics.value = {
    ...googlePlatformAnalytics.value,
    stats: googlePlatformAnalytics.value.stats.map((item) => {
      switch (item.label) {
        case "Google Search - Desktop":
          return { ...item, value: metrics.desktopSearch ?? 0 };
        case "Google Maps - Desktop":
          return { ...item, value: metrics.desktopMaps ?? 0 };
        case "Google Maps - Mobile":
          return { ...item, value: metrics.mobileMaps ?? 0 };
        case "Google Search - Mobile":
          return { ...item, value: metrics.mobileSearch ?? 0 };
        default:
          return item;
      }
    }),
  };

};

// Badge color helpers
// Badge background based on score
const getScoreBadgeColor = (score) => {
  if (score <= 40) return "bg-red-500/20 text-[#EDEDED]";
  if (score <= 70) return "bg-yellow-400/20 text-[#EDEDED]";
  return "bg-emerald-500/20 text-[#EDEDED]";
};

// Circle color based on score
const getScoreDotColor = (score) => {
  if (score <= 40) return "bg-red-400";
  if (score <= 70) return "bg-yellow-400";
  return "bg-emerald-400";
};

const getStatusBadgeColor = (status) => {
  if (status === "finished") {
    return "bg-emerald-500/20 text-[#EDEDED]";
  }
  if (status === "running") {
    return "bg-blue-500/20 text-[#EDEDED]";
  }
  return "bg-gray-500/20 text-[#EDEDED]";
};

const getStatusDotColor = (status) => {
  if (status === "finished") {
    return "bg-emerald-400";
  }
  if (status === "running") {
    return "bg-blue-400";
  }
  return "bg-gray-400";
};

// Lifecycle hooks
onMounted(async () => {
    isLoading.value = true;
    await fetchOverViewData()
    await fetchGBPDetails();
  if (businessStore.businesses.length === 0) {
    await businessStore.fetchBusinesses();
  }
  businessStore.loadFromCache();
  document.addEventListener("mousedown", onDocumentClick);
  await fetchBusinessMetrics();
  await loadKeywordsToTable();
});

onUnmounted(() => {
  document.removeEventListener("mousedown", onDocumentClick);
  
  // 👇 NEW: Stop all polling when component unmounts
  pollingIntervals.value.forEach((intervalId) => {
    clearInterval(intervalId);
  });
  pollingIntervals.value.clear();
});
function onDocumentClick(e) {
  if (businessDropdownOpen.value && !e.target.closest(".business-selector")) {
    businessDropdownOpen.value = false;
  }
}

// Watch for date changes and reload data
watch([startDate, endDate], async () => {
  await fetchBusinessMetrics();
});
const gbpApiData = ref(null);

async function fetchGBPDetails() {
  if (!isGbpConnected.value) return;
  try {
    // isLoadingGBPData.value = true
    // isGbpScoreLoading.value = true
    const token = localStorage.getItem("gbp_access_token");
    if (!token) {
      console.error("No GBP access token found");
      return;
    }

    const fb = firstBusiness.value || {};
    const locationId = fb.name?.split("/")[1];
    if (!locationId) {
      console.error("No valid location ID found");
      return;
    }

    const url = `https://mybusinessbusinessinformation.googleapis.com/v1/locations/${locationId}?readMask=name,phoneNumbers,profile,regularHours,relationshipData,serviceArea,serviceItems,storeCode,storefrontAddress,title,websiteUri,metadata,openInfo,latlng,adWordsLocationExtensions,labels,languageCode`;

    const response = await fetch(url, {
      headers: {
        Authorization: `Bearer ${token}`,
        "Content-Type": "application/json",
      },
    });

    if (!response.ok) {
      throw new Error(`HTTP ${response.status}`);
    }

    const data = await response.json();

    gbpApiData.value = data;

    // Update gbpOverviewData with fetched data
    if (data.title) {
      gbpOverviewData.name = data.title
    }
    if (data.profile?.description) {
      gbpOverviewData.description = data.profile.description
    }

    const { score } = computeGbpScore(data)
    gbpOverviewData.stats.gbpScore = score
  } catch (error) {
    console.error("Failed to fetch GBP details:", error);
  } finally {
    // isLoadingGBPData.value = false
    // isGbpScoreLoading.value = false
  }
}
const gbpOverviewData = reactive({
  name: "",
  verified: false,
  address: "",
  description: "",
  stats: {
    gbpScore: 0,
    rating: '',
    reviews: '--',
    posts: '--',
    qas: '--',
  },
  details: {
    keywords: 0,
    citations: 0,
    unanswered: 0,
    postsScheduled: 0,
    qasScheduled: 0
  },
  actions: {
    exportReport: false,
  },
  dataLock: false,
  map: {
    location: "",
    googleMapEmbed: false
  },
  projectTile: {
    name: "",
    url: "",
    logo: "",
  },
  tasks: [],
  aiAutomationSchedule: {
    checked: {
      posts: false,
      replies: false,
      qas: false
    },
    scheduledDays: [],
    selectedDate: new Date()
  },
  googleBusinessInfo: {
    media: [],
    name: "",
    description: "",
    category: "",
    services: [],
    attributes: null,
    address: null,
    openingDate: null,
    openHours: {},
    specialHours: null,
    bookingLink: null,
    websiteURL: null,
    phoneNumber: "",
    socialLinks: {
      instagram: null,
      youtube: null,
      linkedin: null,
      facebook: null,
      twitter: null,
      tiktok: null,
      pinterest: null
    },
    actions: {
      refreshOptimizationTips: {
        lastRefreshedAt: null,
        tooltip: "Last refreshed",
      },
      pullLatestData: {
        lastPulledAt: null,
        tooltip: "Last pulled",
      },
      deployAllChanges: {
        deployPendingChanges: [],
      }
    }
  },
});
async function loadKeywordsToTable() {
  try {
    const localUser = JSON.parse(localStorage.getItem("user") || "{}");
    const profileId = authStore?.user?.profile_id ?? localUser?.profile_id ?? 161;

    const res = await handleResponse(apiService.getHeatmapKeywords(profileId));
    if (!res?.success) {
      network.setError(res?.message || "Failed to fetch keywords list", {
        headline: "Load keywords failed.",
        autoHideMs: 3000,
      });
      return;
    }

    const items = Array.isArray(res?.data?.data) ? res.data.data : [];

    const rows = items.map((k) => {
      const status = (k?.run_data?.status || "").toLowerCase();
      const avg = k?.run_data?.summary?.avg_rank;
      const score =
        typeof avg === "number" && isFinite(avg) ? Number(avg.toFixed(1)) : "NR";

      return {
        selected: false,
        business: displayedBusinessName.value,
        keyword: k?.keyword || "",
        score,
        lastScan: fmt(k?.run_data?.end_date) || fmt(k?.run_data?.start_date) || "",
        settings: `${k?.grid_size || ""}, ${k?.grid_point_spacing || ""}${
          status ? ` • ${status}` : ""
        }`,
        status,
        report_id: k?.brightlocal_report_id,
        tracking_id: k?.last_run_id,
        raw: k,
        id: k?.id,
      };
    });

    localRows.value = rows;

    if (localRows.value && localRows.value.length) {
      const latestItem = localRows.value.reduce((latest, current) => {
        return new Date(current.lastScan) > new Date(latest.lastScan)
          ? current
          : latest;
      });

      viewDetails(latestItem.id);
    }
    checkAndPollRunningKeywords();
  } catch (e) {
    console.error("Failed to load keywords list:", e);
    network.setError("Unable to load keywords.", {
      headline: "Network error",
      autoHideMs: 3000,
    });
  } finally {
    isLoading.value = false;
  }
}
function viewDetails(id) {
  const tracking_id = id;
  if (tracking_id) {
    selectedHeatmapId.value = tracking_id;
  }
}
function fmt(dateStr) {
  if (!dateStr) return "";
  const d = new Date(dateStr.replace(" ", "T"));
  return isNaN(d.getTime()) ? "" : d.toISOString().slice(0, 10);
}
const percentOfTotal = (val) => {
  const t = totalViews.value || 0;
  if (!t) return '0%';
  return `${Math.round((val / t) * 100)}%`;
};
const formatNum = (n) => (Number(n) || 0).toLocaleString();
const pollingIntervals = ref(new Map()); // Track polling intervals for each running keyword

// Function to poll a single keyword's heatmap status
async function pollKeywordStatus(trackingId, keywordId) {
  try {
    const res = await handleResponse(apiService.getHeatMapReport(String(trackingId)));
    
    if (!res?.success) {
      console.error(`Failed to fetch status for tracking ID ${trackingId}`);
      stopPolling(keywordId);
      return;
    }

    const statusRaw = res?.data?.data?.heatmap_data?.status ?? "";
    const status = String(statusRaw).toLowerCase();

    if (status === "finished") {
      // Reload table to update the finished status
      await loadKeywordsToTable();
      stopPolling(keywordId);
    } else if (["failed", "error", "cancelled"].includes(status)) {
      stopPolling(keywordId);
      await loadKeywordsToTable();
    }
    // If status is still "running", polling continues
  } catch (e) {
    console.error(`Error polling tracking ID ${trackingId}:`, e);
    stopPolling(keywordId);
  }
}

// Function to start polling for a specific keyword
function startPolling(trackingId, keywordId) {
  // Don't start if already polling
  if (pollingIntervals.value.has(keywordId)) {
    return;
  }

  // Poll every 10 seconds
  const intervalId = setInterval(() => {
    pollKeywordStatus(trackingId, keywordId);
  }, 10000);

  pollingIntervals.value.set(keywordId, intervalId);
}

// Function to stop polling for a specific keyword
function stopPolling(keywordId) {
  const intervalId = pollingIntervals.value.get(keywordId);
  if (intervalId) {
    clearInterval(intervalId);
    pollingIntervals.value.delete(keywordId);
  }
}

// Function to check for running keywords and start polling
function checkAndPollRunningKeywords() {
  const runningKeywords = localRows.value.filter(
    (row) => row.status === "running" && row.tracking_id
  );

  if (runningKeywords.length > 0) {
    runningKeywords.forEach((keyword) => {
      startPolling(keyword.tracking_id, keyword.id);
    });
  }
}

function computeGbpScore(data) {
  if (!data || typeof data !== 'object') {
    return { score: 0, breakdown: {} }
  }

  const titleOk = isNonEmptyString(data.title)
  const addressOk = !!data.storefrontAddress
  const phoneRaw = data?.phoneNumbers?.primaryPhone
  const phoneOk = looksLikePhone(phoneRaw)
  const websiteOk = looksLikeUrl(data?.websiteUri)
  const desc = data?.profile?.description
  const openStatus = data?.openInfo?.status
  const isOpen = openStatus === 'OPEN'
  const periods = data?.regularHours?.periods
  const hasServiceArea = !!data?.serviceArea
  const items = data?.serviceItems

  const breakdown = {
    title: titleOk ? 10 : 0,
    address: addressOk ? 15 : 0,
    phone: phoneOk ? 10 : 0,
    description: descriptionQualityScore(desc),       // 0..20
    website: websiteOk ? 15 : 0,
    openStatus: isOpen ? 5 : 0,
    regularHours: hoursCoverageScore(periods),        // 0..10
    serviceArea: hasServiceArea ? 5 : 0,
    serviceItems: serviceItemsScore(items),           // 0..10
  }

  const total = Object.values(breakdown).reduce((a, b) => a + b, 0)
  const score = Math.max(0, Math.min(100, Math.round(total)))

  return { score, breakdown }
}

function isNonEmptyString(v) {
  return typeof v === 'string' && v.trim().length > 0
}


function looksLikePhone(v) {
  if (!isNonEmptyString(v)) return false
  // simple loose check: at least 7 digits
  const digits = v.replace(/\D/g, '')
  return digits.length >= 7
}

function looksLikeUrl(v) {
  if (!isNonEmptyString(v)) return false
  // accept if starts with http(s) or a domain-ish string, we’ll normalize elsewhere for UI
  return /^https?:\/\//i.test(v) || /^[\w-]+\.[\w.-]+/.test(v)
}

function descriptionQualityScore(desc) {
  // up to 20 pts: presence (10) + length (<=10)
  if (!isNonEmptyString(desc)) return 0
  let score = 10
  const words = desc.trim().split(/\s+/).length
  // 0..10 more points, scale ~ 0–150 words
  const capped = Math.min(words, 150)
  score += Math.round((capped / 150) * 10)
  return Math.min(score, 20)
}

function serviceItemsScore(items) {
  // up to 10 pts: presence (5) + variety count >=3 (+5)
  if (!Array.isArray(items) || items.length === 0) return 0
  let score = 5
  if (items.length >= 3) score += 5
  return score
}

function hoursCoverageScore(periods) {
  // up to 10 pts total: presence (5) + coverage (<=5)
  if (!Array.isArray(periods) || periods.length === 0) return 0
  let score = 5 // presence

  // coverage: number of listed days (unique by openDay) — cap at 7
  const days = new Set(periods.map(p => p.openDay).filter(Boolean))
  const coverage = Math.min(days.size, 7)
  score += Math.round((coverage / 7) * 5) // up to +5
  return score
}
</script>